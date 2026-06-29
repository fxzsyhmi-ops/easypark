<?php
session_start();
include "config.php";

if (!isset($_SESSION['reset_user'])) {
    header("Location: forgot_password.php");
    exit();
}

$username = $_SESSION['reset_user'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($new_password) || empty($confirm_password)) {
        echo "<script>alert('Sila isi semua field');</script>";
    }
    else if ($new_password !== $confirm_password) {
        echo "<script>alert('Password tidak sepadan!');</script>";
    }
    else {
        $hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $connect->prepare("UPDATE user SET password = ? WHERE username = ?");
        $stmt->bind_param("ss", $hash, $username);

        if ($stmt->execute()) {
            unset($_SESSION['reset_user']);
            echo "<script>
                alert('Password berjaya ditukar!');
                window.location.href='login.php';
            </script>";
            exit();
        } else {
            echo "<script>alert('Ralat update password');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - EasyPark</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    :root {
        --primary-blue: #00BFFF;
        --dark-blue: #004d61;
        --glass: rgba(255, 255, 255, 0.15);
        --glass-border: rgba(255, 255, 255, 0.25);
    }

    * {
        margin: 0; padding: 0; box-sizing: border-box;
        font-family: 'Segoe UI', system-ui, sans-serif;
    }

    body {
        display: flex; justify-content: center; align-items: center;
        min-height: 100vh;
        background: linear-gradient(135deg, #004d61 0%, #00BFFF 100%);
        background-attachment: fixed;
        padding: 20px;
    }

    .reset-container {
        background: var(--glass);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        padding: 40px 30px;
        border-radius: 40px;
        width: 100%;
        max-width: 420px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        text-align: center;
        color: white;
        animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .icon-header {
        width: 70px; height: 70px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 20px;
        font-size: 1.8rem;
        border: 1px solid var(--glass-border);
    }

    h2 {
        font-size: 1.8rem; font-weight: 800;
        margin-bottom: 10px; letter-spacing: -0.5px;
    }

    p {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
        margin-bottom: 30px;
    }

    .input-group {
        position: relative;
        margin-bottom: 10px;
        text-align: left;
    }

    .input-group i {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255, 255, 255, 0.6);
    }

    .input-group input {
        width: 100%;
        padding: 14px 15px 14px 45px;
        font-size: 1rem;
        color: #fff;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid var(--glass-border);
        border-radius: 15px;
        outline: none;
        transition: 0.3s;
    }

    .input-group input:focus {
        background: rgba(255, 255, 255, 0.2);
        border-color: #fff;
    }

    .show-pass-wrapper {
        text-align: left;
        margin-bottom: 20px;
        padding-left: 5px;
    }

    .show-pass-wrapper label {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.8rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
    }

    .show-pass-wrapper input[type="checkbox"] {
        width: 16px; height: 16px;
        accent-color: var(--primary-blue);
        cursor: pointer;
    }

    .update-btn {
        width: 100%;
        padding: 16px;
        border: none;
        border-radius: 50px;
        background: #fff;
        color: var(--dark-blue);
        font-weight: 800;
        font-size: 1rem;
        text-transform: uppercase;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        margin-top: 10px;
    }

    .update-btn:hover {
        background: #f0f0f0;
        transform: translateY(-2px);
        box-shadow: 0 15px 25px rgba(0,0,0,0.2);
    }

    .back-link {
        display: inline-block;
        margin-top: 25px;
        color: rgba(255,255,255,0.7);
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 600;
        transition: 0.3s;
    }

    .back-link:hover {
        color: #fff;
        transform: translateX(-5px);
    }

    @media (max-width: 480px) {
        .reset-container { padding: 35px 20px; }
    }
</style>
</head>

<body>

<div class="reset-container">
    <div class="icon-header">
        <i class="fas fa-shield-alt"></i>
    </div>

    <form method="POST">
        <h2>Kata Laluan Baru</h2>
        <p>Hi <b>@<?= htmlspecialchars($username) ?></b>, Tetapkan kata laluan baru anda di sini.</p>

        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" id="new_password" name="new_password" placeholder="New Password" required>
        </div>

        <div class="show-pass-wrapper">
            <label>
                <input type="checkbox" onclick="togglePass('new_password')"> Lihat kata laluan
            </label>
        </div>

        <div class="input-group">
            <i class="fas fa-check-double"></i>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
        </div>

        <div class="show-pass-wrapper">
            <label>
                <input type="checkbox" onclick="togglePass('confirm_password')"> Lihat kata laluan
            </label>
        </div>

        <button type="submit" class="update-btn">Kemaskini Kata Laluan</button>
        <a href="login.php" class="back-link"><i class="fas fa-arrow-left"></i> Kembali ke Login</a>
    </form>
</div>

<script>
function togglePass(id) {
    let x = document.getElementById(id);
    if (x.type === "password") {
        x.type = "text";
    } else {
        x.type = "password";
    }
}
</script>

</body>
</html>