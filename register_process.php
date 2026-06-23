<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password
    $user_type = "User"; // Default role

    $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, user_type) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $fullname, $email, $password, $user_type);

    if ($stmt->execute()) {
        echo "<script>alert('Successfully Registered! Please login.'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('Error: Email already registered!'); window.location.href='register.php';</script>";
    }
}
?>
