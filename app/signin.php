<?php
session_start();
//first code for sign up then for sign in
$host="localhost";
$user="root";
$pass="";
$db="realestate";
$conn=new mysqli($host,$user,$pass,$db);
$message='';

if($conn->connect_error){
    echo "faild to connect";
}
if(isset($_POST['signUp'])){
//    $firstName=$_POST['FirstName'];
//    $lastName=$_POST['LastName'];
//    $email=$_POST['Email'];
//    $password=$_POST['Password'];
    $firstName = trim($_POST['FirstName']);
    $lastName = trim($_POST['LastName']);
    $email = trim($_POST['Email']);
    $password = $_POST['Password'];
    $errors = [];
///valid input
    if(empty($firstName) || empty($lastName) || empty($email) || empty($password)){
        $errors[] = "Invalid First Name (letters only).";
        echo "<div class='alert'>All Feilds are required!</div>";
    }
    else {
        if (!preg_match("/^[a-zA-Z]+$/", $firstName)) {
            $errors[] = "Invalid First Name (letters only).";
            echo "<div class='alert'>Invalid First Name (letters only).</div>";
        }
        if (!preg_match("/^[a-zA-Z]+$/", $lastName)) {
            $errors[] = "Invalid Last Name (letters only).";
            echo "<div class='alert'>Invalid Last Name (letters only).</div>";
        }
        if ( !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid Email Format.";
            echo "<div class='alert'>Invalid Email Format</div>";
        }
    }
//    if (empty($password)) {
//        $errors[] = "Password must be at least 8 characters, contain 1 uppercase letter, 1 lowercase, and 1 number.";
//        echo "<div class='alert'>Password must be at least 8 characters, contain 1 uppercase letter, 1 lowercase, and 1 number.</div>";//
//    }
    if (empty($errors)) {
        $cheackEmail = "SELECT * FROM users where email='$email'";
        $result = $conn->query($cheackEmail);
        if ($result->num_rows > 0) {
//  echo "Email Address Already Exists !";
//alert ("Email already exists");
//  echo '<script>alert("Welcome to Geeks for Geeks") </script>';
            echo "<div class='alert'>Email is already exist!</div>";


        } else {
            $insertQuery = "INSERT INTO users(FirstName,LastName,Email,Password)
VALUES ('$firstName','$lastName','$email','$password')";
            if ($conn->query($insertQuery) === TRUE) {
// header("location: signin.php");
                echo "<div class='success'>Account created successfully! Please sign in.</div>";
            } else {
                echo "Error:" . $conn->error;
            }
        }

    }
}
if (isset($_POST['signin'])) {
    $email = isset($_POST['email']) ? $_POST['email'] : ''; // Avoid undefined index
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    if (!empty($email) && !empty($password)) {
        $sql = "SELECT * FROM users WHERE Email= '$email' AND Password= '$password' ";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $_SESSION['Email'] = $row['Email'];
            $_SESSION['id'] = $row['UserId'];
            $_SESSION['isMember']=1;
            $message= "<div class='success'>Welcome, " . htmlspecialchars($row['Email']) . "!</div>";
            if(isset($_GET['redirect'])) {
                $lastpage = $_GET['redirect'];
                if (isset($_GET['property_id'])) {
                    $property_id = $_GET['property_id'];
                    $lastpage .= (strpos($lastpage, '?') === false ? '?' : '&') . "property_id=$property_id";
                }
                header("Location: $lastpage");
                exit();
            }
            else{
                header("Location:signin.php");
            }
        } else {
            $message = "<div class='alert'>Incorrect Email or Password</div>";
        }
    } else {
        $message = "<div class='alert'>Please fill in all fields</div>";
    }
}
echo $message;
?>
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/html" xmlns="http://www.w3.org/1999/html"
      xmlns="http://www.w3.org/1999/html" xmlns="http://www.w3.org/1999/html">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/x-icon" href="images/logo.png">
    <title>signin</title>
    <link rel="stylesheet" href="styles/signin.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script type="module" src="https://cdn.jsdelivr.net/npm/ionicons@latest/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://cdn.jsdelivr.net/npm/ionicons@latest/dist/ionicons/ionicons.js"></script>
    <style>

        .success, .alert {
            width: 400px;
            text-align: center;
            position: fixed;
            top: 20%;
            left: 50%;
            transform: translateX(-50%);
            color: whitesmoke;
            padding: 12px 0;
            z-index: 9999;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .alert {
            background-color: rgb(252, 59, 59);
            font-weight: 1000;
        }
        .success {
            background-color: rgb(44, 158, 24);
        }
    </style>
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
<div class="wrapper">
    <div class="form-box"><!here>
        <!--        <form method="post" action="">-->
        <div class="logc" id="loginn">
            <form method="post">
                <div class="top">
               <span>
                   Don't Have An Account?
                   <a href="#" onclick="register()">Sign Up</a>

               </span>
                    <header>Login</header>
                </div>

                <div class="inputf">
                    <input type="text" class="inputfeild" placeholder="Email" name="email" >
                    <i class="bx bx-user"></i>
                </div>
                <div class="inputf">
                    <input type="password" class="inputfeild" placeholder="Password" name="password">
                    <i class="bx bx-lock-alt"></i>
                </div>
                <div class="input-box">
                    <input type="submit" class="submit" value="Sign In" name="signin">
                </div>

                <div class="two-col">
                    <div class="one">
                        <!--                    <input type="checkbox" id="login-cheack">-->
                        <!--                    <label for="login-cheack">Remember Me</label>-->
                    </div>
                    <div class="two">
                        <label><a  href="forgetpassword.php">Forget Password?</a></label>
                    </div>
            </form>
        </div>
        <!--        </form>-->
    </div>

    <div class="register-page" id="reg">

        <form method="post" action="">
            <div class="top">
               <span>
                   Have an account?
                   <a href="#" onclick="login()">Login</a>

               </span>
                <header>Sign Up</header>
            </div>
            <div class="towforms">

                <!--    <form action="signup.php" method="post">-->
                <div class="inputf"><!backend>

                    <input type="text" class="inputfeild" placeholder="FirstName" name="FirstName">
                    <i class="bx bx-user"></i>
                </div>
                <!1>
                <div class="inputf" >
                    <input type="text" class="inputfeild" placeholder="LastName" name="LastName">
                    <i class="bx bx-user"></i>
                </div>
                <!2>
            </div>
            <div class="inputf">
                <input type="text" class="inputfeild" placeholder="Email" name="Email">
                <i class="bx bx-envelope"></i>
            </div>
            <div class="inputf">
                <input type="password" class="inputfeild" placeholder="Password" name="Password">
                <i class="bx bx-lock-alt"></i>
            </div>
            <div class="input-box">
                <input type="submit" class="submit" value="Register" name="signUp" ><!this>
            </div>


            <!--            <form action="signin.php" method="post">-->

            <div class="two-col">
                <div class="one">

                    <!--<input type="checkbox" id="reg-cheack">-->
                    <!--    <label for="reg-cheack">Remember Me</label>-->

                </div>
                <div class="two">
                    <!--             <!<label><a href="#">Terms&Condtions</a></label>>-->
                </div>
            </div>
            <!hhhrr>
        </form>
    </div>
</div>
</div>
<!--</form>-->
<script >
    function munfunc(){
        var i=document.getElementById("t");
        if(i.className === "nav-munu"){
            i.className += "responsive";
        }
        else{
            i.className = "nav-munu";
        }
    }
</script>

<script>
    var a=document.getElementById("loginbtn");
    var b=document.getElementById("regesterbtn");
    var x=document.getElementById("loginn");
    var y=document.getElementById("reg");
    function login(){
        x.style.left="4px";
        y.style.right="-520px";
        a.className+=" btn lbtn";
        b.className="btn";
        x.style.opacity= 1;
        y.style.opacity= 0;
    }
    function register() {
        x.style.left="-510px";
        y.style.right="5px";
        a.className="btn";
        b.className+=" btn lbtn";
        x.style.opacity= 0;
        y.style.opacity= 1;
    }
</script>
</body>
</html>
