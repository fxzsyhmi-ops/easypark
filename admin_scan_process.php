<?php
include "config.php";
header('Content-Type: application/json');

// Set timezone Malaysia
date_default_timezone_set("Asia/Kuala_Lumpur");

$unique_id = $_GET['code'] ?? null;

if (!$unique_id) {
    echo json_encode(["status" => "error", "msg" => "Invalid QR Code"]);
    exit();
}

/* 1. CARI USER & DATA KENDERAAN (Guna plate_no mengikut kenderaan.sql) */
$stmt = $connect->prepare("
    SELECT u.user_id, u.name, v.plate_no, v.model 
    FROM user u 
    LEFT JOIN user_vehicles v ON u.user_id = v.user_id 
    WHERE u.unique_id = ? 
    LIMIT 1
");
$stmt->bind_param("s", $unique_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    echo json_encode(["status" => "error", "msg" => "User not found"]);
    exit();
}

$user_id = $user['user_id'];
$name = $user['name'];
$plate = $user['plate_no'] ?? 'N/A';
$model = $user['model'] ?? 'N/A';

/* 2. AMBIL BAKI WALLET */
$w = $connect->prepare("SELECT balance FROM wallet WHERE user_id = ?");
$w->bind_param("i", $user_id);
$w->execute();
$wallet_data = $w->get_result()->fetch_assoc();
$current_bal = (float)($wallet_data['balance'] ?? 0);

/* 3. SEMAK STATUS PARKING */
$stmt2 = $connect->prepare("SELECT parking_id, status, check_in FROM parking WHERE user_id = ? ORDER BY parking_id DESC LIMIT 1");
$stmt2->bind_param("i", $user_id);
$stmt2->execute();
$last = $stmt2->get_result()->fetch_assoc();

$current_time = date("d/m/Y h:i A");

/* 4. PROSES CHECK-IN */
if (!$last || $last['status'] == 'OUT') {
    $in = $connect->prepare("INSERT INTO parking (user_id, check_in, status) VALUES (?, NOW(), 'IN')");
    $in->bind_param("i", $user_id);
    $in->execute();

    echo json_encode([
        "status" => "success",
        "type" => "IN",
        "name" => $name,
        "plate" => $plate,
        "model" => $model,
        "balance" => number_format($current_bal, 2),
        "charge" => "0.00",
        "datetime" => $current_time,
        "msg" => "Checked In Successfully"
    ]);
    exit();
} 

/* 5. PROSES CHECK-OUT */
else {
    $parking_id = $last['parking_id'];
    $check_in_time = strtotime($last['check_in']);
    $check_out_time = time();
    $duration_seconds = $check_out_time - $check_in_time;

    // Ambil kadar harga
    $getRate = $connect->query("SELECT rate_type, price FROM parking_rate LIMIT 1");
    $rateData = $getRate->fetch_assoc();
    
    $rateType = $rateData['rate_type'] ?? 'MINUTE';
    $ratePrice = (float)($rateData['price'] ?? 0.00);

    // Kira durasi
    if ($rateType == 'HOUR') {
        $duration_units = ceil($duration_seconds / 3600);
    } else {
        $duration_units = ceil($duration_seconds / 60);
    }

    if($duration_units <= 0) $duration_units = 1;
    $total_charge = $duration_units * $ratePrice;

    if ($current_bal < $total_charge) {
        echo json_encode([
            "status" => "error",
            "name" => $name,
            "plate" => $plate,
            "balance" => number_format($current_bal, 2),
            "msg" => "Baki tidak mencukupi (RM" . number_format($total_charge, 2) . ")"
        ]);
        exit();
    }

    // Update parking status
    $out = $connect->prepare("UPDATE parking SET check_out = NOW(), status = 'OUT' WHERE parking_id = ?");
    $out->bind_param("i", $parking_id);
    $out->execute();

    // Update wallet balance
    $new_balance = $current_bal - $total_charge;
    $upWallet = $connect->prepare("UPDATE wallet SET balance = ? WHERE user_id = ?");
    $upWallet->bind_param("di", $new_balance, $user_id);
    $upWallet->execute();

    // Rekod transaksi
    $remark = "Parking Fee ($duration_units $rateType)";
    $trans = $connect->prepare("INSERT INTO wallet_transaction (user_id, amount, type, created_at) VALUES (?, ?, 'DEBIT', NOW())");
    $trans->bind_param("id", $user_id, $total_charge);
    $trans->execute();

    echo json_encode([
        "status" => "success",
        "type" => "OUT",
        "name" => $name,
        "plate" => $plate,
        "model" => $model,
        "balance" => number_format($new_balance, 2),
        "charge" => number_format($total_charge, 2),
        "datetime" => $current_time,
        "msg" => "Checkout Berjaya!"
    ]);
    exit();
}
?>