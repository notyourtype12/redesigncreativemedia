@extends('admin.layout.main')
@section('title', 'Contact')

@section('content')

<section class="section">

    <div class="section-header">
        <h1>Contact</h1>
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
                        placeholder="Cari daerah..."
                        autocomplete="off">

                        <button class="btn btn-outline-primary">Cari
                        </button>

                    </form>

                    {{-- BUTTON TAMBAH --}}
                    <button class="btn btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalForm">
                    + Tambah Contact
                    </button>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                        <thead>
                            <tr>
                            <th>No</th>
                            <th>Daerah</th>
                            <th>Jalan</th>
                            <th>Telepon Kantor</th>
                            <th>Telepon Person</th>
                            <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach($contact as $item)

                            <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->daerah }}</td>

                            <td>{{ $item->jalan }}</td>

                            <td>{{ $item->kontak_kantor }}</td>

                            <td>{{ $item->kontak_person }}</td>

                            <td>

                            {{-- EDIT --}}
                            <button type="button"
                                    class="btn btn-warning btn-sm btnEditContact"
                                    data-id="{{ $item->id }}"
                                    data-daerah="{{ $item->daerah }}"
                                    data-jalan="{{ $item->jalan }}"
                                    data-kantor="{{ $item->kontak_kantor }}"
                                    data-person="{{ $item->kontak_person }}"
                                    data-nama_person="{{ $item->nama_kontak_person }}"
                                    data-email="{{ $item->email }}"
                                    data-maps="{{ $item->maps }}"
                                    data-action="{{ route('contact.update',$item->id) }}">
                                    <i class="fas fa-pencil-alt"></i>
                            </button>


                                {{-- DELETE --}}
                                <form method="POST"
                                    action="{{ route('contact.destroy',$item->id) }}"
                                    style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="button"
                                    class="btn btn-danger btn-sm btnDeleteContact"
                                    data-daerah="{{ $item->daerah }}">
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



{{-- MODAL TAMBAH / EDIT --}}
<div class="modal fade" id="modalForm" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Contact</h5>
                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">

                <form id="formContact"
                    method="POST"
                    action="{{ route('contact.store') }}">

                @csrf

                <input type="hidden" name="_method" id="formMethod" value="POST">
                
                <div class="mb-3">
                    <label class="form-label">Daerah</label>
                    <input type="text" class="form-control" id="inputDaerah" name="daerah" required>
                </div>


                <div class="mb-3">
                    <label class="form-label">Jalan</label>
                     <input type="text" class="form-control" id="inputJalan" name="jalan" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Telepon Kantor</label>
                    <input type="text" class="form-control" id="inputKantor" name="kontak_kantor">
                </div>

                <div class="mb-3">
                    <label class="form-label">Telepon Person</label>
                    <input type="text" class="form-control" id="inputPerson" name="kontak_person">
                </div>

            <div class="mb-3">
                <label class="form-label">Nama Kontak Person</label>
                <input type="text" class="form-control" id="inputNamaPerson" name="nama_kontak_person">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email"class="form-control" id="inputEmail" name="email">
            </div>

             <div class="mb-3">
                <label class="form-label">Maps</label>
                <input type="text"class="form-control" id="inputMaps" name="maps">
            </div>
            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>

</div>
</div>
<script>
    window.contactStoreUrl = "{{ route('contact.store') }}";
</script>

<script src="{{ asset('admin/js/contact.js') }}"></script>
@endsection