<?php
// Query untuk membuat tabel log koordinat jika belum ada
$create_log_table = "CREATE TABLE IF NOT EXISTS `log_koordinat` (
  `id_log` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal_perubahan` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `latitude_lama` varchar(50) DEFAULT NULL,
  `longitude_lama` varchar(50) DEFAULT NULL,
  `latitude_baru` varchar(50) NOT NULL,
  `longitude_baru` varchar(50) NOT NULL,
  `radius_lama` varchar(10) DEFAULT NULL,
  `radius_baru` varchar(10) NOT NULL,
  `diubah_oleh` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  PRIMARY KEY (`id_log`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

$koneksi->query($create_log_table);

// Pastikan data default koordinat ada
$check_data = $koneksi->query("SELECT COUNT(*) as count FROM pengaturanpetaawal");
$data_count = $check_data->fetch_assoc()['count'];

if ($data_count == 0) {
    // Insert data default jika tabel kosong
    $koneksi->query("INSERT INTO pengaturanpetaawal (option_name, option_value) VALUES 
                     ('default_lat', '-8.251889'),
                     ('default_lng', '115.076818'), 
                     ('default_zoom', '15'),
                     ('radius_absen', '100')");
}

// Ambil data koordinat saat ini dengan penanganan error
$ambil_lat = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'default_lat'");
$ambil_lng = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'default_lng'");
$ambil_zoom = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'default_zoom'");
$ambil_radius = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'radius_absen'");

$current_lat = ($ambil_lat && $ambil_lat->num_rows > 0) ? $ambil_lat->fetch_assoc()['option_value'] : '-8.251889';
$current_lng = ($ambil_lng && $ambil_lng->num_rows > 0) ? $ambil_lng->fetch_assoc()['option_value'] : '115.076818';
$current_zoom = ($ambil_zoom && $ambil_zoom->num_rows > 0) ? $ambil_zoom->fetch_assoc()['option_value'] : '15';
$current_radius = ($ambil_radius && $ambil_radius->num_rows > 0) ? $ambil_radius->fetch_assoc()['option_value'] : '100';

// Proses update koordinat
if (isset($_POST['update_koordinat'])) {
    $new_lat = $_POST['latitude'];
    $new_lng = $_POST['longitude'];
    $new_zoom = $_POST['zoom'];
    $radius = $_POST['radius'];
    $keterangan = $_POST['keterangan'] ?? 'Perubahan koordinat manual';
    $admin_id = $_SESSION['admin']['id'];

    // Simpan log perubahan
    $insert_log = $koneksi->prepare("INSERT INTO log_koordinat 
                                     (latitude_lama, longitude_lama, latitude_baru, longitude_baru, 
                                      radius_lama, radius_baru, diubah_oleh, keterangan) 
                                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $insert_log->bind_param("ssssssss", $current_lat, $current_lng, $new_lat, $new_lng, 
                           $current_radius, $radius, $admin_id, $keterangan);
    $insert_log->execute();

    // Update latitude
    $update_lat = $koneksi->query("UPDATE pengaturanpetaawal SET option_value = '$new_lat' WHERE option_name = 'default_lat'");
    if (!$update_lat) {
        $koneksi->query("INSERT INTO pengaturanpetaawal (option_name, option_value) VALUES ('default_lat', '$new_lat')");
    }

    // Update longitude
    $update_lng = $koneksi->query("UPDATE pengaturanpetaawal SET option_value = '$new_lng' WHERE option_name = 'default_lng'");
    if (!$update_lng) {
        $koneksi->query("INSERT INTO pengaturanpetaawal (option_name, option_value) VALUES ('default_lng', '$new_lng')");
    }

    // Update zoom
    $update_zoom = $koneksi->query("UPDATE pengaturanpetaawal SET option_value = '$new_zoom' WHERE option_name = 'default_zoom'");
    if (!$update_zoom) {
        $koneksi->query("INSERT INTO pengaturanpetaawal (option_name, option_value) VALUES ('default_zoom', '$new_zoom')");
    }

    // Update radius
    $update_radius = $koneksi->query("UPDATE pengaturanpetaawal SET option_value = '$radius' WHERE option_name = 'radius_absen'");
    if (!$update_radius) {
        $koneksi->query("INSERT INTO pengaturanpetaawal (option_name, option_value) VALUES ('radius_absen', '$radius')");
    }

    echo "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Koordinat berhasil diperbarui dan disimpan ke log!</div>";
    echo "<meta http-equiv='refresh' content='2;url=index.php?halaman=pengaturan_koordinat'>";
}

// Ambil riwayat perubahan koordinat (5 terakhir)
$riwayat_koordinat = $koneksi->query("SELECT lk.*, p.nama as admin_nama 
                                      FROM log_koordinat lk 
                                      LEFT JOIN pengguna p ON lk.diubah_oleh = p.id 
                                      ORDER BY lk.tanggal_perubahan DESC 
                                      LIMIT 5");
?>

<!-- Load Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" 
      integrity="sha512-xodZBNTC5n17Xt2atTPuE1HxjVMSvLVW9ocqUKLsCC5CXdbqCmblAshOMAS6/keqq/sMZMZ19scR4PsZChSR7A==" 
      crossorigin=""/>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Pengaturan Koordinat Absensi</h1>
    <div>
        <a href="index.php?halaman=monitoring_lokasi" class="btn btn-info mr-2">
            <i class="fas fa-map"></i> Monitoring Lokasi
        </a>
    </div>
</div>

<!-- Alert Info -->
<div class="alert alert-info">
    <i class="fas fa-info-circle"></i> 
    <strong>Penting:</strong> Perubahan koordinat akan mempengaruhi sistem absensi pegawai. 
    Pastikan koordinat yang diatur sudah tepat sebelum menyimpan.
</div>

<div class="row">
    <!-- Form Pengaturan -->
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Atur Titik Koordinat</h6>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="form-group">
                        <label for="latitude">Latitude</label>
                        <input type="number" step="any" class="form-control" id="latitude" name="latitude" 
                               value="<?= htmlspecialchars($current_lat) ?>" required>
                        <small class="form-text text-muted">Contoh: -8.251889</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="longitude">Longitude</label>
                        <input type="number" step="any" class="form-control" id="longitude" name="longitude" 
                               value="<?= htmlspecialchars($current_lng) ?>" required>
                        <small class="form-text text-muted">Contoh: 115.076818</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="zoom">Level Zoom Peta</label>
                        <select class="form-control" id="zoom" name="zoom">
                            <option value="10" <?= $current_zoom == '10' ? 'selected' : '' ?>>10 - Sangat Jauh</option>
                            <option value="13" <?= $current_zoom == '13' ? 'selected' : '' ?>>13 - Jauh</option>
                            <option value="15" <?= $current_zoom == '15' ? 'selected' : '' ?>>15 - Sedang</option>
                            <option value="17" <?= $current_zoom == '17' ? 'selected' : '' ?>>17 - Dekat</option>
                            <option value="19" <?= $current_zoom == '19' ? 'selected' : '' ?>>19 - Sangat Dekat</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="radius">Radius Absensi (meter)</label>
                        <input type="number" class="form-control" id="radius" name="radius" 
                               value="<?= htmlspecialchars($current_radius) ?>" required min="10" max="1000">
                        <small class="form-text text-muted">Jarak maksimal pegawai dapat melakukan absensi dari titik koordinat (10-1000 meter)</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="keterangan">Keterangan Perubahan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3" 
                                  placeholder="Alasan perubahan koordinat (opsional)"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <button type="submit" name="update_koordinat" class="btn btn-primary btn-block">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button type="button" class="btn btn-info btn-block" onclick="getCurrentLocation()">
                                <i class="fas fa-map-marker-alt"></i> Gunakan Lokasi Saat Ini
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Info Koordinat Saat Ini -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success">Koordinat Saat Ini</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Latitude:</strong> <?= htmlspecialchars($current_lat) ?></p>
                        <p><strong>Longitude:</strong> <?= htmlspecialchars($current_lng) ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Zoom Level:</strong> <?= htmlspecialchars($current_zoom) ?></p>
                        <p><strong>Radius:</strong> <?= htmlspecialchars($current_radius) ?> meter</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Peta -->
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Peta Lokasi</h6>
            </div>
            <div class="card-body">
                <div id="map" style="height: 400px; width: 100%; border: 1px solid #ddd; border-radius: 5px;"></div>
                <small class="text-muted mt-2 d-block">
                    <i class="fas fa-info-circle"></i> Klik pada peta untuk mengatur koordinat baru, atau drag marker untuk memindahkan lokasi
                </small>
            </div>
        </div>

        <!-- Riwayat Perubahan -->
        <?php if ($riwayat_koordinat && $riwayat_koordinat->num_rows > 0): ?>
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-warning">Riwayat Perubahan Terakhir</h6>
            </div>
            <div class="card-body">
                <div style="max-height: 200px; overflow-y: auto;">
                    <?php while ($log = $riwayat_koordinat->fetch_assoc()): ?>
                        <div class="border-bottom pb-2 mb-2">
                            <small class="text-muted d-block">
                                <i class="fas fa-clock"></i> <?= date('d/m/Y H:i', strtotime($log['tanggal_perubahan'])) ?>
                                oleh <?= htmlspecialchars($log['admin_nama'] ?? 'Unknown') ?>
                            </small>
                            <small>
                                <strong>Koordinat:</strong> <?= htmlspecialchars($log['latitude_baru']) ?>, <?= htmlspecialchars($log['longitude_baru']) ?><br>
                                <strong>Radius:</strong> <?= htmlspecialchars($log['radius_baru']) ?>m
                                <?php if ($log['keterangan']): ?>
                                    <br><strong>Keterangan:</strong> <?= htmlspecialchars($log['keterangan']) ?>
                                <?php endif; ?>
                            </small>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Petunjuk -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-warning">Petunjuk Penggunaan</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success"></i> <strong>Klik pada peta</strong> untuk memilih lokasi baru</li>
                    <li><i class="fas fa-check text-success"></i> <strong>Gunakan tombol "Lokasi Saat Ini"</strong> untuk menggunakan koordinat browser Anda</li>
                    <li><i class="fas fa-check text-success"></i> <strong>Atur radius</strong> sesuai kebutuhan (10-1000 meter)</li>
                    <li><i class="fas fa-check text-success"></i> <strong>Klik "Simpan"</strong> untuk menyimpan perubahan</li>
                </ul>
                <div class="alert alert-info mt-3">
                    <strong>Tips:</strong> Koordinat ini akan digunakan sebagai titik pusat untuk absensi pegawai. 
                    Pegawai hanya dapat melakukan absensi dalam radius yang telah ditentukan.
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
    console.log('Initializing map with coordinates:', <?= $current_lat ?>, <?= $current_lng ?>);
    
    // Inisialisasi peta
    var map = L.map('map').setView([<?= $current_lat ?>, <?= $current_lng ?>], <?= $current_zoom ?>);
    
    // Tambahkan tile layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    
    // Marker untuk lokasi saat ini (bisa di-drag)
    var currentMarker = L.marker([<?= $current_lat ?>, <?= $current_lng ?>], {
        draggable: true
    }).addTo(map)
        .bindPopup('<b>Lokasi Absensi Saat Ini</b><br>Radius: <?= $current_radius ?> meter')
        .openPopup();
    
    // Circle untuk menunjukkan radius
    var circle = L.circle([<?= $current_lat ?>, <?= $current_lng ?>], {
        color: 'red',
        fillColor: '#f03',
        fillOpacity: 0.2,
        radius: <?= $current_radius ?>
    }).addTo(map);
    
    // Event listener untuk drag marker
    currentMarker.on('dragend', function(e) {
        var lat = e.target.getLatLng().lat;
        var lng = e.target.getLatLng().lng;
        
        // Update input form
        document.getElementById('latitude').value = lat.toFixed(6);
        document.getElementById('longitude').value = lng.toFixed(6);
        
        // Update circle
        circle.setLatLng([lat, lng]);
        
        // Update popup
        currentMarker.bindPopup('<b>Lokasi Baru</b><br>Lat: ' + lat.toFixed(6) + '<br>Lng: ' + lng.toFixed(6))
            .openPopup();
    });
    
    // Event listener untuk klik pada peta
    map.on('click', function(e) {
        var lat = e.latlng.lat;
        var lng = e.latlng.lng;
        
        // Update input form
        document.getElementById('latitude').value = lat.toFixed(6);
        document.getElementById('longitude').value = lng.toFixed(6);
        
        // Update marker
        currentMarker.setLatLng([lat, lng]);
        
        // Update circle
        circle.setLatLng([lat, lng]);
        
        // Update popup
        currentMarker.bindPopup('<b>Lokasi Baru</b><br>Lat: ' + lat.toFixed(6) + '<br>Lng: ' + lng.toFixed(6))
            .openPopup();
    });
    
    // Update radius circle ketika input radius berubah
    document.getElementById('radius').addEventListener('input', function() {
        var newRadius = this.value;
        circle.setRadius(newRadius);
    });
    
    // Update zoom ketika select zoom berubah
    document.getElementById('zoom').addEventListener('change', function() {
        var newZoom = this.value;
        map.setZoom(newZoom);
    });
    
    // Fungsi untuk mendapatkan lokasi saat ini
    window.getCurrentLocation = function() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var lat = position.coords.latitude;
                var lng = position.coords.longitude;
                
                // Update input form
                document.getElementById('latitude').value = lat.toFixed(6);
                document.getElementById('longitude').value = lng.toFixed(6);
                
                // Update peta
                map.setView([lat, lng], <?= $current_zoom ?>);
                currentMarker.setLatLng([lat, lng]);
                circle.setLatLng([lat, lng]);
                
                // Update popup
                currentMarker.bindPopup('<b>Lokasi Saat Ini dari Browser</b><br>Lat: ' + lat.toFixed(6) + '<br>Lng: ' + lng.toFixed(6))
                    .openPopup();
                    
                alert('Lokasi berhasil diperbarui dari GPS browser Anda! Silakan klik "Simpan Perubahan" untuk menyimpan.');
            }, function(error) {
                alert('Gagal mendapatkan lokasi: ' + error.message);
            });
        } else {
            alert('Geolocation tidak didukung oleh browser ini.');
        }
    };
    
    // Force map resize after initialization
    setTimeout(function() {
        map.invalidateSize();
    }, 100);
});
</script>