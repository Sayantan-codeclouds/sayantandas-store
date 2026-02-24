{{-- resources/views/pages/terms.blade.php --}}
@section('title', 'Terms & Conditions')
@include('partials.header')

<style>
  .policy-wrap { max-width:1000px; margin:36px auto; padding:0 18px; }
  .card { background:#fff; border-radius:12px; padding:26px; box-shadow:0 10px 30px rgba(16,24,40,0.06); }
  h1 { margin-top:0; }
  .muted { color:#6b7280; }
  .toc { margin:18px 0 24px 0; padding-left:18px; }
  .section { margin-top:18px; }
</style>

<div class="policy-wrap">
  <div class="card">
    <h1>Terms &amp; Conditions</h1>
    <p class="muted">Last updated: {{ date('d M, Y') }}</p>

    <p>Welcome to Sayantan Store. These Terms &amp; Conditions ("Terms") govern your access to and use of our website and membership services. By using our site or purchasing a membership, you agree to these Terms.</p>


    <div id="services" class="section">
      <h3>1. Services</h3>
      <p>We provide access to premium content and membership features. Service availability and content are subject to change. We do our best to keep content up to date but are not liable for individual learning outcomes.</p>
    </div>

    <div id="account" class="section">
      <h3>2. Account</h3>
      <p>You must register with accurate information and keep your account secure. You are responsible for activity on your account. We may suspend or terminate accounts for policy violations.</p>
    </div>

    <div id="payments" class="section">
      <h3>3. Payments &amp; Refunds</h3>
      <p>Membership fees are billed as described at purchase. If you cancel, future renewals will be stopped but past charges are typically non-refundable unless stated in our Refund Policy.</p>
    </div>

    <div id="intellectual" class="section">
      <h3>4. Intellectual Property</h3>
      <p>All content provided on the platform is owned by Sayantan Store or licensed to us. You may not copy or redistribute content without written permission.</p>
    </div>

    <div id="limitation" class="section">
      <h3>5. Limitation of Liability</h3>
      <p>To the fullest extent permitted by law, Sayantan Store is not liable for indirect, incidental, or consequential damages arising from use of the service.</p>
    </div>

    <div id="changes" class="section">
      <h3>6. Changes to Terms</h3>
      <p>We may update these Terms from time to time. Updated Terms will be posted here with the revised date.</p>
    </div>

    <div id="contact" class="section">
      <h3>7. Contact</h3>
      <p>If you have questions about these Terms, contact us at <a href="mailto:{{ env('SUPPORT_EMAIL2') ?? env('MAIL_FROM_ADDRESS') }}">{{ env('SUPPORT_EMAIL') ?? env('MAIL_FROM_ADDRESS') }}</a>.</p>
    </div>
  </div>
</div>

@include('partials.footer')
