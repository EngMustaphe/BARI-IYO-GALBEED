<?php


// bookings_list.php - Displays a list of bookings with their routes

// Include the database connection file.
include 'db.php';

// Initialize search variable from GET request, default to empty string if not set.
$search = $_GET['search'] ?? '';
// Prepare the search parameter for SQL LIKE clause by adding wildcards.
$searchParam = '%' . $search . '%';

// SQL query to fetch booking data along with their boarding and destination routes.
$sql = "SELECT
            b.*,
            r1.origin AS from_location,
            r2.destination AS to_location,
            b.status    -- Include the status column from the bookings table
        FROM
            bookings b
        LEFT JOIN
            routes r1 ON b.trip_id = r1.route_id   -- Assuming trip_id references the boarding route
        LEFT JOIN
            routes r2 ON b.trip_id = r2.route_id";  // Assuming trip_id references the destination route

// Add WHERE clause for search functionality if a search term is provided.
if (!empty($search)) {
    $sql .= " WHERE b.full_name LIKE ? OR b.phone_number LIKE ? OR b.email LIKE ? OR b.status LIKE ?"; // Added status to search
}

// Add ORDER BY clause to sort bookings by ID in descending order.
$sql .= " ORDER BY b.passenger_id DESC";

// Prepare the SQL statement for execution using MySQLi's prepare method.
$stmt = $conn->prepare($sql);

// Bind parameters if a search term is present using MySQLi's bind_param.
if (!empty($search)) {
    // Only bind parameters if the search WHERE clause was added
    $stmt->bind_param("ssss", $searchParam, $searchParam, $searchParam, $searchParam);
}

// Execute the prepared statement.
$stmt->execute();

// Get the result set from the executed statement using MySQLi's get_result().
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings List - Admin Panel</title>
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
        .sidebar { width: 240px; min-height: 100vh; background-color: var(--primary-purple) !important; padding: 1.5rem; }
        .sidebar .nav-link { color: #ffffff !important; padding: 0.75rem 1rem; margin-bottom: 0.5rem; }
        .sidebar .nav-link:hover { background-color: rgba(0, 205, 172, 0.3) !important; border-radius: 5px; }
        .main-content { overflow-x: auto; flex-grow: 1; padding: 2rem; }
        .table-dark { background-color: var(--primary-purple) !important; color: #ffffff; }
        .btn-danger { background-color: var(--red-booking); border-color: var(--red-booking); }
        /* Print styles */
        @media print {
            body * {
                visibility: hidden; /* Hide everything by default */
            }
            .print-section, .print-section * {
                visibility: visible; /* Make only the print-section and its children visible */
            }
            .print-section {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .no-print {
                display: none; /* Hide elements with this class when printing */
            }
            table {
                width: 100%;
                border-collapse: collapse;
            }
            th, td {
                border: 1px solid #ddd;
                padding: 8px;
            }
        }
    </style>
</head>
<body>
<div class="d-flex">
    <div class="sidebar text-white p-3 no-print"> <h5 class="text-white text-center mb-4"><i class="bi bi-shield-lock me-2"></i>Admin Panel</h5>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="dashbroad.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="view_driver.php"><i class="bi bi-person-vcard me-2"></i>Drivers</a></li>
            <li class="nav-item"><a class="nav-link" href="routes.php"><i class="bi bi-signpost-2 me-2"></i>Routes</a></li>
            <li class="nav-item"><a class="nav-link" href="view_vehicle.php"><i class="bi bi-truck me-2"></i>Vehicles</a></li>
            <li class="nav-item"><a class="nav-link active" href="add_booking.php"><i class="bi bi-journal-check me-2"></i>Bookings</a></li>
            <li class="nav-item"><a class="nav-link" href="add_trip.php"><i class="bi bi-calendar-check me-2"></i>Trip</a></li>
            <li class="nav-item"><a class="nav-link" href="view_cargo.php"><i class="bi bi-box-seam me-2"></i>Cargo</a></li>
            <li class="nav-item"><a class="nav-link" href="passengers_list.php"><i class="bi bi-people-fill me-2"></i>Passengers</a></li>
            <li class="nav-item"><a class="nav-link" href="finance_report.php"><i class="bi bi-cash-coin me-2"></i>Finance</a></li>
        </ul>
    </div>

    <div class="flex-grow-1 p-4 main-content">
        <h3 class="mb-4 text-primary">Booking Records</h3>

        <div class="mb-3 d-flex gap-2 no-print"> <a href="add_booking.php" class="btn btn-success"><i class="bi bi-plus-circle me-2"></i> Add Booking</a>
            <button onclick="window.print()" class="btn btn-info text-white"><i class="bi bi-printer me-2"></i> Print Bookings</button>
        </div>

        <form method="GET" class="mb-3 d-flex gap-2 no-print"> <input type="text" name="search" class="form-control w-50" placeholder="Search name, phone, email, or status" value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i> Search</button>
        </form>

        <div class="print-section">
            <?php if ($result->num_rows > 0): ?>
                <table class="table table-bordered table-hover table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th class="no-print">Actions</th> </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['passenger_id']) ?></td>
                                <td><?= htmlspecialchars($row['full_name']) ?></td>
                                <td><?= htmlspecialchars($row['phone_number']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['from_location'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($row['to_location'] ?? 'N/A') ?></td>
                                <td><?= number_format($row['payment_amount'], 2) ?></td>
                                <td><?= htmlspecialchars($row['status'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($row['created_at']) ?></td>
                                <td class="no-print"> <a href="edit_booking.php?id=<?= $row['passenger_id'] ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
                                    <a href="delete_booking.php?id=<?= $row['passenger_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this booking?')"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-warning">No bookings found.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>