<?php

include 'db.php';

$error = '';
$success = '';
$search = '';

// Handle deletion
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    if (mysqli_query($conn, "DELETE FROM routes WHERE route_id = $delete_id")) {
        $success = "Route deleted successfully!";
    } else {
        $error = "Error deleting route: " . mysqli_error($conn);
    }
}

// Handle route addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_route'])) {
    $origin = mysqli_real_escape_string($conn, $_POST['origin']);
    $destination = mysqli_real_escape_string($conn, $_POST['destination']);
    $distance = mysqli_real_escape_string($conn, $_POST['distance_km']);
    $estimated_time = mysqli_real_escape_string($conn, $_POST['estimated_time_minutes']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $departure_time = mysqli_real_escape_string($conn, $_POST['departure_time']);
    $arrival_time = mysqli_real_escape_string($conn, $_POST['arrival_time']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);

    if (!$origin || !$destination || !$distance || !$estimated_time) {
        $error = "Please fill in all required fields.";
    } else {
        // Prepare the SQL query using prepared statements for security
        $sql = "INSERT INTO routes (origin, destination, distance_km, estimated_time_minutes, `date`, price, departure_time, arrival_time, duration)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);

        // Bind parameters
        $stmt->bind_param("ssddsdsss", 
            $origin, 
            $destination, 
            $distance, 
            $estimated_time, 
            $date, 
            $price, 
            $departure_time, 
            $arrival_time, 
            $duration
        );

        if ($stmt->execute()) {
            $success = "Route added successfully!";
        } else {
            $error = "DB error: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Handle search and fetch routes
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query = "SELECT * FROM routes WHERE origin LIKE ? OR destination LIKE ? ORDER BY route_id DESC";
    $stmt = $conn->prepare($query);
    $searchParam = "%$search%";
    $stmt->bind_param("ss", $searchParam, $searchParam);
    $stmt->execute();
    $res = $stmt->get_result();
    $stmt->close();
} else {
    $res = mysqli_query($conn, "SELECT * FROM routes ORDER BY route_id DESC");
}
$routes = $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Routes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-purple: rgba(106, 17, 203, 0.7);
            --accent-turquoise: rgba(0, 205, 172, 0.7);
            --red-bookings: rgba(255, 107, 107, 0.7);
            --orange-cargo: rgba(255, 209, 102, 0.7);
            --primary-purple-dark: rgba(85, 14, 162, 0.7);
            --primary-purple-light: rgba(106, 17, 203, 0.9);
            --text-light: #f8f9fa;
            --text-dark: #343a40;
            --white: #ffffff;
            --border-light: rgba(255, 255, 255, 0.1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: var(--primary-purple);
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
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: var(--primary-purple-light);
            color: var(--white);
        }
        .sidebar h5 {
            padding: 20px 0;
            margin-bottom: 0;
            font-weight: 600;
            border-bottom: 1px solid var(--border-light);
            text-align: center;
        }

        .content {
            flex-grow: 1;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 8px;
            margin: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .form-label {
            font-weight: 500;
            color: var(--text-dark);
        }
        .form-control {
            border-radius: 5px;
            border: 1px solid #ced4da;
            padding: 0.75rem 1rem;
        }
        .btn-outline-primary {
            color: var(--primary-purple);
            border-color: var(--primary-purple);
        }
        .btn-outline-primary:hover {
            background-color: var(--primary-purple);
            color: var(--white);
            border-color: var(--primary-purple);
        }
        .btn-success {
            background-color: var(--primary-purple);
            border-color: var(--primary-purple);
            color: var(--white);
        }
        .btn-danger {
            background-color: var(--red-bookings);
            border-color: var(--red-bookings);
            color: var(--white);
        }
        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
            color: var(--white);
        }

        .table thead {
            background-color: var(--primary-purple);
            color: var(--text-light);
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.03);
        }
        .table-bordered {
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        .alert {
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-weight: 500;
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
            <li class="nav-item"><a class="nav-link active" href="routes.php"><i class="bi bi-signpost-2 me-2"></i>Routes</a></li>
            <li class="nav-item"><a class="nav-link" href="view_vehicle.php"><i class="bi bi-truck me-2"></i>Vehicles</a></li>
            <li class="nav-item"><a class="nav-link" href="add_booking.php"><i class="bi bi-journal-check me-2"></i>Bookings</a></li>
            <li class="nav-item"><a class="nav-link" href="add_trip.php"><i class="bi bi-calendar-check me-2"></i>Trip</a></li>
            <li class="nav-item"><a class="nav-link" href="view_cargo.php"><i class="bi bi-box-seam me-2"></i>Cargo</a></li>
            <li class="nav-item"><a class="nav-link" href="passengers_list.php"><i class="bi bi-people-fill me-2"></i>Passengers</a></li>
            <li class="nav-item"><a class="nav-link" href="finance_report.php"><i class="bi bi-cash-coin me-2"></i>Finance</a></li>
        </ul>
    </div>

    <div class="flex-grow-1 p-4 content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">Add New Route</h1>
            <form class="d-flex" method="GET" action="">
                <input class="form-control me-2" type="search" name="search" placeholder="Search by origin or destination" value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-outline-primary" type="submit">Search</button>
            </form>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php elseif ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" class="row g-3 mb-5 p-3 bg-white rounded shadow-sm">
            <input type="hidden" name="add_route" value="1">
            <div class="col-md-4">
                <label class="form-label">Origin*</label>
                <input type="text" name="origin" class="form-control" required value="<?= isset($_POST['origin']) ? htmlspecialchars($_POST['origin']) : '' ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Destination*</label>
                <input type="text" name="destination" class="form-control" required value="<?= isset($_POST['destination']) ? htmlspecialchars($_POST['destination']) : '' ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Distance (km)*</label>
                <input type="number" step="0.01" name="distance_km" class="form-control" required value="<?= isset($_POST['distance_km']) ? htmlspecialchars($_POST['distance_km']) : '' ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Estimated Time (minutes)*</label>
                <input type="number" name="estimated_time_minutes" class="form-control" required value="<?= isset($_POST['estimated_time_minutes']) ? htmlspecialchars($_POST['estimated_time_minutes']) : '' ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="<?= isset($_POST['date']) ? htmlspecialchars($_POST['date']) : '' ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?= isset($_POST['price']) ? htmlspecialchars($_POST['price']) : '' ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Departure Time</label>
                <input type="time" name="departure_time" class="form-control" value="<?= isset($_POST['departure_time']) ? htmlspecialchars($_POST['departure_time']) : '' ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Arrival Time</label>
                <input type="time" name="arrival_time" class="form-control" value="<?= isset($_POST['arrival_time']) ? htmlspecialchars($_POST['arrival_time']) : '' ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Duration</label>
                <input type="text" name="duration" class="form-control" placeholder="e.g., 2h 30m" value="<?= isset($_POST['duration']) ? htmlspecialchars($_POST['duration']) : '' ?>">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-success mt-3"><i class="bi bi-plus-circle-fill me-2"></i>Add Route</button>
            </div>
        </form>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">All Routes</h2>
            <button class="btn btn-secondary" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Origin</th>
                        <th>Destination</th>
                        <th>Distance (km)</th>
                        <th>Est. Time (min)</th>
                        <th>Date</th>
                        <th>Price</th>
                        <th>Departure</th>
                        <th>Arrival</th>
                        <th>Duration</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($routes)): ?>
                    <tr><td colspan="11" class="text-center">No routes found.</td></tr>
                <?php else: foreach ($routes as $r): ?>
                    <tr>
                        <td><?= $r['route_id'] ?></td>
                        <td><?= htmlspecialchars($r['origin']) ?></td>
                        <td><?= htmlspecialchars($r['destination']) ?></td>
                        <td><?= htmlspecialchars($r['distance_km']) ?></td>
                        <td><?= htmlspecialchars($r['estimated_time_minutes']) ?></td>
                        <td><?= htmlspecialchars($r['date'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($r['price'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($r['departure_time'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($r['arrival_time'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($r['duration'] ?? 'N/A') ?></td>
                        <td>
                            <a href="?delete=<?= $r['route_id'] ?>" onclick="return confirm('Are you sure to delete this route?')" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash3-fill"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>