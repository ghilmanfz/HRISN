<h3> Pengajuan Cuti Karyawan</h3>

<br>

<?php if (isset($_GET['status_berhasil'])): ?>
<div class="alert alert-success">Status pengajuan cuti berhasil diubah.</div>
<?php endif; ?>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered gap-5" id="table">
                        <thead class="fw-bold">
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>NIP</th>
                                <th>Jabatan</th>
                                <th>Waktu Pengajuan</th>
                                <th>Judul Pengajuan</th>
                                <th>Deskripsi</th>
                                <th>Tanggal Awal Cuti</th>
                                <th>Tanggal Akhir Cuti</th>
                                <th>Total Cuti</th>
                                <th>Lampiran</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="table table-bordered">
                            <?php
                            $ambil = $koneksi->query("SELECT pengajuancuti.*, pengguna.nip, pengguna.nama, pengguna.jabatan FROM pengajuancuti INNER JOIN pengguna ON pengajuancuti.id = pengguna.id");
                            while ($data = $ambil->fetch_assoc()) {
                            ?>
                            <tr>
                                <td><?= $data['idpengajuancuti'] ?></td>
                                <td><?= htmlspecialchars($data['nama']) ?></td>
                                <td><?= htmlspecialchars($data['nip']) ?></td>
                                <td><?= htmlspecialchars($data['jabatan']) ?></td>
                                <td><?= $data['waktu'] ?></td>
                                <td><?= htmlspecialchars($data['judul']) ?></td>
                                <td><?= htmlspecialchars($data['deskripsi']) ?></td>
                                <td><?= $data['tanggalawal'] ?></td>
                                <td><?= $data['tanggalakhir'] ?></td>
                                <td>
                                    <?php
                                        $tanggalawalstr = $data['tanggalawal'];
                                        $tanggalakhirstr = $data['tanggalakhir'];
                                        $format = 'Y-m-d';

                                        $tanggalawal = DateTime::createFromFormat($format, $tanggalawalstr);
                                        $tanggalakhir = DateTime::createFromFormat($format, $tanggalakhirstr);

                                        if ($tanggalawal && $tanggalakhir) {
                                            $selisih = $tanggalawal->diff($tanggalakhir);
                                            $totalcuti = $selisih->days + 1;
                                        } else {
                                            $totalcuti = 'Format tanggal tidak valid! ';
                                        }
                                        echo htmlspecialchars($totalcuti) . " Hari";
                                        ?>
                                </td>
                                <td>
                                    <?php if (!empty($data['lampiran'])): ?>
                                    <img src="../foto/<?= htmlspecialchars($data['lampiran']) ?>"
                                        style="border-radius:10%" width="150px">
                                    <?php else: ?>
                                    Tidak Ada
                                    <?php endif; ?>
                                </td>
                                <td style="width: 150px;">
                                    <?php
                                        switch ($data['status']) {
                                            case 1: echo "<span class='text-danger'>Menunggu Konfirmasi</span>"; break;
                                            case 2: echo "<span class='text-primary'>Disetujui</span>"; break;
                                            case 3: echo "<span class='text-secondary'>Selesai</span>"; break;
                                            default: echo "<span class='text-dark'>Ditolak</span>"; break;
                                        }
                                        ?>
                                </td>
                                <td>
                                    <form method="POST" action="">
                                        <input type="hidden" name="idpengajuancuti"
                                            value="<?= $data['idpengajuancuti'] ?>">
                                        <select class="form-control form-control-sm" name="status"
                                            onchange="this.form.submit()" style="width: 150px;">
                                            <option value="">-- Ubah Status --</option>
                                            <?php if ($data['status'] == 1): ?>
                                            <option value="1" <?= ($data['status'] == 1) ? 'selected' : '' ?>>Menunggu
                                                Konfirmasi</option>
                                            <option value="2">Disetujui</option>
                                            <option value="4">Ditolak</option>
                                            <?php elseif ($data['status'] == 2): ?>
                                            <option value="2" <?= ($data['status'] == 2) ? 'selected' : '' ?>>Disetujui
                                            </option>
                                            <?php
                                                $tanggal_akhir_cuti = strtotime($data['tanggalakhir']);
                                                $tanggal_sekarang = time();
                                                if ($tanggal_sekarang >= $tanggal_akhir_cuti): ?>
                                            <option value="3">Selesai</option>
                                            <?php endif; ?>
                                            <?php elseif ($data['status'] == 4): ?>
                                            <option value="4" <?= ($data['status'] == 4) ? 'selected' : '' ?>>Ditolak
                                            </option>
                                            <?php elseif ($data['status'] == 3): ?>
                                            <option value="3" <?= ($data['status'] == 3) ? 'selected' : '' ?>>Selesai
                                            </option>
                                            <?php else: ?>
                                            <option value="1">Menunggu Konfirmasi</option>
                                            <option value="2">Disetujui</option>
                                            <option value="4">Ditolak</option>
                                            <?php endif; ?>
                                        </select>
                                    </form>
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

<script>
// Anda bisa menambahkan sedikit JavaScript di sini jika ingin ada perubahan UI yang lebih dinamis
// Misalnya, menonaktifkan dropdown jika status sudah "Selesai" atau "Ditolak"
</script>