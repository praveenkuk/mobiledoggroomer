@extends('legal.base', ['heading' => 'Cookie notice', 'summary' => 'The cookies Mobile Dog Groomer UK uses, and why.'])
@section('body')
<p>Cookies are small files a website stores in your browser. We keep things simple.</p>

<h2>Cookies we use</h2>
<p>We only use cookies that are strictly necessary for the site to work, so we do not need to ask for consent for them:</p>
<ul>
    <li><strong>Session cookie</strong> (the site's name followed by "session"). Keeps you signed in if you are a groomer or admin, and helps keep forms secure. It is removed when your session ends.</li>
    <li><strong>XSRF-TOKEN</strong>. A security token that protects forms from forged submissions.</li>
</ul>

<h2>Cookies we do not use</h2>
<p>We do not use advertising, tracking or analytics cookies. If that changes, we will update this page and ask for your permission first.</p>

<h2>Third parties</h2>
<p>Pages with a map load map tiles from OpenStreetMap. Their servers can see your IP address when your browser requests those tiles, but they are not set up by us to track you. You can read their policy at <a href="https://osmfoundation.org/wiki/Privacy_Policy" rel="noopener">osmfoundation.org</a>.</p>

<h2>Controlling cookies</h2>
<p>You can block or delete cookies in your browser settings. If you block the necessary ones, the groomer login and forms may stop working.</p>
@endsection
