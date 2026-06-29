<?php
// result.php
$code = $_GET['code'] ?? '';

if (empty($code)) {
    header("Location: admin_scan.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyPark | Scan Result</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-blue: #00BFFF;
            --dark-blue: #002d38;
            --success: #00ff88;
            --error: #ff4757;
            --warning: #f1c40f;
            --glass: rgba(255, 255, 255, 0.12);
            --glass-border: rgba(255, 255, 255, 0.2);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            min-height: 100vh;
            background: radial-gradient(circle at top right, #004d61, #001a21);
            display: flex; justify-content: center; align-items: center;
            color: white; padding: 20px;
        }

        .box {
            background: var(--glass); backdrop-filter: blur(25px); -webkit-backdrop-filter: blur(25px);
            padding: 40px 30px; border-radius: 35px; text-align: center;
            width: 100%; max-width: 420px; border: 1px solid var(--glass-border);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3); position: relative;
            overflow: hidden; animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

        .icon-status { font-size: 70px; margin-bottom: 15px; filter: drop-shadow(0 0 15px rgba(255,255,255,0.2)); }
        h2 { margin: 0; font-size: 1.8rem; font-weight: 800; letter-spacing: -0.5px; }
        
        .status-badge {
            display: inline-flex; align-items: center; padding: 8px 20px; border-radius: 12px;
            font-weight: 800; font-size: 0.75rem; text-transform: uppercase; margin: 15px 0;
        }

        .bg-success { background: rgba(0, 255, 136, 0.15); color: var(--success); border: 1px solid var(--success); }
        .bg-error { background: rgba(255, 71, 87, 0.15); color: var(--error); border: 1px solid var(--error); }
        .text-error { color: var(--error); }

        .info-list {
            text-align: left; background: rgba(0, 0, 0, 0.25); border-radius: 24px;
            padding: 20px; margin: 20px 0; border: 1px solid rgba(255,255,255,0.05);
        }

        .info-item { display: flex; justify-content: space-between; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid rgba(255, 255, 255, 0.08); }
        .info-item:last-child { border: none; margin-bottom: 0; padding-bottom: 0; }
        .label { font-size: 0.7rem; opacity: 0.5; font-weight: 700; text-transform: uppercase; }
        .value { font-weight: 600; font-size: 0.95rem; color: #f8f9fa; }
        .charge-row .value { color: var(--warning); font-size: 1.1rem; font-weight: 800; }

        .btn-next {
            display: flex; align-items: center; justify-content: center; gap: 10px;
            margin-top: 25px; padding: 16px; background: white; color: var(--dark-blue);
            border-radius: 18px; text-decoration: none; font-weight: 800; transition: 0.3s;
        }

        .btn-next:hover { transform: translateY(-3px); background: var(--primary-blue); color: white; }

        .countdown-bar {
            position: absolute; bottom: 0; left: 0; height: 5px; background: var(--primary-blue);
            width: 100%; transform-origin: left; display: none;
        }

        @keyframes shrink { from { transform: scaleX(1); } to { transform: scaleX(0); } }
    </style>
</head>
<body>

<div class="box">
    <div id="status-icon" class="icon-status">⌛</div>
    <h2 id="name">Processing...</h2>
    <div id="type-badge" class="status-badge" style="display:none;">---</div>

    <div class="info-list" id="info-container" style="display:none;">
        <div class="info-item">
            <span class="label">System Message</span>
            <span class="value" id="msg">--</span>
        </div>
        <div class="info-item charge-row" id="row-charge" style="display:none;">
            <span class="label">Fee Charged</span>
            <span class="value">RM <span id="charge">0.00</span></span>
        </div>
        <div class="info-item">
            <span class="label">Plate No</span>
            <span class="value" id="plate">--</span>
        </div>
        <div class="info-item">
            <span class="label">Car Model</span>
            <span class="value" id="model">--</span>
        </div>
        <div class="info-item">
            <span class="label">Wallet Balance</span>
            <span class="value" id="balance">--</span>
        </div>
        <div class="info-item">
            <span class="label">Timestamp</span>
            <span class="value" id="datetime">--</span>
        </div>
    </div>

    <a href="admin_scan.php" class="btn-next">
        <i class="fas fa-qrcode"></i> Scan Next Vehicle
    </a>
    
    <p id="timer-text" style="display:none; font-size: 0.8rem; margin-top: 20px; opacity: 0.6;">
        Auto-redirect in <span id="seconds" style="color: var(--primary-blue);">5</span>s
    </p>
    
    <div id="progress-bar" class="countdown-bar"></div>
</div>

<script>
const COUNTDOWN_TIME = 5; 

// Panggil fail proses backend (Pastikan nama fail ini betul!)
fetch("admin_scan_process.php?code=<?= urlencode($code) ?>")
.then(res => res.json())
.then(data => {
    const icon = document.getElementById("status-icon");
    const nameTxt = document.getElementById("name");
    const infoBox = document.getElementById("info-container");
    const typeBadge = document.getElementById("type-badge");
    const timerText = document.getElementById("timer-text");
    const progressBar = document.getElementById("progress-bar");
    const secondsSpan = document.getElementById("seconds");
    const rowCharge = document.getElementById("row-charge");

    infoBox.style.display = "block";

    if(data.status === "error") {
        icon.innerText = "❌";
        nameTxt.innerText = "ACCESS DENIED";
        nameTxt.classList.add("text-error");
        document.getElementById("msg").innerText = data.msg;
        typeBadge.innerText = "ERROR";
        typeBadge.style.display = "inline-flex";
        typeBadge.className = "status-badge bg-error";
        document.getElementById("plate").innerText = data.plate || "N/A";
        document.getElementById("balance").innerText = "RM " + (data.balance || "0.00");
    } else {
        icon.innerText = (data.type === "IN") ? "✅" : "🪙";
        nameTxt.innerText = data.name;
        document.getElementById("msg").innerText = data.msg;
        document.getElementById("plate").innerText = data.plate;
        document.getElementById("model").innerText = data.model;
        document.getElementById("balance").innerText = "RM " + data.balance;
        document.getElementById("datetime").innerText = data.datetime;

        if(data.type === "OUT") {
            rowCharge.style.display = "flex";
            document.getElementById("charge").innerText = data.charge;
            typeBadge.innerText = "EXIT GRANTED";
        } else {
            typeBadge.innerText = "ENTRY GRANTED";
        }
        typeBadge.style.display = "inline-flex";
        typeBadge.className = "status-badge bg-success";
    }

    let timeLeft = COUNTDOWN_TIME;
    timerText.style.display = "block";
    progressBar.style.display = "block";
    progressBar.style.animation = "shrink 5s linear forwards";

    const timerInterval = setInterval(() => {
        timeLeft--;
        secondsSpan.innerText = timeLeft;
        if(timeLeft <= 0) {
            clearInterval(timerInterval);
            window.location.href = "admin_scan.php";
        }
    }, 1000);
})
.catch(err => {
    document.getElementById("status-icon").innerText = "🚫";
    document.getElementById("name").innerText = "SERVER ERROR";
    console.error("Fetch error:", err);
});
</script>

</body>
</html>