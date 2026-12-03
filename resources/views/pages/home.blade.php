@extends('layouts.app')
@section('title', 'Ridgedock')
@section('meta_description', 'Event Management Company at Ridgedock is how a Paris desk opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Paris · Local business</p>
<h1>Event Management Company</h1>
<p>Event Management Company at Ridgedock is how a Paris desk opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Ridgedock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Ridgedock keeps</h2>
<p class="lede">These six books are the operating record for Event Management Company. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Event Management Company</h3><p>Job title, Booked for, Quantity, Window start</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Event Management Company</h3><p>Account, Contact, Amount, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Ridgedock</h3><p>Currency, Approved, Money note, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Paris</h3><p>Station, Review, Language, Hourly rate</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Event Management Company</h3><p>Supplier contact, Ships from, Supply note, Pack quantity</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Ridgedock</h3><p>Owner, What happened, Severity, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Ridgedock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@event-management-company.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@event-management-company.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
