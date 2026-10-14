NEW CONTACT INQUIRY — ELITE GUARD INC.

Name: {{ $contact->name }}
Email: {{ $contact->email }}
Phone: {{ $contact->phone ?: 'Not provided' }}
Subject: {{ $contact->subject ?: 'Not provided' }}

Message:
{{ $contact->message }}
