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

    $conn->query("DELETE FROM lost_and_found WHERE lf_id=$lf_id");

    // Insert notification for user
    if ($user_id) {
        $title = "Your post has been rejected";
        $message = "Your post #$lf_id has been rejected and deleted by admin.";
        $stmt = $conn->prepare("INSERT INTO announcements (user_id, lf_id, title, message, status, created_at) VALUES (?, ?, ?, ?, 'unread', NOW())");
        $stmt->bind_param("iiss", $user_id, $lf_id, $title, $message);
        $stmt->execute();
    }

    echo "<script>alert('Post rejected and deleted!'); window.location.href='posts.php';</script>";
    exit;
}

if ($action === 'delete' && isset($_GET['lf_id'])) {
    $lf_id = (int)$_GET['lf_id'];
    $conn->query("DELETE FROM lost_and_found WHERE lf_id=$lf_id");
    echo "<script>alert('Post deleted successfully!'); window.location.href='posts.php';</script>";
    exit;
}



// Fetch recent pending posts (last 5)
$recent_posts = $conn->query("SELECT l.*, u.fullname 
                              FROM lost_and_found l
                              JOIN users_log u ON l.user_id=u.user_id
                              WHERE l.status='pending'
                              ORDER BY l.lf_id DESC LIMIT 5");              
?>

<!-- Main Content Wrapper -->
    <div class="container mt-5">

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
   <?php if($recent_posts->num_rows > 0): ?>
                    <?php while($post = $recent_posts->fetch_assoc()): ?>
  <tr>
    <td><?= $post['lf_id'] ?></td>
    <td><?= $post['user_id'] ?></td>
    <td ><?= $post['item_type'] ?></td>
    <td><?= htmlspecialchars($post['title']) ?></td>
    <td><?= htmlspecialchars($post['description']) ?></td>
    <td><?= htmlspecialchars($post['color']) ?></td>
    <td><?= htmlspecialchars($post['location']) ?></td>
<td class="text-center" style="width: 150px;">
  <?php
        $images = explode(",", $post['images']);
        $firstImage = !empty(trim($images[0])) ? trim($images[0]) : '';
        $imageUrl = resolve_image_url($firstImage);
      ?>
  <img src="<?= htmlspecialchars($imageUrl) ?>" 
       alt="Lost & Found Image" 
       class="img-thumbnail" 
       style="height: 100px; width: auto; cursor: pointer;" 
       data-bs-toggle="modal" data-bs-target="#imageModal<?= $post['lf_id'] ?>">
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
  
    <td class="text-center"><?= $post['status'] ?></td>
    <td><?= htmlspecialchars($post['contact_name']) ?></td>
    <td><?= htmlspecialchars($post['contact_phone']) ?></td>
    <td><?= htmlspecialchars($post['contact_email']) ?></td>
    <td><?= $post['created_at'] ?></td>
    <td class="text-center">
      <?php if ($post['status'] !== 'approved'): ?>
        <a href="posts.php?action=approve&lf_id=<?= $post['lf_id'] ?>" class="btn btn-sm btn-success mb-1">Approve</a>
        <a href="posts.php?action=reject&lf_id=<?= $post['lf_id'] ?>" 
           onclick="return confirm('Are you sure you want to reject this post? This will delete it permanently.')" 
           class="btn btn-sm btn-danger mb-1">Reject</a>
      <?php endif; ?>
      <a href="edit_post.php?lf_id=<?= $post['lf_id'] ?>" class="btn btn-sm btn-primary mb-1">Edit</a>
      <a href="posts.php?action=delete&lf_id=<?= $post['lf_id'] ?>" 
         onclick="return confirm('Delete this post?')" 
         class="btn btn-sm btn-warning mb-1">Delete</a>
    </td>
  </tr>
  <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center">No pending posts</td></tr>
                <?php endif; ?>
</tbody>
</table>

    </div> 
  </div> 
</div> 

<?php include 'include/footer.php'; ?>
