@extends('legal.base', ['heading' => 'Terms of use', 'summary' => 'The terms for using the Mobile Dog Groomer UK directory.'])
@section('body')
<p>By using mobiledoggroomer.co.uk you agree to these terms. If you do not agree, please do not use the site.</p>

<h2>What this site is</h2>
<p>Mobile Dog Groomer UK is a directory. We list mobile dog groomers and help you contact them. We are not a groomer, we do not employ or endorse any listed business, and we are not a party to any booking, quote or payment between you and a groomer.</p>

<h2>Listings and ratings</h2>
<ul>
    <li>Listings imported from Google show the date they were imported and may be out of date. Always check details, prices and availability with the groomer.</li>
    <li>Star ratings and review counts shown on listings are Google's, as at the import date. We do not alter them.</li>
    <li>Listings marked "Featured" or "Video Premium" are paid placements and are always labelled. Payment never changes a rating.</li>
    <li>We do not check groomers' qualifications, insurance or licences. Please ask before you book.</li>
</ul>

<h2>Enquiries</h2>
<p>An enquiry is a message passed to the groomer. It is not a booking, and the site has no live calendar. The groomer decides whether and how to reply.</p>

<h2>For groomers</h2>
<p>You may claim only a business you own or are authorised to represent, and you must keep your details accurate. We may reject or remove a claim, or suspend a listing, if we believe it is wrong, misleading or abusive. Claiming a listing is free. If paid options are offered later, their price and terms will be shown before you agree to them.</p>

<h2>Acceptable use</h2>
<p>Please do not misuse the site: no false claims or enquiries, no scraping of the directory in bulk, no attempts to break or overload it, and no use of enquiry forms for marketing.</p>

<h2>Our responsibility</h2>
<p>We take care over the information we publish but cannot guarantee it is complete or current. To the extent the law allows, we are not responsible for loss arising from your dealings with a listed business. Nothing in these terms limits liability that cannot be limited by law, including for death or personal injury caused by negligence or for fraud.</p>

<h2>Removing a listing</h2>
<p>If you are a business owner and want a listing corrected or removed, email <a href="mailto:{{ config('mdg.contact_email') }}">{{ config('mdg.contact_email') }}</a>.</p>

<h2>Governing law</h2>
<p>These terms are governed by the laws of England and Wales, and the courts of England and Wales have jurisdiction, although if you live elsewhere in the UK you may also have the right to bring a claim in your local courts.</p>

<h2>Changes</h2>
<p>We may update these terms. The date at the top shows when they last changed. Continuing to use the site means you accept the updated version.</p>
@endsection
