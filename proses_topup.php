<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
$voucher_code = isset($_POST['voucher_code']) ? trim($_POST['voucher_code']) : "";
$wallet_limit = 100000.00;

$total_to_add = 0;
$voucher_id = null;

// 1. DAPATKAN BAKI SEMASA DULU
$stmt_curr = $connect->prepare("SELECT balance FROM wallet WHERE user_id = ?");
$stmt_curr->bind_param("i", $user_id);
$stmt_curr->execute();
$current_balance = $stmt_curr->get_result()->fetch_assoc()['balance'] ?? 0;

// 2. LOGIK VOUCHER (Semakan awal)
if (!empty($voucher_code)) {
    $stmt_v = $connect->prepare("SELECT id, amount FROM vouchers WHERE code = ? AND is_used = 0 LIMIT 1");
    $stmt_v->bind_param("s", $voucher_code);
    $stmt_v->execute();
    $res_v = $stmt_v->get_result();

    if ($res_v->num_rows > 0) {
        $voucher = $res_v->fetch_assoc();
        $total_to_add += $voucher['amount'];
        $voucher_id = $voucher['id'];
    } else {
        echo "<script>alert('Voucher code invalid or already used!'); window.history.back();</script>";
        exit();
    }
}

// 3. LOGIK TOP UP BIASA
if ($amount > 0) {
    $total_to_add += $amount;
}

// 4. SEMAKAN HAD MAKSIMUM (RM100,000)
if ($total_to_add > 0) {
    if (($current_balance + $total_to_add) > $wallet_limit) {
        $available_space = $wallet_limit - $current_balance;
        echo "<script>alert('Gagal! Baki wallet akan melebihi RM100,000. Anda hanya boleh tambah maksimum RM" . number_format($available_space, 2) . " lagi.'); window.history.back();</script>";
        exit();
    }

    // 5. PROSES UPDATE (Voucher & Wallet)
    
    // Jika ada guna voucher, baru set is_used = 1 sekarang
    if ($voucher_id) {
        $stmt_u = $connect->prepare("UPDATE vouchers SET is_used = 1 WHERE id = ?");
        $stmt_u->bind_param("i", $voucher_id);
        $stmt_u->execute();
    }

    // Update baki wallet
    $new_balance = $current_balance + $total_to_add;
    $stmt_w = $connect->prepare("UPDATE wallet SET balance = ? WHERE user_id = ?");
    $stmt_w->bind_param("di", $new_balance, $user_id);
    $stmt_w->execute();

    // Rekod transaksi
    $type = ($voucher_id && $amount > 0) ? 'COMBINED_TOPUP' : ($voucher_id ? 'VOUCHER_TOPUP' : 'CASH_TOPUP');
    $stmt_t = $connect->prepare("INSERT INTO wallet_transaction (user_id, amount, type) VALUES (?, ?, ?)");
    $stmt_t->bind_param("ids", $user_id, $total_to_add, $type);
    $stmt_t->execute();

    echo "<script>alert('Success! RM" . number_format($total_to_add, 2) . " added to your wallet.'); window.location='user_home.php';</script>";

} else {
    echo "<script>alert('Please enter an amount or voucher code.'); window.history.back();</script>";
}
?>