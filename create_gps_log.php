<?php
include 'koneksi.php';

echo "Creating log_absensi_lokasi table for GPS tracking...\n\n";

// Check if table exists
$check_table = $koneksi->query("SHOW TABLES LIKE 'log_absensi_lokasi'");

if ($check_table->num_rows == 0) {
    echo "Creating log_absensi_lokasi table...\n";
    
    $create_table = "CREATE TABLE log_absensi_lokasi (
        id INT AUTO_INCREMENT PRIMARY KEY,
        idpengguna INT NOT NULL,
        latitude DECIMAL(10, 8) NOT NULL,
        longitude DECIMAL(11, 8) NOT NULL,
        jarak_meter DECIMAL(10, 2) NOT NULL,
        status_validasi ENUM('BERHASIL', 'GAGAL_RADIUS', 'GAGAL_GPS') NOT NULL,
        jenis_absen ENUM('MASUK', 'PULANG') NOT NULL,
        tanggal_absen TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_pengguna (idpengguna),
        INDEX idx_tanggal (tanggal_absen),
        INDEX idx_status (status_validasi)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8";
    
    if ($koneksi->query($create_table)) {
        echo "✅ Table log_absensi_lokasi created successfully!\n";
    } else {
        echo "❌ Error creating table: " . $koneksi->error . "\n";
        exit();
    }
} else {
    echo "ℹ️ Table log_absensi_lokasi already exists.\n";
}

// Show table structure
echo "\n📋 Table structure:\n";
$result = $koneksi->query("DESCRIBE log_absensi_lokasi");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "- {$row['Field']}: {$row['Type']} {$row['Null']} {$row['Key']}\n";
    }
}

echo "\n✅ GPS tracking table ready!\n";
echo "\nThis table will store:\n";
echo "- Real-time GPS coordinates for each attendance attempt\n";
echo "- Distance calculation from office\n";
echo "- Success/failure status\n";
echo "- Attendance type (MASUK/PULANG)\n";
echo "- Timestamp for tracking\n";
?>