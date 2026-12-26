<?php include 'include/header.php'; ?>
<?php include 'include/sidebar.php'; ?>
<?php
// Database connection
include '../db_connection.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}
// Handle actions (block/activate/reset/delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'], $_POST['user_id'])) {
        $action = $_POST['action'];
        $userId = intval($_POST['user_id']);

        //  Block or Activate
        if ($action === 'block' || $action === 'activate') {
            $newStatus = ($action === 'block') ? 'blocked' : 'active';

            $query = "UPDATE users_log SET status=? WHERE user_id=?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("si", $newStatus, $userId);

            if ($stmt->execute()) {
                echo "<script>alert('User status updated to $newStatus!'); window.location.href='users.php';</script>";
                exit;
            } else {
                echo "<script>alert('Action failed: " . $conn->error . "'); window.location.href='users.php';</script>";
                exit;
            }
        }

        //  Reset password
        if ($action === 'reset' && !empty($_POST['new_password'])) {
            $newPass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            $sql = "UPDATE users_log SET password = ? WHERE user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $newPass, $userId);

            if ($stmt->execute()) {
                echo "<script>alert('Password reset successfully!'); window.location.href='users.php';</script>";
                exit;
            } else {
                echo "<script>alert('Password reset failed!'); window.location.href='users.php';</script>";
                exit;
            }
        }

        //  Delete user
        if ($action === 'delete') {
            $sql = "DELETE FROM users_log WHERE user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $userId);

            if ($stmt->execute()) {
                echo "<script>alert('User deleted successfully!'); window.location.href='users.php';</script>";
                exit;
            } else {
                echo "<script>alert('Delete failed!'); window.location.href='users.php';</script>";
                exit;
            }
        }
    }
}

// Fetch all users
$result = $conn->query("SELECT * FROM users_log WHERE user_id != 9999 ORDER BY user_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Users</title>
  <link rel="stylesheet" href="assets/bootstrap_5/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
  <h2 class="mb-4">Manage Users</h2>
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Username</th>
        <th>Email</th>
        <th>Course</th>
        <th>Year</th>
        <th>Division</th>
        <th>Contact</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['user_id'] ?></td>
          <td><?= htmlspecialchars($row['fullname']) ?></td>
          <td><?= htmlspecialchars($row['username']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= htmlspecialchars($row['course']) ?></td>
          <td><?= htmlspecialchars($row['year']) ?></td>
          <td><?= htmlspecialchars($row['division']) ?></td>
          <td><?= htmlspecialchars($row['contact_no']) ?></td>
          <td>
            <?php if (trim($row['status']) === 'active'): ?>
              <span class="badge bg-success">Active</span>
            <?php elseif (trim($row['status']) === 'blocked'): ?>
              <span class="badge bg-danger">Blocked</span>
            <?php else: ?>
              <span class="badge bg-secondary">Unknown</span>
            <?php endif; ?>
          </td>
          <td>
            <!-- Block/Activate -->
            <form method="POST" style="display:inline;">
              <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
              <input type="hidden" name="action" value="<?= trim($row['status']) === 'active' ? 'block' : 'activate' ?>">
              <button type="submit" class="btn btn-sm <?= trim($row['status']) === 'active' ? 'btn-danger' : 'btn-success' ?>">
                <?= trim($row['status']) === 'active' ? 'Block' : 'Activate' ?>
              </button>
            </form>

            <!-- Reset Password -->
            <form method="POST" style="display:inline;" 
                  onsubmit="return confirmReset(this, '<?= htmlspecialchars($row['username']) ?>')">
              <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
              <input type="hidden" name="action" value="reset">
              <input type="hidden" name="new_password" value="">
              <button type="submit" class="btn btn-sm btn-warning">Reset</button>
            </form>

            <!-- Delete User -->
            <form method="POST" style="display:inline;" 
                  onsubmit="return confirm('Are you sure you want to delete this user?');">
              <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
              <input type="hidden" name="action" value="delete">
              <button type="submit" class="btn btn-sm btn-danger">Delete</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<script src="assets/bootstrap_5/js/bootstrap.bundle.min.js"></script>
<script>
// Ask for new password before reset
function confirmReset(form, username) {
    let newPass = prompt("Enter a new password for user: " + username);
    if (newPass && newPass.trim() !== "") {
        form.querySelector("input[name='new_password']").value = newPass;
        return true;
    }
    return false;
}
</script>

<?php include 'include/footer.php'; ?>

</html>
