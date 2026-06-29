<?php
session_start();
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'] ?? '';

    if (empty($username)) {

        echo "<script>
            alert('Sila masukkan username!');
            window.location.href='forgot_password.php';
        </script>";
        exit();

    } else {

        $stmt = $connect->prepare("SELECT user_id FROM user WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $_SESSION['reset_user'] = $username;
            header("Location: reset_password.php");
            exit();

        } else {

            echo "<script>
                alert('Username tidak wujud!');
                window.location.href='forgot_password.php';
            </script>";
            exit();

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - ParkFlow</title>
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

        .forgot-container {
            background: var(--glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            padding: 45px 35px;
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

        .icon-box {
            width: 80px; height: 80px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 25px;
            font-size: 2rem;
            border: 1px solid var(--glass-border);
        }

        h2 {
            font-size: 1.8rem; font-weight: 800;
            margin-bottom: 12px; letter-spacing: -0.5px;
        }

        p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.95rem;
            margin-bottom: 35px;
            line-height: 1.5;
        }

        .input-group {
            position: relative;
            margin-bottom: 30px;
            text-align: left;
        }

        .input-group i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.6);
            font-size: 1.1rem;
        }

        .input-group input {
            width: 100%;
            padding: 15px 15px 15px 50px;
            font-size: 1rem;
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid var(--glass-border);
            border-radius: 18px;
            outline: none;
            transition: 0.3s;
        }

        .input-group input:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: white;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
        }

        .reset-btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 50px;
            background: white;
            color: var(--dark-blue);
            font-weight: 800;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .reset-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(0,0,0,0.2);
            background: #f0f0f0;
        }

        .back-link {
            display: inline-block;
            margin-top: 30px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: 0.3s;
        }

        .back-link:hover {
            color: white;
            transform: translateX(-5px);
        }
    </style>
</head>

<body>

<div class="forgot-container">
    <div class="icon-box">
        <i class="fas fa-key"></i>
    </div>
    
    <form method="POST">
        <h2>Reset Kata Laluan</h2>
        <p>Masukkan <b>Username</b> untuk mengesahkan identiti dan reset password.</p>

        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" name="username" placeholder="Username" required>
        </div>

        <button type="submit" class="reset-btn">Sahkan akaun</button>

        <a href="login.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Login
        </a>
    </form>
</div>

</body>
</html>