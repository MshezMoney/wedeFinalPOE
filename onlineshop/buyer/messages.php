<?php
session_start();
include_once "../config.php";

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: " . BASE_URL . "/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

$success_message = "";
$error_message = "";

// Handle sending new message
if(isset($_POST['send'])){
    $receiver_id = intval($_POST['receiver']);
    $message = trim($_POST['message']);
    
    if(empty($receiver_id) || empty($message)){
        $error_message = "Please fill in all fields!";
    } else {
        // Check if receiver exists
        $check_stmt = $conn->prepare("SELECT user_id, role FROM users WHERE user_id = ?");
        $check_stmt->bind_param("i", $receiver_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if($check_result->num_rows == 0){
            $error_message = "Receiver not found!";
        } else {
            $receiver_data = $check_result->fetch_assoc();
            
            // Insert message using prepared statement
            $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, sent_date, is_read) VALUES (?, ?, ?, NOW(), 0)");
            $stmt->bind_param("iis", $user_id, $receiver_id, $message);
            
            if($stmt->execute()){
                $success_message = "Message sent successfully!";
                // Clear form
                $_POST['receiver'] = "";
                $_POST['message'] = "";
            } else {
                $error_message = "Failed to send message. Please try again.";
            }
            $stmt->close();
        }
        $check_stmt->close();
    }
}

// Handle marking message as read
if(isset($_GET['mark_read']) && !empty($_GET['mark_read'])){
    $message_id = intval($_GET['mark_read']);
    $update_stmt = $conn->prepare("UPDATE messages SET is_read = 1 WHERE message_id = ? AND receiver_id = ?");
    $update_stmt->bind_param("ii", $message_id, $user_id);
    $update_stmt->execute();
    $update_stmt->close();
}

// Get received messages
$received_stmt = $conn->prepare("
    SELECT m.*, u.username as sender_name, u.role as sender_role 
    FROM messages m 
    JOIN users u ON m.sender_id = u.user_id 
    WHERE m.receiver_id = ? 
    ORDER BY m.sent_date DESC
");
$received_stmt->bind_param("i", $user_id);
$received_stmt->execute();
$received_messages = $received_stmt->get_result();

// Get sent messages
$sent_stmt = $conn->prepare("
    SELECT m.*, u.username as receiver_name, u.role as receiver_role 
    FROM messages m 
    JOIN users u ON m.receiver_id = u.user_id 
    WHERE m.sender_id = ? 
    ORDER BY m.sent_date DESC
");
$sent_stmt->bind_param("i", $user_id);
$sent_stmt->execute();
$sent_messages = $sent_stmt->get_result();

// Get unread count
$unread_stmt = $conn->prepare("SELECT COUNT(*) as unread FROM messages WHERE receiver_id = ? AND is_read = 0");
$unread_stmt->bind_param("i", $user_id);
$unread_stmt->execute();
$unread_result = $unread_stmt->get_result();
$unread_count = $unread_result->fetch_assoc()['unread'];
$unread_stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Messages - Pastimes</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/styles/style.css">
</head>
<body>

<div class="container">
    <div class="header-section">
        <h2>Messages 
            <?php if($unread_count > 0): ?>
                <span class="unread-badge"><?php echo $unread_count; ?> new</span>
            <?php endif; ?>
        </h2>
        <div class="header-actions">
            <a href="<?php echo BASE_URL; ?>/dashboard.php" class="btn">Back to Dashboard</a>
            <?php if($user_role == 'buyer'): ?>
                <a href="<?php echo BASE_URL; ?>/buyer/marketplace.php" class="btn">Marketplace</a>
            <?php elseif($user_role == 'seller'): ?>
                <a href="<?php echo BASE_URL; ?>/seller/my_items.php" class="btn">My Items</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if($error_message): ?>
        <div class="alert alert-error"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <div class="messages-layout">
        <!-- Send Message Form -->
        <div class="send-message-section">
            <h3>Send New Message</h3>
            <form method="POST" class="message-form">
                <div class="form-group">
                    <label for="receiver">Receiver User ID</label>
                    <input type="number" id="receiver" name="receiver" placeholder="Enter User ID" value="<?php echo isset($_POST['receiver']) ? htmlspecialchars($_POST['receiver']) : ''; ?>" required>
                    <small>Tip: You can find user ID from their items or profile</small>
                </div>

                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="4" placeholder="Type your message here..." required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                </div>

                <button type="submit" name="send" class="btn btn-primary">Send Message</button>
            </form>
        </div>

        <!-- Received Messages -->
        <div class="messages-section">
            <h3>Received Messages <?php if($unread_count > 0): ?><span class="unread-badge"><?php echo $unread_count; ?> unread</span><?php endif; ?></h3>
            <?php if(mysqli_num_rows($received_messages) == 0): ?>
                <p class="no-messages">No messages received yet.</p>
            <?php else: ?>
                <?php while($msg = mysqli_fetch_assoc($received_messages)): ?>
                    <div class="message-card <?php echo $msg['is_read'] == 0 ? 'unread' : 'read'; ?>" id="message-<?php echo $msg['message_id']; ?>">
                        <div class="message-header">
                            <strong>From: <?php echo htmlspecialchars($msg['sender_name']); ?></strong>
                            <span class="message-role <?php echo $msg['sender_role']; ?>"><?php echo ucfirst($msg['sender_role']); ?></span>
                            <span class="message-date"><?php echo date('M d, Y H:i', strtotime($msg['sent_date'])); ?></span>
                        </div>
                        <div class="message-body">
                            <p><?php echo nl2br(htmlspecialchars($msg['message'])); ?></p>
                        </div>
                        <?php if($msg['is_read'] == 0): ?>
                            <div class="message-actions">
                                <a href="?mark_read=<?php echo $msg['message_id']; ?>" class="btn-small">Mark as Read</a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>

        <!-- Sent Messages -->
        <div class="messages-section">
            <h3>Sent Messages</h3>
            <?php if(mysqli_num_rows($sent_messages) == 0): ?>
                <p class="no-messages">No messages sent yet.</p>
            <?php else: ?>
                <?php while($msg = mysqli_fetch_assoc($sent_messages)): ?>
                    <div class="message-card sent">
                        <div class="message-header">
                            <strong>To: <?php echo htmlspecialchars($msg['receiver_name']); ?></strong>
                            <span class="message-role <?php echo $msg['receiver_role']; ?>"><?php echo ucfirst($msg['receiver_role']); ?></span>
                            <span class="message-date"><?php echo date('M d, Y H:i', strtotime($msg['sent_date'])); ?></span>
                        </div>
                        <div class="message-body">
                            <p><?php echo nl2br(htmlspecialchars($msg['message'])); ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>

<?php
$received_stmt->close();
$sent_stmt->close();
?>