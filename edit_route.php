<?php

include 'db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid route ID.');
}

$route_id = (int)$_GET['id'];

// Fetch route data
$result = mysqli_query($conn, "SELECT * FROM routes WHERE route_id = $route_id");
if (!$result || mysqli_num_rows($result) === 0) {
    die("Route not found.");
}
$route = mysqli_fetch_assoc($result);

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $origin = mysqli_real_escape_string($conn, $_POST['origin']);
    $destination = mysqli_real_escape_string($conn, $_POST['destination']);
    $distance = mysqli_real_escape_string($conn, $_POST['distance_km']);
    $time = mysqli_real_escape_string($conn, $_POST['estimated_time_minutes']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);

    if (!$origin || !$destination || !$distance || !$time) {
        $error = "Please fill in all required fields.";
    } else {
        $sql = "UPDATE routes SET 
                    origin = '$origin',
                    destination = '$destination',
                    distance_km = '$distance',
                    estimated_time_minutes = '$time',
                    `date` = " . ($date ? "'$date'" : "NULL") . ",
                    price = " . ($price ? "'$price'" : "NULL") . "
                WHERE route_id = $route_id";

        if (mysqli_query($conn, $sql)) {
            $success = "Route updated successfully!";
            // Refresh data after update
            $result = mysqli_query($conn, "SELECT * FROM routes WHERE route_id = $route_id");
            $route = mysqli_fetch_assoc($result);
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Route</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
  <h1 class="mb-4">Edit Route</h1>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php elseif ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <form method="POST" class="row g-3">
    <div class="col-md-4">
      <label class="form-label">Origin*</label>
      <input type="text" name="origin" class="form-control" value="<?= htmlspecialchars($route['origin']) ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Destination*</label>
      <input type="text" name="destination" class="form-control" value="<?= htmlspecialchars($route['destination']) ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Distance (km)*</label>
      <input type="number" step="0.01" name="distance_km" class="form-control" value="<?= htmlspecialchars($route['distance_km']) ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Time (minutes)*</label>
      <input type="number" name="estimated_time_minutes" class="form-control" value="<?= htmlspecialchars($route['estimated_time_minutes']) ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Date</label>
      <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($route['date']) ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label">Price</label>
      <input type="number" step="0.01" name="price" class="form-control" value="<?= htmlspecialchars($route['price']) ?>">
    </div>
    <div class="col-12">
      <button class="btn btn-primary">Update Route</button>
      <a href="manage_routes.php" class="btn btn-secondary">Back</a>
    </div>
  </form>
</div>
</body>
</html>
