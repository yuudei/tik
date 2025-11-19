<?php
// login.php
include 'config.php';

// Redirect jika sudah login
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'guru') {
        header("Location: guru/dashboard_guru.php");
        exit();
    } else {
        header("Location: siswa/dashboard_siswa.php");
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // Basic sanitization
    $username = htmlspecialchars($username);
    
    // Cek di tabel guru
    $query = "SELECT * FROM guru WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id_guru'];
            $_SESSION['user_type'] = 'guru';
            $_SESSION['nama'] = $user['nama_guru'];
            header("Location: guru/dashboard_guru.php");
            exit();
        }
    }
    
    // Cek di tabel siswa
    $query = "SELECT * FROM siswa WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id_siswa'];
            $_SESSION['user_type'] = 'siswa';
            $_SESSION['nama'] = $user['nama_siswa'];
            header("Location: siswa/dashboard_siswa.php");
            exit();
        }
    }
    
    $error = "Username atau password salah!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Sekolah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <h2>Login Sistem Informasi</h2>
        <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
        <form method="POST">
            <div class="form-group">
                <label>Username:</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn">Login</button>
        </form>
        <div class="demo-accounts">
            <h3>Akun Demo:</h3>
            <p><strong>Guru:</strong> farhan / password</p>
            <p><strong>Siswa:</strong> isep / password</p>
        </div>
        <div style="text-align: center; margin-top: 15px;">
            <a href="index.php" class="btn" style="background: #6c757d;">← Kembali ke Halaman Utama</a>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>