<?php


include 'db.php';

$sql = "
SELECT 
    b.booking_id,
    p.full_name,
    p.phone_number,
    p.email,
    b.trip_id,
    b.seat_number,
    b.status,
    b.created_at
FROM bookings b
JOIN passengers1 p ON b.passenger_id = p.id
ORDER BY b.booking_id DESC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center text-primary mb-4">All Bookings</h2>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Passenger Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Trip ID</th>
                <th>Seat Number</th>
                <th>Status</th>
                <th>Booked At</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): 
                while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['booking_id'] ?></td>
                    <td><?= htmlspecialchars($row['full_name']) ?></td>
                    <td><?= htmlspecialchars($row['phone_number']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= $row['trip_id'] ?></td>
                    <td><?= $row['seat_number'] ?></td>
                    <td><?= ucfirst($row['status']) ?></td>
                    <td><?= $row['created_at'] ?></td>
                </tr>
            <?php endwhile;
            else: ?>
                <tr><td colspan="8" class="text-center">No bookings yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
