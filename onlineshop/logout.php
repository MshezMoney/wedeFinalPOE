<?php
session_start();

// Include config to use BASE_URL
include_once "config.php";

// Destroy the session
session_destroy();

// Redirect to login page
header("Location: " . BASE_URL . "/login.php");
exit();
?>