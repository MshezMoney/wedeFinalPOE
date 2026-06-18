<?php
session_start();
include_once "config.php";  // No ../ because it's in root

if(!isset($_SESSION['role'])){
    header("Location: " . BASE_URL . "/login.php");
    exit();
}

$role = $_SESSION['role'];

if($role == "seller"){
    header("Location: " . BASE_URL . "/seller/dashboard.php");
    exit();
}

if($role == "buyer"){
    header("Location: " . BASE_URL . "/buyer/marketplace.php");
    exit();
}

if($role == "admin"){
    header("Location: " . BASE_URL . "/admin/approve_items.php");
    exit();
}

header("Location: " . BASE_URL . "/login.php");
exit();
?>