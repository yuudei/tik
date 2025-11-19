<?php
// index.php - Halaman Utama Simple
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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Sekolah</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #007bff;
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 400px;
            width: 90%;
            text-align: center;
        }

        .logo {
            font-size: 4rem;
            margin-bottom: 20px;
        }

        .title {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 1rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .login-buttons {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin: 30px 0;
        }

        .btn {
            display: block;
            padding: 15px;
            background: white;
            color: #007bff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1.1rem;
            transition: transform 0.2s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-guru {
            background: #fff;
            color: #007bff;
        }

        .btn-siswa {
            background: #28a745;
            color: white;
        }

        .footer {
            margin-top: 30px;
            font-size: 0.9rem;
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">🏫</div>
        <h1 class="title">Sistem Informasi Sekolah</h1>
        <p class="subtitle">Jurnal Mengajar & Absensi Siswa</p>
        
        <div class="login-buttons">
            <a href="login.php" class="btn btn-guru">👨‍🏫 Login sebagai Guru</a>
            <a href="login.php" class="btn btn-siswa">👨‍🎓 Login sebagai Siswa</a>
        </div>
        
        <div class="footer">
            <p>© 2024 - Sistem Informasi Sekolah</p>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>