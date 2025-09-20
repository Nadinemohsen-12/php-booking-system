<?php
require_once "dbconnection.php";

function update_booked_rooms($date_id) {
    $conn = get_db_connect();
    $update_sql = "UPDATE package_dates  SET rooms_booked = rooms_booked + 1  WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("i", $date_id);

    if ($update_stmt->execute()) {
        return ["success" => true];
    } else {
        return ["error" => "Failed to update rooms."];
    }
}



function update_booking($booking_id, $full_name, $phone) {
    $conn = get_db_connect();
    $sql = "UPDATE bookings  SET user_name = ?, phone_number = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $full_name, $phone,$booking_id);
    if (!$stmt) {
        die("SQL error: " . $conn->error);
    }
    
    return $stmt->execute();
}





?>