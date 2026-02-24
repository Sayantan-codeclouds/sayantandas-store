@extends('admin.layouts.app')

@section('title', 'User Payments')

@section('content')

<h1 style="margin-bottom:8px;">
    Payments – {{ $user->name }}
</h1>

<p style="color:#555;margin-bottom:14px;">
    {{ $user->email }}
</p>

{{-- Back button --}}
<div style="margin-bottom:14px;">
    <a href="{{ route('admin.users') }}"
       style="padding:6px 10px;
              background:#e5e7eb;
              border-radius:6px;
              text-decoration:none;
              color:#111;">
        ← Back to Users
    </a>
</div>

{{-- Total revenue --}}
<div style="margin-bottom:16px;
            background:#ecfdf5;
            color:#065f46;
            padding:12px;
            border-radius:6px;
            font-weight:600;">
    Total Revenue from this user:
    ₹ {{ number_format($totalRevenue / 100, 2) }}
</div>
{{-- Status Filter --}}
<form method="GET"
      style="margin-bottom:14px;display:flex;gap:10px;align-items:center;">

    <label style="font-weight:600;">Filter:</label>

    <select name="status"
            onchange="this.form.submit()"
            style="padding:6px 10px;border-radius:6px;border:1px solid #d1d5db;">
        <option value="">All</option>
        <option value="paid" {{ $status === 'paid' ? 'selected' : '' }}>Paid</option>
        <option value="created" {{ $status === 'created' ? 'selected' : '' }}>Created</option>
        <option value="failed" {{ $status === 'failed' ? 'selected' : '' }}>Failed</option>
    </select>
</form>

<div class="card">
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#f1f5f9;">
                <th style="padding:10px;">Payment ID</th>
                <th style="padding:10px;">Amount</th>
                <th style="padding:10px;">Status</th>
                <th style="padding:10px;">Date</th>
                <th style="padding:10px;">Razorpay ID</th>
            </tr>
        </thead>

        <tbody>
        @forelse($payments as $payment)
            <tr style="border-top:1px solid #e5e7eb;">
                <td style="padding:10px;">
                    {{ $payment->id }}
                </td>

                <td style="padding:10px;">
                    ₹ {{ number_format($payment->amount / 100, 2) }}
                </td>

                <td style="padding:10px;">
                    @php
                        $colors = [
                            'paid' => 'green',
                            'created' => '#ca8a04',
                            'failed' => 'red',
                        ];
                    @endphp

                    <span style="color:{{ $colors[$payment->status] ?? '#555' }};font-weight:600;">
                        {{ ucfirst($payment->status) }}
                    </span>
                </td>

                <td style="padding:10px;">
                    {{ $payment->created_at->format('d M Y') }}
                </td>

                <td style="padding:10px;">
                    @if($payment->razorpay_payment_id ?? false)
                       {{ $payment->razorpay_payment_id }}
                    @else
                        —
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5"
                    style="padding:14px;text-align:center;color:#666;">
                    No payments found for this user.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection
