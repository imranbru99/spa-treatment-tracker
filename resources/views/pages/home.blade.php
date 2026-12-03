@extends('layouts.app')
@section('title', 'Kindredloft')
@section('meta_description', 'Busan is where Kindredloft put Spa Treatment Tracker. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Busan · Salon and wellness</p>
<h1>Spa Treatment Tracker</h1>
<p>Busan is where Kindredloft put Spa Treatment Tracker. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Kindredloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Kindredloft keeps</h2>
<p class="lede">These six books are the operating record for Spa Treatment Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Spa Treatment Tracker</h3><p>Service, Practitioner, Opened, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Spa Treatment Tracker</h3><p>Account, Contact, Opened, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Kindredloft</h3><p>Payer, Tax, Paid, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Busan</h3><p>Role title, Hired, Station, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Spa Treatment Tracker</h3><p>Item, Next delivery, Supplier contact, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Kindredloft</h3><p>File reference, Minutes, Visible to the team, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Kindredloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@spa-treatment-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@spa-treatment-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
