<?php

// Check for server-side session inactivity
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactive_timeout)) {
    // Last activity was more than 5 minutes ago, destroy session and redirect
    session_unset();     // Unset all session variables
    session_destroy();   // Destroy the session
    // Redirect with a flag to indicate timeout
    header("Location: login.php?timeout=true");
    exit;
}

// Fetch routes and vehicles for dropdowns
$routes = mysqli_query($conn, "SELECT route_id, origin, destination FROM routes");
$vehicles = mysqli_query($conn, "SELECT vehicle_id, vehicle_type FROM vehicles"); // changed to vehicle_type

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $route_id = $_POST['route_id'];
    $vehicle_id = $_POST['vehicle_id'];
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $status = $_POST['status'];

    if (!$route_id || !$vehicle_id || !$departure_time || !$arrival_time || !$status) {
        $error = "All fields are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO trips (route_id, vehicle_id, departure_time, arrival_time, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $route_id, $vehicle_id, $departure_time, $arrival_time, $status);

        if ($stmt->execute()) {
            $success = "Trip added successfully!";
        } else {
            $error = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Trip</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f8f9fa;
    }
    .sidebar {
        width: 220px;
        min-height: 100vh;
        background-color: #343a40;
    }
    .sidebar .nav-link {
        color: #ffffff;
    }
    .sidebar .nav-link:hover {
        background-color: #495057;
        color: #fff;
    }
  </style>
</head>
<body>

<div class="d-flex">
  <!-- Sidebar -->
  <div class="sidebar p-3">
    <h5 class="text-white text-center mb-4"><i class="bi bi-shield-lock me-2"></i>Admin</h5>
    <ul class="nav flex-column">
      <li class="nav-item"><a class="nav-link" href="dashbroad.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
      <li class="nav-item"><a class="nav-link" href="view_driver.php"><i class="bi bi-person-vcard me-2"></i>Drivers</a></li>
      <li class="nav-item"><a class="nav-link" href="routes.php"><i class="bi bi-signpost-2 me-2"></i>Routes</a></li>
      <li class="nav-item"><a class="nav-link" href="view_vehicle.php"><i class="bi bi-truck me-2"></i>Vehicles</a></li>
      <li class="nav-item"><a class="nav-link" href="add_booking.php"><i class="bi bi-journal-check me-2"></i>Bookings</a></li>
      <li class="nav-item"><a class="nav-link" href="add_trip.php"><i class="bi bi-calendar-check me-2"></i>Trip</a></li>
      <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-box-seam me-2"></i>Cargo</a></li>
      <li class="nav-item"><a class="nav-link" href="passengers_list.php"><i class="bi bi-people-fill me-2"></i>Passengers</a></li>
      <li class="nav-item"><a class="nav-link" href="payment.php"><i class="bi bi-cash-coin me-2"></i>Payments</a></li>
      <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-person-lines-fill me-2"></i>Employees</a></li>
      <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-currency-dollar me-2"></i>Salary</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="container mt-5 flex-grow-1">
    <h2>Add New Trip</h2>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="post" class="card p-4 shadow-sm">
      <div class="mb-3">
        <label class="form-label">Route</label>
        <select name="route_id" class="form-select" required>
          <option value="">Select Route</option>
          <?php while ($r = mysqli_fetch_assoc($routes)): ?>
            <option value="<?= $r['route_id'] ?>"><?= $r['origin'] ?> → <?= $r['destination'] ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Vehicle Type</label>
        <select name="vehicle_id" class="form-select" required>
          <option value="">Select Vehicle Type</option>
          <?php while ($v = mysqli_fetch_assoc($vehicles)): ?>
            <option value="<?= $v['vehicle_id'] ?>"><?= $v['vehicle_type'] ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Departure Time</label>
        <input type="datetime-local" name="departure_time" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Arrival Time</label>
        <input type="datetime-local" name="arrival_time" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
          <option value="scheduled">Scheduled</option>
          <option value="in_progress">In Progress</option>
          <option value="completed">Completed</option>
          <option value="cancelled">Cancelled</option>
        </select>
      </div>

      <button type="submit" class="btn btn-primary">Add Trip</button>
    </form>
  </div>
</div>

</body>
</html>
