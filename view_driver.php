<?php


include 'db.php';

$search = $_GET['search'] ?? '';
$query = "SELECT * FROM drivers WHERE Name LIKE ? OR license_number LIKE ?";
$stmt = $conn->prepare($query);
$searchParam = "%$search%";
$stmt->bind_param("ss", $searchParam, $searchParam);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Driver List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Defined Color Palette */
            --primary-purple: rgba(106, 17, 203, 0.7); /* Primary Purple for Drivers */
            --accent-turquoise: rgba(0, 205, 172, 0.7); /* Accent Turquoise for Vehicles */
            --red-bookings: rgba(255, 107, 107, 0.7); /* Red for Bookings */
            --orange-cargo: rgba(255, 209, 102, 0.7); /* Orange/Yellow for Cargo */

            /* Derived colors for better UX */
            --primary-purple-dark: rgba(85, 14, 162, 0.7); /* Darker for hover states */
            --primary-purple-light: rgba(106, 17, 203, 0.9); /* Slightly more opaque for active sidebar link */
            --text-light: #f8f9fa;
            --text-dark: #343a40;
            --white: #ffffff;
            --border-light: rgba(255, 255, 255, 0.1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            background-color: #f4f7f6; /* A slightly softer light gray */
            min-height: 100vh; /* Ensure body takes full viewport height */
        }

        .sidebar {
            width: 250px;
            background: var(--primary-purple); /* Using the new purple color */
            height: 100vh;
            position: sticky; /* Makes sidebar stick on scroll */
            top: 0;
            left: 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            transition: width 0.3s ease;
        }

        .sidebar .nav-link {
            color: var(--text-light);
            padding: 15px 20px;
            transition: background-color 0.3s ease, color 0.3s ease;
            border-bottom: 1px solid var(--border-light);
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: var(--primary-purple-light); /* Darker on hover/active */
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
        }

        .content {
            flex-grow: 1;
            padding: 30px; /* Slightly more padding for main content */
            background-color: #ffffff;
            border-radius: 8px;
            margin: 20px; /* Add margin around the content box */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .table thead {
            background-color: var(--primary-purple); /* Table header matching sidebar */
            color: var(--text-light);
        }
        
        .table-bordered {
            border: 1px solid rgba(0, 0, 0, 0.1);
        }
        .table-bordered th, .table-bordered td {
            border: 1px solid rgba(0, 0, 0, 0.08);
        }

        /* Styling for the search button (btn-outline-primary) */
        .btn-outline-primary {
            color: var(--primary-purple);
            border-color: var(--primary-purple);
        }
        .btn-outline-primary:hover {
            background-color: var(--primary-purple);
            color: var(--white);
            border-color: var(--primary-purple);
        }

        /* Styling for the "Add Driver" button (btn-success) */
        .btn-success {
            background-color: var(--primary-purple); /* Matching add button to theme */
            border-color: var(--primary-purple);
        }
        .btn-success:hover {
            background-color: var(--primary-purple-dark);
            border-color: var(--primary-purple-dark);
        }
        
        /* Styling for the "Print" button */
        .btn-secondary {
            background-color: #6c757d; /* Default Bootstrap secondary for contrast */
            border-color: #6c757d;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
        }


        .alert-warning {
            border-radius: 8px;
            margin-top: 20px;
        }

        @media print {
            .sidebar,
            .no-print {
                display: none !important;
                visibility: hidden !important;
            }

            body {
                display: block;
            }

            .content {
                padding: 0;
                margin: 0;
                box-shadow: none;
                border-radius: 0;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            table, th, td {
                border: 1px solid #dee2e6;
            }
            thead {
                background-color: #e9ecef !important; /* Lighter background for print header */
                color: #495057 !important;
            }
        }
    </style>
</head>
<body>

<div class="sidebar text-white p-3 no-print">
    <h5 class="text-white text-center mb-4"><i class="bi bi-shield-lock me-2"></i>Admin Panel</h5>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link text-white" href="dashbroad.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
        <li class="nav-item"><a class="nav-link text-white active" href="view_driver.php"><i class="bi bi-person-vcard me-2"></i>Drivers</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="routes.php"><i class="bi bi-signpost-2 me-2"></i>Routes</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="view_vehicle.php"><i class="bi bi-truck me-2"></i>Vehicles</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="index.php"><i class="bi bi-journal-check me-2"></i>Bookings</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="view_trip.php"><i class="bi bi-calendar-check me-2"></i>Trip</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="view_cargo.php"><i class="bi bi-box-seam me-2"></i>Cargo</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="passengers_list.php"><i class="bi bi-people-fill me-2"></i>Passengers</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="finance_report.php"><i class="bi bi-cash-coin me-2"></i>Finance</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="view_employees.php"><i class="bi bi-person-lines-fill me-2"></i>Employees</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="view_salaries.php"><i class="bi bi-currency-dollar me-2"></i>Salary</a></li>
    </ul>
</div>

<div class="content">
    <h2 class="mb-4">Driver List</h2>
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <form class="d-flex" method="GET" action="">
            <input type="text" name="search" class="form-control me-2" placeholder="Search by name or license" value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <div>
            <a href="add_driver.php" class="btn btn-success me-2"><i class="bi bi-plus-lg"></i> Add Driver</a>
            <button onclick="window.print()" class="btn btn-secondary"><i class="bi bi-printer"></i> Print</button>
        </div>
    </div>

    <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered bg-white shadow-sm">
                <thead>
                    <tr>
                        <th>Driver ID</th>
                        <th>Name</th>
                        <th>License Number</th>
                        <th>Hire Date</th>
                        <th class="no-print">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?= htmlspecialchars($row['driver_id']) ?></td>
                            <td><?= htmlspecialchars($row['Name']) ?></td>
                            <td><?= htmlspecialchars($row['license_number']) ?></td>
                            <td><?= htmlspecialchars($row['hire_date']) ?></td>
                            <td class="no-print">
                                <a href="edit_driver.php?id=<?= $row['driver_id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="delete_driver.php?id=<?= $row['driver_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this driver?')">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">No drivers found.</div>
    <?php endif; ?>
</div>

</body>
</html>