<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data dari POST
$name = $_POST['name'];
$username = $_POST['username'];
$email = $_POST['email'];
$phone_no = $_POST['phone_no'];
$new_password = $_POST['new_password'];
$confirm_password = $_POST['confirm_password'];

// 1. PROSES PASSWORD
$passwordHash = null;
if (!empty($new_password)) {
    if ($new_password !== $confirm_password) {
        echo "<script>alert('Password tak sama!');window.history.back();</script>";
        exit();
    }
    $passwordHash = password_hash($new_password, PASSWORD_DEFAULT);
}

// 2. PROSES AVATAR
$filename = null;
if (!empty($_FILES['avatar']['name'])) {
    $file = $_FILES['avatar'];
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = "uploads/" . time() . "." . $ext;
    move_uploaded_file($file['tmp_name'], $filename);
}

// 3. UPDATE TABLE USER (Personal Info)
if ($filename && $passwordHash) {
    $stmt = $connect->prepare("UPDATE user SET name=?, username=?, email=?, phone_no=?, password=?, profile_pic=? WHERE user_id=?");
    $stmt->bind_param("ssssssi", $name, $username, $email, $phone_no, $passwordHash, $filename, $user_id);
} elseif ($filename) {
    $stmt = $connect->prepare("UPDATE user SET name=?, username=?, email=?, phone_no=?, profile_pic=? WHERE user_id=?");
    $stmt->bind_param("sssssi", $name, $username, $email, $phone_no, $filename, $user_id);
} elseif ($passwordHash) {
    $stmt = $connect->prepare("UPDATE user SET name=?, username=?, email=?, phone_no=?, password=? WHERE user_id=?");
    $stmt->bind_param("sssssi", $name, $username, $email, $phone_no, $passwordHash, $user_id);
} else {
    $stmt = $connect->prepare("UPDATE user SET name=?, username=?, email=?, phone_no=? WHERE user_id=?");
    $stmt->bind_param("ssssi", $name, $username, $email, $phone_no, $user_id);
}
$stmt->execute();

// 4. PROSES KENDERAAN (Table user_vehicles)
if (isset($_POST['vehicle_plate'])) {
    // Padam kenderaan lama dulu
    $del = $connect->prepare("DELETE FROM user_vehicles WHERE user_id = ?");
    $del->bind_param("i", $user_id);
    $del->execute();

    $plates = $_POST['vehicle_plate'];
    $models = $_POST['vehicle_model'];
    $active_idx = $_POST['active_vehicle_index'];

    foreach ($plates as $index => $plate) {
        if (!empty(trim($plate))) {
            $is_active = ($index == $active_idx) ? 1 : 0;
            $v_stmt = $connect->prepare("INSERT INTO user_vehicles (user_id, plate_no, model, is_active) VALUES (?, ?, ?, ?)");
            $v_stmt->bind_param("issi", $user_id, $plate, $models[$index], $is_active);
            $v_stmt->execute();
        }
    }
}

$_SESSION['username'] = $username;

echo "<script>alert('Profile & Vehicles updated!');window.location='edit_profile.php';</script>";
?>