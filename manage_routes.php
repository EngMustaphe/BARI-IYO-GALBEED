<?php


include 'db.php';

// Handle delete action
if (isset($_GET['delete'])) {
    $route_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM routes WHERE route_id = $route_id");
    header("Location: manage_routes.php");
    exit;
}

// Handle Add Route
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_route'])) {
    $origin = mysqli_real_escape_string($conn, $_POST['origin']);
    $destination = mysqli_real_escape_string($conn, $_POST['destination']);
    $distance = mysqli_real_escape_string($conn, $_POST['distance_km']);
    $time = mysqli_real_escape_string($conn, $_POST['estimated_time_minutes']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);

    if (!$origin || !$destination || !$distance || !$time) {
        $error = "Please fill in all required fields.";
    } else {
        $sql = "INSERT INTO routes (origin, destination, distance_km, estimated_time_minutes, `date`, price)
                VALUES ('$origin', '$destination', '$distance', '$time', " . ($date ? "'$date'" : "NULL") . ", " . ($price ? "'$price'" : "NULL") . ")";
        if (mysqli_query($conn, $sql)) {
            $success = "Route added successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}

// Fetch all routes
$res = mysqli_query($conn, "SELECT * FROM routes ORDER BY route_id DESC");
$routes = $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Routes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
  <h1 class="mb-4">Add New Route</h1>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php elseif ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <form method="POST" class="row g-3 mb-5">
    <input type="hidden" name="add_route" value="1">
    <div class="col-md-4">
      <label class="form-label">Origin*</label>
      <input type="text" name="origin" class="form-control" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Destination*</label>
      <input type="text" name="destination" class="form-control" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Distance (km)*</label>
      <input type="number" step="0.01" name="distance_km" class="form-control" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Time (minutes)*</label>
      <input type="number" name="estimated_time_minutes" class="form-control" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Date</label>
      <input type="date" name="date" class="form-control">
    </div>
    <div class="col-md-4">
      <label class="form-label">Price</label>
      <input type="number" step="0.01" name="price" class="form-control">
    </div>
    <div class="col-12">
      <button class="btn btn-success">Add Route</button>
    </div>
  </form>

  <h2 class="mb-3">All Routes</h2>
  <div style="overflow-x:auto">
    <table class="table table-striped table-bordered">
      <thead class="table-success">
        <tr>
          <th>ID</th>
          <th>Origin</th>
          <th>Destination</th>
          <th>Distance (km)</th>
          <th>Time (min)</th>
          <th>Date</th>
          <th>Price</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($routes)): ?>
        <tr><td colspan="8" class="text-center">No routes found.</td></tr>
      <?php else: foreach ($routes as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['route_id']) ?></td>
          <td><?= htmlspecialchars($r['origin']) ?></td>
          <td><?= htmlspecialchars($r['destination']) ?></td>
          <td><?= htmlspecialchars($r['distance_km']) ?></td>
          <td><?= htmlspecialchars($r['estimated_time_minutes']) ?></td>
          <td><?= htmlspecialchars($r['date'] ?? 'N/A') ?></td>
          <td><?= htmlspecialchars($r['price'] ?? 'N/A') ?></td>
          <td>
            <a href="edit_route.php?id=<?= $r['route_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="?delete=<?= $r['route_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this route?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
