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

 include 'db.php'; ?>


<!DOCTYPE html>
<html>
<head>
  <title>Add Finance Record</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
  <h2 class="mb-4">Add Financial Entry</h2>
  <form method="POST" action="">
    <div class="mb-3">
      <label>Date</label>
      <input type="date" name="date" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Income</label>
      <input type="number" step="0.01" name="income" class="form-control">
    </div>
    <div class="mb-3">
      <label>Expense</label>
      <input type="number" step="0.01" name="expense" class="form-control">
    </div>
    <div class="mb-3">
      <label>Loan</label>
      <input type="number" step="0.01" name="loan" class="form-control">
    </div>
    <div class="mb-3">
      <label>Description</label>
      <textarea name="description" class="form-control"></textarea>
    </div>
    <button type="submit" name="submit" class="btn btn-primary">Save</button>
  </form>

  <?php
  if (isset($_POST['submit'])) {
      $date = $_POST['date'];
      $income = $_POST['income'] ?? 0;
      $expense = $_POST['expense'] ?? 0;
      $loan = $_POST['loan'] ?? 0;
      $desc = $_POST['description'];

      $stmt = $conn->prepare("INSERT INTO finance (date, income, expense, loan, description) VALUES (?, ?, ?, ?, ?)");
      $stmt->bind_param("sddds", $date, $income, $expense, $loan, $desc);
      $stmt->execute();
      echo "<div class='alert alert-success mt-3'>Saved successfully.</div>";
  }
  ?>
</body>
</html>
