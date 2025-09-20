<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "dbconnection.php";
require_once "selectq.php"; 
require_once "updateq.php";
require_once "deleteq.php";

$bookings = get_user_bookings();

$user_id = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['name'] ?? "Guest";
$user_email = $_SESSION['email'] ?? "Not set";


if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['delete_book'])) {

    $booking_id = intval($_POST['booking_id']);
    delete_book($booking_id,$user_id);
}


?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <?php include "header.php"; ?>
<link rel="stylesheet" href="css/user_dashboard.css" />
</head>
<body>
<div class="container">

<div class="user-card">
<div class="avatar"><?= strtoupper(substr($user_name, 0, 1)) ?></div>
<div class="user-info">
    <h3><?=($user_name) ?></h3>
    <p>Email: <?= ($user_email) ?></p>
    <p>User ID: <?= ($user_id) ?></p>
</div>
</div>


<h2>My Bookings</h2>
<?php if (empty($bookings)) : ?>
<p style="text-align:center; color:#777;">No bookings yet.</p>
<?php else : ?>
<table>
<thead>
<tr>
<th>Booking ID</th>
<th>Date</th>
<th>Status</th>
<th>Payment</th>
<th>Phone</th>
<th>Action</th>

</tr>
</thead>
<tbody>
<?php foreach ($bookings as $booking) : ?>
<tr>
<td><?= ($booking['id']) ?></td>
<td><?= ($booking['booking_date']) ?></td>
<td><span class="status <?= strtolower($booking['status']) ?>"><?= ($booking['status']) ?></span></td>
<td><?= ($booking['payment_method']) ?></td>
<td><?=($booking['phone_number']) ?></td>
<td>
<form method="POST" style="display:inline;" action="update_form.php">
    <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
    <button type="submit" name="update" class="btn btn-update" >Update</button>
</form>
<form method="POST" style="display:inline;" >
    <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
    <button type="submit" name="delete_book" class="btn btn-delete" onclick="return confirm('Delete this booking?')">Delete</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
    <?php endif; ?>
</div>
</body>
</html>
