<?php
session_start();
include "../config.php";
if ($_SESSION['role'] != 'admin') { header("Location: ../login.php"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Reservations</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<h2 style="text-align:center; margin-top:20px;">Reservations</h2>
<table border="1" style="width:90%; margin:20px auto; border-collapse:collapse;">
  <tr><th>ID</th><th>User</th><th>Room</th><th>Check-in</th><th>Check-out</th></tr>
  <?php
  $sql = "SELECT reservations.*, users.username, rooms.room_number 
          FROM reservations 
          JOIN users ON reservations.user_id = users.id 
          JOIN rooms ON reservations.room_id = rooms.id";
  $res = $conn->query($sql);
  while ($row = $res->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['username']}</td>
            <td>Room {$row['room_number']}</td>
            <td>{$row['check_in']}</td>
            <td>{$row['check_out']}</td>
          </tr>";
  }
  ?>
</table>
</body>
</html>
