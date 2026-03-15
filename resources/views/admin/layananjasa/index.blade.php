@extends('admin.layout.main')
@section('title', 'Layanan Jasa')

@section('content')

<section class="section">

    <div class="section-header">
        <h1>Layanan Jasa</h1>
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
                        <a href="{{ route('layananjasa.create') }}" class="btn btn-primary"> + Tambah Data</a>

                    </div>
                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-striped">

                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Layanan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach($layananjasa as $item)

                                    <tr>

                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->layanan }}</td>

                                        <td>

                                            <a href="{{ route('layananjasa.edit', $item->id) }}"
                                                class="btn btn-warning btn-sm">
                                                <i class="fas fa-pencil-alt"></i>
                                                </a>

                                            <form method="POST"
                                                action="{{ route('layananjasa.destroy', $item->id) }}"
                                                style="display:inline;">

                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                    class="btn btn-danger btn-sm btnDeleteServices"
                                                    data-layanan="{{ $item->layanan }}">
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
<script>
    $(document).on("click", ".btnDeleteServices", function () {
    const nama = $(this).data("layanan");
    const form = $(this).closest("form");

    Swal.fire({
        title: "Yakin ingin menghapus?",
        text: 'Data "' + nama + '" akan dihapus!',
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Ya, hapus!",
        cancelButtonText: "Batal",
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});
</script>

@endsection