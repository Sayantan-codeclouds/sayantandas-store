<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Membership Expired</title>
</head>
<body style="margin:0;padding:0;background-color:#f9fafb;font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f9fafb;padding:24px;">
<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0"
       style="background:#ffffff;border-radius:10px;
              box-shadow:0 8px 24px rgba(0,0,0,0.06);padding:24px;">

<tr>
<td>
    <h2 style="margin:0 0 12px 0;color:#991b1b;">
        Hello {{ $user->name }},
    </h2>

    <p style="color:#374151;font-size:15px;line-height:1.6;">
        Your membership has <strong style="color:#991b1b;">expired</strong>,
        and we noticed you haven’t renewed yet.
    </p>

    <p style="font-size:15px;color:#374151;">
        <strong>Expired On:</strong><br>
        <span style="color:#991b1b;font-weight:600;">
            {{ $user->membership_expires_at->format('d M Y') }}
        </span>
    </p>
</td>
</tr>

@if($coupons->count())
<tr>
<td style="padding-top:16px;">
    <h3 style="margin-bottom:12px;color:#111827;">
        🎁 Come Back With a Special Offer
    </h3>

    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
        <thead>
            <tr style="background:#fee2e2;">
                <th align="left" style="padding:10px;">Code</th>
                <th align="left" style="padding:10px;">Discount</th>
                <th align="left" style="padding:10px;">Active Until</th>
            </tr>
        </thead>
        <tbody>
        @foreach($coupons as $coupon)
            <tr style="border-top:1px solid #fecaca;">
                <td style="padding:10px;font-weight:600;">
                    {{ $coupon->code }}
                </td>
                <td style="padding:10px;">
                    {{ $coupon->value }} {{ $coupon->type === 'percent' ? '%' : 'OFF' }}
                </td>
                <td style="padding:10px;">
                    {{ $coupon->expires_at ? $coupon->expires_at->format('d M Y') : 'No Expiry' }}
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</td>
</tr>
@endif

<tr>
<td style="padding-top:18px;color:#374151;font-size:15px;line-height:1.6;">
    Renew today to regain full access and continue where you left off.
</td>
</tr>

<tr>
<td style="border-top:1px solid #e5e7eb;padding-top:16px;">
    <p style="margin:0;color:#6b7280;font-size:14px;">
        We’d love to have you back,<br>
        <strong style="color:#111827;">{{ config('app.name') }}</strong>
    </p>
</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>
