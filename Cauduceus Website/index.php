<?php
session_start();
?>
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

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if(isset($_SESSION['ID'])){
    $sql_base = mysqli_query($conn, "SELECT * FROM `Pracownik` WHERE `nrIdentyfikacji`={$_SESSION['ID']}");
    $row=mysqli_fetch_assoc($sql_base);
    $_SESSION['imie']=$row['imie'];
    $_SESSION['nazwisko']=$row['nazwisko'];
    $_SESSION['specjalizacja']=$row['specjalizacja'];
    $_SESSION['numerPWZ']=$row['numerPWZ'];
    $_SESSION['type']=$row['rodzajPracownika'];
}else{
    header("Location:login.php");
    exit();
}

?>
</head>
<body>

<div class=Menu>
<a href="index.php">
<button > Main </button>
</a>
<a href="terms.php">
<button > Terms </button>
</a>
<a href="equipment.php" >
<button <?php if($_SESSION['type']=="Lekarz"){echo "disabled";}?>> Equipmment </button>
</a>
<a href="logout.php">
<button> Logout </button>
</a>
</div>
<H1> This is a test </H1>
<div class=profile>
<?php
if(isset($_SESSION['ID'])){
    echo "<b> Imie: </b>{$_SESSION['imie']}<br>";
    echo "<b> Nazwisko: </b>{$_SESSION['nazwisko']}<br>";
    echo "<b> Typ: </b> {$_SESSION['type']} <br>";
    if($_SESSION['type']=="Lekarz"){
    echo "<b> Specjalizacja: </b>{$_SESSION['specjalizacja']}<br>";
    echo "<b> PWZ: </b>{$_SESSION['numerPWZ']}<br>";
    }

}

?>
</div>
</body>
<?php mysqli_close($conn);?>
</html>
