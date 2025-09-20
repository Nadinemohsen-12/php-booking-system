<?php
session_start();
require_once "dbconnection.php";
require_once "selectq.php";


$packages = get_all_packages();

?>




<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">

<head>
    <title>Dream Agency</title>
    <!--Style Link-->
    <link rel="stylesheet" href="css/TMA1.css" />
    <!--Fontawsome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <!--Navbar start-->
    <div class="navbars">
        <a class="logos" href="#">Dream Agency</a>
        <nav>
            <ul>
                <li><a href="index.php">Home</a> </li>
                <li><a href="index.php?display_packages=1">Packages</a></li>
                <li><a href="index.php#about-us">About Us</a> </li>
                <li><a href="index.php#contact-us">Contact Us</a> </li>

            </ul>
        </nav>
    </div>
<section class="categories" id="categories">
     <h2 class="title">Our packages</h2>
 <div class="con">
    <?php foreach ($packages as $package): ?>
            <div class="card">
                <div class="images">
                <img src="<?php echo ($package['image']); ?>" alt="<?php echo ($package['title']); ?>">
                    </div>
                      <div class="info">
                        <h3><?php echo $package['title']; ?></h3>
                        <p><?php echo $package['description']; ?></p>
                        <h2><?php echo $package['price']; ?></h2>
                         <strong class="project-title">
                             <form method="GET" action="package.php">
                             <input type="hidden" name="package_id" value="<?php echo $package['id']; ?>">
                             <button type="submit" name="show_package" class="btn btn-secondary">Book Now</button>
                             
                        </form>
                        
                    </strong>

                </div>
            </div>
    <?php endforeach; ?>
  </div>
    </body>

</html>
<!--Categories End-->