<?php
session_start();
include 'koneksi.php';
include 'config_dev.php';
?>

<?php include 'header.php'; ?>

<!-- Security Warning untuk Mobile -->
<?php if (showSecurityWarning()): ?>
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-triangle"></i> 
    <strong>Perhatian!</strong> Untuk penggunaan di HP, akses lokasi dan kamera mungkin tidak berfungsi optimal tanpa HTTPS.
    Gunakan <a href="panduan_mobile.php" class="alert-link">Panduan Mobile</a> untuk troubleshooting.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="container-fluid p-0 mb-5">
    <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="w-100" src="assets_home/home/img/bg.jpg" alt="Image">
                <div class="carousel-caption">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-7 pt-5">
                                <h1 class="display-4 text-white mb-3 animated slideInDown">Selamat Datang Di Website
                                    Sistem Kepegawaian Yayasan Dhuafa</h1>
                                <?php
								include 'koneksi.php';
								if (!isset($_SESSION["pegawai"])) { ?>
                                <a class="btn btn-primary py-2 px-3 animated slideInDown" href="login.php">
                                    Login
                                    <div class="d-inline-flex btn-sm-square bg-white text-primary rounded-circle ms-2">
                                        <i class="fa fa-arrow-right"></i>
                                    </div>
                                </a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <img class="w-100" src="assets_home/home/img/bg.jpg" alt="Image">
                <div class="carousel-caption">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-7 pt-5">
                                <h1 class="display-4 text-white mb-3 animated slideInDown">Selamat Datang Di Website
                                    Sitem Kepegawaian Yayasan Dhuafa</h1>
                                <?php
								include 'koneksi.php';
								if (!isset($_SESSION["pegawai"])) { ?>
                                <a class="btn btn-primary py-2 px-3 animated slideInDown" href="login.php">
                                    Login
                                    <div class="d-inline-flex btn-sm-square bg-white text-primary rounded-circle ms-2">
                                        <i class="fa fa-arrow-right"></i>
                                    </div>
                                </a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>
<?php
// $lokasianda_lat = $_SESSION['user_latitude'];
// $lokasianda_lng = $_SESSION['user_longitude'];
// echo $lokasianda_lat;
// echo '<br><br>';
// echo $lokasianda_lng;
?>
<?php
if (isset($_SESSION["pegawai"])) {
?>
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.5s">
                <div class="h-100">
                    <h2>Absensi Hari Ini<br><span class="text-success"><?= tanggal(date('Y-m-d')) ?></span></h2>
                    <br>
                    <b class="text-danger">
                        <div id="clock"></div>
                    </b>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <?php
								$idpengguna = $_SESSION["pegawai"]["id"];
								$hari = date('Y-m-d');
								$cekmasuk = $koneksi->query("SELECT * FROM absensi
									WHERE idpengguna='$idpengguna' and date(absenmasuk) = '$hari' and absenmasukstatus='Masuk'") or die(mysqli_error($koneksi));
								$hasilcekmasuk = $cekmasuk->num_rows;
								if ($hasilcekmasuk >= 1) {
								?>
                            <img src="foto/masuk.webp" width="100%">
                            <h3 class="text-center text-success mt-3">Sudah Absen</h3>
                            <?php } else { ?>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#masuk">
                                <img src="foto/masuk.webp" width="100%">
                                <h3 class="text-center mt-3">Absen Masuk</h3>
                            </a>
                            <?php } ?>
                            <div class="modal fade" id="masuk" tabindex="-1" aria-labelledby="exampleModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" style="z-index: 99999;">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Absen Masuk</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <form method="post" action="simpanabsen.php" enctype="multipart/form-data" id="form-masuk">
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <video id="camera-stream" width="100%" height="auto"
                                                        autoplay></video>
                                                    <br>
                                                    <button id="capture-btn" type="button" class="btn btn-success"
                                                        style="background-color: limegreen">Capture</button>
                                                    <input name="foto" id="foto-input" type="text" required>
                                                    <!-- Hidden inputs untuk koordinat -->
                                                    <input type="hidden" name="latitude" id="latitude-masuk">
                                                    <input type="hidden" name="longitude" id="longitude-masuk">
                                                </div>
                                                <div id="location-status-masuk" class="alert alert-info mt-2" style="display:none;">
                                                    <i class="fas fa-map-marker-alt"></i> Mendeteksi lokasi...
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Tutup</button>
                                                <button type="submit" name="masuk" class="btn btn-primary" onclick="return validateLocation('masuk')">Absen
                                                    Masuk</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <?php
								$idpengguna = $_SESSION["pegawai"]["id"];
								$hari = date('Y-m-d');
								$cekpulang = $koneksi->query("SELECT * FROM absensi
									WHERE idpengguna='$idpengguna' and date(absenpulang) = '$hari' and absenpulangstatus='Pulang'") or die(mysqli_error($koneksi));
								$hasilcekpulang = $cekpulang->num_rows;
								if ($hasilcekpulang >= 1) {
								?>
                            <img src="foto/keluar.jpg" width="100%">
                            <h3 class="text-center text-success mt-3">Sudah Absen</h3>
                            <?php } else { ?>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#pulang">
                                <img src="foto/keluar.jpg" width="100%">
                                <h3 class="text-center mt-3">Absen Pulang</h3>
                            </a>
                            <?php } ?>
                            <div class="modal fade" id="pulang" tabindex="-1" aria-labelledby="exampleModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" style="z-index: 99999;">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Absen Pulang</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <form method="post" action="simpanabsen.php" enctype="multipart/form-data" id="form-pulang">
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <video id="camera-stream2" width="100%" height="auto"
                                                        autoplay></video>
                                                    <br>
                                                    <button id="capture-btn2" type="button" class="btn btn-danger"
                                                        style="background-color: limegreen">Capture</button>
                                                    <input name="foto" id="foto-input2" type="text" required>
                                                    <!-- Hidden inputs untuk koordinat -->
                                                    <input type="hidden" name="latitude" id="latitude-pulang">
                                                    <input type="hidden" name="longitude" id="longitude-pulang">
                                                </div>
                                                <div id="location-status-pulang" class="alert alert-info mt-2" style="display:none;">
                                                    <i class="fas fa-map-marker-alt"></i> Mendeteksi lokasi...
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Tutup</button>
                                                <button type="submit" name="pulang" class="btn btn-primary" onclick="return validateLocation('pulang')">Absen
                                                    Pulang</button>
                                            </div>
                                        </form>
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
<?php } else { ?>
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.5s">
                <div class="h-100">
                    <h2>Sudahkan anda absen hari ini ?</h2>
                    <br>
                    <b class="text-danger">
                        <div id="clock"></div>
                    </b>
                    <br>
                    <a class="btn btn-primary" href="login.php">Login Sekarang Untuk Absensi</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>
<?php
include 'footer.php';
?>
<?php

?>
<script>
function updateTime() {
    var now = new Date();
    var hours = now.getHours();
    var minutes = now.getMinutes();
    var seconds = now.getSeconds();
    hours = hours < 10 ? "0" + hours : hours;
    minutes = minutes < 10 ? "0" + minutes : minutes;
    seconds = seconds < 10 ? "0" + seconds : seconds;
    var timeString = hours + ":" + minutes + ":" + seconds;
    document.getElementById("clock").innerHTML = 'Waktu : ' + timeString;
}
setInterval(updateTime, 1000);
</script>
<script>
// Mobile-compatible camera setup
function setupCamera(videoId) {
    const video = document.getElementById(videoId);
    
    // Constraints untuk mobile compatibility
    const constraints = {
        video: {
            facingMode: { ideal: "user" }, // Front camera preferred
            width: { ideal: 640 },
            height: { ideal: 480 }
        }
    };
    
    // Check if getUserMedia is supported
    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        navigator.mediaDevices.getUserMedia(constraints)
            .then(function(stream) {
                video.srcObject = stream;
                video.play();
                console.log('Camera initialized for:', videoId);
            })
            .catch(function(error) {
                console.log('Error accessing camera:', error);
                // Fallback untuk mobile
                if (error.name === 'NotAllowedError') {
                    alert('Izin kamera ditolak. Harap izinkan akses kamera di browser.');
                } else if (error.name === 'NotFoundError') {
                    alert('Kamera tidak ditemukan di perangkat ini.');
                } else {
                    alert('Error mengakses kamera: ' + error.message);
                }
            });
    } else {
        alert('Browser tidak mendukung akses kamera.');
    }
}

// Initialize camera when modal is shown
document.getElementById('masuk').addEventListener('shown.bs.modal', function () {
    setupCamera('camera-stream');
    getLocationForAttendance('masuk');
});

document.getElementById('pulang').addEventListener('shown.bs.modal', function () {
    setupCamera('camera-stream2');
    getLocationForAttendance('pulang');
});

// Capture button click event
document.getElementById('capture-btn').addEventListener('click', function() {
    var video = document.getElementById('camera-stream');
    var canvas = document.createElement('canvas');
    canvas.width = video.videoWidth || 640;
    canvas.height = video.videoHeight || 480;
    canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
    var dataURL = canvas.toDataURL('image/jpeg', 0.8); // Kompres untuk mobile
    document.getElementById('foto-input').value = dataURL;
    
    // Visual feedback
    var btn = document.getElementById('capture-btn');
    btn.innerHTML = 'Foto Diambil ✓';
    btn.className = 'btn btn-success';
    setTimeout(function() {
        btn.innerHTML = 'Capture';
        btn.className = 'btn btn-success';
    }, 2000);
});

// Fungsi untuk mendapatkan lokasi
function getLocationForAttendance(type) {
    const statusElement = document.getElementById('location-status-' + type);
    const latInput = document.getElementById('latitude-' + type);
    const lngInput = document.getElementById('longitude-' + type);
    
    statusElement.style.display = 'block';
    statusElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mendeteksi lokasi...';
    
    if (navigator.geolocation) {
        // Options untuk mobile compatibility
        const options = {
            enableHighAccuracy: true,
            timeout: 30000,  // 30 detik
            maximumAge: 30000 // Cache 30 detik
        };
        
        navigator.geolocation.getCurrentPosition(function(position) {
            latInput.value = position.coords.latitude;
            lngInput.value = position.coords.longitude;
            
            statusElement.className = 'alert alert-success mt-2';
            statusElement.innerHTML = '<i class="fas fa-check-circle"></i> Lokasi berhasil dideteksi<br>' +
                                    '<small>Lat: ' + position.coords.latitude.toFixed(6) + 
                                    ', Lng: ' + position.coords.longitude.toFixed(6) + '</small>';
            
            // Simpan ke session juga
            fetch('store_location.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'latitude=' + position.coords.latitude + '&longitude=' + position.coords.longitude
            });
            
            console.log('Location detected:', position.coords.latitude, position.coords.longitude);
            
        }, function(error) {
            let errorMessage = '';
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    errorMessage = "Izin lokasi ditolak. Harap aktifkan izin lokasi di browser.";
                    break;
                case error.POSITION_UNAVAILABLE:
                    errorMessage = "Informasi lokasi tidak tersedia. Pastikan GPS aktif.";
                    break;
                case error.TIMEOUT:
                    errorMessage = "Timeout mendapatkan lokasi. Coba lagi.";
                    break;
                default:
                    errorMessage = "Error tidak dikenal: " + error.message;
                    break;
            }
            
            statusElement.className = 'alert alert-danger mt-2';
            statusElement.innerHTML = '<i class="fas fa-exclamation-triangle"></i> ' + errorMessage + 
                                    '<br><button class="btn btn-sm btn-warning mt-2" onclick="getLocationForAttendance(\'' + type + '\')">Coba Lagi</button>';
        }, options);
    } else {
        statusElement.className = 'alert alert-danger mt-2';
        statusElement.innerHTML = '<i class="fas fa-times-circle"></i> Browser tidak mendukung deteksi lokasi';
    }
}

// Event listener untuk modal absen masuk
// (sudah dipindah ke setupCamera function di atas)

// Event listener untuk modal absen pulang  
// (sudah dipindah ke setupCamera function di atas)

// Capture button 2 click event
document.getElementById('capture-btn2').addEventListener('click', function() {
    var video = document.getElementById('camera-stream2');
    var canvas = document.createElement('canvas');
    canvas.width = video.videoWidth || 640;
    canvas.height = video.videoHeight || 480;
    canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
    var dataURL = canvas.toDataURL('image/jpeg', 0.8); // Kompres untuk mobile
    document.getElementById('foto-input2').value = dataURL;
    
    // Visual feedback
    var btn = document.getElementById('capture-btn2');
    btn.innerHTML = 'Foto Diambil ✓';
    btn.className = 'btn btn-success';
    setTimeout(function() {
        btn.innerHTML = 'Capture';
        btn.className = 'btn btn-danger';
    }, 2000);
});

// Fungsi validasi lokasi sebelum submit
function validateLocation(type) {
    const latInput = document.getElementById('latitude-' + type);
    const lngInput = document.getElementById('longitude-' + type);
    const fotoInput = document.getElementById('foto-input' + (type === 'pulang' ? '2' : ''));
    
    if (!latInput.value || !lngInput.value) {
        alert('Lokasi belum terdeteksi. Harap tunggu hingga lokasi berhasil dideteksi atau klik "Coba Lagi".');
        return false;
    }
    
    if (!fotoInput.value) {
        alert('Harap ambil foto terlebih dahulu dengan menekan tombol "Capture".');
        return false;
    }
    
    return true;
}
</script>