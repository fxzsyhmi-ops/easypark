<?php
session_start();
session_unset();    // Kosongkan semua data session
session_destroy();  // Musnahkan session terus
header("Location: login.php"); // Baru bawak pergi index
exit();
?>