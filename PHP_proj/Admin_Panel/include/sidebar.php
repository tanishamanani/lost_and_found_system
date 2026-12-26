<?php
// Detect current page for active highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- Sidebar -->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <div class="sidebar-wrapper">
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" role="menu">

        <!-- Dashboard Link -->
        <li class="nav-item">
          <a href="dashboard.php" class="nav-link <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
            <i class="nav-icon bi bi-speedometer2"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <!-- Users -->
        <li class="nav-item">
          <a href="users.php" class="nav-link <?= ($current_page == 'users.php') ? 'active' : '' ?>">
            <i class="nav-icon bi bi-people"></i>
            <p>Users</p>
          </a>
        </li>

        <!-- Insert -->
        <li class="nav-item">
          <a href="Admin_Insert.php" class="nav-link <?= ($current_page == 'Admin_Insert.php') ? 'active' : '' ?>">
            <i class="nav-icon bi bi-card-list"></i>
            <p>Insert Page</p>
          </a>
        </li>

        <!-- Posts -->
        <li class="nav-item">
          <a href="posts.php" class="nav-link <?= ($current_page == 'posts.php') ? 'active' : '' ?>">
            <i class="nav-icon bi bi-card-list"></i>
            <p>All Posts</p>
          </a>
        </li>

        <!-- Pending Posts -->
        <li class="nav-item">
          <a href="pending_posts.php" class="nav-link <?= ($current_page == 'pending_posts.php') ? 'active' : '' ?>">
            <i class="nav-icon bi bi-hourglass-split"></i>
            <p>Pending Posts</p>
          </a>
        </li>

        <!-- Announcements -->
        <li class="nav-item">
          <a href="announcements.php" class="nav-link <?= ($current_page == 'announcements.php') ? 'active' : '' ?>">
            <i class="nav-icon bi bi-megaphone"></i>
            <p>Announcements</p>
          </a>
        </li>

        <!-- Logout -->
        <li class="nav-item">
          <a href="include/logout.php" class="nav-link">
            <i class="nav-icon bi bi-box-arrow-right"></i>
            <p>Logout</p>
          </a>
        </li>

      </ul>
    </nav>
  </div>
</aside>
