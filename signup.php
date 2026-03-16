<?php include 'db.php'; ?>
<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Goku's Gym | Sign Up</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;900&display=swap" rel="stylesheet">
    <style>
        :root { --main-color: #ff8c00; } /* Warrior Orange */
        
        body { 
            margin: 0; 
            background: #ffffff; 
            font-family: 'Poppins', sans-serif; 
            color: #333; 
            display: flex; 
            height: 100vh; 
            overflow: hidden;
        }

        .signup-side { 
            flex: 1; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            padding: 40px; 
            background-color: #ffffff;
            overflow-y: auto;
        }

        .form-container { 
            width: 100%; 
            max-width: 500px; 
        }

        h1 { 
            color: #000; 
            font-size: 2.5rem; 
            margin: 0;
            font-weight: 900;
        }

        .input-group { 
            margin-bottom: 15px; 
            position: relative; /* Needed for positioning the eye icon */
        }

        label { 
            color: var(--main-color); 
            font-weight: bold; 
            font-size: 0.8rem; 
            display: block; 
            margin-bottom: 5px; 
            text-transform: uppercase;
        }

        input, select { 
            width: 100%; 
            padding: 12px; 
            background: #f9f9f9; 
            border: 2px solid #eee; 
            color: #333; 
            border-radius: 8px; 
            outline: none; 
            box-sizing: border-box; 
            transition: 0.3s;
        }

        input:focus, select:focus { 
            border-color: var(--main-color); 
            background: #fff;
            box-shadow: 0 0 8px rgba(255, 140, 0, 0.2);
        }

        /* Eye Icon Styling */
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 38px; 
            cursor: pointer;
            color: #888;
            transition: 0.3s;
        }

        .toggle-password:hover {
            color: var(--main-color);
        }

        .btn-signup { 
            width: 100%; 
            padding: 15px; 
            background: var(--main-color); 
            border: none; 
            color: #fff; 
            font-weight: 900; 
            cursor: pointer; 
            border-radius: 8px; 
            text-transform: uppercase; 
            margin-top: 10px; 
            font-size: 1rem;
            transition: 0.3s;
        }

        .btn-signup:hover { 
            background: #e67e00; 
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 140, 0, 0.3);
        }

        .image-side { 
            flex: 1.2; 
            background: linear-gradient(rgba(255,255,255,0.1), rgba(255,255,255,0.2)), url('images/cris.jpg'); 
            background-size: cover; 
            background-position: center; 
            border-left: 5px solid var(--main-color); 
        }

        .name-row { display: flex; gap: 10px; }
        .flex-1 { flex: 1; }

        @media (max-width: 768px) {
            .image-side { display: none; }
            body { overflow-y: auto; }
        }
    </style>
</head>
<body>
    <div class="signup-side">
        <div class="form-container">
            <h1>Create Account</h1>
            <p style="color: #888; margin-bottom: 30px;">Enter your details to register as a new trainee.</p>
            
            <form action="signup_process.php" method="POST">
                <div class="name-row">
                    <div class="input-group flex-1">
                        <label>First Name</label>
                        <input type="text" name="first_name" placeholder="Goku" required>
                    </div>
                    <div class="input-group flex-1">
                        <label>Middle Name</label>
                        <input type="text" name="middle_name" placeholder="Son">
                    </div>
                    <div class="input-group flex-1">
                        <label>Last Name</label>
                        <input type="text" name="last_name" placeholder="Kakarot" required>
                    </div>
                </div>

                <div class="name-row">
                    <div class="input-group flex-1">
                        <label>Birthday</label>
                        <input type="date" name="dob" required>
                    </div>
                    <div class="input-group flex-1">
                        <label>Gender</label>
                        <select name="gender" required>
                            <option value="" disabled selected>Select</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>

                <div class="input-group">
                    <label>Username (App Login)</label>
                    <input type="text" name="username" placeholder="warrior_123" required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" id="passwordField" placeholder="••••••••" required>
                    <i class="fas fa-eye toggle-password" id="togglePassword"></i>
                </div>

                <div class="input-group">
                    <label>Membership Type</label>
                    <select name="membership_type" required>
                        <option value="Regular">Regular - ₱100</option>
                        <option value="Student">Student - ₱75</option>
                        <option value="Monthly">Monthly - ₱600</option>
                    </select>
                </div>

                <button type="submit" class="btn-signup">Submit Registration</button>
            </form>
            
            <p style="text-align: center; margin-top: 20px; color: #888;">
                Already a member? <a href="login.php" style="color: var(--main-color); text-decoration: none; font-weight: bold;">Login here</a>
            </p>
        </div>
    </div>
    <div class="image-side"></div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordField = document.querySelector('#passwordField');

        togglePassword.addEventListener('click', function () {
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>