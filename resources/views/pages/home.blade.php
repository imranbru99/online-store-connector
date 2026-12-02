@extends('layouts.app')
@section('title', 'Nimbuslane')
@section('meta_description', 'For retail in Penang, Nimbuslane uses Online Store Connector instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Penang · Retail</p>
<h1>Online Store Connector</h1>
<p>For retail in Penang, Nimbuslane uses Online Store Connector instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Nimbuslane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Nimbuslane keeps</h2>
<p class="lede">These six books are the operating record for Online Store Connector. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Online Store Connector</h3><p>Counter, SKU, Aisle, Sold on</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Online Store Connector</h3><p>Shopper, Loyalty code, Visits, Preferred aisle</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Nimbuslane</h3><p>Money record, Payer, Method, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Penang</h3><p>Person, Shift, Hourly rate, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Online Store Connector</h3><p>Supplier, Supplier SKU, Pack quantity, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Nimbuslane</h3><p>Entry, Time, Location, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Nimbuslane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@online-store-connector.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@online-store-connector.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
