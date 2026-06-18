<?php
session_start();
include_once "../config.php";

// Check if admin is logged in
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true){
    header("Location: ../admin_login.php");
    exit();
}

if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: approve_items.php?error=no_item");
    exit();
}

$item_id = intval($_GET['id']);

$stmt = $conn->prepare("UPDATE clothing SET status = 'approved' WHERE clothing_id = ? AND status = 'pending'");
$stmt->bind_param("i", $item_id);

if($stmt->execute()){
    header("Location: approve_items.php?approved=true");
} else {
    header("Location: approve_items.php?error=approval_failed");
}

$stmt->close();
exit();
?>