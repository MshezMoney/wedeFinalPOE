<?php
session_start();
include_once "config.php";

$error_message = "";

if(isset($_POST['admin_login'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    
    // Check in tblAdmin table
    $stmt = $conn->prepare("SELECT * FROM tblAdmin WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows == 1){
        $admin = $result->fetch_assoc();
        
        if(password_verify($password, $admin['password'])){
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_logged_in'] = true;
            
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error_message = "Invalid administrative password!";
        }
    } else {
        $error_message = "Administrator account not found!";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - Pastimes</title>
    <link rel="stylesheet" href="styles/style.css">
    <style>
        /* 1. MOVING GRADIENT BACKGROUND (Admin Deepened Tone) */
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            /* Added a slightly deeper brown to the gradient mix for authority */
            background: linear-gradient(-45deg, #f5f0e8, #D2B48C, #8d7564, #f5f0e8);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            overflow: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* 2. ADMIN CARD (Glassmorphism with darker border) */
        .auth-container {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(15px);
            padding: 50px 40px;
            border-radius: 40px;
            box-shadow: 0 30px 60px rgba(74, 42, 18, 0.2);
            width: 100%;
            max-width: 400px;
            border: 2px solid rgba(107, 62, 27, 0.1); /* Subtle brown border */
            text-align: center;
        }

        .auth-container h2 {
            font-weight: 900;
            color: #4A2A12; /* Darker Espresso for Admin */
            margin-bottom: 5px;
            font-size: 28px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .admin-badge {
            display: inline-block;
            background: #6B3E1B;
            color: #f5f0e8;
            padding: 4px 15px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 30px;
        }

        /* 3. INPUTS & TOGGLE */
        .form-group { position: relative; text-align: left; margin-bottom: 20px; }
        
        label { 
            font-size: 11px; 
            font-weight: 800; 
            color: #6B3E1B; 
            text-transform: uppercase; 
            margin-left: 20px;
            margin-bottom: 8px;
            display: block;
        }

        input[type="text"], input[type="password"] {
            border-radius: 50px !important;
            padding: 15px 25px !important;
            border: 2px solid #f0e6d6 !important;
            background: #fff !important;
            width: 100%;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        input:focus { border-color: #6B3E1B !important; outline: none; box-shadow: 0 0 10px rgba(107, 62, 27, 0.1); }

        .password-container { position: relative; }
        
        .toggle-password {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6B3E1B;
            font-size: 10px;
            font-weight: 900;
            background: #f5f0e8;
            padding: 5px 12px;
            border-radius: 20px;
            user-select: none;
        }

        /* 4. ADMIN BUTTON */
        .btn-admin {
            border-radius: 50px !important;
            padding: 18px !important;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            background: #4A2A12; /* Darker for admin */
            color: white;
            border: none;
            width: 100%;
            margin-top: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-admin:hover { 
            background: #2D1A0B; 
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2); 
        }

        .auth-footer { margin-top: 30px; font-size: 13px; }
        .auth-footer a { color: #6B3E1B; font-weight: 800; text-decoration: none; border-bottom: 1px solid transparent; }
        .auth-footer a:hover { border-bottom: 1px solid #6B3E1B; }
        
        .alert-error { border-radius: 20px; border: none; background: rgba(231, 76, 60, 0.1); color: #c0392b; font-weight: 600; padding: 12px; margin-bottom: 20px; font-size: 14px; }
    </style>
</head>
<body>

    <div class="auth-container">
        <h2>Pastimes</h2>
        <div class="admin-badge">ADMINISTRATOR ACCESS</div>
        
        <?php if($error_message): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Staff Identifier</label>
                <input type="text" name="username" placeholder="Username or Email" required>
            </div>
            
            <div class="form-group">
                <label>Security Key</label>
                <div class="password-container">
                    <input type="password" name="password" id="adminPass" placeholder="••••••••" required>
                    <span class="toggle-password" onclick="togglePass()">VIEW</span>
                </div>
            </div>
            
            <input type="submit" name="admin_login" value="Unlock Portal" class="btn-admin">
        </form>
        
        <div class="auth-footer">
            <p><a href="login.php">Return to Public Site</a></p>
        </div>
    </div>

    <script>
        function togglePass() {
            const passField = document.getElementById('adminPass');
            const toggleBtn = document.querySelector('.toggle-password');
            if (passField.type === "password") {
                passField.type = "text";
                toggleBtn.textContent = "HIDE";
            } else {
                passField.type = "password";
                toggleBtn.textContent = "VIEW";
            }
        }
    </script>

</body>
</html>