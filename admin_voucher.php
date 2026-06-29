<?php
session_start();
include "config.php";

/* =========================
   BACKEND LOGIC (KEKAL)
========================= */
if (isset($_POST['generate'])) {
    $custom_code = trim($_POST['custom_code']);
    $amt = floatval($_POST['amount']);
    $code = !empty($custom_code) ? strtoupper($custom_code) : strtoupper(substr(md5(uniqid()), 0, 8));

    $check = $connect->prepare("SELECT id FROM vouchers WHERE code = ?");
    $check->bind_param("s", $code);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $msg = "❌ Error: Code '$code' already exists.";
        $msg_type = "error";
    } else {
        $stmt = $connect->prepare("INSERT INTO vouchers (code, amount, is_used) VALUES (?, ?, 0)");
        $stmt->bind_param("sd", $code, $amt);
        
        if ($stmt->execute()) {
            $msg = "✅ Success: Voucher $code Created!";
            $msg_type = "success";
        } else {
            $msg = "❌ System Error: Could not save.";
            $msg_type = "error";
        }
    }
}

$vouchers = $connect->query("SELECT * FROM vouchers ORDER BY id DESC LIMIT 10");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyPark Admin | Voucher Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #2563eb;
            --primary-light: #eff6ff;
            --accent: #f59e0b;
            --success: #10b981;
            --danger: #ef4444;
            --bg-body: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            min-height: 100vh;
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex; flex-direction: column;
        }

        /* --- NAVBAR --- */
        .navbar {
            padding: 18px 6%;
            display: flex; justify-content: space-between; align-items: center;
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            position: sticky; top: 0; z-index: 1000;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .nav-brand { 
            font-weight: 800; font-size: 1.2rem; color: var(--primary); 
            display: flex; align-items: center; gap: 10px;
        }
        .back-btn {
            text-decoration: none; color: var(--text-muted); font-weight: 600; font-size: 0.85rem;
            display: flex; align-items: center; gap: 8px; transition: 0.3s;
            padding: 8px 16px; border-radius: 8px; background: var(--bg-body);
        }
        .back-btn:hover { color: var(--primary); background: var(--primary-light); }

        /* --- LAYOUT --- */
        .container { flex: 1; padding: 40px 6%; width: 100%; max-width: 1200px; margin: 0 auto; }

        /* --- ALERT --- */
        .alert {
            padding: 16px; border-radius: 12px; margin-bottom: 30px;
            font-size: 0.95rem; font-weight: 600; text-align: center;
            border: 1px solid transparent; animation: slideDown 0.4s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        @keyframes slideDown { from { transform: translateY(-10px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .alert.success { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
        .alert.error { background: #fef2f2; border-color: #fecaca; color: #991b1b; }

        .grid-layout {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 30px;
            align-items: start;
        }

        /* --- CARDS --- */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }
        .card-title {
            font-size: 0.85rem; color: var(--text-muted); text-transform: uppercase;
            letter-spacing: 1px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;
            font-weight: 700;
        }
        .card-title i { color: var(--primary); }

        /* --- FORM --- */
        .input-group { margin-bottom: 20px; }
        label { display: block; font-size: 0.85rem; color: var(--text-main); margin-bottom: 8px; font-weight: 600; }
        input {
            width: 100%; background: #ffffff; border: 1.5px solid var(--border);
            border-radius: 10px; padding: 12px 16px; color: var(--text-main); font-weight: 500;
            transition: 0.2s;
        }
        input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px var(--primary-light); }

        .btn-submit {
            width: 100%; padding: 14px; border-radius: 10px; border: none;
            background: var(--primary); color: white; font-weight: 700;
            cursor: pointer; transition: 0.3s; margin-top: 5px; text-transform: uppercase;
            font-size: 0.9rem;
        }
        .btn-submit:hover { background: #1d4ed8; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(37, 99, 235, 0.2); }

        /* --- TABLE --- */
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 500px; }
        th { text-align: left; padding: 12px 16px; font-size: 0.8rem; color: var(--text-muted); border-bottom: 2px solid var(--bg-body); font-weight: 700; }
        td { padding: 16px; border-bottom: 1px solid var(--border); font-size: 0.95rem; }

        .code-pill {
            background: var(--bg-body); padding: 6px 12px; border-radius: 8px;
            font-family: 'Monaco', 'Courier New', monospace; font-weight: 700; color: var(--primary);
            border: 1px solid var(--border);
        }
        .val-text { font-weight: 700; color: var(--text-main); }

        .status {
            font-size: 0.75rem; font-weight: 700; padding: 6px 12px; border-radius: 20px;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .status.active { color: var(--success); background: #f0fdf4; }
        .status.used { color: var(--danger); background: #fef2f2; }

        @media (max-width: 1000px) {
            .grid-layout { grid-template-columns: 1fr; }
            .container { padding: 25px 4%; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-brand"><i class="fas fa-ticket-alt"></i> EasyPark Voucher</div>
    <a href="admin_home.php" class="back-btn">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
</nav>

<div class="container">
    <?php if(isset($msg)): ?>
        <div class="alert <?= $msg_type ?>">
            <i class="fas <?= ($msg_type == 'success') ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
            <?= $msg ?>
        </div>
    <?php endif; ?>

    <div class="grid-layout">
        <div class="card">
            <h3 class="card-title"><i class="fas fa-magic"></i> Bina Baucar Baru</h3>
            <form method="POST">
                <div class="input-group">
                    <label>Nilai (RM)</label>
                    <input type="number" name="amount" value="10.00" step="0.01" min="1" required>
                </div>
                <div class="input-group">
                    <label>Nama Khas (Pilihan)</label>
                    <input type="text" name="custom_code" placeholder="Cth: RAYA2026" maxlength="20">
                </div>
                <button type="submit" name="generate" class="btn-submit">Generate Sekarang</button>
            </form>
        </div>

        <div class="card">
            <h3 class="card-title"><i class="fas fa-history"></i> Rekod Pengeluaran Terbaru</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>KOD BAUCAR</th>
                            <th>NILAI</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($vouchers->num_rows > 0): ?>
                            <?php while($row = $vouchers->fetch_assoc()): ?>
                            <tr>
                                <td><span class="code-pill"><?= htmlspecialchars($row['code']) ?></span></td>
                                <td class="val-text">RM <?= number_format($row['amount'], 2) ?></td>
                                <td>
                                    <?php if($row['is_used']): ?>
                                        <span class="status used"><i class="fas fa-times-circle"></i> DIGUNAKAN</span>
                                    <?php else: ?>
                                        <span class="status active"><i class="fas fa-check-circle"></i> AKTIF</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="3" style="text-align:center; color: var(--text-muted); padding: 60px;">Tiada rekod dijumpai.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>