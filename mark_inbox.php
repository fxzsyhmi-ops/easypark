<?php
include "config.php";

$id = $_POST['inbox_id'];

$stmt = $connect->prepare("
    UPDATE inbox
    SET status = 'READ'
    WHERE inbox_id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin_inbox.php");
exit();
?>