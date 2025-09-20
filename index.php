<?php
require_once "dbconnection.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['display_packages'])) {
    header("Location: destinations.php");
    exit();
}  

?>




<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Travel</title>
    <!--Style Link-->
    <link rel="stylesheet" href="css/TMA1.css" />
    <!--Font Awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="Web.js"></script>
</head>

<body>
    <!--Header with Title and Logo Start-->
    <header>
        <div id="navbar">

            <a class="logo" href="#">Dream Agency</a>
            <nav>
                <ul>
                   
                    <li><a href="index.php">Home</a> </li>
                    <li><a href="index.php?display_packages=1">Packages</a></li>
                    <li><a href="#about-us">About Us</a> </li>
                    <li><a href="#contact-us">Contact Us</a> </li>

                     <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- If logged in -->
                    <li><a href="user_info.php">My Profile</a></li>
                    <li><a href="logout.php">Log out</a></li>
                   <?php else: ?>
                    <!-- If NOT logged in -->
                    <li><a href="index2.php">Login</a></li>
                <?php endif; ?>
                </ul>
            </nav>
        </div>
        <div class="content">
            <h1>Travel Around The World</h1>
            <p>
                Welcome to <span class="primary-text"> Dream Agency </span> we hope that you can find your favourite
                places here to tour around the world and discover it .
            </p>
            <a href="#" class="btn btn-primary">Search</a>
        </div>
    </header>
    
    <section class="categories" id="categories">
        <h2 class="title">Our packages</h2>
        <div class="con">
            <div class="card">
                <div class="image">
                    <img src="images/img-1.jpg" alt="Dubai photo" />
                </div>
                <div class="info">
                    <h3>Dubai Tour Packages</h3>
                    <p class="project">Enjoy the Emirates with unforgettable fun with our Dubai top selling packages!
                    </p>
                    <h2>BDT 10,900</h2>


                </div>
            </div>
            <div class="card">
                <div class="image">
                    <img src="images/img-2.jpg" alt="Delhi Photo" />
                </div>
                <div class="info">
                    <h3>Delhi Tour Packages</h3>
                    <p class="project"> Enjoy the Emirates with unforgettable fun with our Delhi top selling packages!
                    </p>
                    <h2>BDT 9,900</h2>
                </div>

            </div>
            <div class="card">
                <div class="image">
                    <img src="images/img-3.jpg" alt="Japan photo" />
                </div>
                <div class="info">
                    <h3>Japan Tour Packages</h3>
                    <p class="project"> Enjoy the Emirates with unforgettable fun with our Japan top selling packages!
                    </p>
                    <h2>BDT 11,900</h2>
                    <!-- <strong class="project-title">
                        <a class="Explore" href="Hardware.html">Book now </a>
                    </strong> -->

                </div>
            </div>
            <div class="card">
                <div class="image">
                    <img src="images/img-4.jpg" alt="Australia photo" />
                </div>
                <div class="info">
                    <h3>Australia Tour Packages</h3>
                    <p class="project">
                    <p>Enjoy the Emirates with unforgettable fun with our Australia top selling packages!</p>
                    <h2>BDT 13,900</h2>
                    <!-- <strong class="project-title">
                        <a class="Explore" href="Application.html">Book now </a>

                    </strong> -->

                </div>
            </div>
            <div class="card">
                <div class="image">
                    <img src="images/img-5.jpg" alt="China Photo" />
                </div>
                <div class="info">
                    <h3>China Tour Packages</h3>
                    <p class="project"> Enjoy the Emirates with unforgettable fun with our china top selling packages!
                    </p>
                    <h2>BDT 7,900</h2>
                    <!-- <strong class="project-title">
                        <a class="Explore" href="System.html">Book now </a>
                    </strong> -->
                </div>
            </div>
        </div>
        <div class="content"> <a href="packages.html" class="btn btn-primary">load more</a> </div>
    </section>















    <main>
        <!-- About  the Owner Section -->
        <section id="about-us">
            <div class="container">
                <div class="title">
                    <h2>About Us</h2>
                </div>
                <div class="about-content">
                    <div>
                        <p>Welcome to <span class="primary-text">Dream Agency </span>your trusted destination for tours.
                            Amazing Tours a Best tour Operator and Travel agent in Dubai. We are Tour Package, Hotel
                            booking.
                            Dubai Tours & Travel agent. </p>
                        <p> <span class="primary-text">Dream Agency </span>Find international and domestic tour packages
                            from Dubai at low
                            prices including best ... Travel Package | Honeymoon Package | Tour Package </p>
                        <a href="#" class=" btn btn-secondary">Read More</a>
                    </div>
                    <div>
                        <img src="images/flight.jpeg" alt="plane photo" />
                    </div>
                </div>
            </div>
        </section>
        <!--About the owner section End-->

        <!-- Vision and Mission Section  Start-->
        <section id="vision-mission">
            <div class="vision">
                <h2>Our Vision</h2>
                <p>To be your first choice in providing the best products that have the best quality that suit and help
                    you. And to be compatible with your daily life. Also to be a well-known website around the world.
                </p>

            </div>
            <div class="mission">
                <h2>Our Mission</h2>
                <p>To help the customers to buy everything they want smoothly and easily, as our website always shows
                    you the latest electronic devices at a reasonable price and great quality.</p>
            </div>
        </section>
        <!--vision and mission Section End-->

        <!--Contact Us Start -->
        <section id="contact-us">
            <div class="container">
                <h1>Contact Us</h1>
                <div class="contact-content">
                    <div class="contact-info">
                        <div>
                            <h3>ADDRESS</h3>
                            <p><i class="fa-solid fa-location-dot"></i> El-Shorouk City, AOU (Arab Open University),
                                Egypt</p>
                            <p><i class="fa-solid fa-phone"></i> Phone: 12345678990</p>
                            <p><i class="fa-regular fa-envelope"></i>Dream Agency.com</p>

                        </div>
                        <div>
                            <h3>Working Hours</h3>
                            <p>8:00 am to 11:00 pm on weekdays</p>
                            <p>11:00 am to 1:00 pm on weekends</p>
                        </div>
                        <div>
                            <h3>Follow Us</h3>
                            <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                            <a href="#"><i class="fa-brands fa-twitter"></i></a>
                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        </div>
                    </div>
                    <form>
                        <input type="text" id="name" name="name" placeholder="Full Name" required />
                        <input type="email" id="email" name="email" placeholder="Email Address" required />
                        <input type="text" id="subject" name="subject" placeholder="Subject" required />
                        <textarea id="Message" name="Message" cols="30" rows="5" placeholder=" Message"></textarea>
                        <button type="submit" class="btn">SEND MESSAGE</button>
                    </form>
                </div>
            </div>
        </section>
        <!--Contact US End-->
    </main>
    <!--footer start-->
    <footer id="footer">
        <p>Copyright &copy; 2024 All rights reserved | Made by <b><a href="#" target="_blank">Dream Agency</a></b></p>
    </footer>
    <!--footer End-->
</body>

</html>