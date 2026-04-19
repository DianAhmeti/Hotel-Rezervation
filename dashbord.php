<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dashbord.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&family=Playwrite+AU+SA:wght@100..400&display=swap" rel="stylesheet">
    <title>Document</title>
    <style>
table {
    width: 100%;
    max-width: 1400px;
    margin: 20px;
    border-collapse: collapse; 
    background-color: #fff;
    margin-left:-5px;
    border-radius:10px;
    margin-top:50px;
}

table th {
    background-color: #003399;
    color: white;
    padding: 8px;
    text-align: center;
    border: 1px solid #ddd;    
    font-size:15px;
}


table td {
    padding: 5px;
    text-align: left;
    border: 1px solid #ddd; 
    font-size:15px;

}

table tr:hover {
    background-color: #f5f5f5;
}

th, td {
    border-left: 1px solid #ddd;
}

th:first-child, td:first-child {
    border-left: none;
}

script {
    margin-top: 20px;
}

.alert {
    padding: 10px;
    background-color: #f44336;
    color: white;
    border-radius: 5px;
    width: 100%;
    text-align: center;
    margin-top: 10px;
}
.Update{
    padding: 5px 10px;
    margin-right: 10px; 
    text-decoration: none;
    border-radius: 4px;
    color: white; 
    background-color:rgb(0, 98, 255); 
    transition: background-color 0.3s, color 0.3s;
}
.Delete{
    padding: 5px 10px;
    margin-right: 10px; 
    text-decoration: none;
    border-radius: 4px;
    color: white; 
    background-color: rgb(255, 0, 0); 
    transition: background-color 0.3s, color 0.3s;
}


.Update:hover {
    background-color:rgb(3, 67, 204);
    color: #f1f1f1;
}
.Delete:hover {
    background-color: rgb(209, 0, 0);
    color: #f1f1f1;
}
.updatedelete{
    display:flex;
    justify-content:center;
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
    

    <div id="DivKryesor">

        <div class="divhead">

            <img src="D.gif" alt="" class="Logo">
            <div class="Lists">
            <a href="firstpage.php"><li class="li1" ><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#ffffff" d="M575.8 255.5c0 18-15 32.1-32 32.1l-32 0 .7 160.2c0 2.7-.2 5.4-.5 8.1l0 16.2c0 22.1-17.9 40-40 40l-16 0c-1.1 0-2.2 0-3.3-.1c-1.4 .1-2.8 .1-4.2 .1L416 512l-24 0c-22.1 0-40-17.9-40-40l0-24 0-64c0-17.7-14.3-32-32-32l-64 0c-17.7 0-32 14.3-32 32l0 64 0 24c0 22.1-17.9 40-40 40l-24 0-31.9 0c-1.5 0-3-.1-4.5-.2c-1.2 .1-2.4 .2-3.6 .2l-16 0c-22.1 0-40-17.9-40-40l0-112c0-.9 0-1.9 .1-2.8l0-69.7-32 0c-18 0-32-14-32-32.1c0-9 3-17 10-24L266.4 8c7-7 15-8 22-8s15 2 21 7L564.8 231.5c8 7 12 15 11 24z"/></svg>Home</li></a>
            <a href="booking.php"><li class="li2" ><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#ffffff" d="M32 32c17.7 0 32 14.3 32 32l0 256 224 0 0-160c0-17.7 14.3-32 32-32l224 0c53 0 96 43 96 96l0 224c0 17.7-14.3 32-32 32s-32-14.3-32-32l0-32-224 0-32 0L64 416l0 32c0 17.7-14.3 32-32 32s-32-14.3-32-32L0 64C0 46.3 14.3 32 32 32zm144 96a80 80 0 1 1 0 160 80 80 0 1 1 0-160z"/></svg></i>Booking</li></a>
            <a href="aboutus.php"><li class="li3" ><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#ffffff" d="M72 88a56 56 0 1 1 112 0A56 56 0 1 1 72 88zM64 245.7C54 256.9 48 271.8 48 288s6 31.1 16 42.3l0-84.7zm144.4-49.3C178.7 222.7 160 261.2 160 304c0 34.3 12 65.8 32 90.5l0 21.5c0 17.7-14.3 32-32 32l-64 0c-17.7 0-32-14.3-32-32l0-26.8C26.2 371.2 0 332.7 0 288c0-61.9 50.1-112 112-112l32 0c24 0 46.2 7.5 64.4 20.3zM448 416l0-21.5c20-24.7 32-56.2 32-90.5c0-32.8-18.7-81.3-48.4-107.7C449.8 183.5 472 176 496 176l32 0c61.9 0 112 50.1 112 112c0 44.7-26.2 83.2-64 101.2l0 26.8c0 17.7-14.3 32-32 32l-64 0c-17.7 0-32-14.3-32-32zm8-328a56 56 0 1 1 112 0A56 56 0 1 1 456 88zM576 245.7l0 84.7c10-11.3 16-26.1 16-42.3s-6-31.1-16-42.3zM320 32a64 64 0 1 1 0 128 64 64 0 1 1 0-128zM240 304c0 16.2 6 31 16 42.3l0-84.7c-10 11.3-16 26.1-16 42.3zm144-42.3l0 84.7c10-11.3 16-26.1 16-42.3s-6-31.1-16-42.3zM448 304c0 44.7-26.2 83.2-64 101.2l0 42.8c0 17.7-14.3 32-32 32l-64 0c-17.7 0-32-14.3-32-32l0-42.8c-37.8-18-64-56.5-64-101.2c0-61.9 50.1-112 112-112l32 0c61.9 0 112 50.1 112 112z"/></svg>About Us</li></a>
            <a href="dashbord.php"><li class="li4" ><svg xmlns="http://www.w3.org/2000/svg" class="width:10px;" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#ffffff" d="M128 0c17.7 0 32 14.3 32 32l0 32 128 0 0-32c0-17.7 14.3-32 32-32s32 14.3 32 32l0 32 48 0c26.5 0 48 21.5 48 48l0 48L0 160l0-48C0 85.5 21.5 64 48 64l48 0 0-32c0-17.7 14.3-32 32-32zM0 192l448 0 0 272c0 26.5-21.5 48-48 48L48 512c-26.5 0-48-21.5-48-48L0 192zM329 305c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-95 95-47-47c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l64 64c9.4 9.4 24.6 9.4 33.9 0L329 305z"/></svg>Rezervation</li></a>

            </div>
        </div>
        <button class="menu"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#ffffff" d="M0 96C0 78.3 14.3 64 32 64l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 128C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 288c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32L32 448c-17.7 0-32-14.3-32-32s14.3-32 32-32l384 0c17.7 0 32 14.3 32 32z"/></svg></button>

    
        <div id="divbody">
            <h3 class="h33">Your Rezervation</h3>
        <?php
    $host="localhost";
    $username_db="root";
    $password_db="";
    $dbname="adminuser";
    $tblname="tbl2";
 
    if (isset($_GET['Rezervationname'])) {
        $rezervationname = $_GET['Rezervationname'];
        echo "<script>alert('Done')</script>";
        try{
            $dsn="mysql:host=$host;dbname=$dbname";
            $conn=new PDO($dsn,$username_db,$password_db);
            $sql="SELECT * FROM $tblname WHERE Rezervationname=:rezervationname";
            $stmt=$conn->prepare($sql);
            $rezervationname = $_GET['Rezervationname'];
            $stmt->execute([":rezervationname"=>$rezervationname]);
            $user=$stmt->fetchAll(PDO::FETCH_ASSOC);
            echo "<table >

                        <tr>
                            <th>Rezervation-name</th>
                            <th>Checkin</th>
                            <th>Checkout</th>
                            <th>Price</th>
                            <th>Email</th>
                            <th>Phonenumber</th>
                            <th>Totalprice</th>
                            <th>Update/Delete</th>
   
                        </tr>";
                        foreach($user as $a){
                         echo"<tr>
                            <td>{$a['Rezervationname']}</td>
                            <td>{$a['Checkin']}</td>
                            <td>{$a['Checkout']}</td>
                            <td>{$a['Price']}</td>
                            <td>{$a['Email']}</td>
                            <td>{$a['Phonenumber']}</td>
                            <td>{$a['Totalprice']}</td>
                            <td class='updatedelete'><a href='Update.php?ID={$a['Id']}' class='Update'>Update</a> <a href='Delete.php?ID={$a['Id']}&Rezervationname={$a['Rezervationname']}' class='Delete'>Delete</a></td>


                          </tr>";

                        }
                  echo "</table>" ;     
              



        }
        catch(PDOException $a){
            echo "Error: ".$a->getmessage();
        }





    }
    ?>

        </div>
    </div>    
        <script>
          document.querySelector(".menu").addEventListener("click",function(){
            if(document.querySelector(".divhead").style.display=='inline-block'){

                document.querySelector(".divhead").style.display='none'
                document.getElementById("divbody").style.marginLeft="70px"
                document.querySelector(".menu").style.marginLeft="10px"
                document.getElementById("s1").style.marginLeft="560px"
                document.querySelector(".vija").style.width="1100px"
                document.querySelectorAll(".room").forEach(function(room) {
                    room.style.width = "420px";
                });







            }
            else{
                document.querySelector(".divhead").style.display='inline-block'
                document.getElementById("divbody").style.marginLeft=""
                document.querySelector(".menu").style.marginLeft=""
                document.getElementById("s1").style.marginLeft=""
                document.querySelector(".vija").style.width=""
                document.querySelectorAll(".room").forEach(function(room) {
                    room.style.width = "";
                });






            }

        })
    </script>

</body>    