<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION["pegawai"])){
    echo "<script>alert('Harap Login Terlebih Dahulu');</script>";
    echo "<script> location='login.php'; </script>";
}

$id_pegawai = $_SESSION['pegawai']['id'];

$ambil_penggajian = $koneksi->query("SELECT idpenggajian, bulan, tahun, totalakhir
                                      FROM penggajian
                                      WHERE id = '$id_pegawai'
                                      ORDER BY tahun DESC, bulan DESC");
?>

<?php include 'header.php' ?>

<style>
.fc-event-image {
    cursor: pointer;
}

.payroll-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.payroll-table th,
.payroll-table td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
}

.payroll-table th {
    background-color: #f2f2f2;
}

.cetak-button {
    background-color: #007bff;
    color: white;
    border: none;
    padding: 8px 12px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 14px;
    cursor: pointer;
    border-radius: 4px;
}

.container-payroll {
    margin-top: 30px;
}
</style>

<div class="container-fluid page-header mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center">
        <h1 class="display-4 text-white animated slideInDown mb-4">Pengajuan Cuti</h1>
    </div>
</div>

<div class="container container-payroll">
    <h2>Riwayat Gaji Anda</h2>

    <?php if ($ambil_penggajian->num_rows > 0): ?>
    <table class="payroll-table">
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Tahun</th>
                <th>Total Gaji</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($data_gaji = $ambil_penggajian->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($data_gaji['bulan']); ?></td>
                <td><?php echo htmlspecialchars($data_gaji['tahun']); ?></td>
                <td>Rp <?php echo htmlspecialchars(number_format($data_gaji['totalakhir'], 0, ',', '.')); ?></td>
                <td>
                    <a href="cetakslipgaji.php?idpenggajian=<?php echo $data_gaji['idpenggajian']; ?>" target="_blank"
                        class="cetak-button">Cetak Slip</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p>Belum ada data gaji yang tersedia.</p>
    <?php endif; ?>
</div>

<?php include'footer.php' ?>