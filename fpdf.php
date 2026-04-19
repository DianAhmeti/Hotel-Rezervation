<?php
require("./fpdf/fpdf.php");


  $host="localhost";
  $username_db="root";
  $password_db="";
  $dbname="adminuser";
  $tblname="tbl2";

  if (isset($_POST["btn"])) {
    if (empty($_POST["rezervationname"]) || empty($_POST["checkin"]) || empty($_POST["checkout"]) || empty($_POST["price"]) || empty($_POST["email"]) || empty($_POST["phonenumber"]) || empty($_POST["total"])) {
      die("Please fill all inputs");
    }

    $rezervationname = $_POST["rezervationname"];
    $checkin = $_POST["checkin"];
    $checkout = $_POST["checkout"];
    $price = $_POST["price"];
    $email = $_POST["email"];
    $phonenumber = $_POST["phonenumber"];
    $total = $_POST["total"];

    try {
      $dsn = "mysql:host=$host;dbname=$dbname";
      $conn = new PDO($dsn, $username_db, $password_db);
      $sql = "INSERT INTO $tblname (Rezervationname, Checkin, Checkout, Price, Email, Phonenumber, Totalprice) VALUES(:rezervationname, :checkin, :checkout, :price, :email, :phonenumber, :total)";
      $stmt = $conn->prepare($sql);
      $stmt->execute([":rezervationname" => $rezervationname, ":checkin" => $checkin, ":checkout" => $checkout, ":price" => $price, ":email" => $email, ":phonenumber" => $phonenumber, ":total" => $total]);
      
      header("Location: dashbord.php?Rezervationname=" . urlencode($rezervationname));
      exit();

    } catch (PDOException $a) {
      echo "<script>alert('Error: " . $a->getMessage() . "');</script>";
    }
  }
  if(isset($_POST["pdf"])){
    if (empty($_POST["rezervationname"]) || empty($_POST["checkin"]) || empty($_POST["checkout"]) || empty($_POST["price"]) || empty($_POST["email"]) || empty($_POST["phonenumber"]) || empty($_POST["total"])) {
      die("Please fill all inputs");
    }
    $rezervationname=$_POST["rezervationname"];
    $checkin=$_POST["checkin"];
    $checkout=$_POST["checkout"];
    $price=$_POST["price"];
    $email=$_POST["email"];
    $phonenumber=$_POST["phonenumber"];
    $total=$_POST["total"];






        $pdf=new FPDF("P","mm","A4");
        $pdf->AddPage();
        $pdf->SetFont("Arial","",10);
        $pdf->Image('D-removebg-preview.png',80,0,50);
        $pdf->Ln(30);
        $pdf->Cell(0,10,"Welcome to 'Diona Luxury'",0,1,"C");
        $pdf->Ln(-3);
        $pdf->Cell(0,10,"Contact Us: 045500510",0,1,"C");
        $pdf->Ln(-3);
        $pdf->Cell(0,10,"Email Us: Dionaluxury@gmail.com",0,1,"C");
        $pdf->Ln(-3);
        $pdf->Cell(0,10,"Addresa: Rruga Imer Ukshini nr 28",0,1,"C");
        $pdf->Ln(10);
        $pdf->SetFont("Arial","",15);
        $pdf->Cell(100,10,"Rezervation-name: ".$rezervationname,1,1,"L");
		$pdf->Ln(5);
		$pdf->Cell(120,10,"Rezervation-Email: ".$email,1,1,"L");
		$pdf->Ln(5);
		$pdf->Cell(100,10,"Nr.Phone: ".$phonenumber,1,1,"L");

        $pdf->Line(10, 75, 200, 75);
        $pdf->Ln(5);
        $pdf->Cell(40,10,"Checkin: ",1,0,"L");
		$pdf->SetFont("Arial","",15);
        $pdf->Cell(40,10,$checkin,1,0 ,"C");
		$pdf->SetLeftMargin(120);
		$pdf->SetFont("Arial","",15);
		$pdf->Cell(40,10,"Checkout: ",1,0,"L");
		$pdf->SetFont("Arial","",15);
        $pdf->Cell(40,10,$checkout,1,1 ,"C");
		$pdf->SetLeftMargin(10);
		$pdf->Ln(10);
		$pdf->SetFont("Arial","",15);
		$pdf->Cell(90,10,"Price per night",1,0,"L");
		$pdf->SetFont("Arial","",15);
		$pdf->Cell(30,10,$price."$",1,1,"C");
		$pdf->SetFont("Arial","",15);
		$pdf->Cell(90,10,"Total Price",1,0,"L");
		$pdf->Cell(30,10,$total."$",1,1,"C");
        $pdf->Output("D","fpdf.pdf");
		exit;
    

}

 
?>