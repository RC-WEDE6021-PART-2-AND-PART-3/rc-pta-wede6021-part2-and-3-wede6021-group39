<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

$message = "";

if (isset($_POST['adminLogin'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($email == "admin@store.co.za" && $password == "admin") {
        $_SESSION['admin'] = $email;
        header("Location: adminDashboard.php");
    } else {
        $message = "Incorrect admin login details.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
</head>
<body>

<h2>Admin Login</h2>

<p style="color:red;"><?php echo $message; ?></p>

<form method="POST">
    <input type="email" name="email" placeholder="Admin Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit" name="adminLogin">Login</button>
</form>

</body>
</html>