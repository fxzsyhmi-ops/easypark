<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Unauthorized"]);
    exit();
}

$user_id = $_SESSION['user_id'];

// 1. Ambil Wallet
$stmt_wallet = $connect->prepare("SELECT balance FROM wallet WHERE user_id = ?");
$stmt_wallet->bind_param("i", $user_id);
$stmt_wallet->execute();
$balance = $stmt_wallet->get_result()->fetch_assoc()['balance'] ?? 0.00;

// 2. Ambil Status Parking
$status = "Not Checked In";
$stmt2 = $connect->prepare("SELECT check_in, check_out FROM parking WHERE user_id = ? ORDER BY parking_id DESC LIMIT 1");
$stmt2->bind_param("i", $user_id);
$stmt2->execute();
$res2 = $stmt2->get_result();

if ($res2->num_rows > 0) {
    $log = $res2->fetch_assoc();
    if (!empty($log['check_in']) && empty($log['check_out'])) {
        $status = "Checked In";
    } else {
        $status = "Checked Out";
    }
}

echo json_encode([
    "balance" => number_format($balance, 2),
    "status" => $status
]);