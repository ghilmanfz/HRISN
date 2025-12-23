<?php
header('Content-Type: application/json');
include 'koneksi.php';

// Ambil koordinat kantor dari database admin
function getKoordinatKantor($koneksi) {
    $ambil_lat = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'default_lat'");
    $ambil_lng = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'default_lng'");
    $ambil_radius = $koneksi->query("SELECT option_value FROM pengaturanpetaawal WHERE option_name = 'radius_absen'");
    
    $kantor_lat = ($ambil_lat && $ambil_lat->num_rows > 0) ? (float)$ambil_lat->fetch_assoc()['option_value'] : -8.251889;
    $kantor_lng = ($ambil_lng && $ambil_lng->num_rows > 0) ? (float)$ambil_lng->fetch_assoc()['option_value'] : 115.076818;
    $radius = ($ambil_radius && $ambil_radius->num_rows > 0) ? (float)$ambil_radius->fetch_assoc()['option_value'] : 100;
    
    return [
        'success' => true,
        'data' => [
            'latitude' => $kantor_lat,
            'longitude' => $kantor_lng,
            'radius_meter' => $radius,
            'radius_km' => $radius / 1000
        ],
        'message' => 'Koordinat kantor berhasil diambil'
    ];
}

// Return koordinat dalam format JSON
echo json_encode(getKoordinatKantor($koneksi));
?>