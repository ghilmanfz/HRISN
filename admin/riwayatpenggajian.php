<h3> Riwayat Penggajian Pegawai</h3>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow mb-4">
            <div class="card-body">
                <form method="GET" class="mb-3">
                    <input type="hidden" name="halaman" value="riwayat_penggajian">
                    <div class="form-row align-items-center">
                        <div class="col-auto">
                            <label class="mr-2">Pilih Pegawai:</label>
                        </div>
                        <div class="col-md-3">
                            <select class="form-control" name="id_pegawai">
                                <option value="">-- Semua Pegawai --</option>
                                <?php
                                $ambil_pegawai = $koneksi->query("SELECT id, nama FROM pengguna ORDER BY nama ASC");
                                while ($pecah_pegawai = $ambil_pegawai->fetch_assoc()) {
                                    $selected = (isset($_GET['id_pegawai']) && $_GET['id_pegawai'] == $pecah_pegawai['id']) ? 'selected' : '';
                                    echo "<option value='" . $pecah_pegawai['id'] . "' " . $selected . ">" . htmlspecialchars($pecah_pegawai['nama']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">Tampilkan</button>
                        </div>
                    </div>
                </form>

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
                            $where_clause = "";
                            if (isset($_GET['id_pegawai']) && $_GET['id_pegawai'] != "") {
                                $id_pegawai_terpilih = $_GET['id_pegawai'];
                                $where_clause = "WHERE pg.id = '$id_pegawai_terpilih'";
                            }

                            $ambil_riwayat = $koneksi->query("SELECT pg.*, p.nama
                                                            FROM penggajian pg
                                                            INNER JOIN pengguna p ON pg.id = p.id
                                                            $where_clause
                                                            ORDER BY pg.tahun DESC,
                                                                     CASE pg.bulan
                                                                         WHEN 'Januari' THEN 1
                                                                         WHEN 'Februari' THEN 2
                                                                         WHEN 'Maret' THEN 3
                                                                         WHEN 'April' THEN 4
                                                                         WHEN 'Mei' THEN 5
                                                                         WHEN 'Juni' THEN 6
                                                                         WHEN 'Juli' THEN 7
                                                                         WHEN 'Agustus' THEN 8
                                                                         WHEN 'September' THEN 9
                                                                         WHEN 'Oktober' THEN 10
                                                                         WHEN 'November' THEN 11
                                                                         WHEN 'Desember' THEN 12
                                                                         ELSE 13
                                                                     END DESC");
                            while ($data_riwayat = $ambil_riwayat->fetch_assoc()) {
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($data_riwayat['nama']); ?></td>
                                <td><?= htmlspecialchars($data_riwayat['tahun']); ?></td>
                                <td><?= htmlspecialchars($data_riwayat['bulan']); ?></td>
                                <td><?= htmlspecialchars($data_riwayat['gaji']); ?></td>
                                <td><?= htmlspecialchars($data_riwayat['lembur']); ?></td>
                                <td><?= htmlspecialchars($data_riwayat['potongan']); ?></td>
                                <td><?= htmlspecialchars($data_riwayat['totalakhir']); ?></td>
                                <td><?= htmlspecialchars($data_riwayat['catatan']); ?></td>
                                <td>
                                    <a href="index.php?halaman=cetakslipgaji&idpenggajian=<?= $data_riwayat['idpenggajian']; ?>"
                                        class="btn btn-info btn-sm" target="_blank">Cetak Slip</a>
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