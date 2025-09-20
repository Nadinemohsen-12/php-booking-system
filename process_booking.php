<?php
session_start();
require_once "dbconnection.php";
require_once "updateq.php";
//el user lazm ykon logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['auth_message'] = "You are not logged in. Please log in or register to continue.";
    header('Location: index2.php'); //el mfrod ykon fe option register fel login 
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['date_id']) && isset($_POST['package_id'])) {
    
    
    $user_id = $_SESSION['user_id']; 
    $package_id =intval( $_POST['package_id'] );
    $full_name = $_POST['full_name'] ?? '';
    $email = $_SESSION['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $payment_method = $_POST['payment_method'] ?? 'credit_card';
    $date_id =intval( $_POST['date_id']);
    $booking_date = date('Y-m-d'); 
    $status = "confirmed";
    
    //validations
    $errors = [];
   // if (!$user_id) $errors[] = "User not logged in.";
    // if (!$package_id) $errors[] = "Package not selected.";
     if (empty($full_name)) {
        $errors[] = 'Full Name is required.';
    }
   
    if (!empty($phone) && !preg_match('/^\d+$/', $phone)){
         $errors[] = 'Valid phone number is required.';
    }
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $_POST;
        header('Location: booking.php');
        exit();
    }

    // insert 
    $conn = get_db_connect();
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, package_id, booking_date, status, payment_method, user_name, email, phone_number, package_date_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?,?)");
    $stmt->bind_param( "iissssssi", $user_id,$package_id, $booking_date, $status,$payment_method,$full_name, $email, $phone, $date_id);


    if ($stmt->execute()) {
        $booking_id = $stmt->insert_id;
        // $_SESSION['booking_id'] = $stmt->insert_id;
        $availability = update_booked_rooms($date_id);
       if (isset($availability['error'])) {
       echo $availability['error'];
       exit();
}
       header("Location: booking_success.php?booking_id=" . $booking_id);
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
    


}
?>
