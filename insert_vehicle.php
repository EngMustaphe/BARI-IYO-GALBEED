<?php
include 'db.php';

// Xogta laga helo foomka
$vehicle_number = $_POST['vehicle_number'];
$type = $_POST['vehicle_type'] ?? null; // sax: this is the correct variable
$capacity = !empty($_POST['capacity']) ? (int)$_POST['capacity'] : null;
$status = $_POST['status'] ?? 'available';
$driver_id = !empty($_POST['driver_id']) ? (int)$_POST['driver_id'] : null;

// Diyaarinta query-ga
$stmt = $conn->prepare("INSERT INTO vehicles (vehicle_number, vehicle_type, capacity, status, driver_id) VALUES (?, ?, ?, ?, ?)");

// sax: isticmaal $type, ma aha $vehicle_type
$stmt->bind_param("ssisi", $vehicle_number, $type, $capacity, $status, $driver_id);

// Fulinta
$stmt->execute();

// Natiijo
if ($stmt->affected_rows > 0) {
    echo "✅ Vehicle added successfully. <a href='view_vehicle.php'>View all vehicles</a>";
} else {
    echo "❌ Error adding vehicle: " . $stmt->error;
}

// Xiridda
$stmt->close();
$conn->close();
?>
