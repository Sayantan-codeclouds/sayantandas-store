@section('title','Reset Password')
@include('partials.header')

<style>
  .auth-wrap { max-width:540px; margin:40px auto; padding:20px; }
  .auth-card { background:#fff; border-radius:12px; padding:28px; box-shadow:0 12px 36px rgba(16,24,40,0.06); }
  input, button{ font-size:15px; }
  .btn { background:#2563eb; color:#fff; padding:10px 14px; border-radius:8px; border:0; }
  label{ display:block; margin-bottom:6px; font-weight:700; }
</style>

<div class="auth-wrap">
  <div class="auth-card">
    <h1 style="margin-top:0;">Reset Password</h1>
    <p style="color:#475569;">Enter a new password for <strong>{{ $email ?? '' }}</strong></p>

    @if ($errors->any())
      <div style="background:#fff5f5;border:1px solid #fecaca;padding:8px;border-radius:6px;margin-bottom:12px;">
        <ul style="margin:0 0 0 18px;">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
      </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      <input type="hidden" name="email" value="{{ $email }}">

      <label>New password</label>
      <input type="password" name="password" required style="width:100%; padding:10px; border-radius:8px; border:1px solid #e6e9ee; margin-bottom:12px;">

      <label>Confirm password</label>
      <input type="password" name="password_confirmation" required style="width:100%; padding:10px; border-radius:8px; border:1px solid #e6e9ee; margin-bottom:14px;">

      <button type="submit" class="btn">Reset Password</button>
    </form>
  </div>
</div>

@include('partials.footer')
