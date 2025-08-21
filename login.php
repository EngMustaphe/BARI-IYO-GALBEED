<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Bari Iyo Galbeed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --primary-purple: rgba(106, 17, 203, 0.9);
            --accent-turquoise: rgba(0, 205, 172, 0.9);
            --red-booking: rgba(255, 107, 107, 0.9);
            --yellow-general: rgba(255, 209, 102, 0.9);
            --light-overlay: rgba(255, 255, 255, 0.95);
            --dark-overlay: rgba(0, 0, 0, 0.3);
            --text-dark: #343a40;
            --white: #ffffff;
            --box-shadow-light: rgba(0,0,0,0.1);
            --box-shadow-deep: rgba(0,0,0,0.25);
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            overflow: hidden;
            position: relative;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--text-dark);
        }

        #video-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -2;
            filter: grayscale(20%) brightness(80%);
        }

        .background-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-purple) 0%, rgba(106, 17, 203, 0.7) 30%, rgba(106, 17, 203, 0.4) 70%, rgba(106, 17, 203, 0) 100%);
            z-index: -1;
        }

        .login-box {
            background: var(--light-overlay);
            padding: 45px;
            border-radius: 20px;
            box-shadow: 0 10px 40px var(--box-shadow-deep);
            width: 90%;
            max-width: 450px;
            text-align: center;
            position: relative;
            z-index: 1;
            animation: fadeInScale 0.8s ease-out forwards;
            overflow: hidden;
        }

        .login-box img {
            max-width: 120px;
            margin-bottom: 25px;
            animation: bounceIn 1s ease-out;
        }

        .login-box h2 {
            margin-bottom: 35px;
            font-weight: 700;
            color: var(--primary-purple);
            font-size: 2rem;
            position: relative;
            padding-bottom: 10px;
        }

        .login-box h2::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: 0;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background-color: var(--primary-purple);
            border-radius: 2px;
        }

        .mb-3 label {
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .form-control {
            border: 1px solid #ced4da;
            border-radius: 10px;
            padding: 12px 18px;
            font-size: 1.05rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 0.25rem rgba(106, 17, 203, 0.25);
            outline: none;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
            border-radius: 10px;
            margin-bottom: 25px;
            padding: 15px;
            font-size: 0.95rem;
            animation: shake 0.5s;
        }

        .btn-primary {
            background-color: var(--primary-purple);
            border-color: var(--primary-purple);
            color: var(--white);
            border-radius: 10px;
            font-weight: 600;
            padding: 15px 25px;
            font-size: 1.15rem;
            transition: background-color 0.3s ease, border-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
            box-shadow: 0 5px 15px var(--box-shadow-light);
            position: relative;
            overflow: hidden;
        }

        .btn-primary:hover {
            background-color: rgba(106, 17, 203, 0.8);
            border-color: rgba(106, 17, 203, 0.8);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px var(--box-shadow-deep);
        }

        .btn-forgot {
            margin-top: 15px;
            color: var(--primary-purple);
            text-decoration: none;
            font-weight: 500;
        }

        /* Ripple effect for button */
        .btn-primary:active::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.4);
            width: 100px;
            height: 100px;
            margin-top: -50px;
            margin-left: -50px;
            animation: ripple 0.6s linear;
            opacity: 0;
            pointer-events: none;
        }

        /* Custom Animations */
        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        @keyframes bounceIn {
            0%, 20%, 40%, 60%, 80%, 100% {
                animation-timing-function: cubic-bezier(0.215, 0.61, 0.355, 1);
            }
            0% {
                opacity: 0;
                transform: scale3d(0.3, 0.3, 0.3);
            }
            20% {
                transform: scale3d(1.1, 1.1, 1.1);
            }
            40% {
                transform: scale3d(0.9, 0.9, 0.9);
            }
            60% {
                opacity: 1;
                transform: scale3d(1.03, 1.03, 1.03);
            }
            80% {
                transform: scale3d(0.97, 0.97, 0.97);
            }
            100% {
                opacity: 1;
                transform: scale3d(1, 1, 1);
            }
        }
        @keyframes shake {
            10%, 90% { transform: translate3d(-1px, 0, 0); }
            20%, 80% { transform: translate3d(2px, 0, 0); }
            30%, 50%, 70% { transform: translate3d(-4px, 0, 0); }
            40%, 60% { transform: translate3d(4px, 0, 0); }
        }
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <video autoplay muted loop id="video-background">
        <source src="https://assets.mixkit.co/videos/preview/mixkit-car-traveling-on-a-road-in-nature-1510-large.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="background-overlay"></div>

    <div class="login-box">
        <img src="https://cdn-icons-png.flaticon.com/512/2910/2910791.png" alt="Travel Icon" class="animate__animated animate__bounceIn" />

        <h2>Welcome Back!</h2>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger animate__animated animate__shakeX"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <form method="POST" action="authenticate.php">
            <div class="mb-4 text-start">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="mb-4 text-start">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 mt-3">Login Securely</button>
        </form>
        
        <!-- Forgot Password Link -->
      
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelector('.btn-primary').addEventListener('click', function(e) {
            const button = e.currentTarget;

            const existingRipple = button.querySelector('.ripple');
            if (existingRipple) {
                existingRipple.remove();
            }

            const circle = document.createElement('span');
            const diameter = Math.max(button.clientWidth, button.clientHeight);
            const radius = diameter / 2;

            circle.style.width = circle.style.height = `${diameter}px`;
            circle.style.left = `${e.clientX - (button.getBoundingClientRect().left + radius)}px`;
            circle.style.top = `${e.clientY - (button.getBoundingClientRect().top + radius)}px`;
            circle.classList.add('ripple');

            button.appendChild(circle);
        });
    </script>
</body>
</html>