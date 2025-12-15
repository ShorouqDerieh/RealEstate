<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/x-icon" href="images/logo.png">
    <meta charset="UTF-8">
    <title>ForgetPassword</title>
    <link rel="stylesheet" href="styles/passwordstyle.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<div class="container">
    <div class="illustration">
        <img src="imgs/password.png">
    </div>

    <div class="form-section">
        <h1>Forgot<br>Your Password</h1>
        <form id="resetForm" method="post"  action="">
            <label for="email">Enter Your Email</label>
            <input type="email" id="email" name="email">
            <div class="buttons">
                <button type="submit" class="reset-btn" >Reset</button>
                <a href="signin.php" class="login-link">Back To Login</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
<?php
//session_start();
//$host="localhost";
//$user="root";
//$pass="";
//$db="realstate";
//$conn=new mysqli($host,$user,$pass,$db);
//if ($_SERVER['REQUEST_METHOD'] == 'POST' ) {
//    $email = $_POST['email'];
//if(!empty($email))
//    {// Check if the email exists in the database
//        $stmt = $conn->prepare("SELECT UserId FROM users WHERE Email = ?");
//        $stmt->bind_param("s", $email);
//        $stmt->execute();
//        $result = $stmt->get_result();
//
//        if ($result->num_rows > 0) {
//            $user = $result->fetch_assoc();
//            $token = bin2hex(random_bytes(50));
//            $_SESSION['reset_email'] = $email;
//            $_SESSION['reset_token'] = $token;
//            header("Location: send-password-reset.php?token=$token");
//        } else {
//            echo "<script>alert('Email not found!'); window.location.href='forgetpassword.php';</script>";
//        }
//    }
//else{
//    echo "<script>alert('Please Fill The Email Field!'); window.location.href='forgetpassword.php';</script>";
//}
//}
session_start();
$host="localhost";
$user="root";
$pass="";
$db="realestate";
$conn=new mysqli($host, $user, $pass, $db);

// Handle Email Submission (Forgot Password)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email'])) {
    $email = $_POST['email'];

    if (!empty($email)) {
        // Check if email exists
        $stmt = $conn->prepare("SELECT UserId FROM users WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Generate and store token
            $token = bin2hex(random_bytes(50));
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_token'] = $token;

            // Redirect to reset form with token
            header("Location: send-password-reset.php?token=$token");
            exit();
        } else {
            echo "<script>alert('Email not found!'); window.location.href='forgetpassword.php';</script>";
        }
    } else {
        echo "<script>alert('Please fill the email field!'); window.location.href='forgetpassword.php';</script>";
    }
}
?>

