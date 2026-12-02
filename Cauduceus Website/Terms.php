<!DOCTYPE html>
<html>
<head>
<title>Caduceus</title>
</head>
<body>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Caduceus";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
$sql_doctor= mysqli_query($conn, "SELECT  `nrIdentyfikacji`, `imie`, `nazwisko` FROM `Pracownik` WHERE `rodzajPracownika` = 'Lekarz'");
?>
<a href="Terms.php">
<button > Terms </button>
</a>
<H1> Adding a patient </H1>
<form method="post">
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
$Fname = $_POST["fname"];
$Lname= $_POST["lname"];
$pesel = $_POST["PESEL"];
$date=$_POSt["Date"];
$time =$_POST["Time"];
$doctor=$_POST["Doctor"];
$sql= "INSERT INTO `Pacjent` (`Imie`, `Nazwisko`, `PESEL`) VALUES ( '{$Fname}', '{$Lname}', '{$pesel}')";
$sql="SELECT `idPacjent` from Pacjent WHERE `PESEL`={$pesel};";
$id=mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($id);
$id=$row('idPacjent');
$sql=" INSERT INTO `Wizyta`VALUES ('{$doctor}', '{$date} {$time}', NULL, '{$id}', NUll);";

if (mysqli_query($conn, $sql)) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
};
mysqli_close($conn);
?>
</body>
</html>
