<?php


include 'db.php';

if (!isset($_GET['id'])) {
    die("Error: Cargo ID not specified.");
}

$cargo_id = $_GET['id'];

// Delete cargo record
$sql = "DELETE FROM cargo WHERE cargo_id = $cargo_id";

if (mysqli_query($conn, $sql)) {
    // Redirect back to the view page after deletion
    header("Location: view_cargo.php");
    exit;
} else {
    echo "Error deleting cargo: " . mysqli_error($conn);
}
?>
