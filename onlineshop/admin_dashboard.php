<?php
session_start();
include_once "config.php";

// Check if admin is logged in
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true){
    header("Location: admin_login.php");
    exit();
}

$admin_name = $_SESSION['admin_username'];

/** 
 * DATA CALCULATIONS
 * Placing these at the top prevents the "Undefined variable" errors 
 * seen in image_66d679.png and image_66d33b.png
 */

// 1. User Stats
$pending_users = 0;
$res_pending = mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE is_verified = 0 OR verification_status = 'pending'");
if($res_pending) { $row = mysqli_fetch_assoc($res_pending); $pending_users = $row['count']; }

$total_users = 0;
$res_total = mysqli_query($conn, "SELECT COUNT(*) as count FROM users");
if($res_total) { $row = mysqli_fetch_assoc($res_total); $total_users = $row['count']; }

$buyers_count = 0;
$res_buyers = mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'buyer'");
if($res_buyers) { $row = mysqli_fetch_assoc($res_buyers); $buyers_count = $row['count']; }

$sellers_count = 0;
$res_sellers = mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'seller'");
if($res_sellers) { $row = mysqli_fetch_assoc($res_sellers); $sellers_count = $row['count']; }

// 2. Product Stats
$total_items = 0; $pending_items = 0; $approved_items = 0; $sold_items = 0;
$res_items = mysqli_query($conn, "SELECT status, COUNT(*) as count FROM clothing GROUP BY status");
if($res_items){
    while($row = mysqli_fetch_assoc($res_items)){
        if($row['status'] == 'pending') $pending_items = $row['count'];
        if($row['status'] == 'approved') $approved_items = $row['count'];
        if($row['status'] == 'sold') $sold_items = $row['count'];
    }
}
$total_items = $pending_items + $approved_items + $sold_items;

// 3. Financial Stats (Strictly Rands)
$total_sales = 0;
$res_sales = mysqli_query($conn, "SELECT SUM(total_price) as total FROM orders");
if($res_sales) { $row = mysqli_fetch_assoc($res_sales); $total_sales = $row['total'] ?? 0; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pastimes</title>
    <style>
        /* CSS Styling - Matches previous aesthetic */
        body {
            margin: 0; min-height: 100vh;
            background: linear-gradient(-45deg, #f5f0e8, #e6dfd3, #D2B48C, #f5f0e8);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            font-family: 'Segoe UI', sans-serif;
            color: #4A2A12; padding: 20px;
        }
        @keyframes gradientBG { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        
        .container {
            max-width: 1100px; margin: 0 auto;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px); border-radius: 40px;
            padding: 40px; border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 20px 50px rgba(107, 62, 27, 0.1);
        }

        .header-section { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .btn-pill { padding: 12px 24px; border-radius: 50px; background: #fff; color: #6B3E1B; text-decoration: none; font-weight: 700; font-size: 13px; border: 2px solid #f0e6d6; transition: 0.3s; display: inline-flex; align-items: center; }
        .btn-pill:hover { border-color: #D2B48C; transform: translateY(-2px); }
        .btn-logout { background: #6B3E1B; color: #fff; border: none; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; }
        .stat-value { font-size: 28px; font-weight: 900; color: #6B3E1B; }
        .stat-title { font-size: 12px; font-weight: 700; color: #8d7564; text-transform: uppercase; margin-bottom: 5px; }
        
        .finance-card { background: #6B3E1B !important; color: white; display: flex; flex-direction: column; justify-content: center; }
        .finance-card .stat-value, .finance-card .stat-title { color: white; }
        
        .badge { background: #e74c3c; color: white; padding: 2px 8px; border-radius: 10px; font-size: 10px; margin-left: 8px; }

        .action-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; }
        .action-card { background: #fdfaf6; padding: 20px; border-radius: 25px; text-decoration: none; color: #6B3E1B; border: 2px solid transparent; transition: 0.3s; }
        .action-card:hover { border-color: #D2B48C; background: #fff; }
        .action-card b { display: block; font-size: 16px; }
        .action-card small { color: #8d7564; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-section">
        <div>
            <h2 style="margin:0;">👑 Pastimes Admin</h2>
            <p style="margin:5px 0 0; opacity: 0.7;">Logged in as: <b><?php echo htmlspecialchars($admin_name); ?></b></p>
        </div>
        <div class="header-actions">
            <a href="logout.php" class="btn-pill btn-logout">Logout</a>
        </div>
    </div>

    <h3 style="font-size: 14px; color: #8d7564; text-transform: uppercase; margin-top: 40px;">👥 User Statistics</h3>
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-title">Total Users</div>
            <div class="stat-value"><?php echo $total_users; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-title">Buyers / Sellers</div>
            <div class="stat-value"><?php echo $buyers_count; ?> / <?php echo $sellers_count; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-title">Unverified</div>
            <div class="stat-value" style="color: #d35400;"><?php echo $pending_users; ?></div>
        </div>
    </div>

    <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 40px;">
        <div style="flex: 2; min-width: 300px;">
            <h3 style="font-size: 14px; color: #8d7564; text-transform: uppercase;">📦 Product Status</h3>
            <div class="stats-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="stat-card"><div class="stat-title">Pending Review</div><div class="stat-value"><?php echo $pending_items; ?></div></div>
                <div class="stat-card"><div class="stat-value"><?php echo $approved_items; ?></div><div class="stat-title">Live Items</div></div>
            </div>
        </div>
        <div style="flex: 1; min-width: 280px;">
            <h3 style="font-size: 14px; color: #8d7564; text-transform: uppercase;">💰 Revenue</h3>
            <div class="stat-card finance-card" style="height: 140px;">
                <div class="stat-title">Total Sales</div>
                <div class="stat-value">R <?php echo number_format($total_sales, 2); ?></div>
            </div>
        </div>
    </div>

    <h3 style="font-size: 14px; color: #8d7564; text-transform: uppercase;">⚡ Management Console</h3>
    <div class="action-grid">
        <a href="admin_verify_users.php" class="action-card">
            <b>Verify New Users</b>
            <small>Approve pending registrations <?php if($pending_users > 0): ?><span class="badge"><?php echo $pending_users; ?></span><?php endif; ?></small>
        </a>
        <a href="admin_manage_users.php" class="action-card">
            <b>Manage Users</b>
            <small>View, edit, or remove account data</small>
        </a>
        <a href="admin/approve_items.php" class="action-card">
            <b>Review Listings</b>
            <small>Quality check seller uploads <?php if($pending_items > 0): ?><span class="badge"><?php echo $pending_items; ?></span><?php endif; ?></small>
        </a>
        <a href="admin/transactions.php" class="action-card">
            <b>Transactions</b>
            <small>Audit platform-wide payments</small>
        </a>
    </div>
</div>

</body>
</html>