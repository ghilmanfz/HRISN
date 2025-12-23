<?php
session_start();
include '../koneksi.php';

// Cek apakah user sudah login sebagai admin
if (!isset($_SESSION["admin"])) {
    echo "<script>alert('Anda harus login sebagai admin');</script>";
    echo "<script>location='../login.php';</script>";
    exit();
}
?>

<h3> Edit Data Penggajian</h3>

<?php
$id_penggajian = $_GET['id'];
$ambil = $koneksi->query("SELECT penggajian.*, pengguna.nama
                            FROM penggajian
                            INNER JOIN pengguna ON penggajian.id = pengguna.id
                            WHERE idpenggajian = '$id_penggajian'");
$pecah = $ambil->fetch_assoc();
?>

<form method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label>Nama Pegawai</label>
        <select class="form-control" name="id_pegawai" required>
            <option value="<?= $pecah['id']; ?>"><?= htmlspecialchars($pecah['nama']); ?></option>
            <?php
            $ambil_pegawai = $koneksi->query("SELECT id, nama FROM pengguna WHERE id != '" . $pecah['id'] . "'");
            while ($pecah_pegawai = $ambil_pegawai->fetch_assoc()) {
                echo "<option value='" . $pecah_pegawai['id'] . "'>" . htmlspecialchars($pecah_pegawai['nama']) . "</option>";
            }
            ?>
        </select>
    </div>
    <div class="form-group">
        <label>Tahun</label>
        <input type="text" class="form-control" name="tahun" value="<?= htmlspecialchars($pecah['tahun']); ?>" required>
    </div>
    <div class="form-group">
        <label>Bulan</label>
        <select class="form-control" name="bulan" required>
            <option value="<?= htmlspecialchars($pecah['bulan']); ?>"><?= htmlspecialchars($pecah['bulan']); ?></option>
            <option value="Januari" <?= ($pecah['bulan'] == 'Januari') ? 'selected' : ''; ?>>Januari</option>
            <option value="Februari" <?= ($pecah['bulan'] == 'Februari') ? 'selected' : ''; ?>>Februari</option>
            <option value="Maret" <?= ($pecah['bulan'] == 'Maret') ? 'selected' : ''; ?>>Maret</option>
            <option value="April" <?= ($pecah['bulan'] == 'April') ? 'selected' : ''; ?>>April</option>
            <option value="Mei" <?= ($pecah['bulan'] == 'Mei') ? 'selected' : ''; ?>>Mei</option>
            <option value="Juni" <?= ($pecah['bulan'] == 'Juni') ? 'selected' : ''; ?>>Juni</option>
            <option value="Juli" <?= ($pecah['bulan'] == 'Juli') ? 'selected' : ''; ?>>Juli</option>
            <option value="Agustus" <?= ($pecah['bulan'] == 'Agustus') ? 'selected' : ''; ?>>Agustus</option>
            <option value="September" <?= ($pecah['bulan'] == 'September') ? 'selected' : ''; ?>>September</option>
            <option value="Oktober" <?= ($pecah['bulan'] == 'Oktober') ? 'selected' : ''; ?>>Oktober</option>
            <option value="November" <?= ($pecah['bulan'] == 'November') ? 'selected' : ''; ?>>November</option>
            <option value="Desember" <?= ($pecah['bulan'] == 'Desember') ? 'selected' : ''; ?>>Desember</option>
        </select>
    </div>
    <div class="form-group">
        <label>Gaji Pokok</label>
        <input type="text" class="form-control" name="gaji" value="<?= htmlspecialchars($pecah['gaji']); ?>">
    </div>
    <div class="form-group">
        <label>Lembur</label>
        <input type="text" class="form-control" name="lembur" value="<?= htmlspecialchars($pecah['lembur']); ?>">
    </div>
    <div class="form-group">
        <label>Potongan</label>
        <input type="text" class="form-control" name="potongan" value="<?= htmlspecialchars($pecah['potongan']); ?>">
    </div>
    <div class="form-group">
        <label>Catatan</label>
        <input type="text" class="form-control" name="catatan" value="<?= htmlspecialchars($pecah['catatan']); ?>">
    </div>
    <button class="btn btn-primary" name="ubah">Ubah</button>
</form>

<?php
if (isset($_POST['ubah'])) {
    $id_pegawai = $_POST['id_pegawai'];
    $tahun = $_POST['tahun'];
    $bulan = $_POST['bulan'];
    $gaji = $_POST['gaji'];
    $lembur = $_POST['lembur'];
    $potongan = $_POST['potongan'];
    $totalakhir = (float)$gaji + (float)$lembur - (float)$potongan; 
    $catatan = $_POST['catatan'];

    $koneksi->query("UPDATE penggajian SET
                        id = '$id_pegawai',
                        tahun = '$tahun',
                        bulan = '$bulan',
                        gaji = '$gaji',
                        lembur = '$lembur',
                        potongan = '$potongan',
                        totalakhir = '$totalakhir',
                        catatan = '$catatan'
                        WHERE idpenggajian = '$id_penggajian'");

    echo "<div class='alert alert-danger'>Data Penggajian Berhasil Diubah</div>";
    echo "<meta http-equiv='refresh' content='1;url=index.php?halaman=penggajiandaftar'>";
}
?>