<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Marimar Hotel & Resort</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar">
  <div><a href="index.php">Marimar Hotel</a></div>
  <div>
    <a href="index.php">Home</a>
    <a href="reserve.php">Reserve</a>
    <a href="logout.php">Logout</a>
  </div>
</nav>

<header>
  <h1>Welcome to Marimar Hotel</h1>
  <p>Book your stay with us today.</p>
  <a href="reserve.php" class="btn">Book Now</a>
</header>
</body>
</html>
