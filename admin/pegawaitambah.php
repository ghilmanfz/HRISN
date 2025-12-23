<?php
if ($_SESSION['admin']['level'] != "Admin") {
    echo "<script> alert('Anda Tidak Mempunyai Hak Untuk Mengakses Halaman Ini');</script>";
    echo "<script> location ='index.php';</script>";
}
if (!empty($_POST['level'])) {
    $level = $_POST['level'];
} else {
    $level = "";
}
?>
<h3>Tambah Pegawai</h3>
<br>
<form method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label>NIP</label>
        <input type="number" class="form-control" value="<?php if (!empty($_POST['nip'])) echo $_POST['nip']; ?>" name="nip">
    </div>
    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control" value="<?php if (!empty($_POST['nama'])) echo $_POST['nama']; ?>" name="nama">
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" class="form-control" value="<?php if (!empty($_POST['email'])) echo $_POST['email']; ?>" name="email">
    </div>
    <div class="form-group">
        <label>Jabatan</label>
        <select type="jabatan" class="form-control" name="jabatan">
            <option value="Pegawai">Pegawai</option>
            <option value="Teknisi">Teknisi</option>
            <option value="HRD">HRD</option>
        </select>
    </div>
    <div class="form-group">
        <label>Telepon</label>
        <input type="number" class="form-control" value="<?php if (!empty($_POST['telepon'])) echo $_POST['telepon']; ?>" name="telepon">
    </div>
    <div class="form-group">
        <label>Password</label>
        <input type="text" class="form-control" value="<?php if (!empty($_POST['password'])) echo $_POST['password']; ?>" name="password">
    </div>
    <div class="form-group">
        <label>Alamat</label>
        <textarea class="form-control" name="alamat" id="alamat" rows="10"><?php if (!empty($_POST['alamat'])) echo $_POST['alamat']; ?></textarea>
        <script>
            CKEDITOR.replace('alamat');
        </script>
    </div>
    <div class="form-group">
        <label>Foto</label>
        <div class="letak-input" style="margin-bottom: 10px;">
            <input type="file" class="form-control" name="foto">
        </div>
    </div>
    <button class="btn btn-primary" name="save"><i class="glyphicon glyphicon-saved"></i>Simpan</a></button>
</form>
<br><br>
<?php
if (isset($_POST['save'])) {
    $password = $_POST["password"];
    $ambil = $koneksi->query("SELECT * FROM pengguna
		WHERE email='$_POST[email]' limit 1") or die(mysqli_error($koneksi));
    $akunyangcocok = $ambil->num_rows;
    if ($akunyangcocok == 1) {
        echo "<script>alert('Email Sudah Terdaftar');</script>";
    } else {
        $namafoto = $_FILES['foto']['name'];
        $lokasifoto = $_FILES['foto']['tmp_name'];
        if (!empty($lokasifoto)) {
            move_uploaded_file($lokasifoto, "../foto/" . $namafoto);
            $koneksi->query("INSERT INTO pengguna
            (nip,nama,email,jabatan,telepon,password,alamat,fotoprofil, level)
            VALUES('$_POST[nip]','$_POST[nama]','$_POST[email]','$_POST[jabatan]','$_POST[telepon]','$_POST[password]','$_POST[alamat]','$namafoto','Pegawai')") or die(mysqli_error($koneksi));
        } else {
            $koneksi->query("INSERT INTO pengguna
            (nip,nama,email,jabatan,telepon,password,alamat,fotoprofil, level)
            VALUES('$_POST[nip]','$_POST[nama]','$_POST[email]','$_POST[jabatan]','$_POST[telepon]','$_POST[password]','$_POST[alamat]','Untitled.png','Pegawai')") or die(mysqli_error($koneksi));
        }
        echo "<script>alert('Pegawai Berhasil Di Simpan');</script>";
        echo "<script>location='index.php?halaman=pegawaidaftar';</script>";
    }
}

?>