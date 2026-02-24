<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
</head>
<body style="font-family:Arial;background:#f5f6fa;">

<div style="max-width:400px;margin:100px auto;background:#fff;padding:25px;border-radius:8px;">
    <h2>Admin Login</h2>

    @if($errors->any())
        <div style="color:red;">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf

        <input type="email" name="email" placeholder="Email" required
               style="width:100%;padding:10px;margin-bottom:10px;">

        <input type="password" name="password" placeholder="Password" required
               style="width:100%;padding:10px;margin-bottom:10px;">

        <button type="submit"
                style="width:100%;padding:10px;background:#2563eb;color:white;border:none;">
            Login
        </button>
    </form>
</div>

</body>
</html>
