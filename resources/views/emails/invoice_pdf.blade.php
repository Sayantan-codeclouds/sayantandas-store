<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $payment->receipt }}</title>

    <style>
        /* ---------------- BASE ---------------- */
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            color: #111827;
            font-size: 13px;
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }

        .container {
            width: 100%;
            padding: 40px;
            position: relative;
        }

        /* ---------------- WATERMARK ---------------- */
        .watermark {
            position: fixed;
            top: 45%;
            left: 15%;
            transform: rotate(-30deg);
            font-size: 120px;
            font-weight: 700;
            color: #16a34a;
            opacity: 0.08;
            z-index: 0;
            letter-spacing: 6px;
        }

        /* ---------------- HEADER ---------------- */
        .header {
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 18px;
            margin-bottom: 30px;
            z-index: 1;
            position: relative;
        }

        .brand {
            font-size: 26px;
            font-weight: 700;
            letter-spacing: 0.4px;
            color: #2563eb;
        }

        .invoice-meta {
            margin-top: 14px;
        }

        .invoice-meta td {
            padding: 4px 0;
            font-size: 12.5px;
            color: #374151;
        }

        /* ---------------- SECTIONS ---------------- */
        .section {
            margin-bottom: 32px;
            position: relative;
            z-index: 1;
        }

        .section-title {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #111827;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        /* ---------------- TABLE ---------------- */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8fafc;
            font-size: 12px;
            font-weight: 700;
            color: #374151;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 13px;
        }

        .text-right {
            text-align: right;
        }

        .total-row td {
            font-size: 15px;
            font-weight: 700;
            border-top: 2px solid #111827;
            padding-top: 14px;
        }

        /* ---------------- BADGE ---------------- */
        .badge-paid {
            display: inline-block;
            padding: 4px 12px;
            background: #dcfce7;
            color: #166534;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        /* ---------------- FOOTER ---------------- */
        .footer {
            margin-top: 50px;
            font-size: 11px;
            color: #6b7280;
            text-align: center;
            line-height: 1.6;
        }
    </style>
</head>
<body>

<div class="container">

    {{-- WATERMARK --}}
    <div class="watermark">PAID</div>

    {{-- HEADER --}}
    <div class="header">
        <div class="brand">Sayantan Store</div>

        <table class="invoice-meta">
            <tr>
                <td>Invoice No:</td>
                <td><strong>{{ $payment->receipt }}</strong></td>
            </tr>
            <tr>
                <td>Date:</td>
                <td>{{ $payment->created_at->format('d M Y') }}</td>
            </tr>
            <tr>
                <td>Status:</td>
                <td><span class="badge-paid">PAID</span></td>
            </tr>
        </table>
    </div>

    {{-- BILL TO --}}
    <div class="section">
        <div class="section-title">Billed To</div>
        <table>
            <tr>
                <td>
                    <strong style="font-size:14px;">{{ $user->name }}</strong><br>
                    {{ $user->email }}<br>
                    {{ $user->phone ?? '' }}
                </td>
            </tr>
        </table>
    </div>

    {{-- PAYMENT DETAILS --}}
    <div class="section">
        <div class="section-title">Payment Details</div>

        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Membership Subscription</td>
                    <td class="text-right">
                        ₹{{ number_format($payment->base_amount, 2) }}
                    </td>
                </tr>

                @if($payment->tax_percentage > 0)
                <tr>
                    <td>Tax ({{ $payment->tax_percentage }}%)</td>
                    <td class="text-right">
                        ₹{{ number_format($payment->tax_amount, 2) }}
                    </td>
                </tr>
                @endif

                <tr class="total-row">
                    <td>Total Paid</td>
                    <td class="text-right">
                        ₹{{ number_format($payment->amount / 100, 2) }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- TRANSACTION INFO --}}
    <div class="section">
        <div class="section-title">Transaction Info</div>
        <table>
            <tr>
                <td>Payment Method</td>
                <td>Razorpay</td>
            </tr>
            <tr>
                <td>Payment ID</td>
                <td>{{ $payment->razorpay_payment_id }}</td>
            </tr>
        </table>
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        This is a computer-generated invoice. No signature required.<br>
        For support, contact <strong>{{ env('SUPPORT_EMAIL', config('mail.from.address')) }}</strong>
    </div>

</div>

</body>
</html>
