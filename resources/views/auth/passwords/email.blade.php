@section('title', 'Forgot Password')

@include('partials.header')

<style>
  .auth-wrap { max-width:540px; margin:40px auto; padding:20px; }
  .auth-card { background:#fff; border-radius:12px; padding:28px; box-shadow:0 12px 36px rgba(16,24,40,0.06); }
  .status { background:#ecfdf5; border:1px solid #bbf7d0; color:#065f46; padding:10px; border-radius:8px; }
  .error { background:#fff5f5; border:1px solid #fecaca; color:#b91c1c; padding:10px; border-radius:8px; }
  input[type="email"]{ width:100%; padding:12px; border-radius:8px; border:1px solid #e6e9ee; margin-bottom:12px; }
  .btn { background:#2563eb; color:#fff; padding:10px 14px; border-radius:8px; border:0; font-weight:700; }
  .btn-secondary { background:transparent; color:#2563eb; border:1px solid #e6e9ee; padding:10px 12px; border-radius:8px; }
  .hint { color:#475569; margin-bottom:12px; }
</style>

<div class="auth-wrap">
  <div class="auth-card">

    <h1 style="margin-top:0; font-size:22px;">Forgot Password</h1>
    <p class="hint">Enter the email you registered with and we’ll send a secure password reset link.</p>

    {{-- validation --}}
    @if ($errors->any())
      <div class="error">
        <ul style="margin:0 0 0 16px;">
          @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
      </div>
    @endif

    {{-- not found message (custom) --}}
    @if(session('not_found'))
      <div class="error" style="margin-bottom:12px;">
        We couldn't find an account with <strong>{{ session('email_attempt') }}</strong>.
      </div>
      <div style="margin-bottom:14px;">
        <a href="{{ route('register') }}" class="btn-secondary">Create an account</a>
      </div>
    @endif

    {{-- success / neutral message --}}
    @if(session('status'))
      <div class="status">
        {{ session('status') }}
      </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" style="margin-top:12px;">
      @csrf

      <label for="email" style="display:block; font-weight:700; margin-bottom:6px;">Email</label>
      <input id="email" type="email" name="email" placeholder="you@example.com" required value="{{ old('email') }}">

      <div style="display:flex; gap:12px; align-items:center; margin-top:6px;">
        <button type="submit" class="btn">Send Reset Link</button>
        <a href="{{ route('login') }}" class="btn-secondary" style="text-decoration:none;">Back to login</a>
      </div>
    </form>

  </div>
</div>

@include('partials.footer')
