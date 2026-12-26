<?php include 'include/header.php'; ?>
<?php

require_once __DIR__ . '/config.php';
include 'db_connection.php';

// Validate lf_id
if (!isset($_GET['lf_id']) || !is_numeric($_GET['lf_id'])) {
    die("Invalid post ID.");
}
$lf_id = intval($_GET['lf_id']);

// Fetch record
$sql = "SELECT * FROM lost_and_found WHERE lf_id = $lf_id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Post not found.");
}
$row = $result->fetch_assoc();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Post Details</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <style>
    .navbar ul {
  list-style-type: none !important;
  padding-left: 0;
  margin: 0;
  display: flex;
  gap: 40px;
}

.navbar ul li {
  display: inline-block;
}

.navbar ul li a {
  color: #fff;
  text-decoration: none !important;
  font-weight: 500;
  padding: 10px 15px;
  transition: 0.3s;
}

.navbar ul li a:hover {
  background: rgba(255, 255, 255, 0.2);
  border-radius: 5px;
}
</style>
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="card shadow-lg">
    <div class="card-body">
      <h2 class="card-title text-primary mb-3"><?php echo htmlspecialchars($row['title']); ?></h2>
      <p><strong>Type:</strong> <?php echo htmlspecialchars($row['item_type']); ?></p>
      <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
      <p><strong>Color:</strong> <?php echo htmlspecialchars($row['color']); ?></p>
      <p><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>
      <p><small class="text-muted">Posted on: <?php echo htmlspecialchars($row['created_at']); ?></small></p>

      <!--  Multiple Images Support -->
      <?php if (!empty($row['images'])): ?>
        <div class="mt-4 text-center">
          <h5 class="text-secondary mb-3">Uploaded Images</h5>
          <div class="d-flex flex-wrap justify-content-center gap-3">
            <?php
              // Split images (comma separated)
              $imagePaths = explode(",", $row['images']);
              foreach ($imagePaths as $img) {
                  $img = trim($img);
                  if (!empty($img)) {
                      echo '<img src="' . htmlspecialchars(resolve_image_url($img)) . '" 
                               alt="Lost and Found Image" 
                               class="img-fluid rounded border shadow-sm m-2" 
                               style="max-height: 200px;">';
                  }
              }
            ?>
          </div>
        </div>
      <?php endif; ?>

      <!--  Contact Information -->
      <hr class="my-4">
      <h4 class="text-dark">Contact Information</h4>
      <p><strong>Name:</strong> <?php echo htmlspecialchars($row['contact_name']); ?></p>
      <p><strong>Phone:</strong> <?php echo htmlspecialchars($row['contact_phone']); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($row['contact_email']); ?></p>

      <!--  Back to Posts button -->
      <div class="mt-4">
        <a href="Recent_LF_Post.php" class="btn btn-secondary">&larr; Back to Posts</a>
      </div>
    </div>
  </div>
</div>

<?php include 'include/footer.php'; ?>

</body>
</html>
