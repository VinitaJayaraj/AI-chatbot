<?php
session_start();
include("config.php"); // Database connection

$admin_email = 'admin@psgrkcw.ac.in';
$admin_password_plain = 'admin123';

// Check if admin exists, insert if not
$admin_check = mysqli_query($conn, "SELECT * FROM users WHERE email='$admin_email' LIMIT 1");
if (mysqli_num_rows($admin_check) == 0) {
    $admin_password_hashed = password_hash($admin_password_plain, PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users (fullname, email, password, user_type) 
                         VALUES ('Admin', '$admin_email', '$admin_password_hashed', 'admin')");
}

// Handle user login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['success_message'] = "Login successful! Welcome, " . $user['fullname'] . ".";

            // Redirect based on user type
            if ($user['user_type'] == "admin") {
                header("Location: admin.php");
            } else {
                header("Location: chatbot.php");
            }
            exit();
        } else {
            $_SESSION['error_message'] = "Invalid email or password.";
        }
    } else {
        $_SESSION['error_message'] = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
        }
        .container {
            width: 350px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 5px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        h2 { margin-bottom: 20px; }
        input, button {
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
        .register-link { margin-top: 10px; display: block; color: blue; }
        .alert { color: red; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Login</h2>
    <?php
    if (isset($_SESSION['error_message'])) {
        echo "<p class='alert'>" . $_SESSION['error_message'] . "</p>";
        unset($_SESSION['error_message']);
    }
    ?>
    <form action="login.php" method="POST">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
    <a class="register-link" href="register.php">Don't have an account? Register here</a>
</div>

</body>
</html>
