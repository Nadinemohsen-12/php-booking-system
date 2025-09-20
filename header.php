<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<html>

 <style>
     @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap');

* {
    padding: 0;
    margin: 0;
    box-sizing: border-box;
}

body {
    font-family: "Quicksand", sans-serif;
}

ul {
    list-style: none;
}

a {
    text-decoration: none;
}

/* Header + Navbar */


#navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    margin: auto;
    background-color: #2c6468ff;
}

#navbar .logo {
    color: #fff;
    text-decoration: none;
    font-size: 32px;
    letter-spacing: 3px;
    font-weight: 700;
    margin: 15px;
}

#navbar ul {
    display: flex;
    margin-right: 50px;
}

#navbar ul li a {
    padding: 15px 20px;
    color: white;
    font-weight: 500;
    font-size: 18px;
    transition: 0.3s ease;
}

#navbar ul li a:hover {
    border-bottom: 2px solid #e4b95e;
    color: #e4b95e;
}

header * {
    z-index: 10;
}





     </style>
<header>
    <div id="navbar">
        <a class="logo" href="#">Dream Agency</a>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php?display_packages=1">Packages</a></li>
                <li><a href="#about-us">About Us</a></li>
                <li><a href="#contact-us">Contact Us</a></li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- If logged in -->
                    <li><a href="user_info.php">My Profile</a></li>
                    <li><a href="logout.php">Log out</a></li>
                <?php else: ?>
                    <!-- If NOT logged in -->
                    <li><a href="index2.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
</html>