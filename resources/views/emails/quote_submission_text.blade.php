NEW QUOTE REQUEST — ELITE GUARD INC.

Name: {{ $quote->name }}
Company: {{ $quote->company_name ?: 'Not provided' }}
Email: {{ $quote->email }}
Phone: {{ $quote->phone }}
Country: {{ $quote->country }}
Service: {{ $quote->service->name ?? $quote->service->title ?? 'Not specified' }}
Product: {{ $quote->product->name ?? $quote->product->title ?? 'Not specified' }}
Property type: {{ $quote->property_type ?: 'Not provided' }}
Business line: {{ $quote->business_line ?: 'Not provided' }}
Equipment condition: {{ $quote->equipment_condition ?: 'Not provided' }}
Quantity: {{ $quote->quantity ?: 'Not provided' }}
Required by: {{ $quote->required_by?->format('M j, Y') ?? 'Not specified' }}

Project details:
{{ $quote->message }}
