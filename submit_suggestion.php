<?php
session_start();
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $suggestion = trim($_POST['suggestion']);
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'Guest';

    if (!empty($suggestion)) {
        $stmt = $conn->prepare("INSERT INTO suggestions (user_id, suggestion) VALUES (?, ?)");
        $stmt->bind_param("ss", $user_id, $suggestion);
        if ($stmt->execute()) {
            echo "<script>alert('Suggestion submitted successfully!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Error submitting suggestion. Please try again.');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Please enter a suggestion!'); window.history.back();</script>";
    }
?>
