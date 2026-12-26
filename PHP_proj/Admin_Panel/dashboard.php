<?php
include '../db_connection.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}

// Fetch quick stats
$total_users = $conn->query("SELECT COUNT(*) as count FROM users_log WHERE user_id != 9999")->fetch_assoc()['count'];
$total_posts = $conn->query("SELECT COUNT(*) as count FROM lost_and_found")->fetch_assoc()['count'];
$pending_posts = $conn->query("SELECT COUNT(*) as count FROM lost_and_found WHERE status='pending'")->fetch_assoc()['count'];
$total_admins = $conn->query("SELECT COUNT(*) as count FROM admin_users")->fetch_assoc()['count'];

// Fetch recent users (last 5)
$recent_users = $conn->query("SELECT * FROM users_log WHERE user_id != 9999 ORDER BY user_id DESC LIMIT 5");

// Fetch recent pending posts (last 5)
$recent_posts = $conn->query("SELECT l.*, u.fullname 
                              FROM lost_and_found l
                              JOIN users_log u ON l.user_id=u.user_id
                              WHERE l.status='pending'
                              ORDER BY l.lf_id DESC LIMIT 5");
?>

<?php include 'include/header.php'; ?>
<?php include 'include/sidebar.php'; ?>

<!-- Main Content Wrapper -->
    <div class="container mt-5">
        <!-- Quick Summary Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card text-center p-3 bg-primary text-white">
                    <h5>Total Users</h5>
                    <h3><?= $total_users ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3 bg-warning text-white">
                    <h5>Pending Posts</h5>
                    <h3><?= $pending_posts ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3 bg-success text-white">
                    <h5>Total Posts</h5>
                    <h3><?= $total_posts ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3 bg-secondary text-white">
                    <h5>Total Admins</h5>
                    <h3><?= $total_admins ?></h3>
                </div>
            </div>
        </div>

        <!-- Recent Registered Users -->
        <h4 class="mb-3">Recent Registered Users</h4>
        <div class="table-responsive">
        <table class="table table-bordered table-striped">
        <thead class="table-dark">
            
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if($recent_users->num_rows > 0): ?>
                    <?php while($user = $recent_users->fetch_assoc()): ?>
                        <tr>
                            <td><?= $user['user_id'] ?></td>
                            <td><?= htmlspecialchars($user['fullname']) ?></td>
                            <td><?= htmlspecialchars($user['username']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= htmlspecialchars($user['contact_no']) ?></td>
                            <td><?= $user['status'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center">No users found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>

<!-- Recent Pending Posts -->
        <h4 class="mb-3">Recent Pending Posts</h4>
        <div class="table-responsive">
        <table class="table table-bordered table-striped">
        <thead class="table-dark">
                <tr>
                    <th>Post ID</th>
                    <th>User</th>
                    <th>Item Type</th>
                    <th>Title</th>
                    <th>Location</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if($recent_posts->num_rows > 0): ?>
                    <?php while($post = $recent_posts->fetch_assoc()): ?>
                        <tr>
                            <td><?= $post['lf_id'] ?></td>
                            <td><?= htmlspecialchars($post['fullname']) ?></td>
                            <td><?= htmlspecialchars($post['item_type']) ?></td>
                            <td><?= htmlspecialchars($post['title']) ?></td>
                            <td><?= htmlspecialchars($post['location']) ?></td>
                            <td><?= ucfirst($post['status']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center">No pending posts</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>


<?php include 'include/footer.php'; ?>
