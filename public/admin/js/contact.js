

document.addEventListener("DOMContentLoaded", function(){

/* =========================
   SEARCH AUTO SUBMIT
========================= */

const searchInput = document.getElementById('searchInput');
const searchForm  = document.getElementById('searchForm');

let timeout = null;

if(searchInput){

searchInput.addEventListener('input', function(){

clearTimeout(timeout);

timeout = setTimeout(function(){

searchForm.submit();

}, 500);

});

}


/* =========================
   BUTTON TAMBAH CONTACT
========================= */

const btnTambah = document.querySelector('[data-bs-target="#modalForm"]');
const form = document.getElementById('formContact');
const modalTitle = document.querySelector('.modal-title');

if(btnTambah){

btnTambah.addEventListener('click', function(){

form.reset();

modalTitle.innerText = "Tambah Contact";

document.getElementById('formMethod').value = "POST";

form.action = window.contactStoreUrl;

});

}


/* =========================
   BUTTON EDIT CONTACT
========================= */

const btnEdit = document.querySelectorAll('.btnEditContact');

btnEdit.forEach(function(button){

button.addEventListener('click', function(){

let daerah = this.dataset.daerah;
let jalan = this.dataset.jalan;
let kantor = this.dataset.kantor;
let person = this.dataset.person;
let nama_person = this.dataset.nama_person;
let email = this.dataset.email;
let maps = this.dataset.maps;
let action = this.dataset.action;

modalTitle.innerText = "Edit Contact";

document.getElementById('inputDaerah').value = daerah;
document.getElementById('inputJalan').value = jalan;
document.getElementById('inputKantor').value = kantor;
document.getElementById('inputPerson').value = person;
document.getElementById('inputNamaPerson').value = nama_person;
document.getElementById('inputEmail').value = email;
document.getElementById("inputMaps").value = maps;

form.action = action;

document.getElementById('formMethod').value = "PUT";

let modal = new bootstrap.Modal(document.getElementById('modalForm'));

modal.show();

});

});

$(document).on("click", ".btnDeleteContact", function (e) {
    const nama = $(this).data("daerah");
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
