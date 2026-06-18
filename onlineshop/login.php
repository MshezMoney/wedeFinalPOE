<?php
session_start();
include_once "config.php";

$error_message = "";
$login_input_value = "";
$success_message = "";

if(isset($_SESSION['user_id']) && isset($_SESSION['username'])){
    $success_message = "Welcome, " . htmlspecialchars($_SESSION['username']) . "! <a href='logout.php' style='color:inherit; text-decoration:underline;'>Logout?</a>";
}

if(isset($_POST['login'])){
    $login_input = $_POST['login_input'];
    $password = $_POST['password'];
    $login_input_value = $login_input; 

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $login_input, $login_input);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['password'])){
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            $success_message = "Success! Entering the marketplace...";
            
            $redirect_url = ($row['role'] == "seller") ? "seller/dashboard.php" : (($row['role'] == "admin") ? "admin/approve_items.php" : "buyer/marketplace.php");
            header("refresh:2;url=" . $redirect_url);
        } else {
            $error_message = "Incorrect password!";
        }
    } else {
        $error_message = "User not found!";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pastimes</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/styles/style.css">

    <style>
        /* 1. MOVING GRADIENT BACKGROUND */
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(-45deg, #f5f0e8, #e6dfd3, #D2B48C, #f5f0e8);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            overflow: hidden;
            font-family: 'Segoe UI', sans-serif;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* 2. ROUNDED MODERN CARD */
        .auth-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            padding: 50px 40px;
            border-radius: 40px; /* Modern extra-round corners */
            box-shadow: 0 25px 50px rgba(107, 62, 27, 0.15);
            width: 100%;
            max-width: 420px;
            border: 1px solid rgba(255, 255, 255, 0.6);
            text-align: center;
        }

        h2 { font-weight: 900; color: #6B3E1B; margin-bottom: 10px; font-size: 32px; }
        .subtitle { color: #8d7564; margin-bottom: 30px; font-size: 14px; }

        /* 3. INPUTS & SHOW PASSWORD */
        .form-group { position: relative; text-align: left; margin-bottom: 20px; }
        
        label { 
            font-size: 12px; 
            font-weight: 800; 
            color: #6B3E1B; 
            text-transform: uppercase; 
            margin-left: 15px;
            margin-bottom: 5px;
        }

        input[type="text"], input[type="password"] {
            border-radius: 50px !important;
            padding: 16px 25px !important;
            border: 2px solid #f0e6d6 !important;
            background: #fff !important;
            transition: all 0.3s ease;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        input:focus { border-color: #D2B48C !important; outline: none; }

        .password-container { 
            position: relative; 
            display: flex;
            align-items: center;
        }

        .password-container input[type="password"] {
            padding-right: 90px !important;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            cursor: pointer;
            color: #6B3E1B;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            background: #f5f0e8;
            padding: 6px 14px;
            border-radius: 20px;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .toggle-password:hover {
            background: #e6ddd1;
        }

        /* 4. BUTTONS */
        .btn-primary {
            border-radius: 50px !important;
            padding: 18px !important;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: #6B3E1B;
            border: none;
            width: 100%;
            margin-top: 10px;
            transition: all 0.3s;
        }

        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(107, 62, 27, 0.2); }

        /* 5. SOCIAL LOGINS */
        .social-divider {
            margin: 30px 0;
            display: flex;
            align-items: center;
            text-align: center;
            color: #d2b48c;
            font-size: 12px;
            font-weight: 700;
        }
        .social-divider::before, .social-divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #f0e6d6;
        }
        .social-divider:not(:empty)::before { margin-right: .5em; }
        .social-divider:not(:empty)::after { margin-left: .5em; }

        .social-buttons { display: flex; gap: 15px; justify-content: center; }
        .social-btn {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            border-radius: 50px;
            border: 2px solid #f0e6d6;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 700;
            font-size: 13px;
            color: #6B3E1B;
            text-decoration: none;
        }
        .social-btn:hover { background: #fdfaf6; border-color: #D2B48C; }
        .social-btn img { width: 18px; margin-right: 8px; }

        .auth-footer { margin-top: 30px; font-size: 14px; }
        .auth-footer a { color: #6B3E1B; font-weight: 800; }
    </style>
</head>
<body>

    <div class="auth-container">
        <h2>Pastimes</h2>
        <p class="subtitle">Enter your details to continue</p>
        
        <?php if($error_message): ?>
            <div class="alert alert-error" style="border-radius: 20px; margin-bottom: 20px;"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Username or Email</label>
                <input type="text" name="login_input" placeholder="e.g. coffee_collector" 
                       value="<?php echo htmlspecialchars($login_input_value); ?>" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="password-container">
                    <input type="password" name="password" id="passwordField" placeholder="••••••••" required>
                    <span class="toggle-password" onclick="togglePass()">SHOW</span>
                </div>
            </div>

            <input type="submit" name="login" value="Sign Into My Account" class="btn btn-primary">
        </form>

        <div class="social-divider">OR CONTINUE WITH</div>

        <div class="social-buttons">
            <a href="social_auth.php?provider=google" class="social-btn">
                Google
            </a>
            <a href="social_auth.php?provider=facebook" class="social-btn">
                Facebook
            </a>
        </div>
        
        <div class="auth-footer">
            <p>New to Pastimes? <a href="register.php">Create Account</a></p>
            <p style="margin-top: 15px; font-size: 12px; opacity: 0.7;">Staff? <a href="admin_login.php">Admin Portal</a></p>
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