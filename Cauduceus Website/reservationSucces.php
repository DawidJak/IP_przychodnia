<!DOCTYPE html>
<html>
<head>
<title>Caduceus</title>
<?php
ini_set('display_errors', 'On');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Caduceus";
$conn = mysqli_connect($servername, $username, $password, $dbname);

$chosen=$_POST["chosen"];
$startDate = $_POST["startDate"];
$startTime = $_POST["startTime"];
$endDate = $_POST["endDate"];
$endTime = $_POST["endTime"];

$worker=1;
$reservation="";

$sql_register="INSERT INTO `Rezerwacja Wyposazenia` (`idRezerwacja Wyposazenia`, `dataRezerwacji`, `dataZakonczeniaRezerwacji`, `Pracownik_nrIdentyfikacji`) VALUES (NULL, '{$startDate} {$startTime}', '{$endDate} {$endTime}', '{$worker}'";

$sql_FindReserve="SELECT `idRezerwacja Wyposazenia` FROM `Rezerwacja Wyposazenia` WHERE `dataRezerwacji`='{$startDate} {$startTime}' AND `dataZakonczeniaRezerwacji`='{$endDate} {$endTime}' AND `Pracownik_nrIdentyfikacji`='{$worker}' LIMIT 1;";

$sql_registerEQ="INSERT INTO `Rezerwacja Wyposazenia_has_Wyposazenie` (`Wyposazenie_idWyposazenie`, `Rezerwacja Wyposazenia_idRezerwacja Wyposazenia`) VALUES ('{$chosen}', '{$reservation}')";

?>

</head>
<body>

</body>
</html>
