@section('title', 'Login')

@include('partials.header')

<style>
  /* Small, local styles for the login card */
  .auth-wrap {
    max-width:920px;
    margin:40px auto;
    padding:20px;
  }

  .auth-card {
    display:flex;
    gap:32px;
    background:#fff;
    border-radius:12px;
    box-shadow:0 14px 40px rgba(16,24,40,0.06);
    overflow:hidden;
  }

  /* left illustration */
  .auth-illustration {
    flex:0 0 360px;
    padding:28px;
    background: linear-gradient(180deg, #fbfdff 0%, #f8fafc 100%);
    display:flex;
    align-items:center;
    justify-content:center;
  }
  .auth-illustration img { max-width:100%; height:auto; border-radius:8px; }

  /* form area */
  .auth-form {
    flex:1;
    padding:28px;
  }

  .auth-form h1 { margin:0 0 8px 0; font-size:26px; color:#0f172a; }
  .auth-form p.lead { margin:0 0 18px 0; color:#4b5563; }

  label { display:block; margin-bottom:6px; font-weight:600; color:#111827; font-size:14px; }
  input[type="email"], input[type="password"] {
    width:100%;
    padding:12px 14px;
    border-radius:10px;
    border:1px solid #e6e9ee;
    font-size:14px;
    margin-bottom:12px;
  }
  .form-row { margin-bottom:12px; }

  .form-actions { display:flex; gap:12px; align-items:center; margin-top:6px; }
  .btn { display:inline-block; padding:10px 14px; border-radius:10px; font-weight:700; text-decoration:none; cursor:pointer; border:0; }
  .btn-primary { background:#2563eb; color:#fff; box-shadow:0 6px 18px rgba(37,99,235,0.12); }
  .btn-ghost { background:transparent; color:#374151; border:1px solid #e6e9ee; }

  .helper-row { display:flex; justify-content:space-between; align-items:center; margin-top:6px; }
  .forgot-link { color:#2563eb; text-decoration:none; font-weight:600; font-size:14px; }

  .error-box { background:#fff5f5; border:1px solid #fecaca; color:#b91c1c; padding:10px; border-radius:8px; margin-bottom:12px; }
  .status-box { background:#ecfdf5; border:1px solid #bbf7d0; color:#065f46; padding:10px; border-radius:8px; margin-bottom:12px; }

  /* small show/hide password button */
  .pwd-toggle { background:transparent; border:0; cursor:pointer; font-weight:600; color:#6b7280; padding:6px 8px; border-radius:8px; }

  @media (max-width:900px) {
    .auth-card { flex-direction:column; }
    .auth-illustration { display:none; }
  }
</style>

<div class="auth-wrap">
  <div class="auth-card">

    <!-- Illustration / left -->
    <div class="auth-illustration" aria-hidden="true">
      <!-- You can replace this with any illustration image or SVG -->
      <img src="{{ asset('storelogo.png') }}" alt="Sayantan Store">
    </div>

    <!-- Form / right -->
    <div class="auth-form">
      <h1>Welcome back</h1>
      <p class="lead">Sign in to access your dashboard and member-only videos.</p>

      <!-- Validation errors -->
      @if ($errors->any())
        <div class="error-box" role="alert" aria-live="assertive">
          <ul style="margin:0 0 0 18px; padding:0;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @if(session('error'))
        <div class="error-box" role="alert">{{ session('error') }}</div>
      @endif

      @if(session('status'))
        <div class="status-box" role="status">{{ session('status') }}</div>
      @endif

      <form method="POST" action="{{ url('/login') }}" novalidate>
        @csrf

        <div class="form-row">
          <label for="email">Email</label>
          <input id="email" type="email" name="email" required autocomplete="email" placeholder="you@example.com">
        </div>

        <div class="form-row">
          <label for="password">Password</label>
          <div style="display:flex; gap:8px; align-items:center;">
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password" style="flex:1;">
            <button type="button" class="pwd-toggle" id="togglePwd" aria-pressed="false" title="Show / hide password">Show</button>
          </div>
        </div>

        <div class="helper-row">
          <div style="display:flex; gap:8px; align-items:center;">
            <label style="display:inline-flex; align-items:center; gap:8px; font-weight:600; color:#374151;">
              <input type="checkbox" name="remember" style="width:16px;height:16px;"> Remember me
            </label>
          </div>

          <!-- Forgot password -->
          <div>
            <a class="forgot-link" href="{{ route('password.request') }}">Forgot password?</a>
          </div>
        </div>

        <div style="margin-top:18px;">
          <button type="submit" class="btn btn-primary">Sign in</button>

          <a href="{{ route('register') }}" class="btn btn-ghost" style="margin-left:10px;">Create account</a>
        </div>
      </form>

      <div style="margin-top:14px; color:#6b7280; font-size:13px;">
        <small>By signing in you agree to our <a href="/terms" style="color:#2563eb;">Terms</a> and <a href="/privacy" style="color:#2563eb;">Privacy policy</a>.</small>
      </div>
    </div>
  </div>
</div>

<script>
  // show / hide password small toggle
  document.getElementById('togglePwd')?.addEventListener('click', function () {
    const pwd = document.getElementById('password');
    if (!pwd) return;
    if (pwd.type === 'password') {
      pwd.type = 'text';
      this.textContent = 'Hide';
      this.setAttribute('aria-pressed','true');
    } else {
      pwd.type = 'password';
      this.textContent = 'Show';
      this.setAttribute('aria-pressed','false');
    }
  });
</script>

@include('partials.footer')
