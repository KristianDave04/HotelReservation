<?php
session_start();
include "../config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username']; $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE username='$username' AND role='admin'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id']; $_SESSION['role'] = $user['role'];
            header("Location: dashboard.php");
        } else { echo "Invalid password."; }
    } else { echo "No admin found."; }
}
?>
