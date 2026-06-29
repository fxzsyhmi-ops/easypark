<?php
session_start();
include "config.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo "<script>
        alert('Sila isi username & password');
        window.location.href = 'login.php';
    </script>";
    exit();
}

/* =========================
   1. CHECK ADMIN FIRST
========================= */
$stmt = $connect->prepare("SELECT admin_id, username, password FROM admin WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$adminResult = $stmt->get_result();

if ($adminResult->num_rows > 0) {
    $admin = $adminResult->fetch_assoc();

    // Check guna md5 (ikut setup asal kau)
    if (md5($password) == $admin['password']) {
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['role'] = "admin";
        $_SESSION['username'] = $admin['username'];

        header("Location: admin_home.php");
        exit();
    } else {
        echo "<script>
            alert('Password admin salah!');
            window.location.href = 'login.php';
        </script>";
        exit();
    }
}

/* =========================
   2. CHECK USER
========================= */
// Pilih attribute yang ada sahaja (plate & model sudah dibuang)
$stmt = $connect->prepare("SELECT user_id, username, password, name FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // password_verify (untuk user)
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = "user";

        header("Location: user_home.php");
        exit();
    } else {
        echo "<script>
            alert('Password salah!');
            window.location.href = 'login.php';
        </script>";
        exit();
    }
}

/* =========================
   NOT FOUND
========================= */
echo "<script>
    alert('User atau Admin tidak wujud!');
    window.location.href = 'login.php';
</script>";
exit();
?>