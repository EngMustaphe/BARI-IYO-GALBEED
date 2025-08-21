<?php


include 'db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM employees WHERE employee_id = $id");
header("Location: view_employees.php");
?>
