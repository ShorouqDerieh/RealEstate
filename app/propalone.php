<?php
session_start();
if(isset($_SESSION['isMember']) && $_SESSION['isMember']=1){
    $userlog=true;
}
else{
    $userlog=false;
}
$id=isset($_GET["property_id"])?$_GET["property_id"]:"";
$uid=isset($_SESSION["id"])?$_SESSION["id"]:"";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Details</title>
    <link rel="stylesheet" href="styles/propalone.css">
    <link rel="icon" type="image/x-icon" href="images/logo.png">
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
<?php
try{
    $db=new mysqli('localhost','root','','realEstate');
    $qs="SELECT * FROM property WHERE PropertyID='$id'";
    $qs2="SELECT ImageURL FROM propertyimages WHERE PropertyID='$id'";
    $result=$db->query($qs);
    $result2=$db->query($qs2);
    if($result->num_rows>0&&$result2->num_rows>0){
        while($row=$result->fetch_assoc()){
            $row2=$result2->fetch_assoc();
            echo '<div class="container">';
            echo  '<h1 class="property-title">'.'(('.$row['Name'].'))'.'</h1>';
            echo ' <div class="gallery">
        <div class="main-photo">';
            echo '<img id="current-photo" src="'.$row2['ImageURL'].'">';
        echo '</div>';
        echo '  <div class="thumbnail-container">';
                while($row2=$result2->fetch_assoc()) {
                    echo '<img  class="thumbnail" src="' . $row2['ImageURL'] . '">';
                }
        echo'</div>
         </div>
    <div class="property-description">
        <h2 style="color: #F96E2A;font-family: cursive">About this Property</h2>
        <p>'.$row['description'].
        '</p>';
             echo ' <ul>
            <li>Price: '.'$'.$row['NewPrice'].'</li>
            <li>Location:'.$row['Address'].'</li>
            <li>Area:'.$row['Area'].'sq. ft.</li>
            <li>Bedrooms: ' .$row['Bedrooms'].'</li>
            <li>Bathrooms: ' .$row['Bathrooms'].'</li>
        </ul>'  ;
        }
        }
    }
catch (Exception $e){
    $error=$e->getMessage();
}
?>
    </div>
    <div class="schedule-visit">
        <h2 style="color: #F96E2A;font-family: cursive">Schedule a Visit</h2>
        <form id="visit-form" action="propalone.php" method="post">
            <label for="name">Your Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Your Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="date">Preferred Date:</label>
            <input type="date" id="date" name="date"  max="2025-12-31" required>
            <script>
                document.getElementById("date").min = new Date().toISOString().split("T")[0];
            </script>
            <label for="time">Preferred Time:</label>
            <input type="time" id="time" name="time" min="08:00" max="20:00" required>

            <button  type="submit" name="send" class="sub">Submit</button>
            <input type="hidden" name="property_id" value="<?php echo $id; ?>">
        </form>
    </div>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let islogged=<?php echo $userlog? 'true':'false';?>;
        let sched = document.querySelectorAll(".sub");
        sched.forEach(function (sub) {
            sub.addEventListener("click", function (event) {
                if (!islogged) {
                event.preventDefault();
                window.location.href = "signin.php?redirect=propalone.php&property_id=<?php echo $id; ?>";
            }
            });
        });
    });
</script>
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
if(isset($_POST['send'])) {
    echo '<script>' . 'console.log("' . $userlog . 'shorouq' . '")' . '</script>';
    if ($userlog) {
        $newid = $_POST['property_id'];
        $time = $_POST['time'];
        $date = $_POST['date'];
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        try {
            $db = new mysqli('localhost', 'root', '', 'realestate');
            $check = "SELECT * FROM appointment WHERE PropertyID='$newid' AND appointment_date='$date' AND appointment_time='$time'";
            $ins="INSERT INTO appointment (UserId,PropertyID,appointment_date,appointment_time) VALUES ('$uid','$newid','$date','$time')";
            $checkResult = $db->query($check);
            if ($checkResult->num_rows > 0) {
                echo '
                    <script>
                    alert("Sorry, an appointment is already scheduled for this property at this time. Please choose a different time.");
                    window.location.href="propalone.php?property_id=' . $newid . '";
                    </script>
                ';
            } else {
                $db->query($ins);
                $mail = new PHPMailer(true);
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->Username = 's12217236@stu.najah.edu';
                $mail->Password = 'gjoq okzn mtlx pbwp';
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
                $mail->SMTPAuth = true;
                $mail->setFrom('s12217236@stu.najah.edu');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Dwella Appointment';
                $mail->Body = 'Hi ' . $name . ' You have an appointment on Dwella to visit the property you chose on ' . $date . ' at ' . $time . ' We are waiting for you';
                $mail->send();
                echo '
    <script>
    alert("Your appointment is done, check your email");
    window.location.href="propalone.php?property_id=' . $newid . '";
    </script>
    ';
            }
    }
        catch
        (Exception $e) {
            echo '
        <script>
        alert("Message could not be sent. Mailer Error: ' . addslashes($mail->ErrorInfo) . '");
        window.location.href="propalone.php?property_id=' . $newid . '";
        </script>';
        }
}
}
?>
<script src="scripts/propalone.js"></script>
</body>
</html>
