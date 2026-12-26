<?php
include '../db_connection.php';
session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM admin_users WHERE username='$username' LIMIT 1");
    if($result->num_rows == 1){
        $admin = $result->fetch_assoc();
        if($password === $admin['password']) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['fullname'] = $admin['fullname'];
            $_SESSION['role'] = $admin['role'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Incorrect username or password.";
        }
    } else {
        $error = "Incorrect username or password.";
    }
}
?>

<?php if (isset($_GET['logout']) && $_GET['logout'] == 'success'): ?>
<script>
alert('You have been logged out successfully!');
</script>
<?php endif; ?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>
<link rel="stylesheet" href="assets/bootstrap_5/css/bootstrap.min.css">
<script src="plugin/jquery.js"></script>
<style>
body {
    background: linear-gradient(120deg,#ff512f,#dd2476);
    font-family: 'Roboto', sans-serif;
}
.login-container {
    max-width: 400px;
    margin: 100px auto;
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    animation: fadeInUp 1s ease;
}
@keyframes fadeInUp {
    0% {opacity:0; transform: translateY(50px);}
    100% {opacity:1; transform: translateY(0);}
}
</style>
</head>
<body>
<div class="login-container">
    <h3 class="text-center mb-4">Admin Login</h3>

    <?php if($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" id="loginForm">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-danger w-100">Login</button>
    </form>

</div>

<script>
$(document).ready(function(){
    $('#loginForm input').focus(function(){
        $(this).css('box-shadow','0 0 5px #dd2476');
    }).blur(function(){
        $(this).css('box-shadow','none');
    });
});
</script>
</body>
</html>
