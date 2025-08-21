<?php

include 'db.php';

// Search functionality
$search = $_GET['search'] ?? '';
$search_param = "%" . $search . "%";

if ($search) {
    $stmt = $conn->prepare("SELECT * FROM employees WHERE name LIKE ? OR position LIKE ? OR hire_date LIKE ?");
    $stmt->bind_param("sss", $search_param, $search_param, $search_param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM employees";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Employees</title>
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
            width: 220px;
            background-color: var(--primary-purple); /* Changed to primary purple */
            min-height: 100vh;
        }
        .sidebar .nav-link {
            color: #fff;
        }
        .sidebar .nav-link:hover {
            background-color: rgba(0, 205, 172, 0.3); /* Turquoise with transparency on hover */
        }

        /* Button styles */
        .btn-primary { /* Search and Edit buttons */
            background-color: var(--primary-purple);
            border-color: var(--primary-purple);
        }
        .btn-primary:hover {
            background-color: rgba(106, 17, 203, 0.8); /* Slightly darker purple on hover */
            border-color: rgba(106, 17, 203, 0.8);
        }

        .btn-success { /* Add New Employee button */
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
            <li class="nav-item"><a class="nav-link active" href="view_employees.php"><i class="bi bi-person-lines-fill me-2"></i>Employees</a></li>
            <li class="nav-item"><a class="nav-link" href="view_salaries.php"><i class="bi bi-currency-dollar me-2"></i>Salary</a></li>
        </ul>
    </div>

    <div class="container py-4">
        <h2 class="mb-4">Employees List</h2>

        <form method="GET" class="d-flex mb-3" style="max-width: 400px;">
            <input type="text" name="search" class="form-control me-2" placeholder="Search by name, position, date..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>

        <a href="add_employee.php" class="btn btn-success mb-3">Add New Employee</a>
        <button onclick="window.print()" class="btn btn-secondary mb-3 ms-2">Print</button>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Employee ID</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Hire Date</th>
                    <th>Salary</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['employee_id']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['position']) ?></td>
                            <td><?= htmlspecialchars($row['hire_date']) ?></td>
                            <td>$<?= number_format($row['salary'], 2) ?></td>
                            <td>
                                <a href="edit_employee.php?id=<?= $row['employee_id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="delete_employee.php?id=<?= $row['employee_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this employee?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center">No employees found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>