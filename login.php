<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'DBConn.php';

$message = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Hash password (must match stored hash)
    $hash = md5($password);

    $sql = "SELECT * FROM tblUser WHERE email='$email' AND passwordHash='$hash'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if ($user['status'] == "Approved") {
            echo "<h2>User Details</h2>";
            echo "<table border='1' cellpadding='10'>";
            echo "<tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Type</th>
                    <th>Status</th>
                  </tr>";

            echo "<tr>
                    <td>".$user['userID']."</td>
                    <td>".$user['fullName']."</td>
                    <td>".$user['email']."</td>
                    <td>".$user['userType']."</td>
                    <td>".$user['status']."</td>
                  </tr>";

            echo "</table>";

        } else {
            $message = "User registered but NOT verified by admin.";
        }
    } else {
        $message = "Incorrect email or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Customer Login</h2>

<p style="color:red;"><?php echo $message; ?></p>

<form method="POST">
    <input type="email" name="email" placeholder="Email Address" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit" name="login">Login</button>
</form>

<br>
<a href="register.php">Register</a><br>
<a href="adminLogin.php">Admin Login</a>

</body>
</html>