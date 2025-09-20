<?php
session_start();
require_once "dbconnection.php";
require_once "updateq.php";
require_once "selectq.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $booking_id = intval($_POST['booking_id']);
    $booking = get_booking_info($booking_id);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_update'])) {
    $booking_id = intval($_POST['booking_id']);
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    

    if (update_booking($booking_id, $full_name, $phone)) {
        header("Location: user_info.php?msg=Booking updated successfully");
        exit;
    } else {
        echo "Error updating booking.";
    }
}


?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="css/edit_form.css" />
</head>
<body>
        
<div class="edit-booking-form">
    <h3>Edit Booking</h3>
    <form method="POST" action="">
        <input type="hidden" name="booking_id" value="<?= ($booking['id']) ?>">
        
        <label>Full Name:</label>
        <input type="text" name="full_name" value="<?= ($booking['user_name']) ?>" required>
        
        <label>Phone:</label>
        <input type="text" name="phone" value="<?= ($booking['phone_number']) ?>" required>
        
        <button type="submit" name="save_update">Save Changes</button>
    </form>
</div>

</body>
</html>
