<?php



include 'db.php';

$salary_id = $_GET['id'] ?? null;
$salary_data = null;
$employees = []; // To store employee list for dropdown

// Fetch employee list for the dropdown
$employees_query = "SELECT employee_id, name FROM employees ORDER BY name ASC";
$employees_result = $conn->query($employees_query);
if ($employees_result) {
    while ($row = $employees_result->fetch_assoc()) {
        $employees[] = $row;
    }
} else {
    error_log("Error fetching employees: " . $conn->error);
}

// Fetch existing salary data if ID is provided
if ($salary_id) {
    $stmt = $conn->prepare("SELECT salary_id, employee_id, amount, advanced, net_amoun, pay_date, period_month FROM salaries WHERE salary_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $salary_id); // Assuming salary_id is INT
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $salary_data = $result->fetch_assoc();
        } else {
            // Salary not found, redirect or show error
            header("Location: view_salaries.php?error=Salary not found.");
            exit;
        }
        $stmt->close();
    } else {
        error_log("Failed to prepare statement for fetching salary: " . $conn->error);
        header("Location: view_salaries.php?error=Database error.");
        exit;
    }
} else {
    header("Location: view_salaries.php?error=No salary ID provided.");
    exit;
}

// Handle form submission for updating salary
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $updated_salary_id = $_POST['salary_id']; // Hidden field
    $employee_id = $_POST['employee_id'];
    $amount = $_POST['amount'];
    $advanced = $_POST['advanced'];
    $net_amoun = $_POST['net_amoun'];
    $pay_date = $_POST['pay_date'];
    $period_month = $_POST['period_month'];

    $update_stmt = $conn->prepare("UPDATE salaries SET employee_id = ?, amount = ?, advanced = ?, net_amoun = ?, pay_date = ?, period_month = ? WHERE salary_id = ?");
    if ($update_stmt) {
        $update_stmt->bind_param("idddssi", $employee_id, $amount, $advanced, $net_amoun, $pay_date, $period_month, $updated_salary_id);
        if ($update_stmt->execute()) {
            $_SESSION['message'] = "Salary record updated successfully!";
            $_SESSION['message_type'] = "success";
            header("Location: view_salaries.php");
            exit;
        } else {
            $_SESSION['message'] = "Error updating record: " . $update_stmt->error;
            $_SESSION['message_type'] = "danger";
        }
        $update_stmt->close();
    } else {
        $_SESSION['message'] = "Failed to prepare update statement: " . $conn->error;
        $_SESSION['message_type'] = "danger";
    }
    header("Location: view_salaries.php"); // Redirect even on error to show message
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Salary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        body {
            background-color: rgba(106, 17, 203, 0.7); /* Primary Purple */
        }
        .container {
            max-width: 600px;
            margin-top: 50px;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            background-color: #ffffff;
            padding: 30px;
        }
        h2 {
            color: rgba(0, 205, 172, 0.7); /* Accent Turquoise */
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }
        .form-label {
            font-weight: 600;
            color: #555;
        }
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #ced4da;
            padding: 10px 15px;
        }
        .form-control:focus, .form-select:focus {
            border-color: rgba(23, 162, 184, 0.7); /* Info Blue on focus */
            box-shadow: 0 0 0 0.25rem rgba(23, 162, 184, 0.25);
        }
        .btn-primary {
            background-color: rgba(76, 175, 80, 0.7); /* Green for Submit */
            border-color: rgba(76, 175, 80, 0.7);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: rgba(76, 175, 80, 0.9);
            border-color: rgba(76, 175, 80, 0.9);
        }
        .btn-secondary {
            background-color: rgba(255, 107, 107, 0.7); /* Red for Cancel */
            border-color: rgba(255, 107, 107, 0.7);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: background-color 0.3s ease;
            margin-left: 10px;
        }
        .btn-secondary:hover {
            background-color: rgba(255, 107, 107, 0.9);
            border-color: rgba(255, 107, 107, 0.9);
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card p-4 shadow-sm">
            <h2 class="mb-4">Edit Salary Record</h2>
            <?php if ($salary_data): ?>
            <form method="POST">
                <input type="hidden" name="salary_id" value="<?= htmlspecialchars($salary_data['salary_id']) ?>">
                
                <div class="mb-3">
                    <label for="employee_id" class="form-label">Employee</label>
                    <select id="employee_id" name="employee_id" class="form-select" required>
                        <option value="">Select Employee</option>
                        <?php foreach ($employees as $employee): ?>
                            <option value="<?= htmlspecialchars($employee['employee_id']) ?>"
                                <?= ($employee['employee_id'] == $salary_data['employee_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($employee['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="amount" class="form-label">Total Salary (Shl)</label>
                    <input type="number" step="0.01" id="amount" name="amount" class="form-control" value="<?= htmlspecialchars($salary_data['amount']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="advanced" class="form-label">Advanced Paid (Shl)</label>
                    <input type="number" step="0.01" id="advanced" name="advanced" class="form-control" value="<?= htmlspecialchars($salary_data['advanced']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="net_amoun" class="form-label">Net Amount (Shl)</label>
                    <input type="number" step="0.01" id="net_amoun" name="net_amoun" class="form-control" value="<?= htmlspecialchars($salary_data['net_amoun']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="pay_date" class="form-label">Pay Date</label>
                    <input type="date" id="pay_date" name="pay_date" class="form-control" value="<?= htmlspecialchars($salary_data['pay_date']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="period_month" class="form-label">Period (Month)</label>
                    <input type="text" id="period_month" name="period_month" class="form-control" value="<?= htmlspecialchars($salary_data['period_month']) ?>" required>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Update Salary</button>
                    <a href="view_salaries.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
            <?php else: ?>
                <div class="alert alert-danger">Salary record not found or invalid ID.</div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php
    // Display session messages (e.g., from successful update)
    if (isset($_SESSION['message'])) {
        echo "<script>
            Swal.fire({
                icon: '" . $_SESSION['message_type'] . "',
                title: 'Notification',
                text: '" . $_SESSION['message'] . "',
                showConfirmButton: false,
                timer: 2000
            });
        </script>";
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
    ?>
</body>
</html>
