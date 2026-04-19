<?php
ob_start();

$host = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "adminuser";
$tblname = "tbl2";

if (isset($_POST["update"])) {
    $rezervationname = $_POST["rezervationname"];
    $checkin = $_POST["checkin"];
    $checkout = $_POST["checkout"];
    $price = $_POST["price"];
    $email = $_POST["email"];
    $phonenumber = $_POST["phonenumber"];
    $total = $_POST["total"];
    $ID=$_GET["ID"];
    $update=$_POST["update"];


    try {
        $dsn = "mysql:host=$host;dbname=$dbname";
        $conn = new PDO($dsn, $username_db, $password_db);
        
        $sql = "UPDATE $tblname SET 
        Checkin = :checkin,
        Checkout = :checkout,
        Price = :price,
        Email = :email,
        Phonenumber = :phonenumber,
        Totalprice = :total,
        Rezervationname = :rezervationname
        WHERE Id = :ID"; 


        $stmt = $conn->prepare($sql);

        $stmt->execute([
          ":checkin" => $checkin,
          ":ID"=>$ID, 
          ":checkout" => $checkout, 
          ":price" => $price, 
          ":email" => $email, 
          ":phonenumber" => $phonenumber, 
          ":total" => $total, 
          ":rezervationname" => $rezervationname]);

        header("Location: dashbordadmin.php?update=".urlencode($update));
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&family=Playwrite+AU+SA:wght@100..400&display=swap" rel="stylesheet">
    <title>Document</title>
    <style>
*{

padding: 0px;
margin: 0px;
font-family: "IBM Plex Mono", serif;
font-weight: 1000;
font-style: normal;
box-sizing: border-box;



}
.menu{
background-color: #003366;
width: 50px;
height: 50px;
border: none;
border-radius: 5px;
margin-left: 310px;
cursor: pointer;
display: inline-block;  

}

.divhead{
width: 300px;
height: 100%;
position: fixed;
top: 0px;
background-color: #003366;
}
.Logo{
width: 300px;
height: 300px;
}


.li1,.li2,.li3,.li4{
text-decoration: none;
list-style-type: none;
color: white;
font-size: 25px;
font-weight: 1000;
text-align: left;
background-color: #f9a405;
border-radius: 20px;
width: 200px;
height: 35px;
margin:30px  auto;
padding-left: 10px;
cursor: pointer;
padding-top: 8px;
padding-bottom: 6px;
animation-name: List;
animation-duration: 0.5s;
animation-iteration-count: 1;
box-shadow: 0px 1px 5px #f2ba54;



}
#Divbody{
background-color: white;
max-width: 1500px;
height: auto;
margin-left: 320px;
margin-top: 50px;
margin-right: 20px;
display: block;
border-radius: 10px;
box-shadow: 5px 5px 5px black;
padding: 10px;

}
.li1:hover,.li2:hover,.li3:hover,.li4:hover{
background-color: #fbb532;
transition-duration: 0.3s;

}
@keyframes List{
0%{width: 20px; display: none;}
100%{width: 200px; display: block;}
}
.li2{
outline: 1px solid white;
outline-offset: 3px;
}
.video-background {
position: fixed;
top: 0;
left: 0;
width: 100%;
height: 100%;
object-fit: cover; 
z-index: -1;

}
.proombooking{
font-size: 30px;
color: #f9a405;
text-align: center;
}

.vija{
width: 70%;
height: 2px;
background-color: rgb(0, 51, 102);
margin: auto;
margin-top: 20px;

}
#s1{
width: 300px;
height: 40px;
outline: 2px solid #f9a405;
border-radius: 2px;
background-color: rgb(241, 237, 237);
border-radius: 10px;

margin: 20px 430px;



color: #003366;
outline-offset: 2px;
cursor: pointer;
padding-left: 5px;
}



.option{
background-color: rgb(241, 237, 237);
border-radius: 10px;
color: #003366;
cursor: pointer;
}


.Divimage {
width: 100%;
height: 700px; 
display: flex;
justify-content: center;  
align-items: center;     
}

.Logo2 {
width: 700px;  
height: auto;
margin-left: 100px;
opacity: 0;  
transform: translateY(-100px); 
animation: slideIn 1s forwards;  
}
@keyframes slideIn {
0% {
transform: translateY(-100px); 
opacity: 0; 
}
100% {
transform: translateY(-50px); 
opacity: 1; 
}
}
#divbody{
max-width: 100%;
height: auto;
margin-left: 300px;


}

#background-video {
object-fit: cover; 
width: 100%;
height: 100%;
}

.divhead:hover .menu{
display: inline-block;
}
.li1{
font-size: 25px;

}

svg,.svgextra{
width: 30px;
margin-left: 10px;
margin-right: 10px;

}
.svgextra{
    margin-left: 0px;
    width: 20px;
    margin-left: 0px;
    margin-right: 5px;
    
}
@media(max-width:1900px){
.Logo2{
width: 500px;
height: 500px;
margin-top: -250px;

}
.li1,.li2,.li3,.li4{
width: 200px;
height: 40px;
font-size: 20px;

}
svg{
width: 20px;

}
}
.divrezervation{
        width: 1200px;
        height: 450px;
        background-color: white;
        margin: auto;
        margin-top: 50px;
        border-radius: 10px;
        text-align: center;
        padding-top: 20px;
        font-size: 25px;
        color: #003366;
      }

.Divbodynbody{
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
    padding: 20px;
  }
  .Divbodynbody:nth-child(5){
    margin-top: 50px;


  }



  label{
    display: block;
    font-size: 16px;
  }
  .main{
    margin-top: -180px;
    display: flex;
    justify-content: center;
    gap: 20px;

  }
  .buttons{
    margin-top: 100px;
    margin-left: 690px;
    width: 600px;
    display:flex;
    justify-content:center;
    gap:-5px;

  }
  a{
    text-decoration:none;
  }
  .cancel{
    width: 150px;
    height: 35px;
    border-radius: 10px;
    border: 2px solid #003366;
    color: #003366;
    cursor: pointer;
    transition: width ease 0.5s;




    
  }
  .PDF{
    width: 150px;
    height: 35px;
    border-radius: 10px;
    border: 2px solid white;
    background-color: #f9a405;
    color: white;
    cursor: pointer;
    float: left;
    transition: width ease 0.5s;
    margin-left:20px;

  }
  
  #divdhoma{
    width: 80%;
    height: 200px;
    margin: auto;
    margin-top: 20px;
    background-color: white;
    display: flex;
    
    justify-content: center;

    gap: 30PX;
  }
  .pp{
    display: block;
    gap: 40px;
              }
  .rezervate{
    width: 150px;
    height: 35px;
    border-radius: 10px;
    border: 2px solid #f9a405;
    color: #f9a405;
    cursor: pointer;
    float: left;
    margin-left: 20px;
    transition: width ease 0.5s;

  }
  input{
    width: 170px;
    height: 30px;
    padding-left: 10px;
    border: 2px solid #003366;
    border-radius: 5px;
  }
  .rezervate:hover,.cancel:hover,.PDF:hover{
    width: 180px;
  }
  .rezervate:hover{
    color: white;
    border: none;
    background-color: #f9a405;
  }
  .cancel:hover,.PDF:hover{
    color: white;
    border: none;
    background-color: #003366;
    transition-duration: 0.3s;
  }
  .vija2{
    width: 80%;
    height: 1px;
    background-color: rgb(222, 222, 222);
    margin: auto;
    margin-top: 70px;
    
  }

  .room {
    background-color: #fff;
    border-radius: 10px;
    width: 350px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    text-align: center;
    padding: 20px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 2px solid #f9a405;
    margin-bottom: 30px;
  }
  
  .room:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
  }
  
  .room h2 {
    color: #003366;
    margin-top: 15px;
    font-size: 24px;
    font-weight: bold;
  }
  
  .room p.description {
    color: #666;
    font-size: 16px;
    margin-top: 10px;
    width: 100%;
    height: 50px;
  }
  
  .room p.type {
    font-size: 14px;
    color: #003366;
    margin-top: 5px;
    font-weight: bold;
  }
  
  .room .price {
    font-size: 18px;
    color: #003366;
    margin-top: 15px;
    font-weight: bold;
  }
  
  .room .reservebtn {
    background-color: #f9a405;
    border: none;
    padding: 10px 20px;
    color: white;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 50px;
    transition: background-color 0.3s ease;
  }
  
  .room .reservebtn:hover {
    background-color: #e89b04;
  }
  
  .Divimage {
    position: relative;
    width: 100%;
    height: 250px;
  }
  
  .Divimage img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 8px;
  }
  
  .extras,.extras2,.extras3{
    position: absolute;
    bottom: 10px;
    left: 10px;
    background-color: rgba(0, 0, 0, 0.6);
    color: white;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 5px;
  }

  #qmimitotal{
    margin-top: -10px;
  }
  .extras2{
    bottom: 50px;

  }
  .extras3{
    bottom: 85px;
  }
  
  .feature-icon {
    font-size: 18px;
  }
  
  .extras p {
    margin: 0;
  }



    </style>
</head>
<body>




<?php
$host="localhost";
$username_db="root";
$password_db="";
$dbname="adminuser";
$tblanme="tbl2";
if(isset($_GET["ID"])){
    $ID=$_GET["ID"];
    try{
        $dsn="mysql:host=$host;dbname=$dbname";
        $conn=new PDO($dsn,$username_db,$password_db);
        $sql="SELECT * FROM $tblanme WHERE Id=:ID";
        $stmt=$conn->prepare($sql);
        $ID=$_GET["ID"];
        $stmt->execute([":ID"=>$ID]);
        $resultt=$stmt->fetch(PDO::FETCH_ASSOC);
    }
    catch(PDOException $a){
        echo "Error";
    }
}
?>

<div class="video-background">

<video autoplay muted loop id="background-video">
  <source src="172612-847659365_small.mp4" type="video/mp4">
  Your browser does not support the video tag.
</video>
</div>

</div>
      <div class="divrezervation">
        <p>Make an rezervation</p>
        <div class="vija2"></div>
        <div id="divdhoma">
          <div class="pp">
            <p class="Tedhenat" ></p>
            <p class="Tedhenat" ></p>

          </div>
          


          

          <img src="" class="Tedhenat" alt="">

        </div>


        <form action="" method="POST" id="f1" >
          <div class="main">
            <div>
              <label for="rezervationname">Rezervation Name</label>
              <input type="text" name="rezervationname" value="<?php echo htmlspecialchars($resultt["Rezervationname"]); ?>" placeholder="Rezervation Name">
            </div>
            <div>
              <label for="checkin">Check in</label>
              <input type="date" name="checkin" value="<?php echo htmlspecialchars($resultt["Checkin"]);?>" id="checkin" >
            </div>
            <div>
              <label for="checkout">Check out</label>
              <input type="date" name="checkout" value="<?php echo htmlspecialchars($resultt["Checkout"]);?>" placeholder="Check out" id="checkout">
            </div>
            <div>
              <label for="price">Price</label>
              <input type="number" name="price" value="<?php echo htmlspecialchars($resultt["Price"]);?>"  placeholder="Price"  id="totalprice">
            </div>
            <div>
              <label for="email">Email</label>
              <input type="text" name="email" value="<?php echo htmlspecialchars($resultt["Email"]);?>" placeholder="Email">
            </div>
            <div>
              <label for="phonenumber">Phone number</label>
              <input type="tel" name="phonenumber" value="<?php echo htmlspecialchars($resultt["Phonenumber"]);?>" placeholder="Phone number">
            </div>
          </div>
          <div class="total">
            <label for="total">Total Price</label>
            <input type="text" value="<?php echo htmlspecialchars($resultt["Totalprice"]);?>" name="total" id="qmimitotal" >


          </div>


          <div class="buttons">
          <input type="button" value="Cancel" onclick="document.getElementById('f1').reset();" name="cancel" class="cancel">
          <input type="submit" value="Update" name="update" class="rezervate">


          </div>



        </form>
       

      </div>








      <script>
         let checkin=document.getElementById("checkin").value;
      let checkout=document.getElementById("checkout").value;
      let totalprice=document.getElementById("totalprice");
      


  document.querySelectorAll(".reservebtn").forEach(button => {
    button.addEventListener("click", function() {
      document.getElementById("rezervation").style.display="block"
      let Roomtype = this.closest('.room').querySelector('.roomtype').innerText;
      let Guess = this.closest('.room').querySelector('.Guess').innerText;
      let imgroom = this.closest('.room').querySelector('.ImgRoom').src;
      let price = this.closest('.room').querySelector('.pricenight').innerText;
      let priceN =parseInt(price) ;






      document.getElementsByClassName("Tedhenat")[0].innerText ="RoomType: "+ Roomtype;
      document.getElementsByClassName("Tedhenat")[1].innerText ="Guessts: "+ Guess;
      document.getElementsByClassName("Tedhenat")[2].src=imgroom
      totalprice.value=priceN

      document.getElementById("checkout").addEventListener("input", function() {
  let checkinDate = new Date(document.getElementById("checkin").value);
  let checkoutDate = new Date(document.getElementById("checkout").value);
  
  if (checkinDate && checkoutDate && checkoutDate > checkinDate) {
    let timeDiff = checkoutDate - checkinDate;
    let days = timeDiff / (1000 * 3600 * 24); 
    
    let priceT = days * priceN;

    
    document.getElementById("qmimitotal").value =priceT;
  } else {
    alert("Ju lutem sigurohuni që datat janë të sakta.");
  }
});
  


    });

  });
      </script>
     
    
</body>
</html>