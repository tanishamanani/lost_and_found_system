<?php
session_start();
include 'include/header.php';
include 'include/sidebar.php';
require_once __DIR__ . '/../config.php';
include '../db_connection.php';

/* ------------------------------
     Get Post ID (GET only)
--------------------------------*/
if (!isset($_GET['lf_id'])) {
    echo "<script>alert('Invalid request.'); window.location='posts.php';</script>";
    exit;
}
$lf_id = (int) $_GET['lf_id'];

/* ------------------------------
     Fetch Existing Post
--------------------------------*/
$res = $conn->query("SELECT * FROM lost_and_found WHERE lf_id = $lf_id");
if (!$res || $res->num_rows === 0) {
    echo "<script>alert('Post not found.'); window.location='posts.php';</script>";
    exit;
}
$post = $res->fetch_assoc();

/* ------------------------------
   Helper: Convert DB path to absolute path
--------------------------------*/
function dbPathToServer($dbPath) {
    $clean = preg_replace('#^(\./|/)+#', '', $dbPath);
    return rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . '/' . $clean;
}

/* ------------------------------
    Handle Form Submission
--------------------------------*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get updated values (fall back to existing ones)
    $user_id       = (int)($_POST['user_id'] ?? $post['user_id']);
    $item_type     = $conn->real_escape_string($_POST['item_type'] ?? $post['item_type']);
    $title         = $conn->real_escape_string($_POST['title'] ?? $post['title']);
    $description   = $conn->real_escape_string($_POST['description'] ?? $post['description']);
    $color         = $conn->real_escape_string($_POST['color'] ?? $post['color']);
    $location      = $conn->real_escape_string($_POST['location'] ?? $post['location']);
    $status        = $conn->real_escape_string($_POST['status'] ?? $post['status']);
    $contact_name  = $conn->real_escape_string($_POST['contact_name'] ?? $post['contact_name']);
    $contact_phone = $conn->real_escape_string($_POST['contact_phone'] ?? $post['contact_phone']);
    $contact_email = $conn->real_escape_string($_POST['contact_email'] ?? $post['contact_email']);

    // Existing images
    $existing = array_filter(array_map('trim', explode(',', $post['images'] ?? '')), fn($v) => $v !== '');

    // Delete selected images
    $toDelete = $_POST['delete_images'] ?? [];
    if (!empty($toDelete) && is_array($toDelete)) {
        foreach ($toDelete as $del) {
            $del = trim($del);
            $idx = array_search($del, $existing);
            if ($idx !== false) unset($existing[$idx]);
            $abs = dbPathToServer($del);
            if (file_exists($abs) && is_file($abs)) @unlink($abs);
        }
        $existing = array_values($existing);
    }

    // Upload new images
    $newUploaded = [];
    if (!empty($_FILES['new_images']['name']) && is_array($_FILES['new_images']['name'])) {
        $uploadWebFolder   = 'PHP_proj/images/';
        $uploadServerFolder = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . '/' . $uploadWebFolder;
        if (!is_dir($uploadServerFolder)) @mkdir($uploadServerFolder, 0777, true);

        for ($i = 0; $i < count($_FILES['new_images']['name']); $i++) {
            if ($_FILES['new_images']['error'][$i] !== UPLOAD_ERR_OK) continue;

            $tmp  = $_FILES['new_images']['tmp_name'][$i];
            $orig = basename($_FILES['new_images']['name'][$i]);
            $ext  = pathinfo($orig, PATHINFO_EXTENSION);
            $uniq = time() . '_' . bin2hex(random_bytes(4));
            $filename     = $uniq . ($ext ? '.' . $ext : '');
            $serverTarget = $uploadServerFolder . $filename;
            $webPath      = $uploadWebFolder . $filename;

            if (move_uploaded_file($tmp, $serverTarget)) $newUploaded[] = $webPath;
        }
    }

    // Merge images
    $finalImages  = array_values(array_filter(array_merge($existing, $newUploaded), fn($v) => trim($v) !== ''));
    $imagesString = !empty($finalImages) ? implode(',', $finalImages) : '';

    // Update database
    $types = 'i' . str_repeat('s', 10) . 'i';
    $stmt  = $conn->prepare("UPDATE lost_and_found 
        SET user_id=?, item_type=?, title=?, description=?, color=?, location=?, images=?, status=?, contact_name=?, contact_phone=?, contact_email=? 
        WHERE lf_id=?");
    if ($stmt) {
        $stmt->bind_param($types,
            $user_id, $item_type, $title, $description, $color, $location,
            $imagesString, $status, $contact_name, $contact_phone, $contact_email,
            $lf_id
        );
        if ($stmt->execute()) {
            echo "<script>alert('Post updated successfully!'); window.location='posts.php';</script>";
            exit;
        } else {
            echo "<script>alert('Update failed: " . htmlspecialchars($stmt->error) . "');</script>";
        }
    } else {
        echo "<script>alert('Prepare failed: " . htmlspecialchars($conn->error) . "');</script>";
    }
}
?>

<!--   Edit Form -->
<div class="container-fluid">
  <div class="row">
    <div class="col-md-10 mt-4">
      <h3>Edit Post (ID: <?= $post['lf_id'] ?>)</h3>

      <form method="post" enctype="multipart/form-data" class="row g-3 mt-2">

        <div class="col-md-2">
          <label class="form-label">LF ID</label>
          <input class="form-control" value="<?= $post['lf_id'] ?>" disabled>
        </div>

        <div class="col-md-2">
          <label class="form-label">User ID</label>
          <input type="number" name="user_id" class="form-control"
                 value="<?= htmlspecialchars($post['user_id']) ?>" required>
        </div>

        <div class="col-md-4">
          <label class="form-label">Item Type</label>
          <select name="item_type" class="form-select">
            <option value="Lost"  <?= $post['item_type']==='Lost'  ? 'selected':'' ?>>Lost</option>
            <option value="Found" <?= $post['item_type']==='Found' ? 'selected':'' ?>>Found</option>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            <option value="pending"  <?= $post['status']==='pending'  ? 'selected':'' ?>>Pending</option>
            <option value="approved" <?= $post['status']==='approved' ? 'selected':'' ?>>Approved</option>
            <option value="rejected" <?= $post['status']==='rejected' ? 'selected':'' ?>>Rejected</option>
          </select>
        </div>

        <div class="col-12">
          <label class="form-label">Title</label>
          <input type="text" name="title" class="form-control"
                 value="<?= htmlspecialchars($post['title']) ?>" required>
        </div>

        <div class="col-12">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($post['description']) ?></textarea>
        </div>

        <div class="col-md-4">
          <label class="form-label">Color</label>
          <input type="text" name="color" class="form-control" value="<?= htmlspecialchars($post['color']) ?>">
        </div>

        <div class="col-md-4">
          <label class="form-label">Location</label>
          <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($post['location']) ?>">
        </div>

        <div class="col-md-4">
          <label class="form-label">Created At</label>
          <input class="form-control" value="<?= htmlspecialchars($post['created_at']) ?>" disabled>
        </div>

        <div class="col-12">
          <label class="form-label">Existing Images (check to remove)</label>
          <div class="img-row d-flex flex-wrap gap-2">
            <?php
            $imgs = array_filter(array_map('trim', explode(',', $post['images'] ?? '')), fn($v) => $v !== '');
            if (empty($imgs)) {
                echo "<div class='text-muted'>No images uploaded.</div>";
            } else {
                foreach ($imgs as $img):
                    $src = resolve_image_url($img);
            ?>
              <div>
                <img src="<?= htmlspecialchars($src) ?>" class="thumb" alt="img">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox"
                         name="delete_images[]" value="<?= htmlspecialchars($img) ?>"
                         id="<?= md5($img) ?>">
                  <label class="form-check-label" for="<?= md5($img) ?>">Remove</label>
                </div>
              </div>
            <?php endforeach; } ?>
          </div>
        </div>

        <div class="col-12">
          <label class="form-label">Upload New Images (optional)</label>
          <input type="file" name="new_images[]" class="form-control" multiple accept="image/*">
          <div class="form-text">New images will be added after deletion.</div>
        </div>

        <div class="col-md-4">
          <label class="form-label">Contact Name</label>
          <input type="text" name="contact_name" class="form-control"
                 value="<?= htmlspecialchars($post['contact_name']) ?>">
        </div>

        <div class="col-md-4">
          <label class="form-label">Contact Phone</label>
          <input type="text" name="contact_phone" class="form-control" pattern="^[0-9]{10}$" title="Please enter exactly 10 numeric digits."
                 maxlength="10"
                 value="<?= htmlspecialchars($post['contact_phone']) ?>">
        </div>

        <div class="col-md-4">
          <label class="form-label">Contact Email</label>
          <input type="email" name="contact_email" class="form-control"
                 value="<?= htmlspecialchars($post['contact_email']) ?>">
        </div>

        <div class="col-12 d-flex justify-content-between mt-3">
          <a href="posts.php" class="btn btn-secondary">Cancel</a>
          <button type="submit" class="btn btn-primary">Update Post</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include 'include/footer.php'; ?>
