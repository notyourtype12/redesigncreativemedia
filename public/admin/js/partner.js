$(document).ready(function () {
    // =========================
    // TAMBAH DATA
    // =========================
    $("#btnTambahPartner").on("click", function () {
        // reset form
        $("#formPartner")[0].reset();

        // set action ke store
        $("#formPartner").attr("action", "/admin/partner/store");

        // method kembali POST
        $("#formMethod").val("POST");

        // ubah title modal
        $(".modal-title").text("Tambah Data Partner");

        // sembunyikan preview gambar
        $("#previewGambar").hide();
        $("#gambarLama").attr("src", "");
    });
    // =========================
    // EDIT DATA
    // =========================
    $(".btnEditPartner").on("click", function () {
        const action = $(this).data("action");
        const nama = $(this).data("nama");
        const tautan = $(this).data("tautan");
        const image = $(this).data("image");

        $("#formPartner").attr("action", action);
        $("#formMethod").val("PUT");

        $("#inputNama").val(nama);
        $("#inputTautan").val(tautan);

        $("#modalTitle").text("Edit Data Partner");

        if (image) {
            $("#previewGambar").show();
            $("#gambarLama").attr("src", "/storage/" + image);
        } else {
            $("#previewGambar").hide();
        }

        const modal = new bootstrap.Modal(document.getElementById("modalForm"));
        modal.show();
    });

    // =========================
    // Konfirmasi Hapus
    // =========================
    $(document).on("click", ".btnDeletePartner", function (e) {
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
