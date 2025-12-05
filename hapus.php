<?php
include "../config/koneksi.php";
mysqli_query($koneksi,"DELETE FROM produk WHERE id_produk='$_GET[id]'");
header("Location: index.php");
?>