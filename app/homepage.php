<?php
session_start();
$img1 = $img2 = $img3 = "";
$properties=array();
try{
   $db=new mysqli("localhost","root","","realestate");
    $qs = "SELECT * FROM property WHERE OldPrice IS NOT NULL AND Status = 'Available' ORDER BY PropertyId DESC LIMIT 3";
    $qryresult = $db->query($qs);
    if($qryresult->num_rows > 0) {
        while ($row = $qryresult->fetch_assoc()) {
            $property=array(
                    'id'=>$row['PropertyID'],
                    'Name'=>$row['Name'],
                'OldPrice'=>$row['OldPrice'],
                'NewPrice'=>$row['NewPrice'],
                'Area'=>$row['Area'],
                'Type'=>$row['Type'],
                'Bedrooms'=>$row['Bedrooms'],
                'description'=>$row['description'],
            );
            array_push($properties,$property);
        }
    }
    $pid1=intval($properties[0]['id']);
    $qs2="SELECT ImageURL FROM propertyimages WHERE PropertyID=$pid1";
    $res=$db->query($qs2);
    if($res->num_rows > 0) {
    $row = $res->fetch_assoc();
        $img1=$row['ImageURL'];
    }
    $pid2=intval($properties[1]['id']);
    $qs3="SELECT ImageURL FROM propertyimages WHERE PropertyID=$pid2";
    $res=$db->query($qs3);
    if($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $img2=$row['ImageURL'];
    }
    $pid3=intval($properties[2]['id']);
    $qs4="SELECT ImageURL FROM propertyimages WHERE PropertyID=$pid3";
    $res=$db->query($qs4);
    if($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $img3=$row['ImageURL'];
    }
    $db->close();
}
catch (Exception $e){
echo $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title >Dwella</title>
    <link rel="icon" type="image/x-icon" href="images/logo.png">
    <link rel="stylesheet" href="styles/home.css">
    <script type="module" src="https://cdn.jsdelivr.net/npm/ionicons@latest/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://cdn.jsdelivr.net/npm/ionicons@latest/dist/ionicons/ionicons.js"></script>
</head>
<body onload="pictu()">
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
<div class="back ">
<h1 class="sentence">
   <Q>
       Find your dream home today<br>
       where comfort meets style,<br>
       and every address becomes<br>
       a story worth living!
   </Q>
</h1>
    <form class="search" action="prop.php" method="GET">
        <button id="search" onmouseover="sh()" onmouseout="sh()" onclick="appear()">Search Property</button>
        <div class="selgroup" >
            <div class="inssel">
                <label > <ion-icon name="location-outline"></ion-icon> LOCATION</label>
                <select class="sel" name="location" id="location">
                    <option value="0">Select Location:</option>
                    <option value="Nablus">Nablus</option>
                    <option value="Ramallah">Ramallah</option>
                    <option value="Bethlehem">Bethlehem</option>
                    <option value="Hebron">Hebron</option>
                    <option value="Jericho">Jericho</option>
                    <option value="al-Bireh">al-Bireh</option>
                    <option value="Jenin">Jenin</option>
                    <option value="Qalqilya">Qalqilya</option>
                    <option value="Tulkarm">Tulkarm</option>
                    <option value="Rawabi">Rawabi</option>
                </select>
            </div>
            <div class="inssel">
                <label > <ion-icon name="card-outline"></ion-icon> PRICE LIMIT</label>
                <select class="sel" name="price" id="price">
                    <option value="0">Price:</option>
                    <option value="100">100$</option>
                    <option value="1000">1000$</option>
                    <option value="10000">10000$</option>
                    <option value="50000">50000$</option>
                    <option value="100000">100000$</option>
                    <option value="200000">200000$</option>
                    <option value="300000">300000$</option>
                    <option value="400000">400000$</option>
                    <option value="500000">500000$</option>
                </select>
            </div>
            <div class="inssel">
                <label > <ion-icon name="home-outline"></ion-icon> PROPERTY TYPE</label>
                <select class="sel" name="type" id="type">
                    <option value="0">Type</option>
                    <option value="House">House</option>
                    <option value="apartment">apartment</option>
                    <option value="villa">villa</option>
                </select>
            </div>
            <div class="inssel">
                <label ><ion-icon name="bed-outline"></ion-icon> BEDROOMS</label>
                <select class="sel" name="beds" id="beds">
                    <option value="0">Num of beedroom</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4+</option>
                </select>
            </div>
            <button type="submit" class="sebut" style="height: 100px" name="search" >search</button>
        </div>
    </form>
</div>
<section class="of">
    <div class="offer">
        <hr class="hr1">
        <h3 >What we offer</h3>
        <hr class="hr2">
    </div>
    <h2 class="execlusive" >Exclusive Offer For You</h2>
    <div class="exc">
        <div >
            <article class="art">
                <a href="propalone.php?property_id=<?php echo $properties[0]['id']?>"><img src=<?=$img1?> class="offerimg" ></a>
                <div class="card" >
                    <h4  > <ion-icon name="link-outline" style="font-size: 25px; position: relative; color: #F96E2A;"></ion-icon><a href="propalone.php?property_id=<?php echo $properties[0]['id']?>" style="font-size: 25px; padding-left: 3px;padding-top: -20px"><?=$properties[0]['Name']?></a></h4>
                    <br>
                    <ul>
                        <pre><li style="text-align: center;margin-left:-20px "><del><?=$properties[0]['OldPrice']?></del>    <?=$properties[0]['NewPrice']?></li></pre>
                        <br>
                        <li style="padding-bottom: 10px"><?=$properties[0]['Area'].' Sq.Ft'?></li>
                        <li><?=$properties[0]['Bedrooms'].' Bedrooms'?> </li>
                        <br>
                    </ul>
                    <p style="text-align: center;font-size: 20px"><?=$properties[0]['description']?></p>
                </div>
            </article>
        </div>
        <div>
            <article class="art">
                <a href="propalone.php?property_id=<?php echo $properties[1]['id']?>" ><img src=<?=$img2?> class="offerimg"></a>
                <div class="card" >
                    <h4  > <ion-icon name="link-outline" style="font-size: 25px; position: relative; color: #F96E2A;"></ion-icon><a href="propalone.php?property_id=<?php echo $properties[1]['id']?>" style="font-size: 25px; padding-left: 3px;padding-top: -20px"><?=$properties[1]['Name']?></a></h4>
                    <br>
                    <ul>
                        <pre><li style="text-align: center;margin-left:-20px "><del><?=$properties[1]['OldPrice']?></del>    <?=$properties[1]['NewPrice']?></li></pre>
                        <br>
                        <li style="padding-bottom: 10px"><?=$properties[1]['Area'].' Sq.Ft'?></li>
                        <li><?=$properties[1]['Bedrooms'].' Bedrooms'?> </li>
                        <br>
                    </ul>
                    <p style="text-align: center;font-size: 20px"><?=$properties[1]['description']?></p>
                </div>
            </article>
        </div>
        <div>
            <article class="art">
                <a href="propalone.php?property_id=<?php echo $properties[2]['id']?>"><img src=<?=$img3?> class="offerimg"></a>
                <div class="card" >
                    <h4  > <ion-icon name="link-outline" style="font-size: 25px; position: relative; color: #F96E2A;"></ion-icon><a href="propalone.php?property_id=<?php echo $properties[2]['id']?>" style="font-size: 25px; padding-left: 3px;padding-top: -20px"><?=$properties[2]['Name']?></a></h4>
                    <br>
                    <ul>
                        <pre><li style="text-align: center;margin-left:-20px "><del><?=$properties[2]['OldPrice']?></del>    <?=$properties[2]['NewPrice']?></li></pre>
                        <br>
                        <li style="padding-bottom: 10px"><?=$properties[2]['Area'].' Sq.Ft'?></li>
                        <li><?=$properties[2]['Bedrooms'].' Bedrooms'?> </li>
                        <br>
                    </ul>
                    <p style="text-align: center;font-size: 20px"><?=$properties[2]['description']?></p>
                </div>
            </article>
        </div>
    </div>
</section>

<div class="about-us">
    <div class="container">
        <div class="row">
            <div class="flex">
                <h2>About Us</h2>
                <h1>Who We Are?</h1>
                <p style="font-size: 20px; font-weight: bold">
                    "At Dwella, we are dedicated to helping you find the perfect property that suits your needs and lifestyle. With years of experience in the real estate market, our team of experts provides personalized guidance to make the buying, selling, or renting process as seamless and stress-free as possible. Whether you're searching for your first home, a luxurious estate, or a rental property, we offer a wide range of options to fit every budget. Our commitment to excellence and customer satisfaction sets us apart, and we pride ourselves on being a trusted partner in helping you make one of life’s most important decisions. Let us help you find a place to call home!"
                </p>
                <div class="social1">
                    <a href="#"><ion-icon class="social1" name="logo-facebook"></ion-icon></a>
                    <a  href=""><ion-icon class="social1" name="logo-pinterest"></ion-icon></a>
                    <a  href=""><ion-icon class="social1" name="logo-twitter"></ion-icon></a>
                    <a  href=""><ion-icon class="social1" name="logo-instagram"></ion-icon></a>
                </div>
                <button class="btn"  onmouseover="this.style.backgroundColor='transparent';this.style.color='#FBF8EF'; "onmouseout="this.style
                .backgroundColor='#FBF8EF';this.style.color='#78B3CE';"onclick="window.location.href='about.html';">Read More</button>
            </div>
            <div class="flex">
                <img src="images/img_2.png">
            </div>
        </div>
    </div>
</div>
<section class="cl">
    <div class="offer" >
        <hr class="hr1">
        <h3 >What Our Client Says</h3>
        <hr class="hr2">
    </div>
    <h2 class="execlusive">Happy Clients</h2>
    <div class="exc" style="margin-bottom: 20px">
        <div >
            <article class="art">
                <div>
                    <p class="firstp" >
                        Finding a rental property was stress-free thanks to Dwella. I couldn't have asked<br> for a better experience!
                    </p>
                </div >
                <div  style="display: flex;gap: 10px;margin-left: 50px;flex-wrap: wrap;margin-top: 20px">
                    <div><img src="images/client2.jpg" style="border-radius: 50%; width: 120px;height: 120px"></div>
                    <div  style="margin-top: 30px">
                        <p>Shorouq Derieh</p>
                        <br>
                        <span>Tenant</span>
                    </div>
                </div>

            </article>
        </div>
        <div>
            <div>
                <p style="font-size: 20px;margin-left: 20px">
                    The team at Dwella made the process so easy!<br> We found our dream home quickly and hassle-free. Thank you, Dwella!
                </p>
            </div >
            <div style="display: flex;gap: 10px;margin-left: 20px">
                <div><img src="images/client1.avif" style="border-radius: 50%; width: 120px;height: 120px;margin-top: 20px"></div>
                <div  style="margin-top: 30px">
                    <p>Ahmad Mohammed</p>
                    <br>
                    <span>Homebuyer</span>
                </div>
            </div>
        </div>
        <div>
            <div>
                <p style="font-size: 20px;margin-left: 20px">
                    Dwella's team provided outstanding service<br> and great investment opportunities. Highly professional and trustworthy!
                </p>
            </div >
            <div style="display: flex;gap: 10px;margin-left: 20px">
                <div><img src="images/client3.avif" style="border-radius: 50%; width: 120px;height: 120px;margin-top: 20px"></div>
                <div  style="margin-top: 30px">
                    <p>Hiba BaniMeneh</p>
                    <br>
                    <span>Real Estate Investor</span>
                </div>
            </div>
        </div>
    </div>
</section>
<footer style="margin-top: 0; padding: 20px 10px; background-color: #F96E2A; color: white;">
    <div class="footer-links" style="font-size: 20px; text-align: center;">
        <a href="homepage.php" style="padding-right: 8px">HOME</a>
        <a href="about.php" style="padding-right: 8px">ABOUT US</a>
        <a href="prop.php" style="padding-right: 8px">PROPERTIES</a>
        <a href="contact.php" style="padding-right: 8px">CONTACT</a>
        <a href="agents.php" style="padding-right: 8px">AGENTS</a>
    </div>
    <hr class="footer-line">
    <div class="social-icons" style="margin-top: 20px; display: flex; gap: 20px; justify-content: center;">
        <a href="#"><ion-icon class="social" name="logo-facebook" style="font-size: 50px"></ion-icon></a>
        <a href="#"><ion-icon class="social" name="logo-pinterest" style="font-size: 50px"></ion-icon></a>
        <a href="#"><ion-icon class="social" name="logo-twitter" style="font-size: 50px"></ion-icon></a>
        <a href="#"><ion-icon class="social" name="logo-instagram" style="font-size: 50px"></ion-icon></a>
    </div>
    <div class="social-names" style="margin-top: 20px; display: flex; gap: 20px; justify-content: center; font-size: 15px;">
        <a href="#">Facebook</a>
        <a href="#">Pinterest</a>
        <a href="#">Twitter</a>
        <a href="#">Instagram</a>
    </div>
    <div class="footer-text" style="text-align: center; margin-top: 20px;">
        <p>
            Finding your dream home is just the beginning <br> Let us help you build a future full of possibilities.
        </p>
    </div>
    <div class="footer-contact" style="margin-top: 20px; display: flex; flex-wrap: wrap; gap: 10px; justify-content: center;">
        <ion-icon style="color: #FBF8EF;" name="mail-outline"></ion-icon>
        <p>dwella@gmail.com</p>
       <ion-icon style="color: #FBF8EF;" name="call-outline"></ion-icon>
        <p>+970 568139259</p>
      <ion-icon style="color: #FBF8EF;" name="home-outline"></ion-icon>
        <p style="text-align: center;">Dwella Real Estate<span style="display: block;">Ramallah, El-Ersal Street</span></p>
    </div>
    <hr class="footer-line" style="margin-top: 50px;">
    <p style="margin-top: 20px; text-align: center;">&copy; 2024 DWELLA. All rights reserved.</p>
</footer>



<script src="scripts/home.js"></script>
</body>
</html>
