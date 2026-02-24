<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class PaymentsController extends Controller
{
    /**
     * Show paid and failed payments for the current user.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        // If you want separate queries for tabs:
        // $paid = Payment::where('user_id', $userId)
        //     ->where('status', 'paid')
        //     ->orderByDesc('created_at')
        //     ->paginate(10, ['*'], 'paid_page'); // separate paginator key

        // $failed = Payment::where('user_id', $userId)
        //     ->where('status', 'failed')
        //     ->orderByDesc('created_at')
        //     ->paginate(10, ['*'], 'failed_page');


    $payments = Payment::where('user_id', $userId)
    ->whereIn('status', ['paid','failed'])
    ->orderByDesc('created_at')
    ->paginate(15);
        return view('payments.index', compact('payments'));
    }

    /**
     * Optional: show detail json payload for a single payment.
     */
    public function show($id)
    {
        $payment = Payment::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('payments.show', compact('payment'));
    }
}
