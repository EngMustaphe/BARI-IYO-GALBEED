<?php

include 'db.php';

// Search filter
$search = $_GET['search'] ?? '';

// Delete trip if delete_id is set
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM trips WHERE trip_id = $delete_id");
    header("Location: view_trip.php");
    exit;
}

// Query with optional search
$query = "
    SELECT 
        t.trip_id, 
        r.origin, r.destination, 
        v.vehicle_type, 
        t.departure_time, t.arrival_time, 
        t.status 
    FROM trips t
    JOIN routes r ON t.route_id = r.route_id
    JOIN vehicles v ON t.vehicle_id = v.vehicle_id
    WHERE 
        r.origin LIKE ? OR 
        r.destination LIKE ? OR 
        v.vehicle_type LIKE ?
    ORDER BY t.trip_id DESC
";

$param = "%$search%";
$stmt = $conn->prepare($query);
$stmt->bind_param("sss", $param, $param, $param);
$stmt->execute();
$trips = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Trips</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-purple: rgba(106, 17, 203, 0.9); /* Primary Purple for Drivers */
            --accent-turquoise: rgba(0, 205, 172, 0.9); /* Accent Turquoise for Vehicles */
            --red-booking: rgba(255, 107, 107, 0.9); /* Red for Bookings */
            --yellow-general: rgba(255, 209, 102, 0.9); /* Yellow for general elements */
            --dark-gray-sidebar: #343a40; /* Original dark gray for sidebar */
            --light-gray-hover: #495057; /* Original hover color for sidebar */
        }

        .sidebar {
            width: 250px;
            background-color: var(--primary-purple); /* Changed to primary purple */
            min-height: 100vh;
        }
        .nav-link {
            color: #ffffff;
        }
        .nav-link:hover {
            background-color: rgba(0, 205, 172, 0.3); /* Turquoise with transparency on hover */
        }

        /* Adjust button colors */
        .btn-primary {
            background-color: var(--primary-purple);
            border-color: var(--primary-purple);
        }
        .btn-primary:hover {
            background-color: rgba(106, 17, 203, 0.8); /* Slightly darker purple on hover */
            border-color: rgba(106, 17, 203, 0.8);
        }

        .btn-success { /* Add New Trip button */
            background-color: var(--accent-turquoise);
            border-color: var(--accent-turquoise);
        }
        .btn-success:hover {
            background-color: rgba(0, 205, 172, 0.8); /* Slightly darker turquoise on hover */
            border-color: rgba(0, 205, 172, 0.8);
        }

        .btn-info { /* Edit button */
            background-color: var(--yellow-general);
            border-color: var(--yellow-general);
            color: #343a40; /* Darker text for better contrast on yellow */
        }
        .btn-info:hover {
            background-color: rgba(255, 209, 102, 0.8); /* Slightly darker yellow on hover */
            border-color: rgba(255, 209, 102, 0.8);
        }

        .btn-danger { /* Delete button */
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

        /* Status Badges */
        .badge.bg-primary { /* scheduled */
            background-color: var(--primary-purple) !important;
        }
        .badge.bg-warning { /* in_progress */
            background-color: var(--yellow-general) !important;
            color: #343a40 !important; /* Ensure readable text on yellow */
        }
        .badge.bg-success { /* completed */
            background-color: var(--accent-turquoise) !important;
        }
        .badge.bg-danger { /* other/cancelled */
            background-color: var(--red-booking) !important;
        }


        @media print {
            .sidebar, .btn, .form-control, .print-hide {
                display: none !important;
            }
            table {
                font-size: 12px;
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
            <li class="nav-item"><a class="nav-link" href="finance_report.php"><i class="bi bi-cash-coin me-2"></i>Finance</a></li>
            <li class="nav-item"><a class="nav-link" href="view_employees.php"><i class="bi bi-person-lines-fill me-2"></i>Employees</a></li>
            <li class="nav-item"><a class="nav-link" href="view_salaries.php"><i class="bi bi-currency-dollar me-2"></i>Salary</a></li>
        </ul>
    </div>

    <div class="container-fluid mt-4 px-4">
        <div class="d-flex justify-content-between align-items-center mb-3 print-hide">
            <h2>Trips List</h2>
            <div>
                <form class="d-flex" method="get">
                    <input type="text" name="search" class="form-control me-2" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
                    <button class="btn btn-primary"><i class="bi bi-search"></i></button>
                </form>
            </div>
        </div>

        <div class="mb-3 print-hide">
            <a href="add_trip.php" class="btn btn-success"><i class="bi bi-plus-circle me-1"></i> Add New Trip</a>
            <button onclick="window.print()" class="btn btn-secondary"><i class="bi bi-printer me-1"></i> Print</button>
        </div>

        <table class="table table-bordered table-hover shadow-sm bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Route</th>
                    <th>Vehicle Type</th>
                    <th>Departure</th>
                    <th>Arrival</th>
                    <th>Status</th>
                    <th class="print-hide">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($trip = $trips->fetch_assoc()): ?>
                <tr>
                    <td><?= $trip['trip_id'] ?></td>
                    <td><?= $trip['origin'] ?> → <?= $trip['destination'] ?></td>
                    <td><?= $trip['vehicle_type'] ?></td>
                    <td><?= date('d-M-Y H:i', strtotime($trip['departure_time'])) ?></td>
                    <td><?= date('d-M-Y H:i', strtotime($trip['arrival_time'])) ?></td>
                    <td>
                        <span class="badge bg-<?= 
                            $trip['status'] === 'scheduled' ? 'primary' :
                            ($trip['status'] === 'in_progress' ? 'warning' :
                            ($trip['status'] === 'completed' ? 'success' : 'danger')) ?>">
                                <?= ucfirst(str_replace('_', ' ', $trip['status'])) ?>
                        </span>
                    </td>
                    <td class="print-hide">
                        <a href="edit_trip.php?id=<?= $trip['trip_id'] ?>" class="btn btn-sm btn-info"><i class="bi bi-pencil"></i></a>
                        <a href="view_trip.php?delete_id=<?= $trip['trip_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this trip?');"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>