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

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
$toastClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nrIdentyfikacji = $_POST['nrIdentyfkacji'];
    $haslo = $_POST['haslo'];

    // Prepare and execute
    $stmt = $conn->prepare("SELECT haslo FROM Pracownik WHERE nrIdentyfikacji = ?");
    $stmt->bind_param("s", $nrIdentyfikacji);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($db_password);
        $stmt->fetch();
        if (password_verify($haslo, $db_password)) {
            $message = "Login successful";
            $toastClass = "bg-success";
            // Start the session and redirect to the dashboard or home page
            session_start();
            $_SESSION['ID'] = $nrIdentyfikacji;
            header("Location: index.php");
            exit();
        } else {
            $toastClass = "bg-danger";
        }
    } else {
        $message = "Email not found";
        $toastClass = "bg-warning";
    }

    $stmt->close();
    $conn->close();
}

?>

<h1>Login</h1>
<?php if ($message): ?>

<?php echo $message; ?>
<?php endif; ?>
<form action ="" method=POST >
Login: <input type="text" name=nrIdentyfkacji><br>
Hasło: <input type="password" name=haslo><br>
<a href="login.php">
Zapomniałem hasło
</a><br>

<a href="index.php">
<button > Zaloguj </button>
</a>
<script>
var toastElList = [].slice.call(document.querySelectorAll('.toast'))
var toastList = toastElList.map(function (toastEl) {
    return new bootstrap.Toast(toastEl, { delay: 3000 });
});
toastList.forEach(toast => toast.show());
</script>
</body>
</html>
