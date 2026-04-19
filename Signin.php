<?php
ob_start();
session_start();  

$host = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "adminuser";  
$tblname = "tbl1";        

if (isset($_POST["btn"])) {
    $signin = $_POST["btn"];
    $username = $_POST["username"];
    $password = ($_POST["password"]);
    $s2 = $_POST["s2"];

    try {
        $dsn = "mysql:host=$host;dbname=$dbname";
        $con = new PDO($dsn, $username_db, $password_db);
        
        $sql = "SELECT * FROM $tblname WHERE Username = :username";  
        $stmt = $con->prepare($sql);
        $stmt->execute([":username" => $username]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            if (password_verify($password, $result["Password"])) {
                $_SESSION['username'] = $username;
                    if ($result["Type"] == "Admin" && $s2 == "Admin") {
                    header("Location: dashbordadmin.php?signin=" . urlencode($signin));
                    exit; 
                } else if ($result["Type"] == "User" && $s2 == "User") {
                    header("Location: firstpage.php");
                    exit; 
                } else {
                    echo "<script>alert('Something went wrong. Please try again');</script>";
                }
            } else {
                echo "<script>alert('Invalid password');</script>";
            }
        } else {
            echo "<script>alert('User not found');</script>";
        }
    } catch (PDOException $a) {
        echo "<p>Error: " . $a->getMessage() . "</p>";
    }
}

ob_end_flush();  
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="firstpage.css">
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


.video-background {
position: absolute;
top: 0;
left: 0;
width: 100%;
height: 100%;
z-index: -1; 
}
.usernamediv,.passdiv,#s2{
  width:320px ;
  height: 50px;

  border:2px solid #003366;
  margin: auto;
  background-color: rgb(235, 231, 231);
  border-radius: 10px;
  display: flex;
  justify-content: space-around;
  align-items: center;
  outline: 3px solid rgb(255, 255, 255);
  outline-offset: -5px;
  margin-top: 50px;
  
}
#s2{
  margin-top:20px;
  padding-left:10px;
  padding-right:20px;
  cursor:pointer;

}
.passdiv{
  margin-top: 20px;
}
svg{
  width: 25px;
  height: 25px;
}
.Logindiv{
    max-width: 370px;
    height: 500px;
    margin: 100px auto;
    background-color: white;
    border: none;
    border-radius: 10px;
    box-shadow: 5px 5px 10px rgb(0, 0, 0);
    border: 5px solid #003366;

}
.Username,.Password{
  width: 250px;
  height: 45px;
  border-radius: 10px;
  border: none;
  background-color: transparent;
  font-size: 20px;
  color: #003366;
}
.Username:focus,.Password:focus{
  border: none;
  outline: none;
}
.h22{
  color: #003366;
  text-align: center;
  margin-top: 50px;
  font-size: 30px;

}
.btn{
  width: 315px;
  height: 40px;
  border:none;
  background-color: #003366;
  border-radius: 7px;
  color: white;
  margin: 25px 23px;
  cursor: pointer;
  cursor: pointer;
  letter-spacing: 5px;

}
.btn:hover{
  background-color: #f9a405;
}
.btn:focus{
  border: 2px inset white;
}
.ptext{
  font-family: Arial, Helvetica, sans-serif;
  color: gray;
  font-weight: 100;
  text-align: center;
}
span{
  color: #f9a405;
  cursor: pointer;
  text-decoration: none;
}
a{
  text-decoration: none;


}
span:hover{
  text-decoration: 1px underline #f9a405;
  transition-duration: 0.3s;


}








</style>
   
</head>
<body>

    <div class="video-background">

        <video autoplay muted loop id="background-video">
          <source src="172612-847659365_small.mp4" type="video/mp4">
          Your browser does not support the video tag.
        </video>
      </div>
      <div class="Logindiv">
        <h2 class="h22">SIGNIN</h2>
        <form action="signin.php" method="POST">
          <div class="usernamediv">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#f9a405" d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464l349.5 0c-8.9-63.3-63.3-112-129-112l-91.4 0c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304l91.4 0C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7L29.7 512C13.3 512 0 498.7 0 482.3z"/></svg>
            <input type="text" name="username" class="Username" placeholder="Username" required>
          </div>
          <div class="passdiv">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#f9a405" d="M144 144l0 48 160 0 0-48c0-44.2-35.8-80-80-80s-80 35.8-80 80zM80 192l0-48C80 64.5 144.5 0 224 0s144 64.5 144 144l0 48 16 0c35.3 0 64 28.7 64 64l0 192c0 35.3-28.7 64-64 64L64 512c-35.3 0-64-28.7-64-64L0 256c0-35.3 28.7-64 64-64l16 0z"/></svg>
            <input type="password" name="password" class="Password" placeholder="Password" required>
          </div>
          <select name="s2" id="s2">
             <option value="User">User</option>
             <option value="Admin">Admin</option>
          </select>  
  
            <button type="submit" class="btn" name="btn">SIGNIN</button>
            <p class="ptext">
              Dont have an account? <a href="Signup.php"><span>SIGNUP</span></a>
            </p>
        </form>
      </div>



      

</body>