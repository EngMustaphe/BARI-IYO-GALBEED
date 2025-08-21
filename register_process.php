<?php
include 'db.php'; // database connection



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Validate inputs
    if (empty($full_name) || empty($email) || empty($phone) || empty($password) || empty($role)) {
        header("Location: register.php?error=Please fill in all fields");
        exit;
    }

    // Check if email already exists
    $check_stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_stmt->store_result();
    if ($check_stmt->num_rows > 0) {
        header("Location: register.php?error=Email already in use");
        exit;
    }

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $insert_stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)");
    $insert_stmt->bind_param("sssss", $full_name, $email, $phone, $password_hash, $role);

    if ($insert_stmt->execute()) {
        header("Location: register.php?success=Registration successful. You can now log in.");
        exit;
    } else {
        header("Location: register.php?error=Something went wrong");
        exit;
    }
} else {
    header("Location: register.php");
    exit;
}
