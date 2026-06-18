<?php
session_start();
include_once "../config.php";

// Check if admin is logged in (using ADMIN session, not regular user)
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true){
    header("Location: ../admin_login.php");
    exit();
}

// Get pending items
$stmt = $conn->prepare("
    SELECT c.*, u.username as seller_name, u.email as seller_email 
    FROM clothing c 
    JOIN users u ON c.seller_id = u.user_id 
    WHERE c.status = 'pending' 
    ORDER BY c.clothing_id DESC
");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Approve Items</title>
    <link rel="stylesheet" href="../styles/style.css">
</head>
<body>

<div class="container">
    <div class="header-section">
        <h2>📦 Pending Items for Approval</h2>
        <div class="header-actions">
            <a href="../admin_dashboard.php" class="btn">📊 Dashboard</a>
            <a href="transactions.php" class="btn">💰 Transactions</a>
            <a href="../admin_manage_users.php" class="btn">👥 Manage Users</a>
            <a href="../logout.php" class="btn">🚪 Logout</a>
        </div>
    </div>

    <?php if(isset($_GET['approved']) && $_GET['approved'] == 'true'): ?>
        <div class="alert alert-success">✅ Item approved successfully!</div>
    <?php endif; ?>

    <?php if(isset($_GET['error']) && $_GET['error'] == 'approval_failed'): ?>
        <div class="alert alert-error">❌ Failed to approve item.</div>
    <?php endif; ?>

    <?php if(mysqli_num_rows($result) == 0): ?>
        <div class="empty-state">
            <div class="empty-icon">✅</div>
            <p>No pending items for approval.</p>
            <p>All items have been processed.</p>
        </div>
    <?php else: ?>
        <div class="items-list">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="approval-card">
                    <div class="item-header">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <span class="price-tag">R<?php echo number_format($row['price'], 2); ?></span>
                    </div>
                    
                    <div class="item-details">
                        <div class="detail-row">
                            <strong>Description:</strong>
                            <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                        </div>
                        
                        <div class="detail-row">
                            <strong>Seller Information:</strong>
                            <p>Name: <?php echo htmlspecialchars($row['seller_name']); ?><br>
                            Email: <?php echo htmlspecialchars($row['seller_email']); ?></p>
                        </div>
                    </div>
                    
                    <div class="action-buttons">
                        <a href="approve.php?id=<?php echo $row['clothing_id']; ?>" class="btn-approve" onclick="return confirm('Approve this item?')">✓ Approve</a>
                        <a href="reject.php?id=<?php echo $row['clothing_id']; ?>" class="btn-reject" onclick="return confirm('Reject this item? It will be permanently deleted.')">✗ Reject</a>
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