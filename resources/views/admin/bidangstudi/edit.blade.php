@extends('admin.layout.main')
@section('title', 'Edit Bidang Studi')

@section('content')

<div class="section">

    <div class="section-header">
        <h1>Edit Bidang Studi</h1>
    </div>

    <div class="card">
        <div class="card-body">

            <form method="POST" action="{{ route('bidangstudi.update', $study->id) }}">
                @csrf
                @method('PUT')

                {{-- NAMA BIDANG --}}
                <div class="mb-3">
                    <label>Nama Bidang</label>
                    <input type="text"
                           name="nama_bidang"
                           class="form-control"
                           value="{{ $study->nama_bidang }}"
                           required>
                </div>

                {{-- DESKRIPSI --}}
                <div class="mb-3">
                    <label>Content</label>

                    <textarea name="deskripsi" id="summernote"
                              class="summernote">{{ $study->deskripsi }}</textarea>

                </div>

                {{-- BUTTON --}}
                <div class="text-end">

                    <a href="{{ route('admin.bidangstudi') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit"
                            class="btn btn-primary">
                        Update
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>
<script>
$(document).ready(function(){

    $('#summernote').summernote({
        height:300,
        dialogsInBody:true,
        callbacks:{
            onImageUpload:function(files){
                uploadImage(files[0]);
            }
        }
    });

});

function uploadImage(file){

    let data = new FormData();
    data.append("file", file);
    data.append("_token","{{ csrf_token() }}");

    $.ajax({
        url:"{{ route('uploadgambar') }}",
        method:"POST",
        data:data,
        processData:false,
        contentType:false,
        success:function(url){

            $('#summernote').summernote('insertImage', url);

        },
        error:function(data){
            console.log(data);
        }

    });

}
</script>

@endsection