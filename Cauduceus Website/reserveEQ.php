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


$sql=mysqli_query($conn, "SELECT * FROM `Wyposazenie` ORDER BY `idWyposazenie`");
?>

</head>
<body>
<form method="post" action="reservationSucces.php">
Rezerwacja start:
<input type="date" id="startDate" name="startDate" required>
<input type="time" id="startTime" name="startTime" required>
<br>
Rezerwacja end:
<input type="date" id="endDate" name="endDate" required>
<input type="time" id="endTime" name="endTime" required>
Wybrane Wyposażenie: <br>
<?php
while ($row=mysqli_fetch_assoc($sql)){
    echo "<input type=checkbox name=Equip[] id=Equip value={$row['idWyposazenie']}> {$row['nazwa']} <br>" ;
}
?>
<button> Confirm </button>
</form>

<script>
(function () {
    const startDate = document.getElementById('startDate');
    const startTime = document.getElementById('startTime');
    const endDate = document.getElementById('endDate');
    const endTime = document.getElementById('endTime');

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
        endDate.min = today;
        startTime.min = startDate.value === today ? currentTime : '00:00';
endTime.min = endDate.value === today ? currentTime : '00:00';

// The end of the reservation cannot be earlier than its start.
if (startDate.value) {
    endDate.min = startDate.value > today ? startDate.value : today;

    if (endDate.value && endDate.value < endDate.min) {
        endDate.value = endDate.min;
    }

    if (endDate.value === startDate.value && startTime.value) {
        endTime.min = startTime.value > (endDate.value === today ? currentTime : '00:00')
        ? startTime.value
        : (endDate.value === today ? currentTime : '00:00');
    }
}

if (startDate.value === today && startTime.value && startTime.value < currentTime) {
    startTime.setCustomValidity('Choose a start time that is not in the past.');
} else {
    startTime.setCustomValidity('');
}

if (endDate.value === today && endTime.value && endTime.value < currentTime) {
    endTime.setCustomValidity('Choose an end time that is not in the past.');
} else {
    endTime.setCustomValidity('');
}
    }

    [startDate, startTime, endDate, endTime].forEach(function (field) {
        field.addEventListener('change', updateLimits);
    });

    updateLimits();
    // Refresh the time limits as the current minute changes while the page remains open.
    setInterval(updateLimits, 15000);
})();
</script>
</body>
</html>
