<?php
// Masukkan konfigurasi database anda
include "config.php";

$message = "";

if (isset($_POST['register_admin'])) {
    $user = trim($_POST['username']);
    $pass = $_POST['password'];

    if (!empty($user) && !empty($pass)) {
        // TUKAR: Menggunakan md5() supaya sepadan dengan coding login anda
        $md5_password = md5($pass);

        $stmt = $connect->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $user, $md5_password);

        if ($stmt->execute()) {
            $message = "<div class='success'>✅ Admin '$user' berjaya didaftarkan menggunakan MD5! Sila cuba login sekarang.</div>";
        } else {
            $message = "<div class='error'>❌ Gagal: " . $connect->error . "</div>";
        }
    } else {
        $message = "<div class='error'>❌ Sila isi semua ruangan.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Temp Admin Register (MD5 Version)</title>
    <style>
        body { font-family: sans-serif; background: #001a21; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; color: white; }
        .register-card { background: rgba(255,255,255,0.1); padding: 30px; border-radius: 20px; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); width: 100%; max-width: 400px; }
        h2 { text-align: center; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; background: rgba(0,0,0,0.2); color: white; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #00cec9; color: #001a21; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; margin-top: 10px; }
        .success { color: #00ff88; background: rgba(0,255,136,0.1); padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 0.9rem; border: 1px solid #00ff88; }
        .error { color: #ff4757; background: rgba(255,71,87,0.1); padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 0.9rem; border: 1px solid #ff4757; }
    </style>
</head>
<body>

<div class="register-card">
    <h2>Admin Re-Register</h2>
    <p style="text-align:center; font-size: 0.8rem; opacity: 0.7; margin-bottom: 20px;">(Format: MD5)</p>
    
    <?= $message ?>
    
    <form method="POST">
        <input type="text" name="username" placeholder="Username Admin" required>
        <input type="password" name="password" placeholder="Password Admin" required>
        <button type="submit" name="register_admin">Daftar Admin</button>
    </form>
</div>

</body>
</html>