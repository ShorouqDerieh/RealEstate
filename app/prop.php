<?php
session_start();
if(isset($_SESSION['isMember']) && $_SESSION['isMember']=1){
 $userlog=true;
}
else{
    $userlog=false;
}
$show =isset($_GET["show"])?(int)$_GET["show"]:4;
$location=isset($_GET['location'])?$_GET['location']:'';
$price=isset($_GET['price'])?$_GET['price']:'';
$type=isset($_GET['type'])?$_GET['type']:'';
$beds=isset($_GET['beds'])?$_GET['beds']:'';
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["favorite"])){
    $propertyId=$_POST["propertyId"];
    $userid=$_POST["userId"];
    $querystring=isset($_POST["queryString"])?$_POST["queryString"]:'';
    if($userlog){
        $db=new mysqli("localhost","root","","realestate");
        $check=$db->query("SELECT * FROM favourite WHERE UserId=$userid AND PropertyID=$propertyId");
        if($check->num_rows==0){
            $db->query("INSERT INTO favourite (UserId, PropertyID) VALUES ($userid,$propertyId)");
        }
        else {
            $db->query("DELETE FROM favourite WHERE UserId=$userid AND PropertyID=$propertyId");
        }
        if (!empty($querystring)) {
            header("Location: prop.php?" . $querystring);
        } else {
            header("Location: prop.php");
        }
        exit();
    } else{
        header("Location: signin.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/x-icon" href="images/logo.png">
    <meta charset="UTF-8">
    <title>Properties</title>
    <link rel="stylesheet" href="styles/prop.css">
    <link rel="stylesheet" href="styles/about.css">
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
<form class="search" action="prop.php" method="GET">
<div class="propcontainer">
    <div class="inssel">
        <label > <ion-icon name="location-outline"></ion-icon> LOCATION</label>
        <select class="sel" name="location" id="location">
            <option value="0" <?=$location==='0'?'selected':''?>>Select Location:</option>
            <option value="Nablus" <?=$location==='Nablus'?'selected':''?>>Nablus</option>
            <option value="Ramallah" <?=$location==='Ramallah'?'selected':''?>>Ramallah</option>
            <option value="Bethlehem" <?=$location==='Bethlehem'?'selected':''?>>Bethlehem</option>
            <option value="Hebron" <?=$location==='Hebron'?'selected':''?>>Hebron</option>
            <option value="Jericho" <?=$location==='Jericho'?'selected':''?>>Jericho</option>
            <option value="al-Bireh" <?=$location==='al-Bireh'?'selected':''?>>al-Bireh</option>
            <option value="Jenin" <?=$location==='Jenin'?'selected':''?>>Jenin</option>
            <option value="Qalqilya" <?=$location==='Qalqilya'?'selected':''?>>Qalqilya</option>
            <option value="Tulkarm" <?=$location==='Tulkarm'?'selected':''?>>Tulkarm</option>
            <option value="Rawabi" <?=$location==='Rawabi'?'selected':''?>>Rawabi</option>
        </select>
    </div>
    <div class="inssel">
        <label > <ion-icon name="card-outline"></ion-icon> PRICE LIMIT</label>
        <select class="sel" name="price" id="price">
            <option value="0" <?=$price==='0'?'selected':''?>>Price:</option>
            <option value="100" <?=$price==='100'?'selected':''?>>100$</option>
            <option value="1000" <?=$price==='1000'?'selected':''?>>1000$</option>
            <option value="10000" <?=$price==='10000'?'selected':''?>>10000$</option>
            <option value="50000" <?=$price==='50000'?'selected':''?>>50000$</option>
            <option value="100000" <?=$price==='100000'?'selected':''?>>100000$</option>
            <option value="200000" <?=$price==='200000'?'selected':''?>>200000$</option>
            <option value="300000" <?=$price==='300000'?'selected':''?>>300000$</option>
            <option value="400000" <?=$price==='400000'?'selected':''?>>400000$</option>
            <option value="500000" <?=$price==='500000'?'selected':''?>>500000$</option>
        </select>
    </div>
    <div class="inssel">
        <label > <ion-icon name="home-outline"></ion-icon> PROPERTY TYPE</label>
        <select class="sel" name="type" id="type">
            <option value="0" <?=$type==='0'?'selected':''?>>Type</option>
            <option value="House" <?=$type==='House'?'selected':''?>>House</option>
            <option value="apartment" <?=$type==='apartment'?'selected':''?>>apartment</option>
            <option value="villa" <?=$type==='villa'?'selected':''?>>villa</option>
        </select>
    </div>
    <div class="inssel">
        <label ><ion-icon name="bed-outline"></ion-icon> BEDROOMS</label>
        <select class="sel" name="beds" id="beds">
            <option value="0" <?=$beds==='0'?'selected':''?>>Num of beedroom</option>
            <option value="1" <?=$beds==='1'?'selected':''?>>1</option>
            <option value="2" <?=$beds==='2'?'selected':''?>>2</option>
            <option value="3" <?=$beds==='3'?'selected':''?>>3</option>
            <option value="4" <?=$beds==='4'?'selected':''?>>4+</option>
        </select>
    </div>
    <button class="sebut" name="search2" >search</button>
</div>
</form>
<?php
try{
    $db=new mysqli('localhost','root','','realEstate');
    $prop=array();
    $qs="SELECT * FROM property WHERE 1=1";
    $qs2="SELECT COUNT(*) FROM property WHERE 1=1";
    if(isset($_GET['search'])||isset($_GET['search2'])) {
        if ($location != '0') {
            $qs .= " AND Address='$location' ";
            $qs2 .= " AND Address='$location' ";
        }
        if ($price != '0') {
            $qs .= " AND NewPrice<='$price' ";
            $qs2 .= " AND NewPrice>='$price' ";
        }
        if ($type != '0') {
            $qs .= " AND Type='$type' ";
            $qs2 .= " AND Type='$type' ";
        }
        if ($beds != '0') {
            if ($beds <= '3') {
                $qs .= " AND Bedrooms='$beds' ";
                $qs2 .= " AND Bedrooms='$beds' ";
            } else {
                $qs .= " AND Bedrooms>='$beds' ";
                $qs2 .= " AND Bedrooms>='$beds' ";
            }
        }
        $qs .= " LIMIT $show";
    }
    $result=$db->query($qs);
    $result2=$db->query($qs2);
    $total=$result2->fetch_row()[0];
    if($result->num_rows>0){
        echo'<div class="properties">';
        while($row=$result->fetch_assoc()){
           $id=$row['PropertyID'];
           $isfav=false;
           if(isset($_SESSION['id'])){
               $userid=$_SESSION['id'];
               $check="SELECT * FROM favourite WHERE UserId='$userid' AND PropertyID='$id'";
               $result3=$db->query($check);
               if($result3->num_rows>0){
                   $isfav=true;
               }
           }
echo '<div class="prop">';
echo '<form method="POST" action="prop.php">';
echo '<input type="hidden" name="propertyId" value="' . $id . '">';
echo '<input type="hidden" name="userId" value="' . ($userlog ? $_SESSION["id"] : "") . '">';
echo '<input type="hidden" name="queryString" value="' . $_SERVER['QUERY_STRING'] . '">';
echo '<button style="background-color: transparent;border: none" type="submit" name="favorite" class="heart">';
echo '<ion-icon name="' . ($isfav ? "heart" : 'heart-outline') . '"></ion-icon>';
echo '</button>';
echo '</form>';
echo'<div class="image">';
            $qs2 = "SELECT ImageURL FROM propertyimages WHERE PropertyID = $id LIMIT 1";
            $res = $db->query($qs2);
            if ($res->num_rows > 0) {
                $row2= $res->fetch_assoc();
                $img = $row2['ImageURL'];
            } else {
                $img = '';  // Default if no image is found
            }
            echo '<img src="' . $img . '">';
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
    else{
        echo '<h1 style="text-align: center;padding: 10px;color: #ff0000;background-color: #f8d7da;
border:1px solid #f5c6cb;border-radius: 5px;margin-top: 20px;box-shadow: 0 0 10px rgba(0,0,0,0.1);width: 50%;align-self: center ">No Properties Found Matching Your Criteria</h1>';
    }
    $db->close();
}
catch (Exception $e){
    $e->getMessage();
}

?>
<div class="show_more_container">
    <?php
    if($show<$total): ?>
    <a href="prop.php?<?=http_build_query(array_merge($_GET,['show'=>$show+10]))?>" id="show_more" class="show_more_btn">Show More</a>
    <?php endif; ?>
</div>
</body>
</html>