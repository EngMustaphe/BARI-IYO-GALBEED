<?php


include 'db.php';

$search = '';
$results = [];
$error = '';

// Kaliya raadinta ayaa soo bandhigaysa xogta
if (isset($_GET['search']) && $_GET['search'] !== '') {
    $search = $_GET['search'];

    // Hubi in search yahay numeric maxaa yeelay ID ayaan raadineynaa
    if (!is_numeric($search)) {
        $error = "Please enter a valid numeric Cargo ID.";
    } else {
        $searchEsc = (int)$search;
        $sql = "SELECT * FROM cargo WHERE cargo_id = $searchEsc ORDER BY cargo_id DESC";
        $res = mysqli_query($conn, $sql);

        if ($res) {
            $results = mysqli_fetch_all($res, MYSQLI_ASSOC);
            if (empty($results)) {
                $error = "No cargo found with ID = $searchEsc.";
            }
        } else {
            $error = "Database error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Cargo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h2>Cargo List</h2>

    <!-- Add Cargo Button -->
    <a href="add_cargo.php" class="btn btn-success mb-3">Add New Cargo</a>

    <!-- Search Form -->
    <form method="get" class="mb-3" style="max-width:400px;">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by code items" value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-primary" type="submit">Search</button>
         
        </div>
    </form>

    <?php if ($error): ?>
        <div class="alert alert-warning"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (!empty($results)): ?>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Sender Name</th>
                    <th>Sender Phone</th>
                    <th>Receiver Name</th>
                    <th>Receiver Phone</th>
                    <th>Weight (kg)</th>
                    <th>Cargo Type</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Pickup Time</th>
                    <th>Delivery Time</th>
                    <th>Note</th>
                   
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['cargo_id']) ?></td>
                        <td><?= htmlspecialchars($row['Sender_Name']) ?></td>
                        <td><?= htmlspecialchars($row['S_phone']) ?></td>
                        <td><?= htmlspecialchars($row['receiver_name']) ?></td>
                        <td><?= htmlspecialchars($row['R_phone']) ?></td>
                        <td><?= htmlspecialchars($row['weight_kg']) ?></td>
                        <td><?= htmlspecialchars($row['cargo_type']) ?></td>
                        <td><?= htmlspecialchars($row['price']) ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                        <td><?= htmlspecialchars($row['pickup_time']) ?></td>
                        <td><?= htmlspecialchars($row['delivery_time']) ?></td>
                        <td>
                            <?php
                                if (in_array($row['status'], ['pending', 'shipped'])) {
                                    echo '<span class="badge bg-info text-dark">Alaabtu way soo socotaa</span>';
                                } else {
                                    echo '<span class="badge bg-success">Gaadhay</span>';
                                }
                            ?>
                       
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && $search !== '' && empty($error)): ?>
        <div class="alert alert-info">No cargo records found.</div>
    <?php endif; ?>
</body>
</html>
