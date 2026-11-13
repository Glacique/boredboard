
<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if ($email === "" || trim($password) === "") {
    $message = "Error! Please fill in all required fields.";
    $messageClass = "error";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $message = "Error! Please enter valid email address.";
    $messageClass = "error";
} else {
    $message = "Form submitted successfully";
    $messageClass = "success";
}
/* I simply did not have time to style the form submitted sheet. */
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
