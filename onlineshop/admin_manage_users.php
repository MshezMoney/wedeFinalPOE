<?php
session_start();
include_once "config.php";

// Check if admin is logged in
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true){
    header("Location: admin_login.php");
    exit();
}

$success_message = "";
$error_message = "";

// Handle DELETE user
if(isset($_GET['delete']) && !empty($_GET['delete'])){
    $user_id = intval($_GET['delete']);
    
    // Check if user exists before deleting
    $check_stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $check_stmt->bind_param("i", $user_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if($check_result->num_rows > 0){
        $delete_stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
        $delete_stmt->bind_param("i", $user_id);
        if($delete_stmt->execute()){
            $success_message = "User deleted successfully!";
        } else {
            $error_message = "Failed to delete user.";
        }
        $delete_stmt->close();
    }
    $check_stmt->close();
}

// Handle ADD user
if(isset($_POST['add_user'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $is_verified = isset($_POST['is_verified']) ? 1 : 0;
    
    // Check if username or email already exists
    $check_stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $check_stmt->bind_param("ss", $username, $email);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if($check_result->num_rows > 0){
        $error_message = "Username or email already exists!";
    } else {
        $insert_stmt = $conn->prepare("INSERT INTO users (username, email, password, role, is_verified, verification_status) VALUES (?, ?, ?, ?, ?, 'approved')");
        $insert_stmt->bind_param("ssssi", $username, $email, $password, $role, $is_verified);
        if($insert_stmt->execute()){
            $success_message = "User added successfully!";
        } else {
            $error_message = "Failed to add user: " . $conn->error;
        }
        $insert_stmt->close();
    }
    $check_stmt->close();
}

// Handle EDIT user
if(isset($_POST['edit_user'])){
    $user_id = intval($_POST['user_id']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $is_verified = isset($_POST['is_verified']) ? 1 : 0;
    
    $update_stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, role = ?, is_verified = ? WHERE user_id = ?");
    $update_stmt->bind_param("sssii", $username, $email, $role, $is_verified, $user_id);
    
    if($update_stmt->execute()){
        $success_message = "User updated successfully!";
    } else {
        $error_message = "Failed to update user: " . $conn->error;
    }
    $update_stmt->close();
}

// Get user to edit (for the edit form)
$edit_user = null;
if(isset($_GET['edit']) && !empty($_GET['edit'])){
    $edit_id = intval($_GET['edit']);
    $edit_stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $edit_stmt->bind_param("i", $edit_id);
    $edit_stmt->execute();
    $edit_result = $edit_stmt->get_result();
    if($edit_result->num_rows > 0){
        $edit_user = $edit_result->fetch_assoc();
    }
    $edit_stmt->close();
}

// Get all users - FIXED: Check if query succeeds
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY user_id DESC");

// Check if query failed
if(!$result){
    $error_message = "Database error: " . mysqli_error($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - Admin</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>

<div class="container">
    <div class="header-section">
        <h2>Manage Users</h2>
        <div class="header-actions">
            <a href="admin_dashboard.php" class="btn">Dashboard</a>
            <a href="admin_verify_users.php" class="btn">Verify Users</a>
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

    <!-- Add/Edit User Form -->
    <div class="form-section">
        <h3><?php echo $edit_user ? 'Edit User' : 'Add New User'; ?></h3>
        <form method="POST" class="user-form">
            <?php if($edit_user): ?>
                <input type="hidden" name="user_id" value="<?php echo $edit_user['user_id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="<?php echo $edit_user ? htmlspecialchars($edit_user['username']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo $edit_user ? htmlspecialchars($edit_user['email']) : ''; ?>" required>
            </div>
            
            <?php if(!$edit_user): ?>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
            <?php endif; ?>
            
            <div class="form-group">
                <label>Role</label>
                <select name="role" required>
                    <option value="buyer" <?php echo ($edit_user && $edit_user['role'] == 'buyer') ? 'selected' : ''; ?>>Buyer</option>
                    <option value="seller" <?php echo ($edit_user && $edit_user['role'] == 'seller') ? 'selected' : ''; ?>>Seller</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_verified" value="1" <?php echo ($edit_user && isset($edit_user['is_verified']) && $edit_user['is_verified'] == 1) ? 'checked' : ''; ?>>
                    Verified User
                </label>
            </div>
            
            <button type="submit" name="<?php echo $edit_user ? 'edit_user' : 'add_user'; ?>" class="btn btn-primary">
                <?php echo $edit_user ? 'Update User' : 'Add User'; ?>
            </button>
            
            <?php if($edit_user): ?>
                <a href="admin_manage_users.php" class="btn">Cancel</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Users List Table -->
    <div class="table-section">
        <h3>All Users</h3>
        <div class="table-responsive">
            <?php if($result && mysqli_num_rows($result) > 0): ?>
                <table class="users-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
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
                                    <?php if(isset($row['is_verified']) && $row['is_verified'] == 1): ?>
                                        <span class="status-badge verified">✓ Verified</span>
                                    <?php else: ?>
                                        <span class="status-badge unverified">⏳ Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="admin_manage_users.php?edit=<?php echo $row['user_id']; ?>" class="btn-small">Edit</a>
                                    <a href="admin_manage_users.php?delete=<?php echo $row['user_id']; ?>" class="btn-small btn-danger" onclick="return confirm('Delete this user?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info">No users found in the database.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>