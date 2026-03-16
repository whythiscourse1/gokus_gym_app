<?php
session_start();
include 'db.php'; 

// If already logged in, redirect based on role
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'Admin') {
        header("Location: index.php");
    } else {
        header("Location: member_index.php");
    }
    exit();
}

if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    // 1. Check for Hardcoded Admin
    if ($user == "admin" && $pass == "goku123") {
        $_SESSION['admin'] = true;
        $_SESSION['role'] = 'Admin';
        header("Location: index.php"); 
        exit();
    } 
    
    // 2. Check Database for Members
    $query = "SELECT * FROM members WHERE username = '$user'";
    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($pass, $row['password'])) {
            if ($row['status'] == 'Active') {
                $_SESSION['member_id'] = $row['id']; 
                $_SESSION['role'] = 'Member';
                header("Location: member_index.php"); 
                exit();
            } else {
                $error = "Access Denied: Your account is still PENDING approval.";
            }
        } else {
            $error = "Access Denied: Invalid credentials!";
        }
    } else {
        $error = "Access Denied: Power level too low!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Goku's Gym</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <style>
        :root {
            --main-color: #ff8c00; 
            --bg-body: #f8f9fa;
        }

        .login-page-wrapper { display: flex; height: 100vh; width: 100vw; background: var(--bg-body); }
        
        .login-side { 
            flex: 1; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            padding: 40px; 
            background: #ffffff; 
            z-index: 2; 
        }

        .form-container { width: 100%; max-width: 400px; }

        .input-box input { 
            width: 100%; 
            padding: 14px; 
            background: #fdfdfd; 
            border: 1px solid #ddd; 
            color: #333; 
            border-radius: 8px; 
            outline: none; 
        }

        /* Password Eye Icon Styling */
        .password-container { position: relative; width: 100%; }
        
        .toggle-password { 
            position: absolute; 
            right: 15px; 
            top: 50%; 
            transform: translateY(-50%); 
            cursor: pointer; 
            color: #888; 
        }

        /* Fixed Graphic Side: Removed White Gradient for Clarity */
        .graphic-side { 
            flex: 1.5; 
            background: url('images/cris.jpg') no-repeat; 
            background-size: cover !important; 
            background-position: center !important; 
            display: flex; 
            flex-direction: column; 
            justify-content: flex-end; 
            padding: 60px; 
            border-left: 5px solid var(--main-color); 
        }

        .login-btn {
            width: 100%; 
            padding: 16px; 
            background: var(--main-color); 
            border: none; 
            color: #fff; 
            font-weight: 900; 
            cursor: pointer; 
            border-radius: 8px; 
            text-transform: uppercase;
        }

        @media (max-width: 768px) { .graphic-side { display: none; } }
    </style> 
</head>
<body style="margin: 0; padding: 0; overflow: hidden; font-family: 'Poppins', sans-serif;">

    <div class="login-page-wrapper">
        <div class="login-side">
            <div class="form-container">
                <div class="brand-logo" style="color: var(--main-color); font-size: 1.8rem; font-weight: bold; margin-bottom: 10px;">
                    🐉 GOKU'S GYM
                </div>
                <h1 style="color: #222; margin: 0 0 10px 0; font-size: 2.5rem;">System Login</h1>
                <p style="color: #666; margin-bottom: 35px;">Enter credentials to access your portal.</p>
                
                <form method="POST">
                    <div class="input-box" style="margin-bottom: 25px;">
                        <label style="color: var(--main-color); font-weight: bold; display: block; margin-bottom: 10px;">
                            <i class="fas fa-user"></i> Username
                        </label>
                        <input type="text" name="username" required placeholder="Enter username">
                    </div>
                    
                    <div class="input-box" style="margin-bottom: 30px;">
                        <label style="color: var(--main-color); font-weight: bold; display: block; margin-bottom: 10px;">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <div class="password-container">
                            <input type="password" id="pass_input" name="password" required placeholder="••••••••">
                            <i class="fas fa-eye toggle-password" id="eye_toggle" onclick="toggleVisibility()"></i>
                        </div>
                    </div>
                    
                    <button type="submit" name="login" class="login-btn">
                        Login to System
                    </button>
                </form>

                <div class="signup-link" style="text-align: center; margin-top: 25px; color: #888;">
                    Don't have an account? <a href="signup.php" style="color: var(--main-color); text-decoration: none; font-weight: bold;">Sign Up Here</a>
                </div>
                
                <?php if(isset($error)): ?>
                    <div style="color: #d63031; margin-top: 25px; text-align: center; background: #fff5f5; padding: 12px; border-radius: 8px; border: 1px solid #fab1a0;">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="graphic-side">
            <h2 style="color: #fff; font-size: 4.5rem; letter-spacing: 5px; margin: 0; font-weight: 900; line-height: 0.9; text-shadow: 2px 2px 10px rgba(0,0,0,0.5);">
                TRAIN<br><span style="color: var(--main-color);">HARDER</span>
            </h2>
            <div style="height: 5px; width: 80px; background: var(--main-color); margin: 20px 0;"></div>
            <p style="color: #fff; font-weight: bold; letter-spacing: 3px; text-transform: uppercase; font-size: 0.9rem; text-shadow: 1px 1px 5px rgba(0,0,0,0.5);">
                Membership Payment and Sale Monitoring System 
            </p>
        </div>
    </div>

    <script>
        function toggleVisibility() {
            const pField = document.getElementById("pass_input");
            const eIcon = document.getElementById("eye_toggle");
            
            if (pField.type === "password") {
                pField.type = "text";
                eIcon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                pField.type = "password";
                eIcon.classList.replace("fa-eye-slash", "fa-eye");
            }
        }
    </script>
</body>
</html>