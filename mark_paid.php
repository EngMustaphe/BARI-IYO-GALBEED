<?php
include 'db.php'; // Ensure this connects to your database ($conn)

$booking_id = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;
$amount_paid = isset($_GET['amount_paid']) ? (float)$_GET['amount_paid'] : 0;

if ($booking_id <= 0 || $amount_paid <= 0) {
    http_response_code(400);
    echo "Invalid booking ID or amount.";
    exit;
}

// Step 1: Get passenger_id from bookings
$stmt = $conn->prepare("SELECT passenger_id FROM bookings WHERE booking_id = ?");
$stmt->bind_param('i', $booking_id);
$stmt->execute();
$stmt->bind_result($passenger_id);
if (!$stmt->fetch()) {
    http_response_code(404);
    echo "Booking not found.";
    exit;
}
$stmt->close();

// Step 2: Update payment_amount in passengers
// Add the amount_paid to any existing payment_amount
$stmt = $conn->prepare("UPDATE passengers SET payment_amount = IFNULL(payment_amount, 0) + ? WHERE passenger_id = ?");
$stmt->bind_param('di', $amount_paid, $passenger_id);
if ($stmt->execute()) {
    echo "Payment updated successfully.";
} else {
    http_response_code(500);
    echo "Failed to update payment.";
}
$stmt->close();
$conn->close();
?>
