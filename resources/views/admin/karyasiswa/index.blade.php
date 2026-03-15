@extends('admin.layout.main')
@section('title', 'Karya Siswa')

@section('content')

<section class="section">

    <div class="section-header">
        <h1>Karya Siswa</h1>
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
                                id="btnTambahKarya"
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
                                        <th>Deskripsi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                @foreach($karyasiswa as $item)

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

                                        <td style="width: 30%" >{{ $item->deskripsi }}</td>

                                        <td>

                                            <button type="button"
                                                    class="btn btn-warning btn-sm btnEditKarya"
                                                    data-id="{{ $item->id }}"
                                                    data-nama="{{ $item->nama }}"
                                                    data-deskripsi="{{ $item->deskripsi }}"
                                                    data-gambar="{{ $item->image }}"
                                                    data-action="{{ route('karyasiswa.update',$item->id) }}">
                                                <i class="fas fa-pencil-alt"></i>
                                            </button>

                                            <form method="POST"
                                                  action="{{ route('karyasiswa.destroy', $item->id) }}"
                                                  style="display:inline;">

                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                        class="btn btn-danger btn-sm btnDeleteKarya"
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
                    Tambah Data Karya Siswa
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <form id="formKarya"
                      method="POST"
                      action="{{ route('karyasiswa.store') }}"
                      enctype="multipart/form-data">

                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">

                    {{-- NAMA --}}
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text"
                               class="form-control"
                               id="inputNama"
                               name="nama"
                               required>
                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control"
                                  name="deskripsi"
                                  id="inputDeskripsi"
                                  placeholder="Masukkan deskripsi"></textarea>
                    </div>

                    {{-- FOTO --}}
                    <div class="mb-3">
                        <label class="form-label">Foto</label>
                        <input type="file"
                               class="form-control"
                               name="image"
                               accept="image/*">
                               <small class="text-danger">
        Maksimal ukuran foto 2 MB (jpg, jpeg, png)
    </small>
                    </div>
                    <div id="previewGambar" style="display:none; margin-top:10px;">
                        <img id="gambarLama" src="" width="120" class="img-thumbnail">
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
<script src="{{ asset('admin/js/karyasiswa.js') }}"></script>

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