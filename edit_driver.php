<?php

include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM drivers WHERE driver_id = $id");
    $driver = mysqli_fetch_assoc($result);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $driver_id = $_POST['driver_id'];
    $name = $_POST['name'];
    $license_number = $_POST['license_number'];
    $hire_date = $_POST['hire_date'];

    $update = "UPDATE drivers SET Name='$name', license_number='$license_number', hire_date='$hire_date' WHERE driver_id=$driver_id";
    mysqli_query($conn, $update);
    header("Location: view_driver.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Driver</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h2>Edit Driver</h2>
  <form method="POST">
    <input type="hidden" name="driver_id" value="<?= $driver['driver_id'] ?>">
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($driver['Name']) ?>" required>
    </div>
    <div class="mb-3">
      <label>License Number</label>
      <input type="text" name="license_number" class="form-control" value="<?= htmlspecialchars($driver['license_number']) ?>" required>
    </div>
    <div class="mb-3">
      <label>Hire Date</label>
      <input type="date" name="hire_date" class="form-control" value="<?= htmlspecialchars($driver['hire_date']) ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="driver_list.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>
</body>
</html>
