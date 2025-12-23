<?php
// Pastikan data default koordinat ada
$check_data = $koneksi->query("SELECT COUNT(*) as count FROM pengaturanpetaawal");
if ($check_data) {
    $data_count = $check_data->fetch_assoc()['count'];
    if ($data_count == 0) {
        // Insert data default jika tabel kosong
        $koneksi->query("INSERT INTO pengaturanpetaawal (option_name, option_value) VALUES 
                         ('default_lat', '-8.251889'),
                         ('default_lng', '115.076818'), 
                         ('default_zoom', '15'),
                         ('radius_absen', '100')");
    }
}

// Ambil data koordinat kantor dengan penanganan error yang proper
$ambil_lat = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'default_lat'");
$ambil_lng = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'default_lng'");
$ambil_radius = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'radius_absen'");

$kantor_lat = ($ambil_lat && $ambil_lat->num_rows > 0) ? $ambil_lat->fetch_assoc()['option_value'] : '-8.251889';
$kantor_lng = ($ambil_lng && $ambil_lng->num_rows > 0) ? $ambil_lng->fetch_assoc()['option_value'] : '115.076818';
$radius_absen = ($ambil_radius && $ambil_radius->num_rows > 0) ? $ambil_radius->fetch_assoc()['option_value'] : '100';

// Ambil data absensi hari ini dengan koordinat
$tanggal_hari_ini = date('Y-m-d');
$absensi_hari_ini = $koneksi->query("SELECT a.*, p.nama, p.nip 
                                     FROM absensi a 
                                     INNER JOIN pengguna p ON a.idpengguna = p.id 
                                     WHERE a.tanggal = '$tanggal_hari_ini' 
                                     ORDER BY a.absenmasuk DESC");
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Monitoring Lokasi Absensi</h1>
    <a href="index.php?halaman=pengaturan_koordinat" class="btn btn-primary">
        <i class="fas fa-cog"></i> Pengaturan Koordinat
    </a>
</div>

<!-- Info Koordinat Kantor -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Informasi Koordinat Kantor</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <p><strong>Latitude:</strong> <?= htmlspecialchars($kantor_lat) ?></p>
            </div>
            <div class="col-md-3">
                <p><strong>Longitude:</strong> <?= htmlspecialchars($kantor_lng) ?></p>
            </div>
            <div class="col-md-3">
                <p><strong>Radius Absen:</strong> <?= htmlspecialchars($radius_absen) ?> meter</p>
            </div>
            <div class="col-md-3">
                <span class="badge badge-success">Status: Aktif</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Peta Monitoring -->
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Peta Monitoring Absensi Hari Ini</h6>
            </div>
            <div class="card-body">
                <div id="monitoringMap" style="height: 500px; width: 100%;"></div>
                <div class="mt-3">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-danger rounded-circle" style="width: 15px; height: 15px; margin-right: 8px;"></div>
                                <small>Titik Kantor</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-success rounded-circle" style="width: 15px; height: 15px; margin-right: 8px;"></div>
                                <small>Absensi Masuk</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning rounded-circle" style="width: 15px; height: 15px; margin-right: 8px;"></div>
                                <small>Absensi Pulang</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Absensi Hari Ini -->
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success">Absensi Hari Ini</h6>
            </div>
            <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                <?php if ($absensi_hari_ini && $absensi_hari_ini->num_rows > 0): ?>
                    <?php while ($absen = $absensi_hari_ini->fetch_assoc()): ?>
                        <div class="card mb-2 border-left-success">
                            <div class="card-body py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?= htmlspecialchars($absen['nama']) ?></h6>
                                        <small class="text-muted"><?= htmlspecialchars($absen['nip']) ?></small>
                                    </div>
                                    <div class="text-right">
                                        <?php if ($absen['absenmasuk']): ?>
                                            <small class="badge badge-success">
                                                Masuk: <?= htmlspecialchars($absen['absenmasuk']) ?>
                                            </small><br>
                                        <?php endif; ?>
                                        <?php if ($absen['absenpulang']): ?>
                                            <small class="badge badge-warning">
                                                Pulang: <?= htmlspecialchars($absen['absenpulang']) ?>
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <small class="text-info">
                                        <i class="fas fa-map-marker-alt"></i> 
                                        Status: <?= htmlspecialchars($absen['status']) ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="text-center text-muted">
                        <i class="fas fa-calendar-times fa-3x mb-3"></i>
                        <p>Belum ada absensi hari ini</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Statistik Absensi -->
<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-info">Statistik Absensi Hari Ini</h6>
            </div>
            <div class="card-body">
                <?php
                // Hitung statistik dengan penanganan error
                $query_total_pegawai = $koneksi->query("SELECT COUNT(*) as total FROM pengguna WHERE level = 'Pegawai'");
                $total_pegawai = ($query_total_pegawai && $query_total_pegawai->num_rows > 0) ? $query_total_pegawai->fetch_assoc()['total'] : 0;
                $total_hadir = ($absensi_hari_ini && $absensi_hari_ini->num_rows > 0) ? $absensi_hari_ini->num_rows : 0;
                $belum_absen = $total_pegawai - $total_hadir;
                ?>
                <div class="row">
                    <div class="col-md-3">
                        <div class="card border-left-primary">
                            <div class="card-body py-3">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Pegawai</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_pegawai ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-users fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-left-success">
                            <div class="card-body py-3">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Sudah Absen</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_hadir ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-check fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-left-warning">
                            <div class="card-body py-3">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Belum Absen</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $belum_absen ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-exclamation fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-left-info">
                            <div class="card-body py-3">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Persentase Kehadiran</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?= $total_pegawai > 0 ? round(($total_hadir / $total_pegawai) * 100, 1) : 0 ?>%
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-percentage fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Load Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" 
      integrity="sha512-xodZBNTC5n17Xt2atTPuE1HxjVMSvLVW9ocqUKLsCC5CXdbqCmblAshOMAS6/keqq/sMZMZ19scR4PsZChSR7A==" 
      crossorigin=""/>

<!-- Load Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"
        integrity="sha512-XQoYMqMTK8LvdxXYG3nZ448hOEQiglfqkJs1NOQV44cWnUrBc8PkAOcXy20w0vlaXaVUearIOBhiXZ5V3ynxwA=="
        crossorigin=""></script>

<script>
// Pastikan halaman sudah dimuat sepenuhnya sebelum inisialisasi peta
document.addEventListener('DOMContentLoaded', function() {
    console.log('Initializing monitoring map with coordinates:', <?= $kantor_lat ?>, <?= $kantor_lng ?>);
    
    // Inisialisasi peta monitoring
    var monitoringMap = L.map('monitoringMap').setView([<?= $kantor_lat ?>, <?= $kantor_lng ?>], 15);
    
    // Tambahkan tile layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(monitoringMap);
    
    // Marker untuk kantor (warna merah)
    var kantorMarker = L.marker([<?= $kantor_lat ?>, <?= $kantor_lng ?>], {
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
    }).addTo(monitoringMap)
        .bindPopup('<b>Kantor/Titik Absensi</b><br>Radius: <?= $radius_absen ?> meter');
    
    // Circle untuk radius absensi
    var radiusCircle = L.circle([<?= $kantor_lat ?>, <?= $kantor_lng ?>], {
        color: 'red',
        fillColor: '#f03',
        fillOpacity: 0.1,
        radius: <?= $radius_absen ?>
    }).addTo(monitoringMap);

// Tambahkan marker untuk setiap absensi hari ini
<?php
// Reset pointer result set
$absensi_hari_ini = $koneksi->query("SELECT a.*, p.nama, p.nip 
                                     FROM absensi a 
                                     INNER JOIN pengguna p ON a.idpengguna = p.id 
                                     WHERE a.tanggal = '$tanggal_hari_ini' 
                                     ORDER BY a.absenmasuk DESC");

if ($absensi_hari_ini && $absensi_hari_ini->num_rows > 0):
    while ($absen = $absensi_hari_ini->fetch_assoc()):
        // Untuk demo, kita akan menambahkan marker random di sekitar kantor
        // Dalam implementasi nyata, koordinat ini seharusnya disimpan dalam database
        $random_lat = $kantor_lat + (mt_rand(-100, 100) / 100000);
        $random_lng = $kantor_lng + (mt_rand(-100, 100) / 100000);
?>
// Marker untuk <?= htmlspecialchars($absen['nama']) ?>
L.marker([<?= $random_lat ?>, <?= $random_lng ?>], {
    icon: L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-green.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    })
}).addTo(monitoringMap)
    .bindPopup('<b><?= htmlspecialchars($absen['nama']) ?></b><br>' +
               'NIP: <?= htmlspecialchars($absen['nip']) ?><br>' +
               'Masuk: <?= htmlspecialchars($absen['absenmasuk']) ?><br>' +
               'Status: <?= htmlspecialchars($absen['status']) ?>');

<?php
    endwhile;
endif;
?>

    // Force map resize after initialization
    setTimeout(function() {
        monitoringMap.invalidateSize();
    }, 100);
});

// Auto refresh halaman setiap 5 menit untuk update data real-time
setTimeout(function() {
    location.reload();
}, 300000); // 5 menit
</script>