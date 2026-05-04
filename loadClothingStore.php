<?php
include 'DBConn.php';

// Drop tables
$conn->query("DROP TABLE IF EXISTS tblOrder");
$conn->query("DROP TABLE IF EXISTS tblClothes");
$conn->query("DROP TABLE IF EXISTS tblAdmin");
$conn->query("DROP TABLE IF EXISTS tblUser");

// Recreate tables
$conn->query("CREATE TABLE tblUser (
    userID INT AUTO_INCREMENT PRIMARY KEY,
    fullName VARCHAR(100),
    email VARCHAR(100),
    passwordHash VARCHAR(255),
    userType VARCHAR(20),
    status VARCHAR(20)
)");

$conn->query("CREATE TABLE tblAdmin (
    adminID INT AUTO_INCREMENT PRIMARY KEY,
    adminName VARCHAR(100),
    email VARCHAR(100)
)");

$conn->query("CREATE TABLE tblClothes (
    clothesID INT AUTO_INCREMENT PRIMARY KEY,
    sellerID INT,
    itemName VARCHAR(100),
    price DECIMAL(10,2),
    status VARCHAR(20)
)");

$conn->query("CREATE TABLE tblOrder (
    orderID INT AUTO_INCREMENT PRIMARY KEY,
    userID INT,
    clothesID INT,
    orderDate DATE
)");

// Load from text file
$file = fopen("userData.txt", "r");

while (($line = fgets($file)) !== false) {
    $data = explode(",", trim($line));

    $conn->query("INSERT INTO tblUser VALUES (
        '$data[0]','$data[1]','$data[2]',
        '$data[3]','$data[4]','$data[5]'
    )");
}

fclose($file);

echo "Database recreated and loaded successfully!";
?>