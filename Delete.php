<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $host = "localhost";
    $username_db = "root";
    $password_db = "";
    $dbname = "adminuser";
    $tblname = "tbl2";

    if(isset($_GET["ID"]) && isset($_GET["Rezervationname"])){
        $rezervationname = $_GET["Rezervationname"];
        $id = $_GET["ID"];

        try {
            $dsn = "mysql:host=$host;dbname=$dbname";
            $conn = new PDO($dsn, $username_db, $password_db);
            $sql = "DELETE FROM $tblname WHERE Id=:id";

            $stmt = $conn->prepare($sql);

            $stmt->execute([":id" => $id]);

            header("Location: dashbord.php?Rezervationname=" . urlencode($rezervationname));
            exit;

        } catch(PDOException $a) {
            echo "Error: " . $a->getMessage();
        }

    }
    ?>
</body>
</html>
