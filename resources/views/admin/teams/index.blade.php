@extends('admin.layout.main')
@section('title', 'Teams')

@section('content')

<section class="section">

    <div class="section-header">
        <h1>Our Teams</h1>
    </div>

    <div class="section-body">

        <div class="row">
            <div class="col-12">

                <div class="card">

                    <div class="card-header d-flex justify-content-between">

                        {{-- SEARCH --}}
                        <form id="searchForm" class="d-flex" method="get">

                            <input class="form-control me-2"
                                   type="search"
                                   name="katakunci"
                                   id="searchInput"
                                   value="{{ Request::get('katakunci') }}"
                                   placeholder="Cari..."
                                   autocomplete="off">

                            <button class="btn btn-outline-primary">
                                Cari
                            </button>

                        </form>


                        {{-- BUTTON TAMBAH --}}
                        <button class="btn btn-primary"
                                id="btnTambahTeam"
                                data-bs-toggle="modal"
                                data-bs-target="#modalForm">
                            + Tambah Data
                        </button>

                    </div>


                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-striped">

                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Foto</th>
                                        <th>Nama</th>
                                        <th>Jabatan</th>
                                        <th>Tentang Saya</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach($teams as $item)

                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            @if($item->image)
                                                <img src="{{ asset('storage/'.$item->image) }}"
                                                    width="60"
                                                    class="img-thumbnail">
                                            @else
                                                <span class="text-muted">No Image</span>
                                            @endif
                                        </td>

                                        <td>{{ $item->nama }}</td>

                                        <td>{{ $item->jabatan }}</td>

                                        <td>{{ $item->tentang_saya }}</td>

                                        <td>

                                            <button type="button"
                                                    class="btn btn-warning btn-sm btnEditTeam"
                                                    data-id="{{ $item->id }}"
                                                    data-nama="{{ $item->nama }}"
                                                    data-jabatan="{{ $item->jabatan }}"
                                                    data-tentang="{{ $item->tentang_saya }}"
                                                    data-gambar="{{ $item->image }}"
                                                    data-action="{{ route('teams.update',$item->id) }}">
                                                <i class="fas fa-pencil-alt"></i>
                                            </button>

                                            <form method="POST"
                                                action="{{ route('teams.destroy', $item->id) }}"
                                                style="display:inline;">

                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                        class="btn btn-danger btn-sm btnDeleteTeam"
                                                        data-nama="{{ $item->nama }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                    @endforeach

                                    </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>

</section>



{{-- MODAL TAMBAH DATA --}}
<div class="modal fade" id="modalForm" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    Tambah Data Team
                </h4>
                <button type="button"class="btn-close" data-bs-dismiss="modal"></button>
            </div>


            <div class="modal-body">
                <form  id="formTeam" method="POST" action="{{ route('teams.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">
                    {{-- NAMA --}}
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" id="inputNama" name="nama" required>
                    </div>

                    {{-- JABATAN --}}
                    <div class="mb-3">
                        <label class="form-label">Jabatan </label>
                        <input type="text" class="form-control" id="inputJabatan" name="jabatan" required>
                    </div>


                    {{-- TENTANG SAYA --}}
                    <div class="mb-3">
                        <label class="form-label">Tentang Saya</label>
                        <textarea class="form-control" name="tentang_saya" id="inputTentangSaya" rows="6"placeholder="Masukkan deskripsi tentang diri anda"></textarea>
                    </div>


                    {{-- FOTO --}}
                    <div class="mb-3">
                        <label class="form-label">Foto</label>
                        <input type="file" class="form-control" name="image" accept="image/*">
                        <small class="text-danger">
        Maksimal ukuran foto 2 MB (jpg, jpeg, png)
    </small>
                    </div>
                    <button class="btn btn-primary">
                        Simpan
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>



{{-- SEARCH AUTO SUBMIT --}}
<script src="{{ asset('admin/js/team.js') }}"></script>
<script>

document.addEventListener("DOMContentLoaded", function(){
    const searchInput = document.getElementById('searchInput');
    const searchForm  = document.getElementById('searchForm');
    let timeout = null;
    searchInput.addEventListener('input', function(){
        clearTimeout(timeout);
        timeout = setTimeout(function(){
            searchForm.submit();
        }, 500);

    });

});

</script>

@endsection