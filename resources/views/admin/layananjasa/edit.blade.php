@extends('admin.layout.main')
@section('title', 'Edit Layanan Jasa')

@section('content')
<style>
    .icon-grid{
display:grid;
grid-template-columns:repeat(6,1fr);
gap:12px;
}

.icon-picker{
font-size:26px;
padding:12px;
border:1px solid #eee;
border-radius:8px;
cursor:pointer;
text-align:center;
transition:0.2s;
}

.icon-picker:hover{
background:#f1f1f1;
transform:scale(1.1);
}

.icon-selected{
background:#0d6efd;
color:white;
}
</style>
<div class="section">

    <div class="section-header">
        <h1>Edit Layanan Jasa</h1>
    </div>

    <div class="card">
        <div class="card-body">

            <form method="POST" action="{{ route('layananjasa.update', $layananjasa->id) }}">
                @csrf
                @method('PUT')

                {{-- NAMA BIDANG --}}
                <div class="mb-3">
                    <label>Layanan</label>
                    <input type="text"
                           name="layanan"
                           class="form-control"
                           value="{{ $layananjasa->layanan }}"
                           required>
                </div>

                <div class="mb-3">
                    <label>Detail</label>
                    <textarea name="detail"
          class="form-control"
          required>{{ $layananjasa->detail }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Icon</label>

                    <input type="hidden" name="icon" id="iconInput" value="{{ $layananjasa->icon }}" required>

                    <div id="iconPreview" class="mb-3" style="font-size:35px">
                    <i class="bi {{ $layananjasa->icon }}"></i>
                    </div>

                    <div class="icon-grid">

                    <i class="bi bi-activity icon-picker"></i>
                    <i class="bi bi-bounding-box-circles icon-picker"></i>
                    <i class="bi bi-calendar4-week icon-picker"></i>
                    <i class="bi bi-broadcast icon-picker"></i>
                    <i class="bi bi-code-slash icon-picker"></i>
                    <i class="bi bi-phone icon-picker"></i>
                    <i class="bi bi-laptop icon-picker"></i>
                    <i class="bi bi-megaphone icon-picker"></i>
                    <i class="bi bi-palette icon-picker"></i>
                    <i class="bi bi-mortarboard icon-picker"></i>
                    <i class="bi bi-camera icon-picker"></i>
                    <i class="bi bi-globe icon-picker"></i>

                    </div>
                    </div>


                {{-- DESKRIPSI --}}
                <div class="mb-3">
                    <label>Content</label>

                    <textarea id="summernote" name="deskripsi"
                              class="summernote">{{ $layananjasa->deskripsi }}</textarea>

                </div>

                {{-- BUTTON --}}
                <div class="text-end">

                    <a href="{{ route('admin.layananjasa') }}"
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
        url:"{{ route('upload.image') }}",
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
const icons = document.querySelectorAll('.icon-picker');
const currentIcon = "{{ $layananjasa->icon }}";

icons.forEach(icon => {

    let iconClass = [...icon.classList].find(c => c.startsWith('bi-'));

    if(iconClass === currentIcon){
        icon.classList.add('icon-selected');
    }

    icon.addEventListener('click', function(){

        icons.forEach(i => i.classList.remove('icon-selected'));

        this.classList.add('icon-selected');

        let selectedIcon = [...this.classList].find(c => c.startsWith('bi-'));

        document.getElementById('iconInput').value = selectedIcon;

        document.getElementById('iconPreview').innerHTML =
        '<i class="bi '+selectedIcon+'"></i>';

    });

});
</script>
@endsection