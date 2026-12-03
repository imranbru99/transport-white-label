@extends('layouts.app')
@section('title', 'Marrowline')
@section('meta_description', 'Transport White Label is the operating desk Marrowline uses in Casablanca for transport work: customers, stock, money, and the people on the fleet.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Casablanca · Transport</p>
<h1>Transport White Label</h1>
<p>Transport White Label is the operating desk Marrowline uses in Casablanca for transport work: customers, stock, money, and the people on the fleet.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Marrowline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Marrowline keeps</h2>
<p class="lede">These six books are the operating record for Transport White Label. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Transport White Label</h3><p>Unit, Plate, Delivered, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Transport White Label</h3><p>Account, Contact, Credit ok, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Marrowline</h3><p>Money record, Payer, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Casablanca</h3><p>Person, Role title, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Transport White Label</h3><p>Supplier, Item, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Marrowline</h3><p>Entry, Happened, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Marrowline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@transport-white-label.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@transport-white-label.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
