<?php
session_start();
include "../config.php";
if ($_SESSION['role'] != 'admin') { header("Location: index.html"); exit; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_number = $_POST['room_number'];
    $type = $_POST['type'];
    $price = $_POST['price'];
    $sql = "INSERT INTO rooms (room_number, type, price) VALUES ('$room_number','$type','$price')";
    $conn->query($sql);
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Rooms</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<h2 style="text-align:center; margin-top:20px;">Manage Rooms</h2>
<form method="post">
  <input type="text" name="room_number" placeholder="Room Number" required>
  <input type="text" name="type" placeholder="Type" required>
  <input type="number" step="0.01" name="price" placeholder="Price" required>
  <button type="submit">Add Room</button>
</form>

<table border="1" style="width:80%; margin:20px auto; border-collapse:collapse;">
  <tr><th>ID</th><th>Room Number</th><th>Type</th><th>Price</th><th>Status</th></tr>
  <?php
  $rooms = $conn->query("SELECT * FROM rooms");
  while ($r = $rooms->fetch_assoc()) {
    echo "<tr><td>{$r['id']}</td><td>{$r['room_number']}</td><td>{$r['type']}</td><td>{$r['price']}</td><td>{$r['status']}</td></tr>";
  }
  ?>
</table>
</body>
</html>
