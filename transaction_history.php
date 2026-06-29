<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ==========================================================
   LOGIK AUTO-DELETE: SIMPAN 10 SAHAJA
   ========================================================== */
// 1. Cari ID ke-10 yang paling terbaru
$check_limit = $connect->prepare("SELECT transaction_id FROM wallet_transaction WHERE user_id = ? ORDER BY transaction_id DESC LIMIT 1 OFFSET 9");
$check_limit->bind_param("i", $user_id);
$check_limit->execute();
$res_limit = $check_limit->get_result();

if ($res_limit->num_rows > 0) {
    $row_limit = $res_limit->fetch_assoc();
    $last_id_to_keep = $row_limit['transaction_id'];

    // 2. Delete semua transaction yang lebih lama (ID lebih kecil) daripada ID ke-10 tadi
    $delete_old = $connect->prepare("DELETE FROM wallet_transaction WHERE user_id = ? AND transaction_id < ?");
    $delete_old->bind_param("ii", $user_id, $last_id_to_keep);
    $delete_old->execute();
}

/* ==========================================================
   AMBIL DATA UNTUK PAPARAN (LIMIT 10)
   ========================================================== */
$stmt = $connect->prepare("SELECT amount, type, created_at FROM wallet_transaction WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$history = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History - Vehicle Park</title>
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.2);
            --glass-border: rgba(255, 255, 255, 0.3);
            --primary-blue: #00BFFF;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start; /* Start from top for scrolling */
            background: linear-gradient(135deg, #87CEEB 0%, #00BFFF 100%);
            background-attachment: fixed;
            padding: 40px 20px;
        }

        .container {
            width: 100%;
            max-width: 600px;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 30px;
            border-radius: 30px;
            color: white;
            border: 1px solid var(--glass-border);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.1);
        }

        h2 { text-align: center; margin-bottom: 25px; font-weight: 700; }

        .history-list { display: flex; flex-direction: column; gap: 15px; }

        .history-item {
            background: rgba(255, 255, 255, 0.15);
            padding: 15px 20px;
            border-radius: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid var(--glass-border);
            transition: 0.3s;
        }

        .history-item:hover { transform: scale(1.02); background: rgba(255, 255, 255, 0.25); }

        .info-left { display: flex; flex-direction: column; }
        .type { font-weight: 800; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; }
        .date { font-size: 0.75rem; opacity: 0.8; margin-top: 4px; }

        .amount { font-size: 1.1rem; font-weight: 800; }
        .topup { color: #2ecc71; } /* Hijau untuk Topup */
        .parking { color: #ff4757; } /* Merah untuk Parking/Deduct */

        .no-data { text-align: center; padding: 40px; opacity: 0.7; font-style: italic; }

        .back-btn {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: white;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
        }

        @media (max-width: 480px) {
            .container { padding: 20px; }
            .amount { font-size: 1rem; }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>🕒 Recent Transactions</h2>
    <p style="text-align:center; font-size: 0.8rem; margin-bottom: 20px; opacity: 0.7;">Showing your last 10 activities only.</p>

    <div class="history-list">
        <?php if ($history->num_rows > 0): ?>
            <?php while ($row = $history->fetch_assoc()): ?>
                <div class="history-item">
                    <div class="info-left">
                        <span class="type"><?= htmlspecialchars($row['type']) ?></span>
                        <span class="date"><?= date("d M Y, h:i A", strtotime($row['created_at'])) ?></span>
                    </div>
                    <div class="amount <?= ($row['type'] == 'TOPUP') ? 'topup' : 'parking' ?>">
                        <?= ($row['type'] == 'TOPUP') ? '+' : '-' ?> RM <?= number_format($row['amount'], 2) ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-data">No transactions found.</div>
        <?php endif; ?>
    </div>

    <a href="user_home.php" class="back-btn">← Back to Dashboard</a>
</div>

</body>
</html>