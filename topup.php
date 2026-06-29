<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil baki wallet dari database
$balance = 0.00;
$stmt = $connect->prepare("SELECT balance FROM wallet WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    $wallet = $res->fetch_assoc();
    $balance = $wallet['balance'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyPark | Topup </title>

    <style>
        :root {
            --primary-blue: #00BFFF;
            --dark-blue: #004d61;
            --glass: rgba(255, 255, 255, 0.15);
            --glass-border: rgba(255, 255, 255, 0.25);
            --wallet-gold: #f1c40f;
        }

        * {
            margin: 0; padding: 0; box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex; justify-content: center; align-items: center;
            /* Match background dashboard baru */
            background: linear-gradient(135deg, #004d61 0%, #00BFFF 100%);
            background-attachment: fixed; padding: 20px;
        }

        .container {
            width: 100%; max-width: 480px;
            /* Glassmorphism effect */
            background: var(--glass); backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 40px 30px; border-radius: 40px;
            text-align: center; color: white;
            border: 1px solid var(--glass-border);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        }

        .icon-header { font-size: 50px; margin-bottom: 15px; display: block; }

        h2 {
            font-size: 1.8rem; margin-bottom: 5px;
            font-weight: 800; letter-spacing: -0.5px;
        }

        .balance-info {
            margin-bottom: 30px; font-weight: 500; opacity: 0.9; font-size: 1rem;
        }

        .quick-grid {
            display: grid; grid-template-columns: repeat(3, 1fr);
            gap: 12px; margin-bottom: 25px;
        }

        .quick-btn {
            background: rgba(255, 255, 255, 0.1); border: 1px solid var(--glass-border);
            padding: 12px 5px; border-radius: 15px; color: white;
            font-weight: 700; cursor: pointer; transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .quick-btn:hover {
            background: white; color: var(--dark-blue); transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .input-group { text-align: left; margin-bottom: 25px; }

        label {
            font-size: 0.7rem; font-weight: 800; text-transform: uppercase;
            margin-left: 12px; margin-bottom: 8px; display: block; opacity: 0.8;
            letter-spacing: 1px;
        }

        input[type="number"], input[type="text"] {
            width: 100%; padding: 16px;
            background: rgba(255, 255, 255, 0.1); border: 1px solid var(--glass-border);
            border-radius: 20px; color: white; outline: none; transition: 0.3s;
        }

        input[type="number"] { font-size: 1.4rem; font-weight: 800; text-align: center; }
        input[type="text"] { font-size: 1rem; letter-spacing: 2px; text-transform: uppercase; }

        input:focus { background: rgba(255, 255, 255, 0.2); border-color: white; }
        input::placeholder { color: rgba(255,255,255,0.4); }

        .submit-btn {
            width: 100%; padding: 18px; background: white;
            color: var(--dark-blue); border: none; border-radius: 50px;
            font-size: 1rem; font-weight: 800; cursor: pointer;
            transition: 0.3s; box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            text-transform: uppercase;
        }

        .submit-btn:hover {
            transform: translateY(-3px); box-shadow: 0 15px 35px rgba(0,0,0,0.25);
            background: #f0f0f0;
        }

        .back-link {
            display: inline-block; margin-top: 25px; color: white;
            text-decoration: none; font-size: 0.9rem; opacity: 0.7; transition: 0.3s;
        }

        .back-link:hover { opacity: 1; text-decoration: underline; }

        /* Buang arrow kat input number */
        input::-webkit-outer-spin-button, input::-webkit-inner-spin-button {
            -webkit-appearance: none; margin: 0;
        }

        @media (max-width: 480px) {
            .container { padding: 30px 20px; }
            .quick-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>

<body>

<div class="container">
    <span class="icon-header">💳</span>
    <h2>Top Up Wallet</h2>
    
    <p class="balance-info">
        Available: <span style="color: var(--wallet-gold); font-weight: 800;">RM<?= number_format($balance, 2) ?></span>
    </p>

    <form action="proses_topup.php" method="POST">
        
        <div class="input-group">
            <label>Quick Select</label>
            <div class="quick-grid">
                <div class="quick-btn" onclick="setAmount(10)">RM10</div>
                <div class="quick-btn" onclick="setAmount(20)">RM20</div>
                <div class="quick-btn" onclick="setAmount(50)">RM50</div>
                <div class="quick-btn" onclick="setAmount(100)">RM100</div>
                <div class="quick-btn" onclick="setAmount(150)">RM150</div>
                <div class="quick-btn" onclick="setAmount(200)">RM200</div>
            </div>
        </div>

        <div class="input-group">
            <label>Amount (RM)</label>
            <input type="number" name="amount" id="amount" placeholder="0.00" step="0.01">
        </div>

        <div class="input-group">
            <label>Promo / Voucher</label>
            <input type="text" name="voucher_code" id="voucher_code" placeholder="OPTIONAL">
        </div>

        <button type="submit" class="submit-btn">Confirm Payment</button>
    </form>

    <a href="user_home.php" class="back-link">← Return to Dashboard</a>
</div>

<script>
    // Fungsi JavaScript dikekalkan untuk elak ralat pada butang Quick Amount
    function setAmount(val){
        document.getElementById("amount").value = val;
    }
</script>

</body>
</html>