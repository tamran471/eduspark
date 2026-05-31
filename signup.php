<?php
session_start();        // session start har page me
include __DIR__ . '/db.php';  // database connection include
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | EduSpark</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
	<style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
    }

    body {
        background: #f5f7fa;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        position: relative;
        overflow: hidden;
    }

    /* Abstract shapes */
    body::before, body::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        opacity: 0.3;
        z-index: 0;
    }

    body::before {
        width: 400px;
        height: 400px;
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        top: -100px;
        left: -100px;
    }

    body::after {
        width: 300px;
        height: 300px;
        background: linear-gradient(135deg, #ff758c, #ff7eb3);
        bottom: -80px;
        right: -80px;
    }

    .signup-container {
        background: #fff;
        padding: 40px 30px;
        border-radius: 15px;
        width: 100%;
        max-width: 450px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        z-index: 1;
        position: relative;
    }

    .signup-container h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #333;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .form-group {
        margin-bottom: 20px;
        position: relative;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
        color: #555;
        font-weight: 500;
    }

    .form-group input {
        width: 100%;
        padding: 12px 15px;
        border-radius: 10px;
        border: 1px solid #ccc;
        outline: none;
        font-size: 16px;
        transition: 0.3s;
    }

    .form-group input:focus {
        border-color: #2575fc;
        box-shadow: 0 0 8px rgba(37,117,252,0.3);
    }

    .form-group .error-msg {
        color: red;
        font-size: 14px;
        position: absolute;
        bottom: -18px;
        left: 0;
    }

    .signup-btn {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: #fff;
        font-size: 18px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: 0.3s;
        font-weight: 500;
    }

    .signup-btn:hover {
        background: linear-gradient(135deg, #2575fc, #6a11cb);
    }

    .login-link {
        text-align: center;
        margin-top: 15px;
        font-size: 14px;
    }

    .login-link a {
        color: #2575fc;
        text-decoration: none;
        font-weight: 500;
    }

    .login-link a:hover {
        text-decoration: underline;
    }

    @media (max-width: 480px) {
        .signup-container {
            padding: 30px 20px;
        }
    }
</style>

   
</head>
<body>

    <div class="signup-container">
        <h2>Create Account</h2>
        <form id="signupForm" onsubmit="return validateForm()">
            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" placeholder="Enter your full name">
                <div class="error-msg" id="fullnameError"></div>
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email">
                <div class="error-msg" id="emailError"></div>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter password">
                <div class="error-msg" id="passwordError"></div>
            </div>
            <div class="form-group">
                <label for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm password">
                <div class="error-msg" id="confirmPasswordError"></div>
            </div>
            <button type="submit" class="signup-btn">Sign Up</button>
        </form>
        <div class="login-link">
            Already have an account? <a href="#">Login</a>
        </div>
    </div>

    <script>
        function validateForm() {
            let isValid = true;

            // Clear previous errors
            document.getElementById('fullnameError').innerText = '';
            document.getElementById('emailError').innerText = '';
            document.getElementById('passwordError').innerText = '';
            document.getElementById('confirmPasswordError').innerText = '';

            const fullname = document.getElementById('fullname').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value.trim();
            const confirmPassword = document.getElementById('confirmPassword').value.trim();

            // Full name validation
            if (fullname === '') {
                document.getElementById('fullnameError').innerText = 'Full name is required';
                isValid = false;
            }

            // Email validation
            const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
            if (email === '') {
                document.getElementById('emailError').innerText = 'Email is required';
                isValid = false;
            } else if (!emailPattern.test(email)) {
                document.getElementById('emailError').innerText = 'Enter a valid email';
                isValid = false;
            }

            // Password validation
            if (password === '') {
                document.getElementById('passwordError').innerText = 'Password is required';
                isValid = false;
            } else if (password.length < 6) {
                document.getElementById('passwordError').innerText = 'Password must be at least 6 characters';
                isValid = false;
            }

            // Confirm password validation
            if (confirmPassword !== password) {
                document.getElementById('confirmPasswordError').innerText = 'Passwords do not match';
                isValid = false;
            }

            return isValid;
        }
    </script>

</body>
</html>
