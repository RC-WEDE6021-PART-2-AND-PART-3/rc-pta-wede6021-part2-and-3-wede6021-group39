<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'DBConn.php';

if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $conn->query("UPDATE tblUser SET status='Approved' WHERE userID=$id");
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM tblUser WHERE userID=$id");
}

$result = $conn->query("SELECT * FROM tblUser WHERE userType='customer'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

<h2>Admin Dashboard - Manage Users</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['userID']; ?></td>
    <td><?php echo $row['fullName']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td>
        <a href="adminDashboard.php?approve=<?php echo $row['userID']; ?>">Approve</a> |
        <a href="adminDashboard.php?delete=<?php echo $row['userID']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>