@extends('layouts.app')
@section('title', 'Brighthouse')
@section('meta_description', 'Machine Maintenance Log at Brighthouse is how a Lisbon plant opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lisbon · Manufacturing</p>
<h1>Machine Maintenance Log</h1>
<p>Machine Maintenance Log at Brighthouse is how a Lisbon plant opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Brighthouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Brighthouse keeps</h2>
<p class="lede">These six books are the operating record for Machine Maintenance Log. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Machine Maintenance Log</h3><p>Asset, Fault, Reported, Batch</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Machine Maintenance Log</h3><p>Account, Contact, City, Customer since</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Brighthouse</h3><p>Money record, Method, Money state, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lisbon</h3><p>Role title, Shift, Hourly rate, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Machine Maintenance Log</h3><p>Item, Supplier SKU, Pack quantity, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Brighthouse</h3><p>Location, Closed, File reference, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Brighthouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@machine-maintenance-log.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@machine-maintenance-log.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
