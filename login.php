<?php
session_start();
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username']; $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id']; $_SESSION['role'] = $user['role'];
            if ($user['role'] == 'admin') { header("Location: admin/dashboard.php"); }
            else { header("Location: index.php"); }
        } else { $error = "Invalid password."; }
    } else { $error = "No user found."; }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>User Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<form method="post">
  <h2>User Login</h2>
  <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
  <input type="text" name="username" placeholder="Username" required>
  <input type="password" name="password" placeholder="Password" required>
  <button type="submit">Login</button>
  <p style="text-align:center;margin-top:10px;">No account? <a href="register.php">Register</a></p>
</form>
</body>
</html>
