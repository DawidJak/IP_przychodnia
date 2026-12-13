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

$sql_base = "SELECT * FROM `Wyposazenie`";
$sql_prod = mysqli_query($conn, "SELECT `idProducent`, `nazwa`FROM `Producent`;");
?>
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
<div class=Filter>
<H2> Filtry </H2>
<form method="get" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
 Nazwa: <input type=text name=name ><br>
 Producent: <select name="producent" default=%>
<option value=%> Any </option>
 <?php
 while($row = mysqli_fetch_assoc($sql_prod)){
     echo " <option value ='{$row['idProducent']}'>{$row['nazwa']}</option> ";
 }
 ?>
 </select>
 <br>
 Status:<select name=status default="%">
 <option value="%"> Any </option>
 <option value=dostepne> dostępne </option>
 <option value=niedostepne> niedostępne </option>
 </select><br>
 Ostatni przegląd między:<input type=date name=OPmin> i <input type=date name=OPmax><br>
 Sortuj: <select name=sort default=idWyposazenie>
 <option value=idWyposazenie> Domyślne </option>
 <option value=Typ> Typ </option>
 <option value=nazwa> Alfabetycznie </option>
 <option value=dataOstatniegoPrzegladu> Ostatni przegląd </option>
 </select>
 <select name=order default=ASC>
 <option value=ASC>ASC </option>
 <option value=DESC>DESC </option>
</select><br>
<button>Filtruj</button>
 </form>
</div>

<div class=EQList>
<H1> Wyposażenie </H1>
<?php
if(empty($_GET)){
    $name=$producent=$status="%";
    $sort="idWyposazenie";
    $order="ASC";
    $OPmax= "9999-12-31";
    $OPmin= "0000-01-01";
} else{
    $name=$_GET['name'];
    $producent=$_GET['producent'];
    $status =$_GET['status'];
    $sort=$_GET['sort'];
    $order =$_GET['order'];
    $OPmax= $_GET['OPmax'];
    $OPmin= $_GET['OPmin'];
};
if($OPmax ==""){
       $OPmax= "9999-12-31";
}
if($OPmin ==""){
    $OPmin= "0000-01-01";
}
$sql_base=$sql_base."WHERE `Nazwa` like '%{$name}%' AND `Producent_idProducent` like '{$producent}' AND `Status` like '{$status}'   ORDER BY `{$sort}` {$order} ";
// echo "{$sql_base}";
$result= mysqli_query($conn,$sql_base) or die (mysqli_error($conn));
?>
<form method="post" action="eqview.php" target="eqviewPopup"
onsubmit="window.open('', 'eqviewPopup',
'popup=yes,width=300,height=200,resizable=no,scrollbars=yes,toolbar=no,menubar=no,location=no,status=no');">
<?php
echo "<ul>";
while($row =mysqli_fetch_assoc($result)){
    echo "<li> {$row['nazwa']} <button name=ID value='{$row['idWyposazenie']}'> View </button>" ;
}
echo "</ul>";
?>
</form>
</div>
</body>
</html>
