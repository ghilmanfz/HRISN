<?php
include 'koneksi.php';
session_start();

// Debug page untuk memeriksa koordinat yang diterima
echo "<h2>Debug Koordinat Absensi</h2>";

echo "<h3>Data dari POST:</h3>";
echo "<pre>";
print_r($_POST);
echo "</pre>";

echo "<h3>Data dari SESSION:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Ambil koordinat lokasi user dari session atau POST
$lokasianda_lat = isset($_SESSION['user_latitude']) ? $_SESSION['user_latitude'] : (isset($_POST['latitude']) ? $_POST['latitude'] : null);
$lokasianda_lng = isset($_SESSION['user_longitude']) ? $_SESSION['user_longitude'] : (isset($_POST['longitude']) ? $_POST['longitude'] : null);

echo "<h3>Koordinat User Yang Digunakan:</h3>";
echo "Latitude: " . ($lokasianda_lat ? $lokasianda_lat : 'NULL') . "<br>";
echo "Longitude: " . ($lokasianda_lng ? $lokasianda_lng : 'NULL') . "<br>";

// Ambil koordinat kantor dari database admin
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

echo "<h3>Koordinat Kantor dari Database:</h3>";
echo "Latitude: " . $koordinat_kantor['lat'] . "<br>";
echo "Longitude: " . $koordinat_kantor['lng'] . "<br>";
echo "Radius: " . $koordinat_kantor['radius'] . " meter<br>";

// Hitung jarak jika koordinat user tersedia
if ($lokasianda_lat && $lokasianda_lng) {
    function haversineDistance($lat1, $lon1, $lat2, $lon2) {
        $R = 6371000; // Radius bumi dalam meter
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $R * $c;
        return $distance;
    }
    
    $distance = haversineDistance($koordinat_kantor['lat'], $koordinat_kantor['lng'], $lokasianda_lat, $lokasianda_lng);
    
    echo "<h3>Perhitungan Jarak:</h3>";
    echo "Jarak: " . round($distance, 2) . " meter<br>";
    echo "Radius yang diperbolehkan: " . $koordinat_kantor['radius'] . " meter<br>";
    echo "Status: " . ($distance <= $koordinat_kantor['radius'] ? '<span style="color:green">DALAM RADIUS</span>' : '<span style="color:red">DI LUAR RADIUS</span>') . "<br>";
} else {
    echo "<h3 style='color:red'>Koordinat user tidak tersedia!</h3>";
}

echo "<hr>";
echo "<a href='index.php'>Kembali ke Halaman Utama</a> | ";
echo "<a href='info_lokasi.php'>Info Lokasi</a> | ";
echo "<a href='admin/test_koordinat.php'>Test Koordinat Admin</a>";
?>

<script>
// Auto refresh setiap 5 detik untuk debugging
setTimeout(function() {
    location.reload();
}, 5000);
</script>