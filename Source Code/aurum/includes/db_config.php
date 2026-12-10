<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        
define('DB_PASS', '');            
define('DB_NAME', 'aurum_db');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("<div style='font-family:sans-serif;color:red;padding:20px;'>
        <h3>Database Connection Failed!</h3>
        <p>" . $conn->connect_error . "</p>
        <p>Please update db_config.php with correct credentials.</p>
    </div>");
}

$conn->set_charset("utf8mb4");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
