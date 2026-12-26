<?php
require_once __DIR__ . '/config.php';
if (isset($_COOKIE['isLoggedIn']) && $_COOKIE['isLoggedIn'] === '1' && !empty($_COOKIE['user_id'])) {
    header('Location: user_dashboard.php');
    exit;
}
?>
<?php include 'include/header.php'; ?>

<?php if (isset($_GET['success'])): ?>
  <script>alert("<?= htmlspecialchars($_GET['success']) ?>");</script>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
  <script>alert("<?= htmlspecialchars($_GET['error']) ?>");</script>
<?php endif; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ... check username/password here ...

    if ($loginSuccess) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['isLoggedIn'] = true;
        $_SESSION['fullname'] = $row['fullname']; // from DB
        $_SESSION['userid']   = $row['id'];

        // redirect to posts page
        header("Location: Recent_LF_Post.php");
        exit();
    } else {
        echo "<script>alert('Invalid username or password'); window.location.href='LR2.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	  <meta charset="UTF-8">
	  <meta name="viewport" content="width=device-width, initial-scale=1.0">
	  <title>Login / Register - Password Glass Theme</title>
	  <link rel="stylesheet" href="styles1.css">
	  <link rel="stylesheet" href="css/bootstrap.min.css">
	  <script src="js/jquery.js"></script>
  <style>
    body {
      background: linear-gradient(to right, #6a11cb, #2575fc);
      font-family: 'Roboto', sans-serif;
      color: #fff;
      overflow-x: hidden;
    }

    .login-container {
      width: 100%;
      min-height: 90vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .login-box {
      width: 950px;
      max-width: 100%;
      height: 530px;
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(18px);
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
      display: flex;
      overflow: hidden;
      position: relative;
    }

    /* Left panel */
    .login-left {
      position: absolute;
      top: 0;
      left: 0;
      width: 50%;
      height: 100%;
      background: linear-gradient(135deg, rgba(106, 17, 203, 0.95), rgba(37, 117, 252, 0.95));
      color: #fff;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 40px;
      transition: all 0.5s ease;
      z-index: 2;
    }

    .login-left h2 {
      margin-bottom: 10px;
      font-size: 26px;
    }

    .login-left p {
      margin-bottom: 20px;
      font-size: 16px;
    }

    .login-left button {
      width: 200px;
      height: 45px;
      font-size: 16px;
      border: 2px solid #fff;
      background: transparent;
      color: #fff;
      border-radius: 5px;
      cursor: pointer;
      margin: 10px;
      transition: 0.3s;
    }

    .login-left button:hover {
      background: #fff;
      color: #2575fc;
    }

    /* Right panel (forms) */
    .login-forms {
      position: absolute;
      right: 0;
      width: 50%;
      height: 100%;
      padding: 40px;
      color: #fff;
      transition: all 0.5s ease;
      z-index: 1;
    }

    .login-forms h3 {
      font-weight: bold;
      margin-bottom: 20px;
      color: #fff;
    }

    .login-form-control {
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
      border: 1px solid rgba(255, 255, 255, 0.4);
      margin-bottom: 15px;
      height: 45px;
    }

    .login-form-control::placeholder {
      color: #f1f1f1;
    }

    .login-btn {
      width: 100%;
      background-color: #2575fc;
      border: none;
      padding: 10px;
      font-size: 18px;
      color: #fff;
      border-radius: 5px;
      transition: 0.3s;
    }

    .login-btn:hover {
      background-color: #6a11cb;
    }

    /* Animation effect */
    .shift-left .login-left {
      transform: translateX(100%);
      border-radius: 0 15px 15px 0;
    }

    .shift-left .login-forms {
      transform: translateX(-100%);
    }
	
	#registerForm {
  max-height: 380px; /* Limit height */
  overflow-y: auto;  /* Enables scroll */
  padding-right: 5px;
}

/* Custom scrollbar style */
#registerForm::-webkit-scrollbar {
  width: 6px;
}

#registerForm::-webkit-scrollbar-thumb {
  background: rgba(255, 255, 255, 0.4);
  border-radius: 3px;
}

#registerForm::-webkit-scrollbar-thumb:hover {
  background: rgba(255, 255, 255, 0.6);
}

@media (max-width: 768px) {
  .navbar ul {
    flex-direction: column;
    gap: 10px;
  }
  .logo {
    text-align: center;
    margin-bottom: 10px;
  }
  .header {
    flex-direction: column;
  }
}

.navbar ul {
  list-style-type: none !important;
  padding-left: 0;
  margin: 0;
  display: flex;
  gap: 35px;
}

.navbar ul li {
  display: inline-block;
}

.navbar ul li a {
  color: #fff;
  text-decoration: none !important;
  font-weight: 500;
  padding: 10px 12px;
  transition: 0.3s;
}

.navbar ul li a:hover {
  background: rgba(255, 255, 255, 0.2);
  border-radius: 5px;
}
  </style>
</head>
<body>

<div class="login-container">
  <div class="login-box" id="loginBox">
    <!-- Left Section -->
    <div class="login-left" id="loginPanel">
      <h2>Welcome to Lost & Found</h2>
      <p>Login or Register to access your college's Lost & Found portal</p>
      <button id="loginBtn">Login</button>
      <button id="registerBtn">Register</button>
    </div>

    <!-- Right Section -->
    <div class="login-forms" id="formPanel">
      <!-- Login Form -->

<div id="loginForm">
    <h3>Login</h3>
    <!-- Login form -->
    <form action="<?= BACKEND_BASE_URL ?>/auth/login" method="post">
        <input type="text" name="username" class="form-control login-form-control" placeholder="Enter Username" required>
        <input type="password" name="password" class="form-control login-form-control" placeholder="Enter Password" required>
        <button type="submit" class="login-btn">Login</button>
    </form>
</div>

<!-- Register Form -->
<div id="registerForm" style="display:none;">
    <h3>Register</h3>
    <!-- Register form -->
    <form action="<?= BACKEND_BASE_URL ?>/auth/register" method="post">
        <input type="text" name="fullname" class="form-control login-form-control" placeholder="Full Name" required>
        <input type="text" name="username" class="form-control login-form-control" placeholder="Username" required>
        <input type="email" name="email" class="form-control login-form-control" placeholder="Email" required>
        <input type="text" name="contact_no" class="form-control login-form-control" placeholder="Contact No" pattern="^[0-9]{10}$" title="Please enter exactly 10 numeric digits."
                 maxlength="10" required>

        <select name="course" class="form-control login-form-control" required>
            <option disabled selected>Select Course</option>
            <option>BCA</option><option>BBA</option><option>B.COM</option><option>B.ED</option>
        </select>

        <select name="year" class="form-control login-form-control" required>
            <option disabled selected>Select Year</option>
            <option>FY</option><option>SY</option><option>TY</option>
        </select>

        <select name="division" class="form-control login-form-control" required>
            <option disabled selected>Select Division</option>
            <option>A</option><option>B</option><option>C</option><option>D</option><option>E</option>
        </select>

        <input type="password" name="password" class="form-control login-form-control" placeholder="Password" required>
        <input type="password" name="confirm_password" class="form-control login-form-control" placeholder="Confirm Password" required>
        
        <button type="submit" class="login-btn">Register</button>
    </form>
</div>

    </div>
  </div>
</div>

<script>
  $("#registerBtn").click(function(){
    $("#loginForm").fadeOut(200, function(){
      $("#registerForm").fadeIn(200);
    });
    $("#loginBox").addClass("shift-left");
  });

  $("#loginBtn").click(function(){
    $("#registerForm").fadeOut(200, function(){
      $("#loginForm").fadeIn(200);
    });
    $("#loginBox").removeClass("shift-left");
  });
</script>

<?php include 'include/footer.php'; ?>
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
