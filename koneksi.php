<?php
$koneksi = mysqli_connect("localhost", "root", "", "yanto_official");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>