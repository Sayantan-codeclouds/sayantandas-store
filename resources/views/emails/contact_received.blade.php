{{-- resources/views/emails/contact_received.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>New Contact Us Message</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:Helvetica,Arial,sans-serif;color:#0f172a;">

  {{-- outer wrapper --}}
  <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
    <tr>
      <td align="center" style="padding:28px 12px;">

        {{-- card --}}
        <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="700" style="max-width:700px;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 8px 24px rgba(16,24,40,0.06);">
          {{-- header --}}
          <tr>
            <td style="padding:22px 28px 8px 28px;background:linear-gradient(180deg,#ffffff,#fbfdff);">
              <table role="presentation" width="100%">
                <tr>
                  <td style="vertical-align:middle;">
                    {{-- optional logo - replace src with your logo URL --}}
                    <img src="{{ asset('storelogo.png') }}" alt="{{ config('app.name') }}" width="120" style="display:block;">
                  </td>
                  <td style="text-align:right; vertical-align:middle; font-size:13px; color:#6b7280;">
                    <strong style="color:#0f172a; font-size:16px;">New Contact: {{ $contact->subject ?? 'Message' }}</strong><br>
                    Received: {{ optional($contact->created_at)->format('d M Y, H:i') ?? now()->format('d M Y, H:i') }}
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          {{-- body --}}
          <tr>
            <td style="padding:18px 28px 10px 28px;">
              <p style="margin:0 0 12px 0; color:#374151; font-size:15px;">
                You received a new message from the contact form on <strong>{{ config('app.name') }}</strong>. Details are below.
              </p>

              {{-- details table --}}
              <table role="presentation" width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                  <td style="width:120px;color:#6b7280;font-weight:700;vertical-align:top;">Name</td>
                  <td style="color:#0f172a;">{{ $contact->name }}</td>
                </tr>

                <tr>
                  <td style="color:#6b7280;font-weight:700;vertical-align:top;">Email</td>
                  <td><a href="mailto:{{ $contact->email }}" style="color:#2563eb;text-decoration:none;">{{ $contact->email }}</a></td>
                </tr>

                @if(!empty($contact->phone))
                <tr>
                  <td style="color:#6b7280;font-weight:700;vertical-align:top;">Phone</td>
                  <td style="color:#0f172a;">{{ $contact->phone }}</td>
                </tr>
                @endif

                @if(!empty($contact->subject))
                <tr>
                  <td style="color:#6b7280;font-weight:700;vertical-align:top;">Subject</td>
                  <td style="color:#0f172a;">{{ $contact->subject }}</td>
                </tr>
                @endif
              </table>

              {{-- message box --}}
              <div style="margin-top:16px;">
                <div style="background:#f8fafc;border:1px solid #eef2f7;border-radius:8px;padding:14px;color:#0f172a;line-height:1.6;">
                  {!! nl2br(e($contact->message)) !!}
                </div>
              </div>

              {{-- meta --}}
              <p style="margin:14px 0 0 0;color:#6b7280;font-size:13px;">
                IP: {{ $contact->ip ?? 'N/A' }} &nbsp; | &nbsp; UA: <span style="color:#0f172a;">{{ Str::limit($contact->user_agent ?? 'N/A', 200) }}</span>
              </p>

            </td>
          </tr>

          {{-- action row (optional) 
          <tr>
            <td style="padding:12px 28px 22px 28px;">
              <table role="presentation" width="100%">
                <tr>
                  <td>
                    <a href="{{ route('admin.contacts.show', $contact->id ?? 0) ?? '#' }}" style="display:inline-block;padding:10px 14px;background:#2563eb;color:#fff;border-radius:8px;text-decoration:none;font-weight:700;">View in Admin</a>
                  </td>
                  <td style="text-align:right;color:#6b7280;font-size:13px;">
                    <small>Reply quickly to keep users happy.</small>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          {{-- footer --}}
          <tr>
            <td style="background:#fbfdff;padding:14px 28px;color:#6b7280;font-size:13px;">
              <table role="presentation" width="100%">
                <tr>
                  <td>© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</td>
                  <td style="text-align:right;">
                    <a href="mailto:{{ config('mail.support.address') ?? env('SUPPORT_EMAIL') }}" style="color:#2563eb;text-decoration:none;">Contact support</a>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

        </table>
        {{-- end card --}}


      </td>
    </tr>
  </table>
</body>
</html>
