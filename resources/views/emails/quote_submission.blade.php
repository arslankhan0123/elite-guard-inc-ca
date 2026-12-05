@extends('emails.notification_layout', ['title' => 'New Quote Request', 'intro' => 'A visitor requested a quote. Their details and requirements are below.'])

@section('email-content')
    @php
        $serviceName = $quote->service->name ?? $quote->service->title ?? null;
        $productName = $quote->product->name ?? $quote->product->title ?? null;
        $details = ['Name' => $quote->name, 'Company' => $quote->company_name, 'Email' => $quote->email, 'Phone' => $quote->phone, 'Country' => $quote->country, 'Service' => $serviceName, 'Product' => $productName, 'Property type' => $quote->property_type, 'Business line' => $quote->business_line, 'Equipment condition' => $quote->equipment_condition, 'Quantity' => $quote->quantity, 'Required by' => $quote->required_by?->format('M j, Y')];
    @endphp
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border:1px solid #e5e9ef;border-radius:9px;border-collapse:separate;">
        @foreach($details as $label => $value)
            @if(filled($value))
                <tr><td style="width:150px;padding:11px 14px;border-bottom:1px solid #edf0f4;font-size:13px;font-weight:700;color:#596477;">{{ $label }}</td><td style="padding:11px 14px;border-bottom:1px solid #edf0f4;font-size:14px;color:#172033;">{{ $value }}</td></tr>
            @endif
        @endforeach
    </table>
    @if($quote->message)<h2 style="margin:22px 0 9px;font-size:15px;color:#172033;">Project details</h2><div style="padding:16px;background:#f7f8fa;border-left:4px solid #dcb52d;border-radius:5px;font-size:14px;line-height:1.7;color:#364152;white-space:pre-line;">{{ $quote->message }}</div>@endif
@endsection
