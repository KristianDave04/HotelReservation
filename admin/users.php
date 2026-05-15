<?php
session_start();
include "../config.php";
if ($_SESSION['role'] != 'admin') { header("Location: index.html"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Users</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<h2 style="text-align:center; margin-top:20px;">Users</h2>
<table border="1" style="width:80%; margin:20px auto; border-collapse:collapse;">
  <tr><th>ID</th><th>Username</th><th>Role</th></tr>
  <?php
  $users = $conn->query("SELECT * FROM users");
  while ($u = $users->fetch_assoc()) {
    echo "<tr><td>{$u['id']}</td><td>{$u['username']}</td><td>{$u['role']}</td></tr>";
  }
  ?>
</table>
</body>
</html>
