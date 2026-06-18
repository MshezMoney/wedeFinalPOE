<?php
session_start();
include_once "config.php";  // Changed from DBConn.php to config.php

// Check if admin is logged in
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true){
    header("Location: admin_login.php");
    exit();
}

$success_message = "";
$error_message = "";

// Handle verification
if(isset($_GET['action']) && isset($_GET['user_id'])){
    $user_id = intval($_GET['user_id']);
    $action = $_GET['action'];
    
    if($action == 'approve'){
        $stmt = $conn->prepare("UPDATE users SET is_verified = 1, verification_status = 'approved' WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        if($stmt->execute()){
            $success_message = "User has been approved!";
        } else {
            $error_message = "Failed to approve user.";
        }
        $stmt->close();
    } elseif($action == 'reject'){
        $stmt = $conn->prepare("UPDATE users SET is_verified = 0, verification_status = 'rejected' WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        if($stmt->execute()){
            $success_message = "User has been rejected.";
        } else {
            $error_message = "Failed to reject user.";
        }
        $stmt->close();
    }
}

// Get all unverified users - using 'users' table instead of 'tblUser'
$result = mysqli_query($conn, "SELECT * FROM users WHERE is_verified = 0 OR verification_status = 'pending' ORDER BY user_id DESC");

// Check if query failed
if(!$result){
    $error_message = "Database error: " . mysqli_error($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify Users - Admin</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>

<div class="container">
    <div class="header-section">
        <h2>Pending User Verifications</h2>
        <div class="header-actions">
            <a href="admin_dashboard.php" class="btn">Dashboard</a>
            <a href="admin_manage_users.php" class="btn">Manage Users</a>
            <a href="admin/approve_items.php" class="btn">Approve Items</a>
            <a href="logout.php" class="btn">Logout</a>
        </div>
    </div>

    <?php if($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if($error_message): ?>
        <div class="alert alert-error"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <?php if($result && mysqli_num_rows($result) == 0): ?>
        <div class="alert alert-success">No pending verifications! All users are verified.</div>
    <?php elseif($result && mysqli_num_rows($result) > 0): ?>
        <div class="table-responsive">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['user_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td>
                                <span class="role-badge <?php echo $row['role']; ?>">
                                    <?php echo ucfirst($row['role']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-badge pending">
                                    <?php 
                                        if(isset($row['verification_status']) && $row['verification_status'] == 'rejected'){
                                            echo 'Rejected';
                                        } else {
                                            echo 'Pending';
                                        }
                                    ?>
                                </span>
                            </td>
                            <td>
                                <a href="admin_verify_users.php?action=approve&user_id=<?php echo $row['user_id']; ?>" 
                                   class="btn-approve" 
                                   onclick="return confirm('Approve this user?')">✓ Approve</a>
                                <a href="admin_verify_users.php?action=reject&user_id=<?php echo $row['user_id']; ?>" 
                                   class="btn-reject" 
                                   onclick="return confirm('Reject this user?')">✗ Reject</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-error">Unable to load users. Please check database connection.</div>
    <?php endif; ?>
</div>

</body>
</html>