@extends('layouts.app')
@section('title', 'Boldworks')
@section('meta_description', 'In Amsterdam, Boldworks runs Store Comparison as the daily book of the shop, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Amsterdam · Retail</p>
<h1>Store Comparison</h1>
<p>In Amsterdam, Boldworks runs Store Comparison as the daily book of the shop, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Boldworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Boldworks keeps</h2>
<p class="lede">These six books are the operating record for Store Comparison. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Store Comparison</h3><p>Counter, SKU, Aisle, Floor note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Store Comparison</h3><p>Shopper, Loyalty code, Visits, Last visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Boldworks</h3><p>Money record, Issued, Net, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Amsterdam</h3><p>Person, Shift, Hired, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Store Comparison</h3><p>Supplier, Supplier SKU, Preferred, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Boldworks</h3><p>Entry, Owner, Location, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Boldworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@store-comparison.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@store-comparison.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
