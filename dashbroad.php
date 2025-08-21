<?php

ini_set('session.gc_maxlifetime', 300); // 5 minutes
ini_set('session.cookie_lifetime', 300); // 5 minutes
session_start();

// Define the inactivity timeout in seconds (5 minutes)
$inactive_timeout = 300;

// Check if user is authenticated and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); // Redirect to login if not authenticated or not admin
    exit;
}

// Check for server-side session inactivity
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactive_timeout)) {
    // Last activity was more than 5 minutes ago, destroy session and redirect
    session_unset();     // Unset all session variables
    session_destroy();   // Destroy the session
    // Redirect with a flag to indicate timeout
    header("Location: login.php?timeout=true");
    exit;
}

// Update last activity time on current page load
$_SESSION['last_activity'] = time();

include 'db.php'; // Ensure this file connects to your MySQL DB

// Get counts from database
$drivers_count = $conn->query("SELECT COUNT(*) AS total FROM drivers")->fetch_assoc()['total'];
$vehicles_count = $conn->query("SELECT COUNT(*) AS total FROM vehicles")->fetch_assoc()['total'];
$bookings_count = $conn->query("SELECT COUNT(*) AS total FROM bookings")->fetch_assoc()['total'];
$cargo_count = $conn->query("SELECT COUNT(*) AS total FROM cargo")->fetch_assoc()['total'];
// Note: $passengers_count is still fetched for potential future use or other reports,
// but the card displaying it directly on the dashboard has been removed.
$passengers_count = $conn->query("SELECT COUNT(*) AS total FROM bookings")->fetch_assoc()['total'];

// --- CODE FOR TOTAL INCOME (Reads from passengers and cargo, converts to Shillings) ---
$total_income = 0.00;
try {
    // Get total passenger income
    $passenger_income_query = "SELECT SUM(payment_amount) AS total_passenger_income FROM passengers";
    $passenger_income_result = $conn->query($passenger_income_query);
    $total_passenger_income = 0.00;
    if ($passenger_income_result && $passenger_income_result->num_rows > 0) {
        $data = $passenger_income_result->fetch_assoc();
        $total_passenger_income = $data['total_passenger_income'] !== null ? (float)$data['total_passenger_income'] : 0.00;
    }

    // Get total cargo income
    $cargo_income_query = "SELECT SUM(price) AS total_cargo_income FROM cargo";
    $cargo_income_result = $conn->query($cargo_income_query);
    $total_cargo_income = 0.00;
    if ($cargo_income_result && $cargo_income_result->num_rows > 0) {
        $data = $cargo_income_result->fetch_assoc();
        $total_cargo_income = $data['total_cargo_income'] !== null ? (float)$data['total_cargo_income'] : 0.00;
    }

    // Convert total income (sum of passenger and cargo) to Shillings
    // If your database values are already in Shillings, set this to 1.
    // If your database values are in USD and you want to display in Shillings (1 USD = 100 Shillings), keep it at 100.
    $conversion_rate = 100; 
    $total_income = ($total_passenger_income + $total_cargo_income) * $conversion_rate;

} catch (Exception $e) {
    error_log("Error fetching total income: " . $e->getMessage());
    $total_income = 0.00; // Default to 0 on error
}
// --- END CODE FOR TOTAL INCOME ---

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <!-- Bootstrap Icons CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <!-- Google Fonts - Poppins for modern typography -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
        --primary-color: #6A11CB;
        --secondary-color: #2575FC;
        --accent-color: #00CDAC;
        --light-bg: #F0F2F5;
        --dark-text: #34495e;
        --light-text: #ECF0F1;
        --card-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        --hover-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }
    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--light-bg);
      color: var(--dark-text);
      display: flex;
      min-height: 100vh;
    }
    .sidebar {
      width: 280px;
      min-height: 100vh;
      background: linear-gradient(to bottom, var(--primary-color), var(--secondary-color));
      padding-top: 1.5rem;
      position: fixed;
      box-shadow: var(--card-shadow);
      display: flex;
      flex-direction: column;
      align-items: center;
      z-index: 1020;
    }
    .sidebar .nav-link {
      color: var(--light-text);
      padding: 12px 25px;
      margin: 5px 0;
      transition: all 0.3s ease;
      border-radius: 8px;
      width: 90%;
      display: flex;
      align-items: center;
      font-size: 1.05rem;
      font-weight: 500;
    }
    .sidebar .nav-link:hover, .sidebar .nav-link.active {
      background: rgba(255, 255, 255, 0.15);
      color: #ffffff;
      transform: translateX(5px);
    }
    .sidebar .nav-link i {
        margin-right: 15px;
        font-size: 1.2rem;
    }
    .sidebar h5 {
      font-size: 24px;
      font-weight: 700;
      color: #ffffff;
      margin-bottom: 2rem;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
    }
    .main-content {
      margin-left: 280px;
      flex-grow: 1;
      padding: 2.5rem;
      transition: margin-left 0.3s ease;
    }
    .navbar {
        background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
        box-shadow: var(--card-shadow);
        z-index: 1000;
        border-radius: 10px;
        margin-bottom: 2.5rem;
    }
    .navbar-brand, .navbar-nav .nav-link {
        color: #ffffff !important;
        font-weight: 600;
    }
    .navbar-brand {
        font-size: 1.6rem;
    }
    .card {
      transition: all 0.4s ease-in-out;
      border-radius: 15px;
      background-color: #ffffff;
      box-shadow: var(--card-shadow);
      border: none;
      overflow: hidden;
    }
    .card:hover {
      transform: translateY(-8px);
      box-shadow: var(--hover-shadow);
    }
    h2 {
      color: var(--primary-color);
      font-weight: 700;
      margin-bottom: 2rem;
    }
    h6 {
      color: rgba(255, 255, 255, 0.9);
      font-weight: 500;
      margin-bottom: 0.5rem;
      font-size: 0.95rem;
    }
    .stat-card {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      padding: 15px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      align-items: flex-start;
      height: 110px;
    }
    .stat-card p {
        font-size: 2.2rem;
        font-weight: 800;
        line-height: 1;
        margin-top: auto;
    }
    .stat-card i {
        font-size: 1.6rem;
        margin-bottom: 5px;
        opacity: 0.8;
    }
    .chart-container {
      margin: 3rem 0;
      padding: 30px;
      background: #ffffff;
      border-radius: 15px;
      box-shadow: var(--card-shadow);
      height: 400px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    /* Responsive adjustments */
    @media (max-width: 991.98px) {
        .sidebar {
            width: 80px;
            align-items: center;
        }
        .sidebar .nav-link {
            width: auto;
            padding: 12px 10px;
            text-align: center;
        }
        .sidebar .nav-link span {
            display: none;
        }
        .sidebar .nav-link i {
            margin-right: 0;
            font-size: 1.5rem;
        }
        .sidebar h5 {
            display: none;
        }
        .main-content {
            margin-left: 80px;
        }
        .navbar-brand {
            font-size: 1.3rem;
        }
    }
    @media (max-width: 767.98px) {
        body {
            flex-direction: column;
        }
        .sidebar {
            width: 100%;
            height: auto;
            position: relative;
            box-shadow: none;
            padding: 1rem 0;
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: center;
        }
        .sidebar .nav-item {
            width: 30%;
            margin: 5px;
        }
        .sidebar .nav-link {
            font-size: 0.9rem;
            padding: 8px 10px;
            flex-direction: column;
        }
        .sidebar .nav-link span {
            display: block;
            font-size: 0.75rem;
        }
        .sidebar .nav-link i {
            margin-bottom: 5px;
            margin-right: 0;
            font-size: 1.2rem;
        }
        .main-content {
            margin-left: 0;
            padding: 1.5rem;
        }
        .chart-container {
            height: 300px;
        }
        .col-6 { /* Ensure cards stack nicely on extra small screens */
            width: 50% !important;
        }
        .col-md-2 { /* Override col-md-2 for small screens */
            width: 50% !important;
        }
    }
  </style>
</head>
<body>

<div class="sidebar">
  <h5 class="text-white text-center mb-4"><i class="bi bi-person-badge me-2"></i>Admin Panel</h5>
  <ul class="nav flex-column">
    <li class="nav-item"><a class="nav-link active" href="dashbroad.php"><i class="bi bi-speedometer2"></i> <span>Dashboard</span></a></li>
    <li class="nav-item"><a class="nav-link" href="view_driver.php"><i class="bi bi-person-vcard"></i> <span>Drivers</span></a></li>
    <li class="nav-item"><a class="nav-link" href="routes.php"><i class="bi bi-signpost-2"></i> <span>Routes</span></a></li>
    <li class="nav-item"><a class="nav-link" href="view_vehicle.php"><i class="bi bi-truck"></i> <span>Vehicles</span></a></li>
    <li class="nav-item"><a class="nav-link" href="add_booking.php"><i class="bi bi-journal-check"></i> <span>Bookings</span></a></li>
    <li class="nav-item"><a class="nav-link" href="view_trip.php"><i class="bi bi-calendar-check"></i> <span>Trips</span></a></li>
    <li class="nav-item"><a class="nav-link" href="view_cargo.php"><i class="bi bi-box-seam"></i> <span>Cargo</span></a></li>
    <li class="nav-item"><a class="nav-link" href="passengers_list.php"><i class="bi bi-people-fill"></i> <span>Passengers</span></a></li>
    <li class="nav-item"><a class="nav-link" href="finance_report.php"><i class="bi bi-cash-coin"></i> <span>Finance</span></a></li>
    <li class="nav-item"><a class="nav-link" href="view_employees.php"><i class="bi bi-person-lines-fill"></i> <span>Employees</span></a></li>
    <li class="nav-item"><a class="nav-link" href="view_salaries.php"><i class="bi bi-currency-dollar"></i> <span>Salaries</span></a></li>
    <li class="nav-item"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> <span>Logout</span></a></li>
  </ul>
</div>

<div class="main-content">
  <nav class="navbar navbar-expand-lg sticky-top">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#">Admin Dashboard</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-person-circle me-2"></i> Admin
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
              <li><a class="dropdown-item" href="#"><i class="bi bi-person-fill me-2"></i>Profile</a></li>
              <li><a class="dropdown-item" href="register.php"><i class="bi bi-person-plus-fill me-2"></i>Create Account</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <h2 class="mb-4"><i class="bi bi-graph-up me-2"></i>Dashboard Overview</h2>
  <hr>

  <div class="row g-4 justify-content-center">
    <div class="col-6 col-md-2">
      <div class="card stat-card shadow-sm">
        <i class="bi bi-person-vcard-fill"></i>
        <h6 class="text-white">Total Drivers</h6>
        <p class="text-white"><?= $drivers_count ?></p>
      </div>
    </div>
    <div class="col-6 col-md-2">
      <div class="card stat-card shadow-sm" style="background: linear-gradient(135deg, var(--accent-color), #00A389);">
        <i class="bi bi-truck-flatbed"></i>
        <h6 class="text-white">Total Vehicles</h6>
        <p class="text-white"><?= $vehicles_count ?></p>
      </div>
    </div>
    <div class="col-6 col-md-2">
      <div class="card stat-card shadow-sm" style="background: linear-gradient(135deg, #FF6B6B, #EE4035);">
        <i class="bi bi-journal-check"></i>
        <h6 class="text-white">Total Bookings</h6>
        <p class="text-white"><?= $bookings_count ?></p>
      </div>
    </div>
    <div class="col-6 col-md-2">
      <div class="card stat-card shadow-sm" style="background: linear-gradient(135deg, #FFD166, #FCA311);">
        <i class="bi bi-box-seam-fill"></i>
        <h6 class="text-white">Total Cargo</h6>
        <p class="text-white"><?= $cargo_count ?></p>
      </div>
    </div>
    <!-- Removed Total Passengers Card as requested -->
    <!-- Removed the div with class="col-6 col-md-2" containing Total Passengers Card -->
    <div class="col-6 col-md-2">
      <div class="card stat-card shadow-sm" style="background: linear-gradient(135deg, #4CAF50, #8BC34A);">
        <i class="bi bi-cash-stack"></i>
        <h6 class="text-white">Total Income</h6>
        <p class="text-white"><?= number_format($total_income, 2) ?></p> <!-- Removed ' Shillings' here -->
      </div>
    </div>
  </div>

  <div class="chart-container my-5">
    <canvas id="dashboardChart"></canvas>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Chart.js configuration
const ctx = document.getElementById('dashboardChart').getContext('2d');
const dashboardChart = new Chart(ctx, {
    type: 'bar',
    data: {
        // Removed 'Passengers' from labels
        labels: ['Drivers', 'Vehicles', 'Bookings', 'Cargo', 'Income'],
        datasets: [{
            label: 'Count / Amount',
            // Removed $passengers_count from data array
            data: [<?= $drivers_count ?>, <?= $vehicles_count ?>, <?= $bookings_count ?>, <?= $cargo_count ?>, <?= $total_income ?>],
            backgroundColor: [
                'rgba(106, 17, 203, 0.7)',
                'rgba(0, 205, 172, 0.7)',
                'rgba(255, 107, 107, 0.7)',
                'rgba(255, 209, 102, 0.7)',
                // Removed rgba(23, 162, 184, 0.7) for Passengers
                'rgba(76, 175, 80, 0.7)'
            ],
            borderColor: [
                '#6A11CB',
                '#00CDAC',
                '#FF6B6B',
                '#FFD166',
                // Removed #17A2B8 for Passengers
                '#4CAF50'
            ],
            borderWidth: 1,
            borderRadius: 5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        if (context.label === 'Income') {
                            // Keep 'Shillings' in tooltip for Income for clarity
                            return context.dataset.label + ': ' + context.raw.toFixed(2) + ' Shillings';
                        }
                        return context.dataset.label + ': ' + context.raw;
                    }
                },
                backgroundColor: 'rgba(0, 0, 0, 0.7)',
                titleColor: '#ffffff',
                bodyColor: '#ffffff',
                borderColor: '#ffffff',
                borderWidth: 1,
                cornerRadius: 5
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                },
                ticks: {
                    color: '#555'
                },
                title: {
                    display: true,
                    text: 'Count / Amount',
                    color: '#555'
                }
            },
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    color: '#555'
                },
                title: {
                    display: true,
                    text: 'Categories',
                    color: '#555'
                }
            }
        }
    }
});

// --- Auto-logout JavaScript ---
const timeoutInMilliseconds = 300000; // 5 minutes (5 * 60 * 1000)
let activityTimer;

function resetTimer() {
    clearTimeout(activityTimer);
    activityTimer = setTimeout(logoutUser, timeoutInMilliseconds);
    // Also send a keep-alive signal to the server
    sendKeepAlive();
}

function logoutUser() {
    // Redirect to logout page which will destroy the session
    window.location.href = 'logout.php?timeout=true';
}

function sendKeepAlive() {
    fetch('keep_alive.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ action: 'keep_alive' })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            console.log('Session kept alive. Server timestamp:', data.timestamp);
        } else {
            console.warn('Keep-alive failed:', data.message);
            // If keep-alive fails, it might mean the server session is already gone
            // In a real app, you might want to force logout here too or show a warning
        }
    })
    .catch(error => {
        console.error('Error sending keep-alive:', error);
    });
}

// Attach event listeners to reset the timer on user activity
document.addEventListener('mousemove', resetTimer);
document.addEventListener('keydown', resetTimer);
document.addEventListener('click', resetTimer);
document.addEventListener('scroll', resetTimer); // Add scroll for more comprehensive activity detection

// Start the timer when the page loads
resetTimer();

// Optionally, send a keep-alive signal periodically (e.g., every 60 seconds)
// This is useful if the user is active but not triggering mousemove/keydown/click
// (e.g., reading content)
setInterval(sendKeepAlive, 60000); // Send keep-alive every 60 seconds

</script>
</body>
</html>
