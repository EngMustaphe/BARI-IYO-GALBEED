<?php

include 'db.php';
if (!isset($_GET['id'])) {
    die("Error: Cargo ID not provided.");
}

$cargo_id = $_GET['id'];

// Fetch existing cargo record
$sql = "SELECT * FROM cargo WHERE cargo_id = $cargo_id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) !== 1) {
    die("Error: Cargo not found.");
}

$cargo = mysqli_fetch_assoc($result);

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sender_name   = $_POST['sender_name'];
    $s_phone       = $_POST['s_phone'];
    $receiver_name = $_POST['receiver_name'];
    $r_phone       = $_POST['r_phone'];
    $weight_kg     = $_POST['weight_kg'];
    $cargo_type    = $_POST['cargo_type'];
    $price         = $_POST['price'];
    $status        = $_POST['status'];

    $update_sql = "UPDATE cargo SET 
        Sender_Name = '$sender_name',
        S_phone = '$s_phone',
        receiver_name = '$receiver_name',
        R_phone = '$r_phone',
        weight_kg = '$weight_kg',
        cargo_type = '$cargo_type',
        price = '$price',
        status = '$status'
        WHERE cargo_id = $cargo_id";

    if (mysqli_query($conn, $update_sql)) {
        header("Location: view_cargo.php");
        exit;
    } else {
        echo "Error updating cargo: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Cargo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2 class="mb-4">Edit Cargo Record</h2>
    <form method="post" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Sender Name</label>
            <input type="text" name="sender_name" class="form-control" value="<?= $cargo['Sender_Name'] ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Sender Phone</label>
            <input type="text" name="s_phone" class="form-control" value="<?= $cargo['S_phone'] ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Receiver Name</label>
            <input type="text" name="receiver_name" class="form-control" value="<?= $cargo['receiver_name'] ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Receiver Phone</label>
            <input type="text" name="r_phone" class="form-control" value="<?= $cargo['R_phone'] ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Weight (kg)</label>
            <input type="number" step="0.01" name="weight_kg" class="form-control" value="<?= $cargo['weight_kg'] ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Cargo Type</label>
            <input type="text" name="cargo_type" class="form-control" value="<?= $cargo['cargo_type'] ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?= $cargo['price'] ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="pending" <?= $cargo['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="shipped" <?= $cargo['status'] == 'shipped' ? 'selected' : '' ?>>Shipped</option>
                <option value="delivered" <?= $cargo['status'] == 'delivered' ? 'selected' : '' ?>>Delivered</option>
            </select>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="view_cargo.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</body>
</html>
