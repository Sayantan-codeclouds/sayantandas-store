@extends('admin.layouts.app')

@section('title', 'Payments')

@section('content')

{{-- Header --}}
<h1 style="font-size:22px;font-weight:700;margin-bottom:16px;">Payments</h1>

{{-- Flash --}}
@if(session('success'))
    <div style="background:#ecfdf5;color:#065f46;padding:10px 14px;border-radius:6px;margin-bottom:12px;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background:#fee2e2;color:#991b1b;padding:10px 14px;border-radius:6px;margin-bottom:12px;">
        {{ session('error') }}
    </div>
@endif

{{-- Summary Cards --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:18px;">

    <div style="background:#ecfdf5;padding:14px;border-radius:8px;">
        <div style="font-size:13px;color:#065f46;">Total Revenue</div>
        <strong style="font-size:20px;">
            ₹{{ number_format($totalRevenue / 100, 2) }}
        </strong>
    </div>

    <div style="background:#dcfce7;padding:14px;border-radius:8px;">
        <div style="font-size:13px;color:#166534;">Paid Payments</div>
        <strong style="font-size:20px;">{{ $paidCount }}</strong>
    </div>

    <div style="background:#fff7ed;padding:14px;border-radius:8px;">
        <div style="font-size:13px;color:#9a3412;">Created Payments</div>
        <strong style="font-size:20px;">{{ $createdCount }}</strong>
    </div>

    <div style="background:#fee2e2;padding:14px;border-radius:8px;">
        <div style="font-size:13px;color:#991b1b;">Failed Payments</div>
        <strong style="font-size:20px;">{{ $failedCount }}</strong>
    </div>
</div>

{{-- Filters --}}
<form method="GET"
      style="display:flex;gap:12px;flex-wrap:wrap;
             align-items:end;margin-bottom:18px;">

    <div>
        <label>Status</label><br>
        <select name="status"
                style="padding:6px 10px;border-radius:6px;border:1px solid #d1d5db;">
            <option value="">All</option>
            <option value="paid" {{ $status === 'paid' ? 'selected' : '' }}>Paid</option>
            <option value="created" {{ $status === 'created' ? 'selected' : '' }}>Created</option>
            <option value="failed" {{ $status === 'failed' ? 'selected' : '' }}>Failed</option>
        </select>
    </div>

    <div>
        <label>From</label><br>
        <input type="date"
               name="from"
               value="{{ $from }}"
               style="padding:6px 10px;border-radius:6px;border:1px solid #d1d5db;">
    </div>

    <div>
        <label>To</label><br>
        <input type="date"
               name="to"
               value="{{ $to }}"
               style="padding:6px 10px;border-radius:6px;border:1px solid #d1d5db;">
    </div>

    <button
        style="padding:7px 16px;
               background:#2563eb;
               color:white;
               border:none;
               border-radius:6px;">
        Apply
    </button>

    <a href="{{ route('admin.payments.index') }}"
       style="padding:7px 16px;
              background:#e5e7eb;
              color:#111;
              border-radius:6px;
              text-decoration:none;">
        Reset
    </a>
</form>

{{-- Table --}}
<div class="card" style="overflow-x:auto;">
<table style="width:100%;border-collapse:collapse;">
    <thead>
        <tr style="background:#f8fafc;">
            <th style="padding:10px;">Date</th>
            <th style="padding:10px;">User</th>
            <th style="padding:10px;">Receipt</th>
            <th style="padding:10px;text-align:right;">Amount</th>
            <th style="padding:10px;text-align:right;">Tax</th>
            <th style="padding:10px;text-align:right;">Total</th>
            <th style="padding:10px;">Status</th>
            <th style="padding:10px;">Actions</th>
        </tr>
    </thead>

    <tbody>
    @forelse($payments as $payment)
        <tr style="border-top:1px solid #e5e7eb;">
            <td style="padding:10px;">{{ $payment->created_at->format('d M Y') }}</td>

            <td style="padding:10px;">
                <strong>{{ $payment->user->name }}</strong><br>
                <small style="color:#555;">{{ $payment->user->email }}</small>
            </td>

            <td style="padding:10px;">{{ $payment->receipt }}</td>

            <td style="padding:10px;text-align:right;">
                ₹{{ number_format($payment->base_amount, 2) }}
            </td>

            <td style="padding:10px;text-align:right;">
                ₹{{ number_format($payment->tax_amount, 2) }}
                <small>({{ $payment->tax_percentage }}%)</small>
            </td>

            <td style="padding:10px;text-align:right;font-weight:600;">
                ₹{{ number_format($payment->amount / 100, 2) }}
            </td>

            <td style="padding:10px;">
                @php
                    $colors = [
                        'paid' => '#166534',
                        'created' => '#9a3412',
                        'failed' => '#991b1b'
                    ];
                @endphp
                <span style="background:#f1f5f9;
                             color:{{ $colors[$payment->status] }};
                             padding:4px 10px;
                             border-radius:999px;
                             font-size:12px;
                             font-weight:600;">
                    {{ ucfirst($payment->status) }}
                </span>
            </td>

            <td style="padding:10px;white-space:nowrap;">
                <a href="{{ route('admin.payments.invoice', $payment) }}"
                   target="_blank"
                   style="padding:6px 10px;
                          background:#e5e7eb;
                          border-radius:6px;
                          text-decoration:none;
                          font-size:13px;
                          color:#111;">
                    View Invoice
                </a>

                @if($payment->status === 'paid')
                    <form method="POST"
                          action="{{ route('admin.payments.resend-invoice', $payment) }}"
                          style="display:inline;">
                        @csrf
                        <button
                            style="padding:6px 10px;
                                   background:#2563eb;
                                   color:white;
                                   border:none;
                                   border-radius:6px;
                                   font-size:13px;
                                   margin-left:6px;">
                            Resend
                        </button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" style="padding:14px;text-align:center;color:#666;">
                No payments found.
            </td>
        </tr>
    @endforelse
    </tbody>
</table>
</div>

{{-- Pagination --}}
<div style="margin-top:16px;">
    {{ $payments->links() }}
</div>

@endsection
