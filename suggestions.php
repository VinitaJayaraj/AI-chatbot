<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $suggestion = trim($_POST['suggestion']);
    
    // Store suggestion in a text file (you can change this to a database)
    $file = 'suggestions.txt';
    $currentData = file_get_contents($file);
    $currentData .= $suggestion . "\n";
    file_put_contents($file, $currentData);

    echo "Thank you for your suggestion!";
}
?>
