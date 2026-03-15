@extends('landingpage.layout.main')

@section('title','Home')

@section('content')

<section id="hero" class="hero section light-background">

<div class="container">
<div class="row align-items-center">

<!-- TEXT -->
<div class="col-lg-6 hero-text">

<h1 class="hero-title">
{{ $homepage->nama_perusahaan }}
</h1>

<p class="hero-subtitle fw-bold" style="color:black">
{{ $homepage->judul }}
</p>

<p class="hero-desc" style="color:black">
{{ $homepage->deskripsi }}
</p>

</div>

<!-- IMAGE CAROUSEL -->
<div class="col-lg-6 text-center">

<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">

<div class="carousel-inner">

@foreach($heroImages as $key => $img)
<div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
<img src="{{ asset('storage/'.$img->gambar) }}"
class="d-block w-100 hero-img">
</div>
@endforeach

</div>

</div>

</div>

</div>
</div>

</section>
 <!-- Featured Services Section -->
    <section id="featured-services" class="featured-services section">
   <div class="container section-title" data-aos="fade-up">
<p>
<span>Our</span>
<span class="description-title">Services</span>
</p>
</div>

<div class="container">

<div class="row gy-4">

@foreach($layanan as $item)

<div class="col-xl-3 col-md-6 d-flex"
     data-aos="fade-up"
     data-aos-delay="{{ $loop->iteration * 100 }}">

<div class="service-item position-relative">

<div class="icon">
<i class="bi {{ $item->icon }} icon"></i>
</div>

<h4>
<a href="{{ route('layanan.detail', $item->slug) }}" class="stretched-link">
{{ $item->layanan }}
</a>
</h4>
<p style="text-align: justify">
{{ $item->detail }}
</p>

</div>
</div>

@endforeach

</div>
</div>

    </section>
   <section id="about" class="about section light-background">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <p>
      <span>Find Out More</span>
      <span class="description-title">About Us</span>
    </p>
  </div>
  <!-- End Section Title -->

  <div class="container">
    <div class="row align-items-start">

      <!-- LEFT BIG TEXT -->
      <div class="col-lg-4 about-left align-items-start">
        <h1>
          Hanya <br>
          kami yang <br>
          <span class="bold">BERANI</span><br>
          memberikan <br>
          <span class="bold">GARANSI</span><br>
          100% <br>
          Sampai Bisa.
        </h1>
      </div>

      <!-- MIDDLE TEXT -->
      <div class="col-lg-4 about-middle">
        <p>
          Creative Media merupakan perusahaan Digital Agency & IT Consultant di Surabaya. Kami berfokus pada Computer Course & Training, Branding & Design, Web Development & Mobile Apps Development. Kami mempunyai 15 bidang studi unggulan yaitu: Komputer Umum & Internet, Desain Grafis, Animasi, Digital Marketing, Desain Interior, Desain Arsiterktur, Administrasi Perkantoran, Komputer Akuntansi, Editing Video Multimedia, Website Design CMS, Web Designer, Programming Web, Programming Java Android, Photography.
        </p>

        <p>
          Selain Kursus dan Pelatihan IT Multimedia kami menyediakan Divisi Development
          yang berfokus pada Development Website, Sistem Aplikasi Perusahaan,
          Aplikasi Android & iOS.
        </p>
      </div>

      <!-- RIGHT SKILLS -->
      <div class="col-lg-4 about-right">

        <div class="skill-box">
          <div class="circle red">98</div>
          <div>
            <h5>PELATIHAN IT & MULTIMEDIA</h5>
            <p>Sejak 2014 lebih dari 3000 siswa mempercayakan pelatihan kepada kami.</p>
          </div>
        </div>

        <div class="skill-box">
          <div class="circle green">90</div>
          <div>
            <h5>BRANDING & DESIGN</h5>
            <p>Berbagai project branding perusahaan telah kami selesaikan.</p>
          </div>
        </div>

        <div class="skill-box">
          <div class="circle blue">96</div>
          <div>
            <h5>WEB DEVELOPMENT</h5>
            <p>Kami merancang sistem website & aplikasi berbasis web.</p>
          </div>
        </div>

        <div class="skill-box">
          <div class="circle yellow">94</div>
          <div>
            <h5>MOBILE APPS DEVELOPMENT</h5>
            <p>Kami membuat aplikasi Android & iOS sesuai kebutuhan perusahaan.</p>
          </div>
        </div>

      </div>
      <!-- END RIGHT SKILLS -->

    </div>
  </div>

</section>

<section id="partners" class="partners section">

<div class="container section-title" data-aos="fade-up">
<p><span>Our</span> <span class="description-title">Partners</span></p>
</div>

<div class="container">

<div class="row g-4 justify-content-center">

@foreach($partners as $partner)

<div class="col-lg-2 col-md-4 col-6 partner-item">

@if($partner->link)
<a href="{{ $partner->link }}" target="_blank">
@endif

<img src="{{ asset('storage/'.$partner->image) }}" class="img-fluid" alt="{{ $partner->nama }}">

@if($partner->link)
</a>
@endif

</div>

@endforeach

</div>
</div>

</section>

<section id="team" class="team-section">

<div class="container team-container">

<div class="container section-title text-center" data-aos="fade-up">
<p>
<span>Meet Our Team</span><br>
<span class="description-title">Passionate. Proactive. Expert.</span>
</p>
</div>

<div class="row justify-content-center g-4">

@foreach($teams as $team)

<div class="col-lg-4 col-md-6 col-6">
<div class="team-member text-center">

<img src="{{ asset('storage/'.$team->image) }}" alt="">

<h5>{{ $team->nama }}</h5>

<p>{{ $team->jabatan }}</p>

</div>
</div>

@endforeach

</div>
</div>
</section>
<section id="news" class="news section light-background"> <div class="container text-center"> <div class="container section-title" data-aos="fade-up"> <p> <span>Update & News</span><br> <span class="description-title">Dapatkan Informasi Terbaru Kami</span> </p> </div>
<div class="news-slider">

@foreach($artikels as $artikel)

@php
$imageSrc = asset('landingpage/img/news/news1.jpg');

if(preg_match('/<img.+src=[\'"](?P<src>.+?)[\'"].*>/i', $artikel->deskripsi, $image)){
    $imageSrc = $image['src'];
}
@endphp

<div class="news-card">

<img src="{{ $imageSrc }}" class="img-fluid">

<h4>{{ \Illuminate\Support\Str::limit($artikel->judul,70) }}</h4>

<div class="line red"></div>

<p>
{{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($artikel->deskripsi)), 100) }}
</p>

</div>

@endforeach

</div>

@endsection