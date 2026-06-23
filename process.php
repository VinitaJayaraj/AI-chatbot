<?php
include 'config.php';

header('Content-Type: application/json'); // Ensure JSON response
$message = trim($_POST['message'] ?? '');

if (!empty($message)) {
    $query = $conn->prepare("SELECT replies FROM chatbot WHERE queries LIKE ?");
    $query->bind_param("s", $message);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode(["response" => $row['replies']]); // Correct JSON output
    } else {
        echo json_encode(["response" => "I'm sorry, I don't understand. Please check the college website: <a href='https://www.psgrkcw.ac.in/'>PSGRKCW</a>"]);
    }
} else {
    echo json_encode(["response" => "Invalid request. Message not received."]);
}
?>
