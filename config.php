<?php
// ====================================================
// Database Connection (MySQLi)
// Edit these 4 values to match your local MySQL setup
// ====================================================
$host    = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "note_catalog";

$conn = mysqli_connect($host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
