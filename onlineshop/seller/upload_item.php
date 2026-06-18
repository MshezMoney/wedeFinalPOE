<?php
session_start();
include_once "../config.php";

// Check if user is logged in and is a seller
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller'){
    header("Location: " . BASE_URL . "/login.php");
    exit();
}

$username = $_SESSION['username'];
$success_message = "";
$error_message = "";

// Create uploads directory if it doesn't exist
$upload_dir = $_SERVER['DOCUMENT_ROOT'] . "/onlineshop/uploads/";
if(!file_exists($upload_dir)){
    mkdir($upload_dir, 0777, true);
}

// Preserve form values for sticky form
$title_value = "";
$description_value = "";
$price_value = "";

if(isset($_POST['upload'])){

    // Sanitize and validate inputs
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $seller_id = $_SESSION['user_id'];
    
    // Save values for sticky form
    $title_value = $title;
    $description_value = $description;
    $price_value = $price;
    
    // Handle image upload
    $image_name = "";
    $image_uploaded = false;
    $destination = "";
    
    if(isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0){
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['product_image']['name'];
        $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $file_size = $_FILES['product_image']['size'];
        $file_tmp = $_FILES['product_image']['tmp_name'];
        
        // Validate file extension
        if(!in_array($file_ext, $allowed)){
            $error_message = "Only JPG, JPEG, PNG, GIF, and WEBP images are allowed!";
        }
        // Validate file size (max 5MB)
        elseif($file_size > 5 * 1024 * 1024){
            $error_message = "Image size must be less than 5MB!";
        }
        else {
            // Generate unique filename
            $image_name = time() . "_" . uniqid() . "." . $file_ext;
            $destination = $upload_dir . $image_name;
            
            if(move_uploaded_file($file_tmp, $destination)){
                $image_uploaded = true;
            } else {
                $error_message = "Failed to upload image. Please try again.";
            }
        }
    }
    
    // Validate inputs
    if(empty($title) || empty($description) || empty($price)){
        $error_message = "Please fill in all fields!";
    } elseif($price <= 0){
        $error_message = "Price must be greater than 0!";
    } elseif(!$image_uploaded && empty($error_message)){
        $error_message = "Please select an image to upload!";
    }
    
    // If no errors, insert into database
    if(empty($error_message)){
        // Use prepared statement with image column
        $stmt = $conn->prepare("INSERT INTO clothing (title, description, price, seller_id, status, image) VALUES (?, ?, ?, ?, 'pending', ?)");
        $stmt->bind_param("ssdis", $title, $description, $price, $seller_id, $image_name);
        
        if($stmt->execute()){
            $success_message = "✅ Item uploaded successfully! Waiting for admin approval.";
            
            // Clear form after successful upload
            $title_value = "";
            $description_value = "";
            $price_value = "";
            $image_name = "";
        } else {
            $error_message = "Upload failed: " . $conn->error;
            // Delete uploaded image if database insert fails
            if($image_uploaded && file_exists($destination)){
                unlink($destination);
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Item - Seller Dashboard</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/styles/style.css">
</head>
<body>

<div class="container">
    <div class="header-section">
        <h2>📤 Upload New Item</h2>
        <div class="header-actions">
            <a href="<?php echo BASE_URL; ?>/seller/my_items.php" class="btn">📋 My Items</a>
            <a href="<?php echo BASE_URL; ?>/seller/dashboard.php" class="btn">📊 Dashboard</a>
            <a href="<?php echo BASE_URL; ?>/buyer/marketplace.php" class="btn">🛒 Marketplace</a>
            <a href="<?php echo BASE_URL; ?>/messages.php" class="btn">💬 Messages</a>
            <a href="<?php echo BASE_URL; ?>/logout.php" class="btn">🚪 Logout</a>
        </div>
    </div>

    <!-- Welcome Message -->
    <div class="welcome-message-small">
        <p>Welcome back, <strong><?php echo htmlspecialchars($username); ?></strong>! Fill in the details below to list a new product.</p>
    </div>

    <?php if($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if($error_message): ?>
        <div class="alert alert-error"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form method="POST" class="upload-form" enctype="multipart/form-data">
        <div class="form-group">
            <label for="title">📝 Product Title</label>
            <input type="text" id="title" name="title" placeholder="e.g., Blue Cotton T-Shirt" 
                   value="<?php echo htmlspecialchars($title_value); ?>" required>
        </div>

        <div class="form-group">
            <label for="description">📄 Description</label>
            <textarea id="description" name="description" rows="5" 
                      placeholder="Describe your product in detail..."><?php echo htmlspecialchars($description_value); ?></textarea>
        </div>

        <div class="form-group">
            <label for="price">💰 Price (R)</label>
            <input type="number" id="price" name="price" step="0.01" min="0.01" 
                   placeholder="0.00" value="<?php echo $price_value; ?>" required>
        </div>

        <div class="form-group">
            <label for="product_image">🖼️ Product Image</label>
            <input type="file" id="product_image" name="product_image" 
                   accept="image/jpeg,image/png,image/gif,image/webp" 
                   onchange="previewImage()" required>
            <small>✅ Allowed formats: JPG, JPEG, PNG, GIF, WEBP. Max size: 5MB</small>
            
            <!-- Image Preview -->
            <div id="image_preview" class="image-preview" style="display: none;">
                <img id="preview_img" src="#" alt="Preview">
                <button type="button" class="remove-preview" onclick="clearPreview()">✖ Remove</button>
            </div>
        </div>

        <div class="form-group">
            <button type="submit" name="upload" class="btn btn-primary">📤 Upload Item</button>
            <a href="<?php echo BASE_URL; ?>/seller/my_items.php" class="btn">Cancel</a>
        </div>
    </form>
    
    <!-- Info Box -->
    <div class="info-box">
        <h4>💡 Selling Tips:</h4>
        <ul>
            <li>Use clear, high-quality images of your product</li>
            <li>Write detailed descriptions including size, color, condition</li>
            <li>Set competitive prices based on market value</li>
            <li>Items will be reviewed by admin before appearing in marketplace</li>
            <li>You'll be notified once your item is approved</li>
        </ul>
    </div>
</div>

<script>
function previewImage() {
    const file = document.getElementById('product_image').files[0];
    const preview = document.getElementById('image_preview');
    const img = document.getElementById('preview_img');
    const reader = new FileReader();
    
    reader.onloadend = function() {
        img.src = reader.result;
        preview.style.display = 'block';
    }
    
    if (file) {
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
        img.src = '#';
    }
}

function clearPreview() {
    document.getElementById('product_image').value = '';
    document.getElementById('image_preview').style.display = 'none';
    document.getElementById('preview_img').src = '#';
}
</script>

</body>
</html>