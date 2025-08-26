<?php
session_start();
include('../config/db.php');

$username = $_POST['username'];
$password = hash('sha256', $_POST['password']);

$query = $conn->prepare("SELECT * FROM admin WHERE username = ? AND password = ?");
$query->bind_param("ss", $username, $password);
$query->execute();

$result = $query->get_result();
if ($result->num_rows === 1) {
    $_SESSION['admin'] = $username;
    header("Location: ../dashboard.php");
} else {
    echo "Invalid credentials!";
}
?>