<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION["admin"])) {
    echo "<script>alert('Anda harus login sebagai admin');</script>";
    echo "<script>location='../login.php';</script>";
    exit();
}

// Ambil koordinat saat ini
$ambil_lat = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'default_lat'");
$ambil_lng = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'default_lng'");
$ambil_radius = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'radius_absen'");

$current_lat = ($ambil_lat && $ambil_lat->num_rows > 0) ? $ambil_lat->fetch_assoc()['option_value'] : 'Belum diset';
$current_lng = ($ambil_lng && $ambil_lng->num_rows > 0) ? $ambil_lng->fetch_assoc()['option_value'] : 'Belum diset';
$current_radius = ($ambil_radius && $ambil_radius->num_rows > 0) ? $ambil_radius->fetch_assoc()['option_value'] : 'Belum diset';

// Test API koordinat
$api_response = [];
try {
    $api_url = "http://localhost/sistempegawaiphp/api_koordinat.php";
    $context = stream_context_create([
        'http' => [
            'timeout' => 5,
            'method' => 'GET'
        ]
    ]);
    $api_data = file_get_contents($api_url, false, $context);
    if ($api_data !== false) {
        $api_response = json_decode($api_data, true);
    }
} catch (Exception $e) {
    $api_response['error'] = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Test Koordinat | Admin</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="assets/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
    <style>
        .status-box { 
            border-radius: 8px; 
            padding: 15px; 
            margin: 10px 0; 
        }
        .status-success { 
            background-color: #d4edda; 
            border: 1px solid #c3e6cb; 
            color: #155724; 
        }
        .status-danger { 
            background-color: #f8d7da; 
            border: 1px solid #f5c6cb; 
            color: #721c24; 
        }
        .status-warning { 
            background-color: #fff3cd; 
            border: 1px solid #ffeaa7; 
            color: #856404; 
        }
        .json-display {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 10px;
            font-family: 'Courier New', monospace;
            white-space: pre-wrap;
            font-size: 12px;
        }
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
                        <h1 class="m-0">Test Sistem Koordinat</h1>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <!-- Koordinat Database -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-database"></i> Koordinat dari Database</h3>
                            </div>
                            <div class="card-body">
                                <div class="status-box <?= ($current_lat !== 'Belum diset' && $current_lng !== 'Belum diset') ? 'status-success' : 'status-warning' ?>">
                                    <strong>Status Database:</strong><br>
                                    <?= ($current_lat !== 'Belum diset' && $current_lng !== 'Belum diset') ? 'Koordinat sudah diset' : 'Koordinat belum diset' ?>
                                </div>
                                
                                <table class="table table-bordered">
                                    <tr>
                                        <td><strong>Latitude</strong></td>
                                        <td><?= $current_lat ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Longitude</strong></td>
                                        <td><?= $current_lng ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Radius (meter)</strong></td>
                                        <td><?= $current_radius ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- API Response -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-api"></i> Response API Koordinat</h3>
                            </div>
                            <div class="card-body">
                                <?php if (isset($api_response['success'])): ?>
                                    <div class="status-box <?= $api_response['success'] ? 'status-success' : 'status-danger' ?>">
                                        <strong>Status API:</strong><br>
                                        <?= $api_response['success'] ? 'API berhasil respond' : 'API gagal respond' ?>
                                    </div>
                                    
                                    <?php if ($api_response['success'] && isset($api_response['data'])): ?>
                                        <table class="table table-bordered">
                                            <tr>
                                                <td><strong>Latitude</strong></td>
                                                <td><?= $api_response['data']['latitude'] ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Longitude</strong></td>
                                                <td><?= $api_response['data']['longitude'] ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Radius (meter)</strong></td>
                                                <td><?= $api_response['data']['radius_meter'] ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Radius (km)</strong></td>
                                                <td><?= $api_response['data']['radius_km'] ?></td>
                                            </tr>
                                        </table>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div class="status-box status-danger">
                                        <strong>Error API:</strong><br>
                                        <?= isset($api_response['error']) ? $api_response['error'] : 'Tidak dapat mengakses API' ?>
                                    </div>
                                <?php endif; ?>

                                <div class="mt-3">
                                    <strong>Raw JSON Response:</strong>
                                    <div class="json-display"><?= json_encode($api_response, JSON_PRETTY_PRINT) ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Test Koneksi -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-network-wired"></i> Test Konektivitas</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="info-box">
                                            <span class="info-box-icon bg-info"><i class="fas fa-database"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Database</span>
                                                <span class="info-box-number">
                                                    <?= $koneksi->ping() ? 'Connected' : 'Disconnected' ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="info-box">
                                            <span class="info-box-icon bg-success"><i class="fas fa-api"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">API</span>
                                                <span class="info-box-number">
                                                    <?= isset($api_response['success']) ? 'Working' : 'Error' ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="info-box">
                                            <span class="info-box-icon bg-warning"><i class="fas fa-map-marker-alt"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Koordinat</span>
                                                <span class="info-box-number">
                                                    <?= ($current_lat !== 'Belum diset') ? 'Set' : 'Not Set' ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="info-box">
                                            <span class="info-box-icon bg-danger"><i class="fas fa-sync"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Sync Status</span>
                                                <span class="info-box-number">
                                                    <?php
                                                    $is_synced = false;
                                                    if (isset($api_response['data'])) {
                                                        $is_synced = ($api_response['data']['latitude'] == $current_lat && 
                                                                     $api_response['data']['longitude'] == $current_lng);
                                                    }
                                                    echo $is_synced ? 'Synced' : 'Not Synced';
                                                    ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-tools"></i> Actions</h3>
                            </div>
                            <div class="card-body">
                                <a href="pengaturan_koordinat.php" class="btn btn-primary">
                                    <i class="fas fa-cog"></i> Pengaturan Koordinat
                                </a>
                                <a href="monitoring_lokasi.php" class="btn btn-info">
                                    <i class="fas fa-map"></i> Monitoring Lokasi
                                </a>
                                <a href="../api_koordinat.php" class="btn btn-success" target="_blank">
                                    <i class="fas fa-api"></i> Test API
                                </a>
                                <a href="../info_lokasi.php" class="btn btn-warning" target="_blank">
                                    <i class="fas fa-info"></i> Info Lokasi (Pegawai)
                                </a>
                                <button class="btn btn-secondary" onclick="location.reload()">
                                    <i class="fas fa-refresh"></i> Refresh
                                </button>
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
</body>
</html>