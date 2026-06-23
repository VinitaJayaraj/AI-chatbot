<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "psgrkcw_chatbot"; // Your database name

$conn = mysqli_connect($servername, $username, $password, $database);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
