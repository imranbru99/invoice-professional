@extends('layouts.app')
@section('title', 'Summitgate')
@section('meta_description', 'In Santiago, Summitgate runs Invoice Professional as the daily book of the office, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Santiago · Professional services</p>
<h1>Invoice Professional</h1>
<p>In Santiago, Summitgate runs Invoice Professional as the daily book of the office, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Summitgate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Summitgate keeps</h2>
<p class="lede">These six books are the operating record for Invoice Professional. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Invoice Professional</h3><p>Invoice number, Bill to, Tax, Invoice note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Invoice Professional</h3><p>Account, Contact, Reference, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Summitgate</h3><p>Money record, Tax, Paid, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Santiago</h3><p>Person, Hired, Review, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Invoice Professional</h3><p>Supplier, Next delivery, Contract until, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Summitgate</h3><p>Entry, File reference, Minutes, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Summitgate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@invoice-professional.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@invoice-professional.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
