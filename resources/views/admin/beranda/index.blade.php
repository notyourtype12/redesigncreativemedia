@extends('admin.layout.main')
@section('title','Homepage')

@section('content')

<section class="section">


<div class="section-header">
    <h1>Homepage</h1>
</div>

<div class="row">

    {{-- KIRI : INFORMASI HOMEPAGE --}}
    <div class="col-md-4">

        <div class="card">
            <div class="card-header">
                <h4>Informasi Homepage</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('homepage.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Nama Perusahaan</label>
                        <input 
                            type="text"
                            name="nama_perusahaan"
                            class="form-control"
                            value="{{ $homepage->nama_perusahaan ?? '' }}"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Judul</label>
                        <input 
                            type="text"
                            name="judul"
                            class="form-control"
                            value="{{ $homepage->judul ?? '' }}"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea
                            name="deskripsi"
                            class="form-control"
                            rows="6"
                            style="min-height:150px; text-align:justify;"
                        >{{ $homepage->deskripsi ?? '' }}</textarea>
                    </div>

                    <button class="btn btn-primary mt-3">
                        Simpan
                    </button>

                </form>

            </div>
        </div>

    </div>


    {{-- KANAN --}}
    <div class="col-md-8">

        {{-- UPLOAD CAROUSEL --}}
        <div class="card mb-4">

            <div class="card-header">
                <h4>Upload Carousel</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('homepage.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        
                        <input 
                            type="file" 
                            name="gambar[]" 
                            class="form-control" 
                            multiple 
                            required>
                            <small class="text-danger">
        Maksimal ukuran foto 2 MB (jpg, jpeg, png)
    </small>
                    </div>

                    <button class="btn btn-success">
                        Upload
                    </button>

                </form>

            </div>

        </div>


        {{-- DAFTAR CAROUSEL --}}
        <div class="card">

            <div class="card-header">
                <h4>Daftar Carousel</h4>
            </div>

            <div class="card-body">

                <div class="row">

                    @foreach($images as $img)

                        <div class="col-md-4 mb-4">

                            <div class="card">

                                <img 
                                    src="{{ asset('storage/'.$img->gambar) }}"
                                    style="height:160px;width:100%;object-fit:cover;"
                                >

                                <div class="card-body text-center">

                                    <form action="{{ route('homepage.deleteImage',$img->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>

                                    </form>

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

@endsection
