<?php
session_start();
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
$koneksi = mysqli_connect("localhost", "root", "", "pemweb13");
$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if (strlen($username) < 3) {
        $error = "Username minimal 3 karakter!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif ($password !== $confirm) {
        $error = "Password dan konfirmasi tidak sama!";
    } else {
        $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah digunakan!";
        } else {
            $hash = md5($password);
            mysqli_query($koneksi, "INSERT INTO user (username, password) VALUES ('$username', '$hash')");
            $success = "Registrasi berhasil! Silakan login.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .box {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 370px;
        }
        h2 { text-align: center; color: #8e1f6b; margin-bottom: 6px; }
        .subtitle { text-align: center; color: #999; font-size: 13px; margin-bottom: 20px; }
        label { display: block; margin-top: 14px; font-weight: bold; color: #333; font-size: 14px; }
        input[type=text], input[type=password] {
            width: 100%; padding: 9px 12px; margin-top: 6px;
            border: 1px solid #ccc; border-radius: 4px; font-size: 14px;
        }
        input:focus { border-color: #8e1f6b; outline: none; }
        button {
            width: 100%; margin-top: 20px; padding: 11px;
            background-color: #8e1f6b; color: white;
            border: none; border-radius: 4px; font-size: 15px; cursor: pointer;
        }
        button:hover { background-color: #6a1550; }
        .error { margin-top: 14px; color: red; text-align: center; font-size: 13px; background: #fff0f0; padding: 8px; border-radius: 4px; }
        .success { margin-top: 14px; color: green; text-align: center; font-size: 13px; background: #f0fff0; padding: 8px; border-radius: 4px; }
        .footer { text-align: center; margin-top: 18px; font-size: 13px; color: #666; }
        .footer a { color: #8e1f6b; text-decoration: none; font-weight: bold; }
        .footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="box">
    <h2>Daftar Akun</h2>
    <p class="subtitle">Buat akun untuk mengakses Data Mahasiswa</p>
    <form method="POST" action="register.php">
        <label>Username:</label>
        <input type="text" name="username" required placeholder="Minimal 3 karakter"
               value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">

        <label>Password:</label>
        <input type="password" name="password" required placeholder="Minimal 6 karakter">

        <label>Konfirmasi Password:</label>
        <input type="password" name="confirm" required placeholder="Ulangi password">

        <button type="submit">Daftar</button>
    </form>
    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>
    <?php if ($success): ?>
        <p class="success"><?= $success ?></p>
    <?php endif; ?>
    <div class="footer">
        Sudah punya akun? <a href="login.php">Login di sini</a>
    </div>
</div>
</body>
</html>