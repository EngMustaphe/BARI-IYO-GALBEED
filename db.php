<?php

// Database connection details
$hostname = "localhost";
$username = "root";         // your MySQL username
$password = "";             // your MySQL password (empty if none)
$dbname   = "Bari_iyo_Galbeed";

// Create connection
$conn = mysqli_connect($hostname, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// Uncomment below to confirm connection works
// echo "Connected successfully";
?>
