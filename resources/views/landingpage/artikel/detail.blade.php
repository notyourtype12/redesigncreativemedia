@extends('landingpage.layout.main')

@section('title',$artikel->judul)

@section('content')

<section class="py-5">

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-8">

<!-- Judul -->
<h1 class="artikel-title text-center">
{{ $artikel->judul }}
</h1>

<div class="title-line"></div>

<!-- Meta -->
<p class="artikel-meta" style="fo" >Posted on<i>
{{ $artikel->created_at->format('d M Y') }}</i>
</p>

<!-- Konten -->
<div class="artikel-content">

{!! $artikel->deskripsi !!}

</div>

<!-- Tombol -->
<div class="text-center mt-4">
<a href="{{ route('artikell') }}" class="btn btn-outline-primary">
← Kembali ke Artikel
</a>
</div>

</div>

</div>

</div>

</section>

@endsection