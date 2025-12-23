<h3> Daftar Data Penggajian</h3>

<a href="index.php?halaman=penggajiantambah" class="btn btn-primary mb-3">Tambah Data Penggajian</a>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pegawai</th>
                                <th>Tahun</th>
                                <th>Bulan</th>
                                <th>Gaji Pokok</th>
                                <th>Lembur</th>
                                <th>Potongan</th>
                                <th>Total Akhir</th>
                                <th>Catatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $ambil = $koneksi->query("SELECT penggajian.*, pengguna.nama
                                                    FROM penggajian
                                                    INNER JOIN pengguna ON penggajian.id = pengguna.id");
                            while ($data = $ambil->fetch_assoc()) {
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($data['nama']); ?></td>
                                <td><?= $data['tahun']; ?></td>
                                <td><?= htmlspecialchars($data['bulan']); ?></td>
                                <td><?= rupiah($data['gaji']); ?></td>
                                <td><?= rupiah($data['lembur']); ?></td>
                                <td><?= rupiah($data['potongan']); ?></td>
                                <td><?= rupiah($data['totalakhir']); ?></td>
                                <td><?= htmlspecialchars($data['catatan']); ?></td>
                                <td class="">
                                    <a href="index.php?halaman=penggajianedit&id=<?= $data['idpenggajian']; ?>"
                                        class="btn btn-warning btn-sm m-1">Edit</a>
                                    <a href="index.php?halaman=penggajianhapus&id=<?= $data['idpenggajian']; ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>