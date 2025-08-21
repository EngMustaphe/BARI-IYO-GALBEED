<?php

session_start();
include 'db.php';

$booking_id = $_GET['id'] ?? null;

if ($booking_id && is_numeric($booking_id)) {
    // Prepare the delete statement
    $stmt = $conn->prepare("DELETE FROM bookings WHERE passenger_id = ?");
    $stmt->bind_param("i", $booking_id);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "Booking deleted successfully.";
        header("Location: passengers_list.php");
        exit;
    } else {
        $_SESSION['error'] = "Error deleting booking: " . $stmt->error;
        header("Location: bookings_list.php");
        exit;
    }
} else {
    $_SESSION['error'] = "Invalid booking ID.";
    header("Location: bookings_list.php");
    exit;
}
?>