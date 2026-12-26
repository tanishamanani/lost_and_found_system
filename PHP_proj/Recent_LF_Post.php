<?php include 'include/header.php'; ?>
<?php

require_once __DIR__ . '/config.php';
include 'db_connection.php';

// --- Handle Search and Filters ---
$filter = isset($_GET['filter']) ? $_GET['filter'] : "all"; 
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// Pagination setup
$limit = 6; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Build WHERE conditions
$where = [];
$where[] = "status = 'approved'"; //  Only approved posts shown

if ($filter !== "all") {
    $where[] = "item_type = '" . $conn->real_escape_string($filter) . "'";
}
if (!empty($search)) {
    $safeSearch = $conn->real_escape_string($search);
    $where[] = "(title LIKE '%$safeSearch%' OR description LIKE '%$safeSearch%' OR location LIKE '%$safeSearch%')";
}
$whereSql = count($where) ? "WHERE " . implode(" AND ", $where) : "";

// Fetch posts
$sql = "SELECT * FROM lost_and_found $whereSql ORDER BY lf_id DESC LIMIT $start, $limit";
$result = $conn->query($sql);

// Count total posts for pagination
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM lost_and_found $whereSql");
$totalRow = $totalResult->fetch_assoc();
$totalPosts = $totalRow['total'];
$totalPages = ceil($totalPosts / $limit);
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

<div class="container mt-5">
  <h2 class="mb-4 text-center">Recent Lost & Found Posts</h2>

  <!--  Search and Filters -->
  <div class="col-md-6 offset-md-3">
  <form method="get" class="row mb-4">
    <div class="input-group">
      <input type="text" name="search" class="form-control" placeholder="Search by title, description, location..." 
             value="<?= htmlspecialchars($search) ?>">
			 <div class="input-group-append">
                      <button type="submit" class="btn btn-primary">Search</button>
                  </div>
    </div>
</div>
<center>
    <div class="col-md-6 text-center">
      <div class="btn-group" role="group">
        <a href="?filter=all&search=<?= urlencode($search) ?>" 
           class="btn btn-outline-primary <?= ($filter == 'all') ? 'active' : '' ?>">All</a>
        <a href="?filter=Lost&search=<?= urlencode($search) ?>" 
           class="btn btn-outline-danger <?= ($filter == 'Lost') ? 'active' : '' ?>">Lost</a>
        <a href="?filter=Found&search=<?= urlencode($search) ?>" 
           class="btn btn-outline-success <?= ($filter == 'Found') ? 'active' : '' ?>">Found</a>
      </div>
    </div></center>
  </form><br>

  <div class="row">
    <?php if ($result->num_rows > 0): ?>
      <?php while($row = $result->fetch_assoc()): ?>
        <?php
          // Handle multiple images
          $images = explode(",", $row['images']);
          $firstImage = !empty(trim($images[0])) ? trim($images[0]) : '';
          $imageUrl = resolve_image_url($firstImage);
        ?>
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm h-100">
            
            <img src="<?= htmlspecialchars($imageUrl) ?>" 
                 alt="Lost & Found Image" 
                 class="card-img-top img-fluid img-thumbnail"
                 style="height: 200px; object-fit: cover;">
            
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($row['title']) ?></h5>
              <p class="card-text"><?= substr(htmlspecialchars($row['description']), 0, 80) ?>...</p>
              <p class="<?= $row['item_type'] === 'Lost' ? 'status-lost text-danger fw-bold' : 'status-found text-success fw-bold' ?>">
                <?= htmlspecialchars($row['item_type']) ?>
              </p>
              <a href="post_details.php?lf_id=<?= $row['lf_id']; ?>" class="btn btn-info btn-sm">View Details</a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="col-12 text-center">
        <p class="text-muted">No posts found.</p>
      </div>
    <?php endif; ?>
  </div>

  <!-- Pagination -->
  <div class="mt-4">
    <nav>
      <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
            <a class="page-link" href="?filter=<?= $filter ?>&search=<?= urlencode($search) ?>&page=<?= $i; ?>">
              <?= $i; ?>
            </a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  </div>
</div>

<?php include 'include/footer.php'; ?>

</body>
</html>
