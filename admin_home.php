<?php
session_start();
include "config.php";

/* =========================
   BACKEND TETAP SAMA
========================= */
$res1 = $connect->query("SELECT COUNT(*) as total FROM user");
$total_users = $res1->fetch_assoc()['total'];

$res2 = $connect->query("SELECT COUNT(*) as total FROM parking WHERE status = 'IN'");
$checked_in = $res2->fetch_assoc()['total'];

$res3 = $connect->query("SELECT COUNT(*) as total FROM parking WHERE status = 'OUT'");
$checked_out = $res3->fetch_assoc()['total'];

$res4 = $connect->query("SELECT SUM(balance) as revenue FROM wallet");
$revenue = $res4->fetch_assoc()['revenue'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyPark Admin | Command Center</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            /* Warna Light Mode Baru */
            --primary: #2563eb;       /* Blue modern */
            --accent: #f59e0b;        /* Amber untuk Revenue */
            --success: #10b981;       /* Green */
            --danger: #ef4444;        /* Red */
            --bg-main: #f8fafc;       /* Background kelabu sangat cair */
            --card-bg: #ffffff;       /* Putih bersih */
            --text-main: #1e293b;     /* Slate pekat */
            --text-muted: #64748b;    /* Slate cair */
            --border: #e2e8f0;        /* Border halus */
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', 'Segoe UI', sans-serif; }

        body {
            min-height: 100vh;
            background: var(--bg-main);
            color: var(--text-main);
            display: flex; flex-direction: column;
        }

        /* --- NAVBAR LIGHT --- */
        .navbar {
            padding: 18px 6%;
            display: flex; justify-content: space-between; align-items: center;
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            position: sticky; top: 0; z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .nav-brand { font-weight: 800; font-size: 1.4rem; color: var(--primary); letter-spacing: 1px; }

        .logout-btn {
            text-decoration: none; color: var(--danger); font-weight: 700; font-size: 0.85rem;
            padding: 8px 18px; border: 1.5px solid var(--danger); border-radius: 8px;
            transition: 0.3s;
        }
        .logout-btn:hover { background: var(--danger); color: #fff; }

        .container { 
            flex: 1; 
            padding: 40px 6%; 
            width: 100%; 
            max-width: 1400px;
            margin: 0 auto; 
        }

        /* --- STATS GRID --- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px; margin-bottom: 50px;
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 30px;
            display: flex; flex-direction: column;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }

        .revenue-large {
            grid-column: span 3;
            background: #ffffff;
            border-left: 6px solid var(--accent); /* Signage untuk duit */
        }
        
        .stat-card:hover { 
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border-color: var(--primary);
        }

        .stat-label { 
            font-size: 0.8rem; 
            color: var(--text-muted); 
            text-transform: uppercase; 
            letter-spacing: 1px; 
            margin-bottom: 15px; 
            display: flex; align-items: center; gap: 10px;
            font-weight: 700;
        }
        .stat-label i { color: var(--primary); }

        .stat-value {
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--text-main);
            display: flex; align-items: baseline;
        }

        .revenue-large .stat-value {
            font-size: 4rem;
            color: var(--text-main);
        }
        
        .stat-value .currency { font-size: 1.5rem; color: var(--accent); margin-right: 10px; font-weight: 700; }

        /* --- OPERATIONS --- */
        .section-title { 
            font-size: 1.2rem; font-weight: 800; margin-bottom: 25px; 
            display: flex; align-items: center; gap: 15px; color: var(--text-main);
        }
        .section-title::after { content: ""; height: 2px; flex: 1; background: var(--border); }

        .ops-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .op-item {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 30px 20px;
            text-align: center;
            text-decoration: none; color: var(--text-main);
            transition: 0.3s ease;
            display: flex; flex-direction: column; align-items: center; gap: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .op-item i { font-size: 1.8rem; color: var(--primary); transition: 0.3s; }
        .op-item span { font-size: 0.95rem; font-weight: 700; }

        .op-item:hover { 
            background: var(--primary); 
            color: #ffffff; 
            border-color: var(--primary);
        }
        .op-item:hover i { color: #ffffff; }

        .vouchers { border: 2px dashed var(--accent); }
        .vouchers i { color: var(--accent); }
        .vouchers:hover { background: var(--accent); border-color: var(--accent); }

        .txt-success { color: var(--success); }

        /* Responsive */
        @media (max-width: 992px) {
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .revenue-large { grid-column: span 2; }
        }

        @media (max-width: 768px) {
            .stats-grid { grid-template-columns: 1fr; }
            .revenue-large { grid-column: span 1; }
            .revenue-large .stat-value { font-size: 2.8rem; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-brand">ADMIN</div>
    <a href="logout.php" class="logout-btn">Log Keluar</a>
</nav>

<div class="container">
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label"><i class="fas fa-users"></i> Jumlah Pengguna</div>
            <div class="stat-value"><?= number_format($total_users) ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-label"><i class="fas fa-sign-in-alt"></i> Rekod Masuk</div>
            <div class="stat-value txt-success"><?= number_format($checked_in) ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-label"><i class="fas fa-sign-out-alt"></i> Rekod Keluar</div>
            <div class="stat-value"><?= number_format($checked_out) ?></div>
        </div>

        <div class="stat-card revenue-large">
            <div class="stat-label"><i class="fas fa-wallet"></i> Jumlah Keseluruhan (RM) Pengguna</div>
            <div class="stat-value">
                <span class="currency">RM</span>
                <span><?= number_format($revenue, 2) ?></span>
            </div>
        </div>
    </div>

    <h2 class="section-title">Operasi Admin</h2>
    
    <div class="ops-grid">
        <a href="admin_scan.php" class="op-item">
            <i class="fas fa-qrcode"></i> <span>Terminal Imbas</span>
        </a>
        <a href="admin_monitor.php" class="op-item">
            <i class="fas fa-desktop"></i> <span>Rekod Pengguna</span>
        </a>
        <a href="admin_rate.php" class="op-item">
            <i class="fas fa-coins"></i> <span>Caj Parking</span>
        </a>
        <a href="admin_global_message.php" class="op-item">
            <i class="fas fa-bullhorn"></i> <span>Hantar Mesej</span>
        </a>
        <a href="admin_voucher.php" class="op-item vouchers">
            <i class="fas fa-ticket"></i> <span>Baucar</span>
        </a>
    </div>
</div>

</body>
</html>