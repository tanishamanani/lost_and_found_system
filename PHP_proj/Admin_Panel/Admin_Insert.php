<?php require_once __DIR__ . '/../config.php'; ?>
<?php include 'include/header.php'; ?>
<?php include 'include/sidebar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Lost & Found Item</title>
  <link href="assets/bootstrap_5/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow-lg">
    <div class="card-header bg-primary text-white">
      <h4>Add Lost & Found Item</h4>
    </div>
    <div class="card-body">
      <form action="<?= BACKEND_BASE_URL ?>/store" method="post" enctype="multipart/form-data">

        <!-- Item Type -->
        <div class="mb-3">
          <label class="form-label">Item Type</label>
          <select name="item_type" class="form-select" required>
            <option value="">-- Select Type --</option>
            <option value="lost">Lost</option>
            <option value="found">Found</option>
          </select>
        </div>

        <!-- Title -->
        <div class="mb-3">
          <label class="form-label">Title</label>
          <input type="text" name="title" class="form-control" required>
        </div>

        <!-- Description -->
        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="3" required></textarea>
        </div>

        <!-- Color -->
        <div class="mb-3">
          <label class="form-label">Color</label>
          <input type="text" name="color" class="form-control" required>
        </div>

        <!-- Location -->
        <div class="mb-3">
          <label class="form-label">Location</label>
          <input type="text" name="location" class="form-control" required>
        </div>

        <!-- Images -->
        <div class="mb-3">
          <label class="form-label">
            Upload Images (press 'ctrl' to select multiple images)
          </label>
          <input type="file"
                 name="images[]"
                 class="form-control"
                 accept="image/*"
                 multiple>
        </div>

        <!-- Contact Name -->
        <div class="mb-3">
          <label class="form-label">Contact Name</label>
          <input type="text" name="contact_name" class="form-control" required>
        </div>

        <!--  Contact Phone (10 digits only) -->
        <div class="mb-3">
          <label class="form-label">Contact Phone</label>
          <input type="text"
                 name="contact_phone"
                 class="form-control"
                 required
                 pattern="^[0-9]{10}$"
                 maxlength="10"
                 title="Please enter exactly 10 numeric digits."
                 oninput="this.value=this.value.replace(/[^0-9]/g,'');">
        </div>

        <!-- Contact Email -->
        <div class="mb-3">
          <label class="form-label">Contact Email</label>
          <input type="email" name="contact_email" class="form-control" required>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-success">Submit</button>
        <a href="<?= FRONTEND_BASE_URL ?>/Admin_Panel/posts.php" class="btn btn-secondary">Back</a>
      </form>
    </div>
  </div>
</div>

<script src="assets/bootstrap_5/js/bootstrap.bundle.min.js"></script>
<?php include 'include/footer.php'; ?>
</body>
</html>
