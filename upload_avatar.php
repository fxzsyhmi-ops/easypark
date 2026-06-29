<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {

    $fileTmp = $_FILES['avatar']['tmp_name'];
    $fileName = $_FILES['avatar']['name'];
    $fileSize = $_FILES['avatar']['size'];

    // extension
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // allow only image
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($ext, $allowed)) {
        echo "<script>alert('Format tak dibenarkan!');window.location='edit_profile.php';</script>";
        exit();
    }

    // limit size (2MB)
    if ($fileSize > 2 * 1024 * 1024) {
        echo "<script>alert('File terlalu besar!');window.location='edit_profile.php';</script>";
        exit();
    }

    // create folder
    $folder = "uploads/";
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    // nama file unik
    $newName = "avatar_" . $user_id . "_" . time() . "." . $ext;
    $path = $folder . $newName;

    move_uploaded_file($fileTmp, $path);

    // 🔥 delete avatar lama (optional tapi bagus)
    $stmt = $connect->prepare("SELECT profile_pic FROM user WHERE user_id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $old = $stmt->get_result()->fetch_assoc();

    if (!empty($old['profile_pic']) && file_exists($old['profile_pic'])) {
        unlink($old['profile_pic']);
    }

    // update DB
    $stmt = $connect->prepare("UPDATE user SET profile_pic=? WHERE user_id=?");
    $stmt->bind_param("si", $path, $user_id);
    $stmt->execute();

    // ✅ balik ke edit profile (BUKAN user_home)
    header("Location: edit_profile.php");
    exit();

} else {
    echo "<script>alert('Upload gagal!');window.location='edit_profile.php';</script>";
}