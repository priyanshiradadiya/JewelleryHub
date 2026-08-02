<?php
session_start();
session_destroy();
session_start();

include 'db.php';

// Update admin password to plain text admin123
mysqli_query($conn, "UPDATE admins SET password='admin123' WHERE username='admin'");

echo "✅ Session cleared and password reset to plain text.<br>";
echo "✅ Now go to: <a href='admin_login.php'>Admin Login</a>";
?>
