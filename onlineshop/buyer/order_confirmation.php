<?php
session_start();
include_once "../config.php";

// Check if user is logged in and is a buyer
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer'){
    header("Location: " . BASE_URL . "/login.php");
    exit();
}

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if($order_id == 0){
    header("Location: " . BASE_URL . "/buyer/marketplace.php");
    exit();
}

// Get order details
$stmt = $conn->prepare("
    SELECT o.*, u.username 
    FROM orders o 
    JOIN users u ON o.buyer_id = u.user_id 
    WHERE o.order_id = ? AND o.buyer_id = ?
");
$stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if(!$order){
    header("Location: " . BASE_URL . "/buyer/marketplace.php");
    exit();
}

// Get order items
$items_stmt = $conn->prepare("
    SELECT oi.*, c.title 
    FROM order_items oi 
    JOIN clothing c ON oi.clothing_id = c.clothing_id 
    WHERE oi.order_id = ?
");
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items_result = $items_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation - Pastimes</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/styles/style.css">
</head>
<body>

<div class="container">
    <div class="confirmation-box">
        <div class="success-icon">✓</div>
        <h2>Order Confirmed!</h2>
        <p>Thank you for your purchase!</p>
        
        <div class="order-details">
            <p><strong>Order ID:</strong> #<?php echo $order['order_id']; ?></p>
            <p><strong>Order Date:</strong> <?php echo date('F d, Y H:i', strtotime($order['order_date'])); ?></p>
            <p><strong>Total Amount:</strong> R<?php echo number_format($order['total_price'], 2); ?></p>
        </div>
        
        <h3>Order Items:</h3>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php while($item = mysqli_fetch_assoc($items_result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['title']); ?></td>
                    <td>R<?php echo number_format($item['price'], 2); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <div class="checkout-section">
            <a href="<?php echo BASE_URL; ?>/buyer/marketplace.php" class="btn">Continue Shopping</a>
            <a href="<?php echo BASE_URL; ?>/buyer/orders.php" class="btn btn-primary">View My Orders</a>
        </div>
    </div>
</div>

</body>
</html>

<?php
$stmt->close();
$items_stmt->close();
?>