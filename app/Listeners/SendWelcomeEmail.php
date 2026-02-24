<?php

namespace App\Listeners;

use App\Services\MailerService;
use Illuminate\Auth\Events\Registered;

class SendWelcomeEmail
{
    public function handle(Registered $event, MailerService $mailer)
    {
        $user = $event->user;

        $mailer->sendView(
            $user->email,
            'emails.welcome',
            ['user' => $user],
            'Welcome to Our Platform!'
        );
    }
}
