<?php
session_start();
include 'config.php'; // Database connection

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle form submission for adding chatbot response
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_response'])) {
    $query = trim($_POST['query']);
    $response = trim($_POST['response']);

    if (!empty($query) && !empty($response)) {
        $stmt = $conn->prepare("INSERT INTO chatbot_responses (query, response) VALUES (?, ?)");
        $stmt->bind_param("ss", $query, $response);
        if ($stmt->execute()) {
            echo "<script>alert('Chatbot response added successfully!');</script>";
        } else {
            echo "<script>alert('Error adding response.');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Both fields are required.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
        }
        .container {
            width: 90%;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 5px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        a {
            text-decoration: none;
            padding: 5px 10px;
            color: white;
            border-radius: 3px;
        }
        .delete {
            background-color: red;
        }
        .edit {
            background-color: green;
        }
        .logout {
            display: inline-block;
            padding: 10px;
            background-color: red;
            color: white;
            border-radius: 5px;
            margin-top: 10px;
        }
        .form-container {
            background: #eee;
            padding: 15px;
            margin: 20px auto;
            width: 50%;
            border-radius: 5px;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Welcome, Admin!</h2>

    <!-- Logout Button -->
    <a href="logout.php" class="logout">Logout</a>

    <h3>📌 Add Chatbot Query & Response</h3>
    <div class="form-container">
        <form method="POST" action="">
            <label for="query">User Query:</label>
            <input type="text" id="query" name="query" required>
            
            <label for="response">Bot Response:</label>
            <textarea id="response" name="response" required></textarea>

            <button type="submit" name="add_response">Add Response</button>
        </form>
    </div>

    <h3>📌 Manage Users</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>User Type</th>
            <th>Action</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM users WHERE user_type != 'admin'");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['fullname']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['user_type']}</td>
                    <td><a href='delete_user.php?id={$row['id']}' class='delete'>Delete</a></td>
                </tr>";
        }
        ?>
    </table>

    <h3>📌 User Suggestions</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>User Email</th>
            <th>Suggestion</th>
            <th>Action</th>
        </tr>

        <?php
        $result = $conn->query("SELECT suggestions.id, users.email AS user_email, suggestions.suggestion 
                                FROM suggestions 
                                JOIN users ON suggestions.user_id = users.id");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['user_email']}</td>
                    <td>{$row['suggestion']}</td>
                    <td>
                        <a href='delete_suggestion.php?id={$row['id']}' class='delete'>Delete</a>
                    </td>
                </tr>";
        }
        ?>
    </table>

    <h3>📌 Chatbot Responses</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>User Query</th>
            <th>Bot Response</th>
            <th>Action</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM chatbot_responses");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['query']}</td>
                    <td>{$row['response']}</td>
                    <td>
                        <a href='edit_response.php?id={$row['id']}' class='edit'>Edit</a>
                    </td>
                </tr>";
        }
        ?>
    </table>

</div>

</body>
</html>
