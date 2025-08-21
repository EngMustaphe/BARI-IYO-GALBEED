<?php
// Bilow session-ka halkan. Waa inuu noqdaa khadka ugu horreeya ee koodhkaaga PHP.
session_start();

// U deji ciladaha in la soo bandhigo si aad u aragto haddii ay jirto wax dhibaato ah
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db.php'; 

// Waqtiga aan firfircoonayn ee session-ka (tusaale, 30 daqiiqo = 1800 ilbidhiqsi)
// Waxaad tan ku qeexi kartaa db.php ama meel kale oo config ah
$inactive_timeout = 1800; 

// Hubi in session-ka uu firfircoon yahay iyo inaanay dhicin waqti cayiman
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactive_timeout)) {
    // Waqtigii ugu dambeeyay ee firfircoonida wuxuu ahaa in ka badan wakhtiga la cayimay, session-ka burburi oo dib u jihee
    session_unset();    // Ka saar dhammaan isbeddelada session-ka
    session_destroy();  // Burburi session-ka
    // Dib u jihee adigoo calaamad u ah in waqtigu kaa dhamaaday
    header("Location: login.php?timeout=true");
    exit;
}

// Cusboonaysii waqtigii ugu dambeeyay ee firfircoonida session-ka mar walba oo bogga la booqdo
$_SESSION['last_activity'] = time();

$error = '';
$booked_seats = [];

// Qaado route ID-ga la doortay URL-ka
$selected_route_id = $_GET['route_id'] ?? null;

if (!$selected_route_id || !is_numeric($selected_route_id)) {
    $error = "Invalid route ID.";
    // Haddii route_id uu khalad yahay, waxaa fiican in halkan lagu joojiyo ama lagu wareejiyo
    // tusaale: header("Location: error_page.php?msg=invalid_route"); exit;
}

$route = null;

// Soo qaado faahfaahinta safarka (origin, destination, price) miiska 'routes'
if (empty($error)) { // Kaliya sii wad haddii aysan jirin wax cilad ah
    $stmt_trip = $conn->prepare("SELECT origin, destination, price FROM routes WHERE route_id = ?");
    if ($stmt_trip) {
        $stmt_trip->bind_param('i', $selected_route_id);
        $stmt_trip->execute();
        $result_trip = $stmt_trip->get_result();
        if ($result_trip->num_rows > 0) {
            $route = $result_trip->fetch_assoc();
        } else {
            $error = "Trip details not found for ID: " . htmlspecialchars($selected_route_id);
        }
        $stmt_trip->close();
    } else {
        $error = "Failed to prepare trip details statement: " . $conn->error;
    }
}

// Soo qaado kuraasta la keydiyay gaar ahaan safarkan (route).
if (empty($error)) { // Kaliya sii wad haddii aysan jirin wax cilad ah
    $sold = $conn->prepare("SELECT seat_number FROM bookings WHERE trip_id = ?");
    if ($sold) {
        $sold->bind_param('i', $selected_route_id);
        $sold->execute();
        $res = $sold->get_result();
        while ($row = $res->fetch_assoc()) {
            $booked_seats[] = (int)$row['seat_number'];
        }
        $sold->close();
    } else {
        $error = "Failed to prepare booked seats statement: " . $conn->error;
    }
}

// Maaree gudbinta foomka booking-ka
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_booking'])) {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $seat      = (int)($_POST['seat_number'] ?? 0);

    // Qaado qiimaha faahfaahinta safarka, haddii ay jirto.
    $booking_price = $route['price'] ?? 0.00;

    // Hubin aasaasi ah
    if (!$full_name || !$email || !$phone || !$seat) {
        $error = "All fields are required and you must select a seat.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($seat <= 0 || $seat > 28) {
        $error = "Invalid seat number selected.";
    } elseif ($booking_price <= 0) {
        $error = "Could not retrieve trip price. Please try again or select a valid trip.";
    } else {
        // Bilow transaction si loo xaqiijiyo isku duubnaanta (atomicity)
        $conn->begin_transaction();
        try {
            // Hubi haddii kursiga horey loo keydiyay safarkan gaarka ah
            // FOR UPDATE waxay qufulaysaa safkan si looga hortago laba qof oo isku mar wax keydiya
            $chk = $conn->prepare("SELECT 1 FROM bookings WHERE trip_id = ? AND seat_number = ? FOR UPDATE");
            $chk->bind_param('ii', $selected_route_id, $seat);
            $chk->execute();
            if ($chk->get_result()->num_rows) {
                throw new Exception("That seat is already booked for this trip. Please choose another.");
            }
            $chk->close();

            // Geli faahfaahinta booking-ka miiska 'bookings'
            $status = 'pending';
            $bkg = $conn->prepare("INSERT INTO bookings (full_name, phone_number, email, payment_amount, trip_id, seat_number, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if (!$bkg) {
                throw new Exception("Failed to prepare booking statement: " . $conn->error);
            }
            $bkg->bind_param('sssdiss', $full_name, $phone, $email, $booking_price, $selected_route_id, $seat, $status);
            $bkg->execute();
            if ($bkg->errno) { // Hubi haddii ay jirto cilad fulin ah
                throw new Exception("Booking insertion failed: " . $bkg->error);
            }
            $booking_id = $bkg->insert_id; // Qaado ID-ga booking-ka cusub ee la geliyay
            $bkg->close();

            $conn->commit(); // Xaqiiji transaction-ka haddii dhammaan hawlaha ay guuleystaan

            // Ku kaydi faahfaahinta booking-ka session-ka si loogu isticmaalo bogga lacag bixinta
            $_SESSION['booking'] = [
                'booking_id' => $booking_id,
                'passenger_name' => $full_name,
                'trip_id' => $selected_route_id,
                'seat' => $seat,
                'price' => $booking_price
            ];

            // Dib u jihee bogga lacag bixinta
            header("Location: payment.php");
            exit; // Aad muhiim u ah in lagu joojiyo koodhka halkan ka dib dib u jiheynta
        } catch (Exception $e) {
            $conn->rollback(); // Dib u celi transaction-ka haddii ay dhacdo cilad kasta
            $error = $e->getMessage(); // Soo bandhig fariinta ciladda
        }
    }
}

// Qeex qaabka kuraasta ee lagu soo bandhigayo
$seatLayout = [
    [ 1,  2, 'driver',  5 ],
    [ 3,  4, 'door',  null ],
    [ 6,  7,  28,  10 ],
    [ 8,  9,  27,  13 ],
    [11, 12,  26,  16 ],
    [14, 15,  25,  19 ],
    [17, 18,  24,  23 ],
    [20, 21,  22,  null ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Seat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Poppins', sans-serif;
            color: #333;
        }
        .container {
            padding-top: 50px;
            padding-bottom: 50px;
        }
        .booking-form {
            max-width: 750px;
            margin: auto;
            background: #ffffff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
            animation: fadeIn 0.8s ease-out;
        }
        .form-header {
            margin-bottom: 30px;
            text-align: center;
        }
        .form-header h3 {
            color: #0d6efd; /* Primary blue for main title */
            font-weight: 700;
            margin-bottom: 10px;
        }
        .form-header p {
            color: #666;
            font-size: 1.05rem;
        }

        /* Seat Map Styling */
        .seat-map-container {
            background-color: #e9ecef;
            border-radius: 12px;
            padding: 25px 15px;
            margin-bottom: 30px;
            box-shadow: inset 0 2px 8px rgba(0,0,0,0.05);
        }
        .seat-map {
            display: grid;
            grid-template-columns: repeat(4, minmax(50px, 1fr));
            gap: 12px;
            justify-content: center;
            max-width: 300px;
            margin: auto;
        }
        .seat {
            width: 100%;
            padding-top: 100%; /* Makes seats square */
            position: relative;
            border-radius: 12px;
            text-align: center;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .seat span {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .seat.available {
            background-color: #28a745;
            color: white;
            box-shadow: 0 4px 8px rgba(40, 167, 69, 0.2);
        }
        .seat.available:hover {
            background-color: #218838;
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(40, 167, 69, 0.3);
        }
        .seat.sold {
            background-color: #6c757d;
            color: white;
            cursor: not-allowed;
            opacity: 0.8;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .seat.selected {
            background-color: #0d6efd;
            color: white;
            transform: scale(1.08);
            box-shadow: 0 6px 15px rgba(13, 110, 253, 0.4);
            border: 2px solid #0056b3;
        }
        .driver, .door, .spacer {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: transparent;
            color: #6c757d;
            font-size: 1rem;
        }
        .door { border: 2px dashed #adb5bd; border-radius: 12px; }
        .driver i { font-size: 32px; color: #495057; }
        .spacer { height: 56px; }

        /* Form Inputs */
        .form-label {
            font-weight: 500;
            color: #343a40;
            margin-bottom: 8px;
        }
        .form-control {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #ced4da;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13,110,253,.25);
        }
        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
            border-radius: 10px;
            font-weight: 600;
            padding: 12px 25px;
            transition: background-color 0.3s, border-color 0.3s, transform 0.2s;
        }
        .btn-primary:hover {
            background-color: #0a58ca;
            border-color: #0a58ca;
            transform: translateY(-2px);
        }
        .alert {
            border-radius: 10px;
            font-weight: 500;
            margin-bottom: 20px;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive Adjustments */
        @media (max-width: 576px) {
            .booking-form {
                padding: 20px;
            }
            .seat-map {
                grid-template-columns: repeat(4, minmax(40px, 1fr));
                gap: 8px;
            }
            .seat, .driver, .door, .spacer {
                height: 48px;
            }
            .seat span {
                font-size: 13px;
            }
            .driver i {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="booking-form">
        <div class="form-header">
            <h3>Choose Your Seat for a Comfortable Journey!</h3>
            <?php if ($route): ?>
                <p>
                    <i class="bi bi-geo-alt-fill"></i> From <span class="fw-bold text-primary"><?= htmlspecialchars($route['origin']) ?></span>
                    to <span class="fw-bold text-primary"><?= htmlspecialchars($route['destination']) ?></span>
                    <br>
                    Price: <span class="fw-bold text-success">SH<?= number_format($route['price'], 2) ?></span>
                </p>
            <?php else: ?>
                <p class="text-danger">Trip details not found.</p>
            <?php endif; ?>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" id="bookingForm">
            <input type="hidden" name="trip_id" value="<?= htmlspecialchars($selected_route_id) ?>">
            <div class="mb-4">
                <label class="form-label d-block text-center mb-3">Select Your Preferred Seat Below:</label>
                <div class="seat-map-container">
                    <div class="seat-map">
                        <?php foreach ($seatLayout as $row): ?>
                            <?php foreach ($row as $cell): ?>
                                <?php if (is_int($cell)):
                                    $isSold = in_array($cell, $booked_seats, true);
                                    $cls = $isSold ? 'sold' : 'available'; ?>
                                    <div class="seat <?= $cls ?>" data-seat="<?= $cell ?>"><span><?= $cell ?></span></div>
                                <?php elseif ($cell === 'driver'): ?>
                                    <div class="driver"><i class="bi bi-steering-wheel"></i></div>
                                <?php elseif ($cell === 'door'): ?>
                                    <div class="door"></div>
                                <?php else: ?>
                                    <div class="spacer"></div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                <input type="hidden" name="seat_number" id="seatInput" required>
            </div>

            <div id="formSection" style="display: none;" class="animate__animated animate__fadeInUp">
                <h4 class="mb-3 text-center text-secondary">Passenger Information</h4>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="fullName" class="form-label">Full Name</label>
                        <input type="text" name="full_name" id="fullName" class="form-control" required placeholder="Enter your full name">
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" name="phone" id="phone" class="form-control" required placeholder="e.g., +252634567890">
                    </div>
                </div>
                <div class="mb-4">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control" required placeholder="Enter your email address">
                </div>
                
                <button type="submit" name="submit_booking" class="btn btn-primary w-100">Confirm Booking</button>
                
            </div>
            
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const seats = document.querySelectorAll('.seat.available');
    const seatInput = document.getElementById('seatInput');
    const formSection = document.getElementById('formSection');

    seats.forEach(seat => {
        seat.addEventListener('click', () => {
            // Ka saar 'selected' class-ka dhammaan kuraasta kale
            seats.forEach(s => s.classList.remove('selected'));
            // Ku dar 'selected' class-ka kursiga la riixay
            seat.classList.add('selected');
            // Deji qiimaha hidden input-ka
            seatInput.value = seat.dataset.seat;
            // Soo bandhig qaybta foomka haddii ay qarsoonayd
            if (formSection.style.display === 'none') {
                formSection.style.display = 'block';
            }
            // U rogo bogga qaybta foomka si loo helo UX wanaagsan
            formSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    // Maaree xaaladda bilowga ah haddii kursi hore loo doortay (tusaale, ka dib refresh)
    if (seatInput.value) {
        const preSelectedSeat = document.querySelector(`.seat[data-seat="${seatInput.value}"]`);
        if (preSelectedSeat && preSelectedSeat.classList.contains('available')) {
            preSelectedSeat.classList.add('selected');
            formSection.style.display = 'block';
        }
    }
});
</script>
</body>
</html>