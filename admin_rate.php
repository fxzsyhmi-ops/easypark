<?php
session_start();
include "config.php";

// Pastikan hanya admin boleh akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

/* =========================
   SAVE RATE (POST) - Kekal Sama
========================= */
if (isset($_POST['save'])) {
    $type = $_POST['type']; 
    $price = floatval($_POST['price']);

    $connect->query("DELETE FROM parking_rate");

    $insert = $connect->prepare("INSERT INTO parking_rate (rate_type, price) VALUES (?, ?)");
    $insert->bind_param("sd", $type, $price);
    
    if ($insert->execute()) {
        header("Location: admin_rate.php?status=success");
        exit();
    }
}

/* =========================
   GET CURRENT RATE - Kekal Sama
========================= */
$rates = $connect->query("SELECT * FROM parking_rate LIMIT 1");
$current_rate = $rates->fetch_assoc();

$active_type = $current_rate['rate_type'] ?? 'MINUTE';
$active_price = $current_rate['price'] ?? 0.00;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyPark Admin | Rate Management</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            /* Light Theme Palette */
            --primary: #2563eb;
            --bg-main: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --accent-soft: #f1f5f9;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', 'Segoe UI', sans-serif; }

        body {
            min-height: 100vh;
            background: var(--bg-main);
            color: var(--text-main);
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .main-wrapper {
            width: 100%;
            max-width: 500px;
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- HEADER --- */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .nav-brand { font-size: 1.4rem; font-weight: 800; color: var(--primary); letter-spacing: -0.5px; }

        .back-btn {
            text-decoration: none; color: var(--text-main); background: white;
            padding: 10px 18px; border-radius: 12px; border: 1px solid var(--border);
            font-size: 0.85rem; font-weight: 600; transition: 0.3s;
            display: flex; align-items: center; gap: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }
        .back-btn:hover { background: var(--primary); color: white; border-color: var(--primary); }

        /* --- MAIN CARD --- */
        .card {
            background: var(--card-bg);
            padding: 35px;
            border-radius: 24px;
            border: 1px solid var(--border);
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        }

        h2 { font-size: 1.5rem; font-weight: 800; margin-bottom: 8px; color: var(--text-main); }
        .subtitle { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 30px; }

        /* --- RADIO SELECTOR --- */
        .selector-label {
            font-size: 0.75rem; font-weight: 800; color: var(--text-muted);
            text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px; display: block;
        }

        .radio-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 30px;
        }

        .radio-tile {
            position: relative;
            background: var(--accent-soft);
            border: 2px solid transparent;
            border-radius: 16px;
            padding: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            transition: 0.2s;
        }

        .radio-tile:hover { background: #e2e8f0; }

        .radio-tile input[type="radio"] {
            width: 18px; height: 18px; accent-color: var(--primary);
        }

        .radio-tile label {
            cursor: pointer; font-weight: 700; font-size: 0.9rem; color: var(--text-main);
        }

        /* Border biru bila pilih */
        .radio-tile:has(input:checked) {
            border-color: var(--primary);
            background: #eff6ff;
        }

        /* --- INPUTS --- */
        .input-group { margin-bottom: 30px; }
        
        .price-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .currency-symbol {
            position: absolute; left: 18px; font-weight: 800; color: var(--primary);
        }

        input[type="number"] {
            width: 100%;
            padding: 15px 15px 15px 50px;
            border-radius: 14px;
            border: 2px solid var(--border);
            background: white;
            color: var(--text-main);
            font-size: 1.25rem;
            font-weight: 800;
            outline: none;
            transition: 0.3s;
        }

        input[type="number"]:focus { border-color: var(--primary); background: #fff; }

        .save-btn {
            width: 100%;
            padding: 16px;
            border-radius: 16px;
            border: none;
            background: var(--primary);
            color: white;
            font-weight: 800;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }

        .save-btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(37, 99, 235, 0.3);
        }

        /* --- CURRENT STATUS BADGE --- */
        .current-badge {
            margin-top: 25px;
            padding: 18px;
            border-radius: 16px;
            background: #fdfaf1;
            text-align: center;
            border: 1px solid #fef3c7;
        }

        .current-badge p { font-size: 0.7rem; color: #92400e; font-weight: 800; text-transform: uppercase; margin-bottom: 4px; }
        .current-badge span { font-weight: 800; color: #b45309; font-size: 1.1rem; }

    </style>
</head>
<body>

<div class="main-wrapper">
    <div class="header">
        <div class="nav-brand">EasyPark</div>
        <a href="admin_home.php" class="back-btn"><i class="fas fa-arrow-left"></i> Dashboard</a>
    </div>

    <div class="card">
        <h2><i class="fas fa-receipt" style="color: var(--primary);"></i> Kadar Parking</h2>
        <p class="subtitle">Tetapkan harga caj mengikut unit masa.</p>

        <form method="POST">
            <span class="selector-label">Pilih Unit Caj:</span>
            <div class="radio-container">
                <div class="radio-tile">
                    <input type="radio" name="type" value="MINUTE" id="opt_min" <?= ($active_type == 'MINUTE') ? 'checked' : '' ?> required>
                    <label for="opt_min">Setiap Minit</label>
                </div>
                <div class="radio-tile">
                    <input type="radio" name="type" value="HOUR" id="opt_hour" <?= ($active_type == 'HOUR') ? 'checked' : '' ?>>
                    <label for="opt_hour">Setiap Jam</label>
                </div>
            </div>

            <div class="input-group">
                <span class="selector-label">Harga (RM)</span>
                <div class="price-input-wrapper">
                    <span class="currency-symbol">RM</span>
                    <input type="number" step="0.01" name="price" value="<?= number_format($active_price, 2, '.', '') ?>" placeholder="0.00" required>
                </div>
            </div>

            <button type="submit" name="save" class="save-btn">
                <i class="fas fa-check-circle"></i> Simpan Tetapan
            </button>
        </form>

        <?php if($current_rate): ?>
        <div class="current-badge">
            <p>Kadar Aktif Semasa</p>
            <span>
                RM <?= number_format($active_price, 2) ?> / <?= ($active_type == 'MINUTE') ? 'Minit' : 'Jam' ?>
            </span>
        </div>
        <?php endif; ?>
    </div>

    <p style="text-align: center; font-size: 0.75rem; color: var(--text-muted); margin-top: 30px; font-weight: 500;">
        <i class="fas fa-shield-alt"></i> Kemaskini ini akan melibatkan pengiraan transaksi baru sahaja.
    </p>
</div>

</body>
</html>