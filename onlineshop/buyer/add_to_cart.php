<?php
session_start();
include_once "../config.php";

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: " . BASE_URL . "/login.php");
    exit();
}

// Check if user is a buyer
if($_SESSION['role'] != 'buyer'){
    header("Location: " . BASE_URL . "/dashboard.php");
    exit();
}

// Check if item ID is provided
if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: " . BASE_URL . "/buyer/marketplace.php");
    exit();
}

$buyer_id = $_SESSION['user_id'];
$item_id = intval($_GET['id']);

// Debug: Check if tables exist and have correct structure
// First, check if clothing table exists and get columns
$table_check = $conn->query("SHOW TABLES LIKE 'clothing'");
if($table_check->num_rows == 0){
    die("Error: 'clothing' table does not exist. Please check your database.");
}

// Check if cart table exists
$cart_check = $conn->query("SHOW TABLES LIKE 'cart'");
if($cart_check->num_rows == 0){
    die("Error: 'cart' table does not exist. Please check your database.");
}

// First, check if the item exists and is approved
$check_sql = "SELECT * FROM clothing WHERE clothing_id = ? AND status = 'approved'";
$check_stmt = $conn->prepare($check_sql);

if(!$check_stmt){
    die("SQL Error (check item): " . $conn->error);
}

$check_stmt->bind_param("i", $item_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if($check_result->num_rows == 0){
    // Item doesn't exist or is not approved
    $check_stmt->close();
    header("Location: " . BASE_URL . "/buyer/marketplace.php?error=invalid_item");
    exit();
}
$check_stmt->close();

// Check if item is already in cart
$cart_check_sql = "SELECT * FROM cart WHERE buyer_id = ? AND clothing_id = ?";
$cart_check_stmt = $conn->prepare($cart_check_sql);

if(!$cart_check_stmt){
    die("SQL Error (check cart): " . $conn->error);
}

$cart_check_stmt->bind_param("ii", $buyer_id, $item_id);
$cart_check_stmt->execute();
$cart_result = $cart_check_stmt->get_result();

if($cart_result->num_rows > 0){
    // Item already in cart
    $cart_check_stmt->close();
    header("Location: " . BASE_URL . "/buyer/cart.php?error=already_in_cart");
    exit();
}
$cart_check_stmt->close();

// Add item to cart
$insert_sql = "INSERT INTO cart (buyer_id, clothing_id) VALUES (?, ?)";
$stmt = $conn->prepare($insert_sql);

if(!$stmt){
    die("SQL Error (insert cart): " . $conn->error);
}

$stmt->bind_param("ii", $buyer_id, $item_id);

if($stmt->execute()){
    $stmt->close();
    header("Location: " . BASE_URL . "/buyer/cart.php?success=added");
} else {
    $error = $stmt->error;
    $stmt->close();
    die("Database error: " . $error);
}

exit();
?>