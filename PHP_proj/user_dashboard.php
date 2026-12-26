<?php
include 'db_connection.php';

if (!isset($_COOKIE['isLoggedIn']) || $_COOKIE['isLoggedIn'] !== '1' || empty($_COOKIE['user_id'])) {
    header('Location: LR2.php?error=' . urlencode('Please login first.'));
    exit;
}
$user_id = (int) $_COOKIE['user_id'];

//  Handle delete request
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['lf_id'])) {
    $lf_id = (int) $_GET['lf_id'];

    // Check if this post belongs to logged-in user
    $stmt = $conn->prepare("SELECT user_id FROM lost_and_found WHERE lf_id = ?");
    $stmt->bind_param("i", $lf_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $post = $result->fetch_assoc();

    if ($post && $post['user_id'] == $user_id) {
        // Delete post
        $stmt = $conn->prepare("DELETE FROM lost_and_found WHERE lf_id = ?");
        $stmt->bind_param("i", $lf_id);
        $stmt->execute();

        header("Location: user_dashboard.php?success=" . urlencode("Post deleted successfully."));
        exit;
    } else {
        header("Location: user_dashboard.php?error=" . urlencode("You are not allowed to delete this post."));
        exit;
    }
}

// Fetch user's posts
$posts = $conn->query("SELECT * FROM lost_and_found WHERE user_id = $user_id ORDER BY created_at DESC");
?>
<?php include 'include/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
	  <meta charset="UTF-8">
	  <meta name="viewport" content="width=device-width, initial-scale=1.0">
	  <title>User Dashboard</title>
	  <link rel="stylesheet" href="styles1.css">
	  <link rel="stylesheet" href="css/bootstrap.min.css">
	  <script src="js/jquery.js"></script>
      <style>
            body {
              background: #f1f3f6;
              font-family: 'Roboto', sans-serif;
            }
     </style>
</head>
     
<body>
<div class="container mt-5">
  <h3 class="mb-4">My Dashboard</h3>
  <div class="table-responsive">
    <table class="table table-bordered table-hover">
      <thead class="thead-dark">
        <tr>
          <th>Title</th>
          <th>Type</th>
          <th>Description</th>
          <th>Status</th>
          <th>Created At</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($posts->num_rows > 0): ?>
          <?php while ($row = $posts->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['title']) ?></td>
              <td><?= htmlspecialchars($row['item_type']) ?></td>
              <td><?= htmlspecialchars(substr($row['description'], 0, 50)) ?>...</td>
              <td>
                <?php if ($row['status'] == 'approved'): ?>
                  <span class="badge badge-success">Approved</span>
                <?php elseif ($row['status'] == 'pending'): ?>
                  <span class="badge badge-warning">Pending</span>
                <?php else: ?>
                  <span class="badge badge-danger">Rejected</span>
                <?php endif; ?>
              </td>
              <td><?= date("d M Y, h:i A", strtotime($row['created_at'])) ?></td>
              <td>
                <a href="post_details.php?lf_id=<?= $row['lf_id'] ?>" class="btn btn-info btn-sm">View</a>
                  <a href="Update_post.php?lf_id=<?= $row['lf_id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                  <a href="user_dashboard.php?action=delete&lf_id=<?= $row['lf_id'] ?>" 
                     onclick="return confirm('Delete this post?')" 
                     class="btn btn-sm btn-warning mb-1">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center text-muted">No posts submitted yet.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'include/footer.php'; ?>
</body>
</html>
