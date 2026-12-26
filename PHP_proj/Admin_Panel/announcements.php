<?php
session_start();

// Check if admin is logged in 
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

include 'include/header.php';
include 'include/sidebar.php';
include "../db_connection.php";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = !empty($_POST['user_id']) ? intval($_POST['user_id']) : NULL;
    $lf_id   = !empty($_POST['lf_id']) ? intval($_POST['lf_id']) : NULL;
    $title   = $conn->real_escape_string($_POST['title']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO announcements (user_id, lf_id, title, message, status, created_at) 
            VALUES (?, ?, ?, ?, 'unread', NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiss", $user_id, $lf_id, $title, $message);
    $stmt->execute();

    $success = "Announcement sent successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Send Announcement</title>
    <link rel="stylesheet" href="assets/bootstrap_5/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <!-- Main Content Wrapper -->
    <div class="container mt-5">
    <h2>Send Announcement</h2>
    <?php if (!empty($success)) { ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php } ?>

    <form method="post">
        <div class="form-group">
            <label>User ID (Leave blank for General Message)</label>
            <input type="text" name="user_id" class="form-control">
        </div>
        <div class="form-group">
            <label>Lost/Found Post ID (Optional)</label>
            <input type="text" name="lf_id" class="form-control">
        </div>
        <div class="form-group">
            <label>Title *</label>
            <input type="text" name="title" required class="form-control">
        </div>
        <div class="form-group">
            <label>Message *</label>
            <textarea name="message" required class="form-control" rows="4"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Send Announcement</button>
    </form>
    </div>

<?php include 'include/footer.php'; ?>

</body>
</html>
