<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'group_registration');

// Email Configuration (PHPMailer)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'missionarycrusadefellchoiruyo@gmail.com'); // Change this
define('SMTP_PASS', 'ftwb jbwv xvsx karo');     // Change this
define('SENDER_EMAIL', 'missionarycrusadefellchoiruyo@gmail.com');
define('SENDER_NAME', 'Missionary crusade fell. Choir Group Registration System');
define('ADMIN_EMAIL', 'missionarycrusadefellchoiruyo@gmail.com');   // Change this

// File Upload
define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_TYPES', ['image/jpeg', 'image/png', 'image/gif']);

// Session Configuration
session_start();
define('SESSION_TIMEOUT', 3600); // 1 hour

// Create uploads directory if not exists
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

// Database Connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        throw new Exception('Connection failed: ' . $conn->connect_error);
    }
    $conn->set_charset('utf8mb4');
} catch (Exception $e) {
    die('Database Error: ' . $e->getMessage());
}
?>
