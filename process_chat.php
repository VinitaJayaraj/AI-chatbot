<?php
$conn = new mysqli("localhost", "root", "", "psgrkcw_chatbot");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userMessage = trim($_POST["message"]);

    // Get bot response
    $stmt = $conn->prepare("SELECT response FROM chatbot_responses WHERE question LIKE ?");
    $likeQuery = "%" . $userMessage . "%";
    $stmt->bind_param("s", $likeQuery);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $botResponse = $row['response'];
    } else {
        $botResponse = "Sorry, I don't understand that.";
    }

    // Convert links into clickable format
    $botResponse = preg_replace(
        '/(http[s]?:\/\/[^\s]+)/',
        '<a href="$1" target="_blank">$1</a>',
        $botResponse
    );

    echo $botResponse;
}
?>
