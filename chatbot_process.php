<?php
session_start();
include "config.php"; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userMessage = trim($_POST['message']);
    
    // Check if message is empty
    if (empty($userMessage)) {
        echo "I didn't understand that.";
        exit();
    }

    // Fetch chatbot response from DB
    $stmt = $conn->prepare("SELECT response FROM chatbot_responses WHERE question LIKE ?");
    $likeQuery = "%" . $userMessage . "%";
    $stmt->bind_param("s", $likeQuery);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($response);
        $stmt->fetch();
        echo $response;
    } else {
        echo "I'm not sure about that. I'll learn from this!";
    }
    $stmt->close();
}
?>
