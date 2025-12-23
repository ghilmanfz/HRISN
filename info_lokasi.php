<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION["pegawai"])) {
    echo "<script>alert('Anda harus login sebagai pegawai');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

// Ambil koordinat kantor dari database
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
?>

<?php include 'header.php'; ?>

<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-12">
                <div class="section-header text-center">
                    <h1 class="display-5 mb-3">Informasi Lokasi Kantor</h1>
                    <p>Lokasi kantor dan radius absensi yang telah ditetapkan oleh admin</p>
                </div>
            </div>
        </div>
        
        <div class="row g-4 mt-3">
            <!-- Info Koordinat Kantor -->
            <div class="col-lg-4">
                <div class="card h-100 shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-building"></i> Koordinat Kantor</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <strong>Latitude:</strong><br>
                            <span class="text-primary" id="kantor-lat"><?= $koordinat_kantor['lat'] ?></span>
                        </div>
                        <div class="mb-3">
                            <strong>Longitude:</strong><br>
                            <span class="text-primary" id="kantor-lng"><?= $koordinat_kantor['lng'] ?></span>
                        </div>
                        <div class="mb-3">
                            <strong>Radius Absensi:</strong><br>
                            <span class="badge badge-success" id="radius-absen"><?= $koordinat_kantor['radius'] ?> meter</span>
                        </div>
                        <div class="alert alert-info">
                            <small><i class="fas fa-info-circle"></i> Anda hanya dapat melakukan absensi dalam radius ini dari titik kantor</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Info Lokasi Saya -->
            <div class="col-lg-4">
                <div class="card h-100 shadow">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-map-marker-alt"></i> Lokasi Saya</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <strong>Latitude:</strong><br>
                            <span class="text-success" id="user-lat">Belum dideteksi</span>
                        </div>
                        <div class="mb-3">
                            <strong>Longitude:</strong><br>
                            <span class="text-success" id="user-lng">Belum dideteksi</span>
                        </div>
                        <div class="mb-3">
                            <strong>Jarak ke Kantor:</strong><br>
                            <span class="badge badge-info" id="jarak-kantor">Menghitung...</span>
                        </div>
                        <button class="btn btn-success btn-block" onclick="getMyLocation()">
                            <i class="fas fa-crosshairs"></i> Deteksi Lokasi Real-time
                        </button>
                        <div class="mt-2">
                            <small class="text-info">
                                <i class="fas fa-sync fa-spin" id="auto-refresh-icon" style="display:none;"></i>
                                <span id="refresh-status">Klik untuk mendapatkan koordinat GPS terbaru</span>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Status Absensi -->
            <div class="col-lg-4">
                <div class="card h-100 shadow">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0"><i class="fas fa-check-circle"></i> Status Absensi</h5>
                    </div>
                    <div class="card-body">
                        <div id="status-absensi">
                            <div class="text-center">
                                <i class="fas fa-map-marked-alt fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Deteksi lokasi untuk melihat status absensi</p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="index.php" class="btn btn-primary btn-block">
                                <i class="fas fa-home"></i> Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Peta Lokasi -->
        <div class="row mt-4">
            <div class="col-lg-12">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-map"></i> Peta Lokasi</h5>
                    </div>
                    <div class="card-body">
                        <div id="map" style="height: 400px; width: 100%; border-radius: 8px;"></div>
                        <div class="mt-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-danger rounded-circle" style="width: 15px; height: 15px; margin-right: 8px;"></div>
                                        <small>Lokasi Kantor</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success rounded-circle" style="width: 15px; height: 15px; margin-right: 8px;"></div>
                                        <small>Lokasi Saya</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <div style="width: 15px; height: 2px; background-color: #ff0000; margin-right: 8px;"></div>
                                        <small>Radius Absensi</small>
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

<!-- Google Maps API dengan Geometry Library -->
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyArF0QiK8CUtO3LCvBUoN1cMiHhsTbfIEg&libraries=geometry&callback=initMap"></script>

<script>
// Koordinat kantor dari PHP
var kantorLat = <?= $koordinat_kantor['lat'] ?>;
var kantorLng = <?= $koordinat_kantor['lng'] ?>;
var radiusAbsen = <?= $koordinat_kantor['radius'] ?>;

var map, kantorMarker, userMarker, radiusCircle;
var userLat = null, userLng = null;

// Inisialisasi peta Google Maps
function initMap() {
    // Inisialisasi map
    map = new google.maps.Map(document.getElementById('map'), {
        zoom: 16,
        center: {lat: kantorLat, lng: kantorLng},
        mapTypeId: google.maps.MapTypeId.ROADMAP,
        streetViewControl: false,
        mapTypeControl: true,
        fullscreenControl: true
    });
    
    // Marker kantor (merah)
    kantorMarker = new google.maps.Marker({
        position: {lat: kantorLat, lng: kantorLng},
        map: map,
        title: 'Kantor - Titik Pusat Absensi',
        icon: {
            url: 'https://maps.google.com/mapfiles/ms/icons/red-dot.png',
            scaledSize: new google.maps.Size(40, 40)
        }
    });
    
    // Info window untuk kantor
    var kantorInfoWindow = new google.maps.InfoWindow({
        content: '<div><strong>🏢 Kantor</strong><br>Titik Pusat Absensi<br>Radius: ' + radiusAbsen + ' meter</div>'
    });
    
    kantorMarker.addListener('click', function() {
        kantorInfoWindow.open(map, kantorMarker);
    });
    
    // Circle radius absensi
    radiusCircle = new google.maps.Circle({
        strokeColor: '#FF0000',
        strokeOpacity: 0.8,
        strokeWeight: 2,
        fillColor: '#FF0000',
        fillOpacity: 0.1,
        map: map,
        center: {lat: kantorLat, lng: kantorLng},
        radius: radiusAbsen
    });
    
    // Auto deteksi lokasi saat peta dimuat
    getMyLocation();
}

// Fungsi untuk menghitung jarak menggunakan Google Maps Geometry
function calculateDistance(lat1, lon1, lat2, lon2) {
    // Gunakan Google Maps Geometry API untuk akurasi tinggi
    if (google.maps.geometry) {
        var point1 = new google.maps.LatLng(lat1, lon1);
        var point2 = new google.maps.LatLng(lat2, lon2);
        return google.maps.geometry.spherical.computeDistanceBetween(point1, point2);
    } else {
        // Fallback ke Haversine jika Geometry API tidak tersedia
        return haversineDistance(lat1, lon1, lat2, lon2);
    }
}

// Fungsi Haversine sebagai fallback
function haversineDistance(lat1, lon1, lat2, lon2) {
    var R = 6371000; // Radius bumi dalam meter
    var dLat = (lat2 - lat1) * Math.PI / 180;
    var dLon = (lon2 - lon1) * Math.PI / 180;
    var a = Math.sin(dLat/2) * Math.sin(dLat/2) +
            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
            Math.sin(dLon/2) * Math.sin(dLon/2);
    var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    var distance = R * c;
    return distance;
}

// Fungsi untuk mendapatkan lokasi pengguna dengan optimasi laptop
function getMyLocation() {
    if (navigator.geolocation) {
        // Deteksi device type
        var isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        
        console.log('Device detected:', isMobile ? 'Mobile' : 'Laptop/Desktop');
        
        // Coba metode terbaik untuk laptop: WiFi/IP based location
        const wifiOptions = {
            enableHighAccuracy: false,    // Gunakan WiFi/Cell tower untuk laptop
            timeout: 10000,              // 10 detik timeout untuk laptop
            maximumAge: 300000           // Cache 5 menit untuk WiFi-based location
        };
        
        // Untuk laptop, langsung gunakan WiFi-based location
        navigator.geolocation.getCurrentPosition(
            function(position) {
                userLat = position.coords.latitude;
                userLng = position.coords.longitude;
                
                console.log('Lokasi berhasil didapat (WiFi/IP):', userLat, userLng);
                console.log('Akurasi:', position.coords.accuracy, 'meter');
                
                // Update display koordinat user
                document.getElementById('user-lat').textContent = userLat.toFixed(6);
                document.getElementById('user-lng').textContent = userLng.toFixed(6);
                
                // Tampilkan info akurasi dengan device type
                var deviceInfo = isMobile ? 'Mobile GPS' : 'Laptop WiFi/IP';
                var accuracyText = position.coords.accuracy ? position.coords.accuracy.toFixed(0) : 'Unknown';
                
                document.getElementById('user-lng').innerHTML += '<br><small class="text-muted">Akurasi: ±' + 
                    accuracyText + ' meter (' + deviceInfo + ')</small>';
                
                // Hitung jarak ke kantor menggunakan Google Maps Geometry (lebih akurat)
                var jarak = calculateDistance(kantorLat, kantorLng, userLat, userLng);
                document.getElementById('jarak-kantor').textContent = jarak.toFixed(0) + ' meter';
            
            console.log('Real-time GPS updated:', userLat, userLng, 'Accuracy:', position.coords.accuracy);
            
        }, function(error) {
            console.log('WiFi/IP location failed, trying fallback...');
            
            // Fallback: coba dengan high accuracy untuk device yang mendukung GPS
            const gpsOptions = {
                enableHighAccuracy: true,
                timeout: 20000,
                maximumAge: 0
            };
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    userLat = position.coords.latitude;
                    userLng = position.coords.longitude;
                    
                    console.log('Fallback GPS berhasil:', userLat, userLng);
                    
                    // Update display dengan metode fallback
                    document.getElementById('user-lat').textContent = userLat.toFixed(6);
                    document.getElementById('user-lng').textContent = userLng.toFixed(6);
                    document.getElementById('user-lng').innerHTML += '<br><small class="text-muted">Akurasi: ±' + 
                        (position.coords.accuracy ? position.coords.accuracy.toFixed(0) : 'Unknown') + ' meter (Fallback GPS)</small>';
                    
                    var jarak = calculateDistance(kantorLat, kantorLng, userLat, userLng);
                    document.getElementById('jarak-kantor').textContent = jarak.toFixed(0) + ' meter';
                    
                    // Update status dan marker seperti biasa
                    updateLocationDisplay();
                },
                function(finalError) {
                    handleLocationError(finalError);
                },
                gpsOptions
            );
        }, wifiOptions);
    } else {
        alert('Geolocation tidak didukung oleh browser ini.');
    }
}

// Fungsi untuk update tampilan setelah lokasi didapat
function updateLocationDisplay() {
    // Update status absensi berdasarkan koordinat real-time
    var jarak = calculateDistance(kantorLat, kantorLng, userLat, userLng);
    var statusAbsensi = document.getElementById('status-absensi');
    
    if (jarak <= radiusAbsen) {
        statusAbsensi.innerHTML = `
            <div class="text-center">
                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                <h5 class="text-success">Dalam Radius Absensi</h5>
                <p class="text-muted">Anda dapat melakukan absensi</p>
                <span class="badge badge-success">Jarak: ${jarak.toFixed(0)} meter</span>
                <br><small class="text-muted mt-2">Google Maps ✓</small>
            </div>
        `;
    } else {
        statusAbsensi.innerHTML = `
            <div class="text-center">
                <i class="fas fa-times-circle fa-3x text-danger mb-3"></i>
                <h5 class="text-danger">Di Luar Radius Absensi</h5>
                <p class="text-muted">Anda tidak dapat melakukan absensi</p>
                <span class="badge badge-danger">Jarak: ${jarak.toFixed(0)} meter</span>
                <br><small class="text-muted mt-2">Google Maps ✓</small>
            </div>
        `;
    }
    
    // Tambahkan marker user (hijau) ke peta
    if (userMarker) {
        userMarker.setMap(null);
    }
    
    userMarker = new google.maps.Marker({
        position: {lat: userLat, lng: userLng},
        map: map,
        title: 'Lokasi Anda Saat Ini',
        icon: {
            url: 'https://maps.google.com/mapfiles/ms/icons/green-dot.png',
            scaledSize: new google.maps.Size(32, 32)
        }
    });
    
    var userInfoWindow = new google.maps.InfoWindow({
        content: `
            <div style="font-family: Arial; text-align: center;">
                <h6 style="margin: 0; color: #28a745;">
                    <i class="fas fa-user-circle"></i> Lokasi Anda
                </h6>
                <p style="margin: 5px 0; font-size: 12px;">
                    ${userLat.toFixed(6)}, ${userLng.toFixed(6)}
                </p>
                <span style="background: #28a745; color: white; padding: 2px 6px; 
                       border-radius: 10px; font-size: 11px;">
                    Google Maps ✓
                </span>
            </div>
        `
    });
    
    userMarker.addListener('click', function() {
        userInfoWindow.open(map, userMarker);
    });
    
    // Zoom peta untuk menampilkan kedua marker
    var bounds = new google.maps.LatLngBounds();
    bounds.extend(kantorMarker.getPosition());
    bounds.extend(userMarker.getPosition());
    map.fitBounds(bounds);
    map.setZoom(Math.min(map.getZoom(), 16));
    
    // Simpan koordinat ke session
    fetch('store_location.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'latitude=' + userLat + '&longitude=' + userLng
    });
    
    console.log('Location updated successfully');
}

// Fungsi untuk handle error lokasi
function handleLocationError(error) {
    let errorMessage = '';
    switch(error.code) {
        case error.PERMISSION_DENIED:
            errorMessage = "Izin lokasi ditolak. Silakan aktifkan izin lokasi di browser.";
            break;
        case error.POSITION_UNAVAILABLE:
            errorMessage = "Lokasi tidak tersedia. Pastikan WiFi aktif atau coba di area dengan sinyal baik.";
            break;
        case error.TIMEOUT:
            errorMessage = "Timeout. Koneksi lambat atau sinyal lemah.";
            break;
        default:
            errorMessage = "Error: " + error.message;
    }
    
    document.getElementById('status-absensi').innerHTML = `
        <div class="text-center">
            <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
            <h5 class="text-warning">Gagal Mendapatkan Lokasi</h5>
            <p class="text-muted">${errorMessage}</p>
            <button class="btn btn-primary btn-sm" onclick="getMyLocation()">
                <i class="fas fa-redo"></i> Coba Lagi
            </button>
        </div>
    `;
    
    console.log('Location error:', errorMessage);
            document.getElementById('jarak-kantor').textContent = jarak.toFixed(0) + ' meter';
            
            // Update status absensi berdasarkan koordinat real-time
            var statusAbsensi = document.getElementById('status-absensi');
            if (jarak <= radiusAbsen) {
                statusAbsensi.innerHTML = `
                    <div class="text-center">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <h5 class="text-success">Dalam Radius Absensi</h5>
                        <p class="text-muted">Anda dapat melakukan absensi</p>
                        <span class="badge badge-success">Jarak: ${jarak.toFixed(0)} meter</span>
                        <br><small class="text-muted mt-2">Google Maps GPS ✓</small>
                    </div>
                `;
            } else {
                statusAbsensi.innerHTML = `
                    <div class="text-center">
                        <i class="fas fa-times-circle fa-3x text-danger mb-3"></i>
                        <h5 class="text-danger">Di Luar Radius Absensi</h5>
                        <p class="text-muted">Anda tidak dapat melakukan absensi</p>
                        <span class="badge badge-danger">Jarak: ${jarak.toFixed(0)} meter</span>
                        <br><small class="text-muted mt-2">Google Maps GPS ✓</small>
                    </div>
                `;
            }
            
            // Tambahkan marker user (hijau) ke peta dengan koordinat real-time
            if (userMarker) {
                userMarker.setMap(null);
            }
            
            userMarker = new google.maps.Marker({
                position: {lat: userLat, lng: userLng},
                map: map,
                title: 'Lokasi Anda Saat Ini',
                icon: {
                    url: 'https://maps.google.com/mapfiles/ms/icons/green-dot.png',
                    scaledSize: new google.maps.Size(32, 32)
                }
            });
            
            var userInfoWindow = new google.maps.InfoWindow({
                content: `
                    <div style="font-family: Arial; text-align: center;">
                        <h6 style="margin: 0; color: #28a745;">
                            <i class="fas fa-user-circle"></i> Lokasi Anda
                        </h6>
                        <p style="margin: 5px 0; font-size: 12px;">
                            ${userLat.toFixed(6)}, ${userLng.toFixed(6)}
                        </p>
                        <span style="background: #28a745; color: white; padding: 2px 6px; 
                               border-radius: 10px; font-size: 11px;">
                            Google Maps GPS ✓
                        </span>
                    </div>
                `
            });
            
            userMarker.addListener('click', function() {
                userInfoWindow.open(map, userMarker);
            });
            
            // Zoom peta untuk menampilkan kedua marker dengan Google Maps bounds
            var bounds = new google.maps.LatLngBounds();
            bounds.extend(kantorMarker.getPosition());
            bounds.extend(userMarker.getPosition());
            map.fitBounds(bounds);
            map.setZoom(Math.min(map.getZoom(), 16)); // Limit zoom untuk visibilitas yang baik
            
            // Simpan koordinat real-time ke session via AJAX
            fetch('store_location.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'latitude=' + userLat + '&longitude=' + userLng
            });
            
            console.log('Real-time GPS updated:', userLat, userLng, 'Accuracy:', position.coords.accuracy);
            
        }, function(error) {
            let errorMessage = '';
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    errorMessage = "Izin lokasi ditolak. Aktifkan izin lokasi di browser.";
                    break;
                case error.POSITION_UNAVAILABLE:
                    errorMessage = "Lokasi tidak tersedia. Pastikan GPS aktif dan coba di area terbuka.";
                    break;
                case error.TIMEOUT:
                    errorMessage = "Timeout. Sinyal GPS lemah, coba lagi.";
                    break;
                default:
                    errorMessage = "Error: " + error.message;
            }
            alert('Gagal mendapatkan lokasi real-time: ' + errorMessage);
        }, options);
    } else {
        alert('Geolocation tidak didukung oleh browser ini.');
    }
}

// Auto refresh koordinat kantor setiap 30 detik untuk sinkronisasi dengan admin
setInterval(function() {
    fetch('api_koordinat.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                var newKantorLat = data.data.latitude;
                var newKantorLng = data.data.longitude;
                var newRadius = data.data.radius_meter;
                
                // Update jika ada perubahan
                if (newKantorLat !== kantorLat || newKantorLng !== kantorLng || newRadius !== radiusAbsen) {
                    kantorLat = newKantorLat;
                    kantorLng = newKantorLng;
                    radiusAbsen = newRadius;
                    
                    // Update display
                    document.getElementById('kantor-lat').textContent = kantorLat;
                    document.getElementById('kantor-lng').textContent = kantorLng;
                    document.getElementById('radius-absen').textContent = radiusAbsen + ' meter';
                    
                    // Update peta dengan Google Maps
                    kantorMarker.setPosition({lat: kantorLat, lng: kantorLng});
                    radiusCircle.setCenter({lat: kantorLat, lng: kantorLng});
                    radiusCircle.setRadius(radiusAbsen);
                    
                    // Hitung ulang jarak jika user location ada
                    if (userLat && userLng) {
                        var jarak = calculateDistance(kantorLat, kantorLng, userLat, userLng);
                        document.getElementById('jarak-kantor').textContent = jarak.toFixed(0) + ' meter';
                        
                        // Update status absensi
                        getMyLocation(); // Refresh status
                    }
                    
                    console.log('Koordinat kantor telah diperbarui dari admin');
                }
            }
        })
        .catch(error => console.log('Error updating coordinates:', error));
}, 30000); // 30 detik

// Auto refresh lokasi user setiap 60 detik untuk real-time tracking
let autoRefreshInterval = setInterval(function() {
    if (userLat && userLng) {  // Hanya refresh jika sudah ada lokasi sebelumnya
        document.getElementById('auto-refresh-icon').style.display = 'inline';
        document.getElementById('refresh-status').textContent = 'Memperbarui lokasi...';
        
        getMyLocation(); // Refresh lokasi user
        
        setTimeout(function() {
            document.getElementById('auto-refresh-icon').style.display = 'none';
            document.getElementById('refresh-status').textContent = 'Lokasi diperbarui otomatis setiap 60 detik';
        }, 3000);
    }
}, 60000); // 60 detik
</script>

<?php include 'footer.php'; ?>