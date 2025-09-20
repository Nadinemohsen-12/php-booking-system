<?php
session_start();
require_once "dbconnection.php";
require_once "selectq.php";

$available_dates = [];
if ($_SERVER['REQUEST_METHOD'] == "GET" && isset($_GET['package_id'])) {
    $package_id = intval($_GET['package_id']);
    $package = get_package_info($package_id);
    if (!$package) {
    die("Package not found.");
    }

    $available_dates = get_package_dates($package_id);

}


?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Package Dates</title>
     <link rel="stylesheet" href="css/package.css" />
</head>
<body>

<div class="package-header">
    <h1><?php echo ($package['title']); ?></h1>
    <p><?php echo ($package['location']); ?></p>
    <img src="<?php echo ($package['image']); ?>" alt="<?php echo ($package['title']); ?>">
    <p><?php echo ($package['description']); ?></p>
    <p >Price of the Package: <?php echo ($package['price']); ?></p>
</div>

<h2 style="text-align:center;">Available Dates</h2>
<div class="dates-container">
    <?php foreach ($available_dates as $date): ?>
            <div class="date-card">
                <?php echo date("F j, Y", strtotime($date['start_date']))."<br>" . " to " .date("F j, Y", strtotime($date['end_date'])); ?> <br>
        <form method="POST" action="booking.php">
                <input type="hidden" name="date_id" value="<?php echo $date['id']; ?>">
                <input type="hidden" name="package_id" value="<?php echo $package_id; ?>">
                <button type="submit" class="select-btn" >Book</button>
            </div>
        </form>
    <?php endforeach; ?>
</div>

</body>
</html>

