<?php
session_start(); // Start the session if it's not already started in db.php or an include
// Optional: Add admin authentication if this page should also be admin-only
// if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
//     header("Location: login.php"); // Redirect to login if not authenticated or not admin
//     exit;
// }


// Check for server-side session inactivity
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactive_timeout)) {
    // Last activity was more than 5 minutes ago, destroy session and redirect
    session_unset();     // Unset all session variables
    session_destroy();   // Destroy the session
    // Redirect with a flag to indicate timeout
    header("Location: login.php?timeout=true");
    exit;
}

include 'db.php'; // Ensure this file establishes the $conn MySQLi connection

// Fetch available routes for selection
$sql = "SELECT route_id, origin, destination FROM routes ORDER BY origin, destination";
$result = $conn->query($sql);

// Check for database errors
if (!$result) {
    $error = "Database error: " . $conn->error;
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Route & Time</title>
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
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center; /* Center vertically */
            padding: 2.5rem;
        }
        .form-container {
            background-color: #ffffff;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            padding: 3rem;
            max-width: 600px; /* Max width for the form */
            width: 100%;
        }
        h2 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 2.5rem;
            display: flex;
            align-items: center;
            justify-content: center; /* Center the heading */
            gap: 12px;
            font-size: 2.2rem;
            text-align: center;
        }
        .form-label {
            font-weight: 600;
            color: var(--dark-text);
            margin-bottom: 0.75rem;
            font-size: 1.05rem;
        }
        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #c0c0c0;
            padding: 0.85rem 1.2rem;
            box-shadow: inset 0 2px 5px rgba(0,0,0,0.08);
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.3rem rgba(106, 17, 203, 0.35);
        }
        .btn-primary-gradient {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.85rem 1.8rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
            overflow: hidden;
            width: 100%; /* Make button full width */
            margin-top: 1.5rem; /* Space above button */
        }
        .btn-primary-gradient:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            filter: brightness(1.1);
        }
        .btn-primary-gradient::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            z-index: -1;
            transition: transform 0.3s ease;
            transform: scaleX(0);
            transform-origin: right;
        }
        .btn-primary-gradient:hover::before {
            transform: scaleX(1);
            transform-origin: left;
        }
        .alert {
            border-radius: 10px;
            padding: 1.2rem 1.8rem;
            font-weight: 500;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }
            .form-container {
                padding: 2rem;
                border-radius: 12px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }
            h2 {
                font-size: 1.8rem;
                margin-bottom: 2rem;
            }
            .form-label {
                font-size: 1rem;
                margin-bottom: 0.5rem;
            }
            .form-control, .form-select {
                padding: 0.75rem 1rem;
                font-size: 0.95rem;
            }
            .btn-primary-gradient {
                padding: 0.75rem 1.5rem;
                font-size: 1rem;
            }
            .alert {
                padding: 1rem 1.2rem;
                font-size: 0.9rem;
            }
            .alert i {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container form-container">
        <h2><i class="bi bi-geo-alt-fill"></i> Select Your Route</h2>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="add_booking.php" method="POST">
            <div class="mb-4">
                <label for="route_id" class="form-label">Choose a Route</label>
                <select name="route_id" id="route_id" class="form-select" required>
                    <option value="">-- Select a route --</option>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($row['route_id']) ?>">
                                <?= htmlspecialchars($row['origin'] . ' to ' . $row['destination']) ?>
                            </option>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <option value="" disabled>No routes available</option>
                    <?php endif; ?>
                </select>
            </div>
            <div class="mb-4">
                <label for="departure_date" class="form-label">Departure Date</label>
                <input type="date" name="departure_date" id="departure_date" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary-gradient">
                <i class="bi bi-arrow-right-circle me-2"></i> Continue to Seat Selection
            </button>
        </form>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
