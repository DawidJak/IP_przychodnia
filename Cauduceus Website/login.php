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
    $stmt = $conn->prepare("SELECT haslo FROM pracownik WHERE nrIdentyfikacji = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($db_password);
        $stmt->fetch();

        if (password_verify($password, $db_password)) {
            $message = "Login successful";
            $toastClass = "bg-success";
            // Start the session and redirect to the dashboard or home page
            session_start();
            $_SESSION['email'] = $email;
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Incorrect password";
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

Login: <input type="text" name=fname><br>
Hasło: <input type="password" name=lname><br>
<a href="login.php">
    Zapomniałem hasło
</a><br>

<a href="index.php">
<button > Zaloguj </button>
</a>
<!-- <a href="terms.php">
<button > Terms </button>
</a>
<a href="equipment.php">
<button > Equipmment </button>
</a> -->
<!-- <H1> This is a test </H1> -->
</body>
</html>