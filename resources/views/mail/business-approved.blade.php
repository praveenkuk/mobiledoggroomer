Hello,

Good news: {{ $submission->business_name }} is now listed on Mobile Dog Groomer UK and shows "Claimed by owner".

@if($setPasswordUrl)
Set your password to log in and finish your profile (this link works for 24 hours):
{{ $setPasswordUrl }}

If it has expired, use "Forgot password" on {{ $loginUrl }} with this email address.
@else
Log in with your existing details at {{ $loginUrl }} to edit your profile.
@endif

In your account you can update your description, services, service area and the email where you want enquiries sent.

Thank you,
Mobile Dog Groomer UK
