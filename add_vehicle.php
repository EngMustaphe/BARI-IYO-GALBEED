<?php


// Fetch drivers to show in the select dropdown
$drivers = [];
$driverSql = "SELECT driver_id, name FROM drivers ORDER BY name";
$driverResult = mysqli_query($conn, $driverSql);
if ($driverResult) {
    $drivers = mysqli_fetch_all($driverResult, MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Vehicle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Add New Vehicle</h2>
    <form action="insert_vehicle.php" method="post" class="card p-4 shadow-sm bg-white">
        <div class="mb-3">
            <label class="form-label">Vehicle Number</label>
            <input type="text" name="vehicle_number" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Type</label>
            <input type="text" name="vehicle_type" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Capacity</label>
            <input type="number" name="capacity" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="available">Available</option>
                <option value="in_service">In Service</option>
                <option value="maintenance">Maintenance</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Driver</label>
            <select name="driver_id" class="form-select">
                <option value="">-- Select Driver --</option>
                <?php foreach ($drivers as $driver): ?>
                    <option value="<?= htmlspecialchars($driver['driver_id']) ?>">
                        <?= htmlspecialchars($driver['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Add Vehicle</button>
        <a href="view_vehicle.php" class="btn btn-secondary">View All Vehicles</a>
    </form>
</div>
</body>
</html>