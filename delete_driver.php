<?php

include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM drivers WHERE driver_id = $id";
    mysqli_query($conn, $query);
}

header("Location: view_driver.php");
exit;
