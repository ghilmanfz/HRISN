<?php
ob_start();
require_once('../assets/vendor/tcpdf/tcpdf.php');
include '../koneksi.php';

if (!isset($_GET['idpenggajian'])) {
    echo "<script>alert('ID Penggajian tidak valid.');</script>";
    echo "<script>location='index.php?halaman=riwayat_penggajian';</script>";
    exit();
}

$id_penggajian = $_GET['idpenggajian'];
$ambil_slip = $koneksi->query("SELECT pg.*, p.nama, p.nip, p.jabatan,
                                       pg.bulan, pg.tahun, pg.gaji, pg.lembur,
                                       pg.potongan, pg.totalakhir, pg.catatan
                                FROM penggajian pg
                                INNER JOIN pengguna p ON pg.id = p.id
                                WHERE pg.idpenggajian = '$id_penggajian'");
$data_slip = $ambil_slip->fetch_assoc();

if (!$data_slip) {
    echo "<script>alert('Data penggajian tidak ditemukan.');</script>";
    echo "<script>location='index.php?halaman=riwayatpenggajian';</script>";
    exit();
}

$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

$pdf->SetCreator('Sistem Kepegawaian');
$pdf->SetAuthor('Admin');
$pdf->SetTitle('Slip Gaji - ' . $data_slip['nama'] . ' - ' . $data_slip['bulan'] . ' ' . $data_slip['tahun']);
$pdf->SetSubject('Slip Gaji Pegawai');

$pdf->SetPrintHeader(false);
$pdf->SetPrintFooter(false);

$pdf->SetFont('helvetica', '', 12);

$pdf->AddPage();

$html = '
<h1>Slip Gaji</h1>
<hr>
<p><strong>Nama Pegawai:</strong> ' . htmlspecialchars($data_slip['nama']) . '</p>
<p><strong>NIP:</strong> ' . htmlspecialchars($data_slip['nip']) . '</p>
<p><strong>Jabatan:</strong> ' . htmlspecialchars($data_slip['jabatan']) . '</p>
<p><strong>Bulan/Tahun:</strong> ' . htmlspecialchars($data_slip['bulan']) . ' ' . htmlspecialchars($data_slip['tahun']) . '</p>
<hr>
<table>
    <tr>
        <td>Gaji Pokok</td>
        <td style="text-align: right;">' . htmlspecialchars(number_format((float)$data_slip['gaji'], 0, ',', '.')) . '</td>
    </tr>
    <tr>
        <td>Lembur</td>
        <td style="text-align: right;">' . htmlspecialchars(number_format((float)$data_slip['lembur'], 0, ',', '.')) . '</td>
    </tr>
    <tr>
        <td>Potongan</td>
        <td style="text-align: right;">' . htmlspecialchars(number_format((float)$data_slip['potongan'], 0, ',', '.')) . '</td>
    </tr>
    <hr>
    <tr>
        <td><strong>Total Gaji</strong></td>
        <td style="text-align: right;"><strong>' . htmlspecialchars(number_format((float)$data_slip['totalakhir'], 0, ',', '.')) . '</strong></td>
    </tr>
</table>
<hr>
<p><strong>Catatan:</strong> ' . htmlspecialchars($data_slip['catatan']) . '</p>
<p><small>Slip gaji ini dicetak secara otomatis oleh sistem.</small></p>
';

$pdf->writeHTML($html, true, false, true, false, '');

$pdf->Output('slip_gaji_' . str_replace(' ', '_', strtolower($data_slip['nama'])) . '_' . strtolower($data_slip['bulan']) . '_' . $data_slip['tahun'] . '.pdf', 'I');

ob_end_flush();
?>