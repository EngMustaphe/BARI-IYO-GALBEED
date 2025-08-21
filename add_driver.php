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

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include the database connection file.
// Ensure 'db.php' is correctly configured with your database credentials.
include 'db.php';

// --- PHP Logic for POST Request (Form Submission) ---
// This block executes when the form is submitted via AJAX (POST request).
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Set the Content-Type header to application/json.
    // This tells the client-side JavaScript that the response will be in JSON format.
    header('Content-Type: application/json');

    // Retrieve and sanitize form input data.
    // trim(): Removes whitespace from the beginning and end of a string.
    // isset(): Checks if a variable is set (to prevent "undefined index" notices).
    $driver_id = isset($_POST['driver_id']) ? trim($_POST['driver_id']) : '';
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $license_number = isset($_POST['license_number']) ? trim($_POST['license_number']) : '';
    $hire_date = isset($_POST['hire_date']) ? trim($_POST['hire_date']) : NULL; // Can be NULL if not provided

    // --- Server-side Input Validation ---
    // Perform basic validation to ensure all required fields have valid data.
    if (empty($driver_id) || empty($name) || empty($license_number)) {
        echo json_encode(["status" => "error", "message" => "Please fill in all required fields: Driver ID, Name, and License Number."]);
        $conn->close(); // Close connection before exiting
        exit; // Stop script execution if validation fails
    }

    // --- Prepare SQL INSERT Statement using Prepared Statements ---
    // Prepared statements are crucial for preventing SQL injection attacks.
    // The '?' characters are placeholders for the values to be inserted.
    $stmt = $conn->prepare("INSERT INTO drivers (driver_id, name, license_number, hire_date) VALUES (?, ?, ?, ?)");

    // Check if the statement preparation failed.
    if ($stmt === false) {
        echo json_encode(["status" => "error", "message" => "Failed to prepare SQL statement: " . $conn->error]);
        $conn->close(); // Close connection before exiting
        exit;
    }

    // Bind parameters to the prepared statement.
    // The type string "ssss" defines the data types of the parameters in order:
    // s: string (driver_id, name, license_number, hire_date)
    // All are 's' because even DATE is passed as a string from HTML input.
    $stmt->bind_param("ssss", $driver_id, $name, $license_number, $hire_date);

    // Execute the prepared statement.
    if ($stmt->execute()) {
        // If execution is successful, send a success JSON response.
        echo json_encode(["status" => "success", "message" => "Driver record added successfully."]);
    } else {
        // If execution fails, send an error JSON response with the MySQLi error.
        // This will help you debug database-specific errors (e.g., duplicate license number).
        echo json_encode(["status" => "error", "message" => "Database insert failed: " . $stmt->error]);
    }

    // Close the statement and the database connection.
    $stmt->close();
    $conn->close();
    exit; // Stop further script execution.
}

// For GET requests (initial page load), the script continues to render the HTML form below.
// The database connection is closed here for GET requests, as it's not needed for the HTML rendering.
if ($conn) {
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Driver</title>
    <!-- Bootstrap CSS for styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert2 CSS for beautiful alerts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        body {
            background-color: rgba(106, 17, 203, 0.7); /* Primary Purple */
            font-family: 'Segoe UI', sans-serif; /* Consistent font */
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
        .form-control {
            border-radius: 8px;
            border: 1px solid #ced4da;
            padding: 10px 15px;
        }
        .form-control:focus {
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
        <h2>Add New Driver</h2>
        <form id="addDriverForm" class="card p-4 shadow-sm">
            <div class="mb-3">
                <label for="driver_id" class="form-label">Driver ID</label>
                <input type="text" id="driver_id" name="driver_id" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="license_number" class="form-label">License Number</label>
                <input type="text" id="license_number" name="license_number" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="hire_date" class="form-label">Hire Date</label>
                <input type="date" id="hire_date" name="hire_date" class="form-control">
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">Add Driver</button>
                <a href="view_driver.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 JS for custom alerts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('addDriverForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent default form submission

            const formData = new FormData(this); // Get form data

            fetch('add_driver.php', { // Ensure this URL is correct
                method: 'POST',
                body: formData
            })
            .then(response => {
                // Check if the network response was successful (status code 200-299)
                if (!response.ok) {
                    // If not OK, throw an error with the HTTP status text
                    throw new Error('Network response was not ok: ' + response.statusText);
                }
                // Check if the response content type is JSON
                const contentType = response.headers.get("content-type");
                if (contentType && contentType.includes("application/json")) {
                    return response.json(); // Parse the response body as JSON
                } else {
                    // If the response is not JSON, read it as text and throw a more specific error.
                    return response.text().then(text => {
                        throw new Error('Expected JSON response, but received: ' + text);
                    });
                }
            })
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        // Redirect to view_driver.php after successful submission
                        // (Changed from dashboard.php as view_driver.php seems more relevant)
                        window.location.href = 'view_driver.php'; 
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: data.message,
                        confirmButtonColor: '#dc3545'
                    });
                }
            })
            .catch(error => {
                console.error('Fetch Error:', error); // Log the error to console for debugging
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'There was an issue connecting to the server. Details: ' + error.message,
                    confirmButtonColor: '#dc3545'
                });
            });
        });
    </script>
</body>
</html>
