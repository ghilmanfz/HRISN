<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION["pegawai"])){
    echo "<script>alert('Harap Login terlebih dahulu ! ');</script>";
    echo "<script>location='login.php';</script>";   
}


if (!isset($_GET['id'])){
    echo "<script>alert('Data tak tersedia ! ');</script>";
    echo "<script>location='pengajuancuti.php';</script>";  
}

$idpengajuancuti = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM pengajuancuti WHERE idpengajuancuti = '$idpengajuancuti' ");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tak tersedia ! ');</script>";
    echo "<script>location='pengajuancuti.php';</script>"; 
}

?>


<?php include 'header.php'; ?>


<style>
.fc-event-image {
    cursor: pointer;
}
</style>

<div class="container-fluid page-header mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center">
        <h1 class="display-4 text-white animated slideInDown mb-4">Detail Pengajuan Cuti </h1>
    </div>
</div>

<div class="d-flex justify-content-center align-items-center shadow p-3">
    <div class="container mt-5 ">
        <h2 class="mb-4 text-center">Detail Pengajuan Cuti</h2>
        <table class="table table-bordered p-3 mx-2 my-4">
            <tr>
                <th class="col">Judul</th>
                <td><?= htmlspecialchars($data['judul']) ?></td>
            </tr>
            <tr>
                <th>Deskripsi</th>
                <td><?= htmlspecialchars($data['deskripsi']) ?></td>
            </tr>
            <tr>
                <th>Waktu Pengajuan</th>
                <td><?= htmlspecialchars($data['waktu']) ?></td>
            </tr>
            <tr>
                <th>Tanggal Awal</th>
                <td><?= htmlspecialchars($data['tanggalawal']) ?></td>
            </tr>
            <tr>
                <th>Tanggal Akhir</th>
                <td class="" style="font: bold;"> <?= htmlspecialchars($data['tanggalakhir']) ?></td>
            </tr>

            <?php 
                $tanggalawalstr = $data['tanggalawal'];
                $tanggalakhirstr = $data['tanggalakhir'];
                $format = 'Y-m-d';

                $tanggalawal = DateTime::createFromFormat($format, $tanggalawalstr);
                $tanggalakhir = DateTime::createFromFormat($format, $tanggalakhirstr);

                if ($tanggalawal && $tanggalakhir){
                    $selisih = $tanggalawal->diff($tanggalakhir);
                    $totalcuti = $selisih->days + 1;
                } else {
                    $totalcuti = 'Format tanggal tidak valid! ';
                }

                ?>
            <tr>
                <th>Total Cuti</th>
                <td class="fw-bold"><?= htmlspecialchars($totalcuti)?> Hari </td>
            </tr>


            <tr>
                <th>Lampiran</th>
                <td>
                    <?php if (!empty($data['lampiran'])): ?>
                    <img src="foto/<?= htmlspecialchars($data['lampiran'])?>" alt="Lampiran" width="300">
                    <a href="foto/<?= htmlspecialchars($data['lampiran']) ?>" target="_blank">Lihat Foto</a>
                    <?php else: ?>
                    Tidak ada lampiran
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    <?php
                    switch ($data['status']) {
                        case 1: echo "<span class='badge bg-danger'>Menunggu Konfirmasi</span>"; break;
                        case 2: echo "<span class='badge bg-primary'>Disetujui</span>"; break;
                        case 3: echo "<span class='badge bg-secondary'>Selesai</span>"; break;
                        default: echo "<span class='badge bg-dark'>Ditolak</span>"; break;
                    }
                ?>
                </td>
            </tr>
        </table>
        <a href="riwayatcuti.php" class="btn btn-primary">Kembali</a>
    </div>
</div>



<?php include 'footer.php'; ?>