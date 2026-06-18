<?php
session_start();
include_once "../config.php";

// Check if user is logged in and is a buyer
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer'){
    header("Location: " . BASE_URL . "/login.php");
    exit();
}

$buyer_id = $_SESSION['user_id'];

// Get all orders for this buyer
$orders_stmt = $conn->prepare("
    SELECT * FROM orders 
    WHERE buyer_id = ? 
    ORDER BY order_date DESC
");
$orders_stmt->bind_param("i", $buyer_id);
$orders_stmt->execute();
$orders_result = $orders_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders - Pastimes</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/styles/style.css">
</head>
<body>

<div class="container">
    <div class="header-section">
        <h2>My Orders</h2>
        <div class="header-actions">
            <a href="<?php echo BASE_URL; ?>/buyer/marketplace.php" class="btn">Continue Shopping</a>
            <a href="<?php echo BASE_URL; ?>/buyer/cart.php" class="btn">View Cart</a>
            <a href="<?php echo BASE_URL; ?>/logout.php" class="btn">Logout</a>
        </div>
    </div>

    <?php if(isset($_GET['success']) && $_GET['success'] == 'order_placed'): ?>
        <div class="alert alert-success">Order placed successfully! Thank you for your purchase.</div>
    <?php endif; ?>

    <?php if(mysqli_num_rows($orders_result) == 0): ?>
        <div class="empty-orders">
            <p>You haven't placed any orders yet.</p>
            <p><a href="<?php echo BASE_URL; ?>/buyer/marketplace.php" class="btn btn-primary">Start Shopping</a></p>
        </div>
    <?php else: ?>
        <?php while($order = mysqli_fetch_assoc($orders_result)): 
            // Get items for this order
            $items_stmt = $conn->prepare("
                SELECT oi.*, c.title, c.description 
                FROM order_items oi 
                JOIN clothing c ON oi.clothing_id = c.clothing_id 
                WHERE oi.order_id = ?
            ");
            $items_stmt->bind_param("i", $order['order_id']);
            $items_stmt->execute();
            $items_result = $items_stmt->get_result();
        ?>
            <div class="order-card">
                <div class="order-header">
                    <div class="order-info">
                        <strong>Order #<?php echo $order['order_id']; ?></strong>
                        <span class="order-date">Placed on: <?php echo date('F d, Y', strtotime($order['order_date'])); ?></span>
                    </div>
                    <div class="order-status">
                        <span class="status-badge <?php echo strtolower($order['status'] ?? 'pending'); ?>">
                            <?php echo ucfirst($order['status'] ?? 'Pending'); ?>
                        </span>
                        <span class="order-total">Total: R<?php echo number_format($order['total_price'], 2); ?></span>
                    </div>
                </div>
                
                <div class="order-items">
                    <table class="order-items-table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Description</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($item = mysqli_fetch_assoc($items_result)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['title']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($item['description'], 0, 60)); ?>...</td>
                                    <td>R<?php echo number_format($item['price'], 2); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php 
            $items_stmt->close();
        endwhile; ?>
    <?php endif; ?>
</div>

</body>
</html>

<?php
$orders_stmt->close();
?>