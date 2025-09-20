<?php

require_once "dbconnection.php";

function delete_book($booking_id,$user_id){
    $conn = get_db_connect();
    $sql = "DELETE FROM bookings WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $booking_id, $user_id);

    if ($stmt->execute()) {
        header("Location: user_info.php?msg=Booking deleted");
    } else {
        echo "Error deleting booking.";
    }
}


?>
