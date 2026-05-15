<?php
session_start();
include "config.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_id = $_POST['room_id']; $check_in = $_POST['check_in']; $check_out = $_POST['check_out']; $user_id = $_SESSION['user_id'];
    $sql = "INSERT INTO reservations (user_id, room_id, check_in, check_out) VALUES ('$user_id','$room_id','$check_in','$check_out')";
    if ($conn->query($sql)) {
        $conn->query("UPDATE rooms SET status='booked' WHERE id='$room_id'");
        $success = "Reservation successful!";
    } else { $error = "Error: " . $conn->error; }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Reserve Room</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<form method="post">
  <h2>Reserve a Room</h2>
  <?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
  <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
  <select name="room_id">
    <?php
    $rooms = $conn->query("SELECT * FROM rooms WHERE status='available'");
    while ($r = $rooms->fetch_assoc()) {
      echo "<option value='{$r['id']}'>Room {$r['room_number']} - {$r['type']} ({$r['price']})</option>";
    }
    ?>
  </select>
  <input type="date" name="check_in" required>
  <input type="date" name="check_out" required>
  <button type="submit">Reserve</button>
</form>
</body>
</html>
