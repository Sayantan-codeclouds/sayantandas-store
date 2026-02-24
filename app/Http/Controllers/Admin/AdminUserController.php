<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Services\MailerService;
use Carbon\Carbon;
use App\Models\Coupon;


class AdminUserController extends Controller
{
    public function index()
    {
        $pageTitle = "Users";
        $users=User::latest()->paginate(15);
        $coupons = Coupon::active()->get();
       return view('admin.users.index', compact(
            'users',
            'pageTitle',
            'coupons'
        ));
    }


public function sendReminder(Request $request, MailerService $mailer)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'type'    => 'required|in:coupon,expiring,expired',
        'coupons' => 'array',
    ]);

    $user = User::findOrFail($request->user_id);

    $coupons = Coupon::whereIn('id', $request->coupons ?? [])
        ->get();

    // Select email template
    $view = match ($request->type) {
        'coupon'   => 'emails.coupon',
        'expiring' => 'emails.membership_expiring',
        'expired'  => 'emails.membership_expired',
    };

    // Subject line
    $subject = match ($request->type) {
        'coupon'   => '🎁 Here is a special coupon for you',
        'expiring' => '⏳ Your membership is expiring soon',
        'expired'  => '❌ Your membership has expired',
    };

    try {
        $resp = $mailer->sendNow(
            $user->email,
            $view,
            [
                'user'    => $user,
                'coupons' => $coupons,
            ],
            $subject
        );

        \Log::info('Reminder email sent', [
            'user_id' => $user->id,
            'type'    => $request->type,
            'response'=> $resp,
        ]);

    } catch (\Throwable $e) {
        \Log::error('Reminder email failed', [
            'user_id' => $user->id,
            'error'   => $e->getMessage(),
        ]);

        return back()->with('error', 'Failed to send reminder email.');
    }

    return back()->with('success', 'Reminder email sent successfully.');
}

public function show(User $user)
{
    return view('admin.users.show', compact('user'));
}
public function payments(User $user, Request $request)
{
    $status = $request->query('status');

    $paymentsQuery = Payment::where('user_id', $user->id);

    if ($status) {
        $paymentsQuery->where('status', $status);
    }

    $payments = $paymentsQuery
        ->latest()
        ->get();

    $totalRevenue = Payment::where('user_id', $user->id)
        ->where('status', 'paid')
        ->sum('amount');

    return view('admin.users.payments', compact(
        'user',
        'payments',
        'totalRevenue',
        'status'
    ));
}
 public function expiring(Request $request)
    {
        $days = (int) $request->query('days', 3);
         $coupons = Coupon::active()->get();
        $users = User::whereNotNull('membership_expires_at')
            ->whereBetween('membership_expires_at', [
                now(),
                now()->addDays($days),
            ])
            ->orderBy('membership_expires_at')
            ->paginate(15)
            ->withQueryString();

        $pageTitle = "Expiring Members (Next {$days} days)";

        return view('admin.users.index', compact(
            'users',
            'days',
            'pageTitle',
            'coupons'
        ));
    }
public function expired()
    {
        $users = User::whereNotNull('membership_expires_at')
            ->where('membership_expires_at', '<', now())
            ->orderBy('membership_expires_at', 'desc')
            ->paginate(15);

        $pageTitle = 'Expired Members';
         $coupons = Coupon::active()->get();
        return view('admin.users.index', compact(
            'users',
            'pageTitle',
            'coupons'
        ));
    }


    public function toggleAdmin(User $user)
{
    $current = Auth::user();

    // Nobody can modify Super Admin
    if ($user->isSuperAdmin()) {
        return back()->with('error', 'You cannot modify a Super Admin.');
    }

    // Promote user → admin (Admin & Super Admin allowed)
    if ($user->isUser()) {
        $user->update(['role' => 'admin']);
        return back()->with('success', 'User promoted to Admin.');
    }

    // Demote admin → user (ONLY Super Admin)
    if ($user->isAdmin()) {
        if (!$current->isSuperAdmin()) {
            return back()->with('error', 'Only Super Admin can remove an Admin.');
        }

        $user->update(['role' => 'user']);
        return back()->with('success', 'Admin removed successfully.');
    }

    return back()->with('error', 'Invalid operation.');
}


public function toggleBlock(User $user)
{
    $current = Auth::user();

    // Nobody can block a Super Admin
    if ($user->isSuperAdmin()) {
        return back()->with('error', 'You cannot block a Super Admin.');
    }

    // Admins can block ONLY normal users
    if ($current->isAdmin() && !$current->isSuperAdmin() && !$user->isUser()) {
        return back()->with('error', 'You are not allowed to block this user.');
    }

    $user->update([
        'status' => $user->isBlocked() ? 'active' : 'blocked',
    ]);

    return back()->with('success', 'User status updated successfully.');
}

}
