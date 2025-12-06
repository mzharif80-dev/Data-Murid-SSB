<?php
$conn = mysqli_connect("localhost", "root", "", "ssb");

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>
