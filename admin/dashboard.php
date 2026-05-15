<?php
session_start();
include "../config.php";
if ($_SESSION['role'] != 'admin') { header("Location: index.html"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="dashboard">
  <div class="card">
    <h5>Rooms</h5>
    <p>Manage hotel rooms.</p>
    <a href="rooms.php">Go</a>
  </div>
  <div class="card">
    <h5>Reservations</h5>
    <p>View and control reservations.</p>
    <a href="reservations.php">Go</a>
  </div>
  <div class="card">
    <h5>Users</h5>
    <p>Manage registered users.</p>
    <a href="users.php">Go</a>
  </div>
</div>
</body>
</html>
