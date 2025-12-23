<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION["admin"])) {
    echo "<script>alert('Anda harus login sebagai admin');</script>";
    echo "<script>location='../login.php';</script>";
    exit();
}

// Ambil data tracking lokasi pegawai
$filter_tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
$filter_status = isset($_GET['status']) ? $_GET['status'] : 'ALL';
$filter_pegawai = isset($_GET['pegawai']) ? $_GET['pegawai'] : 'ALL';

// Query untuk data tracking
$where_conditions = ["DATE(l.tanggal_absen) = '$filter_tanggal'"];

if ($filter_status != 'ALL') {
    $where_conditions[] = "l.status_validasi = '$filter_status'";
}

if ($filter_pegawai != 'ALL') {
    $where_conditions[] = "l.idpengguna = '$filter_pegawai'";
}

$where_clause = implode(' AND ', $where_conditions);

$query_tracking = "SELECT l.*, p.nama, p.email 
                   FROM log_absensi_lokasi l 
                   INNER JOIN pengguna p ON l.idpengguna = p.id 
                   WHERE $where_clause 
                   ORDER BY l.tanggal_absen DESC";

$result_tracking = $koneksi->query($query_tracking);

// Query untuk statistik
$stats_berhasil = $koneksi->query("SELECT COUNT(*) as total FROM log_absensi_lokasi WHERE DATE(tanggal_absen) = '$filter_tanggal' AND status_validasi = 'BERHASIL'")->fetch_assoc()['total'];
$stats_gagal = $koneksi->query("SELECT COUNT(*) as total FROM log_absensi_lokasi WHERE DATE(tanggal_absen) = '$filter_tanggal' AND status_validasi = 'GAGAL_RADIUS'")->fetch_assoc()['total'];
$stats_masuk = $koneksi->query("SELECT COUNT(*) as total FROM log_absensi_lokasi WHERE DATE(tanggal_absen) = '$filter_tanggal' AND jenis_absen = 'MASUK'")->fetch_assoc()['total'];
$stats_pulang = $koneksi->query("SELECT COUNT(*) as total FROM log_absensi_lokasi WHERE DATE(tanggal_absen) = '$filter_tanggal' AND jenis_absen = 'PULANG'")->fetch_assoc()['total'];

// Query untuk list pegawai
$pegawai_list = $koneksi->query("SELECT id, nama FROM pengguna WHERE level = 'Pegawai' ORDER BY nama");

// Ambil koordinat kantor untuk peta
function getKoordinatKantor($koneksi) {
    $ambil_lat = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'default_lat'");
    $ambil_lng = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'default_lng'");
    $ambil_radius = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'radius_absen'");
    
    $kantor_lat = ($ambil_lat && $ambil_lat->num_rows > 0) ? (float)$ambil_lat->fetch_assoc()['option_value'] : -6.246920427961599;
    $kantor_lng = ($ambil_lng && $ambil_lng->num_rows > 0) ? (float)$ambil_lng->fetch_assoc()['option_value'] : 106.73687549218094;
    $radius = ($ambil_radius && $ambil_radius->num_rows > 0) ? (float)$ambil_radius->fetch_assoc()['option_value'] : 100;
    
    return ['lat' => $kantor_lat, 'lng' => $kantor_lng, 'radius' => $radius];
}

$koordinat_kantor = getKoordinatKantor($koneksi);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tracking GPS Pegawai | Admin</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="assets/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css">
    <style>
        .status-berhasil { background-color: #d4edda; color: #155724; }
        .status-gagal { background-color: #f8d7da; color: #721c24; }
        .jenis-masuk { background-color: #cce5ff; color: #004085; }
        .jenis-pulang { background-color: #fff3cd; color: #856404; }
        #map { height: 400px; border-radius: 8px; }
        .info-box { transition: transform 0.2s; }
        .info-box:hover { transform: translateY(-2px); }
    </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="beranda.php">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            </li>
        </ul>
    </nav>

    <!-- Content Wrapper -->
    <div class="content-wrapper" style="margin-left: 0;">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0"><i class="fas fa-map-marked-alt"></i> Tracking GPS Pegawai</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="beranda.php">Home</a></li>
                            <li class="breadcrumb-item active">GPS Tracking</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                
                <!-- Filter -->
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-filter"></i> Filter Data</h3>
                            </div>
                            <div class="card-body">
                                <form method="GET" class="row">
                                    <div class="col-md-3">
                                        <label>Tanggal:</label>
                                        <input type="date" name="tanggal" class="form-control" value="<?= $filter_tanggal ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Status:</label>
                                        <select name="status" class="form-control">
                                            <option value="ALL" <?= $filter_status == 'ALL' ? 'selected' : '' ?>>Semua Status</option>
                                            <option value="BERHASIL" <?= $filter_status == 'BERHASIL' ? 'selected' : '' ?>>Berhasil</option>
                                            <option value="GAGAL_RADIUS" <?= $filter_status == 'GAGAL_RADIUS' ? 'selected' : '' ?>>Gagal Radius</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label>Pegawai:</label>
                                        <select name="pegawai" class="form-control">
                                            <option value="ALL">Semua Pegawai</option>
                                            <?php while ($pegawai = $pegawai_list->fetch_assoc()): ?>
                                                <option value="<?= $pegawai['id'] ?>" <?= $filter_pegawai == $pegawai['id'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($pegawai['nama']) ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label>&nbsp;</label>
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="fas fa-search"></i> Filter
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistik -->
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-success"><i class="fas fa-check-circle"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Absensi Berhasil</span>
                                <span class="info-box-number"><?= $stats_berhasil ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-danger"><i class="fas fa-times-circle"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Gagal Radius</span>
                                <span class="info-box-number"><?= $stats_gagal ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-info"><i class="fas fa-sign-in-alt"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Absen Masuk</span>
                                <span class="info-box-number"><?= $stats_masuk ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning"><i class="fas fa-sign-out-alt"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Absen Pulang</span>
                                <span class="info-box-number"><?= $stats_pulang ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Peta -->
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-map"></i> Peta Lokasi Absensi</h3>
                            </div>
                            <div class="card-body">
                                <div id="map"></div>
                                <div class="mt-3">
                                    <small>
                                        <span class="badge bg-danger">🏢</span> Kantor &nbsp;
                                        <span class="badge bg-success">✅</span> Berhasil &nbsp;
                                        <span class="badge bg-warning">❌</span> Gagal &nbsp;
                                        <span style="color: red;">━━━</span> Radius
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Data -->
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-list"></i> Data Tracking</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-sm btn-success" onclick="exportData()">
                                        <i class="fas fa-download"></i> Export
                                    </button>
                                </div>
                            </div>
                            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                                <?php if ($result_tracking && $result_tracking->num_rows > 0): ?>
                                    <?php while ($row = $result_tracking->fetch_assoc()): ?>
                                        <div class="border-bottom pb-2 mb-2">
                                            <div class="row">
                                                <div class="col-8">
                                                    <strong><?= htmlspecialchars($row['nama']) ?></strong>
                                                    <span class="badge <?= $row['status_validasi'] == 'BERHASIL' ? 'status-berhasil' : 'status-gagal' ?>">
                                                        <?= $row['status_validasi'] ?>
                                                    </span>
                                                    <span class="badge <?= $row['jenis_absen'] == 'MASUK' ? 'jenis-masuk' : 'jenis-pulang' ?>">
                                                        <?= $row['jenis_absen'] ?>
                                                    </span>
                                                </div>
                                                <div class="col-4 text-right">
                                                    <small class="text-muted">
                                                        <?= date('H:i', strtotime($row['tanggal_absen'])) ?>
                                                    </small>
                                                </div>
                                            </div>
                                            <small class="text-muted">
                                                <i class="fas fa-map-marker-alt"></i> 
                                                <?= round($row['latitude'], 6) ?>, <?= round($row['longitude'], 6) ?>
                                                <br>
                                                <i class="fas fa-ruler"></i> 
                                                Jarak: <?= round($row['jarak_meter'], 1) ?>m
                                            </small>
                                        </div>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <div class="text-center text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        <p>Tidak ada data tracking untuk filter yang dipilih.</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<script src="assets/jquery/jquery.min.js"></script>
<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/dist/js/adminlte.min.js"></script>
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>

<script>
// Initialize map
var map = L.map('map').setView([<?= $koordinat_kantor['lat'] ?>, <?= $koordinat_kantor['lng'] ?>], 15);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Marker kantor
var kantorIcon = L.icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
    iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
});

L.marker([<?= $koordinat_kantor['lat'] ?>, <?= $koordinat_kantor['lng'] ?>], {icon: kantorIcon})
    .addTo(map)
    .bindPopup('<b>🏢 Kantor</b><br>Titik Pusat Absensi');

// Circle radius
L.circle([<?= $koordinat_kantor['lat'] ?>, <?= $koordinat_kantor['lng'] ?>], {
    color: 'red', fillColor: '#f03', fillOpacity: 0.1, radius: <?= $koordinat_kantor['radius'] ?>
}).addTo(map);

// Add tracking points
<?php 
$result_tracking->data_seek(0); // Reset pointer
while ($row = $result_tracking->fetch_assoc()): 
?>
var icon = <?= $row['status_validasi'] == 'BERHASIL' ? 'L.icon({
    iconUrl: "https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-green.png",
    shadowUrl: "https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png",
    iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
})' : 'L.icon({
    iconUrl: "https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-orange.png", 
    shadowUrl: "https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png",
    iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
})' ?>;

L.marker([<?= $row['latitude'] ?>, <?= $row['longitude'] ?>], {icon: icon})
    .addTo(map)
    .bindPopup('<b><?= htmlspecialchars($row['nama']) ?></b><br>' +
               '<?= $row['jenis_absen'] ?> - <?= $row['status_validasi'] ?><br>' +
               'Jarak: <?= round($row['jarak_meter'], 1) ?>m<br>' +
               'Waktu: <?= date('H:i:s', strtotime($row['tanggal_absen'])) ?>');
<?php endwhile; ?>

// Export function
function exportData() {
    window.open('export_gps_tracking.php?tanggal=<?= $filter_tanggal ?>&status=<?= $filter_status ?>&pegawai=<?= $filter_pegawai ?>', '_blank');
}

// Auto refresh setiap 30 detik
setInterval(function() {
    location.reload();
}, 30000);
</script>
</body>
</html>