<?php

session_start();
// Ensure only authenticated admins can access the dashboard.
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); // Redirect to login if not authenticated or not admin
    exit;
}

include 'db.php'; // Ensure this file connects to your MySQL DB

// --- Finance Records Query ---
$search = $_GET['search'] ?? '';    // Get search term for description
$date = $_GET['date'] ?? '';        // Get date for filtering

$query = "SELECT * FROM finance WHERE 1"; // Base query for finance records
$params = []; // Array to hold parameters for prepared statement
$types = "";  // String to hold parameter types for prepared statement

// Add search filter if provided
if ($search) {
    $query .= " AND description LIKE ?";
    $params[] = "%" . $search . "%";
    $types .= "s"; // 's' for string
}

// Add date filter if provided
if ($date) {
    $query .= " AND date = ?";
    $params[] = $date;
    $types .= "s"; // 's' for string (date is treated as string for binding)
}

$query .= " ORDER BY date DESC"; // Order by date, newest first

$stmt = $conn->prepare($query); // Prepare the statement

// Bind parameters if any filters are applied
if ($params) {
    // Using call_user_func_array to bind parameters dynamically
    // array_merge is used because bind_param requires parameters to be passed by reference
    call_user_func_array([$stmt, 'bind_param'], array_merge([$types], $params));
}
$stmt->execute(); // Execute the prepared statement
$result = $stmt->get_result(); // Get the result set

// --- Calculate Totals ---

// --- CODE FOR TOTAL INCOME ---
$total_income = 0.00;
try {
    // Get total passenger income from the 'passengers' table
    $passenger_income_query = "SELECT SUM(payment_amount) AS total_passenger_income FROM passengers";
    $passenger_income_result = $conn->query($passenger_income_query);
    $total_passenger_income = 0.00;
    if ($passenger_income_result && $passenger_income_result->num_rows > 0) {
        $data = $passenger_income_result->fetch_assoc();
        $total_passenger_income = $data['total_passenger_income'] !== null ? (float)$data['total_passenger_income'] : 0.00;
    }

    // Get total cargo income from the 'cargo' table
    $cargo_income_query = "SELECT SUM(price) AS total_cargo_income FROM cargo";
    $cargo_income_result = $conn->query($cargo_income_query);
    $total_cargo_income = 0.00;
    if ($cargo_income_result && $cargo_income_result->num_rows > 0) {
        $data = $cargo_income_result->fetch_assoc();
        $total_cargo_income = $data['total_cargo_income'] !== null ? (float)$data['total_cargo_income'] : 0.00;
    }

    // Convert total income to Shillings (adjust conversion_rate as per your currency logic)
    $conversion_rate = 1; // Assuming your DB values are already in Shillings or this is the final currency.
                          // If 1 USD = 100 Shillings, and DB is USD, keep $conversion_rate = 100;
    $total_income = ($total_passenger_income + $total_cargo_income) * $conversion_rate;

} catch (Exception $e) {
    error_log("Error fetching total income: " . $e->getMessage());
    $total_income = 0.00; // Default to 0 on error
}
// --- END CODE FOR TOTAL INCOME ---


// Total expense from finance table
$finance_expense = $conn->query("SELECT SUM(expense) AS total FROM finance")->fetch_assoc()['total'] ?? 0;

// Total expense from salaries table
$salaries_expense = $conn->query("SELECT SUM(amount) AS total FROM salaries")->fetch_assoc()['total'] ?? 0;

// Combine both expenses for the grand total expense
$total_expense = $finance_expense + $salaries_expense;

// Total loan from finance table
$total_loan = $conn->query("SELECT SUM(loan) AS total FROM finance")->fetch_assoc()['total'] ?? 0;

// Calculate net saving
$saving = $total_income - $total_expense;

// --- Query for Salaries Records (for the separate table display) ---
$salaries_query = "SELECT salary_id, employee_id, amount, advanced, net_amoun, pay_date, period_month FROM salaries ORDER BY pay_date DESC";
$salaries_result = $conn->query($salaries_query);

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Finance Report</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <!-- Google Fonts - Poppins for modern typography -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <style>
    /* Custom CSS Variables for consistent theming */
    :root {
        --primary-color: #6A11CB; /* A deep, rich purple */
        --secondary-color: #2575FC; /* A vibrant blue */
        --accent-color: #00CDAC; /* A bright, refreshing turquoise */
        --light-bg: #F0F2F5; /* A subtle light gray for background */
        --dark-text: #34495e; /* Darker text for readability */
        --light-text: #ECF0F1; /* Light text for dark backgrounds */
        --card-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        --hover-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        --finance-green: #28a745; /* Bootstrap success green */
        --finance-red: #dc3545;   /* Bootstrap danger red */
        --finance-orange: #ffc107; /* Bootstrap warning orange */
        --finance-blue: #17a2b8;  /* Bootstrap info blue */
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--light-bg);
      color: var(--dark-text);
      display: flex; /* Use flexbox for main layout */
      min-height: 100vh; /* Ensure body takes full viewport height */
    }

    /* Sidebar Styling (assuming this page is part of a larger admin panel with a sidebar) */
    .sidebar {
      width: 250px;
      background: linear-gradient(to bottom, var(--primary-color), var(--secondary-color));
      min-height: 100vh;
      position: sticky;
      top: 0;
      left: 0;
      box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
      transition: width 0.3s ease;
      padding: 0;
    }
    .sidebar .nav-link {
      color: var(--light-text);
      padding: 15px 20px;
      transition: background-color 0.3s ease, color 0.3s ease;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .sidebar .nav-link:hover {
      background-color: rgba(255, 255, 255, 0.15);
      color: var(--white);
    }
    .sidebar .nav-link.active {
      background-color: var(--accent-color); /* Active link color */
      color: var(--white);
    }
    .sidebar .nav-link i {
      margin-right: 10px;
    }
    .sidebar h5 {
      padding: 20px 0;
      margin-bottom: 0;
      font-weight: 600;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      text-align: center;
      color: var(--white);
    }

    /* Main Content Styling */
    .main-content {
      flex-grow: 1;
      padding: 30px;
      background-color: #ffffff;
      border-radius: 8px;
      margin: 20px; /* Margin around the main content box */
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    /* Card Styling (General) */
    .card {
      transition: all 0.3s ease-in-out;
      border-radius: 10px;
      box-shadow: var(--card-shadow);
      border: none;
      overflow: hidden;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: var(--hover-shadow);
    }
    .card-body h6 {
      font-size: 0.9rem;
      opacity: 0.9;
      margin-bottom: 5px;
    }
    .card-body h4 {
      font-size: 1.8rem;
      font-weight: 700;
    }
    /* Specific card colors */
    .card.bg-success { background-color: var(--finance-green) !important; }
    .card.bg-danger { background-color: var(--finance-red) !important; }
    .card.bg-warning { background-color: var(--finance-orange) !important; }
    .card.bg-info { background-color: var(--finance-blue) !important; }


    /* Form and Button Styling */
    .form-control {
      border-radius: 5px;
      border: 1px solid #ced4da;
    }
    .form-control:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.25rem rgba(106, 17, 203, 0.25);
    }
    .btn-success { background-color: var(--finance-green); border-color: var(--finance-green); }
    .btn-success:hover { background-color: #218838; border-color: #1e7e34; }
    .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
    .btn-primary:hover { background-color: #5a0e9e; border-color: #5a0e9e; }
    .btn-dark { background-color: var(--dark-text); border-color: var(--dark-text); }
    .btn-dark:hover { background-color: #23272b; border-color: #1d2124; }
    .btn-secondary { background-color: #6c757d; border-color: #6c757d; }
    .btn-secondary:hover { background-color: #5a6268; border-color: #545b62; }
    .btn-danger { background-color: var(--red-booking); border-color: var(--red-booking); }
    .btn-danger:hover { background-color: rgba(200, 80, 80, 0.7); border-color: rgba(200, 80, 80, 0.7); }

    /* Table Styling */
    .table-responsive {
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }
    .table thead.table-dark {
      background-color: var(--primary-color); /* Dark header for tables */
      color: var(--white);
    }
    .table-striped tbody tr:nth-of-type(odd) {
      background-color: rgba(0, 0, 0, 0.03);
    }
    .table-bordered th, .table-bordered td {
      border: 1px solid rgba(0, 0, 0, 0.08);
      vertical-align: middle;
    }
    h4 {
        color: var(--primary-color);
        font-weight: 600;
        margin-top: 1.5rem;
    }

    /* Print Styles */
    @media print {
      /* Request landscape orientation for printing */
      @page {
        size: landscape;
      }

      .no-print { display: none !important; }
      body {
        background-color: #fff;
        margin: 0;
        padding: 0;
        display: block; /* Remove flex for print */
      }
      .main-content {
        padding: 0 !important;
        margin: 0 !important;
        box-shadow: none !important;
        border-radius: 0 !important;
      }
      h2 { text-align: center; margin-bottom: 20px; color: #333; }
      table { width: 100%; border-collapse: collapse; margin-top: 20px; }
      table, th, td { border: 1px solid #dee2e6; padding: 8px; }
      thead {
        background-color: #e9ecef !important;
        color: #495057 !important;
        -webkit-print-color-adjust: exact;
        color-adjust: exact;
      }
      tbody tr:nth-of-type(odd) {
        background-color: #f8f9fa !important;
        -webkit-print-color-adjust: exact;
        color-adjust: exact;
      }
    }
  </style>
</head>
<body>
<!-- Assuming this page is part of a larger system with a sidebar.
      If not, you can remove the .d-flex and .sidebar divs and adjust .main-content margin. -->
<div class="d-flex">
    <div class="sidebar p-3 no-print">
        <h5 class="text-white text-center mb-4"><i class="bi bi-shield-lock me-2"></i>Admin</h5>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="dashbroad.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="view_driver.php"><i class="bi bi-person-vcard me-2"></i>Drivers</a></li>
            <li class="nav-item"><a class="nav-link" href="routes.php"><i class="bi bi-signpost-2 me-2"></i>Routes</a></li>
            <li class="nav-item"><a class="nav-link" href="view_vehicle.php"><i class="bi bi-truck me-2"></i>Vehicles</a></li>
            <li class="nav-item"><a class="nav-link" href="add_booking.php"><i class="bi bi-journal-check me-2"></i>Bookings</a></li>
            <li class="nav-item"><a class="nav-link" href="view_trip.php"><i class="bi bi-calendar-check me-2"></i>Trip</a></li>
            <li class="nav-item"><a class="nav-link" href="view_cargo.php"><i class="bi bi-box-seam me-2"></i>Cargo</a></li>
            <li class="nav-item"><a class="nav-link" href="passengers_list.php"><i class="bi bi-people-fill me-2"></i>Passengers</a></li>
            <li class="nav-item"><a class="nav-link active" href="finance_report.php"><i class="bi bi-cash-coin me-2"></i>Finance</a></li>
            <li class="nav-item"><a class="nav-link" href="view_employees.php"><i class="bi bi-person-lines-fill me-2"></i>Employees</a></li>
            <li class="nav-item"><a class="nav-link" href="view_salaries.php"><i class="bi bi-currency-dollar me-2"></i>Salary</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <h2 class="mb-0">📊 Financial Report</h2>
            <div>
                <a href="add_finance.php" class="btn btn-success me-2">➕ Add Record</a>
                <button onclick="window.print()" class="btn btn-primary">🖨️ Print</button>
            </div>
        </div>

        <!-- Search Form -->
        <form method="GET" class="row g-3 mb-4 p-3 bg-light rounded shadow-sm no-print">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search description..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-4">
                <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($date) ?>">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-dark">🔍 Search</button>
            </div>
            <div class="col-md-2 d-grid">
                <a href="finance_report.php" class="btn btn-secondary">🔄 Reset</a>
            </div>
        </form>

        <!-- Cards for Financial Summary -->
        <div class="row mb-4 g-3">
            <div class="col-md-3 col-sm-6 mb-2">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h6>Total Income</h6>
                        <h4>Shl <?= number_format($total_income, 2) ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-2">
                <div class="card text-white bg-danger">
                    <div class="card-body">
                        <h6>Total Expense</h6>
                        <h4>Shl <?= number_format($total_expense, 2) ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-2">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <h6>Total Loan</h6>
                        <h4>Shl <?= number_format($total_loan, 2) ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-2">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <h6>Net Saving</h6>
                        <h4>Shl <?= number_format($saving, 2) ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Finance Table -->
        <div class="table-responsive">
            <h4 class="mb-3">Finance Records</h4>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Income</th>
                        <th>Expense</th>
                        <th>Loan</th>
                        <th>Description</th>
                        <th class="no-print">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['date']) ?></td>
                            <td>Shl <?= number_format($row['income'], 2) ?></td>
                            <td>Shl <?= number_format($row['expense'], 2) ?></td>
                            <td>Shl <?= number_format($row['loan'], 2) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td class="no-print">
                                <a href="delete_finance.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this record?')">🗑️</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center text-muted">No finance records found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

       
</div>
</body>
</html>
