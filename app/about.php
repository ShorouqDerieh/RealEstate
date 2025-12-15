<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/x-icon" href="images/logo.png">
    <meta charset="UTF-8">
    <title>About Us</title>
    <link href="styles/about.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <script type="module" src="https://cdn.jsdelivr.net/npm/ionicons@latest/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://cdn.jsdelivr.net/npm/ionicons@latest/dist/ionicons/ionicons.js"></script>
</head>
<body>
<nav>
    <input type="checkbox" id="check" >
    <label for="check" class="checkbtn" >
        <ion-icon id="icon" name="menu-outline"></ion-icon>
    </label>
    <a href="homepage.php" class="logo">
        <span class="main">Dwella</span>
        <span class="two">RealEstate</span>
    </a>
    <ul >
        <li>  <a class="active" href="homepage.php">Home</a></li>
        <li><a href="about.php">About Us</a></li>
        <li> <a  href="prop.php">Properties</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="agents.php">Agents</a></li>
        <?php
        if(isset($_SESSION['isMember'])&&$_SESSION['isMember']==1): ?>
            <li><a href="favourites.php">Favourite</a></li>
            <li><a href="logout.php">Log Out</a></li>
        <?php else: ?>
            <li><a  href="signin.php?redirect=homepage.php">Login</a></li>
            <li><a  href="signin.php#reg" onclick="register()">Sign in</a></li>
        <?php endif; ?>
    </ul>
</nav>
<div class="heading">
    <h1 >About Us</h1>
    <p>
        Discover the story behind our journey, our mission, and the passion that drives us to make a difference
    </p>
</div>
<Div class="container">
    <section class="about">
        <div class="about-image">
            <img src="images/bus2.avif">
        </div>
        <div class="content">
            <h2>We Put People First</h2>
            <p>
                Welcome to DWELLA! Our mission is to connect you with the perfect property that meets your needs and exceeds your expectations. Whether you’re searching for your dream home, a lucrative investment, or commercial space, we’re here to guide you every step of the way. With a deep understanding of the real estate market and a commitment to exceptional service, we aim to make your property journey seamless and rewarding. Let us help you find a place to call your own!
            </p>
        </div>
    </section>
    <div class="counters">
        <div>
        <div class="counter">
            <h1><span data-count="50">0</span></h1>
            <h3 style="white-space: nowrap">YEARS OF EXPERIENCE</h3>
        </div>
            <div class="counter">
                <h1><span data-count="450">0</span></h1>
                <h3>Qualified Realtors</h3>
            </div>
            <div class="counter">
                <h1><span data-count="100">0</span></h1>
                <h3>TOTAL BRANCHES</h3>
            </div>
            <div class="counter">
                <h1><span data-count="210">0</span>K+</h1>
                <h3>Total Properties</h3>
            </div>
        </div>
    </div>
</Div>
<script src="scripts/about.js"></script>
</body>
</html>
