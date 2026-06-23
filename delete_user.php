<?php
session_start();
include 'config.php';

// Ensure only admin can perform delete
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Check if user ID is passed in URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Prevent SQL Injection

    // Delete user query
    $deleteQuery = "DELETE FROM users WHERE id = ?";
    $stmt = $conn->prepare($deleteQuery);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('User deleted successfully!'); window.location.href='admin.php';</script>";
    } else {
        echo "<script>alert('Failed to delete user!'); window.location.href='admin.php';</script>";
    }
} else {
    echo "<script>alert('Invalid request!'); window.location.href='admin.php';</script>";
}
?>
