@include('partials.header')

<div style="max-width:900px;margin:40px auto;background:#fff;padding:18px;border-radius:8px;">
    <h2>Payment #{{ $payment->id }}</h2>
    <p><strong>Status:</strong> {{ $payment->status }}</p>
    <p><strong>Amount:</strong> {{ number_format($payment->amount/100,2) }} {{ $payment->currency }}</p>
    <h4>Raw payload</h4>
    <pre style="background:#f7f7f7;padding:12px;border-radius:6px;">{{ json_encode($payment->payload, JSON_PRETTY_PRINT) }}</pre>
    <a href="{{ route('payments.index') }}" class="btn">Back</a>
</div>

@include('partials.footer')
