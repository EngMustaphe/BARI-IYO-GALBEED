<?php


// payment.php
// This page simulates a payment process and confirms the booking.

session_start(); // Start the session to access booking details
include 'db.php'; // Ensure this file establishes the $conn MySQLi connection

// Redirect if no booking information is found in the session
if (!isset($_SESSION['booking'])) {
    header("Location: routes.php"); // Redirect to routes.php to select a trip
    exit;
}

$booking = $_SESSION['booking'];
$booking_id = $booking['booking_id'];
$passenger_name = htmlspecialchars($booking['passenger_name']);
$seat = $booking['seat'];
$trip_id_from_session = $booking['trip_id']; // Get trip_id from session
$sub_total = isset($booking['price']) ? (float)$booking['price'] : 0.00;

$payment_gateway_fee = 0.00; // As per your current setup, this is 0
$total_payable = $sub_total + $payment_gateway_fee;

// Initialize variables for display
$amount_received_display = 0.00;
$booking_date = null;
$route_origin = 'N/A';
$route_destination = 'N/A';

$passenger_id = null;

// Fetch passenger_id and booking_date from bookings table using booking_id
$stmt_get_booking_details = $conn->prepare("SELECT passenger_id, booking_date FROM bookings WHERE booking_id = ?");
if ($stmt_get_booking_details) {
    $stmt_get_booking_details->bind_param('i', $booking_id);
    $stmt_get_booking_details->execute();
    $stmt_get_booking_details->bind_result($pax_id_from_booking, $date_from_booking);
    if ($stmt_get_booking_details->fetch()) {
        $passenger_id = $pax_id_from_booking;
        $booking_date = $date_from_booking;
    }
    $stmt_get_booking_details->close();
} else {
    // Log error if statement preparation fails
    error_log("Failed to prepare statement for fetching booking details: " . $conn->error);
}

// If passenger_id is found, fetch the current payment_amount from passengers table
if ($passenger_id) {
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
        error_log("Failed to prepare statement for fetching payment amount: " . $conn->error);
    }
}

// Fetch route details (origin and destination) using trip_id from session
if ($trip_id_from_session) {
    $stmt_get_route_details = $conn->prepare("SELECT origin, destination FROM routes WHERE route_id = ?");
    if ($stmt_get_route_details) {
        $stmt_get_route_details->bind_param('i', $trip_id_from_session);
        $stmt_get_route_details->execute();
        $stmt_get_route_details->bind_result($origin_from_route, $destination_from_route);
        if ($stmt_get_route_details->fetch()) {
            $route_origin = $origin_from_route;
            $route_destination = $destination_from_route;
        }
        $stmt_get_route_details->close();
    } else {
        error_log("Failed to prepare statement for fetching route details: " . $conn->error);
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
    <title>Mobile Payment</title>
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
        .timer {
            color: #88cc00;
            font-weight: bold;
            font-size: 32px;
            margin: 10px 0;
        }
        .table td {
            font-weight: 600;
        }
        .payment-method {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
        }
        .method-box {
            border: 1px solid #ddd;
            border-radius: 10px;
            text-align: center;
            padding: 10px 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .method-box.selected {
            border: 2px solid #88cc00;
            background: #f0f9e8;
        }
        .method-box img {
            height: 40px;
            margin-bottom: 5px;
        }
        .btn-pay {
            background-color: #88cc00;
            border: none;
            width: 100%;
            color: white;
            font-weight: bold;
            padding: 12px;
            font-size: 16px;
            border-radius: 8px;
        }
        .thank-you {
            display: none;
            color: green;
            font-weight: bold;
            text-align: center;
            margin-top: 20px;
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
    </style>
</head>
<body>

<div class="payment-box">
    <div class="text-center">
        <div class="text-success fw-bold">Waiting for payment</div>
        <div class="timer" id="timer">10:00</div>
        <div class="text-muted">Time Left</div>
    </div>

    <div class="payment-summary-header">
        <div>Amount Due:</div>
        <div class="amount-display" id="amountDueDisplay">
            <?= number_format($total_payable, 2) ?> Shilin <br>
            <small class="text-muted">(<?= number_format($total_payable_usd, 2) ?> USD)</small>
        </div>
        <div>Total Paid So Far:</div>
        <div class="amount-display text-success" id="currentAmountReceived">
            <?= number_format($amount_received_display, 2) ?> Shilin <br>
            <small class="text-muted">(<?= number_format($amount_received_display_usd, 2) ?> USD)</small>
        </div>
    </div>

    <table class="table table-borderless mt-4">
        <tr><td>Passenger</td><td class="text-end"><?= $passenger_name ?></td></tr>
        <tr><td>Seat Number</td><td class="text-end"><?= $seat ?></td></tr>
        <tr><td>Trip ID</td><td class="text-end"><?= $trip_id_from_session ?></td></tr> <!-- Using trip_id from session -->
        <tr><td>Route</td><td class="text-end"><?= htmlspecialchars($route_origin) ?> to <?= htmlspecialchars($route_destination) ?></td></tr>
        <tr><td>Booking Date</td><td class="text-end"><?= htmlspecialchars($booking_date ? date('Y-m-d H:i', strtotime($booking_date)) : 'N/A') ?></td></tr>
        <tr><td>Sub Total (Trip Price)</td><td class="text-end"><?= number_format($sub_total, 2) ?> Shilin</td></tr>
        <tr><td>Payment Gateway Fee</td><td class="text-end"><?= number_format($payment_gateway_fee, 2) ?> Shilin</td></tr>
        <tr class="border-top"><td>Total Payable (Gross)</td><td class="text-end"><?= number_format($total_payable, 2) ?> Shilin</td></tr>
    </table>

    <div class="fw-bold text-success mt-3">SELECT PAYMENT METHOD</div>
    <div class="payment-method">
        <div class="method-box" onclick="selectMethod(this, 'ZAAD')">
            <img src="image/zaad.png" alt="ZAAD">
            <div>ZAAD</div>
        </div>
        <div class="method-box" onclick="selectMethod(this, 'DAHAB')">
            <img src="image/dahab.png" alt="Dahab">
            <div>DAHAB</div>
        </div>
    </div>

    <form id="paymentForm">
        <div class="mb-3">
            <label class="form-label">Mobile Number</label>
            <div class="input-group">
                <span class="input-group-text">+252</span>
                <input type="tel" class="form-control" id="mobile" required>
            </div>
        </div>

        <button type="submit" class="btn-pay" id="receivePaymentBtn">Receive Payment</button>
        <div class="thank-you" id="thankYouMessage">Thank you! Payment received successfully.</div>
        <button type="button" class="btn-pay" id="printTicketButton" style="display:none;">Print Ticket</button>
    </form>
</div>

<script>
    // Countdown Timer
    let duration = 600; // 10 minutes
    const timerDisplay = document.getElementById('timer');

    const countdown = setInterval(() => {
        let mins = Math.floor(duration / 60);
        let secs = duration % 60;
        timerDisplay.textContent = `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
        if (--duration < 0) {
            clearInterval(countdown);
            // Optionally disable payment options or redirect if time runs out
            document.getElementById('receivePaymentBtn').disabled = true;
            alert("Payment time has expired.");
        }
    }, 1000);

    // Payment Method Selection
    let selectedMethod = '';
    function selectMethod(el, method) {
        document.querySelectorAll('.method-box').forEach(e => e.classList.remove('selected'));
        el.classList.add('selected');
        selectedMethod = method;
    }

    // Handle Payment Submission
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const mobile = document.getElementById('mobile').value;
        
        // Exchange rate (1 USD = 10,000 Shilin)
        const EXCHANGE_RATE_SHILIN_TO_USD = 10000;

        // Get total payable from the initial PHP variable
        const totalPayable = parseFloat('<?= $total_payable ?>');
        
        // Get current amount received from the displayed element
        const currentAmountReceivedText = document.getElementById('currentAmountReceived').textContent;
        const currentAmountReceived = parseFloat(currentAmountReceivedText.split(' Shilin')[0].trim());

        // Calculate amount to receive (remaining balance)
        const amountToReceive = totalPayable - currentAmountReceived;

        if (!selectedMethod) {
            alert("Please select a payment method.");
            return;
        }
        if (!mobile) {
            alert("Please enter a mobile number.");
            return;
        }
        if (amountToReceive <= 0) {
            alert("The full amount has already been paid or there is nothing to pay.");
            return;
        }

        // Send booking_id and amountToReceive to mark_paid.php
        fetch(`mark_paid.php?booking_id=<?= $booking_id ?>&amount_paid=${amountToReceive}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok ' + response.statusText);
                }
                return response.text();
            })
            .then(data => {
                console.log(data); // Log response from mark_paid.php for debugging
                document.getElementById('thankYouMessage').style.display = 'block';
                
                // Show print button
                document.getElementById('printTicketButton').style.display = 'block';

                // Update the displayed 'Total Paid So Far'
                const currentPaidEl = document.getElementById('currentAmountReceived');
                let updatedTotalPaid = currentAmountReceived + amountToReceive;
                let updatedTotalPaidUSD = updatedTotalPaid / EXCHANGE_RATE_SHILIN_TO_USD;

                currentPaidEl.innerHTML = `${updatedTotalPaid.toFixed(2)} Shilin <br><small class="text-muted">(${updatedTotalPaidUSD.toFixed(2)} USD)</small>`;

                // Re-calculate remaining balance
                const remaining = totalPayable - updatedTotalPaid;
                
                // Disable the form if fully paid
                if (remaining <= 0.01) { // Use a small tolerance for floating point comparisons
                    document.getElementById('receivePaymentBtn').disabled = true;
                    // Optionally hide the payment form fields if fully paid
                    document.getElementById('paymentForm').querySelector('.mb-3 label').style.display = 'none';
                    document.getElementById('paymentForm').querySelector('.input-group').style.display = 'none';
                    document.querySelector('.payment-method').style.display = 'none'; // Hide method selection too
                }
            })
            .catch(error => {
                console.error('There was a problem with the fetch operation:', error);
                alert('Payment processing failed. Please try again.');
            });
    });

    // Print Ticket Function
    document.getElementById('printTicketButton').addEventListener('click', function() {
        // This opens the print dialog for the current page.
        // For a more specific ticket, you'd generate a separate print-friendly view.
        window.print(); 
    });

    // Initial check to disable payment button if already fully paid on load
    document.addEventListener('DOMContentLoaded', () => {
        const totalPayable = parseFloat('<?= $total_payable ?>');
        const currentAmountReceivedText = document.getElementById('currentAmountReceived').textContent;
        const currentAmountReceived = parseFloat(currentAmountReceivedText.split(' Shilin')[0].trim());

        if (currentAmountReceived >= totalPayable - 0.01) { // Use tolerance
            document.getElementById('receivePaymentBtn').disabled = true;
            document.getElementById('thankYouMessage').textContent = 'Payment already completed!';
            document.getElementById('thankYouMessage').style.display = 'block';
            document.getElementById('printTicketButton').style.display = 'block';
            // Hide payment method selection and mobile input if already paid
            document.querySelector('.payment-method').style.display = 'none';
            document.getElementById('paymentForm').querySelector('.mb-3 label').style.display = 'none';
            document.getElementById('paymentForm').querySelector('.input-group').style.display = 'none';
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
