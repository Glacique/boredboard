
<?php
session_start();
require_once "Fefetch.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

if (!isset($_SESSION["failures"])) {
    $_SESSION["failures"] = 0;
}

if (!isset($_SESSION["lockout"])) {
    $_SESSION["lockout"] = 0;
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$message = "";
$messageClass = "";
$student_id = $_SESSION["student_id"];

if (time() < $_SESSION["lockout"]) {
    $remaining = $_SESSION["lockout"] - time();
    $message = "Too many failed attempts! Please wait " . ceil($remaining / 60) . " minute(s) before trying again.";
    $messageClass = "error";

} else {
    if ($_SESSION["lockout"] > 0) {
        $_SESSION["lockout"] = 0;
        $_SESSION["failures"] = 0;
    } if ($email === "" || trim($password) === "") {
        $message = "Error! Please fill in all required fields.";
        $_SESSION["failures"]++;
        $messageClass = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Error! Please enter valid email address.";
        $_SESSION["failures"]++;
        $messageClass = "error";
    } else {
        $sql = "SELECT id FROM students WHERE email = '$email' AND password = '$password'";
        $result = mysqli_query($conn, $sql);
        if(mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $_SESSION["student_id"] = $row["id"];
            $_SESSION["failures"] = 0;
            header("Location:mainboard.php");
            exit;
        } else {
            $message = "Email or password was incorrect.";
            $_SESSION["failures"]++;
            $messageClass = "error";
        }
    }
}

if ($_SESSION["failures"] >= 5) {
    $_SESSION["lockout"] = time() + 300;

    $message = "Too many failed attempts! Wait 5 minutes before trying again.";
    $messageClass = "error";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Validation</title>
    <link rel="stylesheet" href="mainboardstyle.css">
</head>
<body class="theme-login">
<main>
    <div class="login-box">
        <h1 class="login-title">BoredBoard</h1>

        <div class="<?php echo $messageClass; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>

        <a href="index.html" class="btn btn-blue">
            Back to Login
        </a>
    </div>
</main>
</body>
</html>
