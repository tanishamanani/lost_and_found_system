<?php
session_start();
session_unset();
session_destroy();

// Redirect back to admin_login.php with alert
echo "<script>
    alert('You have been logged out successfully!');
    window.location.href = '../admin_login.php';
</script>";
exit;
?>
