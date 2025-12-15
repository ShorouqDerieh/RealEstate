<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agents</title>
    <link rel="stylesheet" href="styles/agentstyle.css">
    <link rel="stylesheet" href="styles/about.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"/>
    <script type="module" src="https://cdn.jsdelivr.net/npm/ionicons@latest/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://cdn.jsdelivr.net/npm/ionicons@latest/dist/ionicons/ionicons.js"></script>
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
<span id="y">
<div class="containerr" id="tt">
    <input type="radio" name="dot" id="one">
    <input type="radio" name="dot" id="ttwo">

    <div class="main-card">
     <div class="cards">
         <div class="card">
         <div class="contenttt">

           <div class="img">
<img src="imgs/employee.png" alt="not here">
           </div>
             <div class="details">
                 <div class="name">Salama Mohammd</div>
                 <div class="job">Designier</div>
             </div>
             <div class="media-icon">
                 <a href="#"><i class="fab fa-facebook-f"></i></a>
                   <a href="#"><i class="fab fa-linkedin"></i></a>
                   <a href="#"><i class="fab fa-google"></i></a>
                   <a href="#"><i class="fab fa-instagram"></i></a>
             </div>
         </div>
         </div>
          <div class="card">
         <div class="contenttt">
           <div class="img">
<img src="imgs/employee.png" alt="not here">
           </div>
             <div class="details">
                 <div class="name">Ahmad Mohammd</div>
                 <div class="job">Designier</div>
             </div>
             <div class="media-icon">
                 <a href="#"><i class="fab fa-facebook-f"></i></a>
                   <a href="#"><i class="fab fa-linkedin"></i></a>
                   <a href="#"><i class="fab fa-google"></i></a>
                   <a href="#"><i class="fab fa-instagram"></i></a>
             </div>
         </div>
         </div>
          <div class="card">
         <div class="contenttt">
           <div class="img">
<img src="imgs/employee.png" alt="not here">
           </div>
             <div class="details">
                 <div class="name">Raneem Mohammd</div>
                 <div class="job">Sales Maneger</div>
             </div>
             <div class="media-icon">
                 <a href="#"><i class="fab fa-facebook-f"></i></a>
                   <a href="#"><i class="fab fa-linkedin"></i></a>
                   <a href="#"><i class="fab fa-google"></i></a>
                   <a href="#"><i class="fab fa-instagram"></i></a>
             </div>
         </div>
         </div>
     </div>
         <div class="cards">
         <div class="card">
         <div class="contenttt">
           <div class="img">
<img src="imgs/employee.png" alt="not here">
           </div>
             <div class="details">
                 <div class="name">Lama Mohammd</div>
                 <div class="job">Designier</div>
             </div>
             <div class="media-icon">
                 <a href="#"><i class="fab fa-facebook-f"></i></a>
                   <a href="#"><i class="fab fa-linkedin"></i></a>
                   <a href="#"><i class="fab fa-google"></i></a>
                   <a href="#"><i class="fab fa-instagram"></i></a>
             </div>
         </div>
         </div>
          <div class="card">
         <div class="contenttt">
           <div class="img">
<img src="imgs/employee.png" alt="not here">
           </div>
             <div class="details">
                 <div class="name">Haneen Mohammd</div>
                 <div class="job">Designier</div>
             </div>
             <div class="media-icon">
                 <a href="#"><i class="fab fa-facebook-f"></i></a>
                   <a href="#"><i class="fab fa-linkedin"></i></a>
                   <a href="#"><i class="fab fa-google"></i></a>
                   <a href="#"><i class="fab fa-instagram"></i></a>
             </div>
         </div>
         </div>
          <div class="card">
         <div class="contenttt">
           <div class="img">
<img src="imgs/employee.png" alt="not here">
           </div>
             <div class="details">
                 <div class="name">Yasmeen Mohammd</div>
                 <div class="job">Designier</div>
             </div>
             <div class="media-icon">
                 <a href="#"><i class="fab fa-facebook-f"></i></a>
                   <a href="#"><i class="fab fa-linkedin"></i></a>
                   <a href="#"><i class="fab fa-google"></i></a>
                   <a href="#"><i class="fab fa-instagram"></i></a>
             </div>
         </div>
         </div>

     </div>
    </div>
   <div class="buttton">
       <label class="onne active" for="one"></label>
        <label class="ttwo" for="ttwo"></label>
   </div>
</div>
    </span>
<div class="wrapper">


</div>

<script >
    function funcm(){
        var i=document.getElementById("navMenu");
        if(i===document.getElementById("nav-menu")){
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
</body>
</html>
