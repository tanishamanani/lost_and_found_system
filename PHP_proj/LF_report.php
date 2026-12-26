<?php
require_once __DIR__ . '/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'include/header.php';


// Fetch user details from session 
$user_name = $_SESSION['user_name'] ?? '';
$user_email = $_SESSION['user_email'] ?? '';
$user_phone = $_SESSION['user_phone'] ?? '';
$user_id = $_SESSION['user_id'] ?? '';

//  Login check
if (
    (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) &&
    (!isset($_COOKIE['isLoggedIn']) || $_COOKIE['isLoggedIn'] !== '1' || empty($_COOKIE['user_id']))
) {
    echo "<script>
            alert('You must log in first to report a lost or found item.');
            window.location.href = 'LR2.php';
          </script>";
    exit;
}

// Handle Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    if (isset($_POST['lf_id'])) {
        $lf_id = (int) $_POST['lf_id'];

        // Ownership check
        $stmt = $conn->prepare("DELETE FROM lost_and_found WHERE lf_id = ? AND user_id = ?");
        $stmt->bind_param("ii", $lf_id, $user_id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {          
            echo "<script>alert('Post deleted successfully!'); window.location.href = 'LF_report.php';</script>";
        } else {
            // ownership fail 
            echo "<script>alert('You are not allowed to delete this item!'); window.location.href = 'LF_report.php';</script>";
        }
        exit; 
    }
}

?>

<?php if (isset($_GET['success'])): ?>
    <script>
        alert("<?= htmlspecialchars($_GET['success']) ?>");
    </script>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <script>
        alert("<?= htmlspecialchars($_GET['error']) ?>");
    </script>
<?php endif; ?>

<?php
include 'db_connection.php';

// Fetch records - newest first 
$sql = "SELECT * FROM lost_and_found ORDER BY lf_id DESC"; 
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Report Lost / Found Item</title>
  <link rel="stylesheet" href="styles1.css">
  <!-- Bootstrap 5 CSS -->
  <link rel="stylesheet" href="Admin_Panel/assets/bootstrap_5/css/bootstrap.min.css">
  <script src="js/jquery.js"></script>
  <style>
    body {
      background: #f1f3f6;
      font-family: 'Roboto', sans-serif;
    }
    .report-container {
      max-width: 700px;
      margin: 30px auto;
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .report-title {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }
    .btn-primary {
      width: 100%;
      padding: 12px;
      font-size: 16px;
    }
    .form-label {
      font-weight: 500;
    }
    .edit-form-inner {
      background: white;
      margin: 50px auto;
      padding: 20px;
      border-radius: 10px;
      max-width: 800px;
      position: relative;
      max-height: 80vh;
      overflow-y: auto;
    }
    .close-edit-form {
      position: absolute;
      top: 15px;
      right: 20px;
      font-size: 24px;
      cursor: pointer;
      color: #333;
    }
    table { background: white; }
    img { margin: 2px; border-radius: 5px; cursor: pointer; }
    .highlight { background: #e8f5e9; } /* first/latest record highlight */
  </style>
</head>
<body>

<div class="report-container">

  <h3 class="report-title">Report a Lost or Found Item</h3>
  
  <!-- ================= INSERT FORM ================= -->
  <form action="<?= BACKEND_BASE_URL ?>/items/insert" method="POST" enctype="multipart/form-data" id="itemForm">
    <input type="hidden" name="operation" value="insert" id="operation">
    <input type="hidden" name="id" id="item_id">

    <div class="mb-3">
      <label class="form-label">Item Type</label>
      <select name="item_type" class="form-control" required>
        <option value="" disabled selected>Select</option>
        <option value="Lost">Lost</option>
        <option value="Found">Found</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Title</label>
      <input type="text" name="title" class="form-control" placeholder="E.g., Lost Bag near Cafeteria" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="3" placeholder="Provide detailed information" required></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Color</label>
      <input type="text" name="color" class="form-control" placeholder="E.g., Black, Red, Blue">
    </div>

    <div class="mb-3">
      <label class="form-label">Location</label>
      <input type="text" name="location" class="form-control" placeholder="Where was it lost/found?" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Upload Images  (press 'ctrl' key to select multiple images)</label>
      <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
    </div>

    <hr>
    <h5>Contact Information</h5>

    <div class="mb-3">
      <label class="form-label">Name</label>
      <input type="text" name="contact_name" class="form-control" value="<?= $user_name ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Phone Number</label>
      <input type="text" name="contact_phone" class="form-control" value="<?= $user_phone ?>" pattern="\d{10}" maxlength="10" title="Phone number must be exactly 10 digits" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Email ID</label>
      <input type="email" name="contact_email" class="form-control" value="<?= $user_email ?>" required>
    </div>
    
    <button type="submit" class="btn btn-success">Insert</button>
  </form>
</div>

<!-- ================= DISPLAY TABLE ================= -->
<div class="card shadow p-3 mt-4">
  <h3>All Items</h3>
  <table class="table table-bordered table-hover table-striped">
    <thead class="thead-dark">
      <tr>
        <th>ID</th>
        <th>Item Type</th>
        <th>Title</th>
        <th>Description</th>
        <th>Color</th>
        <th>Location</th>
        <th>Image</th>
        <th>Contact Name</th>
        <th>Phone Number</th>
        <th>Email ID</th>
        <th>Created At</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php 
    $isFirst = true;
    while ($item = $result->fetch_assoc()): 
    ?>
      <tr class="<?= $isFirst ? 'highlight' : '' ?>">
        <td><?= htmlspecialchars($item['lf_id']) ?></td>
        <td><?= htmlspecialchars($item['item_type']) ?></td>
        <td><?= htmlspecialchars($item['title']) ?></td>
        <td><?= htmlspecialchars($item['description']) ?></td>
        <td><?= htmlspecialchars($item['color']) ?></td>
        <td><?= htmlspecialchars($item['location']) ?></td>
        
        <td class="text-center" style="width: 150px;">
          <?php
                $images = explode(",", $item['images']);
                $firstImage = !empty(trim($images[0])) ? trim($images[0]) : '';
                $imageUrl = resolve_image_url($firstImage);
              ?>
          <img src="<?= htmlspecialchars($imageUrl) ?>" 
              alt="Lost & Found Image" 
              class="img-thumbnail" 
              style="height: 100px; width: auto; cursor: pointer;" 
              data-bs-toggle="modal" data-bs-target="#imageModal<?= $row['lf_id'] ?>">
        </td>

        <td><?= htmlspecialchars($item['contact_name']) ?></td>
        <td><?= htmlspecialchars($item['contact_phone']) ?></td>
        <td><?= htmlspecialchars($item['contact_email']) ?></td>
        <td><?= htmlspecialchars($item['created_at']) ?></td>
        <td>
         <a href="Update_post.php?lf_id=<?= $item['lf_id'] ?>" style="height:50px; width:100px;" class="btn btn-sm btn-primary mb-1">Edit</a>
						

          <form action="<?= BACKEND_BASE_URL ?>/items/delete" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this item?');">
            <input type="hidden" name="lf_id" value="<?= $item['lf_id']; ?>">
            <button style="height:50px; width:100px;" class="btn btn-danger btn-sm">Delete</button>
          </form>
        </td>
      </tr>
    <?php 
      $isFirst = false;
      endwhile; 
    ?>
    </tbody>
  </table>
</div>


<script>
function fillUpdateForm(id, item_type, title, description, color, location, cname, phone, email) {
    // Debug 
    console.log("Filling update form with:", id, item_type, title);

    // Fill hidden input with ID
    document.getElementById('update_lf_id').value = id;

    document.getElementById('update_item_type').value = item_type;
    document.getElementById('update_title').value = title;
    document.getElementById('update_description').value = description;
    document.getElementById('update_color').value = color;
    document.getElementById('update_location').value = location;
    document.getElementById('update_contact_name').value = cname;
    document.getElementById('update_contact_phone').value = phone;
    document.getElementById('update_contact_email').value = email;

    // If using Bootstrap modal, show it
    let updateModal = new bootstrap.Modal(document.getElementById('updateModal'));
    updateModal.show();
}
</script>

<!-- Bootstrap 5 JS -->
<script src="Lost_And_Found/PHP_proj/Admin_Panel/assets/bootstrap_5/js/bootstrap.bundle.min.js"></script>

<?php include 'include/footer.php'; ?>
</body>
</html>
