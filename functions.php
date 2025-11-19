<?php
// functions.php - FIXED VERSION

// Include config dengan session check yang aman
include 'config.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isGuru() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'guru';
}

function isSiswa() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'siswa';
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function sanitize($data) {
    global $conn;
    if (isset($conn) && !$conn->connect_error) {
        return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
    }
    return htmlspecialchars(trim($data));
}

function getJurnalBelumAbsen($id_guru) {
    global $conn;
    if ($conn->connect_error) return false;
    
    $query = "SELECT j.* FROM jurnal_mengajar j 
              LEFT JOIN absensi a ON j.id_jurnal = a.id_jurnal 
              WHERE j.id_guru = ? AND a.id_absensi IS NULL 
              ORDER BY j.tanggal";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_guru);
    $stmt->execute();
    return $stmt->get_result();
}

function getStatusTerakhirSiswa($id_siswa) {
    global $conn;
    if ($conn->connect_error) return 'Database Error';
    
    $query = "SELECT da.status FROM detail_absensi da 
              JOIN absensi a ON da.id_absensi = a.id_absensi 
              WHERE da.id_siswa = ? ORDER BY a.tanggal DESC LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_siswa);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0 ? $result->fetch_assoc()['status'] : 'Belum ada';
}

// Fungsi untuk memastikan user sudah login
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('../login.php');
    }
}

// Fungsi untuk memastikan user adalah guru
function requireGuru() {
    requireLogin();
    if (!isGuru()) {
        redirect('../login.php');
    }
}

// Fungsi untuk memastikan user adalah siswa
function requireSiswa() {
    requireLogin();
    if (!isSiswa()) {
        redirect('../login.php');
    }
}
?>