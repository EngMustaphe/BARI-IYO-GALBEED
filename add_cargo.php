<?php
// add_cargo.php - Handles adding new cargo records to the database


// Check for server-side session inactivity
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactive_timeout)) {
    // Last activity was more than 5 minutes ago, destroy session and redirect
    session_unset();     // Unset all session variables
    session_destroy();   // Destroy the session
    // Redirect with a flag to indicate timeout
    header("Location: login.php?timeout=true");
    exit;
}

// Enable detailed error reporting for development.
// IMPORTANT: Disable or restrict this in a production environment for security.
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include the database connection file.
// Ensure 'db.php' is correctly configured with your database credentials.
include 'db.php';

// --- PHP Logic for Fetching Routes (for dropdowns on page load) ---
// This block executes when the page is accessed via GET request (initial load).
// It fetches all available routes from the 'routes' table to populate the 'From' and 'To' location dropdowns.
$routes_query = "SELECT route_id, origin, destination FROM routes ORDER BY origin, destination";
$routes_result = $conn->query($routes_query);
$routes = []; // Initialize an empty array to store fetched routes.
if ($routes_result && $routes_result->num_rows > 0) {
    while ($row = $routes_result->fetch_assoc()) {
        $routes[] = $row;
    }
}

// --- PHP Logic for Handling POST Request (Form Submission) ---
// This block executes when the form is submitted via AJAX (POST request).
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Set the Content-Type header to application/json.
    // This tells the client-side JavaScript that the response will be in JSON format.
    header('Content-Type: application/json');

    // Retrieve and sanitize form input data.
    // trim(): Removes whitespace from the beginning and end of a string.
    // isset(): Checks if a variable is set (to prevent "undefined index" notices).
    // floatval(): Converts a string to a floating-point number.
    // intval(): Converts a string to an integer.
    $sender_name = isset($_POST['sender_name']) ? trim($_POST['sender_name']) : '';
    $s_phone = isset($_POST['s_phone']) ? trim($_POST['s_phone']) : '';
    $receiver_name = isset($_POST['receiver_name']) ? trim($_POST['receiver_name']) : '';
    $r_phone = isset($_POST['r_phone']) ? trim($_POST['r_phone']) : '';
    $weight_kg = isset($_POST['weight_kg']) ? floatval($_POST['weight_kg']) : 0.0;
    $cargo_type = isset($_POST['cargo_type']) ? trim($_POST['cargo_type']) : '';
    $origin_route_id = isset($_POST['origin_route_id']) ? intval($_POST['origin_route_id']) : 0;
    $destination_route_id = isset($_POST['destination_route_id']) ? intval($_POST['destination_route_id']) : 0;
    $status = isset($_POST['status']) ? trim($_POST['status']) : 'pending'; // Default to 'pending' if not provided
    $pickup_time = isset($_POST['pickup_time']) ? trim($_POST['pickup_time']) : '';
    $delivery_time = isset($_POST['delivery_time']) ? trim($_POST['delivery_time']) : '';

    // --- Server-side Input Validation ---
    // Perform basic validation to ensure all required fields have valid data.
    if (empty($sender_name) || empty($s_phone) || empty($receiver_name) || empty($r_phone) || empty($cargo_type) || empty($pickup_time) || empty($delivery_time) || $weight_kg <= 0 || $origin_route_id <= 0 || $destination_route_id <= 0) {
        echo json_encode(["status" => "error", "message" => "Please fill in all required fields, ensure weight is greater than 0, and select valid 'From' and 'To' locations."]);
        $conn->close(); // Close connection before exiting
        exit; // Stop script execution if validation fails
    }

    // Calculate the cargo price based on weight.
    $price_per_kg = 2.00; // Price per kg (e.g., 2 Shillings per kg)
    $price = $weight_kg * $price_per_kg;

    // --- Prepare SQL INSERT Statement using Prepared Statements ---
    // Prepared statements are crucial for preventing SQL injection attacks.
    // The '?' characters are placeholders for the values to be inserted.
    $stmt = $conn->prepare("INSERT INTO cargo (Sender_Name, S_phone, receiver_name, R_phone, weight_kg, cargo_type, origin_route_id, destination_route_id, price, status, pickup_time, delivery_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    // Check if the statement preparation failed.
    if ($stmt === false) {
        echo json_encode(["status" => "error", "message" => "Failed to prepare SQL statement: " . $conn->error]);
        $conn->close(); // Close connection before exiting
        exit;
    }

    // Bind parameters to the prepared statement.
    // The type string "ssssdsiissss" defines the data types of the parameters in order:
    // s: string (Sender_Name, S_phone, receiver_name, R_phone, cargo_type, status, pickup_time, delivery_time)
    // d: double/float (weight_kg, price)
    // i: integer (origin_route_id, destination_route_id)
    $stmt->bind_param("ssssdsiissss", $sender_name, $s_phone, $receiver_name, $r_phone, $weight_kg, $cargo_type, $origin_route_id, $destination_route_id, $price, $status, $pickup_time, $delivery_time);

    // Execute the prepared statement.
    if ($stmt->execute()) {
        // Get the ID of the newly inserted row
        $new_cargo_id = $conn->insert_id;
        // If execution is successful, send a success JSON response including the new ID.
        echo json_encode(["status" => "success", "message" => "Cargo record added successfully!", "cargo_id" => $new_cargo_id]);
    } else {
        // If execution fails, send an error JSON response with the MySQLi error.
        echo json_encode(["status" => "error", "message" => "Database insert failed: " . $stmt->error]);
    }

    // Close the statement and the database connection.
    $stmt->close();
    $conn->close();
    exit; // Stop further script execution.
}

// For GET requests (initial page load), the script continues to render the HTML form below.
// The database connection is closed here for GET requests after fetching routes.
// This prevents "Commands out of sync" errors if you perform more DB operations later on the same page.
if ($conn) {
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Cargo</title>
    <!-- Bootstrap CSS for styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert2 CSS for beautiful alerts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Google Fonts - Poppins for modern typography -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* CSS Variables for consistent theming */
        :root {
            --primary-purple: rgba(106, 17, 203, 0.7);
            --accent-turquoise: rgba(0, 205, 172, 0.7);
            --orange-cargo: rgba(255, 209, 102, 0.7);
            --green-success: rgba(76, 175, 80, 0.7);
            --light-bg: #f0f2f5;
            --dark-text: #34495e;
            --white: #ffffff;
            --card-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--orange-cargo); /* Background color for the entire page */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh; /* Ensures content takes at least full viewport height */
            padding: 20px; /* Padding around the content */
        }
        .container {
            max-width: 800px; /* Max width for the form container */
            width: 100%; /* Ensures it's responsive */
        }
        .card {
            border: none;
            border-radius: 15px; /* Rounded corners for the card */
            box-shadow: var(--card-shadow); /* Soft shadow for depth */
            background-color: var(--white); /* White background for the card */
            padding: 30px; /* Padding inside the card */
        }
        h2 {
            color: var(--primary-purple); /* Heading color */
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }
        .form-label {
            font-weight: 600; /* Bolder labels */
            color: var(--dark-text);
            margin-bottom: 5px;
        }
        .form-control, .form-select {
            border-radius: 8px; /* Rounded form fields */
            border: 1px solid #ced4da;
            padding: 10px 15px;
        }
        .btn-submit {
            background-color: var(--green-success); /* Green button for submission */
            color: var(--white);
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            margin-top: 20px;
            cursor: pointer;
            transition: background-color 0.3s ease; /* Smooth hover effect */
        }
        .btn-submit:hover {
            background-color: rgba(76, 175, 80, 0.9); /* Darker green on hover */
        }
        .btn-secondary {
            background-color: #6c757d; /* Bootstrap secondary default color */
            color: var(--white);
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            margin-top: 10px; /* Space between buttons */
            text-decoration: none; /* Remove underline for anchor button */
            display: inline-block; /* Allows margin and padding to apply correctly */
            transition: background-color 0.3s ease;
        }
        .btn-secondary:hover {
            background-color: #5a6268; /* Darker secondary on hover */
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <h2 class="mb-4">Add New Cargo</h2>
        <!-- The form uses method="post" and its submission is handled by JavaScript fetch API -->
        <form id="addCargoForm" method="post" class="row g-3">
            <div class="col-md-6">
                <label for="sender_name" class="form-label">Sender Name</label>
                <input type="text" id="sender_name" name="sender_name" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="s_phone" class="form-label">Sender Phone</label>
                <input type="text" id="s_phone" name="s_phone" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="receiver_name" class="form-label">Receiver Name</label>
                <input type="text" id="receiver_name" name="receiver_name" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="r_phone" class="form-label">Receiver Phone</label>
                <input type="text" id="r_phone" name="r_phone" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="weight_kg" class="form-label">Weight (kg)</label>
                <input type="number" step="0.01" id="weight_kg" name="weight_kg" class="form-control" required oninput="calculatePrice()">
            </div>
            <div class="col-md-6">
                <label for="cargo_type" class="form-label">Cargo Type</label>
                <input type="text" id="cargo_type" name="cargo_type" class="form-control" required>
            </div>

            <!-- Dropdown for 'From Location' (Origin) -->
            <div class="col-md-6">
                <label for="origin_route_id" class="form-label">From Location</label>
                <select id="origin_route_id" name="origin_route_id" class="form-select" required>
                    <option value="">Select Origin</option>
                    <?php foreach ($routes as $route): ?>
                        <option value="<?= htmlspecialchars($route['route_id']) ?>">
                            <?= htmlspecialchars($route['origin']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <!-- Dropdown for 'To Location' (Destination) -->
            <div class="col-md-6">
                <label for="destination_route_id" class="form-label">To Location</label>
                <select id="destination_route_id" name="destination_route_id" class="form-select" required>
                    <option value="">Select Destination</option>
                    <?php foreach ($routes as $route): ?>
                        <option value="<?= htmlspecialchars($route['route_id']) ?>">
                            <?= htmlspecialchars($route['destination']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-6">
                <label for="price_display" class="form-label">Price (Shillings)</label>
                <!-- Hidden input to send the calculated price to PHP -->
                <input type="hidden" name="price" id="price_hidden"> 
                <!-- Display-only input for the calculated price -->
                <input type="text" id="price_display" class="form-control price-display" readonly value="0.00 Shillings">
            </div>
            <div class="col-md-6">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select" required>
                    <option value="pending">Pending</option>
                    <option value="shipped">Shipped</option>
                    <option value="delivered">Delivered</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="pickup_time" class="form-label">Pickup Time</label>
                <input type="datetime-local" id="pickup_time" name="pickup_time" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="delivery_time" class="form-label">Delivery Time</label>
                <input type="datetime-local" id="delivery_time" name="delivery_time" class="form-control" required>
            </div>
            <div class="col-12 d-flex flex-column align-items-center">
                <button type="submit" class="btn btn-submit">Add Cargo</button>
           
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 JS for custom alerts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const pricePerKg = 2.00; // Define the price per kg for calculation

    /**
     * Calculates the price based on the entered weight and updates the display.
     */
    function calculatePrice() {
        const weightInput = document.getElementById('weight_kg');
        const priceDisplay = document.getElementById('price_display');
        const priceHidden = document.getElementById('price_hidden');

        // Parse weight as a float, default to 0 if input is not a valid number
        let weight = parseFloat(weightInput.value) || 0; 
        const calculatedPrice = (weight * pricePerKg).toFixed(2); // Calculate and format to 2 decimal places

        priceDisplay.value = calculatedPrice + ' Shillings'; // Update display field
        priceHidden.value = calculatedPrice; // Update hidden field for submission
    }

    // Attach calculatePrice function to run when the DOM is fully loaded,
    // ensuring the price is calculated initially if a default weight is present.
    document.addEventListener('DOMContentLoaded', calculatePrice);

    // Attach an event listener to the form for submission.
    document.getElementById('addCargoForm').addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent the browser's default form submission (which would cause a page reload)

        const formData = new FormData(this); // Create a FormData object from the form, which includes all input values.

        // Use the Fetch API to send the form data asynchronously to the PHP script.
        fetch('add_cargo.php', {
            method: 'POST', // Specify the HTTP method as POST.
            body: formData  // Attach the FormData object as the request body.
        })
        .then(response => {
            // Check if the network response was successful (status code 200-299).
            if (!response.ok) {
                // If not OK, throw an error with the HTTP status text.
                throw new Error('Network response was not ok: ' + response.statusText);
            }
            // Check if the response content type is JSON.
            const contentType = response.headers.get("content-type");
            if (contentType && contentType.includes("application/json")) {
                return response.json(); // Parse the response body as JSON.
            } else {
                // If the response is not JSON, read it as text and throw a more specific error.
                return response.text().then(text => {
                    throw new Error('Expected JSON response, but received: ' + text);
                });
            }
        })
        .then(data => {
            // Handle the JSON data received from the PHP script.
            if (data.status === 'success') {
                // Show a success alert using SweetAlert2.
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    // Include the cargo_id in the message
                    text: data.message + ' New Cargo ID: ' + data.cargo_id,
                    showConfirmButton: false, // No confirmation button
                    timer: 3000 // Alert auto-closes after 3 seconds to allow reading the ID
                }).then(() => {
                    // Reset the form fields after successful submission
                    document.getElementById('addCargoForm').reset();
                    // Re-calculate price to reset the display after form reset
                    calculatePrice(); 
                });
            } else {
                // If the PHP script returned an error status, show an error alert.
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: data.message,
                    confirmButtonColor: '#dc3545' // Custom color for the confirm button
                });
            }
        })
        .catch(error => {
            // Catch any errors that occurred during the fetch operation or in processing the response.
            console.error('Fetch Error:', error); // Log the error to the browser's console for debugging.
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'There was an issue connecting to the server. Please try again. Details: ' + error.message,
                confirmButtonColor: '#dc3545'
            });
        });
    });
</script>
</body>
</html>
