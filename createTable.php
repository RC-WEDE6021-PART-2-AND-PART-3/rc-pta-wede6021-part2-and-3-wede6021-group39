<?php
include 'DBConn.php';

$conn->query("DROP TABLE IF EXISTS tblClothes");
$conn->query("DROP TABLE IF EXISTS tblOrder");
$conn->query("DROP TABLE IF EXISTS tblAdmin");
$conn->query("DROP TABLE IF EXISTS tblUser");

$sqlUser = "CREATE TABLE tblUser (
    userID INT PRIMARY KEY,
    fullName VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    passwordHash VARCHAR(255) NOT NULL,
    userType VARCHAR(20) NOT NULL,
    status VARCHAR(20) NOT NULL
)";

$sqlAdmin = "CREATE TABLE tblAdmin (
    adminID INT AUTO_INCREMENT PRIMARY KEY,
    adminName VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL
)";

$sqlClothes = "CREATE TABLE tblClothes (
    clothesID INT AUTO_INCREMENT PRIMARY KEY,
    sellerID INT,
    itemName VARCHAR(100),
    price DECIMAL(10,2),
    status VARCHAR(20),
    FOREIGN KEY (sellerID) REFERENCES tblUser(userID)
)";

$sqlOrder = "CREATE TABLE tblOrder (
    orderID INT AUTO_INCREMENT PRIMARY KEY,
    userID INT,
    clothesID INT,
    orderDate DATE,
    FOREIGN KEY (userID) REFERENCES tblUser(userID),
    FOREIGN KEY (clothesID) REFERENCES tblClothes(clothesID)
)";

$conn->query($sqlUser);
$conn->query($sqlAdmin);
$conn->query($sqlClothes);
$conn->query($sqlOrder);

$file = fopen("userData.txt", "r");

while (($line = fgets($file)) !== false) {
    $data = explode(",", trim($line));

    $id = $data[0];
    $name = $data[1];
    $email = $data[2];
    $hash = $data[3];
    $type = $data[4];
    $status = $data[5];

    $sql = "INSERT INTO tblUser VALUES ('$id','$name','$email','$hash','$type','$status')";
    $conn->query($sql);
}

fclose($file);

$conn->query("INSERT INTO tblAdmin (adminName, email) VALUES ('Admin User','admin@store.co.za')");

echo "Tables created and data loaded successfully.";
?>