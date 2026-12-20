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
$sql_eq =mysqli_query($conn, "SELECT * FROM `Wyposazenie` ORDER BY `idWyposazenie`")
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
Patient First Name: <input type="text" name=fname required> <br>
Patient Last Name: <input type= text name=lname required><br>
PESEL: <input type=text name=PESEL required> <br>
Physician: <select name="doctor" required>
<?php
    while($row = mysqli_fetch_assoc($sql_doctor)){
       echo " <option value ='{$row['nrIdentyfikacji']}'>{$row['imie']}  {$row['nazwisko']}</option> ";
    }
?>
</select>
<br>
Date: <input type="date" name=date id="startDate" required> <br>
Time <input type="time" name=time id="startTime" required> <br>
Wybrane Wyposażenie: <br>
<?php
while ($row=mysqli_fetch_assoc($sql_eq)){
    echo "<input type=checkbox name=Equip[] id=Equip value={$row['idWyposazenie']}> {$row['nazwa']} <br>" ;
}
?>
<button> Confirm </button>
</form>

<button type= "sumbit"> Submit</button>
</form>
<script>
(function () {
    const startDate = document.getElementById('startDate');
    const startTime = document.getElementById('startTime');

    function localDateString(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    function localTimeString(date) {
        return `${String(date.getHours()).padStart(2, '0')}:${String(date.getMinutes()).padStart(2, '0')}`;
    }

    function updateLimits() {
        const now = new Date();
        const today = localDateString(now);
        const currentTime = localTimeString(now);

        // Neither reservation can begin or end before the current date/time.
        startDate.min = today;

        startTime.min = startDate.value === today ? currentTime : '00:00';

// The end of the reservation cannot be earlier than its start.

if (startDate.value === today && startTime.value && startTime.value < currentTime) {
    startTime.setCustomValidity('Choose a start time that is not in the past.');
} else {
    startTime.setCustomValidity('');
}

    }

    [startDate, startTime].forEach(function (field) {
        field.addEventListener('change', updateLimits);
    });

    updateLimits();
    // Refresh the time limits as the current minute changes while the page remains open.
    setInterval(updateLimits, 15000);
})();
</script>
<?php
mysqli_close($conn);
?>
</body>
</html>
