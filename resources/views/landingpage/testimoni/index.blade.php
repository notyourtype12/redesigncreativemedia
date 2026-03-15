@extends('landingpage.layout.main')

@section('title','Testimoni')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<section class="testimonial-section py-5">
<div class="container">

<div class="row align-items-start g-5">

<!-- LEFT (FORM) -->
<div class="col-lg-5">

<div class="testimonial-form">

<h5 class="form-title">Kirim Testimoni</h5>
<p class="form-subtitle">Bagikan pengalaman Anda menggunakan layanan kami.</p>

<form action="{{ route('testimoni.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<div class="mb-3">
<label class="form-label">Nama</label>
<input type="text" name="nama" class="form-control custom-input" placeholder="Masukkan nama anda">
</div>

<div class="mb-3">
<label class="form-label">Foto</label>
<input type="file" name="foto" class="form-control custom-input">
</div>

<div class="mb-3">
<label class="form-label">Testimoni</label>
<textarea name="pesan" rows="4" class="form-control custom-input" placeholder="Tulis pengalaman anda..."></textarea>
</div>

<button class="btn btn-submit w-100">
Kirim Testimoni
</button>

</form>

</div>
</div>


<!-- RIGHT (SLIDER) -->
<div class="col-lg-7">

<div class="swiper testimonial-slider">

<div class="swiper-wrapper">

@foreach($testimoni as $item)

<div class="swiper-slide">

<div class="testimonial-card">

<div class="quote-icon">❝</div>

<p class="testimonial-text">
{{ $item->ulasan }}
</p>

<div class="testimonial-user">

<img 
src="{{ $item->foto ? asset('storage/'.$item->foto) : asset('img/defaultpp.jpg') }}" 
alt="{{ $item->nama }}">

<h6 class="user-name">{{ $item->nama }}</h6>

</div>

</div>

</div>

@endforeach

</div>

</div>

</div>

</div>
</div>
</section>

<script>
var swiper = new Swiper(".testimonial-slider", {
loop:true,
spaceBetween:30,
autoplay:{
delay:4000,
disableOnInteraction:false
},
slidesPerView:1
});
</script>

@endsection