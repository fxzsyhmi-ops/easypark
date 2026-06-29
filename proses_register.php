<?php
session_start();
include "config.php";
include "phpqrcode/qrlib.php";

/* =========================
   GET FORM DATA
========================= */
$name     = $_POST['name'] ?? '';
$username = $_POST['username'] ?? '';
$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$phone_no = $_POST['phone_no'] ?? '';

// Data kenderaan untuk table user_vehicles
$vehicle_plate = strtoupper($_POST['vehicle_plate'] ?? ''); 
$vehicle_model = $_POST['vehicle_model'] ?? '';

/* =========================
   HASH PASSWORD
========================= */
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

/* =========================
   DATE
========================= */
$acc_creation_date = date("Y-m-d H:i:s");

/* =========================
   CHECK USERNAME / EMAIL EXIST
========================= */
$check = $connect->prepare("SELECT user_id FROM user WHERE username = ? OR email = ?");
$check->bind_param("ss", $username, $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "<script>
        alert('Username atau Email telah digunakan!');
        window.location.href = 'register.php';
    </script>";
    exit();
}

/* =========================
   UNIQUE ID FOR QR
========================= */
$unique_id = strtoupper(substr(bin2hex(random_bytes(10)), 0, 20));

/* =========================
   1. INSERT USER (Tanpa Plate & Model)
========================= */
$sql = "INSERT INTO user 
(name, username, password, email, phone_no, acc_creation_date, unique_id)
VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $connect->prepare($sql);
$stmt->bind_param(
    "sssssss",
    $name,
    $username,
    $passwordHash,
    $email,
    $phone_no,
    $acc_creation_date,
    $unique_id
);

if ($stmt->execute()) {

    $user_id = $connect->insert_id;

    /* =========================
       2. INSERT VEHICLE DATA (Table Baru)
    ========================= */
    if (!empty($vehicle_plate)) {
        $stmt_v = $connect->prepare("
            INSERT INTO user_vehicles (user_id, plate_no, model, is_active) 
            VALUES (?, ?, ?, 1)
        ");
        $stmt_v->bind_param("iss", $user_id, $vehicle_plate, $vehicle_model);
        $stmt_v->execute();
    }

    /* =========================
       3. CREATE WALLET AUTO
    ========================= */
    $stmt_wallet = $connect->prepare("
        INSERT INTO wallet (user_id, balance) 
        VALUES (?, 0.00)
    ");
    $stmt_wallet->bind_param("i", $user_id);
    $stmt_wallet->execute();

    /* ---------- QR FOLDER ---------- */
    $folder = "qrcodes/";
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    $qrFile = $folder . "user_" . $user_id . ".png";

    /* ---------- GENERATE QR ---------- */
    QRcode::png($unique_id, $qrFile);

    /* ---------- UPDATE QR PATH ---------- */
    $update = $connect->prepare("UPDATE user SET qr_code = ? WHERE user_id = ?");
    $update->bind_param("si", $qrFile, $user_id);
    $update->execute();

    /* ---------- SESSION ---------- */
    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $username;

    header("Location: user_home.php");
    exit();

} else {
    echo "Register gagal: " . $connect->error;
}
?>