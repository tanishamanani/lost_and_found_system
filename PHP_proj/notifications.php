<?php
session_start();

// Redirect if not logged in
if (!isset($_COOKIE['isLoggedIn']) || $_COOKIE['isLoggedIn'] !== '1' || empty($_COOKIE['user_id'])) {
    header('Location: LR2.php?error=' . urlencode('Please login first.'));
    exit;
}

$user_id = (int) $_COOKIE['user_id'];

// DB connection
include "db_connection.php";

//  Mark a single notification as read if clicked
if (isset($_GET['read_id'])) {
    $read_id = (int) $_GET['read_id'];
    $stmt = $conn->prepare("UPDATE announcements SET status='read' WHERE id=? AND (user_id=? OR user_id IS NULL)");
    $stmt->bind_param("ii", $read_id, $user_id);
    $stmt->execute();
    header("Location: notifications.php"); 
    exit;
}

// Fetch notifications 
$sql = "SELECT * FROM announcements 
        WHERE user_id IS NULL OR user_id = ? 
        ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<?php include "include/header.php"; ?> 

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
      background: #f1f3f6;
      font-family: 'Roboto', sans-serif;
    }
     </style>

     <!-- Custom CSS -->
<style>
    .unread {
        background-color: #f8d7da; /* Light red background */
        font-weight: bold;
    }
</style>
</head>
     
<body>
<div class="container mt-5 mb-5">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">My Notifications</h4>
        </div>
        <div class="card-body p-0">
            <ul class="list-group list-group-flush">
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-start <?= ($row['status'] === 'unread') ? 'unread' : '' ?>">
                            <div>
                                <strong><?= htmlspecialchars($row['title']) ?></strong><br>
                                <?= htmlspecialchars($row['message']) ?><br>
                                <small class="text-muted"><?= date("M d, Y H:i", strtotime($row['created_at'])) ?></small>
                            </div>
                            <?php if ($row['status'] === 'unread'): ?>
                                <a href="notifications.php?read_id=<?= $row['id'] ?>" 
                                   class="btn btn-sm btn-outline-success ml-3">
                                   Mark as Read
                                </a>
                            <?php endif; ?>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <li class="list-group-item text-muted text-center">
                        No notifications yet.
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<?php include "include/footer.php"; ?>

  </body>
</html>