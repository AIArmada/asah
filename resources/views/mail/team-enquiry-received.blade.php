@component('mail::message')
# New team training enquiry

**Name:** {{ $enquiry->name }}  
**Email:** {{ $enquiry->email }}  
**Organisation:** {{ $enquiry->organisation ?: 'Not provided' }}  
**Team size:** {{ $enquiry->team_size ?: 'Not provided' }}  
**Preferred format:** {{ $enquiry->preferred_format ?: 'Not provided' }}  
**Timing:** {{ $enquiry->timing ?: 'Not provided' }}

## The work they want to improve

{{ $enquiry->work_challenge }}

Consent recorded: {{ $enquiry->consented_at?->format('d M Y, g:i A') }}

@endcomponent
