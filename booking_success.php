<?php   
session_start();
require_once "dbconnection.php";
require_once "selectq.php";


if ($_SERVER['REQUEST_METHOD'] == "GET" && isset($_GET['booking_id'])) {
$booking_id = $_GET['booking_id'] ;
// hn3ml fetch ll data bta3t el hagz 3shan n3ml display
$booking = get_booking_info($booking_id);

}






?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Booking Confirmation</title>
   <link rel="stylesheet"  href="css/booking_style.css">
</head>
<body>
  <div class="confirmation-card">
    <h1>Booking Submitted!</h1>
    <p class="detail"><span class="label">Booking NO.:</span> <?=($booking['id']) ?></p>
    <p class="detail"><span class="label">User Name:</span> <?=($booking['user_name']) ?></p>
    <p class="detail"><span class="label">Email:</span> <?= ($booking['email']) ?></p>
    <p class="detail"><span class="label">Phone:</span> <?=($booking['phone_number']) ?></p>
    <p class="detail"><span class="label">Booking Date:</span> <?=($booking['booking_date']) ?></p>
    <p class="detail"><span class="label">Status: </span><?= ($booking['status']) ?></p>
    <a href="index.php" class="btn-home">Go to Home</a>
  </div>
</body>
</html>

