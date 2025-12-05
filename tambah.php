<?php include "../config/koneksi.php"; ?>
<link rel="stylesheet" href="../assets/style.css">

<h2>Tambah Produk</h2>

<form method="post">
    Nama Produk:<br>
    <input type="text" name="nama"><br><br>

    Harga:<br>
    <input type="number" name="harga"><br><br>

    Stok:<br>
    <input type="number" name="stok"><br><br>

    <button class="btn-modern" name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    mysqli_query($koneksi,"INSERT INTO produk VALUES(
        '$post[id]',
        '$_POST[nama]',
        '$_POST[harga]',
        '$_POST[stok]'
    )");
    header("Location: index.php");
}
?>