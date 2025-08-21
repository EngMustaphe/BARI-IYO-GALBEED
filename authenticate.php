<?php


session_start();
include 'db.php'; // your DB connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT user_id, full_name, email, password_hash, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($user_id, $full_name, $db_email, $db_hash, $role);
        $stmt->fetch();

        if (password_verify($password, $db_hash)) {
            $_SESSION['user_id'] = $user_id;
            $_SESSION['full_name'] = $full_name;
            $_SESSION['email'] = $db_email;
            $_SESSION['role'] = $role;

            // Redirect based on role
            switch ($role) {
                case 'admin':
                    header("Location: dashbroad.php");
                    break;
                case 'driver':
                    header("Location: user_dashboard.php");
                    break;
                case 'employee':
                     header("Location: user_dashboard.php");
                    break;
                case 'passenger':
                     header("Location: user_dashboard.php");
                    break;
                default:
                    header("Location: login.php?error=Unknown role");
            }
            exit;
        } else {
            header("Location: login.php?error=Incorrect password");
            exit;
        }
    } else {
        header("Location: login.php?error=User not found");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}
?>
