<?php
include 'include/header.php';
include 'include/sidebar.php';
require_once __DIR__ . '/../config.php';
include '../db_connection.php';

// Handle actions
$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : null);

if ($action === 'approve' && isset($_GET['lf_id'])) {
    $lf_id = (int)$_GET['lf_id'];

    // Fetch user_id of the post
    $row = $conn->query("SELECT user_id FROM lost_and_found WHERE lf_id=$lf_id")->fetch_assoc();
    $user_id = $row['user_id'];

    $conn->query("UPDATE lost_and_found SET status='approved' WHERE lf_id=$lf_id");

    //  Insert notification for user
    if ($user_id) {
        $title = "Your post has been approved";
        $message = "Your post #$lf_id has been approved by admin.";
        $stmt = $conn->prepare("INSERT INTO announcements (user_id, lf_id, title, message, status, created_at) VALUES (?, ?, ?, ?, 'unread', NOW())");
        $stmt->bind_param("iiss", $user_id, $lf_id, $title, $message);
        $stmt->execute();
    }

    echo "<script>alert('Post approved successfully!'); window.location.href='posts.php';</script>";
    exit;
}

if ($action === 'reject' && isset($_GET['lf_id'])) {
    $lf_id = (int)$_GET['lf_id'];

    // Fetch user_id of the post 
    $row = $conn->query("SELECT user_id FROM lost_and_found WHERE lf_id=$lf_id")->fetch_assoc();
    $user_id = $row['user_id'];

     $title = "Your post has been approved";
     $message = "Your post #$lf_id has been approved by admin.";

    //  Insert first
    $stmt = $conn->prepare("INSERT INTO announcements (user_id, lf_id, title, message, status, created_at) VALUES (?, ?, ?, ?, 'unread', NOW())");
    $stmt->bind_param("iiss", $user_id, $lf_id, $title, $message);
    $stmt->execute();
    $stmt->close();

    //  Then delete the post 
    $stmt2 = $conn->prepare("DELETE FROM lost_and_found WHERE lf_id=?");
    $stmt2->bind_param("i", $lf_id);
    $stmt2->execute();
    $stmt2->close();

    echo "<script>alert('Post rejected and deleted!'); window.location.href='posts.php';</script>";
    exit;
}


if ($action === 'delete' && isset($_GET['lf_id'])) {
    $lf_id = (int)$_GET['lf_id'];
    $conn->query("DELETE FROM lost_and_found WHERE lf_id=$lf_id");
    echo "<script>alert('Post deleted successfully!'); window.location.href='posts.php';</script>";
    exit;
}

// Fetch all posts
//$result = $conn->query("SELECT * FROM lost_and_found ORDER BY created_at DESC");

$result = $conn->query("SELECT * FROM lost_and_found ORDER BY lf_id DESC;");
?>

<div class="container-fluid">
  <div class="row">

    <!-- Main Content -->
    <div class="col-md-10 mt-4">
      <h2>Manage Lost & Found Posts</h2>
      <table class="table table-bordered table-striped mt-3 align-middle">
        <!-- Table header -->
<thead class="table-dark text-center">
  <tr>
    <th style="width: 50px;">LF ID</th>
    <th style="width: 50px;">User ID</th>
    <th>Type</th>
    <th>Title</th>
    <th>Description</th>
    <th>Color</th>
    <th>Location</th>
    <th style="width: 800px;">Image</th>
    <th>Status</th>
    <th>Contact Name</th>
    <th>Phone</th>
    <th>Email</th>
    <th>Created At</th>
    <th style="width: 180px;">Actions</th>
  </tr>
</thead>

<tbody>
  <?php while ($row = $result->fetch_assoc()): ?>
  <tr>
    <td class="text-center"><?= $row['lf_id'] ?></td>
    <td class="text-center"><?= $row['user_id'] ?></td>
    <td class="text-center"><?= $row['item_type'] ?></td>
    <td><?= htmlspecialchars($row['title']) ?></td>
    <td><?= htmlspecialchars($row['description']) ?></td>
    <td><?= htmlspecialchars($row['color']) ?></td>
    <td><?= htmlspecialchars($row['location']) ?></td>
<td class="text-center" style="width: 150px;">
  <?php
        $images = explode(",", $row['images']);
        $firstImage = !empty(trim($images[0])) ? trim($images[0]) : '';
        $imageUrl = resolve_image_url($firstImage);
      ?>
  <img src="<?= htmlspecialchars($imageUrl) ?>" 
       alt="Lost & Found Image" 
       class="img-thumbnail" 
       style="height: 100px; width: auto; cursor: pointer;" 
       data-bs-toggle="modal" data-bs-target="#imageModal<?= $row['lf_id'] ?>">
</td>

<!-- Modal -->
<div class="modal fade" id="imageModal<?= $row['lf_id'] ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body">
        <img src="<?= htmlspecialchars($imageUrl) ?>" class="img-fluid">
      </div>
    </div>
  </div>
</div>
  </td>
  
    <td class="text-center"><?= $row['status'] ?></td>
    <td><?= htmlspecialchars($row['contact_name']) ?></td>
    <td><?= htmlspecialchars($row['contact_phone']) ?></td>
    <td><?= htmlspecialchars($row['contact_email']) ?></td>
    <td><?= $row['created_at'] ?></td>
    <td class="text-center">
      <?php if ($row['status'] !== 'approved'): ?>
        <a href="posts.php?action=approve&lf_id=<?= $row['lf_id'] ?>" class="btn btn-sm btn-success mb-1">Approve</a>
        <a href="posts.php?action=reject&lf_id=<?= $row['lf_id'] ?>" 
           onclick="return confirm('Are you sure you want to reject this post? This will delete it permanently.')" 
           class="btn btn-sm btn-danger mb-1">Reject</a>
      <?php endif; ?>
      <a href="edit_post.php?lf_id=<?= $row['lf_id'] ?>" class="btn btn-sm btn-primary mb-1">Edit</a>
      <a href="posts.php?action=delete&lf_id=<?= $row['lf_id'] ?>" 
         onclick="return confirm('Delete this post?')" 
         class="btn btn-sm btn-warning mb-1">Delete</a>
    </td>
  </tr>
  <?php endwhile; ?>
</tbody>

      </table>

      <?php if ($result->num_rows === 0): ?>
        <div class="alert alert-info text-center mt-3">No posts found.</div>
      <?php endif; ?>

    </div> 
  </div> 
</div> 

<?php include 'include/footer.php'; ?>
