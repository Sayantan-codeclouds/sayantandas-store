@section('title', 'Payments')

@include('partials.header')

<link rel="stylesheet"
      href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<style>
/* Layout */
.payment-container {
    max-width: 1100px;
    margin: 30px auto;
    display: flex;
    gap: 24px;
}

/* Sidebar */
.sidebar {
    width: 220px;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.06);
    height: fit-content;
}

.sidebar a {
    display: block;
    padding: 12px 14px;
    margin-bottom: 8px;
    text-decoration: none;
    color: #111;
    border-radius: 8px;
    font-weight: 600;
}

.sidebar a:hover {
    background: #f1f5f9;
}

.sidebar .active {
    background: #eef6ff;
    color: #0b63d8;
    border-left: 4px solid #60a5fa;
}

/* Card */
.card {
    flex: 1;
    background: #fff;
    padding: 26px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.06);
}

/* Badges */
.badge-paid {
    background: #dcfce7;
    color: #166534;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
}

.badge-failed {
    background: #fee2e2;
    color: #991b1b;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
}

.badge-refunded {
    background: #e0e7ff;
    color: #3730a3;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
}

/* Buttons */
.btn-small {
    padding: 6px 12px;
    border-radius: 6px;
    background: #2563eb;
    color: #fff;
    border: none;
    font-size: 13px;
    cursor: pointer;
}

.btn-small:hover {
    background: #1d4ed8;
}

.btn-outline {
    background: transparent;
    color: #2563eb;
    border: 1px solid #2563eb;
}

.btn-outline:hover {
    background: #2563eb;
    color: #fff;
}

/* Invoice actions */
.invoice-actions {
    display: flex;
    gap: 8px;
    align-items: center;
    justify-content: center;
}

/* Payment ID */
.payment-id {
    font-family: monospace;
    font-size: 13px;
    color: #374151;
}

/* Modal */
.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.4);
    z-index: 9999;
    align-items: center;
    justify-content: center;
}

.modal-box {
    background: #fff;
    width: 90%;
    max-width: 420px;
    border-radius: 12px;
    padding: 22px;
}

.modal-box h3 {
    margin-top: 0;
}

.modal-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    font-size: 14px;
}

.modal-close {
    margin-top: 16px;
    width: 100%;
}

/* Mobile */
@media(max-width: 768px) {
    .payment-container {
        flex-direction: column;
    }

    .invoice-actions {
        flex-direction: column;
    }
}
</style>

<div class="payment-container">

    {{-- Sidebar --}}
    <aside class="sidebar">
        <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'active' : '' }}">Profile</a>
        <a href="{{ route('videos.index') }}" class="{{ request()->routeIs('videos.index') ? 'active' : '' }}">Videos</a>
        <a href="{{ route('payments.index') }}" class="{{ request()->routeIs('payments.index') ? 'active' : '' }}">Payments</a>
    </aside>

    {{-- Main --}}
    <main class="card">
        <h1>Your Payments</h1>
        <p style="color:#6b7280;">Search, sort and view your payment history.</p>

        <table id="paymentsTable" class="display" style="width:100%;">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Receipt ID</th>
                    <th>Amount</th>
                    <th>Order / Payment ID</th>
                    <th>Status</th>
                    <th>Invoice</th>
                </tr>
            </thead>

            <tbody>
                @foreach($payments as $payment)
                <tr>
                    <td>{{ $payment->created_at->format('d M Y, H:i') }}</td>
                    <td>{{ $payment->receipt }}</td>
                    <td>
                        ₹{{ number_format($payment->amount / 100, 2) }}
                        <br>
                        <a href="#" onclick="openBreakdown({{ $payment->id }})" style="font-size:12px;">
                            View breakdown
                        </a>
                    </td>
                    <td class="payment-id" title="{{ $payment->razorpay_payment_id }}">
                        {{ Str::limit($payment->razorpay_payment_id ?? $payment->razorpay_order_id, 18) }}
                    </td>

                    <td>
                        @if($payment->status === 'paid')
                            <span class="badge-paid">Paid</span>
                        @elseif($payment->status === 'refunded')
                            <span class="badge-refunded">Refunded</span>
                        @else
                            <span class="badge-failed">Failed</span>
                        @endif
                    </td>

                    <td>
                        @if($payment->status === 'paid')
                        <div class="invoice-actions">
                            <a href="{{ route('payments.invoice', $payment) }}" target="_blank" class="btn-small btn-outline">
                                View
                            </a>

                            <form method="POST" action="{{ route('payments.resendInvoice', $payment) }}">
                                @csrf
                                <button class="btn-small">Resend</button>
                            </form>
                        </div>
                        @endif
                    </td>
                </tr>

                {{-- Breakdown Modal --}}
                <div class="modal" id="breakdown-{{ $payment->id }}">
                    <div class="modal-box">
                        <h3>Payment Breakdown</h3>

                        <div class="modal-row">
                            <span>Base Amount</span>
                            <span>₹{{ number_format($payment->base_amount , 2) }}</span>
                        </div>

                        <div class="modal-row">
                            <span>Tax</span>
                            <span>₹{{ number_format($payment->tax_amount , 2) }}</span>
                        </div>

                        <hr>

                        <div class="modal-row" style="font-weight:600;">
                            <span>Total Paid</span>
                            <span>₹{{ number_format($payment->amount /100, 2) }}</span>
                        </div>

                        <button class="btn-small modal-close" onclick="closeBreakdown({{ $payment->id }})">
                            Close
                        </button>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
    </main>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(function () {
    $('#paymentsTable').DataTable({
        pageLength: 10,
        order: [[0, 'desc']]
    });
});

function openBreakdown(id) {
    document.getElementById('breakdown-' + id).style.display = 'flex';
}

function closeBreakdown(id) {
    document.getElementById('breakdown-' + id).style.display = 'none';
}
</script>

@include('partials.footer')
