<?php
include 'config.php';

$sql = "SELECT * FROM chatbot";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "Query: " . $row['queries'] . " | Reply: " . $row['replies'] . "<br>";
    }
} else {
    echo "No chatbot data found.";
}
?>
