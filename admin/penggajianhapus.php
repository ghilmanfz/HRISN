<?php
$id_penggajian = $_GET['id'];
$koneksi->query("DELETE FROM penggajian WHERE idpenggajian = '$id_penggajian'");

echo "<div class='alert alert-danger'>Data Penggajian Berhasil Dihapus</div>";
echo "<meta http-equiv='refresh' content='1;url=index.php?halaman=penggajiandaftar'>";
?>