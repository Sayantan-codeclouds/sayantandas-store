<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;
use App\Models\Setting;

class CouponController extends Controller
{
    public function apply(Request $request)
    {
        $request->validate([
            'code' => 'required|string'
        ]);

        $coupon = Coupon::where('code', $request->code)
            ->where('is_active', 1)
            ->first();

        if (! $coupon) {
            return response()->json([
                'error' => 'Invalid or expired coupon'
            ], 422);
        }

        // Optional: usage limit
        if ($coupon->max_uses !== null && $coupon->used_count >= $coupon->max_uses) {
            return response()->json([
                'error' => 'Coupon usage limit reached'
            ], 422);
        }

        $base = (float) Setting::getValue('membership_price');
        $taxPercent = (float) Setting::getValue('tax_percentage', 0);

        // Calculate discount
        if ($coupon->type === 'percent') {
            $discount = round(($base * $coupon->value) / 100, 2);
        } else {
            $discount = min($coupon->value, $base);
        }

        $afterDiscount = max(0, $base - $discount);
        $tax = round(($afterDiscount * $taxPercent) / 100, 2);
        $total = round($afterDiscount + $tax, 2);

        return response()->json([
            'coupon_id' => $coupon->id,
            'base'      => $base,
            'discount'  => $discount,
            'tax'       => $tax,
            'total'     => $total
        ]);
    }
}
