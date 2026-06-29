<?php
session_start();
include "config.php";

/* =========================
    ADMIN SESSION CHECK (Kekal)
========================= */
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

/* =========================
    SEND MESSAGE (Backend Kekal)
========================= */
if (isset($_POST['send'])) {
    $title = trim($_POST['title']);
    $message = trim($_POST['message']);

    if ($title == "" || $message == "") {
        $error = "Tajuk dan mesej tidak boleh kosong!";
    } else {
        $users = $connect->query("SELECT user_id FROM user");
        $stmt = $connect->prepare("
            INSERT INTO notifications (user_id, title, message, created_at)
            VALUES (?, ?, ?, NOW())
        ");

        while ($u = $users->fetch_assoc()) {
            $stmt->bind_param("iss", $u['user_id'], $title, $message);
            $stmt->execute();
        }
        $success = "Pengumuman telah dihantar kepada semua pengguna!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyPark Admin | Broadcast</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            /* Light Mode Colors */
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --bg-body: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --success: #10b981;
            --danger: #ef4444;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', 'Segoe UI', sans-serif; }

        body {
            min-height: 100vh;
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* --- CONTAINER --- */
        .container {
            width: 100%;
            max-width: 480px;
            background: var(--card-bg);
            padding: 40px;
            border-radius: 24px;
            border: 1px solid var(--border);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .icon-box {
            width: 64px;
            height: 64px;
            background: #eff6ff;
            color: var(--primary);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 1.6rem;
            border: 1px solid #dbeafe;
        }

        h2 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.5px;
        }

        .subtitle {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin-top: 5px;
        }

        /* --- ALERTS --- */
        .alert {
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* --- FORM --- */
        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--text-muted);
            margin-bottom: 8px;
            display: block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input, textarea {
            width: 100%;
            padding: 14px 16px;
            background: #ffffff;
            border: 2px solid var(--border);
            border-radius: 14px;
            color: var(--text-main);
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        textarea {
            height: 130px;
            resize: none;
            line-height: 1.6;
        }

        button {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 14px;
            background: var(--primary);
            color: white;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        button:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.25);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 30px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: 0.2s;
        }

        .back-link:hover {
            color: var(--primary);
        }

        @media (max-width: 480px) {
            .container { padding: 30px 20px; border-radius: 0; height: 100vh; max-width: 100%; border: none; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div class="icon-box">
            <i class="fas fa-bullhorn"></i>
        </div>
        <h2>Global Broadcast</h2>
        <p class="subtitle">Hantar notifikasi kepada semua pengguna.</p>
    </div>

    <?php if(isset($success)): ?>
        <div class="alert success">
            <i class="fas fa-check-circle"></i> <?= $success ?>
        </div>
    <?php endif; ?>

    <?php if(isset($error)): ?>
        <div class="alert error">
            <i class="fas fa-exclamation-circle"></i> <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Tajuk Pengumuman</label>
            <input type="text" name="title" placeholder="Contoh: Penyelenggaraan Sistem" autocomplete="off" required>
        </div>

        <div class="form-group">
            <label>Isi Kandungan Mesej</label>
            <textarea name="message" placeholder="Tulis butiran pengumuman di sini..." required></textarea>
        </div>

        <button type="submit" name="send">
            <span>Hantar Sekarang</span>
            <i class="fas fa-paper-plane"></i>
        </button>
    </form>

    <div style="text-align: center;">
        <a href="admin_home.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

</body>
</html>