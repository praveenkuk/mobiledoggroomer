@extends('legal.base', ['heading' => 'Privacy notice', 'summary' => 'How Mobile Dog Groomer UK collects, uses and protects personal information.'])
@section('body')
<p>This notice explains what personal information Mobile Dog Groomer UK ("we", "us") collects when you use this website, why, and what your rights are. We keep it short and specific because we collect very little.</p>

<h2>Who we are</h2>
<p>We run <strong>mobiledoggroomer.co.uk</strong>, a directory of mobile dog groomers in the United Kingdom. You can contact us about anything in this notice at <a href="mailto:{{ config('mdg.contact_email') }}">{{ config('mdg.contact_email') }}</a>.</p>

<h2>What we collect, and why</h2>
<ul>
    <li><strong>Enquiries to a groomer.</strong> If you send an enquiry from a groomer's page we collect your name, phone number or email address, postcode, your preferred day or time, and anything you write about your dog. We use it to pass your enquiry to that groomer so they can reply, and we keep a record of it. Legal basis: it is needed to do what you asked (legitimate interests and performance of your request).</li>
    <li><strong>Claims and business submissions.</strong> If you claim or add a business we collect the business name, email, phone, postcode and areas covered, so we can check the claim is genuine. Legal basis: legitimate interests, and steps taken at your request.</li>
    <li><strong>Groomer accounts.</strong> Approved owners get a login. We store the name, email and an encrypted password, plus the listing details you choose to publish.</li>
    <li><strong>Contact form.</strong> Your name, email and message, used only to reply to you.</li>
    <li><strong>Searches.</strong> When you search by postcode, the postcode is sent to the free postcodes.io service to find its location. We do not store searches against your identity.</li>
    <li><strong>Technical data.</strong> Our hosting provider keeps standard server logs (IP address, pages requested, browser type) for security and fault-finding.</li>
</ul>

<h2>Business listing information</h2>
<p>Many listings are created from information that businesses have made public on Google, such as the business name, address, phone number, website, opening hours and public star rating. Each listing shows when it was imported. If you own a listing and want it corrected, claimed or removed, email us and we will deal with it promptly.</p>

<h2>Who we share it with</h2>
<ul>
    <li>The groomer you contact, when you send an enquiry. Please only include what you are comfortable sharing with them.</li>
    <li>Our hosting and email providers, who process data on our behalf to run the site.</li>
    <li>postcodes.io (postcode lookups) and OpenStreetMap (map tiles). Your browser contacts OpenStreetMap's servers directly when a map is shown, so they receive your IP address.</li>
</ul>
<p>We do not sell personal information and we do not use it for advertising.</p>

<h2>How long we keep it</h2>
<p>Enquiries and contact messages are kept for up to 12 months, then deleted. Claim records and groomer accounts are kept while the listing is claimed and for a reasonable period afterwards. You can ask us to delete yours sooner.</p>

<h2>Your rights</h2>
<p>You can ask to see the personal information we hold about you, to correct it, to have it deleted, to restrict or object to how we use it, or to receive a copy. Email <a href="mailto:{{ config('mdg.contact_email') }}">{{ config('mdg.contact_email') }}</a>. If you are unhappy with how we handle your information you can complain to the Information Commissioner's Office at <a href="https://ico.org.uk" rel="noopener">ico.org.uk</a>.</p>

<h2>Cookies</h2>
<p>We use only the cookies the site needs to work. See our <a href="{{ route('cookies') }}">cookie notice</a>.</p>

<h2>Changes</h2>
<p>If we change this notice we will update the date at the top of the page.</p>
@endsection
