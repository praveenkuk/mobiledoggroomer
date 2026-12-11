A new listing claim is waiting for review.

Business: {{ $claim->business_name }}
Email: {{ $claim->business_email }}
Phone: {{ $claim->phone }}
Postcode: {{ $claim->postcode }}
Areas covered: {{ $claim->coverage }}
@if($claim->groomer)
Claiming listing: {{ $claim->groomer->name }} ({{ $claim->groomer->url() }})
@else
Not linked to an existing listing (you can pick one when you approve).
@endif

Review it: {{ $url }}
