@extends('admin.layout.main')
@section('title', 'Partner')

@section('content')

<section class="section">

    <div class="section-header">
        <h1>Partner</h1>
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
                                id="btnTambahPartner"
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
                                        <th>Tautan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach($partner as $item)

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

                                        <td>{{ $item->tautan }}</td>

                                        <td>

                                            <button type="button"
                                                    class="btn btn-warning btn-sm btnEditPartner"
                                                    data-id="{{ $item->id }}"
                                                    data-nama="{{ $item->nama }}"
                                                    data-tautan="{{ $item->tautan }}"
                                                    data-image="{{ $item->image }}"
                                                    data-action="{{ route('partner.update',$item->id) }}">
                                                <i class="fas fa-pencil-alt"></i>
                                            </button>

                                            <form method="POST"
                                                action="{{ route('partner.destroy', $item->id) }}"
                                                style="display:inline;">

                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                        class="btn btn-danger btn-sm btnDeletePartner"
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
                    Tambah Data Partner
                </h4>
                <button type="button"class="btn-close" data-bs-dismiss="modal"></button>
            </div>


            <div class="modal-body">
                <form  id="formPartner" method="POST" action="{{ route('partner.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" id="inputNama" name="nama" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tautan </label>
                        <input type="url" class="form-control" id="inputTautan" placeholder="https://example.com" name="tautan">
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
<script src="{{ asset('admin/js/partner.js') }}"></script>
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