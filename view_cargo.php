<?php


include 'db.php';

// Handle search
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// SQL query to fetch cargo data along with origin and destination names from the routes table
$sql = "SELECT
            c.*,
            r_origin.origin AS from_location,
            r_destination.destination AS to_location
        FROM
            cargo c
        LEFT JOIN
            routes r_origin ON c.origin_route_id = r_origin.route_id
        LEFT JOIN
            routes r_destination ON c.destination_route_id = r_destination.route_id
        WHERE
            c.Sender_Name LIKE '%$search%' OR
            c.S_phone LIKE '%$search%' OR
            c.receiver_name LIKE '%$search%' OR
            c.R_phone LIKE '%$search%' OR
            c.cargo_type LIKE '%$search%' OR
            c.status LIKE '%$search%' OR
            r_origin.origin LIKE '%$search%' OR       -- Added search for origin
            r_destination.destination LIKE '%$search%' -- Added search for destination
        ORDER BY c.cargo_id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Cargo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-purple: rgba(106, 17, 203, 0.9); /* Primary Purple for Drivers */
            --accent-turquoise: rgba(0, 205, 172, 0.9); /* Accent Turquoise for Vehicles */
            --red-booking: rgba(255, 107, 107, 0.9); /* Red for Bookings */
            --yellow-general: rgba(255, 209, 102, 0.9); /* Yellow for general elements */
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: var(--primary-purple); /* Changed to primary purple */
        }
        .sidebar .nav-link {
            color: #ffffff;
        }
        .sidebar .nav-link:hover {
            background-color: rgba(0, 205, 172, 0.3); /* Turquoise with transparency on hover */
        }

        /* Button Colors */
        .btn-success { /* Add New Cargo button */
            background-color: var(--accent-turquoise);
            border-color: var(--accent-turquoise);
        }
        .btn-success:hover {
            background-color: rgba(0, 205, 172, 0.8); /* Slightly darker turquoise on hover */
            border-color: rgba(0, 205, 172, 0.8);
        }

        .btn-secondary { /* Print button */
            background-color: rgba(108, 117, 125, 0.7); /* A neutral grey for secondary actions */
            border-color: rgba(108, 117, 125, 0.7);
        }
        .btn-secondary:hover {
            background-color: rgba(108, 117, 125, 0.9);
            border-color: rgba(108, 117, 125, 0.9);
        }

        .btn-outline-primary { /* Search button */
            color: var(--primary-purple);
            border-color: var(--primary-purple);
        }
        .btn-outline-primary:hover {
            background-color: var(--primary-purple);
            color: #ffffff;
        }

        .btn-primary { /* Edit button (in table actions) */
            background-color: var(--yellow-general);
            border-color: var(--yellow-general);
            color: #343a40; /* Darker text for better contrast on yellow */
        }
        .btn-primary:hover {
            background-color: rgba(255, 209, 102, 0.8); /* Slightly darker yellow on hover */
            border-color: rgba(255, 209, 102, 0.8);
        }

        .btn-danger { /* Delete button (in table actions) */
            background-color: var(--red-booking);
            border-color: var(--red-booking);
        }
        .btn-danger:hover {
            background-color: rgba(255, 107, 107, 0.8); /* Slightly darker red on hover */
            border-color: rgba(255, 107, 107, 0.8);
        }
        
        .table-dark { /* Table header */
            background-color: var(--primary-purple) !important;
            color: #ffffff;
        }

        @media print {
            .sidebar,
            .no-print {
                display: none !important;
                visibility: hidden !important;
            }
        }
    </style>
</head>
<body>
<div class="d-flex">
    <div class="sidebar p-3">
        <h5 class="text-white text-center mb-4"><i class="bi bi-shield-lock me-2"></i>Admin</h5>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="dashbroad.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="view_driver.php"><i class="bi bi-person-vcard me-2"></i>Drivers</a></li>
            <li class="nav-item"><a class="nav-link" href="routes.php"><i class="bi bi-signpost-2 me-2"></i>Routes</a></li>
            <li class="nav-item"><a class="nav-link" href="view_vehicle.php"><i class="bi bi-truck me-2"></i>Vehicles</a></li>
            <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-journal-check me-2"></i>Bookings</a></li>
            <li class="nav-item"><a class="nav-link" href="view_trip.php"><i class="bi bi-calendar-check me-2"></i>Trip</a></li>
            <li class="nav-item"><a class="nav-link" href="view_cargo.php"><i class="bi bi-box-seam me-2"></i>Cargo</a></li>
            <li class="nav-item"><a class="nav-link" href="passengers_list.php"><i class="bi bi-people-fill me-2"></i>Passengers</a></li>
            <li class="nav-item"><a class="nav-link" href="finan_report.php"><i class="bi bi-cash-coin me-2"></i>Finance</a></li>
            <li class="nav-item"><a class="nav-link" href="view_employees.php"><i class="bi bi-person-lines-fill me-2"></i>Employees</a></li>
            <li class="nav-item"><a class="nav-link" href="view_salaries.php"><i class="bi bi-currency-dollar me-2"></i>Salary</a></li>
        </ul>
    </div>

    <div class="container-fluid p-4">
        <h2 class="mb-4">Cargo List</h2>

        <div class="d-flex justify-content-between align-items-center no-print mb-3">
            <div>
                <a href="add_cargo.php" class="btn btn-success">Add New Cargo</a>
                <button onclick="window.print()" class="btn btn-secondary">Print</button>
            </div>
            <form method="get" class="d-flex" role="search">
                <input class="form-control me-2" type="search" name="search" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-outline-primary" type="submit">Search</button>
            </form>
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Sender Name</th>
                            <th>Sender Phone</th>
                            <th>Receiver Name</th>
                            <th>Receiver Phone</th>
                            <th>Weight (kg)</th>
                            <th>Cargo Type</th>
                            <th>From Location</th> <th>To Location</th>   <th>Price</th>
                            <th>Status</th>
                            <th>Pickup Time</th>
                            <th>Delivery Time</th>
                            <th class="no-print">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['cargo_id']) ?></td>
                                <td><?= htmlspecialchars($row['Sender_Name']) ?></td>
                                <td><?= htmlspecialchars($row['S_phone']) ?></td>
                                <td><?= htmlspecialchars($row['receiver_name']) ?></td>
                                <td><?= htmlspecialchars($row['R_phone']) ?></td>
                                <td><?= htmlspecialchars($row['weight_kg']) ?></td>
                                <td><?= htmlspecialchars($row['cargo_type']) ?></td>
                                <td><?= htmlspecialchars($row['from_location'] ?? 'N/A') ?></td> <td><?= htmlspecialchars($row['to_location'] ?? 'N/A') ?></td>     <td><?= number_format($row['price'], 2) ?></td>
                                <td><?= htmlspecialchars(ucfirst($row['status'])) ?></td>
                                <td><?= htmlspecialchars($row['pickup_time']) ?></td>
                                <td><?= htmlspecialchars($row['delivery_time']) ?></td>
                                <td class="no-print">
                                    <a href="edit_cargo.php?id=<?= $row['cargo_id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="delete_cargo.php?id=<?= $row['cargo_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">No cargo records found.</div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>