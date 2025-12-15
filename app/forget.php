
<?php
session_start();
$host="localhost";
$user="root";
$pass="";
$db="realestate";
$conn=new mysqli($host,$user,$pass,$db);
$v1=$_POST['newpassword'];
$v2=$_POST['Repeat'];
//if(empty($v1) || empty($v2)){
//    echo "<script>alert('Please Fill All The Fields!'); window.location.href='send-password-reset.php';</script>";
//}
//if($v1  != $v2){
//    echo "<script>alert('The Fields Are Not Equal!'); window.location.href='send-password-reset.php';</script>";
//}
//
//if (isset($_GET['token']) && $_SESSION['reset_token'] === $_GET['token'] ) {
//    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//        $new_password = md5($_POST['new_password']);
//        $email = $_SESSION['reset_email'];
//
//        $stmt = $conn->prepare("UPDATE users SET Password = ? WHERE Email = ?");
//        $stmt->bind_param("ss", $new_password, $email);
//        if ($stmt->execute()) {
//            echo "<script>alert('Password updated successfully!'); window.location.href='signin.php';</script>";
//        } else {
//            echo "<script>alert('Error updating password!');</script>";
//        }
//
//
//        unset($_SESSION['reset_email']);
//        unset($_SESSION['reset_token']);
//
//    }
//}else {
//    echo "Invalid or expired token.";
//}
//if (isset($_GET['token']) && isset($_SESSION['reset_token']) && $_SESSION['reset_token'] === $_GET['token']) {
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $v1 = $_POST['newpassword'];
    $v2 = $_POST['Repeat'];

    // Validation checks
    if (empty($v1) || empty($v2)) {
        echo "<script>alert('Please fill all the fields!'); window.location.href='send-password-reset.php';</script>";
        exit();
    }

    if ($v1 != $v2) {
        echo "<script>alert('The fields do not match!'); window.location.href='send-password-reset.php';</script>";
        exit();
    }

    // Hash the new password with md5
    $new_password = $v1;
    $email = $_SESSION['reset_email'];

    // Update the password in the database
    $stmt = $conn->prepare("UPDATE users SET Password = ? WHERE Email = ?");
    $stmt->bind_param("ss", $new_password, $email);

    if ($stmt->execute()) {
        echo "<script>alert('Password updated successfully!'); window.location.href='signin.php';</script>";
    } else {
        echo "<script>alert('Error updating password!');</script>";
    }

    // Clear session variables after password reset
    unset($_SESSION['reset_email']);
    unset($_SESSION['reset_token']);

//} else {
    // echo "Invalid or expired token.";
}
