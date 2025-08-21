<?php

include 'db.php';

// Fetch employees list
$employees = [];
$empSql = "SELECT employee_id, name FROM employees ORDER BY name";
$empResult = mysqli_query($conn, $empSql);
if ($empResult) {
    $employees = mysqli_fetch_all($empResult, MYSQLI_ASSOC);
}

$employee_id = $amount = $advanced = $pay_date = $period_month = '';
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id = isset($_POST['employee_id']) ? (int)$_POST['employee_id'] : null;
    $amount = $_POST['amount'] ?? '';
    $advanced = $_POST['advanced'] ?? '0';
    $pay_date = $_POST['pay_date'] ?? '';
    $period_month = $_POST['period_month'] ?? '';

    $amount = floatval($amount);
    $advanced = floatval($advanced);
    $net_amount = $amount - $advanced;

    if (!$employee_id || $amount <= 0 || empty($pay_date) || empty($period_month)) {
        $error = "All fields are required and amount must be positive.";
    } else {
        $stmt = $conn->prepare("INSERT INTO salaries (employee_id, amount, advanced, net_amoun, pay_date, period_month) VALUES (?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
        }
        $stmt->bind_param("idddss", $employee_id, $amount, $advanced, $net_amount, $pay_date, $period_month);
        if ($stmt->execute()) {
            $success = "Salary record added successfully.";
            // Reset form values
            $employee_id = $amount = $advanced = $pay_date = $period_month = '';
        } else {
            $error = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Add Employee Salary</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <form action="" method="post" class="card shadow-lg border-0 rounded-4 p-4 bg-white">

                <h3 class="text-center text-primary mb-4">
                    <i class="bi bi-cash-coin"></i> Add Employee Salary
                </h3>

                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($success) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php elseif ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Employee Name -->
                <div class="mb-3">
                    <label for="employee_id" class="form-label fw-semibold">👤 Employee Name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-circle"></i></span>
                        <select name="employee_id" id="employee_id" class="form-select" required>
                            <option value="">-- Select Employee --</option>
                            <?php foreach ($employees as $emp): ?>
                                <option value="<?= $emp['employee_id'] ?>" <?= ($employee_id == $emp['employee_id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($emp['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Total Amount -->
                <div class="mb-3">
                    <label for="amount" class="form-label fw-semibold">💰 Total Salary</label>
                    <input type="number" name="amount" id="amount" step="0.01" class="form-control" placeholder="Enter total salary amount" value="<?= htmlspecialchars($amount) ?>" required>
                </div>

                <!-- Advanced Paid -->
                <div class="mb-3">
                    <label for="advanced" class="form-label fw-semibold">💵 Advanced Paid</label>
                    <input type="number" name="advanced" id="advanced" step="0.01" class="form-control" placeholder="Enter amount paid in advance" value="<?= htmlspecialchars($advanced) ?>" required>
                </div>

                <!-- Net Amount (read-only) -->
                <div class="mb-3">
                    <label for="net_amount_display" class="form-label fw-semibold">📉 Net Amount</label>
                    <input type="text" id="net_amount_display" class="form-control bg-light" readonly>
                </div>

                <hr class="my-4">

                <!-- Pay Date -->
                <div class="mb-3">
                    <label for="pay_date" class="form-label fw-semibold">📅 Pay Date</label>
                    <input type="date" name="pay_date" id="pay_date" class="form-control" value="<?= htmlspecialchars($pay_date) ?>" required>
                </div>

                <!-- Period Month -->
                <div class="mb-3">
                    <label for="period_month" class="form-label fw-semibold">🗓️ Period (Month)</label>
                    <input type="text" name="period_month" id="period_month" class="form-control" placeholder="e.g., June 2025" value="<?= htmlspecialchars($period_month) ?>" required>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-check-circle me-1"></i> Save Salary
                    </button>
                    <a href="view_salaries.php" class="btn btn-outline-primary">
                        <i class="bi bi-eye"></i> View Salaries
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JS to auto-calculate Net Amount -->
<script>
    function updateNetAmount() {
        const amount = parseFloat(document.getElementById('amount').value) || 0;
        const advanced = parseFloat(document.getElementById('advanced').value) || 0;
        const netAmount = amount - advanced;
        document.getElementById('net_amount_display').value = netAmount.toFixed(2);
    }

    document.getElementById('amount').addEventListener('input', updateNetAmount);
    document.getElementById('advanced').addEventListener('input', updateNetAmount);
    window.addEventListener('DOMContentLoaded', updateNetAmount);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
