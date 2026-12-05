@extends('emails.notification_layout', ['title' => 'New Job Application', 'intro' => 'A candidate applied for a position at Elite Guard Inc. Their CV is attached.'])

@section('email-content')
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border:1px solid #e5e9ef;border-radius:9px;border-collapse:separate;">
        @foreach(['Position' => ($application->career->title ?? 'Not specified'), 'Name' => $application->name, 'Email' => $application->email, 'Phone' => $application->phone] as $label => $value)
            @if(filled($value))<tr><td style="width:135px;padding:12px 14px;border-bottom:1px solid #edf0f4;font-size:13px;font-weight:700;color:#596477;">{{ $label }}</td><td style="padding:12px 14px;border-bottom:1px solid #edf0f4;font-size:14px;color:#172033;">{{ $value }}</td></tr>@endif
        @endforeach
    </table>
    @if($application->message)<h2 style="margin:22px 0 9px;font-size:15px;color:#172033;">Candidate message</h2><div style="padding:16px;background:#f7f8fa;border-left:4px solid #dcb52d;border-radius:5px;font-size:14px;line-height:1.7;color:#364152;white-space:pre-line;">{{ $application->message }}</div>@endif
    <p style="margin:18px 0 0;padding:12px 14px;background:#fff9e5;border-radius:6px;font-size:13px;color:#6e5810;">CV attached: {{ basename($application->cv_path) }}</p>
@endsection
