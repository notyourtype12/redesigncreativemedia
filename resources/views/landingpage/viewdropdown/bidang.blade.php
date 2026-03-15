@extends('landingpage.layout.main')

@section('title',$bidang->nama_bidang)

@section('content')

<section class="py-5" style="background:#f5f9ff;">
<div class="container">

<h2 class="fw-bold">{{ $bidang->nama_bidang }}</h2>

<div class="mt-3" style="text-align: justify; line-height:1.9;">
{!! $bidang->deskripsi !!}
</div>

</div>
</section>

@endsection