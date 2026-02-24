<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Services\MailerService;
use Illuminate\Http\Request;
use App\Models\ContactMessage;


class ContactController extends Controller
{
    public function show()
    {
        return view('contact.show');
    }

    public function submit(Request $request, MailerService $mailer)
    {
        $data = $request->validate([
            'name' => 'required|string|min:2|max:120',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:40',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:6|max:5000',
        ]);

        // Save to DB
        $contact = Contact::create(array_merge($data, [
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]));

        ContactMessage::create([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'subject'    => $data['subject'] ?? null,
            'message'    => $data['message'],
            'ip_address' => $request->ip(),
            'status'     => 'open', // explicit, even though default
        ]);
 

        // Build admin notification
        $adminEmail = config('mail.support.address') ?? env('SUPPORT_EMAIL');

        // Use sendNow so you can see result immediately (change to sendView for queued)
        try {
            $mailer->sendNow(
                $adminEmail,
                'emails.contact_received',
                ['contact' => $contact],
                'New Contact: ' . ($data['subject'] ?? 'Message from website')
            );
        } catch (\Throwable $e) {
            // Log the failure but don't reveal internal errors to user
            \Log::error('Contact mail failed: ' . $e->getMessage(), ['contact_id' => $contact->id]);
            // still show success to user to avoid leaking info
            return back()->with('success', 'Thanks — your message is saved. We will reach out soon.');
        }

        return back()->with('success', 'Thanks — your message has been sent. We will reach out soon.');
    }
}
