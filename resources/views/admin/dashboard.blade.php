@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')

@section('content')


<style>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: #fff;
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    transition: 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-card.primary { background: linear-gradient(135deg,#2563eb,#3b82f6); color:#fff; }
.stat-card.success { background: linear-gradient(135deg,#16a34a,#22c55e); color:#fff; }
.stat-card.danger { background: linear-gradient(135deg,#dc2626,#ef4444); color:#fff; }
.stat-card.highlight { border-left: 5px solid #f59e0b; }

.chart-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
    margin-bottom: 30px;
}

.card {
    background: #fff;
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
}

.admin-table th, .admin-table td {
    padding: 12px;
    border-bottom: 1px solid #eee;
}

.badge-success {
    background: #22c55e;
    color: #fff;
    padding: 5px 10px;
    border-radius: 20px;
}

.badge-danger {
    background: #ef4444;
    color: #fff;
    padding: 5px 10px;
    border-radius: 20px;
}

</style>
<h1 class="page-title">Admin Dashboard</h1>

{{-- KPI GRID --}}
<div class="stats-grid">

    <div class="stat-card primary">
        <div>
            <p>Total Users</p>
            <h2>{{ $totalUsers }}</h2>
        </div>
    </div>

    <div class="stat-card success">
        <div>
            <p>Active Members</p>
            <h2>{{ $activeMembers }}</h2>
        </div>
    </div>

    <div class="stat-card danger">
        <div>
            <p>Expired Members</p>
            <h2>{{ $expiredMembers }}</h2>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <p>Total Revenue</p>
            <h2>₹{{ number_format($totalRevenue, 2) }}</h2>
        </div>
    </div>

    <div class="stat-card highlight">
        <div>
            <p>This Month</p>
            <h2>₹{{ number_format($monthlyRevenue, 2) }}</h2>
        </div>
    </div>

    <div class="stat-card highlight">
        <div>
            <p>This Year</p>
            <h2>₹{{ number_format($yearlyRevenue, 2) }}</h2>
        </div>
    </div>

</div>


{{-- CHARTS SECTION --}}
<div class="chart-grid">

    <div class="card">
        <h3>Revenue Overview</h3>
        <canvas id="revenueChart"></canvas>
    </div>

    <div class="card">
        <h3>Membership Distribution</h3>
        <canvas id="membershipChart"></canvas>
    </div>

</div>


{{-- RECENT PAYMENTS --}}
<div class="card mt-4">
    <h3>Recent Payments</h3>

    <table class="admin-table">
        <thead>
            <tr>
                <th>User</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Paid On</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentPayments as $payment)
                <tr>
                    <td>{{ $payment->user->name }}</td>
                    <td>₹{{ number_format($payment->amount, 2) }}</td>
                    <td>
                        <span class="badge {{ $payment->status == 'paid' ? 'badge-success' : 'badge-danger' }}">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </td>
                    <td>{{ $payment->created_at->format('d M Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection


@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const months = @json($chartMonths);
const revenueData = @json($chartRevenue);
const activeMembers = {{ $activeMembers }};
const expiredMembers = {{ $expiredMembers }};

// Revenue Line Chart
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            label: 'Revenue',
            data: revenueData,
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37,99,235,0.15)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } }
    }
});

// Membership Doughnut Chart
new Chart(document.getElementById('membershipChart'), {
    type: 'doughnut',
    data: {
        labels: ['Active', 'Expired'],
        datasets: [{
            data: [activeMembers, expiredMembers],
            backgroundColor: ['#22c55e', '#ef4444']
        }]
    },
    options: {
        responsive: true
    }
});
</script>
@endsection