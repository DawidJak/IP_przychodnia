<!DOCTYPE html>
<html>
<head>
<title>Caduceus</title>
</head>
<body>

<div class=Menu>
<a href="index.php">
<button > Main </button>
</a>
<a href="terms.php">
<button > Terms </button>
</a>
<a href="equipment.php">
<button > Equipmment </button>
</a>
</div>
<?php
ini_set('display_errors', 'On');
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Caduceus";
$conn = mysqli_connect($servername, $username, $password, $dbname);

$Fname = $_POST["fname"];
$Lname= $_POST["lname"];
$pesel = $_POST["PESEL"];
$date=$_POST["date"];
$time =$_POST["time"];
$doctor=$_POST["doctor"];
$sql= "INSERT IGNORE INTO `Pacjent` (`Imie`, `Nazwisko`, `PESEL`) VALUES ( '{$Fname}', '{$Lname}', '{$pesel}')";

if (mysqli_query($conn, $sql)) {
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
};


$sql="SELECT `idPacjent` from Pacjent WHERE `PESEL`={$pesel};";
$id=mysqli_query($conn, $sql) or die ("error: ".mysqli_error($conn));
$row = mysqli_fetch_assoc($id);

$id2=$row['idPacjent'];
$sql=" INSERT INTO `Wizyta` (`Pracownik_nrIdentyfikacji`, `poczatekWizyty`, `koniecWizyty`, `Pacjent_idPacjent`, `idWizyty`) VALUES ('{$doctor}', '{$date} {$time}', NULL, '{$id2}', NUll);";

if (mysqli_query($conn, $sql)) {
    echo "New Visit created successfully";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
if(!empty($_POST["Equip"])){
    $equipment =$_POST["Equip"];
$sql_visit= "SELECT `idWizyty` FROM `Wizyta` WHERE `Pracownik_nrIdentyfikacji` = '{$doctor}' AND `poczatekWizyty`= '{$date} {$time}' AND `Pacjent_idPacjent`= '{$id2}';" ;
$visit=mysqli_query($conn, $sql_visit) or die ("error: ".mysqli_error($conn));
$row=mysqli_fetch_assoc($visit);
$sql="INSERT INTO `Rezerwacja Wyposazenia` (`idRezerwacja Wyposazenia`, `dataRezerwacji`, `dataZakonczeniaRezerwacji`, `Pracownik_nrIdentyfikacji`) VALUES (NULL, '{$date} {$time}  ', NULL, '{$doctor}')";
mysqli_query($conn,$sql);
$sql_visit= "SELECT `idRezerwacja Wyposazenia` FROM `Rezerwacja Wyposazenia` WHERE `Pracownik_nrIdentyfikacji` = '{$doctor}' AND `dataRezerwacji`= '{$date} {$time}';" ;
$visit=mysqli_query($conn, $sql_visit) or die ("error: ".mysqli_error($conn));
$row2=mysqli_fetch_assoc($visit);

foreach($equipment as $eq){
    $sql_eq="INSERT INTO `Wizyta_has_Wyposazenie` (`Wizyta_idWizyty`, `Wyposazenie_idWyposazenie`) VALUES ('{$row['idWizyty']}', '{$eq}')";
    mysqli_query($conn,$sql_eq);
    $sql_eq ="INSERT INTO `Rezerwacja Wyposazenia_has_Wyposazenie` (`Wyposazenie_idWyposazenie`, `Rezerwacja Wyposazenia_idRezerwacja Wyposazenia`) VALUES ( '{$eq}','{$row2['idRezerwacja Wyposazenia']}')";
    mysqli_query($conn,$sql_eq);

}
}
?>
<br>
<a href="terms.php">

<button > Return </button>
</a>
</body>
</html>
