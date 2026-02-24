{{-- resources/views/pages/privacy.blade.php --}}
@section('title', 'Privacy Policy')
@include('partials.header')

<style>
  .policy-wrap { max-width:1000px; margin:36px auto; padding:0 18px; }
  .card { background:#fff; border-radius:12px; padding:26px; box-shadow:0 10px 30px rgba(16,24,40,0.06); }
  .muted { color:#6b7280; }
  .section { margin-top:18px; }
</style>

<div class="policy-wrap">
  <div class="card">
    <h1>Privacy Policy</h1>
    <p class="muted">Last updated: {{ date('d M, Y') }}</p>

    <p>Sayantan Store (“we”, “us”, “our”) respects your privacy. This policy explains how we collect, use, and share your personal data when you use our services.</p>

    <div class="section">
      <h3>Information We Collect</h3>
      <ul>
        <li><strong>Account information:</strong> name, email, phone.</li>
        <li><strong>Payment data:</strong> when you purchase membership (stored securely by our payment processor).</li>
        <li><strong>Usage data:</strong> pages visited, interactions to improve the service.</li>
      </ul>
    </div>

    <div class="section">
      <h3>How We Use Data</h3>
      <p>We use your data to provide the service, process payments, send important updates, and improve our content. We do not sell your personal data to third parties.</p>
    </div>

    <div class="section">
      <h3>Third Parties &amp; Security</h3>
      <p>We may share data with trusted service providers (payment gateways, email providers). We take reasonable measures to protect data, but no system is 100% secure.</p>
    </div>

    <div class="section">
      <h3>Your Rights</h3>
      <p>You can request access to, correction of, or deletion of your personal data. Contact us at <a href="mailto:{{ env('SUPPORT_EMAIL') ?? env('MAIL_FROM_ADDRESS') }}">{{ env('SUPPORT_EMAIL') ?? env('MAIL_FROM_ADDRESS') }}</a>.</p>
    </div>

    <div class="section">
      <h3>Changes</h3>
      <p>We may update this policy occasionally. We will post the updated date here.</p>
    </div>
  </div>
</div>

@include('partials.footer')
