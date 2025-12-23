<?php
session_start();
include 'koneksi.php';

// Ambil data koordinat kantor dari database admin
function getKoordinatKantor($koneksi) {
    $ambil_lat = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'default_lat'");
    $ambil_lng = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'default_lng'");
    $ambil_radius = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'radius_absen'");
    
    $kantor_lat = ($ambil_lat && $ambil_lat->num_rows > 0) ? (float)$ambil_lat->fetch_assoc()['option_value'] : -8.251889;
    $kantor_lng = ($ambil_lng && $ambil_lng->num_rows > 0) ? (float)$ambil_lng->fetch_assoc()['option_value'] : 115.076818;
    $radius = ($ambil_radius && $ambil_radius->num_rows > 0) ? (float)$ambil_radius->fetch_assoc()['option_value'] : 100;
    
    return [
        'lat' => $kantor_lat,
        'lng' => $kantor_lng,
        'radius' => $radius
    ];
}

$koordinat_kantor = getKoordinatKantor($koneksi);

if (!isset($_SESSION["id"])) {
    echo "<script>alert('Anda harus login terlebih dahulu');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

include 'header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4><i class="fas fa-map-marker-alt"></i> Info Lokasi - Optimized untuk Laptop</h4>
                </div>
                <div class="card-body">
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        <strong>Khusus Laptop:</strong> Sistem akan menggunakan WiFi/IP location untuk akurasi terbaik di laptop.
                        Klik tombol di bawah untuk mencoba berbagai metode deteksi lokasi.
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-header bg-light">
                                    <h5><i class="fas fa-building"></i> Koordinat Kantor</h5>
                                </div>
                                <div class="card-body">
                                    <div class="coordinate-display">
                                        <div class="row">
                                            <div class="col-6">
                                                <strong>Latitude:</strong><br>
                                                <span id="kantor-lat" class="text-primary"><?= $koordinat_kantor['lat'] ?></span>
                                            </div>
                                            <div class="col-6">
                                                <strong>Longitude:</strong><br>
                                                <span id="kantor-lng" class="text-primary"><?= $koordinat_kantor['lng'] ?></span>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <strong>Radius Absen:</strong> 
                                            <span id="radius-absen" class="badge badge-info"><?= $koordinat_kantor['radius'] ?> meter</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-success">
                                <div class="card-header bg-light">
                                    <h5><i class="fas fa-user-circle"></i> Lokasi Anda</h5>
                                </div>
                                <div class="card-body">
                                    <div class="coordinate-display">
                                        <div class="row">
                                            <div class="col-6">
                                                <strong>Latitude:</strong><br>
                                                <span id="user-lat" class="text-success">Detecting...</span>
                                            </div>
                                            <div class="col-6">
                                                <strong>Longitude:</strong><br>
                                                <span id="user-lng" class="text-success">Detecting...</span>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <strong>Jarak ke Kantor:</strong> 
                                            <span id="jarak-kantor" class="badge badge-secondary">Calculating...</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Metode Deteksi Lokasi untuk Laptop -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-satellite-dish"></i> Metode Deteksi Lokasi</h5>
                        </div>
                        <div class="card-body">
                            <div class="btn-group mb-3" role="group">
                                <button type="button" class="btn btn-primary" onclick="detectWiFiLocation()">
                                    <i class="fas fa-wifi"></i> WiFi/IP Location (Recommended)
                                </button>
                                <button type="button" class="btn btn-secondary" onclick="detectHighAccuracy()">
                                    <i class="fas fa-satellite"></i> High Accuracy GPS
                                </button>
                                <button type="button" class="btn btn-info" onclick="detectFastLocation()">
                                    <i class="fas fa-bolt"></i> Fast Detection
                                </button>
                            </div>
                            <div id="detection-status" class="alert alert-warning">
                                <i class="fas fa-info-circle"></i> Pilih metode deteksi di atas untuk memulai
                            </div>
                        </div>
                    </div>

                    <!-- Status Absensi -->
                    <div id="status-absensi" class="text-center mb-4">
                        <div class="alert alert-warning">
                            <i class="fas fa-clock"></i> Menunggu deteksi lokasi...
                        </div>
                    </div>

                    <!-- Peta -->
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-map"></i> Peta Lokasi</h5>
                        </div>
                        <div class="card-body">
                            <div id="map" style="height: 400px; width: 100%;"></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<style>
.coordinate-display {
    font-family: 'Courier New', monospace;
    background: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    border: 1px solid #e9ecef;
}

.detection-result {
    background: #e7f3ff;
    border: 1px solid #b8daff;
    padding: 10px;
    border-radius: 4px;
    margin: 10px 0;
}
</style>

<!-- Google Maps API dengan Geometry Library -->
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyArF0QiK8CUtO3LCvBUoN1cMiHhsTbfIEg&libraries=geometry&callback=initMap"></script>

<script>
let map, kantorMarker, userMarker, radiusCircle;
let userLat, userLng;

// Koordinat kantor dari PHP
const kantorLat = <?= $koordinat_kantor['lat'] ?>;
const kantorLng = <?= $koordinat_kantor['lng'] ?>;
const radiusAbsen = <?= $koordinat_kantor['radius'] ?>;

// Inisialisasi Google Maps
function initMap() {
    console.log('🗺️ Google Maps API loaded');
    
    map = new google.maps.Map(document.getElementById('map'), {
        center: {lat: kantorLat, lng: kantorLng},
        zoom: 15,
        mapTypeId: google.maps.MapTypeId.ROADMAP
    });

    // Marker kantor (merah)
    kantorMarker = new google.maps.Marker({
        position: {lat: kantorLat, lng: kantorLng},
        map: map,
        title: 'Lokasi Kantor',
        icon: {
            url: 'https://maps.google.com/mapfiles/ms/icons/red-dot.png',
            scaledSize: new google.maps.Size(40, 40)
        }
    });

    // Circle radius absensi
    radiusCircle = new google.maps.Circle({
        strokeColor: '#FF0000',
        strokeOpacity: 0.8,
        strokeWeight: 2,
        fillColor: '#FF0000',
        fillOpacity: 0.15,
        map: map,
        center: {lat: kantorLat, lng: kantorLng},
        radius: radiusAbsen
    });

    var kantorInfoWindow = new google.maps.InfoWindow({
        content: `
            <div style="text-align: center;">
                <h6 style="margin: 0; color: #dc3545;">
                    <i class="fas fa-building"></i> Kantor
                </h6>
                <p style="margin: 5px 0; font-size: 12px;">
                    ${kantorLat.toFixed(6)}, ${kantorLng.toFixed(6)}
                </p>
                <span style="background: #dc3545; color: white; padding: 2px 6px; border-radius: 10px; font-size: 11px;">
                    Radius: ${radiusAbsen}m
                </span>
            </div>
        `
    });

    kantorMarker.addListener('click', function() {
        kantorInfoWindow.open(map, kantorMarker);
    });
}

// Metode 1: WiFi/IP Location (Terbaik untuk laptop)
function detectWiFiLocation() {
    updateDetectionStatus('📶 Mendeteksi lokasi via WiFi/IP...', 'info');
    
    const options = {
        enableHighAccuracy: false,    // Gunakan WiFi/Cell tower
        timeout: 10000,              // 10 detik
        maximumAge: 300000           // Cache 5 menit
    };
    
    navigator.geolocation.getCurrentPosition(
        (position) => handleLocationSuccess(position, 'WiFi/IP Location'),
        (error) => handleLocationError(error, 'WiFi/IP Location'),
        options
    );
}

// Metode 2: High Accuracy GPS
function detectHighAccuracy() {
    updateDetectionStatus('🛰️ Mendeteksi lokasi via GPS...', 'info');
    
    const options = {
        enableHighAccuracy: true,
        timeout: 30000,
        maximumAge: 0
    };
    
    navigator.geolocation.getCurrentPosition(
        (position) => handleLocationSuccess(position, 'High Accuracy GPS'),
        (error) => handleLocationError(error, 'High Accuracy GPS'),
        options
    );
}

// Metode 3: Fast Detection
function detectFastLocation() {
    updateDetectionStatus('⚡ Fast detection...', 'info');
    
    const options = {
        enableHighAccuracy: false,
        timeout: 5000,
        maximumAge: 600000  // 10 menit cache
    };
    
    navigator.geolocation.getCurrentPosition(
        (position) => handleLocationSuccess(position, 'Fast Detection'),
        (error) => handleLocationError(error, 'Fast Detection'),
        options
    );
}

function handleLocationSuccess(position, method) {
    userLat = position.coords.latitude;
    userLng = position.coords.longitude;
    const accuracy = position.coords.accuracy;

    console.log(`✅ ${method} berhasil:`, userLat, userLng, 'Akurasi:', accuracy);

    // Update koordinat display
    document.getElementById('user-lat').textContent = userLat.toFixed(6);
    document.getElementById('user-lng').textContent = userLng.toFixed(6);

    // Hitung jarak menggunakan Google Maps Geometry
    const jarak = calculateDistance(kantorLat, kantorLng, userLat, userLng);
    document.getElementById('jarak-kantor').textContent = jarak.toFixed(0) + ' meter';
    document.getElementById('jarak-kantor').className = jarak <= radiusAbsen ? 'badge badge-success' : 'badge badge-danger';

    // Update status deteksi
    updateDetectionStatus(`✅ ${method} berhasil! Akurasi: ±${accuracy ? accuracy.toFixed(0) : 'Unknown'} meter`, 'success');

    // Update status absensi
    updateAbsensiStatus(jarak);

    // Update marker di peta
    updateMapMarkers();

    // Simpan ke session
    fetch('store_location.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'latitude=' + userLat + '&longitude=' + userLng
    });
}

function handleLocationError(error, method) {
    let message = `❌ ${method} gagal: `;
    switch(error.code) {
        case 1:
            message += 'Izin lokasi ditolak. Aktifkan izin lokasi di browser.';
            break;
        case 2:
            message += 'Lokasi tidak tersedia. Periksa koneksi WiFi.';
            break;
        case 3:
            message += 'Timeout. Koneksi lambat atau sinyal lemah.';
            break;
        default:
            message += error.message;
    }
    
    updateDetectionStatus(message, 'danger');
}

function calculateDistance(lat1, lng1, lat2, lng2) {
    if (google.maps.geometry) {
        const point1 = new google.maps.LatLng(lat1, lng1);
        const point2 = new google.maps.LatLng(lat2, lng2);
        return google.maps.geometry.spherical.computeDistanceBetween(point1, point2);
    } else {
        // Fallback Haversine
        const R = 6371000;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lng2 - lng1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c;
    }
}

function updateDetectionStatus(message, type) {
    const statusDiv = document.getElementById('detection-status');
    statusDiv.textContent = message;
    statusDiv.className = 'alert alert-' + type;
}

function updateAbsensiStatus(jarak) {
    const statusDiv = document.getElementById('status-absensi');
    
    if (jarak <= radiusAbsen) {
        statusDiv.innerHTML = `
            <div class="alert alert-success">
                <i class="fas fa-check-circle fa-2x mb-2"></i>
                <h5>✅ ABSENSI DIIZINKAN</h5>
                <p>Anda berada dalam radius kantor (${jarak.toFixed(0)} meter)</p>
                <a href="simpanabsen.php" class="btn btn-success">
                    <i class="fas fa-clock"></i> Lakukan Absensi
                </a>
            </div>
        `;
    } else {
        statusDiv.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-times-circle fa-2x mb-2"></i>
                <h5>❌ ABSENSI DITOLAK</h5>
                <p>Anda di luar radius kantor (${jarak.toFixed(0)} meter)</p>
                <small>Minimum jarak: ${radiusAbsen} meter</small>
            </div>
        `;
    }
}

function updateMapMarkers() {
    // Hapus marker user sebelumnya
    if (userMarker) {
        userMarker.setMap(null);
    }

    // Tambah marker user baru
    userMarker = new google.maps.Marker({
        position: {lat: userLat, lng: userLng},
        map: map,
        title: 'Lokasi Anda',
        icon: {
            url: 'https://maps.google.com/mapfiles/ms/icons/green-dot.png',
            scaledSize: new google.maps.Size(32, 32)
        }
    });

    var userInfoWindow = new google.maps.InfoWindow({
        content: `
            <div style="text-align: center;">
                <h6 style="margin: 0; color: #28a745;">
                    <i class="fas fa-user-circle"></i> Lokasi Anda
                </h6>
                <p style="margin: 5px 0; font-size: 12px;">
                    ${userLat.toFixed(6)}, ${userLng.toFixed(6)}
                </p>
                <span style="background: #28a745; color: white; padding: 2px 6px; border-radius: 10px; font-size: 11px;">
                    Google Maps ✓
                </span>
            </div>
        `
    });

    userMarker.addListener('click', function() {
        userInfoWindow.open(map, userMarker);
    });

    // Adjust map view
    const bounds = new google.maps.LatLngBounds();
    bounds.extend(kantorMarker.getPosition());
    bounds.extend(userMarker.getPosition());
    map.fitBounds(bounds);
}

// Auto-start dengan WiFi detection saat halaman dimuat
window.addEventListener('load', function() {
    setTimeout(() => {
        if (navigator.geolocation) {
            detectWiFiLocation();
        }
    }, 2000);
});
</script>

<?php include 'footer.php'; ?>