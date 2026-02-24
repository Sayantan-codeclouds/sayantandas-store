<!DOCTYPE html>
<html>
<body style="margin:0;background:#f8fafc;font-family:Arial,Helvetica,sans-serif;">

<div style="max-width:600px;margin:40px auto;background:#ffffff;
            border-radius:12px;padding:28px;box-shadow:0 10px 30px rgba(0,0,0,.08);">

    <h2 style="margin:0;color:#0f172a;font-size:20px;">
        Payment successful ✔
    </h2>

    <p style="margin-top:12px;color:#475569;font-size:14px;">
        Hi {{ $user->name }},<br>
        Thanks for your payment. Your invoice is attached for your reference.
    </p>

    <div style="margin:20px 0;padding:14px;background:#f1f5f9;border-radius:10px;
                font-size:14px;color:#334155;">
        <strong>Invoice:</strong> {{ $payment->receipt }}<br>
        <strong>Total Paid:</strong> ₹{{ number_format($payment->amount / 100, 2) }}<br>
        <strong>Date:</strong> {{ $payment->created_at->format('d M Y') }}
    </div>

    <p style="font-size:14px;color:#475569;">
        Your membership is now active and ready to use.
    </p>

    <p style="margin-top:24px;font-size:13px;color:#64748b;">
        Need help? Contact us at  
        <strong>{{ env('SUPPORT_EMAIL', config('mail.from.address')) }}</strong>
    </p>

    <hr style="border:none;border-top:1px solid #e5e7eb;margin:26px 0;">

    <p style="font-size:12px;color:#94a3b8;text-align:center;">
        © {{ date('Y') }} Sayantan Store
    </p>

</div>

</body>
</html>
