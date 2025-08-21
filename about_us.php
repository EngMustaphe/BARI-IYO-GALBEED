<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - East and West Travel and Logistics</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <!-- Google Fonts - Poppins for modern typography -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* CSS Variables for consistent theming (matching your dashboard) */
        :root {
            --primary-color: #6A11CB; /* A deep, rich purple */
            --secondary-color: #2575FC; /* A vibrant blue */
            --accent-color: #00CDAC; /* A bright, refreshing turquoise */
            --light-bg: #f816f8ff; /* A subtle light gray for background */
            --dark-text: #34495e; /* Darker text for readability */
            --white: #ffffff;
            --card-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
            color: var(--dark-text);
            line-height: 1.6;
            display: flex;
            flex-direction: column; /* Allow content to stack vertically */
            min-height: 100vh; /* Ensure the page takes full viewport height */
            padding: 0; /* Remove body padding to allow navbar to span full width */
        }

        .navbar {
            /* Updated to use background image */
            background-image: url('http://googleusercontent.com/file_content/3'); /* Path to your uploaded image */
            background-size: cover; /* Cover the entire area of the navbar */
            background-position: center; /* Center the image */
            background-repeat: no-repeat; /* Do not repeat the image */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Added shadow for depth */
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 1rem 0; /* Add vertical padding */
        }

        .navbar-brand {
            color: var(--white) !important; /* Ensure brand text is white */
            font-weight: 700;
            font-size: 1.8rem; /* Slightly larger brand text */
        }

        .navbar-nav .nav-link {
            color: var(--white) !important; /* Ensure nav links are white */
            font-weight: 500;
            margin: 0 10px;
            transition: color 0.3s ease, background-color 0.3s ease;
            border-radius: 8px; /* Rounded corners for nav items */
            padding: 8px 15px;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15); /* Subtle highlight on hover/active */
            color: var(--white) !important;
        }

        .main-content-wrapper {
            flex-grow: 1; /* Allows this wrapper to take up available space */
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px; /* Padding around the content */
        }

        .about-container {
            max-width: 900px; /* Max width for the content */
            width: 100%;
            background-color: var(--white);
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            padding: 40px;
            text-align: center;
            margin: 40px auto; /* Center the container and add vertical margin */
        }

        h1 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 25px;
            font-size: 2.8rem;
        }

        h3 {
            color: var(--accent-color);
            font-weight: 600;
            margin-top: 30px;
            margin-bottom: 15px;
            font-size: 1.8rem;
        }

        p {
            font-size: 1.05rem;
            margin-bottom: 15px;
            color: var(--dark-text);
        }

        .section-divider {
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            margin: 30px auto;
            border-radius: 2px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .about-container {
                padding: 25px;
                margin: 20px auto;
            }
            h1 {
                font-size: 2.2rem;
            }
            h3 {
                font-size: 1.5rem;
            }
            p {
                font-size: 0.95rem;
            }
            .navbar-brand {
                font-size: 1.5rem;
            }
            .navbar-nav .nav-link {
                margin: 5px 0;
                padding: 10px 15px;
                text-align: center;
            }
        }

        @media (max-width: 576px) {
            .about-container {
                padding: 20px;
            }
            h1 {
                font-size: 1.8rem;
            }
            h3 {
                font-size: 1.3rem;
            }
            .navbar-brand {
                font-size: 1.3rem;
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
                    <li class="nav-item"><a class="nav-link" href="#">Language</a></li>
                </ul>
            </div>
        </div>
    </nav>

<div class="main-content-wrapper">
    <div class="about-container">
        <h1>Welcome to East and West Travel and Logistics</h1>
        <div class="section-divider"></div>

        <p>
            East and West Travel and Logistics Company was established in 2013, marking a significant milestone as the first transportation company to be implemented in Somaliland. Founded with the purpose of contributing significantly to the transportation needs of the regions and cities across Somaliland, our company has, over time, evolved into a comprehensive solution addressing all the travel and goods transportation needs and challenges of the society.
        </p>
        <p>
            Beyond pioneering passenger services, East and West Company has strategically expanded its offerings to include a robust suite of logistics services. These encompass cargo handling, parcel delivery, secure warehousing, efficient customs clearing and forwarding, and comprehensive distribution services. This expansion reflects our commitment to being a holistic partner for both individual travelers and businesses requiring reliable movement of goods.
        </p>

        <div class="section-divider"></div>

        <h3>VISION</h3>
        <p>
            To become the first choice for reliable travel and Logistics Services handling in the Horn of Africa.
        </p>

        <div class="section-divider"></div>

        <h3>MISSION</h3>
        <p>
            We provide reliable, safe, comfortable, and on-time passenger travel and logistics services in the Horn of Africa. Our dedicated staff spare no time to exceed client's expectations through excellent customer service.
        </p>
    </div>
</div>

<!-- Bootstrap JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
