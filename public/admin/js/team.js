$(document).ready(function () {
    // =========================
    // TAMBAH DATA
    // =========================
   $("#btnTambahTeam").on("click", function () {
       // reset form
       $("#formTeam")[0].reset();

       // set action ke store
       $("#formTeam").attr("action", "/admin/teams/store");

       // method kembali POST
       $("#formMethod").val("POST");

       // ubah title modal
       $(".modal-title").text("Tambah Data Team");

       // sembunyikan preview gambar
       $("#previewGambar").hide();
       $("#gambarLama").attr("src", "");
   });
    // =========================
    // EDIT DATA
    // =========================
    $(".btnEditTeam").on("click", function () {
        const action = $(this).data("action");
        const nama = $(this).data("nama");
        const jabatan = $(this).data("jabatan");
        const tentang = $(this).data("tentang");
        const gambar = $(this).data("gambar");

        $("#formTeam").attr("action", action);
        $("#formMethod").val("PUT");

        $("#inputNama").val(nama);
        $("#inputJabatan").val(jabatan);
        $("#inputTentangSaya").val(tentang);

        $("#modalTitle").text("Edit Data Team");

        if (gambar) {
            $("#previewGambar").show();
            $("#gambarLama").attr("src", "/storage/" + gambar);
        } else {
            $("#previewGambar").hide();
        }

        const modal = new bootstrap.Modal(document.getElementById("modalForm"));
        modal.show();
    });

    // =========================
// Konfirmasi Hapus
// =========================
$(document).on("click", ".btnDeleteTeam", function (e) {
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
