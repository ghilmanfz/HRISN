<?php
include 'koneksi.php';

// Check if radius_absen exists
$check = $koneksi->query("SELECT * FROM pengaturanpetaawal WHERE option_name = 'radius_absen'");

if ($check->num_rows == 0) {
    // Add radius_absen
    $koneksi->query("INSERT INTO pengaturanpetaawal (option_name, option_value) VALUES ('radius_absen', '100')");
    echo "radius_absen added with value 100 meters\n";
} else {
    echo "radius_absen already exists\n";
}

// Show all current settings
$result = $koneksi->query("SELECT * FROM pengaturanpetaawal");
echo "\nCurrent settings:\n";
while ($row = $result->fetch_assoc()) {
    echo "- {$row['option_name']}: {$row['option_value']}\n";
}
?>