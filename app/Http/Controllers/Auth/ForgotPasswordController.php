<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\MailerService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    /**
     * Show the forgot password form.
     */
    public function show()
    {
        return view('auth.passwords.email');
    }

    /**
     * Handle the form POST: check email, send reset link via Resend if exists,
     * otherwise show friendly message and Register button.
     */
    public function sendResetLinkEmail(Request $request, MailerService $mailer)
    {
        $request->validate(['email' => 'required|email']);

        $email = $request->input('email');

        // Find the user
        $user = User::where('email', $email)->first();

        if (! $user) {
            // Email not found — show friendly message and link to register
            return back()
                ->withInput()
                ->with('not_found', true)
                ->with('email_attempt', $email);
        }

        // Create password reset token using Laravel Password broker
        $token = Password::createToken($user);

        // Build reset URL (frontend route)
        $resetUrl = url(route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ], false));
        // Send email via your MailerService (which uses Resend)
       // old:
$mailer->sendView(
    $user->email,
    'emails.password_reset',
    ['user' => $user, 'resetUrl' => $resetUrl],
    'Reset your password'
);

// new (temporary):
try {
    $resp = $mailer->sendNow(
        $user->email,
        'emails.password_reset',
        ['user' => $user, 'resetUrl' => $resetUrl],
        'Reset your password'
    );
    \Log::info('Password reset sendNow response: ' . json_encode($resp));
} catch (\Throwable $e) {
    \Log::error('Password reset sendNow failed: '.$e->getMessage(), ['exception'=>$e]);
    return back()->with('status', 'Could not send reset email right now. Try again later.');
}


        // Show same page with success status (not revealing extra info)
        return back()->with('status', 'If that email exists, we sent a password reset link.');
    }
}
