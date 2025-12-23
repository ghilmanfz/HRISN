<?php
include 'koneksi.php';
session_start();

// Prioritaskan koordinat real-time dari GPS (POST) daripada session
$lokasianda_lat = isset($_POST['latitude']) ? $_POST['latitude'] : (isset($_SESSION['user_latitude']) ? $_SESSION['user_latitude'] : null);
$lokasianda_lng = isset($_POST['longitude']) ? $_POST['longitude'] : (isset($_SESSION['user_longitude']) ? $_SESSION['user_longitude'] : null);

// Log koordinat yang diterima untuk debugging
error_log("Received GPS coordinates - Lat: " . ($lokasianda_lat ?? 'NULL') . ", Lng: " . ($lokasianda_lng ?? 'NULL'));
error_log("Source: " . (isset($_POST['latitude']) ? 'Real-time GPS' : (isset($_SESSION['user_latitude']) ? 'Session' : 'None')));

// Ambil koordinat kantor dari database admin (sinkronisasi dengan pengaturan admin)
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
        'radius' => $radius // Tetap dalam meter
    ];
}

// Ambil koordinat kantor dari pengaturan admin
$koordinat_kantor = getKoordinatKantor($koneksi);
$officeLat = $koordinat_kantor['lat'];
$officeLong = $koordinat_kantor['lng'];
$radiusInMeter = $koordinat_kantor['radius'];

function haversineDistance($lat1, $lon1, $lat2, $lon2)
{
    $R = 6371000; // Radius bumi dalam meter
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    $distance = $R * $c;
    return $distance; // Return distance in meters
}

// Koordinat user yang benar (tidak terbalik)
$userLat = $lokasianda_lat;
$userLong = $lokasianda_lng;

// Debug log untuk troubleshooting
error_log("User Coordinates: Lat=$userLat, Lng=$userLong");
error_log("Office Coordinates: Lat=$officeLat, Lng=$officeLong");
error_log("Radius: $radiusInMeter meters");

// Validasi koordinat user tersedia
if (!$userLat || !$userLong) {
    echo "<script>alert('Gagal: Lokasi Anda tidak terdeteksi. Pastikan GPS aktif dan izinkan akses lokasi.');</script>";
    echo "<script>location='index.php';</script>";
    exit();
}

// Hitung jarak
$distance = haversineDistance($officeLat, $officeLong, $userLat, $userLong);
error_log("Calculated Distance: $distance meters");

// Simpan koordinat absensi untuk tracking (baik berhasil atau gagal)
function simpanKoordinatAbsensi($koneksi, $idpengguna, $lat, $lng, $distance, $status, $jenis_absen) {
    $tanggal = date('Y-m-d H:i:s');
    $query = "INSERT INTO log_absensi_lokasi (idpengguna, latitude, longitude, jarak_meter, status_validasi, jenis_absen, tanggal_absen) 
              VALUES ('$idpengguna', '$lat', '$lng', '$distance', '$status', '$jenis_absen', '$tanggal')";
    $koneksi->query($query);
}

if ($distance <= $radiusInMeter) {

    if (isset($_POST['masuk'])) {
        $idpengguna = $_SESSION["pegawai"]["id"];
        $absenmasuk = date('Y-m-d H:i:s');
        $tanggal = date('Y-m-d');
        $absenmasukstatus = "Masuk";
        
        // Simpan koordinat absensi untuk tracking
        simpanKoordinatAbsensi($koneksi, $idpengguna, $userLat, $userLong, $distance, 'BERHASIL', 'MASUK');
        
        // base64
        $base64Image = $_POST['foto'];

        // Remove the data URL scheme (e.g., "data:image/jpeg;base64,")
        $base64Image = str_replace('data:image/jpeg;base64,', '', $base64Image);

        // Decode the base64 image data
        $imageData = base64_decode($base64Image);

        // Generate a unique filename for the image
        $filename = uniqid() . '.jpg';

        // Specify the path to save the image
        $filepath = 'foto/' . $filename;

        // Save the image file
        file_put_contents($filepath, $imageData);

        $fotomasuk = $filename;
        // Insert the filename into the database
        // 
        $hari = date('Y-m-d');
        $cekpulang = $koneksi->query("SELECT * FROM absensi
    WHERE idpengguna='$idpengguna' and date(absenpulang) = '$hari'") or die(mysqli_error($koneksi));
        $hasilcekpulang = $cekpulang->num_rows;
        if ($hasilcekpulang >= 1) {
            $koneksi->query("UPDATE absensi SET absenmasuk='$absenmasuk',absenmasukstatus='$absenmasukstatus',fotomasuk='$fotomasuk' WHERE idpengguna='$idpengguna' and date(absenpulang) = '$hari'") or die(mysqli_error($koneksi)) or die(mysqli_error($koneksi));
            echo "<script> alert('Absensi Masuk Berhasil Di Simpan');</script>";
            echo "<script>location='index.php';</script>";
        } else {
            $koneksi->query("INSERT INTO absensi
		(idpengguna,absenmasuk,absenmasukstatus,fotomasuk,status,tanggal)
		VALUES('$idpengguna','$absenmasuk','$absenmasukstatus','$fotomasuk','Datang','$tanggal')") or die(mysqli_error($koneksi));
            echo "<script> alert('Absensi Masuk Berhasil Di Simpan');</script>";
            echo "<script>location='index.php';</script>";
        }
    }
    if (isset($_POST['pulang'])) {
        $idpengguna = $_SESSION["pegawai"]["id"];
        $absenpulang = date('Y-m-d H:i:s');
        $tanggal = date('Y-m-d');
        $absenpulangstatus = "Pulang";
        
        // Simpan koordinat absensi untuk tracking
        simpanKoordinatAbsensi($koneksi, $idpengguna, $userLat, $userLong, $distance, 'BERHASIL', 'PULANG');
        
        // $fotopulang = $_FILES['foto']['name'];
        // $lokasifoto = $_FILES['foto']['tmp_name'];
        // move_uploaded_file($lokasifoto, "foto/" . $fotopulang);
        $base64Image = $_POST['foto'];

        // Remove the data URL scheme (e.g., "data:image/jpeg;base64,")
        $base64Image = str_replace('data:image/jpeg;base64,', '', $base64Image);

        // Decode the base64 image data
        $imageData = base64_decode($base64Image);

        // Generate a unique filename for the image
        $filename = uniqid() . '.jpg';

        // Specify the path to save the image
        $filepath = 'foto/' . $filename;

        // Save the image file
        file_put_contents($filepath, $imageData);

        $fotopulang = $filename;
        // Insert the filename into the database
        // 

        $hari = date('Y-m-d');
        $cekmasuk = $koneksi->query("SELECT * FROM absensi
    WHERE idpengguna='$idpengguna' and date(absenmasuk) = '$hari'") or die(mysqli_error($koneksi));
        $hasilcekmasuk = $cekmasuk->num_rows;
        if ($hasilcekmasuk >= 1) {
            $koneksi->query("UPDATE absensi SET absenpulang='$absenpulang',absenpulangstatus='$absenpulangstatus',fotopulang='$fotopulang' WHERE idpengguna='$idpengguna' and date(absenmasuk) = '$hari'") or die(mysqli_error($koneksi)) or die(mysqli_error($koneksi));
            echo "<script> alert('Absensi Pulang Berhasil Di Simpan');</script>";
            echo "<script>location='index.php';</script>";
        } else {
            $koneksi->query("INSERT INTO absensi
		(idpengguna,absenpulang,absenpulangstatus,fotopulang,status,tanggal)
		VALUES('$idpengguna','$absenpulang','$absenpulangstatus','$fotopulang','Datang','$tanggal')") or die(mysqli_error($koneksi));
            echo "<script> alert('Absensi Pulang Berhasil Di Simpan');</script>";
            echo "<script>location='index.php';</script>";
        }
    }
} else {
    // User is outside the radius - log sebagai gagal
    $idpengguna = $_SESSION["pegawai"]["id"];
    $jenis_absen = isset($_POST['masuk']) ? 'MASUK' : (isset($_POST['pulang']) ? 'PULANG' : 'UNKNOWN');
    simpanKoordinatAbsensi($koneksi, $idpengguna, $userLat, $userLong, $distance, 'GAGAL_RADIUS', $jenis_absen);
    
    $distance_rounded = round($distance, 2);
    $radius_rounded = round($radiusInMeter, 2);
    error_log("Access DENIED: Distance=$distance_rounded meters, Radius=$radius_rounded meters");
    echo "<script>alert('Gagal: Anda berada di luar radius kantor.\\nJarak Anda: $distance_rounded meter\\nRadius yang diperbolehkan: $radius_rounded meter');</script>";
    echo "<script>location='index.php';</script>";
}
