<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fix: Check if 'fullname' is set before using it
$fullname = isset($_SESSION['fullname']) ? $_SESSION['fullname'] : "User";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatbot</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
        }
        .container {
            width: 80%;
            margin: 30px auto;
            padding: 20px;
            background: #fff;
            border-radius: 5px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        h2 { margin-bottom: 20px; }
        #chatbox {
            height: 300px;
            border: 1px solid #ccc;
            overflow-y: scroll;
            padding: 10px;
            text-align: left;
            background: #fff;
        }
        input, button, textarea {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover { background-color: #0056b3; }
        .logout-btn {
            position: absolute;
            top: 10px;
            right: 20px;
            background-color: red;
            padding: 10px;
            text-decoration: none;
            color: white;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<!-- Logout Button -->
<a href="logout.php" class="logout-btn">Logout</a>

<div class="container">
<h2>Welcome, <?php echo htmlspecialchars($fullname); ?>!</h2>
<div id="chatbox">
    <p><b>Chatbot:</b> Hello, <?php echo htmlspecialchars($fullname); ?>! How can I assist you today?</p>
</div>

    <input type="text" id="userInput" placeholder="Type your message...">
    <button onclick="sendMessage()">Send</button>

    <h3>💡 Suggestions Box</h3>
    <textarea id="suggestion" placeholder="Enter your suggestion..."></textarea>
    <button onclick="submitSuggestion()">Submit Suggestion</button>
</div>

<script>
function sendMessage() {
    let userMessage = document.getElementById("userInput").value;
    if (userMessage.trim() === "") return;

    let chatbox = document.getElementById("chatbox");
    chatbox.innerHTML += `<p><b>You:</b> ${userMessage}</p>`;

    fetch("chatbot_process.php", {
        method: "POST",
        body: new URLSearchParams({ message: userMessage }),
        headers: { "Content-Type": "application/x-www-form-urlencoded" }
    })
    .then(response => response.text())
    .then(data => {
        chatbox.innerHTML += `<p><b>Chatbot:</b> ${data}</p>`;
        document.getElementById("userInput").value = "";
    });
}

function submitSuggestion() {
    let suggestion = document.getElementById("suggestion").value.trim();
    if (suggestion === "") {
        alert("Please enter a suggestion!");
        return;
    }

    fetch("suggestion_process.php", {
        method: "POST",
        body: new URLSearchParams({ suggestion: suggestion }),
        headers: { "Content-Type": "application/x-www-form-urlencoded" }
    })
    .then(response => response.text())
    .then(data => {
        alert(data); // Show response message
        if (data.includes("✅")) {
            document.getElementById("suggestion").value = ""; // Clear textarea on success
        }
    })
    .catch(error => console.error("Error:", error));
}

</script>

</body>
</html>
