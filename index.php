<?php
include 'db.php';

$from   = $_POST['from_location'] ?? '';
$to     = $_POST['to_location'] ?? '';
$date   = $_POST['travel_date'] ?? date('Y-m-d');
$time   = $_POST['travel_time'] ?? '';
$error = '';
$results = [];

// Fetch all available routes for the dropdown
$route_query = "SELECT DISTINCT origin, destination FROM routes";
$route_result = $conn->query($route_query);
$routes = [];
if ($route_result) {
    while ($row = $route_result->fetch_assoc()) {
        $routes[] = $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Using prepared statements for better security and efficiency
    $stmt = $conn->prepare("SELECT * FROM routes WHERE origin = ? AND destination = ?");
    if ($stmt) {
        $stmt->bind_param('ss', $from, $to);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res) {
            $results = $res->fetch_all(MYSQLI_ASSOC);
            if (empty($results)) {
                $error = "No routes found for " . htmlspecialchars($from) . " → " . htmlspecialchars($to) . ".";
            }
        } else {
            $error = "DB error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "Failed to prepare statement: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Trip Search - Bari Iyo Galbeed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-lime-green: #7FF000;
            --accent-dark-green: #2E8B57;
            --light-bg: #e9ecef;
            --white: #ffffff;
            --text-dark: #343a40;
            --card-shadow: rgba(0, 0, 0, 0.08);
            --form-shadow: rgba(0, 0, 0, 0.15);
            --error-red: rgba(255, 107, 107, 0.9);
            --warning-yellow: rgba(255, 209, 102, 0.9);
        }

        body {
            background-color: var(--light-bg);
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
        }

        .navbar {
            background-color: var(--accent-dark-green);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--white) !important;
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.03);
        }

        .nav-link {
            color: var(--white) !important;
            font-weight: 500;
            margin-left: 15px;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: var(--primary-lime-green);
            color: var(--text-dark) !important;
        }

        .search-form {
            background: linear-gradient(135deg, var(--white), #f8f9fa);
            border-radius: 15px;
            padding: 35px;
            max-width: 1000px;
            margin: 50px auto;
            box-shadow: 0 8px 30px var(--form-shadow);
            animation: fadeIn 1s ease-out;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .form-select,
        .form-control {
            border: 1px solid #ced4da;
            border-radius: 10px;
            padding: 0.85rem 1rem;
            font-size: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-select:focus,
        .form-control:focus {
            border-color: var(--primary-lime-green);
            box-shadow: 0 0 0 0.25rem rgba(127, 240, 0, 0.25);
        }

        .btn-success {
            background-color: var(--primary-lime-green);
            border-color: var(--primary-lime-green);
            color: var(--text-dark);
            border-radius: 10px;
            font-weight: 600;
            padding: 0.85rem 1.5rem;
            transition: background-color 0.3s ease, border-color 0.3s ease, transform 0.2s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .btn-success:hover {
            background-color: var(--accent-dark-green);
            border-color: var(--accent-dark-green);
            color: var(--white);
            transform: translateY(-2px);
        }

        .results-heading {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 25px;
            text-align: center;
        }

        .text-primary-green {
            color: var(--primary-lime-green) !important;
            font-weight: 700;
        }

        .card {
            border-left: 6px solid var(--accent-dark-green);
            border-radius: 15px;
            box-shadow: 0 5px 20px var(--card-shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            margin-bottom: 25px;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .card-body {
            padding: 25px;
        }

        .card-title {
            color: var(--accent-dark-green);
            font-weight: 700;
            font-size: 1.4rem;
            margin-bottom: 10px;
        }

        .card-text {
            color: #555;
            font-size: 1.05rem;
            margin-bottom: 15px;
        }

        .text-success.fw-bold {
            color: var(--primary-lime-green) !important;
            font-size: 1.2rem;
        }
        
        .alert {
            border-radius: 10px;
            font-size: 1.1rem;
            padding: 1.2rem;
            margin-top: 30px;
            text-align: center;
        }

        .alert-warning {
            background-color: var(--warning-yellow);
            color: #856404;
            border-color: var(--warning-yellow);
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .search-form {
                margin: 30px 15px;
                padding: 25px;
            }

            .results-heading {
                font-size: 1.5rem;
            }

            .card-title {
                font-size: 1.2rem;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">BARI IYO GAL BEED</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="view_cargo1.php">Cargo</a></li>
                    <li class="nav-item"><a class="nav-link" href="about_us.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact_us.php">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="search-form">
        <form method="POST" class="row g-3 align-items-end">
            <div class="col-md-3 col-sm-6">
                <label class="form-label" for="from">Boarding</label>
                <select name="from_location" id="from" class="form-select" required>
                    <option value="" disabled <?= $from == '' ? 'selected' : ''; ?>>Select Boarding</option>
                    <?php foreach ($routes as $route): ?>
                        <option value="<?= htmlspecialchars($route['origin']) ?>" <?= $from === $route['origin'] ? 'selected' : ''; ?>><?= htmlspecialchars($route['origin']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-1 col-sm-12 d-flex justify-content-center">
                <button type="button" class="swap-btn" id="swapBtn" aria-label="Swap locations">&#8646;</button>
            </div>

            <div class="col-md-3 col-sm-6">
                <label class="form-label" for="to">Destination</label>
                <select name="to_location" id="to" class="form-select" required>
                    <option value="" disabled <?= $to == '' ? 'selected' : ''; ?>>Select Destination</option>
                    <?php foreach ($routes as $route): ?>
                        <option value="<?= htmlspecialchars($route['destination']) ?>" <?= $to === $route['destination'] ? 'selected' : ''; ?>><?= htmlspecialchars($route['destination']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2 col-sm-6">
                <label class="form-label" for="travel_date">Date</label>
                <div class="input-group">
                    <span class="input-group-text">📅</span>
                    <input type="date" name="travel_date" id="travel_date" class="form-control" value="<?= htmlspecialchars($date); ?>" required>
                </div>
            </div>

            <div class="col-md-2 col-sm-6">
                <label class="form-label" for="travel_time">Time</label>
                <div class="input-group">
                    <span class="input-group-text">⏰</span>
                    <input type="time" name="travel_time" id="travel_time" class="form-control" value="<?= htmlspecialchars($time); ?>" required>
                </div>
            </div>

            <div class="col-md-1 col-12">
                <button type="submit" class="btn btn-success w-100 mt-md-0 mt-3">Search</button>
            </div>
        </form>
    </div>

    <div class="container mt-5 mb-5">
        <?php if ($error) : ?>
            <div class="alert alert-warning animate__animated animate__fadeInUp"><?= htmlspecialchars($error); ?></div>
        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST') : ?>
            <h5 class="results-heading animate__animated animate__fadeInDown">
                Trips found for <span class="text-primary-green"><?= htmlspecialchars($from) ?></span> → <span class="text-primary-green"><?= htmlspecialchars($to) ?></span> on <span class="text-primary-green"><?= htmlspecialchars($date) ?></span> at <span class="text-primary-green"><?= htmlspecialchars($time) ?></span>
            </h5>
            <?php if (empty($results)) : ?>
                <div class="alert alert-info animate__animated animate__fadeInUp">No trips found for the selected criteria. Please try different options.</div>
            <?php else : ?>
                <?php foreach ($results as $index => $r) : ?>
                    <div class="card animate__animated animate__fadeInUp" style="animation-delay: <?= $index * 0.1 ?>s;">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($r['origin']) ?> → <?= htmlspecialchars($r['destination']) ?></h5>
                            <p class="card-text">
                                Route ID: <span class="fw-bold"><?= htmlspecialchars($r['route_id']) ?></span> |
                                Price: <span class="fw-bold text-success">$<?= number_format($r['price'] ?? 60000) ?> Sh</span>
                            </p>
                            <a href="add_booking.php?route_id=<?= urlencode($r['route_id']) ?>" class="btn btn-primary">View Seats & Book</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <footer class="pt-5 footer">
        <div class="container">
            <div class="row text-center text-md-start">
                <div class="col-md-4 mb-4">
                    <img src="image/image.png" class="footer-logo mb-3" alt="Bari Iyo Galbeed Logo">
                    <p>Bari iyo Galbeed Travel and Logistics Company was established in 2013 and it was the first transportation company to be implemented in Somaliland.</p>
                    <div class="social-icons mt-3">
                        <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Contact Us</h5>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-telephone-fill"></i> 3888</li>
                        <li><i class="bi bi-envelope-fill"></i> info@bariyogalbeed.com</li>
                        <li><i class="bi bi-globe"></i> bariyogalbeed.com</li>
                    </ul>
                </div>
                <div class="col-md-2 mb-4">
                    <h5>Important Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">› Terms & Conditions</a></li>
                        <li><a href="#">› Privacy Policy</a></li>
                        <li><a href="#">› Cancellation Policy</a></li>
                        <li><a href="#">› Refund Policy</a></li>
                    </ul>
                </div>
                <div class="col-md-2 mb-4">
                    <h5>Pay With</h5>
                    <img src="image/zaad.png" alt="Zaad" class="img-fluid" style="width: 70px; margin-bottom: 10px;">
                    <img src="image/dahab.png" alt="eDahab" class="img-fluid" style="width: 70px;">
                </div>
            </div>
            <div class="text-center border-top border-white pt-3 pb-2">
                <small>© <span class="fw-bold text-warning">team 2025</span> - All rights reserved.</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('swapBtn').addEventListener('click', () => {
            const from = document.getElementById('from');
            const to = document.getElementById('to');
            [from.value, to.value] = [to.value, from.value];

            // Manually dispatch change events if necessary for any dependent logic
            from.dispatchEvent(new Event('change'));
            to.dispatchEvent(new Event('change'));
        });
    </script>
</body>

</html>