<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'DBConn.php';

$message = "";

if (isset($_POST['register'])) {
    $name = $_POST['fullName'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Hash password using MD5 (as required)
    $hash = md5($password);

    // Check if user already exists
    $check = $conn->query("SELECT * FROM tblUser WHERE email='$email'");

    if ($check->num_rows > 0) {
        $message = "User already exists.";
    } else {
        $sql = "INSERT INTO tblUser (fullName, email, passwordHash, userType, status)
                VALUES ('$name', '$email', '$hash', 'customer', 'Pending')";

        if ($conn->query($sql)) {
            $message = "Registration successful. Waiting for admin verification.";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Customer Registration</h2>

<p style="color:green;"><?php echo $message; ?></p>

<form method="POST">
    <input type="text" name="fullName" placeholder="Full Name" required><br><br>
    <input type="email" name="email" placeholder="Email Address" required><br><br>
    <input type="password" name="password" placeholder="Password (min 8 chars)" minlength="8" required><br><br>
    <button type="submit" name="register">Register</button>
</form>

<br>
<a href="login.php">Go to Login</a>

</body>
</html>