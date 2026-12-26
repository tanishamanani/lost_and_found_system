<?php 
require_once __DIR__ . '/../config.php';
include 'db_connection.php';
$isLoggedIn = isset($_COOKIE['isLoggedIn']) && $_COOKIE['isLoggedIn'] == '1';
$fullname   = $_COOKIE['fullname'] ?? '';
$currentPage = basename($_SERVER['PHP_SELF']);

// notification count + latest 5
$user_id = $_COOKIE['user_id'] ?? 0;
$notifCount = 0;

if ($user_id) {
    // Count unread
    $stmt = $conn->prepare("SELECT COUNT(*) as cnt 
                            FROM announcements 
                            WHERE (user_id=? OR user_id IS NULL) AND status='unread'");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $notifCount = $stmt->get_result()->fetch_assoc()['cnt'];

    // Fetch latest 5
    $stmt2 = $conn->prepare("SELECT id, title, message, status, created_at 
                             FROM announcements 
                             WHERE user_id=? OR user_id IS NULL 
                             ORDER BY created_at DESC LIMIT 5");
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();
    $notifResult = $stmt2->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lost and Found System</title>
    <!-- Bootstrap 4  -->
    <link rel="stylesheet" href="..//css/bootstrap.min.css">
    <link rel="stylesheet" href="../styles1.css">

    <script src="../js/jquery.js"></script>
    <script src="../js/bootstrap.bundle.min.js"></script>

    <!--  Popper.js  -->
    <script src="../js/popper.min.js"></script>

    <style>
        /* User Dropdown */
        .user-dropdown {
            position: relative;
            display: inline-block;
        }
        .user-dropdown img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
        }

        /* Notification Badge */
        .notif-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: red;
            color: white;
            font-size: 12px;
            border-radius: 50%;
            padding: 2px 6px;
        }

        /* Dropdown Content */
        .user-dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            top: 45px;
            background: #fff;
            min-width: 220px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
            border-radius: 8px;
            z-index: 1000;
        }
        .user-dropdown-content span,
        .user-dropdown-content a {
            display: block;
            padding: 10px;
            color: #333;
            text-decoration: none;
        }
        .user-dropdown-content a:hover {
            background: #f1f1f1;
        }
        .show {
            display: block;
        }

        /* Navbar link spacing */
        .navbar-nav .nav-item {
            margin: 0 10px;
        }
        .navbar-nav .active .nav-link {
            font-weight: bold;
            color: #fff;
        }
        .notif-item.unread {
            font-weight: bold;
            background: #f8f9fa;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark w-100">
    <!-- Logo -->
    <a class="navbar-brand" href="index.php">
        <img src="logo.png" alt="Logo" style="height: 50px; width: auto;">
    </a>

    <!-- Hamburger button -->
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" 
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button> 



    <!-- Navbar links -->
    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav text-center">
            <li class="nav-item <?= ($currentPage == 'index.php') ? 'active' : '' ?>">
                <a class="nav-link" href="index.php">Home</a>
            </li>
            <li class="nav-item <?= ($currentPage == 'Recent_LF_Post.php') ? 'active' : '' ?>">
                <a class="nav-link" href="Recent_LF_Post.php">Recent Posts</a>
            </li>
            <li class="nav-item <?= ($currentPage == 'LF_report.php') ? 'active' : '' ?>">
                <a class="nav-link" href="LF_report.php">Report</a>
            </li>
            <li class="nav-item <?= ($currentPage == 'contact_us.php') ? 'active' : '' ?>">
                <a class="nav-link" href="contact_us.php">Contact</a>
            </li>
        </ul>
    </div>

    <!-- User/Login -->
    <div class="d-flex align-items-center pr-3">
        <?php if ($fullname): ?>
            <div class="user-dropdown">
                <img src="<?= FRONTEND_BASE_URL ?>/user.png" id="userIcon" alt="User">
                <?php if ($notifCount > 0): ?>
                    <span class="notif-badge"><?= $notifCount ?></span>
                <?php endif; ?>
                <div class="user-dropdown-content" id="userMenu">
                    <span><strong>Welcome, <?= htmlspecialchars($fullname); ?></strong></span>
                    
                    <!-- Notifications dropdown inside user menu -->
                    <div class="border-top border-bottom">
                        <strong class="d-block p-2">Notifications</strong>
                        <?php if ($user_id && $notifResult->num_rows > 0): ?>
                            <?php while($row = $notifResult->fetch_assoc()): ?>
                                <a href="mark_read.php?id=<?= $row['id'] ?>" 
                                   class="notif-item <?= ($row['status']=='unread'?'unread':'') ?>">
                                   <?= htmlspecialchars($row['title']) ?><br>
                                   <small class="text-muted"><?= $row['created_at'] ?></small>
                                </a>
                            <?php endwhile; ?>
                            <a href="notifications.php" class="text-center d-block p-2">View All</a>
                        <?php else: ?>
                            <span class="d-block p-2 text-muted">No notifications</span>
                        <?php endif; ?>
                    </div>

                    <a href="user_dashboard.php">Dashboard</a>
                    <a href="<?= FRONTEND_BASE_URL ?>/include/logout.php">Logout</a>
                </div>
            </div>
        <?php else: ?>
            <a class="btn btn-primary ml-2" href="LR2.php">Login / Register</a>
        <?php endif; ?>
    </div>
</nav>

<script>
    // Toggle user menu
    document.getElementById("userIcon")?.addEventListener("click", function() {
        document.getElementById("userMenu").classList.toggle("show");
    });

    // Close menu if clicked outside
    window.onclick = function(e) {
        if (!e.target.matches('#userIcon')) {
            let menu = document.getElementById("userMenu");
            if (menu && menu.classList.contains('show')) {
                menu.classList.remove('show');
            }
        }
    };
</script>
</body>
</html>
