<?php
session_start();
include_once "../config.php";

// Check if user is logged in and is a buyer
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer'){
    header("Location: " . BASE_URL . "/login.php");
    exit();
}

$buyer_id = $_SESSION['user_id'];

// Handle remove from cart action
if(isset($_GET['remove']) && !empty($_GET['remove'])){
    $remove_id = intval($_GET['remove']);
    $delete_stmt = $conn->prepare("DELETE FROM cart WHERE buyer_id = ? AND clothing_id = ?");
    $delete_stmt->bind_param("ii", $buyer_id, $remove_id);
    $delete_stmt->execute();
    $delete_stmt->close();
    header("Location: " . BASE_URL . "/buyer/cart.php?success=removed");
    exit();
}

// Handle update quantity (if you have quantity column)
if(isset($_POST['update_cart']) && isset($_POST['quantities'])){
    foreach($_POST['quantities'] as $clothing_id => $quantity){
        $quantity = intval($quantity);
        $clothing_id = intval($clothing_id);
        if($quantity <= 0){
            // Remove item if quantity is 0
            $delete_stmt = $conn->prepare("DELETE FROM cart WHERE buyer_id = ? AND clothing_id = ?");
            $delete_stmt->bind_param("ii", $buyer_id, $clothing_id);
            $delete_stmt->execute();
            $delete_stmt->close();
        } else {
            // Update quantity if you have a quantity column in cart table
            // Uncomment if you have quantity column
            // $update_stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE buyer_id = ? AND clothing_id = ?");
            // $update_stmt->bind_param("iii", $quantity, $buyer_id, $clothing_id);
            // $update_stmt->execute();
            // $update_stmt->close();
        }
    }
    header("Location: " . BASE_URL . "/buyer/cart.php?success=updated");
    exit();
}

// Get cart items with prepared statement
$stmt = $conn->prepare("
    SELECT cart.clothing_id, clothing.title, clothing.description, clothing.price 
    FROM cart 
    JOIN clothing ON cart.clothing_id = clothing.clothing_id 
    WHERE cart.buyer_id = ?
");
$stmt->bind_param("i", $buyer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart - Pastimes</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/styles/style.css">
</head>
<body>

<div class="container">
    <div class="header-section">
        <h2>Your Shopping Cart</h2>
        <div class="header-actions">
            <a href="<?php echo BASE_URL; ?>/buyer/marketplace.php" class="btn">Continue Shopping</a>
            <a href="<?php echo BASE_URL; ?>/buyer/orders.php" class="btn">My Orders</a>
            <a href="<?php echo BASE_URL; ?>/logout.php" class="btn">Logout</a>
        </div>
    </div>

    <?php if(isset($_GET['success']) && $_GET['success'] == 'added'): ?>
        <div class="alert alert-success">Item added to cart successfully!</div>
    <?php endif; ?>

    <?php if(isset($_GET['success']) && $_GET['success'] == 'removed'): ?>
        <div class="alert alert-success">Item removed from cart!</div>
    <?php endif; ?>

    <?php if(isset($_GET['success']) && $_GET['success'] == 'updated'): ?>
        <div class="alert alert-success">Cart updated successfully!</div>
    <?php endif; ?>

    <?php if(isset($_GET['error']) && $_GET['error'] == 'already_in_cart'): ?>
        <div class="alert alert-warning">This item is already in your cart!</div>
    <?php endif; ?>

    <?php if(mysqli_num_rows($result) == 0): ?>
        <div class="empty-cart">
            <p>Your cart is empty.</p>
            <p><a href="<?php echo BASE_URL; ?>/buyer/marketplace.php" class="btn btn-primary">Start Shopping</a></p>
        </div>
    <?php else: ?>
        <form method="POST">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    while($row = mysqli_fetch_assoc($result)): 
                        $total += $row['price'];
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars(substr($row['description'], 0, 80)); ?>...</td>
                            <td class="price">R<?php echo number_format($row['price'], 2); ?></td>
                            <td>
                                <a href="<?php echo BASE_URL; ?>/buyer/cart.php?remove=<?php echo $row['clothing_id']; ?>" 
                                   class="btn-small btn-danger" 
                                   onclick="return confirm('Remove this item from cart?')">Remove</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td colspan="2"><strong>Total:</strong></td>
                        <td colspan="2"><strong>R<?php echo number_format($total, 2); ?></strong></td>
                    </tr>
                </tfoot>
            </table>
            
            <div class="checkout-section">
                <a href="<?php echo BASE_URL; ?>/buyer/checkout.php" class="btn btn-primary">Proceed to Checkout</a>
            </div>
        </form>
    <?php endif; ?>
</div>

</body>
</html>

<?php
$stmt->close();
?>