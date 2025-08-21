<?php

// edit_passenger.php - Allows editing of a passenger's personal details.

include 'db.php'; // Include the database connection file

$passenger = null;
$error = '';
$success = '';

// Check if a passenger ID is provided in the URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $passenger_id = (int)$_GET['id'];

    // Fetch existing passenger details
    $stmt = $conn->prepare("SELECT passenger_id, full_name, phone_number, email, payment_amount FROM passengers WHERE passenger_id = ?");
    if ($stmt) {
        $stmt->bind_param('i', $passenger_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $passenger = $result->fetch_assoc();
        } else {
            $error = "Passenger not found.";
        }
        $stmt->close();
    } else {
        $error = "Failed to prepare statement for fetching passenger: " . $conn->error;
    }
} else {
    $error = "No passenger ID provided.";
}

// Handle form submission for updating passenger details
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_passenger'])) {
    $passenger_id = (int)$_POST['passenger_id'];
    $full_name = trim($_POST['full_name'] ?? '');
    $phone_number = trim($_POST['phone_number'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $payment_amount = (float)($_POST['payment_amount'] ?? 0.00);

    // Basic validation
    if (empty($full_name) || empty($phone_number) || empty($email)) {
        $error = "Full Name, Phone Number, and Email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        // Update passenger details in the database
        $stmt = $conn->prepare("UPDATE passengers SET full_name = ?, phone_number = ?, email = ?, payment_amount = ? WHERE passenger_id = ?");
        if ($stmt) {
            $stmt->bind_param('ssdsi', $full_name, $phone_number, $email, $payment_amount, $passenger_id);
            if ($stmt->execute()) {
                $success = "Passenger details updated successfully!";
                // Re-fetch updated data to display on the form
                $stmt_re_fetch = $conn->prepare("SELECT passenger_id, full_name, phone_number, email, payment_amount FROM passengers WHERE passenger_id = ?");
                if ($stmt_re_fetch) {
                    $stmt_re_fetch->bind_param('i', $passenger_id);
                    $stmt_re_fetch->execute();
                    $result_re_fetch = $stmt_re_fetch->get_result();
                    if ($result_re_fetch->num_rows > 0) {
                        $passenger = $result_re_fetch->fetch_assoc();
                    }
                    $stmt_re_fetch->close();
                }
            } else {
                $error = "Error updating passenger: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "Failed to prepare update statement: " . $conn->error;
        }
    }
}

$conn->close(); // Close the database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Passenger - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-purple: rgba(106, 17, 203, 0.9);
            --accent-turquoise: rgba(0, 205, 172, 0.9);
            --red-booking: rgba(255, 107, 107, 0.9);
            --yellow-general: rgba(255, 209, 102, 0.9);
        }
        body { margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        .sidebar { 
            width: 240px; 
            min-height: 100vh; 
            background-color: var(--primary-purple) !important;
            padding: 1.5rem;
        }
        .sidebar .nav-link {
            color: #ffffff !important;
            padding: 0.75rem 1rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
        }
        .sidebar .nav-link i {
            font-size: 1.1rem;
        }
        .sidebar .nav-link:hover { 
            background-color: rgba(0, 205, 172, 0.3) !important;
            border-radius: 5px; 
        }
        .sidebar .nav-link.active {
            background-color: var(--accent-turquoise) !important;
            border-radius: 5px;
        }
        .main-content { 
            flex-grow: 1;
            padding: 2rem;
        }
        .form-container {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        }
        .form-label {
            font-weight: 500;
            color: #343a40;
        }
        .form-control {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #ced4da;
        }
        .form-control:focus {
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 0.25rem rgba(106, 17, 203, 0.25);
        }
        .btn-primary {
            background-color: var(--primary-purple);
            border-color: var(--primary-purple);
            border-radius: 10px;
            font-weight: 600;
            padding: 10px 20px;
            transition: background-color 0.3s, border-color 0.3s, transform 0.2s;
        }
        .btn-primary:hover {
            background-color: rgba(106, 17, 203, 0.8);
            border-color: rgba(106, 17, 203, 0.8);
            transform: translateY(-2px);
        }
        .alert {
            border-radius: 10px;
            font-weight: 500;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar Navigation -->
    <div class="sidebar text-white p-3">
        <h5 class="text-white text-center mb-4"><i class="bi bi-shield-lock me-2"></i>Admin Panel</h5>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="dashbroad.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="view_driver.php"><i class="bi bi-person-vcard me-2"></i>Drivers</a></li>
            <li class="nav-item"><a class="nav-link" href="routes.php"><i class="bi bi-signpost-2 me-2"></i>Routes</a></li>
            <li class="nav-item"><a class="nav-link" href="view_vehicle.php"><i class="bi bi-truck me-2"></i>Vehicles</a></li>
            <li class="nav-item"><a class="nav-link" href="add_booking.php"><i class="bi bi-journal-check me-2"></i>Bookings</a></li>
            <li class="nav-item"><a class="nav-link" href="add_trip.php"><i class="bi bi-calendar-check me-2"></i>Trip</a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-box-seam me-2"></i>Cargo</a></li>
            <li class="nav-item"><a class="nav-link active" href="passengers_list.php"><i class="bi bi-people-fill me-2"></i>Bookings List</a></li>
            <li class="nav-item"><a class="nav-link" href="finance_report.php"><i class="bi bi-cash-coin me-2"></i>Finance</a></li>
        </ul>
    </div>

    <!-- Main Content Area -->
    <div class="flex-grow-1 p-4 main-content">
        <h3 class="mb-4 text-primary">Edit Passenger Details</h3>

        <div class="form-container">
            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success" role="alert"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <?php if ($passenger): ?>
                <form method="POST">
                    <input type="hidden" name="passenger_id" value="<?= htmlspecialchars($passenger['passenger_id']) ?>">
                    
                    <div class="mb-3">
                        <label for="fullName" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="fullName" name="full_name" value="<?= htmlspecialchars($passenger['full_name']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone_number" value="<?= htmlspecialchars($passenger['phone_number']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($passenger['email']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="paymentAmount" class="form-label">Payment Amount</label>
                        <input type="number" step="0.01" class="form-control" id="paymentAmount" name="payment_amount" value="<?= htmlspecialchars($passenger['payment_amount']) ?>" required>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" name="update_passenger" class="btn btn-primary">Update Passenger</button>
                        <a href="passengers_list.php" class="btn btn-secondary">Back to Bookings List</a>
                    </div>
                </form>
            <?php elseif (!$error): ?>
                <div class="alert alert-info" role="alert">
                    Please provide a valid passenger ID to edit.
                </div>
                <a href="passengers_list.php" class="btn btn-primary">Back to Bookings List</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
