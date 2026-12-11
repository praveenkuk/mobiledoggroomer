Hello,

Good news: your claim for {{ $claim->groomer->name }} on Mobile Dog Groomer UK has been approved. The listing now shows "Claimed by owner".

@if($setPasswordUrl)
Set your password to log in and complete your profile (this link works for 24 hours):
{{ $setPasswordUrl }}

If it has expired, use "Forgot password" on {{ $loginUrl }} with this email address.
@else
Log in with your existing details at {{ $loginUrl }} to edit your profile.
@endif

In your account you can add a description, the services you offer, your service area, and the email where you want enquiries sent.

Thank you,
Mobile Dog Groomer UK
