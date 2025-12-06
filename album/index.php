<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Album Pemain</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-10">

<div class="max-w-4xl mx-auto">

    <div class="flex justify-between items-center mb-5">
        <h1 class="text-3xl font-bold">Data Murid</h1>

        <button onclick="openModal()" 
            class="bg-blue-600 text-white px-4 py-2 rounded shadow">
            + Tambah Data
        </button>
    </div>

    <div id="dataTable"></div>
</div>


<!-- Modal -->
<div id="modal"
    class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center">

    <div class="bg-white p-6 rounded-xl w-96 shadow-xl">

        <h2 id="modalTitle" class="text-xl font-semibold mb-4">Data Baru</h2>

        <form id="formMurid" enctype="multipart/form-data">

            <input type="hidden" name="id" id="id">

            <label>Foto</label>
            <input type="file" name="foto" id="foto" class="w-full border p-2 rounded" accept="image/*">
            <img id="preview" class="w-32 mt-2 hidden rounded" />

            <label class="block mt-2">Nama</label>
            <input type="text" name="nama" id="nama" class="w-full border p-2 rounded">

            <label class="block mt-2">Tempat Lahir</label>
            <input type="text" name="tempat" id="tempat" class="w-full border p-2 rounded">

            <label class="block mt-2">Tanggal Lahir</label>
            <input type="date" name="tanggal" id="tanggal" class="w-full border p-2 rounded">

            <label class="block mt-2">NISN</label>
            <input type="text" name="nisn" id="nisn" class="w-full border p-2 rounded">

            <button class="w-full bg-blue-600 text-white py-2 mt-4 rounded">Simpan</button>
        </form>

        <button onclick="closeModal()" 
            class="mt-3 w-full bg-gray-300 py-2 rounded">
            Batal
        </button>
    </div>
</div>


<script>

// preview foto
document.getElementById("foto").addEventListener("change", (e) => {
    const img = document.getElementById("preview");
    img.src = URL.createObjectURL(e.target.files[0]);
    img.classList.remove("hidden");
});

// buka modal
function openModal() {
    document.getElementById("modal").classList.remove("hidden");
    document.getElementById("formMurid").reset();
    document.getElementById("preview").classList.add("hidden");

    // PENTING: kosongkan ID (biar tambah data tidak ikut id lama)
    document.getElementById("id").value = "";
}

// tutup modal
function closeModal() {
    document.getElementById("modal").classList.add("hidden");
}

// load tabel awal
function loadData() {
    fetch("ajax.php?action=read")
        .then(res => res.text())
        .then(html => document.getElementById("dataTable").innerHTML = html);
}
loadData();


// submit
document.getElementById("formMurid").addEventListener("submit", function(e) {
    e.preventDefault();

    const data = new FormData(this);

    fetch("ajax.php", {
        method: "POST",
        body: data
    })
    .then(res => res.text())
    .then(msg => {
        alert(msg);
        closeModal();
        loadData();
    });
});


// edit
function editData(id) {
    fetch("ajax.php?action=get&id=" + id)
    .then(r => r.json())
    .then(d => {
        openModal();

        document.getElementById("id").value = d.id;
        document.getElementById("nama").value = d.nama;
        document.getElementById("tempat").value = d.tempat_lahir;
        document.getElementById("tanggal").value = d.tanggal_lahir;
        document.getElementById("nisn").value = d.nisn;

        if (d.foto) {
            const preview = document.getElementById("preview");
            preview.src = "uploads/" + d.foto;
            preview.classList.remove("hidden");
        }
    });
}


// hapus
function deleteData(id) {
    if (confirm("Yakin mau dihapus?")) {
        fetch("ajax.php?action=delete&id=" + id)
        .then(r => r.text())
        .then(msg => {
            alert(msg);
            loadData();
        });
    }
}

</script>

</body>
</html>