<h3> Tambah Data Penggajian</h3>

<form method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label>Nama Pegawai</label>
        <select class="form-control" name="id_pegawai" required>
            <option value="">-- Pilih Pegawai --</option>
            <?php
            $ambil_pegawai = $koneksi->query("SELECT id, nama FROM pengguna");
            while ($pecah_pegawai = $ambil_pegawai->fetch_assoc()) {
                echo "<option value='" . $pecah_pegawai['id'] . "'>" . htmlspecialchars($pecah_pegawai['nama']) . "</option>";
            }
            ?>
        </select>
    </div>
    <div class="form-group">
        <label>Tahun</label>
        <input type="text" class="form-control" name="tahun" required>
    </div>
    <div class="form-group">
        <label>Bulan</label>
        <select class="form-control" name="bulan" required>
            <option value="">-- Pilih Bulan --</option>
            <option value="Januari">Januari</option>
            <option value="Februari">Februari</option>
            <option value="Maret">Maret</option>
            <option value="April">April</option>
            <option value="Mei">Mei</option>
            <option value="Juni">Juni</option>
            <option value="Juli">Juli</option>
            <option value="Agustus">Agustus</option>
            <option value="September">September</option>
            <option value="Oktober">Oktober</option>
            <option value="November">November</option>
            <option value="Desember">Desember</option>
        </select>
    </div>
    <div class="form-group">
        <label>Gaji Pokok</label>
        <input type="text" class="form-control" name="gaji" value="0">
    </div>
    <div class="form-group">
        <label>Lembur</label>
        <input type="text" class="form-control" name="lembur" value="0">
    </div>
    <div class="form-group">
        <label> Potongan</label>
        <input type="text" class="form-control" name="potongan" value="0">
    </div>
    <div class="form-group">
        <label>Catatan</label>
        <input type="text" class="form-control" name="catatan">
    </div>
    <button class="btn btn-primary" name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    $id_pegawai = $_POST['id_pegawai'];
    $tahun = $_POST['tahun'];
    $bulan = $_POST['bulan'];
    $gaji = $_POST['gaji'];
    $lembur = $_POST['lembur'];
    $potongan = $_POST['potongan'];
    $totalakhir = (float)$gaji + (float)$lembur - (float)$potongan; // Pastikan dihitung sebagai angka
    $catatan = $_POST['catatan'];

    $koneksi->query("INSERT INTO penggajian (id, tahun, bulan, gaji, lembur, totalakhir, catatan)
                        VALUES ('$id_pegawai', '$tahun', '$bulan', '$gaji', '$lembur', '$totalakhir', '$catatan')");

    echo "<div class='alert alert-info'>Data Penggajian Berhasil Disimpan</div>";
    echo "<meta http-equiv='refresh' content='1;url=index.php?halaman=penggajiandaftar'>";
}
?>