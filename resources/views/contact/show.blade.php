@section('title','Contact Us')
@include('partials.header')

<style>
  .contact-wrap { max-width:1000px; margin:36px auto; padding:0 18px; }
  .contact-grid { display:grid; grid-template-columns: 1fr 360px; gap:24px; align-items:start; }
  .card { background:#fff; border-radius:12px; padding:22px; box-shadow:0 10px 30px rgba(16,24,40,0.06); }
  label { display:block; margin-bottom:6px; font-weight:700; color:#0f172a; }
  input, textarea { width:100%; padding:12px 14px; border-radius:10px; border:1px solid #e6e9ee; font-size:14px; }
  textarea { min-height:140px; resize:vertical; }
  .btn { padding:10px 16px; border-radius:10px; background:#2563eb; color:#fff; border:0; font-weight:700; cursor:pointer; }
  .info-card { background:#fff; border-radius:12px; padding:18px; box-shadow:0 6px 18px rgba(16,24,40,0.04); }
  .success { background:#ecfdf5; border:1px solid #bbf7d0; color:#065f46; padding:10px; border-radius:8px; margin-bottom:12px; }
  .error { background:#fff5f5; border:1px solid #fecaca; color:#b91c1c; padding:10px; border-radius:8px; margin-bottom:12px; }
  @media (max-width:980px){ .contact-grid { grid-template-columns:1fr; } }
</style>

<div class="contact-wrap">
  <div class="contact-grid">
    <div class="card">
      <h1 style="margin-top:0;">Contact Us</h1>
      <p style="color:#475569;">Have a question, feedback, or need help with membership? Send us a message and we’ll reply as soon as possible.</p>

      @if(session('success'))
        <div class="success">{{ session('success') }}</div>
      @endif

      @if($errors->any())
        <div class="error">
          <ul style="margin:0 0 0 18px;">
            @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('contact.submit') }}">
        @csrf

        <div style="margin-bottom:12px;">
          <label for="name">Your name</label>
          <input id="name" name="name" value="{{ old('name') }}" required>
        </div>

        <div style="margin-bottom:12px;">
          <label for="email">Email</label>
          <input id="email" name="email" type="email" value="{{ old('email') }}" required>
        </div>

        <div style="margin-bottom:12px;">
          <label for="phone">Phone</label>
          <input id="phone" name="phone" value="{{ old('phone') }}" maxlength="10">
        </div>

        <div style="margin-bottom:12px;">
          <label for="subject">Subject (optional)</label>
          <input id="subject" name="subject" value="{{ old('subject') }}">
        </div>

        <div style="margin-bottom:12px;">
          <label for="message">Message</label>
          <textarea id="message" name="message" required>{{ old('message') }}</textarea>
        </div>

        <div style="display:flex; gap:12px; align-items:center;">
          <button class="btn" type="submit">Send Message</button>
          <a href="{{ url('/') }}" style="color:#2563eb; text-decoration:none; font-weight:600;">Back to home</a>
        </div>
      </form>
    </div>

    <aside class="info-card">
      <h3 style="margin-top:0;">Contact Info</h3>
      <p style="color:#475569;">You can also email us directly at <a href="mailto:{{ config('mail.from.address') ?? env('MAIL_FROM_ADDRESS') }}">{{ config('mail.from.address') ?? env('MAIL_FROM_ADDRESS') }}</a></p>

      <hr style="border:none;height:1px;background:#f1f5f9;margin:12px 0;">

      <h4 style="margin:0 0 8px 0;">Working hours</h4>
      <p style="margin:0;color:#6b7280;">Mon–Fri 9:30am — 6:30pm IST</p>

      <div style="margin-top:16px;">
        <h4 style="margin:0 0 8px 0;">Support</h4>
        <p style="margin:0;color:#6b7280;">For urgent payment issues, go to <a href="{{ route('payments.index') }}" style="color:#2563eb;">My Payments</a></p>
      </div>
    </aside>
  </div>
</div>

@include('partials.footer')
