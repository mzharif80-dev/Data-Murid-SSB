<?php
include "db.php";

// Upload foto
function upload_foto() {
    if (!isset($_FILES['foto']) || $_FILES['foto']['error'] == 4) {
        return null;
    }

    $allowed = ['jpg', 'jpeg', 'png'];
    $namaAsli = $_FILES['foto']['name'];
    $ukuran = $_FILES['foto']['size'];
    $ext = strtolower(pathinfo($namaAsli, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        echo "Format foto harus JPG/PNG";
        exit;
    }

    if ($ukuran > 2 * 1024 * 1024) {
        echo "Ukuran foto maksimal 2MB";
        exit;
    }

    $namaBaru = time() . "." . $ext;
    move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $namaBaru);

    return $namaBaru;
}


// READ
if (isset($_GET['action']) && $_GET['action'] === 'read') {
    $data = mysqli_query($conn, "SELECT * FROM murid ORDER BY id DESC");

    echo "
    <table class='w-full bg-white shadow-md rounded-lg overflow-hidden'>
        <tr class='bg-blue-600 text-white text-center'>
            <th class='p-3'>Foto</th>
            <th class='p-3'>Nama</th>
            <th class='p-3'>Tempat / Tgl Lahir</th>
            <th class='p-3'>NISN</th>
            <th class='p-3'></th>
        </tr>
    ";

    while ($r = mysqli_fetch_assoc($data)) {
        $tgl = date('d M Y', strtotime($r['tanggal_lahir']));

        echo "
        <tr class='border-b text-center'>
            <td class='p-3'>
                <img src='uploads/$r[foto]' class='w-16 h-16 object-cover rounded mx-auto shadow'>
            </td>

            <td class='p-3 font-semibold'>$r[nama]</td>

            <td class='p-3'>
                $r[tempat_lahir]<br>
                <span class='text-gray-500 text-sm'>$tgl</span>
            </td>

            <td class='p-3'>$r[nisn]</td>

            <td class='p-3 flex gap-2 justify-center'>
                <button 
                    onclick='editData($r[id])'
                    class='bg-yellow-400 hover:bg-yellow-500 px-3 py-1 rounded'
                >Edit</button>

                <button 
                    onclick='deleteData($r[id])'
                    class='bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded'
                >Hapus</button>
            </td>
        </tr>
        ";
    }

    echo "</table>";
    exit;
}


// GET ONE
if (isset($_GET['action']) && $_GET['action'] === 'get') {
    $id = $_GET['id'];
    $q = mysqli_query($conn, "SELECT * FROM murid WHERE id=$id");
    echo json_encode(mysqli_fetch_assoc($q));
    exit;
}


// DELETE
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM murid WHERE id=$id");
    echo "Data berhasil dihapus.";
    exit;
}


// INSERT / UPDATE
$id = $_POST['id'] ?? "";
$nama = $_POST['nama'];
$tempat = $_POST['tempat'];
$tgl = $_POST['tanggal'];
$nisn = $_POST['nisn'];

$foto = upload_foto();

if ($id == "") {

    mysqli_query($conn, "
        INSERT INTO murid (nama, tempat_lahir, tanggal_lahir, nisn, foto)
        VALUES ('$nama', '$tempat', '$tgl', '$nisn', '$foto')
    ");

    echo "Data berhasil ditambahkan.";

} else {

    if ($foto == null) {
        mysqli_query($conn, "
            UPDATE murid SET
                nama='$nama',
                tempat_lahir='$tempat',
                tanggal_lahir='$tgl',
                nisn='$nisn'
            WHERE id=$id
        ");
    } else {
        mysqli_query($conn, "
            UPDATE murid SET
                nama='$nama',
                tempat_lahir='$tempat',
                tanggal_lahir='$tgl',
                nisn='$nisn',
                foto='$foto'
            WHERE id=$id
        ");
    }

    echo "Data berhasil diperbarui.";
}
?>
