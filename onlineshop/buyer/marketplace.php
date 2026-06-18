<?php
session_start();
include_once "../config.php";

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: " . BASE_URL . "/login.php");
    exit();
}

// Get approved items with seller information using JOIN
$stmt = $conn->prepare("
    SELECT c.*, u.username as seller_name 
    FROM clothing c 
    JOIN users u ON c.seller_id = u.user_id 
    WHERE c.status = 'approved' 
    ORDER BY c.clothing_id DESC
");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Marketplace - Pastimes</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/styles/style.css">
</head>
<body>

<div class="container">
    <div class="header-section">
        <h2>Marketplace</h2>
        <div class="header-actions">
            <a href="<?php echo BASE_URL; ?>/buyer/cart.php" class="btn">🛒 View Cart</a>
            <a href="<?php echo BASE_URL; ?>/buyer/orders.php" class="btn">📦 My Orders</a>
            
            <!-- Role-based Dashboard Button -->
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="<?php echo BASE_URL; ?>/admin/approve_items.php" class="btn">👑 Admin Panel</a>
            <?php elseif($_SESSION['role'] == 'seller'): ?>
                <a href="<?php echo BASE_URL; ?>/seller/dashboard.php" class="btn">📊 Seller Dashboard</a>
            <?php else: ?>
                <a href="<?php echo BASE_URL; ?>/dashboard.php" class="btn">📱 My Dashboard</a>
            <?php endif; ?>
            
            <a href="<?php echo BASE_URL; ?>/messages.php" class="btn">💬 Messages</a>
            <a href="<?php echo BASE_URL; ?>/logout.php" class="btn">🚪 Logout</a>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="search-section">
        <form method="GET" class="search-form" id="searchForm">
            <input type="text" name="search" id="searchInput" placeholder="Search for items..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <button type="submit" class="btn">🔍 Search</button>
            <?php if(isset($_GET['search'])): ?>
                <a href="<?php echo BASE_URL; ?>/buyer/marketplace.php" class="btn btn-clear">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if(isset($_GET['error']) && $_GET['error'] == 'invalid_item'): ?>
        <div class="alert alert-error">❌ Invalid item selected!</div>
    <?php endif; ?>

    <?php if(isset($_GET['error']) && $_GET['error'] == 'add_failed'): ?>
        <div class="alert alert-error">❌ Failed to add item to cart. Please try again.</div>
    <?php endif; ?>

    <?php if(isset($_GET['success']) && $_GET['success'] == 'added'): ?>
        <div class="alert alert-success">✅ Item added to cart successfully!</div>
    <?php endif; ?>

    <?php if(mysqli_num_rows($result) == 0): ?>
        <div class="empty-marketplace">
            <p>📭 No items available at the moment.</p>
            <p>Please check back later!</p>
        </div>
    <?php else: ?>
        <div class="items-count">
            Showing <?php echo mysqli_num_rows($result); ?> item(s)
        </div>
        <div class="items-grid">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="item-card">
                    <!-- Product Image -->
                    <?php if(isset($row['image']) && !empty($row['image']) && file_exists($_SERVER['DOCUMENT_ROOT'] . "/onlineshop/uploads/" . $row['image'])): ?>
                        <div class="item-image">
                            <img src="<?php echo BASE_URL; ?>/uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                        </div>
                    <?php else: ?>
                        <div class="item-image placeholder">
                            <span>📷 No Image</span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="item-details">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p class="item-description"><?php echo htmlspecialchars(substr($row['description'], 0, 100)); ?>...</p>
                        
                        <div class="item-seller">
                            👤 Seller: <?php echo htmlspecialchars($row['seller_name']); ?>
                        </div>
                        
                        <p class="item-price">R<?php echo number_format($row['price'], 2); ?></p>
                        
                        <div class="item-actions">
                            <a href="<?php echo BASE_URL; ?>/buyer/add_to_cart.php?id=<?php echo $row['clothing_id']; ?>" class="btn-add-to-cart" onclick="return confirm('Add this item to cart?')">🛒 Add to Cart</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<script>
// Optional: Search on enter key
document.getElementById('searchInput')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        document.getElementById('searchForm').submit();
    }
});
</script>

</body>
</html>

<?php
$stmt->close();
?>