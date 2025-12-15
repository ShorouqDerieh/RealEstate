<?php
$userlog=true;
session_start();
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["favorite"])){
    $propertyId=$_POST["propertyId"];
    $userid=$_POST["userId"];
    $querystring=isset($_POST["queryString"])?$_POST["queryString"]:'';
        $db=new mysqli("localhost","root","","realestate");
        $check= $db->query("DELETE FROM favourite WHERE UserId=$userid AND PropertyID=$propertyId");
            header("Location: favourites.php");
        exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/x-icon" href="images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Details</title>
    <link rel="stylesheet" href="styles/about.css">
    <link rel="stylesheet" href="styles/prop.css">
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
<?php
$id=$_SESSION['id'];
try {
    $db = new mysqli("localhost", "root", "", "realestate");
    $result = $db->query("SELECT p.PropertyID, p.Name, p.NewPrice, p.Address, p.Bedrooms, p.Bathrooms, p.Area,p.Status
          FROM property p JOIN favourite f ON p.PropertyID=f.PropertyID
          where f.UserID='$id'");
if($result->num_rows>0){
echo'<div class="properties" style="margin-top: 20px; margin-bottom: 20px">';
while($row=$result->fetch_assoc()){
    $id=$row['PropertyID'];
    $isfav=true;
    echo '<div class="prop">';
    echo '<form method="POST" action="favourites.php">';
    echo '<input type="hidden" name="propertyId" value="' . $id . '">';
    echo '<input type="hidden" name="userId" value="' . ($userlog ? $_SESSION["id"] : "") . '">';
    echo '<input type="hidden" name="queryString" value="' . $_SERVER['QUERY_STRING'] . '">';
    echo '<button style="background-color: transparent;border: none" type="submit" name="favorite" class="heart">';
    echo '<ion-icon name="' . ($isfav ? "heart" : 'heart-outline') . '"></ion-icon>';
    echo '</button>';
    echo '</form>';
    echo'<div class="image">';
    echo ' <img src="images/prop1.avif">';
    echo '<Div class="type">';
    echo ' <label>'.$row['Status'].'</label>';
    echo '</div>';
    echo '</div>';
    echo '<div>';
    echo ' <div class="nameprice">';
    echo '<h3>'.$row['Name'].'</h3>';
    echo '<span>'.'$'.$row['NewPrice'].'</span>';
    echo '</div>';
    echo '<p>';
    echo  'Bedrooms:'.$row['Bedrooms'].'/'. 'Baths:'. $row['Bathrooms']. '/ Sq Ft:'.$row['Area'];
    echo '</p>';
    echo '<div class="stars">
            <ion-icon class="st" name="star"></ion-icon>
            <ion-icon class="st" name="star"></ion-icon>
            <ion-icon class="st" name="star"></ion-icon>
            <ion-icon class="st" name="star"></ion-icon>
            <ion-icon class="st" name="star"></ion-icon>
        </div>';
    echo'<div  class="sched">';
    echo  '<a href="propalone.php?property_id=' . $id .'" class="sced">Schedule a visit</a>';
    echo '</div>';
    echo '</div>';
    echo '</Div>';
}
}
else {
    echo '<h1 style="text-align: center;padding: 10px;color: #ff0000;background-color: #f8d7da;
border:1px solid #f5c6cb;border-radius: 5px;margin-top: 20px;box-shadow: 0 0 10px rgba(0,0,0,0.1);width: 50%;align-self: center ">No Properties Found </h1>';
}
    $db->close();
}
catch (Exception $e){
    $e->getMessage();
}

?>
</body>
</html>