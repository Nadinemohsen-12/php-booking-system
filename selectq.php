<?php
require_once "dbconnection.php";




function get_all_packages(){
$all_packages = [];
$conn = get_db_connect();
$stmt = $conn->prepare("SELECT * FROM packages ");
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
       $all_packages[] = $row;
    }

     return $all_packages;


}



function get_package_info($package_id){

$conn = get_db_connect();
$stmt = $conn->prepare("SELECT * FROM packages WHERE id = ?");
$stmt->bind_param("i", $package_id);
$stmt->execute();
$result = $stmt->get_result();


if ($result->num_rows === 0) {
        return null; 
    }

   return $result->fetch_assoc();


}


function get_package_dates($package_id){

     // Fetch all available dates for this package
     $available_dates = [];
     $conn = get_db_connect();
     $stmt_dates = $conn->prepare("SELECT * FROM package_dates WHERE package_id = ? AND rooms_booked < total_rooms ORDER BY start_date ASC
    ");
    $stmt_dates->bind_param("i", $package_id);
    $stmt_dates->execute();
    $dates_result = $stmt_dates->get_result();

    while ($row = $dates_result->fetch_assoc()) {
    $available_dates[] = $row;
    }

    return $available_dates;
}

function get_date_info($date_id){
  

$conn = get_db_connect();
$stmt = $conn->prepare("SELECT * FROM package_dates WHERE id = ?");
$stmt->bind_param("i", $date_id);
$stmt->execute();
$date_result = $stmt->get_result();

if ($date_result->num_rows === 0) {
    echo "Date not found.";
    exit();
}

     return $date_result->fetch_assoc();
}
    

function get_booking_info($booking_id){
$conn = get_db_connect();
$stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ?");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Booking not found.";
    exit();
}
     return $result->fetch_assoc();

}

function get_user_bookings(){
    if (!isset($_SESSION['user_id'])) {
        return [];
    }
    $user_id = $_SESSION['user_id'];
    $conn = get_db_connect();
    $sql = "SELECT id, booking_date, status, payment_method, phone_number, user_name
            FROM bookings 
            WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("SQL prepare failed: " . $conn->error);
    }
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $bookings = [];
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }

    return $bookings; 
}

?>