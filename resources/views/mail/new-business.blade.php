A business has asked to be added to the directory.

Business: {{ $submission->business_name }}
Email: {{ $submission->business_email }}
Phone: {{ $submission->phone }}
Postcode: {{ $submission->postcode }}
Area: {{ $submission->area }}@if($submission->county), {{ $submission->county->name }}@elseif($submission->county_other), {{ $submission->county_other }} (not a county we cover yet)@endif

Areas covered: {{ $submission->coverage }}

Review it: {{ $url }}
