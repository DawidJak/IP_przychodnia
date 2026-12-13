<!DOCTYPE html>
<html>
<head>
<title>Historia</title>
<?php
ini_set('display_errors', 'On');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Caduceus";
$conn = mysqli_connect($servername, $username, $password, $dbname);

$chosen=$_POST['chosen'];


$sql=mysqli_query($conn, "SELECT * FROM `Raport Naprawy` WHERE `Wyposazenie_idWyposazenie`={$chosen} ORDER BY `dataNaprawy`;");
?>

</head>
<body>
<?php

while ($row=mysqli_fetch_assoc($sql)){
    if($row['rodzajUsterki']==""){
        $usterka="usterka nie została podana";
    }else{
        $usterka=$row['rodzajUsterki'];
    }
    echo "{$row['dataNaprawy']}: {$usterka}";
}


?>
</body>
</html>
