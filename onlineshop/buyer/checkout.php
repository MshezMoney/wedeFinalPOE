<?php
session_start();
include_once "../config.php";

// Enable error reporting for debugging (remove after fixing)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in and is a buyer
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer'){
    header("Location: " . BASE_URL . "/login.php");
    exit();
}

$buyer_id = $_SESSION['user_id'];

// First, check if cart has items
$cart_check = mysqli_query($conn, "SELECT COUNT(*) as count FROM cart WHERE buyer_id = $buyer_id");

if(!$cart_check){
    die("Cart check failed: " . mysqli_error($conn));
}

$cart_data = mysqli_fetch_assoc($cart_check);

if($cart_data['count'] == 0){
    header("Location: " . BASE_URL . "/buyer/cart.php?error=empty_cart");
    exit();
}

// Calculate total price
$total_query = "SELECT SUM(clothing.price) as total 
                FROM cart 
                JOIN clothing ON cart.clothing_id = clothing.clothing_id 
                WHERE cart.buyer_id = $buyer_id";
$total_result = mysqli_query($conn, $total_query);

if(!$total_result){
    die("Total calculation failed: " . mysqli_error($conn));
}

$total_data = mysqli_fetch_assoc($total_result);
$total_price = $total_data['total'];

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Insert into orders table
    $order_sql = "INSERT INTO orders (buyer_id, total_price, order_date, status) 
                  VALUES ($buyer_id, $total_price, NOW(), 'pending')";
    
    if(!mysqli_query($conn, $order_sql)){
        throw new Exception("Failed to create order: " . mysqli_error($conn));
    }
    
    $order_id = mysqli_insert_id($conn);
    
    // Get cart items
    $cart_query = "SELECT cart.clothing_id, clothing.price, clothing.seller_id 
                   FROM cart 
                   JOIN clothing ON cart.clothing_id = clothing.clothing_id 
                   WHERE cart.buyer_id = $buyer_id";
    $cart_items = mysqli_query($conn, $cart_query);
    
    if(!$cart_items){
        throw new Exception("Failed to get cart items: " . mysqli_error($conn));
    }
    
    // Insert each item into order_items
    while($row = mysqli_fetch_assoc($cart_items)){
        $item_id = $row['clothing_id'];
        $price = $row['price'];
        $seller_id = $row['seller_id'];
        
        $order_item_sql = "INSERT INTO order_items (order_id, clothing_id, seller_id, price) 
                           VALUES ($order_id, $item_id, $seller_id, $price)";
        
        if(!mysqli_query($conn, $order_item_sql)){
            throw new Exception("Failed to insert order item: " . mysqli_error($conn));
        }
        
        // Update clothing status to sold
        $update_sql = "UPDATE clothing SET status = 'sold' WHERE clothing_id = $item_id";
        if(!mysqli_query($conn, $update_sql)){
            throw new Exception("Failed to update clothing status: " . mysqli_error($conn));
        }
    }
    
    // Clear the cart
    $clear_sql = "DELETE FROM cart WHERE buyer_id = $buyer_id";
    if(!mysqli_query($conn, $clear_sql)){
        throw new Exception("Failed to clear cart: " . mysqli_error($conn));
    }
    
    // Commit transaction
    mysqli_commit($conn);
    
    // Redirect to order confirmation
    header("Location: " . BASE_URL . "/buyer/order_confirmation.php?order_id=" . $order_id);
    exit();
    
} catch (Exception $e) {
    // Something went wrong, rollback changes
    mysqli_rollback($conn);
    die("Checkout failed: " . $e->getMessage());
}
?>