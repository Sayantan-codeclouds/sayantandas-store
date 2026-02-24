<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\MailerService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminPaymentController extends Controller
{
   public function index(Request $request)
{
    $status = $request->query('status');
    $from   = $request->query('from');
    $to     = $request->query('to');

    $query = Payment::with('user')->latest();

    if ($status) {
        $query->where('status', $status);
    }

    if ($from) {
        $query->whereDate('created_at', '>=', $from);
    }

    if ($to) {
        $query->whereDate('created_at', '<=', $to);
    }

    $payments = $query->paginate(15)->withQueryString();

    $paidCount = Payment::where('status', 'paid')->count();
    $failedCount = Payment::where('status', 'failed')->count();
    $createdCount = Payment::where('status', 'created')->count();
    $totalRevenue = Payment::where('status', 'paid')->sum('amount');

    return view('admin.payments.index', compact(
    'payments',
    'status',
    'from',
    'to',
    'paidCount',
    'createdCount',
    'failedCount',
    'totalRevenue'
));
}

    public function invoice(Payment $payment)
    {
        return Pdf::loadView('payments.invoice_template', [
            'payment' => $payment,
            'user' => $payment->user
        ])->stream('invoice-' . $payment->receipt . '.pdf');
    }

    public function resendInvoice(Payment $payment, MailerService $mailer)
    {
        if ($payment->status !== 'paid') {
            return back()->with('error', 'Invoice only available for paid payments.');
        }

        $pdfBytes = Pdf::loadView('payments.invoice_template', [
            'payment' => $payment,
            'user' => $payment->user
        ])->output();

        $mailer->sendNow(
            $payment->user->email,
            'emails.invoice_sent',
            ['payment' => $payment, 'user' => $payment->user],
            'Invoice #' . $payment->receipt,
            [[
                'filename' => 'invoice-' . $payment->receipt . '.pdf',
                'content' => base64_encode($pdfBytes),
                'content_type' => 'application/pdf',
            ]]
        );

        $payment->update(['invoice_sent_at' => now()]);

        return back()->with('success', 'Invoice resent successfully.');
    }
}
