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

            <a href="signin.php"><img src="D.gif" alt="" class="Logo"></a>
            <div class="Lists">
                <li class="li4" class="li"><svg xmlns="http://www.w3.org/2000/svg" style="margint-top:20px; width:20px;"    viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#ffffff" d="M128 0c17.7 0 32 14.3 32 32l0 32 128 0 0-32c0-17.7 14.3-32 32-32s32 14.3 32 32l0 32 48 0c26.5 0 48 21.5 48 48l0 48L0 160l0-48C0 85.5 21.5 64 48 64l48 0 0-32c0-17.7 14.3-32 32-32zM0 192l448 0 0 272c0 26.5-21.5 48-48 48L48 512c-26.5 0-48-21.5-48-48L0 192zM329 305c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-95 95-47-47c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l64 64c9.4 9.4 24.6 9.4 33.9 0L329 305z"/></svg>Rezervation</li>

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
 
      if(isset($_GET["signin"]) ||isset($_GET["update"])) {
        echo "<script>alert('Welcome Admin')</script>";
        try{
            $dsn="mysql:host=$host;dbname=$dbname";
            $conn=new PDO($dsn,$username_db,$password_db);
            $sql="SELECT * FROM $tblname";
            $stmt=$conn->prepare($sql);
            $stmt->execute();
            $user=$stmt->fetchAll(PDO::FETCH_ASSOC);
            echo "<table>

                        <tr>
                            <th>Rezervationname</th>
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
                            <td class='updatedelete'>
                               <a href='updateadmin.php?ID={$a['Id']}' class='Update'>Update</a>
                               <a href='deleteadmin.php?ID={$a['Id']}' class='Delete'>Delete</a>
                            </td>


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