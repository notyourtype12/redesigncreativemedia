@extends('admin.layout.main')
@section('title', 'Testimoni')

@section('content')
<style>
    .testimonial-modal{
border-radius:18px;
padding:20px;
box-shadow:0 20px 50px rgba(0,0,0,0.15);
}

.testimonial-avatar{
width:90px;
height:90px;
border-radius:50%;
object-fit:cover;
border:4px solid #fff;
box-shadow:0 4px 15px rgba(0,0,0,0.15);
}

.quote-icon{
font-size:70px;
color:#ffe3e3;
margin-bottom:10px;
}

.testimonial-text{
font-style:italic;
color:#555;
line-height:1.8;
margin-top:10px;
}
</style>
<section class="section">

    <div class="section-header">
        <h1>Testimoni</h1>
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
                    </div>


                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-striped">

                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Foto</th>
                                        <th>Nama</th>
                                        <th>Ulasan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach($testimoni as $item)

                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            @if($item->foto)
                                                <img src="{{ asset('storage/'.$item->foto) }}"
                                                    width="60"
                                                    class="img-thumbnail">
                                            @else
                                                <span class="text-muted">No Image</span>
                                            @endif
                                        </td>

                                        <td>{{ $item->nama }}</td>

                                        <td style="width: 50%" >{{ $item->ulasan }}</td>

                                        <td>

                                            <button type="button"
                                                class="btn btn-success btn-sm btnShowTestimoni"
                                                data-id="{{ $item->id }}"
                                                data-nama="{{ $item->nama }}"
                                                data-ulasan="{{ $item->ulasan }}"
                                                data-gambar="{{ $item->foto }}">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                            <form method="POST"
                                                action="{{ route('testimoni.destroy', $item->id) }}"
                                                style="display:inline;">

                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                        class="btn btn-danger btn-sm btnDeleteTestimoni"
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

<div class="modal fade" id="modalShow" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content testimonial-modal">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Detail Testimoni</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div class="quote-icon">❝</div>
                <img id="showFoto" src="" class="testimonial-avatar mb-3" onerror="this.src='{{ asset('img/defaultpp.jpg') }}'">
                <h5 id="showNama" class="fw-bold text-danger"></h5>
                <p id="showUlasan" class="testimonial-text"></p>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function(){

    const buttons = document.querySelectorAll('.btnShowTestimoni');

    buttons.forEach(function(btn){

        btn.addEventListener('click', function(){

            let nama = this.dataset.nama;
            let ulasan = this.dataset.ulasan;
            let gambar = this.dataset.gambar;

            document.getElementById('showNama').innerText = nama;
            document.getElementById('showUlasan').innerText = ulasan;

            let foto = document.getElementById('showFoto');

            if(gambar && gambar !== "null"){
                foto.src = "/storage/" + gambar;
            }else{
                foto.src = "/img/default-user.png";
            }

            let modal = new bootstrap.Modal(document.getElementById('modalShow'));
            modal.show();

        });

    });


    // SweetAlert Delete
    $(document).on("click", ".btnDeleteTestimoni", function (e) {

        e.preventDefault();

        const nama = $(this).data("nama");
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

});
</script>
@endsection