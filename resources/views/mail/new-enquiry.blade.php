@if($forGroomer)
Someone has sent an enquiry through your Mobile Dog Groomer UK listing.
@else
New enquiry for {{ $lead->groomer->name }}.
@endif

Name: {{ $lead->owner_name }}
@if($lead->owner_phone)Phone: {{ $lead->owner_phone }}
@endif
@if($lead->owner_email)Email: {{ $lead->owner_email }}
@endif
Postcode: {{ $lead->owner_postcode }}
@if($lead->preferred_time_window)Preferred day or time: {{ $lead->preferred_time_window }}
@endif
@if($lead->notes)About their dog: {{ $lead->notes }}
@endif

@if($forGroomer)
Please reply to them directly. You can also see and update this enquiry at {{ $accountUrl }}
@else
See all enquiries: {{ $adminUrl }}
@endif
