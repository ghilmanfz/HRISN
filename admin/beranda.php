<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../koneksi.php';

// Cek apakah user sudah login sebagai admin
if (!isset($_SESSION["admin"])) {
    echo "<script>alert('Anda harus login sebagai admin');</script>";
    echo "<script>location='../login.php';</script>";
    exit();
}

// Query untuk mendapatkan statistik
$pegawai = $koneksi->query("SELECT * FROM pengguna WHERE level = 'Pegawai'");
$jumlahpegawai = $pegawai->num_rows;

// Query untuk gaji terbesar dan terkecil
$gaji_terbesar = $koneksi->query("SELECT pg.*, p.nama FROM penggajian pg 
                                  INNER JOIN pengguna p ON pg.id = p.id 
                                  WHERE pg.totalakhir != '' AND pg.totalakhir IS NOT NULL
                                  ORDER BY CAST(pg.totalakhir AS DECIMAL(15,2)) DESC LIMIT 1");
$gaji_terkecil = $koneksi->query("SELECT pg.*, p.nama FROM penggajian pg 
                                  INNER JOIN pengguna p ON pg.id = p.id 
                                  WHERE pg.totalakhir != '' AND pg.totalakhir IS NOT NULL
                                  ORDER BY CAST(pg.totalakhir AS DECIMAL(15,2)) ASC LIMIT 1");

$data_gaji_terbesar = $gaji_terbesar ? $gaji_terbesar->fetch_assoc() : null;
$data_gaji_terkecil = $gaji_terkecil ? $gaji_terkecil->fetch_assoc() : null;

// Query untuk statistik absensi (contoh data - sesuaikan dengan struktur tabel absensi Anda)
$bulan_ini = date('Y-m');
$total_absensi = $koneksi->query("SELECT COUNT(*) as total FROM absensi WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan_ini'");
$total_absensi_count = $total_absensi ? $total_absensi->fetch_assoc()['total'] : 0;

// Query untuk pengajuan cuti
$total_cuti = $koneksi->query("SELECT COUNT(*) as total FROM pengajuancuti");
$total_cuti_count = $total_cuti ? $total_cuti->fetch_assoc()['total'] : 0;

// Query untuk total penggajian bulan ini
$total_penggajian = $koneksi->query("SELECT COUNT(*) as total, SUM(CAST(totalakhir AS DECIMAL(15,2))) as total_gaji 
                                     FROM penggajian 
                                     WHERE MONTH(STR_TO_DATE(CONCAT('01-', bulan, '-', tahun), '%d-%M-%Y')) = MONTH(CURDATE()) 
                                     AND tahun = YEAR(CURDATE())");
$data_penggajian = $total_penggajian->fetch_assoc();

// Data untuk grafik
$grafik_gaji = $koneksi->query("SELECT bulan, SUM(CAST(totalakhir AS DECIMAL(15,2))) as total 
                                FROM penggajian 
                                WHERE tahun = YEAR(CURDATE()) 
                                GROUP BY bulan 
                                ORDER BY FIELD(bulan, 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                                               'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember')");
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
</div>

<!-- Content Row -->
<div class="row">

    <!-- Jumlah Pegawai Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Pegawai</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jumlahpegawai ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Absensi Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Absensi Bulan Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_absensi_count ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pengajuan Cuti Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Total Pengajuan Cuti</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_cuti_count ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Gaji Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Total Penggajian</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            Rp <?= number_format($data_penggajian['total_gaji'] ?: 0, 0, ',', '.') ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content Row -->
<div class="row">

    <!-- Area Chart -->
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Grafik Penggajian Tahun <?= date('Y') ?></h6>
            </div>
            <div class="card-body">
                <div class="chart-area">
                    <canvas id="myAreaChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Pie Chart -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Statistik Absensi</h6>
            </div>
            <div class="card-body">
                <div class="chart-pie pt-4 pb-2">
                    <canvas id="myPieChart"></canvas>
                </div>
                <div class="mt-4 text-center small">
                    <span class="mr-2">
                        <i class="fas fa-circle text-success"></i> Hadir
                    </span>
                    <span class="mr-2">
                        <i class="fas fa-circle text-warning"></i> Izin
                    </span>
                    <span class="mr-2">
                        <i class="fas fa-circle text-danger"></i> Tidak Hadir
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content Row -->
<div class="row">

    <!-- Gaji Terbesar dan Terkecil -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Statistik Gaji</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-success font-weight-bold">Gaji Terbesar</h6>
                        <?php if ($data_gaji_terbesar): ?>
                            <p class="mb-1"><strong><?= htmlspecialchars($data_gaji_terbesar['nama']) ?></strong></p>
                            <p class="text-success font-weight-bold">
                                Rp <?= number_format($data_gaji_terbesar['totalakhir'] ?: 0, 0, ',', '.') ?>
                            </p>
                            <small class="text-muted"><?= htmlspecialchars($data_gaji_terbesar['bulan']) ?> <?= htmlspecialchars($data_gaji_terbesar['tahun']) ?></small>
                        <?php else: ?>
                            <p class="text-muted">Belum ada data</p>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-danger font-weight-bold">Gaji Terkecil</h6>
                        <?php if ($data_gaji_terkecil): ?>
                            <p class="mb-1"><strong><?= htmlspecialchars($data_gaji_terkecil['nama']) ?></strong></p>
                            <p class="text-danger font-weight-bold">
                                Rp <?= number_format($data_gaji_terkecil['totalakhir'] ?: 0, 0, ',', '.') ?>
                            </p>
                            <small class="text-muted"><?= htmlspecialchars($data_gaji_terkecil['bulan']) ?> <?= htmlspecialchars($data_gaji_terkecil['tahun']) ?></small>
                        <?php else: ?>
                            <p class="text-muted">Belum ada data</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <a href="index.php?halaman=pengguna" class="btn btn-primary btn-block">
                            <i class="fas fa-users"></i> Kelola Pegawai
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="index.php?halaman=penggajiantambah" class="btn btn-success btn-block">
                            <i class="fas fa-plus"></i> Tambah Gaji
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="index.php?halaman=absensirekap" class="btn btn-info btn-block">
                            <i class="fas fa-calendar-check"></i> Rekap Absensi
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="index.php?halaman=statistik_absensi" class="btn btn-secondary btn-block">
                            <i class="fas fa-chart-bar"></i> Statistik Absensi
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="index.php?halaman=pengaturan_koordinat" class="btn btn-danger btn-block">
                            <i class="fas fa-map-marker-alt"></i> Atur Koordinat
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="index.php?halaman=monitoring_lokasi" class="btn btn-dark btn-block">
                            <i class="fas fa-map"></i> Monitor Lokasi
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="tracking_gps.php" class="btn btn-info btn-block">
                            <i class="fas fa-satellite-dish"></i> Tracking GPS
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="test_koordinat.php" class="btn btn-secondary btn-block">
                            <i class="fas fa-cogs"></i> Test Koordinat
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="index.php?halaman=laporan" class="btn btn-warning btn-block">
                            <i class="fas fa-file-alt"></i> Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Data untuk grafik gaji
var gajiData = [
    <?php 
    $bulan_array = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $gaji_per_bulan = array_fill(0, 12, 0);
    
    while ($row_gaji = $grafik_gaji->fetch_assoc()) {
        $index = array_search($row_gaji['bulan'], $bulan_array);
        if ($index !== false) {
            $gaji_per_bulan[$index] = $row_gaji['total'];
        }
    }
    
    echo implode(',', $gaji_per_bulan);
    ?>
];

// Set new default font family and font color to mimic Bootstrap's default styling
Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
Chart.defaults.global.defaultFontColor = '#858796';

function number_format(number, decimals, dec_point, thousands_sep) {
    number = (number + '').replace(',', '').replace(' ', '');
    var n = !isFinite(+number) ? 0 : +number,
        prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
        sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
        dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
        s = '',
        toFixedFix = function(n, prec) {
            var k = Math.pow(10, prec);
            return '' + Math.round(n * k) / k;
        };
    s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
    if (s[0].length > 3) {
        s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
        s[1] = s[1] || '';
        s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
}

// Area Chart Example
var ctx = document.getElementById("myAreaChart");
var myLineChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"],
        datasets: [{
            label: "Penggajian",
            lineTension: 0.3,
            backgroundColor: "rgba(78, 115, 223, 0.05)",
            borderColor: "rgba(78, 115, 223, 1)",
            pointRadius: 3,
            pointBackgroundColor: "rgba(78, 115, 223, 1)",
            pointBorderColor: "rgba(78, 115, 223, 1)",
            pointHoverRadius: 3,
            pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
            pointHoverBorderColor: "rgba(78, 115, 223, 1)",
            pointHitRadius: 10,
            pointBorderWidth: 2,
            data: gajiData,
        }],
    },
    options: {
        maintainAspectRatio: false,
        layout: {
            padding: {
                left: 10,
                right: 25,
                top: 25,
                bottom: 0
            }
        },
        scales: {
            xAxes: [{
                time: {
                    unit: 'date'
                },
                gridLines: {
                    display: false,
                    drawBorder: false
                },
                ticks: {
                    maxTicksLimit: 12
                }
            }],
            yAxes: [{
                ticks: {
                    maxTicksLimit: 5,
                    padding: 10,
                    callback: function(value, index, values) {
                        return 'Rp' + number_format(value);
                    }
                },
                gridLines: {
                    color: "rgb(234, 236, 244)",
                    zeroLineColor: "rgb(234, 236, 244)",
                    drawBorder: false,
                    borderDash: [2],
                    zeroLineBorderDash: [2]
                }
            }],
        },
        legend: {
            display: false
        },
        tooltips: {
            backgroundColor: "rgb(255,255,255)",
            bodyFontColor: "#858796",
            titleMarginBottom: 10,
            titleFontColor: '#6e707e',
            titleFontSize: 14,
            borderColor: '#dddfeb',
            borderWidth: 1,
            xPadding: 15,
            yPadding: 15,
            displayColors: false,
            intersect: false,
            mode: 'index',
            caretPadding: 10,
            callbacks: {
                label: function(tooltipItem, chart) {
                    var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
                    return datasetLabel + ': Rp' + number_format(tooltipItem.yLabel);
                }
            }
        }
    }
});

// Pie Chart Example
var ctx2 = document.getElementById("myPieChart");
var myPieChart = new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: ["Hadir", "Izin", "Tidak Hadir"],
        datasets: [{
            data: [70, 20, 10], // Data contoh, sesuaikan dengan data real
            backgroundColor: ['#1cc88a', '#f6c23e', '#e74a3b'],
            hoverBackgroundColor: ['#17a673', '#f4b619', '#e02d1b'],
            hoverBorderColor: "rgba(234, 236, 244, 1)",
        }],
    },
    options: {
        maintainAspectRatio: false,
        tooltips: {
            backgroundColor: "rgb(255,255,255)",
            bodyFontColor: "#858796",
            borderColor: '#dddfeb',
            borderWidth: 1,
            xPadding: 15,
            yPadding: 15,
            displayColors: false,
            caretPadding: 10,
        },
        legend: {
            display: false
        },
        cutoutPercentage: 80,
    },
});
</script>