<?php
session_start();
include "config.php";

// CHECK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

/* =========================
   WALLET DATA
========================= */
$balance_raw = 0.00;
$stmt_wallet = $connect->prepare("SELECT balance FROM wallet WHERE user_id = ?");
$stmt_wallet->bind_param("i", $user_id);
$stmt_wallet->execute();
$res_wallet = $stmt_wallet->get_result();

if ($res_wallet->num_rows > 0) {
    $wallet = $res_wallet->fetch_assoc();
    $balance_raw = $wallet['balance'];
}

$display_balance = ($balance_raw >= 10000) ? number_format($balance_raw / 1000, 0) . "k" : number_format($balance_raw, 2);

/* =========================
   USER DATA
========================= */
$stmt = $connect->prepare("SELECT name, qr_code, profile_pic FROM user WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$fullname = $user['name'] ?? $username;
$qr_code = $user['qr_code'] ?? "";
$profile_pic = $user['profile_pic'] ?? "";
$initial = strtoupper(substr($username, 0, 1));

/* =========================
   VEHICLE CHECK (LOGIK BARU)
========================= */
$plate_no = "-";
$model = "-";
$hasVehicle = false;

$stmt_v = $connect->prepare("SELECT plate_no, model FROM user_vehicles WHERE user_id = ? AND is_active = 1 LIMIT 1");
$stmt_v->bind_param("i", $user_id);
$stmt_v->execute();
$res_v = $stmt_v->get_result();

if ($res_v->num_rows > 0) {
    $v_data = $res_v->fetch_assoc();
    $plate_no = $v_data['plate_no'];
    $model = $v_data['model'];
    $hasVehicle = true; // User ada kenderaan aktif
}

/* =========================
   PARKING STATUS
========================= */
$status = "Start Parking";
$stmt2 = $connect->prepare("SELECT check_in, check_out FROM parking WHERE user_id = ? ORDER BY parking_id DESC LIMIT 1");
$stmt2->bind_param("i", $user_id);
$stmt2->execute();
$res2 = $stmt2->get_result();

if ($res2->num_rows > 0) {
    $log = $res2->fetch_assoc();
    $status = (!empty($log['check_in']) && empty($log['check_out'])) ? "Checked In" : "Checked Out";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyPark | Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #00BFFF;
            --dark-blue: #004d61;
            --glass: rgba(255, 255, 255, 0.15);
            --glass-border: rgba(255, 255, 255, 0.25);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #004d61 0%, #00BFFF 100%);
            background-attachment: fixed;
            display: flex; flex-direction: column; color: white;
        }

        /* --- NAVBAR & SIDE MENU (Kekal Asal) --- */
        .navbar {
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(15px);
            padding: 15px 6%; display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px solid var(--glass-border); position: sticky; top: 0; z-index: 1001;
        }
        .nav-brand { font-weight: 800; font-size: 1.3rem; }
        .nav-right { display: flex; align-items: center; gap: 15px; }
        .nav-wallet {
            background: #ffa502; padding: 8px 18px; border-radius: 50px;
            display: flex; align-items: center; gap: 10px;
            text-decoration: none; color: white; font-weight: 700;
        }
        .nav-coin { width: 32px; height: 32px; background: white; color: #ffa502; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 900; }
        .menu-toggle { background: var(--glass); border: 1px solid var(--glass-border); color: white; width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 1.4rem; }
        
        .side-menu { position: fixed; top: 0; right: -100%; width: 300px; height: 100%; background: white; z-index: 1100; transition: 0.4s; display: flex; flex-direction: column; padding: 80px 30px; }
        .side-menu.active { right: 0; }
        .side-menu h2 { color: var(--dark-blue); margin-bottom: 20px; }
        .side-menu a { text-decoration: none; color: #444; font-weight: 600; padding: 15px 0; border-bottom: 1px solid #f0f0f0; display: block; }
        .menu-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); backdrop-filter: blur(4px); z-index: 1050; display: none; }
        .menu-overlay.active { display: block; }

        /* --- CONTENT --- */
        .container { flex: 1; padding: 40px 20px; display: flex; justify-content: center; }
        .main-wrapper { width: 100%; max-width: 550px; display: flex; flex-direction: column; gap: 25px; }

        .card {
            background: var(--glass); backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border); padding: 40px 20px;
            border-radius: 40px; text-align: center; box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .avatar { width: 110px; height: 110px; border-radius: 50%; border: 5px solid rgba(255,255,255,0.5); margin: 0 auto 20px; object-fit: cover; }
        .avatar-placeholder { width: 110px; height: 110px; border-radius: 50%; border: 5px solid rgba(255,255,255,0.5); margin: 0 auto 20px; display: flex; justify-content: center; align-items: center; font-size: 45px; background: var(--dark-blue); }

        /* --- LOGIK QR BLUR (BARU) --- */
        .qr-section { position: relative; margin: 25px 0; border-radius: 30px; overflow: hidden; }
        
        .qr-wrapper {
            background: white; padding: 25px; border-radius: 30px;
            display: flex; flex-direction: column; align-items: center;
            transition: 0.4s;
        }

        .qr-blur { filter: blur(12px); opacity: 0.3; pointer-events: none; user-select: none; }

        .lock-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            z-index: 5; text-align: center; padding: 20px;
        }

        .add-vehicle-btn {
            background: #ffa502; color: white; padding: 12px 25px;
            border-radius: 15px; text-decoration: none; font-weight: 800;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2); transition: 0.3s;
            margin-top: 10px;
        }
        .add-vehicle-btn:hover { transform: translateY(-3px); background: #ff7f50; }

        .qr-wrapper img { width: 180px; margin-bottom: 15px; }

        .status { width: 100%; padding: 12px; border-radius: 50px; font-weight: 800; font-size: 0.85rem; text-transform: uppercase; }
        .in { background: #2ecc71; } .out { background: #ff4757; } .none { background: #a4b0be; }

        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 10px; }
        .info-item { background: rgba(255,255,255,0.1); padding: 15px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.1); }
        .info-label { font-size: 0.7rem; text-transform: uppercase; opacity: 0.7; display: block; margin-bottom: 5px; }
        .info-value { font-weight: 700; font-size: 1rem; }

        .tutorial-card { background: rgba(0,0,0,0.1); border-radius: 30px; padding: 30px; border: 1px solid var(--glass-border); }
        .step { display: flex; gap: 15px; margin-bottom: 12px; text-align: left; }
        .step-num { background: var(--primary-blue); min-width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: bold; }
    </style>
</head>
<body>

<div class="menu-overlay" id="menuOverlay" onclick="toggleMenu()"></div>

<nav class="navbar">
    <div class="nav-brand">EasyPark</div>
    <div class="nav-right">
        <a href="topup.php" class="nav-wallet">
            <div class="nav-coin">RM</div>
            <span id="display_balance"><?= $display_balance ?></span>
        </a>
        <div class="menu-toggle" onclick="toggleMenu()">☰</div>
    </div>
</nav>

<div class="side-menu" id="sideMenu">
    <h2>Menu</h2>
    <a href="user_home.php">🏠 Home</a>
    <a href="parking_history.php">🕒 History</a>
    <a href="mailbox.php">✉️ Inbox</a>
    <a href="edit_profile.php">👤 Profile</a>
    <a href="logout.php" style="color:#ff4757">🚪 Logout</a>
</div>

<div class="container">
    <div class="main-wrapper">
        <div class="card">
            <?php if (!empty($profile_pic) && file_exists($profile_pic)) : ?>
                <img src="<?= htmlspecialchars($profile_pic) ?>" class="avatar">
            <?php else : ?>
                <div class="avatar-placeholder"><?= $initial ?></div>
            <?php endif; ?>

            <h2>Hello, <?= htmlspecialchars($fullname) ?>!</h2>
            
            <div class="qr-section">
                <?php if (!$hasVehicle) : ?>
                    <div class="lock-overlay">
                        <i class="fas fa-car-side" style="font-size: 2.5rem; margin-bottom: 10px; opacity: 0.8;"></i>
                        <p style="font-weight: 700; font-size: 0.9rem; color: #fff; text-shadow: 0 2px 10px rgba(0,0,0,0.5);">No vehicle registered</p>
                        <a href="edit_profile.php?first_time=1" class="add-vehicle-btn">REGISTER VEHICLE</a>
                    </div>
                <?php endif; ?>

                <div class="qr-wrapper <?= (!$hasVehicle) ? 'qr-blur' : '' ?>">
                    <?php if (!empty($qr_code) && file_exists($qr_code)) : ?>
                        <img src="<?= htmlspecialchars($qr_code) ?>" alt="QR">
                    <?php else : ?>
                        <p style="color:#888; padding:20px">QR code not available</p>
                    <?php endif; ?>

                    <div id="display_status" class="status <?= ($status=='Checked In')?'in':(($status=='Checked Out')?'out':'none') ?>">
                        <?= $status ?>
                    </div>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Plate No.</span>
                    <span class="info-value"><?= htmlspecialchars($plate_no) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Active Vehicle</span>
                    <span class="info-value"><?= htmlspecialchars($model) ?></span>
                </div>
            </div>
        </div>

        <div class="tutorial-card">
            <h3 style="margin-bottom:15px">Quick Guide</h3>
            <div class="step"><div class="step-num">1</div><p>Register your vehicle first.</p></div>
            <div class="step"><div class="step-num">2</div><p>Scan QR at entrance to <b>Check In</b>.</p></div>
            <div class="step"><div class="step-num">3</div><p>Scan again at exit to pay & <b>Check Out</b>.</p></div>
        </div>
    </div>
</div>

<script>
    function toggleMenu(){
        document.getElementById('sideMenu').classList.toggle('active');
        document.getElementById('menuOverlay').classList.toggle('active');
    }

    function formatWallet(amount) {
        let strAmount = String(amount).toLowerCase();
        if (strAmount.includes('k')) {
            let num = parseFloat(strAmount.replace('k', ''));
            strAmount = String(num * 1000);
        }
        let cleanAmount = parseFloat(strAmount.replace(/[^\d.-]/g, ''));
        if (isNaN(cleanAmount)) return "0.00";
        if (cleanAmount >= 10000) return Math.floor(cleanAmount / 1000) + "k";
        return cleanAmount.toLocaleString('en-MY', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function fetchUserStatus() {
        fetch('get_user_status.php')
            .then(response => response.json())
            .then(data => {
                if (data.error) return;
                document.getElementById('display_balance').innerText = formatWallet(data.balance);
                const statusElement = document.getElementById('display_status');
                if (statusElement) {
                    statusElement.innerText = data.status;
                    statusElement.classList.remove('in', 'out', 'none');
                    if (data.status === 'Checked In') statusElement.classList.add('in');
                    else if (data.status === 'Checked Out') statusElement.classList.add('out');
                    else statusElement.classList.add('none');
                }
            })
            .catch(err => console.error(err));
    }
    setInterval(fetchUserStatus, 3000);
</script>
</body>
</html>