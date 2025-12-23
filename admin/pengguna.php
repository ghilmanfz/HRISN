<?php
session_start();
include '../koneksi.php';

// Cek apakah user sudah login sebagai admin
if (!isset($_SESSION["admin"])) {
    echo "<script>alert('Anda harus login sebagai admin');</script>";
    echo "<script>location='../login.php';</script>";
    exit();
}

$ambil = $koneksi->query("SELECT * FROM pengguna WHERE level = 'Pegawai' ORDER BY nama ASC");
?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Data Pengguna/Pegawai</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIP</th>
                        <th>Jabatan</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $nomor = 1; ?>
                    <?php while ($pecah = $ambil->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $nomor; ?></td>
                            <td><?= htmlspecialchars($pecah['nama']); ?></td>
                            <td><?= htmlspecialchars($pecah['nip']); ?></td>
                            <td><?= htmlspecialchars($pecah['jabatan']); ?></td>
                            <td><?= htmlspecialchars($pecah['email']); ?></td>
                            <td><?= htmlspecialchars($pecah['telepon']); ?></td>
                            <td>
                                <span class="badge badge-success">Aktif</span>
                            </td>
                            <td>
                                <a href="index.php?halaman=pegawaidetail&id=<?= $pecah['id']; ?>" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                                <a href="index.php?halaman=pegawaiedit&id=<?= $pecah['id']; ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </td>
                        </tr>
                        <?php $nomor++; ?>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        "language": {
            "lengthMenu": "Tampilkan _MENU_ data per halaman",
            "zeroRecords": "Data tidak ditemukan",
            "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
            "infoEmpty": "Tidak ada data yang tersedia",
            "infoFiltered": "(difilter dari _MAX_ total data)",
            "search": "Cari:",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "Selanjutnya",
                "previous": "Sebelumnya"
            }
        }
    });
});
</script>