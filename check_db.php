<?php
include 'koneksi.php';

echo "Checking database connection and pengaturanpetaawal table...\n\n";

// Check if table exists
$check_table = $koneksi->query("SHOW TABLES LIKE 'pengaturanpetaawal'");
echo "Table pengaturanpetaawal exists: " . ($check_table->num_rows > 0 ? "YES" : "NO") . "\n";

// If table doesn't exist, create it
if ($check_table->num_rows == 0) {
    echo "Creating pengaturanpetaawal table...\n";
    $create_table = "CREATE TABLE pengaturanpetaawal (
        id INT AUTO_INCREMENT PRIMARY KEY,
        option_name VARCHAR(255) NOT NULL,
        option_value TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($koneksi->query($create_table)) {
        echo "Table created successfully!\n";
        
        // Insert default values
        $default_values = [
            ['default_lat', '-8.251889'],
            ['default_lng', '115.076818'],
            ['radius_absen', '100']
        ];
        
        foreach ($default_values as $value) {
            $insert = "INSERT INTO pengaturanpetaawal (option_name, option_value) VALUES ('{$value[0]}', '{$value[1]}')";
            $koneksi->query($insert);
        }
        echo "Default values inserted!\n";
    } else {
        echo "Error creating table: " . $koneksi->error . "\n";
    }
}

// Check current data
$result = $koneksi->query("SELECT * FROM pengaturanpetaawal");
echo "\nCurrent data in pengaturanpetaawal:\n";
echo "Total rows: " . $result->num_rows . "\n";

while ($row = $result->fetch_assoc()) {
    echo "- {$row['option_name']}: {$row['option_value']}\n";
}
?>