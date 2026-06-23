<?php
session_start();
include 'config.php';

// Ensure only admin can perform delete
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Check if response ID is passed in URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Prevent SQL Injection

    // Delete chatbot response query
    $deleteQuery = "DELETE FROM chatbot_responses WHERE id = ?";
    $stmt = $conn->prepare($deleteQuery);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Chatbot response deleted successfully!'); window.location.href='admin.php';</script>";
    } else {
        echo "<script>alert('Failed to delete response!'); window.location.href='admin.php';</script>";
    }
} else {
    echo "<script>alert('Invalid request!'); window.location.href='admin.php';</script>";
}
?>
