<?php
$host = "localhost";
$username = "root";
$password = ""; // Default XAMPP password is empty
$dbname = "ABC_CAR";

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>