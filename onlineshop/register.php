<?php
/**
 * File: register.php
 * Purpose: Handles new user registration with modern reactive styling
 */

include_once "config.php";

$error_message = "";
$success_message = "";
$username_value = "";
$email_value = "";

if(isset($_POST['register'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    
    $username_value = $username;
    $email_value = $email;
    
    if($role == 'admin'){
        $error_message = "Invalid role selection!";
    } else {
        $check_stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $check_stmt->bind_param("ss", $username, $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if(mysqli_num_rows($check_result) > 0){
            $error_message = "Username or email already exists!";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, is_verified, verification_status) VALUES (?, ?, ?, ?, 0, 'pending')");
            $stmt->bind_param("ssss", $username, $email, $password, $role);
            
            if($stmt->execute()){
                $success_message = "Registration successful! Account pending verification.";
                $username_value = "";
                $email_value = "";
            } else {
                $error_message = "Registration failed: " . $conn->error;
            }
            $stmt->close();
        }
        $check_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Pastimes</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/styles/style.css">
    <style>
        /* 1. MOVING GRADIENT BACKGROUND (Matches Login) */
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(-45deg, #f5f0e8, #e6dfd3, #D2B48C, #f5f0e8);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* 2. ROUNDED MODERN CARD (Glassmorphism) */
        .auth-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            padding: 40px;
            border-radius: 40px;
            box-shadow: 0 25px 50px rgba(107, 62, 27, 0.15);
            width: 100%;
            max-width: 450px;
            border: 1px solid rgba(255, 255, 255, 0.6);
            text-align: center;
        }

        h2 { font-weight: 900; color: #6B3E1B; margin-bottom: 30px; font-size: 28px; }

        /* 3. INPUTS & SELECTS */
        .form-group { position: relative; text-align: left; margin-bottom: 18px; }
        
        label { 
            font-size: 11px; 
            font-weight: 800; 
            color: #6B3E1B; 
            text-transform: uppercase; 
            margin-left: 18px;
            margin-bottom: 6px;
            display: block;
        }

        input[type="text"], input[type="email"], input[type="password"], select {
            border-radius: 50px !important;
            padding: 14px 22px !important;
            border: 2px solid #f0e6d6 !important;
            background: #fff !important;
            width: 100%;
            box-sizing: border-box;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        input:focus, select:focus { border-color: #D2B48C !important; outline: none; }

        /* Password Toggle */
        .password-container { position: relative; }
        .toggle-password {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6B3E1B;
            font-size: 10px;
            font-weight: 800;
            background: #f5f0e8;
            padding: 4px 10px;
            border-radius: 20px;
        }

        /* 4. BUTTONS */
        .btn-primary {
            border-radius: 50px !important;
            padding: 16px !important;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: #6B3E1B;
            border: none;
            width: 100%;
            margin-top: 15px;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(107, 62, 27, 0.2); background: #4a2a12; }

        .auth-footer { margin-top: 25px; font-size: 14px; color: #8d7564; }
        .auth-footer a { color: #6B3E1B; font-weight: 800; text-decoration: none; }
        
        .alert { border-radius: 20px; padding: 12px; margin-bottom: 20px; font-size: 14px; font-weight: 600; }
    </style>
</head>
<body>

<div class="auth-container">
    <h2>Join Pastimes</h2>

    <?php if($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if($error_message): ?>
        <div class="alert alert-error"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Pick a unique username" value="<?php echo htmlspecialchars($username_value); ?>" required>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="email@example.com" value="<?php echo htmlspecialchars($email_value); ?>" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="password-container">
                <input type="password" name="password" id="passwordField" placeholder="Min. 8 characters" required>
                <span class="toggle-password" onclick="togglePass()">SHOW</span>
            </div>
        </div>

        <div class="form-group">
            <label>Account Type</label>
            <select name="role" required>
                <option value="buyer">Buyer - I want to shop</option>
                <option value="seller">Seller - I want to sell items</option>
            </select>
        </div>

        <input type="submit" name="register" value="Create Account" class="btn-primary">
    </form>

    <div class="auth-footer">
        <p>Already a member? <a href="<?php echo BASE_URL; ?>/login.php">Login here</a></p>
    </div>
</div>

<script>
    function togglePass() {
        const passField = document.getElementById('passwordField');
        const toggleBtn = document.querySelector('.toggle-password');
        if (passField.type === "password") {
            passField.type = "text";
            toggleBtn.textContent = "HIDE";
        } else {
            passField.type = "password";
            toggleBtn.textContent = "SHOW";
        }
    }
</script>

</body>
</html>