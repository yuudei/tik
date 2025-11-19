<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'sistem_informasi_sekolah';

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    // Untuk halaman index, jangan die() tapi set flag error
    $db_error = true;
}
?>