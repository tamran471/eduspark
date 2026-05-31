<?php
session_start();
include __DIR__ . '/db.php';

$error = "";

if(isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if(empty($username) || empty($password)) {
        $error = "Please fill all fields.";
    } else {

        $stmt = $conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows === 1) {

            $row = $result->fetch_assoc();

            if($row['password'] == $password) {

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['role'] = $row['role'];

                if($row['role'] === "admin") {
                    header("Location: admin-dashboard.php");
                    exit();
                } else {
                    header("Location: user-dashboard.php");
                    exit();
                }

            } else {
                $error = "Incorrect password!";
            }
        } else {
            $error = "User not found!";
        }
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | EDUSPARK</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

  <style>
    :root {
      --primary: #2563eb;
      --secondary: #ec4899;
      --text-light: #94a3b8;
      --white: #ffffff;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Poppins", sans-serif; }

    body {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: #111;
      color: var(--white);
      overflow-x: hidden;
      position: relative;
    }

    /* Background */
    .background-container {
      position: absolute;
      top:0; left:0;
      width:100%; height:100%;
      z-index:-1;
    }
    .bg-image { position:absolute; width:100%; height:100%; object-fit:cover; opacity:0; transition:1.5s; filter:brightness(0.85);}
    .bg-image.active { opacity:1; }

    /* Login container */
    .login-container {
      background: rgba(255,255,255,0.12);
      backdrop-filter: none;
      width: 90%; max-width: 420px;
      border-radius: 20px;
      padding: 40px 35px;
      text-align:center;
      position:relative;
      overflow:hidden;
      border: 1px solid rgba(255,255,255,0.25);
      z-index:1;
    }

    .login-container::before {
      content: '';
      position:absolute;
      top:0; left:0;
      width:100%; height:5px;
      background: linear-gradient(90deg, var(--primary), var(--secondary));
    }

    .logo { font-size:28px; font-weight:700; display:flex; justify-content:center; align-items:center; gap:10px; margin-bottom:15px;}
    .logo span { color: var(--secondary); }
    .logo i { font-size:32px; }

    h2, label, .subtitle { color:#fff; }
    input { width:100%; padding:14px 14px 14px 45px; border-radius:10px; border:1px solid rgba(255,255,255,0.3); outline:none; font-size:15px; background:rgba(255,255,255,0.25); color:#fff;}
    input::placeholder { color:#e2e8f0; }

    .form-group { text-align:left; margin-bottom:20px; position:relative; }
    .input-with-icon i { position:absolute; left:15px; top:50%; transform:translateY(-50%); color:var(--text-light); }
    .password-wrap { position:relative; }
    .toggle-pass { position:absolute; right:15px; top:50%; transform:translateY(-50%); border:none; background:none; color:var(--text-light); cursor:pointer; font-size:16px; }

    .options-row { display:flex; justify-content:space-between; align-items:center; margin-top:15px; font-size:14px; }
    .remember { display:flex; align-items:center; gap:8px; }
    .forgot-link { color:var(--primary); text-decoration:none; font-weight:500; }
    .forgot-link:hover { color:var(--secondary); text-decoration:underline; }

    .login-btn {
      width:100%; padding:14px; border:none; border-radius:10px;
      background:linear-gradient(135deg, var(--primary), var(--secondary));
      color:white; font-weight:600; font-size:16px; margin-top:25px;
      cursor:pointer; transition:0.3s; box-shadow:0 4px 15px rgba(37,99,235,0.3);
      position:relative; overflow:hidden;
    }
    .login-btn:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(37,99,235,0.4); }
    .login-btn::after { content:''; position:absolute; top:0; left:-100%; width:100%; height:100%; background:linear-gradient(90deg,transparent, rgba(255,255,255,0.2), transparent); transition:0.5s; }
    .login-btn:hover::after { left:100%; }

    .error { color:#ef4444; font-size:14px; margin-top:15px; text-align:center; padding:10px; background: rgba(239,68,68,0.1); border-radius:8px; border-left:4px solid #ef4444; }
    .signup-link { font-size:15px; margin-top:25px; color: var(--text-light); }
    .signup-link a { color:var(--primary); text-decoration:none; font-weight:600; }
    .signup-link a:hover { color:var(--secondary); text-decoration:underline; }

    iframe { display:none; width:100%; height:700px; border:none; border-radius:10px; margin-top:20px; }

    @media (max-width:480px){ .login-container{padding:30px 25px;} .options-row{flex-direction:column; gap:10px; align-items:flex-start;} }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Login</h2>

    <?php if($error != ""): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="text" name="username" placeholder="Enter Username">
        <input type="password" name="password" placeholder="Enter Password">
        <button type="submit" name="login">Login</button>
    </form>

  <!-- Background -->
  <div class="background-container">
    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1771&q=80" class="bg-image">
    <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1770&q=80" class="bg-image">
    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1770&q=80" class="bg-image">
  </div>

  <!-- Login Form -->
  <div class="login-container">
    <div class="logo"><i class="fas fa-graduation-cap"></i> EDU<span>SPARK</span></div>
    <h2>Welcome Back</h2>
    <p class="subtitle">Login to continue to your dashboard</p>

    <form id="loginForm">
      <div class="form-group">
        <label for="email">Email Address</label>
        <div class="input-with-icon">
          <i class="fas fa-envelope"></i>
          <input type="email" id="email" placeholder="you@domain.com" required>
        </div>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-with-icon password-wrap">
          <i class="fas fa-lock"></i>
          <input type="password" id="password" placeholder="••••••••" required>
          <button type="button" class="toggle-pass"><i class="fas fa-eye"></i></button>
        </div>
      </div>

      <div class="options-row">
        <label class="remember"><input type="checkbox" id="remember"> Remember me</label>
        <a href="#" class="forgot-link">Forgot Password?</a>
      </div>

      <button type="submit" class="login-btn">Login to Account</button>
      <div class="error" id="errorMsg"></div>
    </form>
 <a href="signup.php" target="_blank" class="btn btn-primary">
  sign up now <i class="fas fa-arrow-right"></i>
   </a>

    

  <script>
    // Background rotation
    const bgImages = document.querySelectorAll('.bg-image');
    let currentBgIndex = 0;
    bgImages[currentBgIndex].classList.add('active');
    setInterval(() => {
      bgImages[currentBgIndex].classList.remove('active');
      currentBgIndex = (currentBgIndex + 1) % bgImages.length;
      bgImages[currentBgIndex].classList.add('active');
    }, 5000);

    // Password toggle
    const togglePass = document.querySelector('.toggle-pass');
    const password = document.getElementById('password');
    togglePass.addEventListener('click', () => {
      const type = password.type === 'password' ? 'text' : 'password';
      password.type = type;
      togglePass.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
    });

    // Login form
    const form = document.getElementById('loginForm');
    const errorMsg = document.getElementById('errorMsg');
    form.addEventListener('submit', e => {
      e.preventDefault();
      const email = document.getElementById('email').value.trim();
      const pass = password.value.trim();
      errorMsg.textContent = '';
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!email || !pass) return errorMsg.textContent = 'Please fill in all fields';
      if (!emailRegex.test(email)) return errorMsg.textContent = 'Enter a valid email address';
      if (email === 'demo@eduspark.com' && pass === 'Password123') {
        alert('Login successful! Redirecting...');
        window.location.href = 'projects.html';
      } else errorMsg.textContent = 'Invalid email or password';
    });

  </script>

</body>
</html>
