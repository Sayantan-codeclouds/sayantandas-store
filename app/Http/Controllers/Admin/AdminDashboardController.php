<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // ===============================
        // BASIC COUNTS
        // ===============================

        $totalUsers = User::count();

        $paidPayments = Payment::where('status', 'paid')->count();

        $totalRevenue = Payment::where('status', 'paid')
            ->sum('amount') / 100;

        // ===============================
        // MEMBERSHIP STATUS
        // ===============================

        $activeMembers = User::whereNotNull('membership_expires_at')
            ->where('membership_expires_at', '>=', now())
            ->count();

        $expiredMembers = User::whereNotNull('membership_expires_at')
            ->where('membership_expires_at', '<', now())
            ->count();

        // ===============================
        // MONTHLY & YEARLY REVENUE
        // ===============================

        $monthlyRevenue = Payment::where('status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount') / 100;

        $yearlyRevenue = Payment::where('status', 'paid')
            ->whereYear('created_at', now()->year)
            ->sum('amount') / 100;

        // ===============================
        // LAST 12 MONTHS REVENUE CHART
        // ===============================

        $startDate = now()->subMonths(11)->startOfMonth();
        $endDate = now()->endOfMonth();

        $rawRevenue = Payment::select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw("SUM(amount) as total")
            )
            ->where('status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        $chartMonths = [];
        $chartRevenue = [];

        for ($i = 0; $i < 12; $i++) {

            $date = $startDate->copy()->addMonths($i);
            $monthKey = $date->format('Y-m');

            $chartMonths[] = $date->format('M Y');

            $chartRevenue[] = isset($rawRevenue[$monthKey])
                ? round($rawRevenue[$monthKey]->total / 100, 2)
                : 0;
        }

        // ===============================
        // RECENT PAYMENTS
        // ===============================

        $recentPayments = Payment::with('user')
            ->where('status', 'paid')
            ->latest()
            ->take(5)
            ->get();

        // ===============================
        // RETURN VIEW
        // ===============================

        return view('admin.dashboard', compact(
            'totalUsers',
            'paidPayments',
            'totalRevenue',
            'monthlyRevenue',
            'yearlyRevenue',
            'activeMembers',
            'expiredMembers',
            'chartMonths',
            'chartRevenue',
            'recentPayments'
        ));
    }
}