<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Special Offer</title>
</head>
<body style="margin:0;padding:0;background-color:#f9fafb;font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f9fafb;padding:24px;">
    <tr>
        <td align="center">

            <!-- Container -->
            <table width="600" cellpadding="0" cellspacing="0"
                   style="background-color:#ffffff;
                          border-radius:10px;
                          box-shadow:0 8px 24px rgba(0,0,0,0.06);
                          padding:24px;">

                <!-- Header -->
                <tr>
                    <td style="padding-bottom:16px;">
                        <h2 style="margin:0;color:#111827;font-size:22px;">
                            Hello {{ $user->name }},
                        </h2>
                    </td>
                </tr>

                <!-- Intro -->
                <tr>
                    <td style="padding-bottom:16px;color:#374151;font-size:15px;line-height:1.6;">
                        We have a <strong>special offer</strong> just for you 🎉  
                        As a valued member, here’s something you can use on your next purchase.
                    </td>
                </tr>

                <!-- Coupons -->
                @if($coupons->count())
                <tr>
                    <td style="padding-bottom:20px;">
                        <h3 style="margin:0 0 12px 0;color:#111827;font-size:18px;">
                            🎁 Your Coupon{{ $coupons->count() > 1 ? 's' : '' }}
                        </h3>

                        <table width="100%" cellpadding="0" cellspacing="0"
                               style="border-collapse:collapse;font-size:14px;">
                            <thead>
                                <tr style="background-color:#f3f4f6;">
                                    <th align="left" style="padding:10px;border-radius:6px 0 0 6px;">
                                        Coupon Code
                                    </th>
                                    <th align="left" style="padding:10px;">
                                        Discount
                                    </th>
                                    <th align="left" style="padding:10px;border-radius:0 6px 6px 0;">
                                        Active Until
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($coupons as $coupon)
                                <tr style="border-top:1px solid #e5e7eb;">
                                    <td style="padding:10px;">
                                        <span style="display:inline-block;
                                                     background-color:#eef2ff;
                                                     color:#1e40af;
                                                     padding:4px 8px;
                                                     border-radius:6px;
                                                     font-weight:600;
                                                     letter-spacing:0.5px;">
                                            {{ $coupon->code }}
                                        </span>
                                    </td>

                                    <td style="padding:10px;color:#065f46;font-weight:600;">
                                        {{ $coupon->value }}
                                        {{ $coupon->type === 'percent' ? '%' : 'OFF' }}
                                    </td>

                                    <td style="padding:10px;color:#374151;">
                                        {{ $coupon->expires_at
                                            ? $coupon->expires_at->format('d M Y')
                                            : 'No Expiry' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </td>
                </tr>
                @endif

                <!-- Message -->
                <tr>
                    <td style="padding-bottom:20px;color:#374151;font-size:15px;line-height:1.6;">
                        Simply apply the coupon during checkout to enjoy your discount.
                        Don’t miss out — these offers won’t last forever!
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="border-top:1px solid #e5e7eb;padding-top:16px;">
                        <p style="margin:0;color:#6b7280;font-size:14px;">
                            Regards,<br>
                            <strong style="color:#111827;">
                                {{ config('app.name') }}
                            </strong>
                        </p>
                    </td>
                </tr>

            </table>
            <!-- End Container -->

        </td>
    </tr>
</table>

</body>
</html>
