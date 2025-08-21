<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - East and West Travel and Logistics</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <!-- Bootstrap Icons CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Google Fonts - Poppins for modern typography -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* CSS Variables for consistent theming (matching your dashboard) */
        :root {
            --primary-color: #6A11CB; /* A deep, rich purple */
            --secondary-color: #2575FC; /* A vibrant blue */
            --accent-color: #00CDAC; /* A bright, refreshing turquoise */
            --light-bg: #F0F2F5; /* A subtle light gray for background */
            --dark-text: #34495e; /* Darker text for readability */
            --white: #ffffff;
            --card-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            --green-submit: #8CD600; /* Green color from your image */
            --green-submit-hover: #6BBF00; /* Darker green for hover */
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
            color: var(--dark-text);
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            padding: 0;
        }

        .navbar {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 1rem 0;
        }

        .navbar-brand {
            color: var(--white) !important;
            font-weight: 700;
            font-size: 1.8rem;
        }

        .navbar-nav .nav-link {
            color: var(--white) !important;
            font-weight: 500;
            margin: 0 10px;
            transition: color 0.3s ease, background-color 0.3s ease;
            border-radius: 8px;
            padding: 8px 15px;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: var(--white) !important;
        }

        .contact-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
        }

        .message-card {
            background-color: var(--white);
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            padding: 40px;
            max-width: 700px;
            width: 100%;
            margin-bottom: 40px;
            text-align: center; /* Center the heading */
        }

        .message-card h2 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 30px;
            font-size: 2.2rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--dark-text);
        }

        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #ced4da;
            padding: 10px 15px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(0, 205, 172, 0.25);
        }

        .btn-submit {
            background-color: var(--green-submit);
            color: var(--white);
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 20px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn-submit:hover {
            background-color: var(--green-submit-hover);
            transform: translateY(-2px);
        }

        .contact-info-section {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            max-width: 1000px;
            width: 100%;
        }

        .info-card {
            background-color: var(--green-submit); /* Use the green color for info cards */
            color: var(--white);
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            padding: 30px;
            text-align: center;
            flex: 1 1 calc(33% - 20px); /* Three cards per row, with gap */
            min-width: 280px; /* Minimum width for responsiveness */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }

        .info-card i {
            font-size: 2.5rem;
            margin-bottom: 15px;
            opacity: 0.9;
        }

        .info-card h4 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--white);
        }

        .info-card p {
            font-size: 1.1rem;
            margin-bottom: 0;
            color: var(--white);
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .info-card {
                flex: 1 1 calc(50% - 20px); /* Two cards per row on medium screens */
            }
        }

        @media (max-width: 768px) {
            .message-card {
                padding: 30px;
            }
            .message-card h2 {
                font-size: 1.8rem;
            }
            .info-card {
                flex: 1 1 100%; /* One card per row on small screens */
            }
        }

        @media (max-width: 576px) {
            .message-card {
                padding: 20px;
            }
            .message-card h2 {
                font-size: 1.6rem;
            }
            .navbar-brand {
                font-size: 1.5rem;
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
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="view_cargo1.php">Cargo</a></li>
                    <li class="nav-item"><a class="nav-link" href="about_us.php">About</a></li>
                    <li class="nav-item"><a class="nav-link active" href="contact_us.php">Contact Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Language</a></li>
                </ul>
            </div>
        </div>
    </nav>

<div class="contact-content">
    <div class="message-card">
        <h2>Leave Us A Message</h2>
        <form id="contactForm">
            <div class="mb-3 text-start">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="IBRAHIM,MUSTAFE MAHDI" required>
            </div>
            <div class="mb-3 text-start">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="mustaphemahdi80@gmail.com" required>
            </div>
            <div class="mb-3 text-start">
                <label for="mobile" class="form-label">Mobile</label>
                <div class="input-group">
                    <span class="input-group-text">SO +252</span>
                    <input type="text" class="form-control" id="mobile" name="mobile" placeholder="Mobile" required>
                </div>
            </div>
            <div class="mb-3 text-start">
                <label for="message" class="form-label">Message</label>
                <textarea class="form-control" id="message" name="message" rows="5" placeholder="Message" required></textarea>
            </div>
            <button type="submit" class="btn btn-submit">Submit</button>
        </form>
    </div>

    <div class="contact-info-section">
        <div class="info-card">
            <i class="bi bi-telephone-fill"></i>
            <h4>Phone</h4>
            <p>3888</p>
        </div>
        <div class="info-card">
            <i class="bi bi-envelope-fill"></i>
            <h4>Email</h4>
            <p>info@bariyogalbeed.com</p>
        </div>
        <div class="info-card">
            <i class="bi bi-globe"></i>
            <h4>Website</h4>
            <p>bariyogalbeed.rakaabononline.com</p>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('contactForm').addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent default form submission

        // In a real application, you would send this data to a server-side script
        // using Fetch API or XMLHttpRequest.
        // For this example, we'll just show a success message.

        Swal.fire({
            icon: 'success',
            title: 'Message Sent!',
            text: 'Thank you for your message. We will get back to you soon.',
            showConfirmButton: false,
            timer: 3000
        }).then(() => {
            // Optionally clear the form after successful submission
            document.getElementById('contactForm').reset();
        });
    });
</script>
</body>
</html>
