<?php
session_start();
include_once "../config.php";

// Check if admin is logged in (using admin session, not regular user)
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true){
    header("Location: ../admin_login.php");
    exit();
}

// Get all transactions with order and user details
$stmt = $conn->prepare("
    SELECT t.*, 
           o.buyer_id, 
           o.order_date,
           o.status as order_status,
           u.username as buyer_name,
           u.email as buyer_email
    FROM transactions t
    JOIN orders o ON t.order_id = o.order_id
    JOIN users u ON o.buyer_id = u.user_id
    ORDER BY t.transaction_date DESC
");
$stmt->execute();
$result = $stmt->get_result();

// Calculate totals
$total_sales = 0;
$total_transactions = 0;
$pending_total = 0;
$completed_total = 0;

$transactions = [];
while($row = mysqli_fetch_assoc($result)){
    $transactions[] = $row;
    $total_sales += $row['amount'];
    $total_transactions++;
    
    if($row['payment_status'] == 'completed'){
        $completed_total += $row['amount'];
    } elseif($row['payment_status'] == 'pending'){
        $pending_total += $row['amount'];
    }
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Transactions</title>
    <link rel="stylesheet" href="../styles/style.css">
</head>
<body>

<div class="container">
    <div class="header-section">
        <h2>💰 Transaction Management</h2>
        <div class="header-actions">
            <a href="../admin_dashboard.php" class="btn">📊 Dashboard</a>
            <a href="approve_items.php" class="btn">📦 Approve Items</a>
            <a href="../admin_manage_users.php" class="btn">👥 Manage Users</a>
            <a href="../logout.php" class="btn">🚪 Logout</a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">📊</div>
            <div class="stat-title">Total Transactions</div>
            <div class="stat-value"><?php echo $total_transactions; ?></div>
        </div>
        <div class="stat-card sales">
            <div class="stat-icon">💰</div>
            <div class="stat-title">Total Sales</div>
            <div class="stat-value">R<?php echo number_format($total_sales, 2); ?></div>
        </div>
        <div class="stat-card completed">
            <div class="stat-icon">✅</div>
            <div class="stat-title">Completed Payments</div>
            <div class="stat-value">R<?php echo number_format($completed_total, 2); ?></div>
        </div>
        <div class="stat-card pending">
            <div class="stat-icon">⏳</div>
            <div class="stat-title">Pending Payments</div>
            <div class="stat-value">R<?php echo number_format($pending_total, 2); ?></div>
        </div>
    </div>

    <?php if(count($transactions) == 0): ?>
        <div class="empty-state">
            <div class="empty-icon">📭</div>
            <p>No transactions found.</p>
            <p>When customers make purchases, they will appear here.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="transactions-table">
                <thead>
                    <tr>
                        <th>Transaction ID</th>
                        <th>Order ID</th>
                        <th>Buyer</th>
                        <th>Amount</th>
                        <th>Payment Status</th>
                        <th>Transaction Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($transactions as $row): ?>
                        <tr>
                            <td>#<?php echo $row['transaction_id']; ?></a></td>
                            <td>#<?php echo $row['order_id']; ?></a></td>
                            <td>
                                <?php echo htmlspecialchars($row['buyer_name']); ?><br>
                                <small><?php echo htmlspecialchars($row['buyer_email']); ?></small>
                            </a>
                            <td class="amount">R<?php echo number_format($row['amount'], 2); ?></td>
                            <td>
                                <span class="status-badge <?php echo $row['payment_status']; ?>">
                                    <?php echo ucfirst($row['payment_status']); ?>
                                </span>
                            </a>
                            <td><?php echo date('M d, Y H:i', strtotime($row['transaction_date'])); ?></a>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

</body>
</html>