<?php
session_start();
include "config.php";

// Pastikan hanya admin boleh akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

/* =========================
    GET ALL ACTIVE USERS (Backend Tetap Sama)
========================= */
$query = "
    SELECT 
        u.name,
        v.plate_no,
        v.model,
        p.check_in,
        p.check_out,
        p.status
    FROM parking p
    JOIN user u ON u.user_id = p.user_id
    LEFT JOIN user_vehicles v ON u.user_id = v.user_id
    ORDER BY p.parking_id DESC
    LIMIT 50
";

$active = $connect->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyPark Admin | Live Monitor</title>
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
            --success: #10b981;
            --danger: #ef4444;
        }

        * {
            margin: 0; padding: 0; box-sizing: border-box;
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
        }

        body {
            min-height: 100vh;
            background: var(--bg-main);
            color: var(--text-main);
            display: flex;
            flex-direction: column;
        }

        /* --- NAVBAR LIGHT --- */
        .navbar {
            background: #ffffff;
            padding: 18px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border);
            position: sticky; top: 0; z-index: 1001;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .nav-brand { 
            font-weight: 800; 
            font-size: 1.3rem; 
            color: var(--primary);
            letter-spacing: 0.5px;
        }

        .back-btn {
            text-decoration: none; color: var(--text-main); font-weight: 700;
            font-size: 0.85rem; background: var(--bg-main);
            padding: 10px 20px; border-radius: 12px; border: 1px solid var(--border);
            transition: 0.3s;
            display: flex; align-items: center; gap: 8px;
        }
        .back-btn:hover { background: var(--primary); color: white; border-color: var(--primary); }

        /* --- CONTAINER --- */
        .container {
            flex: 1;
            padding: 40px 6%;
            display: flex;
            justify-content: center;
        }

        .main-wrapper {
            width: 100%;
            max-width: 1200px;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- HEADER --- */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 0 10px;
        }

        .header-title h2 { font-size: 1.6rem; font-weight: 800; color: var(--text-main); }
        .header-title p { color: var(--text-muted); font-size: 0.9rem; margin-top: 4px; }

        .refresh-btn {
            background: var(--primary); color: white;
            padding: 12px 24px; border: none; border-radius: 12px;
            cursor: pointer; font-weight: 700; font-size: 0.9rem;
            transition: 0.3s; display: flex; align-items: center; gap: 10px;
            box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2);
        }
        .refresh-btn:hover { background: #1d4ed8; transform: translateY(-2px); box-shadow: 0 6px 12px rgba(37, 99, 235, 0.3); }

        /* --- TABLE CARD LIGHT --- */
        .table-card {
            background: var(--card-bg);
            border-radius: 20px;
            border: 1px solid var(--border);
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .table-responsive { width: 100%; overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            color: var(--text-main);
            min-width: 900px;
        }

        th {
            background: #f1f5f9;
            text-align: left;
            padding: 18px 20px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            font-weight: 800;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 16px 20px;
            font-size: 0.9rem;
            border-bottom: 1px solid var(--border);
        }

        tr:hover td { background: #f8fafc; }

        /* --- DATA STYLING --- */
        .user-name { font-weight: 700; color: var(--text-main); display: block; }
        .plate-box {
            background: #1e293b; color: #fff;
            padding: 4px 10px; border-radius: 6px;
            font-family: 'Monaco', 'Courier New', monospace;
            font-weight: 700; font-size: 0.8rem;
            display: inline-block;
        }

        .time-info { display: flex; flex-direction: column; gap: 2px; }
        .time-info span { font-size: 0.85rem; color: var(--text-muted); font-weight: 500; }
        .time-info i { font-size: 0.75rem; margin-right: 6px; color: var(--primary); }

        /* --- BADGE LIGHT --- */
        .status-badge {
            padding: 6px 14px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-in { background: #dcfce7; color: #166534; }
        .status-out { background: #fee2e2; color: #991b1b; }

        /* --- SCROLLBAR --- */
        .table-responsive::-webkit-scrollbar { height: 6px; }
        .table-responsive::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        @media (max-width: 768px) {
            .page-header { flex-direction: column; align-items: flex-start; gap: 15px; }
            .refresh-btn { width: 100%; justify-content: center; }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="nav-brand"><i class="fas fa-desktop"></i> LIVE MONITOR</div>
    <a href="admin_home.php" class="back-btn"><i class="fas fa-arrow-left"></i> Dashboard</a>
</nav>

<div class="container">
    <div class="main-wrapper">

        <div class="page-header">
            <div class="header-title">
                <h2>Traffic Monitoring</h2>
                <p><i class="fas fa-database"></i> Memaparkan 50 rekod parkir terkini</p>
            </div>
            <button class="refresh-btn" onclick="location.reload()">
                <i class="fas fa-sync-alt"></i> Refresh Live
            </button>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>User & Vehicle</th>
                            <th>Plate Number</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Current Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($active && $active->num_rows > 0): ?>
                            <?php while($row = $active->fetch_assoc()): 
                                $status = $row['status'];
                                $isIN = ($status == "IN");
                            ?>
                            <tr>
                                <td>
                                    <span class="user-name"><?= htmlspecialchars($row['name']) ?></span>
                                    <small style="color: var(--text-muted); font-weight: 600;"><?= htmlspecialchars($row['model'] ?? 'N/A') ?></small>
                                </td>
                                <td><span class="plate-box"><?= htmlspecialchars($row['plate_no'] ?? '-----') ?></span></td>
                                <td>
                                    <div class="time-info">
                                        <span><i class="far fa-calendar-check"></i> <?= date("d M Y", strtotime($row['check_in'])) ?></span>
                                        <span><i class="far fa-clock"></i> <?= date("h:i A", strtotime($row['check_in'])) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <?php if($row['check_out']): ?>
                                    <div class="time-info">
                                        <span><i class="far fa-calendar-minus"></i> <?= date("d M Y", strtotime($row['check_out'])) ?></span>
                                        <span><i class="far fa-clock"></i> <?= date("h:i A", strtotime($row['check_out'])) ?></span>
                                    </div>
                                    <?php else: ?>
                                        <span style="color: var(--text-muted); font-style: italic; font-size: 0.85rem;">In Progress...</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="status-badge <?= $isIN ? 'status-in' : 'status-out' ?>">
                                        <i class="fas <?= $isIN ? 'fa-arrow-right-to-bracket' : 'fa-arrow-right-from-bracket' ?>"></i>
                                        <?= $status ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 60px; color: var(--text-muted);">
                                    <i class="fas fa-inbox fa-3x" style="margin-bottom: 15px; display: block; opacity: 0.3;"></i>
                                    Tiada rekod aktiviti dijumpai.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <p style="text-align: center; color: var(--text-muted); font-size: 0.75rem; margin-top: 30px; font-weight: 600;">
            <i class="fas fa-lock"></i> SECURE ADMIN MONITORING HUB &bull; <?= date("Y") ?>
        </p>

    </div>
</div>

</body>
</html>