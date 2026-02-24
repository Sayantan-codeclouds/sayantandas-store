<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Password reset</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color:#111;">
  <div style="max-width:700px; margin:0 auto; padding:20px;">
    <h2>Reset your password</h2>
    <p>Hello {{ $user->name ?? $user->email }},</p>
    <p>You recently requested to reset your password. Click the button below to set a new password. This link will expire in {{ config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60) }} minutes.</p>

    <p><a href="{{ $resetUrl }}" style="display:inline-block;padding:10px 14px;background:#2563eb;color:#fff;border-radius:8px;text-decoration:none;">Reset Password</a></p>

    <p>If you didn't request a password reset, you can safely ignore this email.</p>
    <p>Thanks,<br/>{{ config('app.name') }}</p>
  </div>
</body>
</html>
