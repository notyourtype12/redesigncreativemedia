$(document).ready(function () {
    // =========================
    // TAMBAH DATA
    // =========================
    $("#btnTambahKarya").on("click", function () {
        // reset form
        $("#formKarya")[0].reset();

        // set action ke store
        $("#formKarya").attr("action", "/admin/karyasiswa/store");

        // method kembali POST
        $("#formMethod").val("POST");

        // ubah title modal
        $(".modal-title").text("Tambah Data Karya");

        // sembunyikan preview gambar
        $("#previewGambar").hide();
        $("#gambarLama").attr("src", "");
    });
    // =========================
    // EDIT DATA
    // =========================
    $(".btnEditKarya").on("click", function () {
        const action = $(this).data("action");
        const nama = $(this).data("nama");
        const deskripsi = $(this).data("deskripsi");
        const gambar = $(this).data("gambar");

        $("#formKarya").attr("action", action);
        $("#formMethod").val("PUT");

        $("#inputNama").val(nama);
        $("#inputDeskripsi").val(deskripsi);

        $("#modalTitle").text("Edit Data Karya Siswa");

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
    $(document).on("click", ".btnDeleteKarya", function (e) {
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
