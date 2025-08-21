<?php


// view_payment.php
// This page displays the details of a specific payment.

session_start(); // Start the session if needed for general site navigation, though not strictly required for viewing
include 'db.php'; // Ensure this file establishes the $conn MySQLi connection

$booking_id = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0; // Default to 0 if not provided

if ($booking_id === 0) { // Now, if booking_id is 0 (meaning not provided), we show an error.
    echo "<h1>Error: No Booking ID provided.</h1>";
    echo "<p>Please provide a valid booking ID to view payment details (e.g., view_payment.php?booking_id=131).</p>";
    exit;
}

// Initialize variables for display
$passenger_name = 'N/A';
$seat = 'N/A';
$trip_id_from_booking = 'N/A';
$sub_total = 0.00;
$payment_gateway_fee = 0.00; // As per your current setup, this is 0
$total_payable = 0.00;
$amount_received_display = 0.00;
$booking_date = null;
$route_origin = 'N/A';
$route_destination = 'N/A';
$passenger_id = null;

// Fetch booking details first using booking_id
$stmt_get_booking_details = $conn->prepare("SELECT passenger_id, seat_number, trip_id, price, booking_date FROM bookings WHERE booking_id = ?");
if ($stmt_get_booking_details) {
    $stmt_get_booking_details->bind_param('i', $booking_id);
    $stmt_get_booking_details->execute();
    $stmt_get_booking_details->bind_result($pax_id_from_booking, $seat_from_booking, $trip_id_val, $price_val, $date_from_booking);
    if ($stmt_get_booking_details->fetch()) {
        $passenger_id = $pax_id_from_booking;
        $seat = $seat_from_booking;
        $trip_id_from_booking = $trip_id_val;
        // Assuming 'price' column directly stores the sub_total for the booking.
        // If 'price' is a column in the 'bookings' table, this is correct.
        $sub_total = (float)$price_val;
        $booking_date = $date_from_booking;
        $total_payable = $sub_total + $payment_gateway_fee; // Calculate total payable based on fetched price
    } else {
        echo "<h1>Error: Booking with ID " . htmlspecialchars($booking_id) . " not found.</h1>";
        exit;
    }
    $stmt_get_booking_details->close();
} else {
    error_log("Failed to prepare statement for fetching booking details in view_payment.php: " . $conn->error);
    echo "<h1>Database Error: Could not retrieve booking details.</h1>";
    exit;
}

// Fetch passenger name using passenger_id
if ($passenger_id) {
    $stmt_get_passenger_name = $conn->prepare("SELECT name FROM passengers WHERE passenger_id = ?");
    if ($stmt_get_passenger_name) {
        $stmt_get_passenger_name->bind_param('i', $passenger_id);
        $stmt_get_passenger_name->execute();
        $stmt_get_passenger_name->bind_result($pax_name);
        if ($stmt_get_passenger_name->fetch()) {
            $passenger_name = $pax_name;
        }
        $stmt_get_passenger_name->close();
    } else {
        error_log("Failed to prepare statement for fetching passenger name in view_payment.php: " . $conn->error);
    }

    
    $stmt_get_amount = $conn->prepare("SELECT payment_amount FROM passengers WHERE passenger_id = ?");
    if ($stmt_get_amount) {
        $stmt_get_amount->bind_param('i', $passenger_id);
        $stmt_get_amount->execute();
        $stmt_get_amount->bind_result($existing_amount);
        if ($stmt_get_amount->fetch()) {
            $amount_received_display = (float)$existing_amount;
        }
        $stmt_get_amount->close();
    } else {
        error_log("Failed to prepare statement for fetching payment amount in view_payment.php: " . $conn->error);
    }
}


if ($trip_id_from_booking !== 'N/A') { // Check if trip_id was successfully fetched
    $stmt_get_route_details = $conn->prepare("SELECT origin, destination FROM routes WHERE route_id = ?");
    if ($stmt_get_route_details) {
        $stmt_get_route_details->bind_param('i', $trip_id_from_booking);
        $stmt_get_route_details->execute();
        $stmt_get_route_details->bind_result($origin_from_route, $destination_from_route);
        if ($stmt_get_route_details->fetch()) {
            $route_origin = $origin_from_route;
            $route_destination = $destination_from_route;
        }
        $stmt_get_route_details->close();
    } else {
        error_log("Failed to prepare statement for fetching route details in view_payment.php: " . $conn->error);
    }
}

// Define the exchange rate: 1 USD = 10,000 Shilin
const EXCHANGE_RATE_SHILIN_TO_USD = 10000;

// Calculate USD equivalents
$total_payable_usd = $total_payable / EXCHANGE_RATE_SHILIN_TO_USD;
$amount_received_display_usd = $amount_received_display / EXCHANGE_RATE_SHILIN_TO_USD;

// Calculate remaining balance in Shilin
$remaining_balance = $total_payable - $amount_received_display;

$conn->close(); // Close the database connection
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Payment Details - Booking #<?= htmlspecialchars($booking_id) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f6f6f6;
            font-family: Arial, sans-serif;
        }
        .payment-box {
            max-width: 500px;
            margin: 30px auto;
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .table td {
            font-weight: 600;
        }
        .payment-summary-header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .payment-summary-header div {
            font-size: 1.1em;
            font-weight: bold;
            color: #555;
        }
        .payment-summary-header .amount-display {
            font-size: 2em; /* Larger for focus */
            color: #0d6efd; /* Blue for total */
            margin-top: 5px;
        }
        .print-button-container {
            text-align: center;
            margin-top: 20px;
        }
        .btn-print {
            background-color: #0d6efd;
            border: none;
            color: white;
            font-weight: bold;
            padding: 12px 25px;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
        }
        @media print {
            body * {
                visibility: hidden;
            }
            .payment-box, .payment-box * {
                visibility: visible;
            }
            .payment-box {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                margin: 0;
                box-shadow: none;
                border-radius: 0;
                padding: 15mm; /* Add some margin for printing */
            }
            .print-button-container {
                display: none; /* Hide print button when printing */
            }
        }
    </style>
</head>
<body>

<div class="payment-box">
    <div class="text-center mb-4">
        <h2 class="text-primary">Payment Details</h2>
        <h4 class="text-muted">Booking ID: <?= htmlspecialchars($booking_id) ?></h4>
    </div>

    <div class="payment-summary-header">
        <div>Total Amount Due:</div>
        <div class="amount-display">
            <?= number_format($total_payable, 2) ?> Shilin <br>
            <small class="text-muted">(<?= number_format($total_payable_usd, 2) ?> USD)</small>
        </div>
        <div>Total Paid:</div>
        <div class="amount-display text-success">
            <?= number_format($amount_received_display, 2) ?> Shilin <br>
            <small class="text-muted">(<?= number_format($amount_received_display_usd, 2) ?> USD)</small>
        </div>
        <?php if ($remaining_balance > 0.01): ?>
            <div>Remaining Balance:</div>
            <div class="amount-display text-danger">
                <?= number_format($remaining_balance, 2) ?> Shilin <br>
                <small class="text-muted">(<?= number_format($remaining_balance / EXCHANGE_RATE_SHILIN_TO_USD, 2) ?> USD)</small>
            </div>
        <?php else: ?>
            <div class="mt-3 text-success fw-bold">Payment Status: Fully Paid! ✅</div>
        <?php endif; ?>
    </div>

    <table class="table table-borderless mt-4">
        <tr><td>Passenger Name</td><td class="text-end"><?= htmlspecialchars($passenger_name) ?></td></tr>
        <tr><td>Seat Number</td><td class="text-end"><?= htmlspecialchars($seat) ?></td></tr>
        <tr><td>Trip ID</td><td class="text-end"><?= htmlspecialchars($trip_id_from_booking) ?></td></tr>
        <tr><td>Route</td><td class="text-end"><?= htmlspecialchars($route_origin) ?> to <?= htmlspecialchars($route_destination) ?></td></tr>
        <tr><td>Booking Date</td><td class="text-end"><?= htmlspecialchars($booking_date ? date('Y-m-d H:i', strtotime($booking_date)) : 'N/A') ?></td></tr>
        <tr><td>Trip Price</td><td class="text-end"><?= number_format($sub_total, 2) ?> Shilin</td></tr>
        <tr><td>Payment Gateway Fee</td><td class="text-end"><?= number_format($payment_gateway_fee, 2) ?> Shilin</td></tr>
        <tr class="border-top"><td>Gross Total</td><td class="text-end"><?= number_format($total_payable, 2) ?> Shilin</td></tr>
    </table>

    <div class="print-button-container">
        <button type="button" class="btn-print" onclick="window.print()">Print Details</button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>