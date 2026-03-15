@extends('landingpage.layout.main')

@section('title',$layanan->layanan)

@section('content')

<section class="py-5" style="background:#f5f9ff;">
<div class="container">

<h2 class="fw-bold">{{ $layanan->layanan }}</h2>

<div class="mt-3" style="text-align: justify; line-height:1.9;">
{!! $layanan->deskripsi !!}
</div>

</div>
</section>

@endsection