<?php


session_start();
// Ensure only authenticated admins can access the dashboard.
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); // Redirect to login if not authenticated or not admin
    exit;
}

include 'db.php'; // Ensure this file connects to your MySQL DB

$search = $_GET['search'] ?? '';

// Prepare query to get salary details along with employee name
$sql = "SELECT s.salary_id, s.employee_id, e.name AS employee_name, s.amount, s.advanced, s.net_amoun, s.pay_date, s.period_month
        FROM salaries s
        LEFT JOIN employees e ON s.employee_id = e.employee_id";

if (!empty($search)) {
    // Using prepared statement for search to prevent SQL injection
    $sql .= " WHERE e.name LIKE ?";
    $stmt = $conn->prepare($sql);
    $searchTerm = "%" . $search . "%";
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql .= " ORDER BY s.pay_date DESC";
    $result = mysqli_query($conn, $sql);
}

// Check if the query execution failed
if (!$result) {
    error_log("Salaries list query failed: " . mysqli_error($conn));
    die("<h1>Error</h1><p>Could not retrieve salary records. Please try again later.</p>");
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>View Salaries</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
<style>
    :root {
        --primary-purple: rgba(106, 17, 203, 0.9); /* Primary Purple for Drivers */
        --accent-turquoise: rgba(0, 205, 172, 0.9); /* Accent Turquoise for Vehicles */
        --red-booking: rgba(255, 107, 107, 0.9); /* Red for Bookings */
        --yellow-general: rgba(255, 209, 102, 0.9); /* Yellow for general elements */
    }

    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f8f9fa; /* Light background for the main content area */
    }

    .sidebar {
        width: 240px;
        background-color: var(--primary-purple); /* Changed to primary purple */
        min-height: 100vh;
        padding-top: 1.5rem;
        box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    }
    .sidebar a {
        color: #fff;
        padding: 10px 15px;
        display: block;
        text-decoration: none;
        transition: background-color 0.3s ease;
    }
    .sidebar a:hover, .sidebar a.active {
        background-color: rgba(0, 205, 172, 0.3); /* Turquoise with transparency on hover */
    }
    .sidebar h5 {
        color: #fff;
        text-align: center;
        margin-bottom: 1.5rem;
    }
    .sidebar .nav-link i {
        margin-right: 10px;
    }

    /* Main content area */
    .container-fluid {
        flex-grow: 1;
        padding: 2rem;
    }

    /* Button styles */
    .btn-primary { /* Add Salary button */
        background-color: var(--accent-turquoise);
        border-color: var(--accent-turquoise);
    }
    .btn-primary:hover {
        background-color: rgba(0, 205, 172, 0.8); /* Slightly darker turquoise on hover */
        border-color: rgba(0, 205, 172, 0.8);
    }

    .btn-outline-secondary { /* Print button */
        color: rgba(108, 117, 125, 0.9);
        border-color: rgba(108, 117, 125, 0.7);
    }
    .btn-outline-secondary:hover {
        background-color: rgba(108, 117, 125, 0.9);
        color: #fff;
        border-color: rgba(108, 117, 125, 0.9);
    }

    .btn-secondary { /* Search button */
        background-color: var(--primary-purple);
        border-color: var(--primary-purple);
    }
    .btn-secondary:hover {
        background-color: rgba(106, 17, 203, 0.8); /* Slightly darker purple on hover */
        border-color: rgba(106, 17, 203, 0.8);
    }

    /* Table styles */
    .table-primary { /* Table header */
        background-color: var(--primary-purple) !important;
        color: #ffffff;
    }
    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(0,0,0,.03);
    }
    .table-bordered th, .table-bordered td {
        border: 1px solid rgba(0,0,0,.08);
        vertical-align: middle;
    }
    .table-responsive {
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    h2 {
        color: var(--primary-purple);
        font-weight: bold;
    }

    /* Action buttons in table */
    .btn-info-action { /* Edit button */
        background-color: var(--yellow-general);
        border-color: var(--yellow-general);
        color: #343a40; /* Darker text for better contrast on yellow */
        padding: 5px 10px;
        font-size: 0.85rem;
        border-radius: 5px;
    }
    .btn-info-action:hover {
        background-color: rgba(255, 209, 102, 0.8);
        border-color: rgba(255, 209, 102, 0.8);
    }
    .btn-danger-action { /* Delete button */
        background-color: var(--red-booking);
        border-color: var(--red-booking);
        color: #ffffff;
        padding: 5px 10px;
        font-size: 0.85rem;
        border-radius: 5px;
    }
    .btn-danger-action:hover {
        background-color: rgba(255, 107, 107, 0.8);
        border-color: rgba(255, 107, 107, 0.8);
    }


    @media print {
        .sidebar, .btn, .form-control, .search-bar, .no-print {
            display: none !important;
        }
        body {
            margin: 0;
            background-color: #fff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #dee2e6;
            padding: 8px;
        }
        thead {
            background-color: #e9ecef !important;
            color: #495057 !important;
            -webkit-print-color-adjust: exact;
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
<body class="bg-light">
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
            <li class="nav-item"><a class="nav-link active" href="view_salaries.php"><i class="bi bi-currency-dollar me-2"></i>Salary</a></li>
        </ul>
    </div>

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2><i class="bi bi-table"></i> Salaries List</h2>
            <div>
                <a href="adding salary.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Salary</a>
                <button class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
            </div>
        </div>

        <form method="GET" class="mb-3 search-bar">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Search by employee name..." value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-secondary" type="submit"><i class="bi bi-search"></i></button>
            </div>
        </form>

        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>#</th>
                            <th>Employee Name</th>
                            <th>Total Salary</th>
                            <th>Advanced Paid</th>
                            <th>Net Amount</th>
                            <th>Pay Date</th>
                            <th>Period (Month)</th>
                            <th class="no-print">Actions</th> <!-- New Actions Column Header -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php $count = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $count++ ?></td>
                            <td><?= htmlspecialchars($row['employee_name'] ?? 'Unknown') ?></td>
                            <td>Shl <?= number_format($row['amount'], 2) ?></td>
                            <td>Shl <?= number_format($row['advanced'], 2) ?></td>
                            <td>Shl <?= number_format($row['net_amoun'], 2) ?></td>
                            <td><?= htmlspecialchars($row['pay_date']) ?></td>
                            <td><?= htmlspecialchars($row['period_month']) ?></td>
                            <td class="no-print"> <!-- Actions Column Cells -->
                                <a href="edit_salary.php?id=<?= $row['salary_id'] ?>" class="btn btn-info-action btn-sm">Edit</a>
                                <a href="delete_salary.php?id=<?= $row['salary_id'] ?>" class="btn btn-danger-action btn-sm" onclick="return confirm('Are you sure you want to delete this salary record?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">No salary records found.</div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
