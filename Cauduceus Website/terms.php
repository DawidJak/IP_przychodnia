<!DOCTYPE html>
<html>
<head>
<title>Caduceus</title>
</head>
<body>
<?php
ini_set('display_errors', 'On');
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Caduceus";

$conn = mysqli_connect($servername, $username, $password, $dbname);
$sql_doctor= mysqli_query($conn, "SELECT  `nrIdentyfikacji`, `imie`, `nazwisko` FROM `Pracownik` WHERE `rodzajPracownika` = 'Lekarz'");
?>
<div class=Menu>
<a href="index.php">
<button => Main </button>
</a>
<a href="terms.php">
<button => Terms </button>
</a>
<a href="equipment.php">
<button => Equipmment </button>
</a>
</div>
<H1> Reserving a Term </H1>
<form method="post" action=success.php>
Patient First Name: <input type="text" name=fname> <br>
Patient Last Name: <input type= text name=lname><br>
PESEL: <input type=text name=PESEL> <br>
Physician: <select name="doctor">
<?php
    while($row = mysqli_fetch_assoc($sql_doctor)){
       echo " <option value ='{$row['nrIdentyfikacji']}'>{$row['imie']}  {$row['nazwisko']}</option> ";
    }
?>
</select>
<br>
Date: <input type="date" name=date> <br>
Time <input type="time" name=time> <br>
<button type= "sumbit"> Submit</button>
</form>
<?php
mysqli_close($conn);
?>
</body>
</html>
