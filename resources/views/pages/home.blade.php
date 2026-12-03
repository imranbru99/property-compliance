@extends('layouts.app')
@section('title', 'Primetable')
@section('meta_description', 'Property Compliance is the operating desk Primetable uses in Karachi for real estate work: customers, stock, money, and the people on the portfolio.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Karachi · Real estate</p>
<h1>Property Compliance</h1>
<p>Property Compliance is the operating desk Primetable uses in Karachi for real estate work: customers, stock, money, and the people on the portfolio.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Primetable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Primetable keeps</h2>
<p class="lede">These six books are the operating record for Property Compliance. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Property Compliance</h3><p>Property code, Address, Price or rent, Window end</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Property Compliance</h3><p>Account, Contact, Customer since, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Primetable</h3><p>Currency, Late fee, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Karachi</h3><p>Phone, Active, Skill, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Property Compliance</h3><p>Currency, Lead days, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Primetable</h3><p>File reference, Minutes, Cost impact, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Primetable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@property-compliance.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@property-compliance.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
