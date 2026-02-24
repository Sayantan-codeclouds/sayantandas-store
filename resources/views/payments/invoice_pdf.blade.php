<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Invoice {{ $payment->receipt }}</title>

<style>
    body {
        font-family: DejaVu Sans, Arial, sans-serif;
        background:#fff;
        color:#0f172a;
        font-size:13px;
        line-height:1.6;
        margin:0;
    }

    .page {
        padding:50px;
        position:relative;
    }

    /* Watermark */
    .watermark {
        position:fixed;
        top:45%;
        left:10%;
        font-size:110px;
        font-weight:700;
        color:#22c55e;
        opacity:0.06;
        transform:rotate(-28deg);
        letter-spacing:6px;
    }

    h1 {
        font-size:26px;
        margin:0 0 6px 0;
        letter-spacing:0.3px;
    }

    .subtle {
        color:#64748b;
        font-size:12px;
    }

    .divider {
        height:1px;
        background:#e5e7eb;
        margin:30px 0;
    }

    table {
        width:100%;
        border-collapse:collapse;
    }

    td {
        padding:8px 0;
        vertical-align:top;
    }

    .right {
        text-align:right;
    }

    .amount {
        font-weight:600;
    }

    .total {
        font-size:18px;
        font-weight:700;
    }

    .pill {
        display:inline-block;
        padding:4px 12px;
        font-size:11px;
        border-radius:20px;
        background:#dcfce7;
        color:#166534;
        font-weight:600;
        letter-spacing:.4px;
    }

    .footer {
        margin-top:60px;
        text-align:center;
        font-size:11px;
        color:#94a3b8;
    }
</style>
</head>

<body>

<div class="page">

<div class="watermark">PAID</div>

<!-- Header -->
<h1>Sayantan Store</h1>
<div class="subtle">
    Invoice #{{ $payment->receipt }}<br>
    Issued on {{ $payment->created_at->format('d M Y') }}
</div>

<div class="divider"></div>

<!-- Customer -->
<table>
<tr>
    <td>
        <strong>Billed To</strong><br>
        {{ $user->name }}<br>
        {{ $user->email }}
    </td>
    <td class="right">
        <span class="pill">PAID</span>
    </td>
</tr>
</table>

<div class="divider"></div>

<!-- Items -->
<table>
<tr>
    <td>Membership Subscription</td>
    <td class="right amount">₹{{ number_format($payment->base_amount, 2) }}</td>
</tr>

@if($payment->tax_percentage > 0)
<tr>
    <td>Tax ({{ $payment->tax_percentage }}%)</td>
    <td class="right amount">₹{{ number_format($payment->tax_amount, 2) }}</td>
</tr>
@endif

<tr>
    <td class="total">Total Paid</td>
    <td class="right total">
        ₹{{ number_format($payment->amount / 100, 2) }}
    </td>
</tr>
</table>

<div class="divider"></div>

<!-- Payment info -->
<table>
<tr>
    <td class="subtle">
        Paid via Razorpay<br>
        Transaction ID: {{ $payment->razorpay_payment_id }}
    </td>
</tr>
</table>

<div class="footer">
    This invoice was generated automatically.<br>
    For help, contact {{ env('SUPPORT_EMAIL', config('mail.from.address')) }}
</div>

</div>
</body>
</html>
