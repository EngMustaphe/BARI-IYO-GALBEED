<?php


// Check for server-side session inactivity
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactive_timeout)) {
    // Last activity was more than 5 minutes ago, destroy session and redirect
    session_unset();     // Unset all session variables
    session_destroy();   // Destroy the session
    // Redirect with a flag to indicate timeout
    header("Location: login.php?timeout=true");
    exit;
}

include 'db.php';  // Your database connection

$name = $position = $hire_date = $salary = '';
$success = $error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $position = trim($_POST['position']);
    $hire_date = $_POST['hire_date'];
    $salary = $_POST['salary'];

    // Basic validation
    if (empty($name) || empty($position) || empty($hire_date) || empty($salary)) {
        $error = "All fields are required.";
    } elseif (!is_numeric($salary) || $salary < 0) {
        $error = "Please enter a valid positive number for salary.";
    } else {
        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO employees (name, position, hire_date, salary) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssd", $name, $position, $hire_date, $salary);

        if ($stmt->execute()) {
            $success = "Employee added successfully with ID: " . $stmt->insert_id;
            // Clear form fields
            $name = $position = $hire_date = $salary = '';
        } else {
            $error = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h2 class="mb-4">Add New Employee</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" maxlength="100" class="form-control" value="<?= htmlspecialchars($name) ?>" required>
        </div>

        <div class="mb-3">
            <label>Position</label>
            <input type="text" name="position" maxlength="50" class="form-control" value="<?= htmlspecialchars($position) ?>" required>
        </div>

        <div class="mb-3">
            <label>Hire Date (yyyy-mm-dd)</label>
            <input type="date" name="hire_date" class="form-control" value="<?= htmlspecialchars($hire_date) ?>" required>
        </div>

        <div class="mb-3">
            <label>Salary</label>
            <input type="number" step="0.01" min="0" name="salary" class="form-control" value="<?= htmlspecialchars($salary) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Add Employee</button>
        <a href="view_employees.php" class="btn btn-secondary">View Employees</a>
    </form>
</body>
</html>
