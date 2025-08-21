<?php

include 'db.php'; // Make sure this file connects to your MySQL DB

// Get counts from database
$drivers_count = $conn->query("SELECT COUNT(*) AS total FROM drivers")->fetch_assoc()['total'];
$vehicles_count = $conn->query("SELECT COUNT(*) AS total FROM vehicles")->fetch_assoc()['total'];
$bookings_count = $conn->query("SELECT COUNT(*) AS total FROM bookings")->fetch_assoc()['total'];
$cargo_count = $conn->query("SELECT COUNT(*) AS total FROM cargo")->fetch_
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>User Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f1f3f5;
    }

    .sidebar {
      width: 250px;
      min-height: 100vh;
      background-color: #5f14d0ff;
      padding-top: 1rem;
      position: fixed;
      transition: width 0.3s;
    }

    .sidebar .nav-link {
      color: #e0e0e0;
      padding: 15px 20px;
      transition: all 0.3s ease;
    }

    .sidebar .nav-link:hover {
      background-color: #374151;
      color: #ffffff;
      border-radius: 0 20px 20px 0;
    }

    .sidebar h5 {
      font-size: 20px;
      font-weight: bold;
      color: #ffffff;
      text-align: center;
      margin-bottom: 1rem;
    }

    .main-content {
      margin-left: 250px;
      padding: 2rem;
      transition: margin-left 0.3s;
    }

    .navbar {
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .card {
      transition: 0.3s;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(246, 246, 246, 0.1);
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(246, 245, 245, 0.2);
    }

    .card-header {
      background-color: #d414aeff;
      color: white;
      font-weight: bold;
    }

    h2 {
      font-weight: 700;
      color: #1f2937;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #d15e9fff;">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#"><i class="bi bi-speedometer2 me-2"></i>User Panel</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="userDropdown" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle"></i> User
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="#"><i class="bi bi-person-fill me-2"></i>Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Sidebar -->
<div class="sidebar">
  <h5><i class="bi bi-person-check me-2"></i>User</h5>
  <ul class="nav flex-column">
    <li class="nav-item"><a class="nav-link" href="user_dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
    <li class="nav-item"><a class="nav-link" href="passengers_list1.php"><i class="bi bi-journal-check me-2"></i>My Bookings</a></li>
    <li class="nav-item"><a class="nav-link" href="view_cargo2.php"><i class="bi bi-box-seam me-2"></i>My Cargo</a></li>
    <li class="nav-item"><a class="nav-link" href=""><i class="bi bi-calendar-check me-2"></i>novigations</a></li>
    <li class="nav-item"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
  </ul>
</div>

<!-- Main Content -->
<div class="main-content">
  <h2 class="mb-4"><i class="bi bi-speedometer2 me-2"></i>User Dashboard</h2>

  <div class="row g-4">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header">My Bookings</div>
        <div class="card-body">
          <h4 class="fs-3 fw-bold text-primary"><?= $bookings_count ?></h4>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header">My Cargo</div>
        <div class="card-body">
          <h4 class="fs-3 fw-bold text-warning"><?= $cargo_count ?></h4>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>