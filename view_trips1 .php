<?php

include 'db.php';

$result = mysqli_query($conn, "
    SELECT 
        t.trip_id, 
        r.origin, 
        r.destination, 
        v.vehicle_number, 
        t.departure_time, 
        t.arrival_time, 
        t.status
    FROM trips t
    JOIN routes r ON t.route_id = r.route_id
    JOIN vehicles v ON t.vehicle_id = v.vehicle_id
    ORDER BY t.trip_id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>View Trips</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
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


  <!-- Main Content -->
  <div class="container mt-5 flex-grow-1">
    <h2>Trips List</h2>
    <a href="add_trip.php" class="btn btn-success mb-3">Add New Trip</a>

    <?php if(mysqli_num_rows($result) > 0): ?>
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Route</th>
            <th>Vehicle</th>
            <th>Departure Time</th>
            <th>Arrival Time</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?= htmlspecialchars($row['trip_id']) ?></td>
              <td><?= htmlspecialchars($row['origin']) ?> → <?= htmlspecialchars($row['destination']) ?></td>
              <td><?= htmlspecialchars($row['vehicle_number']) ?></td>
              <td><?= htmlspecialchars($row['departure_time']) ?></td>
              <td><?= htmlspecialchars($row['arrival_time']) ?></td>
              <td><?= ucfirst(htmlspecialchars($row['status'])) ?></td>
              <td>
                <a href="edit_trip.php?id=<?= $row['trip_id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                <a href="delete_trip.php?id=<?= $row['trip_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <div class="alert alert-warning">No trips found.</div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
