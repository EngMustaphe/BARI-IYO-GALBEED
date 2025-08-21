<?php


session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'db.php';

$salary_id = $_GET['id'] ?? null;

if ($salary_id) {
    $stmt = $conn->prepare("DELETE FROM salaries WHERE salary_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $salary_id); // Assuming salary_id is INT
        if ($stmt->execute()) {
            $_SESSION['message'] = "Salary record deleted successfully!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Error deleting record: " . $stmt->error;
            $_SESSION['message_type'] = "danger";
        }
        $stmt->close();
    } else {
        $_SESSION['message'] = "Failed to prepare delete statement: " . $conn->error;
        $_SESSION['message_type'] = "danger";
    }
} else {
    $_SESSION['message'] = "No salary ID provided for deletion.";
    $_SESSION['message_type'] = "warning";
}

$conn->close();
header("Location: view_salaries.php"); // Redirect back to the salaries list
exit;
?>
