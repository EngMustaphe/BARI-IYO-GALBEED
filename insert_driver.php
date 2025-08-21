<?php
include 'db.php';

$name = $_POST['name'];
$license_number = $_POST['license_number'];
$hire_date = $_POST['hire_date'];

$sql = "INSERT INTO drivers (name, license_number, hire_date)
        VALUES ('$name', '$license_number', '$hire_date')";

if (mysqli_query($conn, $sql)) {
    echo "Driver added successfully. <a href='view_driver.php'>View All Drivers</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
