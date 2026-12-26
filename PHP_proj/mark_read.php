<?php
session_start();

include "db_connection.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    // Mark as read
    $conn->query("UPDATE announcements SET status='read' WHERE id=$id");
}

// Redirect back
header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
