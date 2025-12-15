<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/x-icon" href="images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <!--    <link rel="stylesheet" href="style.css">-->
    <link rel="stylesheet" href="styles/contactstyle.css">
    <link rel="stylesheet" href="styles/about.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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
<section class="contact">
    <div class="contect">
        <br>
        <br>
        <br>
        <br>
        <br>
        <h2>Contact Us</h2>
        <p>
            We'd love to hear from you! Whether you have questions, feedback, or just want to say hello, feel free to reach out
        </p>
    </div>
    <div class="containerr">
        <div class="contactinfo">
            <div class="boxx">
                <div class="icon">
                    <i class="fa fa-map-marker" aria-hidden="true"></i>
                </div>
                <div class="text">
                    <h3 >Address</h3>
                    <p>Al-Ersal Streat</p>
                </div>
            </div>
            <div class="boxx">
                <div class="icon">
                    <i class="fa fa-phone" aria-hidden="true"></i>
                </div>
                <div class="text">
                    <h3>Phone</h3>
                    <p>059876275</p>
                </div>
            </div>
            <div class="boxx">
                <div class="icon">
                    <i class="fa fa-envelope-o" aria-hidden="true"></i>
                </div>
                <div class="text">
                    <h3>Email</h3>
                    <p>dwella@gmail.com</p>
                </div>
            </div>
        </div>
        <div class="contactform">
            <form method="post" action="" name="contactForm">
                <h2>
                    Send Message
                </h2>
                <div class="inputbox">
                    <input type="text" name="name" required>
                    <span>Full Name</span>
                </div>
                <div class="inputbox">
                    <input type="text" name="email" required>
                    <span>Email</span>
                </div>
                <div class="inputbox">
                    <textarea name="message" required></textarea>
                    <span>Type Your Message...</span>
                </div>
                <div class="inputbox">
                    <input type="submit" name="send" value="send">
                </div>
            </form>
        </div>
    </div>
</section>
<div class="wrapper">

</div>

<script >
    function funcm(){
        var i=document.getElementById("navMenu");
        if(i===document.getElementById("nav-menu")){
            i.className+="responsive";
        }
        else{
            i.className="nav-munu";
        }
    }
</script>

<script>
    var a=document.getElementById("loginbtn");
    var b=document.getElementById("regesterbtn");
    var x=document.getElementById("loginn");
    var y=document.getElementById("reg");
    function login(){
        location.href='signin.php';
        x.style.left="4px";
        y.style.right="-520px";
        a.className+=" btn lbtn";
        b.className="btn";
        x.style.opacity= 1;
        y.style.opacity= 0;
    }
    function register() {
        location.href='signin.php';
        x.style.left="-510px";
        y.style.right="5px";
        a.className="btn";
        b.className+=" btn lbtn";
        x.style.opacity= 0;
        y.style.opacity= 1;
    }
</script>
<script>
    function validateForm() {
        let name = document.forms["contactForm"]["name"].value;
        let email = document.forms["contactForm"]["email"].value;
        let message = document.forms["contactForm"]["message"].value;
        let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

        if (name == "" || email == "" || message == "") {
            alert("All fields must be filled out.");
            return false;
        }
        if (!email.match(emailPattern)) {
            alert("Please enter a valid email address.");
            return false;
        }
        return true;
    }
</script>
</body>
</html>
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if(isset($_POST["send"])) {
    //  $name=$_POST["name"];
    //  $email=$_POST["email"];
    //$message=$_POST["message"];
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $message = trim($_POST["message"]);
    $errors = [];
    if (!preg_match("/^[A-Za-z ]+$/", $name)) {
        $errors[] = "Invalid First Name (letters only).";
        echo "<div class='alert'>Invalid  (letters only).</div>";
    }
    if (empty($name)) {
        $errors[] = "Name is required.";
        echo "<div class='alert' >PLease Fill All Fields</div>";
    }
    if (empty($email)) {
        $errors[] = "Email is required.";
        echo "<div class='alert' >PLease Fill All Fields</div>";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if (empty($message)) {
        $errors[] = "Message is required.";
        echo "<div class='alert' >PLease Fill All Fields</div>";
    }
//Load Composer's autoloader
    require 'phpmailer/src/Exception.php';
    require 'phpmailer/src/PHPMailer.php';
    require 'phpmailer/src/SMTP.php';////here

//Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);
    if (empty($errors) ) {
        try {
            //Server settings
            //Enable verbose debug output
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 's12216976@stu.najah.edu';  //emailtosend                   //SMTP username
            $mail->Password = 'qzfvqfardfurtmnh';   //password of gmail app                            //SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
            $mail->Port = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

            //Recipients
            $mail->setFrom('s12216976@stu.najah.edu', 'contact form');
            $mail->addAddress('s12216976@stu.najah.edu', '');    //here //Add a recipient

            //Optional name

            //Content
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = 'Here is the subject';
            $mail->Body = "Sender Name - $name <br> Sender Email - $email <br> Message: $message ";


            $mail->send();
            // echo '<script>alert("Welcome to Geeks for Geeks")</script>';
            echo "<div class='success'>Message Has Sent</div>";

        } catch (Exception $e) {
            echo "<div class='alert'>Message could not be sent. Error: " . $mail->ErrorInfo . "</div>";

        }

    }
    else{
        foreach ($errors as $error) {
            echo "<div class='alert' >$error</div>";
        }
    }
}
?>