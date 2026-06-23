<?php
session_start();
include "config.php"; // Ensure database connection is included

if (!isset($_SESSION['user_id'])) {
    echo "❌ You must be logged in to submit a suggestion.";
    exit();
}

// Get user ID from session
$user_id = $_SESSION['user_id']; 
$suggestion = isset($_POST['suggestion']) ? trim($_POST['suggestion']) : "";

if (empty($suggestion)) {
    echo "❌ Please enter a suggestion!";
    exit();
}

// Insert the suggestion into the database
$sql = "INSERT INTO suggestions (user_id, suggestion) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $user_id, $suggestion); // Use user_id instead of email

if ($stmt->execute()) {
    echo "✅ Suggestion submitted successfully!";
} else {
    echo "❌ Error submitting suggestion.";
}

$stmt->close();
$conn->close();
?>
