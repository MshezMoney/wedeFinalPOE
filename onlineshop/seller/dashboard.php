<?php
session_start();
include_once "../config.php";

// Check if user is logged in and is a seller
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller'){
    header("Location: " . BASE_URL . "/login.php");
    exit();
}

$seller_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Get seller statistics
$items_stmt = $conn->prepare("SELECT COUNT(*) as total FROM clothing WHERE seller_id = ?");
$items_stmt->bind_param("i", $seller_id);
$items_stmt->execute();
$items_result = $items_stmt->get_result();
$total_items = $items_result->fetch_assoc()['total'];
$items_stmt->close();

// Get pending items count
$pending_stmt = $conn->prepare("SELECT COUNT(*) as pending FROM clothing WHERE seller_id = ? AND status = 'pending'");
$pending_stmt->bind_param("i", $seller_id);
$pending_stmt->execute();
$pending_result = $pending_stmt->get_result();
$pending_items = $pending_result->fetch_assoc()['pending'];
$pending_stmt->close();

// Get approved items count
$approved_stmt = $conn->prepare("SELECT COUNT(*) as approved FROM clothing WHERE seller_id = ? AND status = 'approved'");
$approved_stmt->bind_param("i", $seller_id);
$approved_stmt->execute();
$approved_result = $approved_stmt->get_result();
$approved_items = $approved_result->fetch_assoc()['approved'];
$approved_stmt->close();

// Get sold items count
$sold_stmt = $conn->prepare("SELECT COUNT(*) as sold FROM clothing WHERE seller_id = ? AND status = 'sold'");
$sold_stmt->bind_param("i", $seller_id);
$sold_stmt->execute();
$sold_result = $sold_stmt->get_result();
$sold_items = $sold_result->fetch_assoc()['sold'];
$sold_stmt->close();

// Get total earnings
$earnings_stmt = $conn->prepare("
    SELECT SUM(oi.price) as total 
    FROM order_items oi 
    WHERE oi.seller_id = ?
");
$earnings_stmt->bind_param("i", $seller_id);
$earnings_stmt->execute();
$earnings_result = $earnings_stmt->get_result();
$total_earnings = $earnings_result->fetch_assoc()['total'] ?? 0;
$earnings_stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seller Dashboard - Pastimes</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/styles/style.css">
</head>
<body>

<div class="container">
    <div class="header-section">
        <h2>Seller Dashboard</h2>
        <div class="header-actions">
            <a href="<?php echo BASE_URL; ?>/seller/upload_item.php" class="btn">📤 Upload Item</a>
            <a href="<?php echo BASE_URL; ?>/seller/my_items.php" class="btn">📋 My Items</a>
            <a href="<?php echo BASE_URL; ?>/buyer/marketplace.php" class="btn">🛒 Marketplace</a>
            <a href="<?php echo BASE_URL; ?>/messages.php" class="btn">💬 Messages</a>
            <a href="<?php echo BASE_URL; ?>/logout.php" class="btn">🚪 Logout</a>
        </div>
    </div>

    <div class="welcome-message">
        <h3>Welcome back, <?php echo htmlspecialchars($username); ?>!</h3>
        <p>Here's an overview of your selling activity.</p>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-title">Total Items</div>
            <div class="stat-value"><?php echo $total_items; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-title">Pending Approval</div>
            <div class="stat-value"><?php echo $pending_items; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-title">Active Items</div>
            <div class="stat-value"><?php echo $approved_items; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-title">Sold Items</div>
            <div class="stat-value"><?php echo $sold_items; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-title">Total Earnings</div>
            <div class="stat-value">R<?php echo number_format($total_earnings, 2); ?></div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="dashboard-actions">
        <h3>Quick Actions</h3>
        <div class="action-grid">
            <a href="<?php echo BASE_URL; ?>/seller/upload_item.php" class="action-card">
                <div class="action-icon">📤</div>
                <div>Upload New Item</div>
                <small>Add products to sell</small>
            </a>
            <a href="<?php echo BASE_URL; ?>/seller/my_items.php" class="action-card">
                <div class="action-icon">📋</div>
                <div>Manage Items</div>
                <small>View, edit or delete items</small>
            </a>
            <a href="<?php echo BASE_URL; ?>/buyer/marketplace.php" class="action-card">
                <div class="action-icon">🛒</div>
                <div>View Marketplace</div>
                <small>See all approved items</small>
            </a>
            <a href="<?php echo BASE_URL; ?>/messages.php" class="action-card">
                <div class="action-icon">💬</div>
                <div>Messages</div>
                <small>Communicate with buyers</small>
            </a>
        </div>
    </div>
    
    <!-- Recent Activity / Tips -->
    <div class="tips-section">
        <h3>💡 Seller Tips</h3>
        <ul>
            <li>Upload clear, high-quality images of your products</li>
            <li>Write detailed descriptions to attract more buyers</li>
            <li>Items are reviewed by admin before appearing in marketplace</li>
            <li>Check your earnings regularly to track your sales</li>
        </ul>
    </div>
</div>

</body>
</html>