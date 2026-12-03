@extends('layouts.app')
@section('title', 'Crownmill')
@section('meta_description', 'Crownmill keeps Approval Hotel on one screen so a hospitality team in Doha can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Doha · Hospitality</p>
<h1>Approval Hotel</h1>
<p>Crownmill keeps Approval Hotel on one screen so a hospitality team in Doha can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Crownmill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Crownmill keeps</h2>
<p class="lede">These six books are the operating record for Approval Hotel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Approval Hotel</h3><p>Folio, Room, Checked in, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Approval Hotel</h3><p>Guest, Folio, Nights, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Crownmill</h3><p>Money record, Due, Paid, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Doha</h3><p>Person, Phone, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Approval Hotel</h3><p>Supplier, Last cost, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Crownmill</h3><p>Entry, Location, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Crownmill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@approval-hotel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@approval-hotel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
