@extends('landingpage.layout.main')

@section('title','Karya Siswa')

@section('content')
<section class="karya-section">
<div class="container">

<div class="container section-title" data-aos="fade-up">
        <p><span>Karya Siswa Kami</span></p>
        <p style="font-size:16px; color:#666;">
Bagaimana jika dibawah ini karya Anda? Fantastis bukan! Tunggu apalagi segera bergabung
</p>
</div>
      

<div class="row g-4">

@foreach($karyasiswa as $item)

<div class="col-lg-3 col-md-6">
<div class="karya-card">

<div class="karya-img">
<img src="{{ asset('storage/'.$item->image) }}" alt="">
</div>

<div class="karya-info">
<h5>{{ $item->nama }}</h5>
<p>{{ $item->deskripsi }}</p>
</div>

</div>
</div>

@endforeach

</div>

</div>
</section>
@endsection