@extends('emails.notification_layout', ['title' => 'New Contact Inquiry', 'intro' => 'A visitor sent a message through the contact form.'])

@section('email-content')
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border:1px solid #e5e9ef;border-radius:9px;border-collapse:separate;">
        @foreach(['Name' => $contact->name, 'Email' => $contact->email, 'Phone' => $contact->phone, 'Subject' => $contact->subject] as $label => $value)
            @if($value)
                <tr><td style="width:135px;padding:12px 14px;border-bottom:1px solid #edf0f4;font-size:13px;font-weight:700;color:#596477;">{{ $label }}</td><td style="padding:12px 14px;border-bottom:1px solid #edf0f4;font-size:14px;color:#172033;">{{ $value }}</td></tr>
            @endif
        @endforeach
    </table>
    <h2 style="margin:22px 0 9px;font-size:15px;color:#172033;">Message</h2>
    <div style="padding:16px;background:#f7f8fa;border-left:4px solid #dcb52d;border-radius:5px;font-size:14px;line-height:1.7;color:#364152;white-space:pre-line;">{{ $contact->message }}</div>
@endsection
