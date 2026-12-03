@extends('layouts.app')
@section('title', 'Velvetroom')
@section('meta_description', 'Inventory Education at Velvetroom is how a Bangkok campus opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Bangkok · Education</p>
<h1>Inventory Education</h1>
<p>Inventory Education at Velvetroom is how a Bangkok campus opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Velvetroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Velvetroom keeps</h2>
<p class="lede">These six books are the operating record for Inventory Education. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Inventory Education</h3><p>SKU, Bin, Reorder at, Expiry</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Inventory Education</h3><p>Learner, Guardian, Attendance, Enrolled</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Velvetroom</h3><p>Reference, Chase on, Due, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Bangkok</h3><p>Phone, Station, Skill, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Inventory Education</h3><p>Tax number, Currency, Pack quantity, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Velvetroom</h3><p>Owner, Follow up, File reference, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Velvetroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@inventory-education.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@inventory-education.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
