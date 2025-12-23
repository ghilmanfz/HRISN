<?php
session_start();
include '../koneksi.php';

// Cek apakah user sudah login sebagai admin
if (!isset($_SESSION["admin"])) {
    echo "<script>alert('Anda harus login sebagai admin');</script>";
    echo "<script>location='../login.php';</script>";
    exit();
}

// Query untuk mendapatkan statistik absensi
$bulan_ini = date('Y-m');

// Pegawai yang sering telat (berdasarkan status absen masuk yang telat)
$pegawai_telat = $koneksi->query("SELECT p.nama, p.nip, COUNT(*) as jumlah_telat 
                                  FROM absensi a 
                                  INNER JOIN pengguna p ON a.idpengguna = p.id 
                                  WHERE DATE_FORMAT(a.tanggal, '%Y-%m') = '$bulan_ini' 
                                  AND a.absenmasukstatus LIKE '%telat%' 
                                  GROUP BY a.idpengguna 
                                  ORDER BY jumlah_telat DESC 
                                  LIMIT 5");

// Pegawai yang sering izin (berdasarkan pengajuan cuti yang disetujui)
$pegawai_izin = $koneksi->query("SELECT p.nama, p.nip, COUNT(*) as jumlah_izin 
                                 FROM pengajuancuti pc 
                                 INNER JOIN pengguna p ON pc.id = p.id 
                                 WHERE MONTH(pc.tanggalawal) = MONTH(CURDATE()) 
                                 AND YEAR(pc.tanggalawal) = YEAR(CURDATE()) 
                                 AND pc.status = '2' 
                                 GROUP BY pc.id 
                                 ORDER BY jumlah_izin DESC 
                                 LIMIT 5");

// Pegawai rajin (berdasarkan status absensi yang lengkap)
$pegawai_rajin = $koneksi->query("SELECT p.nama, p.nip, COUNT(*) as jumlah_hadir 
                                  FROM absensi a 
                                  INNER JOIN pengguna p ON a.idpengguna = p.id 
                                  WHERE DATE_FORMAT(a.tanggal, '%Y-%m') = '$bulan_ini' 
                                  AND a.absenmasuk != '' AND a.absenpulang != '' 
                                  GROUP BY a.idpengguna 
                                  ORDER BY jumlah_hadir DESC 
                                  LIMIT 5");

// Pegawai dengan lembur terbanyak
$pegawai_lembur = $koneksi->query("SELECT p.nama, p.nip, SUM(CAST(pg.lembur AS DECIMAL(10,2))) as total_lembur 
                                   FROM penggajian pg 
                                   INNER JOIN pengguna p ON pg.id = p.id 
                                   WHERE pg.tahun = YEAR(CURDATE()) 
                                   GROUP BY pg.id 
                                   ORDER BY total_lembur DESC 
                                   LIMIT 5");
?>

<div class="row">
    <!-- Pegawai Sering Telat -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-danger">Pegawai Sering Telat</h6>
            </div>
            <div class="card-body">
                <?php if ($pegawai_telat->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>NIP</th>
                                    <th>Jumlah Telat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($telat = $pegawai_telat->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($telat['nama']) ?></td>
                                        <td><?= htmlspecialchars($telat['nip']) ?></td>
                                        <td><span class="badge badge-danger"><?= $telat['jumlah_telat'] ?></span></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Tidak ada data pegawai yang telat bulan ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Pegawai Sering Izin -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-warning">Pegawai Sering Izin</h6>
            </div>
            <div class="card-body">
                <?php if ($pegawai_izin->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>NIP</th>
                                    <th>Jumlah Izin</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($izin = $pegawai_izin->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($izin['nama']) ?></td>
                                        <td><?= htmlspecialchars($izin['nip']) ?></td>
                                        <td><span class="badge badge-warning"><?= $izin['jumlah_izin'] ?></span></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Tidak ada data pegawai yang izin bulan ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Pegawai Rajin -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success">Pegawai Rajin</h6>
            </div>
            <div class="card-body">
                <?php if ($pegawai_rajin->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>NIP</th>
                                    <th>Jumlah Hadir</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($rajin = $pegawai_rajin->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($rajin['nama']) ?></td>
                                        <td><?= htmlspecialchars($rajin['nip']) ?></td>
                                        <td><span class="badge badge-success"><?= $rajin['jumlah_hadir'] ?></span></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Tidak ada data absensi bulan ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Pegawai Lembur Terbanyak -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-info">Pegawai Lembur Terbanyak</h6>
            </div>
            <div class="card-body">
                <?php if ($pegawai_lembur->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>NIP</th>
                                    <th>Total Lembur</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($lembur = $pegawai_lembur->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($lembur['nama']) ?></td>
                                        <td><?= htmlspecialchars($lembur['nip']) ?></td>
                                        <td><span class="badge badge-info">Rp <?= number_format($lembur['total_lembur'] ?: 0, 0, ',', '.') ?></span></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Tidak ada data lembur tahun ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>