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

// Get image filename to delete
$img_stmt = $conn->prepare("SELECT image FROM clothing WHERE clothing_id = ? AND status = 'pending'");
$img_stmt->bind_param("i", $item_id);
$img_stmt->execute();
$img_result = $img_stmt->get_result();
if($img_result->num_rows > 0){
    $item = $img_result->fetch_assoc();
    if(!empty($item['image'])){
        $image_path = $_SERVER['DOCUMENT_ROOT'] . "/onlineshop/uploads/" . $item['image'];
        if(file_exists($image_path)){
            unlink($image_path);
        }
    }
}
$img_stmt->close();

// Delete the item
$stmt = $conn->prepare("DELETE FROM clothing WHERE clothing_id = ? AND status = 'pending'");
$stmt->bind_param("i", $item_id);

if($stmt->execute()){
    header("Location: approve_items.php?rejected=true");
} else {
    header("Location: approve_items.php?error=rejection_failed");
}

$stmt->close();
exit();
?>