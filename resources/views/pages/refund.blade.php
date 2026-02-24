{{-- resources/views/pages/refund.blade.php --}}
@section('title', 'Refund Policy')
@include('partials.header')

<style>
  .policy-wrap { max-width:1000px; margin:36px auto; padding:0 18px; }
  .card { background:#fff; border-radius:12px; padding:26px; box-shadow:0 10px 30px rgba(16,24,40,0.06); }
  .muted { color:#6b7280; }
  .section { margin-top:18px; }
</style>

<div class="policy-wrap">
  <div class="card">
    <h1>Refund Policy</h1>
    <p class="muted">Last updated: {{ date('d M, Y') }}</p>

    <p>We want you to be satisfied. Please read this policy to understand when refunds are available.</p>

    <div class="section">
      <h3>Digital Content &amp; Memberships</h3>
      <p>Memberships and digital content are generally non-refundable after access is granted. If you believe you have a valid reason for a refund (duplicate charge, technical failure), contact us within 7 days with your receipt.</p>
    </div>

    <div class="section">
      <h3>Requesting a Refund</h3>
      <ol>
        <li>Email <a href="mailto:{{ env('SUPPORT_EMAIL') ?? env('MAIL_FROM_ADDRESS') }}">{{ env('SUPPORT_EMAIL') ?? env('MAIL_FROM_ADDRESS') }}</a> with your order/receipt ID and reason.</li>
        <li>We will respond within 3 business days and may ask for additional information.</li>
      </ol>
    </div>

    <div class="section">
      <h3>Exceptions</h3>
      <p>Refunds for purchases through third-party stores or promotions may be governed by the third party's policies.</p>
    </div>
  </div>
</div>

@include('partials.footer')
