<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION["pegawai"])) {
    echo "<script>alert('Harap Login Terlebih Dahulu');</script>";
    echo "<script>location='login.php';</script>";
    exit;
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
        <h1 class="display-4 text-white animated slideInDown mb-4">Riwayat Cuti</h1>
    </div>
</div>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-body">
                <table class="table table-bordered" id="table" style="color: black;">
                    <thead class="bg-primary text-white rounded">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th>Waktu Pengajuan</th>
                            <th>Lampiran</th>
                            <th>Tanggal Awal</th>
                            <th>Tanggal Akhir</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $pegawai_id = $_SESSION['pegawai']['id']; 
                        $no = 1;
                        $query = mysqli_query($koneksi, "SELECT * FROM pengajuancuti WHERE id = '$pegawai_id' ORDER BY idpengajuancuti DESC");

                        if (!$query) {
                            echo "<tr><td colspan='9' class='text-center'>Terjadi kesalahan: " . mysqli_error($koneksi) . "</td></tr>";
                        } elseif (mysqli_num_rows($query) === 0) {
                            echo "<tr><td colspan='9' class='text-center'>Belum ada riwayat cuti</td></tr>";
                        } else {
                            while ($cuti = mysqli_fetch_array($query)) {
                                echo "<tr class='text-center'>";
                                echo "<td>".$no++."</td>";
                                echo "<td>".$cuti['judul']."</td>";
                                echo "<td>".$cuti['deskripsi']."</td>";
                                echo "<td>".$cuti['waktu']."</td>";
                                echo "<td>";
                                echo !empty($cuti['lampiran']) 
                                    ? "<a href='foto/".$cuti['lampiran']."' target='_blank'>Lihat File</a>" 
                                    : "-";
                                echo "</td>";
                                echo "<td>".$cuti['tanggalawal']."</td>";
                                echo "<td>".$cuti['tanggalakhir']."</td>";

                                // Status
                                switch ($cuti['status']) {
                                    case 1:
                                        echo "<td><span class='badge bg-danger'>Menunggu Konfirmasi Admin</span></td>";
                                        break;
                                    case 2:
                                        echo "<td><span class='badge bg-primary'>Disetujui</span></td>";
                                        break;
                                    case 3:
                                        echo "<td><span class='badge bg-secondary'>Selesai</span></td>";
                                        break;
                                    default:
                                        echo "<td><span class='badge bg-dark'>Ditolak</span></td>";
                                        break;
                                }

                                // Aksi
                                echo "<td><a href='detailpengajuancuti.php?id=".$cuti['idpengajuancuti']."' class='btn btn-sm btn-info'>Detail</a></td>";
                                echo "</tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>