@extends('landingpage.layout.main')

@section('title','Artikel')

@section('content')

<section class="news section light-background">

<div class="container">

<div class="container section-title" data-aos="fade-up">
        <p><span>Update & </span><span class="description-title">News</span></p>
        <p style="font-size:16px; color:#666;">
            Dapatkan informasi terbaru kami
</p>
</div>

<div class="row g-4">

@foreach($artikels as $artikel)

@php
$imageSrc = asset('landingpage/img/news/news1.jpg');

if(preg_match('/<img.+src=[\'"](?P<src>.+?)[\'"].*>/i', $artikel->deskripsi, $image)){
$imageSrc = $image['src'];
}
@endphp

<div class="col-lg-3 col-md-6 d-flex">

<div class="news-cardd w-100">

<div class="news-imgg">
<img src="{{ $imageSrc }}">
</div>

<div class="news-contentt">

<h4 class="news-titlee">
{{ \Illuminate\Support\Str::limit($artikel->judul,60) }}
</h4>

<div class="title-linee"></div>

<p>
{{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($artikel->deskripsi)), 100) }}
</p>

<a href="{{ route('artikel.detail',$artikel->id) }}" class="btn-read">
Read More →
</a>

</div>

</div>

</div>

@endforeach

</div>

</div>

</section>

@endsection