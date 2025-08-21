<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); // Redirect to login if not authenticated or not admin
    exit;
}

include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM passengers1 WHERE passenger_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: passengers_list.php");
    exit();
}
?>
