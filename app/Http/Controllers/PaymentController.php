<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\Coupon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\MailerService;

class PaymentController extends Controller
{
    /* =====================================================
       INVOICE HELPERS
    ===================================================== */

    public function generateInvoicePdf(Payment $payment)
{
    return Pdf::loadView('payments.invoice_template', [
        'payment' => $payment,
        'user' => $payment->user,
    ])
    ->setPaper('a4', 'portrait')
    ->stream('invoice-'.$payment->id.'.pdf');
}

    protected function sendInvoice(Payment $payment, string $subject)
    {
        $pdfBytes = $this->generateInvoicePdf($payment);

        $attachment = [
            'filename' => 'invoice-' . $payment->receipt . '.pdf',
            'content' => base64_encode($pdfBytes),
            'content_type' => 'application/pdf',
        ];

        app(MailerService::class)->sendNow(
            $payment->user->email,
            'emails.invoice_sent',
            ['payment' => $payment, 'user' => $payment->user],
            $subject,
            [$attachment]
        );

        $payment->update(['invoice_sent_at' => now()]);
    }

    /* =====================================================
       RESEND INVOICE
    ===================================================== */

    public function resendInvoice(Payment $payment)
    {
        if ($payment->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }

        if ($payment->status !== 'paid') {
            return back()->with('error', 'Invoice available only for paid payments.');
        }

        try {
            $this->sendInvoice($payment, 'Invoice Resent: ' . $payment->receipt);
        } catch (\Throwable $e) {
            Log::error('Resend invoice failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Failed to resend invoice.');
        }

        return back()->with('success', 'Invoice resent successfully.');
    }

    /* =====================================================
       CREATE ORDER (WITH COUPON + TAX)
    ===================================================== */

    public function createOrder(Request $request)
    {
        $user = Auth::user();
        if (! $user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        /* ---------- SETTINGS ---------- */
        $basePrice  = (float) Setting::getValue('membership_price');
        $taxPercent = (float) Setting::getValue('tax_percentage', 0);
        $currency   = Setting::getValue('membership_currency', 'INR');

        if ($basePrice <= 0) {
            return response()->json(['error' => 'Membership price not configured'], 500);
        }

        /* ---------- COUPON ---------- */
        $discountAmount = 0;
        $couponId = null;

        if ($request->filled('coupon_id')) {
            $coupon = Coupon::where('id', $request->coupon_id)
                ->where('is_active', 1)
                ->first();

            if ($coupon) {
                if ($coupon->type === 'fixed') {
                    $discountAmount = min($coupon->value, $basePrice);
                }

                if ($coupon->type === 'percent') {
                    $discountAmount = round(($basePrice * $coupon->value) / 100, 2);
                }

                $couponId = $coupon->id;
            }
        }

        /* ---------- FINAL CALCULATION ---------- */
        $discountedBase = max($basePrice - $discountAmount, 0);
        $taxAmount = round($discountedBase * ($taxPercent / 100), 2);
        $totalAmount = round($discountedBase + $taxAmount, 2);

        // Razorpay uses smallest unit
        $amountPaise = (int) round($totalAmount * 100);

        /* ---------- RAZORPAY ---------- */
        try {
            $api = new Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );

            $receipt = 'ORD-' . $user->id . '-' . time() . '-' . strtoupper(Str::random(6));

            $order = $api->order->create([
                'receipt' => $receipt,
                'amount' => $amountPaise,
                'currency' => $currency,
                'payment_capture' => 1,
            ]);

            /* ---------- SAVE PAYMENT ---------- */
            $payment = Payment::create([
                'user_id' => $user->id,
                'receipt' => $receipt,
                'razorpay_order_id' => $order['id'],
                'amount' => $amountPaise,
                'currency' => $currency,
                'status' => 'created',

                // Breakdown
                'base_amount'     => $basePrice,
                'discount_amount'=> $discountAmount,
                'tax_percentage' => $taxPercent,
                'tax_amount'     => $taxAmount,
                'total_amount'   => $totalAmount,
                'coupon_id'      => $couponId,

                'payload' => json_encode($order),
            ]);

            return response()->json([
                'ok' => true,
                'order_id' => $order['id'],
                'amount' => $amountPaise,
                'currency' => $currency,
                'key' => config('services.razorpay.key'),
            ]);

        } catch (\Exception $e) {
            Log::error('Razorpay createOrder error', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Order creation failed'], 500);
        }
    }

    /* =====================================================
       VERIFY PAYMENT
    ===================================================== */

    public function verifyPayment(Request $request)
    {
        $secret = config('services.razorpay.secret');

        $generatedSignature = hash_hmac(
            'sha256',
            $request->razorpay_order_id . '|' . $request->razorpay_payment_id,
            $secret
        );

        if (! hash_equals($generatedSignature, $request->razorpay_signature)) {
            Payment::where('razorpay_order_id', $request->razorpay_order_id)
                ->update([
                    'status' => 'failed',
                    'payload' => json_encode($request->all()),
                ]);

            return response()->json(['success' => false], 400);
        }

        $payment = Payment::where('razorpay_order_id', $request->razorpay_order_id)
            ->firstOrFail();

        $payment->update([
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_signature' => $request->razorpay_signature,
            'status' => 'paid',
            'payload' => json_encode($request->all()),
        ]);

        /* ---------- INCREMENT COUPON USAGE ---------- */
        if ($payment->coupon_id) {
            $coupon = Coupon::find($payment->coupon_id);

            if ($coupon) {
                $coupon->increment('used_count');
            }
        }
        /* ---------- ACTIVATE MEMBERSHIP ---------- */
        $user = Auth::user();
        $days = (int) Setting::getValue('membership_duration_days', 30);

        if ($user->membership_expires_at && now()->lt($user->membership_expires_at)) {
            $user->membership_expires_at = $user->membership_expires_at->addDays($days);
        } else {
            $user->membership_expires_at = now()->addDays($days);
        }
        $user->save();

        /* ---------- SEND INVOICE ---------- */
        try {
            $this->sendInvoice($payment, 'Your Invoice #' . $payment->receipt);
        } catch (\Throwable $e) {
            Log::error('Invoice email failed', ['error' => $e->getMessage()]);
        }

        return response()->json(['success' => true]);
    }
}
