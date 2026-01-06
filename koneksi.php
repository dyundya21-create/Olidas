<?php
$koneksi = mysqli_connect("localhost", "root", "", "akademik_idayyyy");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
