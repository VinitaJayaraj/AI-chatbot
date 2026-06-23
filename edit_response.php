<?php
session_start();
include 'config.php';

// Ensure only admin can edit
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch response details
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM chatbot_responses WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
} else {
    header("Location: admin.php");
    exit();
}

// Update response in database
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $queryText = $_POST['query'];
    $responseText = $_POST['response'];

    $updateQuery = "UPDATE chatbot_responses SET query=?, response=? WHERE id=?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("ssi", $queryText, $responseText, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Response updated successfully!'); window.location.href='admin.php';</script>";
    } else {
        echo "<script>alert('Failed to update response!'); window.location.href='admin.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Chatbot Response</title>
</head>
<body>
    <h2>Edit Chatbot Response</h2>
    <form method="POST">
        <label>User Query:</label>
        <input type="text" name="query" value="<?php echo htmlspecialchars($row['query']); ?>" required><br><br>
        
        <label>Bot Response:</label>
        <textarea name="response" required><?php echo htmlspecialchars($row['response']); ?></textarea><br><br>
        
        <input type="submit" value="Update Response">
    </form>
</body>
</html>
