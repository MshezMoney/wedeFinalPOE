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

// Use prepared statement to prevent SQL injection
$stmt = $conn->prepare("SELECT * FROM clothing WHERE seller_id = ? ORDER BY clothing_id DESC");
$stmt->bind_param("i", $seller_id);
$stmt->execute();
$result = $stmt->get_result();

// Count items by status
$total_items = 0;
$pending_count = 0;
$approved_count = 0;
$sold_count = 0;

$temp_result = $conn->prepare("SELECT status, COUNT(*) as count FROM clothing WHERE seller_id = ? GROUP BY status");
$temp_result->bind_param("i", $seller_id);
$temp_result->execute();
$temp_data = $temp_result->get_result();
while($row = $temp_data->fetch_assoc()){
    if($row['status'] == 'pending') $pending_count = $row['count'];
    if($row['status'] == 'approved') $approved_count = $row['count'];
    if($row['status'] == 'sold') $sold_count = $row['count'];
    $total_items += $row['count'];
}
$temp_result->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Items - Seller Dashboard</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/styles/style.css">
</head>
<body>

<div class="container">
    <div class="header-section">
        <h2>My Items</h2>
        <div class="header-actions">
            <a href="<?php echo BASE_URL; ?>/seller/upload_item.php" class="btn">📤 Upload Item</a>
            <a href="<?php echo BASE_URL; ?>/seller/dashboard.php" class="btn">📊 Dashboard</a>
            <a href="<?php echo BASE_URL; ?>/buyer/marketplace.php" class="btn">🛒 Marketplace</a>
            <a href="<?php echo BASE_URL; ?>/messages.php" class="btn">💬 Messages</a>
            <a href="<?php echo BASE_URL; ?>/logout.php" class="btn">🚪 Logout</a>
        </div>
    </div>

    <!-- Welcome Message -->
    <div class="welcome-message-small">
        <p>Welcome back, <strong><?php echo htmlspecialchars($username); ?></strong>! Here are all your listed items.</p>
    </div>

    <!-- Stats Summary -->
    <div class="stats-summary">
        <div class="stat-item">
            <span class="stat-label">Total Items:</span>
            <span class="stat-number"><?php echo $total_items; ?></span>
        </div>
        <div class="stat-item pending">
            <span class="stat-label">Pending:</span>
            <span class="stat-number"><?php echo $pending_count; ?></span>
        </div>
        <div class="stat-item approved">
            <span class="stat-label">Approved:</span>
            <span class="stat-number"><?php echo $approved_count; ?></span>
        </div>
        <div class="stat-item sold">
            <span class="stat-label">Sold:</span>
            <span class="stat-number"><?php echo $sold_count; ?></span>
        </div>
    </div>

    <?php if(isset($_GET['success']) && $_GET['success'] == 'deleted'): ?>
        <div class="alert alert-success">✅ Item deleted successfully!</div>
    <?php endif; ?>

    <?php if(isset($_GET['success']) && $_GET['success'] == 'updated'): ?>
        <div class="alert alert-success">✅ Item updated successfully!</div>
    <?php endif; ?>

    <?php if(isset($_GET['error']) && $_GET['error'] == 'delete_failed'): ?>
        <div class="alert alert-error">❌ Failed to delete item. Please try again.</div>
    <?php endif; ?>

    <?php if(mysqli_num_rows($result) == 0): ?>
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <p>You haven't uploaded any items yet.</p>
            <p><a href="<?php echo BASE_URL; ?>/seller/upload_item.php" class="btn btn-primary">📤 Upload Your First Item</a></p>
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
                        <p class="item-description"><?php echo htmlspecialchars(substr($row['description'], 0, 80)); ?>...</p>
                        <p class="item-price">R<?php echo number_format($row['price'], 2); ?></p>
                        <p class="item-status">
                            Status: 
                            <span class="status-badge <?php echo $row['status']; ?>">
                                <?php 
                                    $status = $row['status'];
                                    if($status == 'pending') echo '⏳ Pending';
                                    elseif($status == 'approved') echo '✅ Approved';
                                    elseif($status == 'rejected') echo '❌ Rejected';
                                    elseif($status == 'sold') echo '💰 Sold';
                                    else echo ucfirst($status);
                                ?>
                            </span>
                        </p>
                        <div class="item-actions">
                            <?php if($row['status'] != 'sold'): ?>
                                <a href="<?php echo BASE_URL; ?>/seller/edit_item.php?id=<?php echo $row['clothing_id']; ?>" class="btn-small">✏️ Edit</a>
                            <?php endif; ?>
                            <a href="<?php echo BASE_URL; ?>/seller/delete_item.php?id=<?php echo $row['clothing_id']; ?>" class="btn-small btn-danger" onclick="return confirm('Are you sure you want to delete this item? This action cannot be undone.')">🗑️ Delete</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>

<?php
$stmt->close();
?>