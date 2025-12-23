<?php
// File konfigurasi untuk development mode
// Untuk testing di localhost tanpa HTTPS

// Check if running on localhost/development
function isLocalhost() {
    return in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1', '::1']) || 
           strpos($_SERVER['HTTP_HOST'], 'localhost:') === 0;
}

// Check if HTTPS is available
function isHTTPS() {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || 
           $_SERVER['SERVER_PORT'] == 443;
}

// Get appropriate scheme for geolocation
function getLocationScheme() {
    if (isLocalhost()) {
        return 'http'; // Allow HTTP for localhost
    }
    return isHTTPS() ? 'https' : 'http';
}

// Security warning for production
function showSecurityWarning() {
    if (!isLocalhost() && !isHTTPS()) {
        return true;
    }
    return false;
}
?>