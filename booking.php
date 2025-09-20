<?php
session_start();
require_once "dbconnection.php";
require_once "selectq.php";

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['date_id']) && isset($_POST['package_id'])) {
    $date_id = intval($_POST['date_id']);
    $package_id = intval($_POST['package_id']);
} else {
    die("Package date is not specified.");
}

    //fetch ll date info from DB
     $date_data = get_date_info($date_id);
    // fetch ll package info from DB 
    $package= get_package_info( $package_id);



?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Book Travel Package</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
</head>
<body>
  <div class="container my-5">
<div class="row">
  
  <div class="col-lg-4">
    <div class="card shadow-sm">
        <img src="<?php echo $package['image']; ?>" alt="<?php echo $package['title']; ?>"  class="card-img-top">
      
      <div class="card-body">
        <h5 class="card-title"><?php echo $package['title']; ?></h5>
        <p class="card-text">Location: <?php echo $package['location']; ?></p>
        <hr>
        <p><strong>Check-in:</strong> <?php echo date("F j, Y", strtotime($date_data['start_date'])); ?></p>
        <p><strong>Check-out:</strong> <?php echo date("F j, Y", strtotime($date_data['end_date'])); ?></p>

        <hr>
        <h5>Total: <?php echo $package['price']; ?> EGP</h5>
      </div>
    </div>
  </div>


  <div class="col-lg-8">
    <form action="process_booking.php" method="POST" class="p-4 border rounded shadow-sm bg-white">
      <h4 class="mb-3">Enter Your Details</h4>
  
      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="full_name" class="form-control" required
          oninvalid="this.setCustomValidity('Please enter your name')"
          oninput="this.setCustomValidity('')">
      </div>

      <div class="mb-3">
        <label class="form-label">Phone Number</label>
        <input type="text" name="phone" class="form-control" required
          oninvalid="this.setCustomValidity('Please enter your phone number')"
          oninput="this.setCustomValidity('')">
      </div>

      
      <div class="mb-3">
        <label class="form-label">Payment Method</label>
        <select name="payment_method" class="form-select">
          <option value="online">Credit Card</option>
          <option value="on-site">Cash</option>
        </select>
      </div>
      
      <input type="hidden" name="date_id" value="<?php echo $date_id; ?>">
      <input type="hidden" name="package_id" value="<?php echo $package_id; ?>">
      <button type="submit" class="btn btn-primary w-100" name="insert_booking">Confirm Booking</button>
    </form>
  </div>
</div>
</div>

</body>
</html>






