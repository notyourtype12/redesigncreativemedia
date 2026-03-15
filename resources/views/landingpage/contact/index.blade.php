@extends('landingpage.layout.main')

@section('title','Contact')

@section('content')

<section class="py-5" style="background:#f5f9ff;">
<div class="container">

<div class="text-center mb-5">
<h2 style="font-weight:700;">Our Location Center</h2>
<p style="color:#777;">
Visit our office locations and find us easily through Google Maps
</p>
</div>

<div class="row g-4">

@foreach($contact as $item)

<div class="col-lg-4 col-md-6">

<div class="contact-card">

<h5 class="contact-location">
{{ $item->daerah }}
</h5>

<p class="contact-info">
<i class="bi bi-geo-alt-fill"></i> {{ $item->jalan }}
</p>

<p class="contact-info">
<i class="bi bi-telephone-fill"></i> {{ $item->kontak_kantor }}
</p>

<p class="contact-info">
<i class="bi bi-envelope-at-fill"></i> {{ $item->email }}
</p>

<div class="contact-map">
{!! $item->maps !!}
</div>

</div>

</div>

@endforeach

</div>


</div>
</section>

@endsection