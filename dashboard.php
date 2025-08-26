<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: auth/login.php");
    exit();
}
?>
<h1>Welcome, Admin</h1>
<a href="students/add.php">Add Student</a> |
<a href="students/view.php">View Students</a> |
<a href="auth/logout.php">Logout</a>
