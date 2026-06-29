<?php
session_start();
include "config.php";

$user_id = $_SESSION['user_id'];

// ambil avatar lama
$stmt = $connect->prepare("SELECT profile_pic FROM user WHERE user_id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!empty($user['profile_pic']) && file_exists($user['profile_pic'])) {
    unlink($user['profile_pic']); // delete file
}

// kosongkan DB
$stmt = $connect->prepare("UPDATE user SET profile_pic=NULL WHERE user_id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();

header("Location: edit_profile.php");