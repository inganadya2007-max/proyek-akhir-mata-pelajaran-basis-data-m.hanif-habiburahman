<?php include "../config/koneksi.php";

$id = $_GET['id'];
$d = mysqli_fetch_array(mysqli_query($koneksi,"SELECT * FROM produk WHERE id_produk='$id'"));
?>
<link rel="stylesheet" href="../assets/style.css">

<h2>Edit Produk</h2>

<form method="post">

Nama Produk:<br>
<input type="text" name="nama" value="<?= $d['nama_produk'] ?>"><br><br>

Harga:<br>
<input type="number" name="harga" value="<?= $d['harga'] ?>"><br><br>

Stok:<br>
<input type="number" name="stok" value="<?= $d['stok'] ?>"><br><br>

<button class="btn-modern" name="update">Update</button>

</form>

<?php
if(isset($_POST['update'])){
    mysqli_query($koneksi,
    "UPDATE produk SET 
        nama_produk='$_POST[nama]',
        harga='$_POST[harga]',
        stok='$_POST[stok]'
    WHERE id_produk='$id'");

    header("Location: index.php");
}
?>