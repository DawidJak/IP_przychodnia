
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

$chosen=$_POST['ID'];

$sql=mysqli_query($conn, "SELECT * FROM `Wyposazenie` WHERE `idWyposazenie`={$chosen};");
?>

</head>
<body>
<?php
$row=mysqli_fetch_assoc($sql);
echo "<H1> {$row['nazwa']} </H1>";
echo "<b>Status:</b> <span class={$row['status']}> {$row['status']} </span> <button onclick='' >Zmień</button>";
?>
<br>

<form method='POST' action=history.php target="historyPopup"
onsubmit="window.open('', 'historyPopup',
'popup=yes,width=300,height=200,resizable=no,scrollbars=yes,toolbar=no,menubar=no,location=no,status=no');">
<?php
echo "<button name=chosen value={$chosen}>  Historia </button>";
?></form>
<form method='POST' action=reserveEQ.php target="reservePopup"
onsubmit="window.open('', 'reservePopup',
'popup=yes,width=400,height=200,resizable=no,scrollbars=yes,toolbar=no,menubar=no,location=no,status=no');">
<?php
echo "<button name=chosen value={$chosen}> Zarezerwuj </button>";
?>
</from>
</body>
<?php
$sql_status= "UPDATE `Wyposazenie` SET `status` = 'Dostępne' WHERE `Wyposazenie`.`idWyposazenie` = {$chosen} AND `Wyposazenie`.`Producent_idProducent` = {$row['Producent_idProducent']}";
$sql_history ="SELECT * FROM `Raport Naprawy` WHERE `Wyposażenie_idWyposażenie`={$chosen};";
mysqli_close($conn)
?>
</html>
