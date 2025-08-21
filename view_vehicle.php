<?php


include 'db.php'; // Ensure this file connects to your MySQL DB

$searchType = $_GET['search'] ?? '';

$sql = "SELECT v.vehicle_id, v.vehicle_number, v.vehicle_type, v.capacity, v.status, d.name AS driver_name
        FROM vehicles v
        LEFT JOIN drivers d ON v.driver_id = d.driver_id";

if (!empty($searchType)) {
    $sql .= " WHERE v.vehicle_type LIKE ?";
}

$sql .= " ORDER BY v.vehicle_id DESC";

$stmt = $conn->prepare($sql);

if (!empty($searchType)) {
    $searchTerm = '%' . $searchType . '%';
    $stmt->bind_param("s", $searchTerm);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vehicles Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Defined Color Palette */
            --primary-purple: rgba(106, 17, 203, 0.7); /* Primary Purple for Drivers/Routes */
            --accent-turquoise: rgba(0, 205, 172, 0.7); /* Accent Turquoise for Vehicles */
            --red-bookings: rgba(255, 107, 107, 0.7); /* Red for Bookings */
            --orange-cargo: rgba(255, 209, 102, 0.7); /* Orange/Yellow for Cargo */

            /* Derived colors for better UX */
            --primary-purple-dark: rgba(85, 14, 162, 0.7); /* Darker for hover states (purple) */
            --primary-purple-light: rgba(106, 17, 203, 0.9); /* Slightly more opaque for active sidebar link (purple) */
            
            --accent-turquoise-dark: rgba(0, 164, 137, 0.7); /* Darker for hover states (turquoise) */
            --accent-turquoise-light: rgba(0, 205, 172, 0.9); /* Slightly more opaque for active sidebar link (turquoise) */

            --text-light: #f8f9fa;
            --text-dark: #343a40;
            --white: #ffffff;
            --border-light: rgba(255, 255, 255, 0.1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6; /* A slightly softer light gray */
            display: flex; /* Use flexbox for layout */
            min-height: 100vh; /* Ensure body takes full viewport height */
        }

        /* Sidebar Styling */
        .sidebar {
            width: 250px; /* Consistent sidebar width */
            background: var(--primary-purple); /* Primary purple for sidebar */
            min-height: 100vh;
            position: sticky;
            top: 0;
            left: 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            transition: width 0.3s ease;
            padding: 0;
        }
        .sidebar .nav-link {
            color: var(--text-light);
            padding: 15px 20px;
            transition: background-color 0.3s ease, color 0.3s ease;
            border-bottom: 1px solid var(--border-light);
        }
        .sidebar .nav-link:hover {
            background-color: var(--primary-purple-light);
            color: var(--white);
        }
        /* Active state for Vehicles link */
        .sidebar .nav-link.active {
            background-color: var(--accent-turquoise); /* Accent turquoise for active Vehicles link */
            color: var(--white);
        }
        .sidebar .nav-link i {
            margin-right: 10px;
        }
        .sidebar h5 {
            padding: 20px 0;
            margin-bottom: 0;
            font-weight: 600;
            border-bottom: 1px solid var(--border-light);
            text-align: center;
        }

        /* Main Content Styling */
        .main-content {
            flex-grow: 1;
            padding: 30px; /* Consistent padding for main content */
            background-color: #ffffff;
            border-radius: 8px;
            margin: 20px; /* Add margin around the content box */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        /* Form and Button Styling */
        .form-control {
            border-radius: 5px;
            border: 1px solid #ced4da;
            padding: 0.75rem 1rem;
        }
        .form-control:focus {
            border-color: var(--accent-turquoise); /* Focus border color for vehicles */
            box-shadow: 0 0 0 0.25rem rgba(0, 205, 172, 0.25);
        }
        
        /* Themed Buttons */
        .btn-primary { /* Search and Edit buttons */
            background-color: var(--accent-turquoise);
            border-color: var(--accent-turquoise);
            color: var(--white);
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: var(--accent-turquoise-dark);
            border-color: var(--accent-turquoise-dark);
        }
        /* New: Add button styling (using primary color for consistency with main actions) */
        .btn-success { /* Print button */
            background-color: #28a745; /* Green for print, distinct from vehicle theme buttons */
            border-color: #28a745;
            color: var(--white);
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }
        .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }

        .btn-add-new { /* Specific style for Add New Vehicle button */
            background-color: var(--accent-turquoise); /* Use accent turquoise for new vehicle button */
            border-color: var(--accent-turquoise);
            color: var(--white);
            font-weight: 500;
            padding: 0.6rem 1.2rem;
            border-radius: 5px;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }
        .btn-add-new:hover {
            background-color: var(--accent-turquoise-dark);
            border-color: var(--accent-turquoise-dark);
        }

        .btn-danger { /* Delete button */
            background-color: var(--red-bookings); /* Using red for delete action */
            border-color: var(--red-bookings);
            color: var(--white);
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }
        .btn-danger:hover {
            background-color: rgba(200, 80, 80, 0.7); /* Slightly darker red on hover */
            border-color: rgba(200, 80, 80, 0.7);
        }
        .btn-secondary { /* Reset button */
            background-color: #6c757d; /* Default Bootstrap secondary for contrast */
            border-color: #6c757d;
            color: var(--white);
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
        }

        /* Table Styling */
        .table thead.table-dark { /* Specificity for table header */
            background-color: var(--accent-turquoise); /* Table header using accent turquoise */
            color: var(--text-light);
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.03); /* Light stripe for readability */
        }
        .table-bordered {
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 8px; /* Rounded corners for the table */
            overflow: hidden; /* Ensures rounded corners apply to content */
        }
        .table-bordered th, .table-bordered td {
            border: 1px solid rgba(0, 0, 0, 0.08);
            vertical-align: middle; /* Center content vertically */
        }
        .table-responsive {
            border-radius: 8px; /* Apply border-radius to the responsive wrapper */
            overflow: hidden; /* Hide overflowing content */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05); /* Shadow for the table */
        }
        
        /* Alert Messages */
        .alert {
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        /* Print Styles */
        @media print {
            body {
                background-color: #fff;
                margin: 0;
                padding: 0;
            }
            .sidebar, 
            .no-print,
            form, /* Hide all forms */
            .btn-success,
            .btn-primary,
            .btn-danger,
            .btn-secondary,
            .btn-add-new { /* Hide the add new button as well */
                display: none !important;
                visibility: hidden !important;
            }
            .main-content {
                padding: 0 !important;
                margin: 0 !important;
                box-shadow: none !important;
                border-radius: 0 !important;
            }
            h2 {
                text-align: center;
                margin-bottom: 20px;
                color: #333;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }
            table, th, td {
                border: 1px solid #dee2e6;
                padding: 8px;
            }
            thead {
                background-color: #e9ecef !important; /* Lighter background for print header */
                color: #495057 !important;
                -webkit-print-color-adjust: exact; /* Ensure background prints */
                color-adjust: exact;
            }
            tbody tr:nth-of-type(odd) {
                background-color: #f8f9fa !important;
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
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
            <li class="nav-item"><a class="nav-link active" href="view_vehicle.php"><i class="bi bi-truck me-2"></i>Vehicles</a></li>
            <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-journal-check me-2"></i>Bookings</a></li>
            <li class="nav-item"><a class="nav-link" href="view_trip.php"><i class="bi bi-calendar-check me-2"></i>Trip</a></li>
            <li class="nav-item"><a class="nav-link" href="view_cargo.php"><i class="bi bi-box-seam me-2"></i>Cargo</a></li>
            <li class="nav-item"><a class="nav-link" href="passengers_list.php"><i class="bi bi-people-fill me-2"></i>Passengers</a></li>
            <li class="nav-item"><a class="nav-link" href="finance_report.php"><i class="bi bi-cash-coin me-2"></i>Finance</a></li>
            <li class="nav-item"><a class="nav-link" href="view_employees.php"><i class="bi bi-person-lines-fill me-2"></i>Employees</a></li>
            <li class="nav-item"><a class="nav-link" href="view_salaries.php"><i class="bi bi-currency-dollar me-2"></i>Salary</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h2 class="mb-4">Vehicles Report</h2>

        <form method="GET" class="row g-3 mb-3 p-3 bg-white rounded shadow-sm align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" value="<?= htmlspecialchars($searchType) ?>" class="form-control" placeholder="Search by vehicle type...">
            </div>
            <div class="col-md-4 d-flex">
                <button type="submit" class="btn btn-primary me-2"><i class="bi bi-search me-2"></i>Search</button>
                <a href="view_vehicle.php" class="btn btn-secondary"><i class="bi bi-arrow-clockwise me-2"></i>Reset</a>
            </div>
            <div class="col-md-4 text-end">
                <a href="add_vehicle.php" class="btn btn-add-new me-2"><i class="bi bi-plus-circle me-2"></i>Add Vehicle</a>
                <button onclick="window.print()" class="btn btn-success"><i class="bi bi-printer me-2"></i>Print Report</button>
            </div>
        </form>

        <?php if ($result && $result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Vehicle Number</th>
                            <th>Type</th>
                            <th>Capacity</th>
                            <th>Status</th>
                            <th>Driver Name</th>
                            <th class="no-print">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['vehicle_id']) ?></td>
                                <td><?= htmlspecialchars($row['vehicle_number']) ?></td>
                                <td><?= htmlspecialchars($row['vehicle_type']) ?></td>
                                <td><?= htmlspecialchars($row['capacity']) ?></td>
                                <td><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $row['status']))) ?></td>
                                <td><?= htmlspecialchars($row['driver_name'] ?? 'No driver assigned') ?></td>
                                <td class="no-print">
                                    <a href="edit_vehicle.php?id=<?= $row['vehicle_id'] ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i> Edit</a>
                                    <a href="delete_vehicle.php?id=<?= $row['vehicle_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this vehicle?')"><i class="bi bi-trash3-fill"></i> Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">No vehicles found.</div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>