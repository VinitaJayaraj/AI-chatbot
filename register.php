<?php
session_start();
include("config.php"); // Include database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Secure password hashing
    $user_type = mysqli_real_escape_string($conn, $_POST['user_type']);

    // Check if email already exists
    $check_query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check_query);
    if (mysqli_num_rows($result) > 0) {
        $_SESSION['error_message'] = "Email already registered. Please use another.";
        header("Location: register.php");
        exit();
    }

    // Insert new user into database
    $query = "INSERT INTO users (fullname, email, password, user_type) VALUES ('$fullname', '$email', '$password', '$user_type')";
    if (mysqli_query($conn, $query)) {
        $_SESSION['success_message'] = "Registration successful! Redirecting to login...";
        header("Location: register.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Error registering user.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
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
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover { background-color: #218838; }
        .login-link { margin-top: 10px; display: block; color: blue; }
        .alert { color: red; margin-bottom: 10px; }

        /* Success Popup at the Top */
        .popup {
            display: none;
            position: fixed;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            background: green;
            color: white;
            padding: 15px;
            border-radius: 5px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
            text-align: center;
            z-index: 1000;
        }
        .popup button {
            margin-left: 10px;
            background: white;
            color: green;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }
        .popup button:hover { background: #ddd; }
    </style>
</head>
<body>

<!-- Success Popup at the Top -->
<?php if (isset($_SESSION['success_message'])): ?>
<div class="popup" id="successPopup">
    <p><?php echo $_SESSION['success_message']; ?></p>
    <button onclick="redirectToLogin()">OK</button>
</div>
<script>
    document.getElementById("successPopup").style.display = "block";

    function redirectToLogin() {
        window.location.href = "login.php";
    }

    // Auto-hide after 3 seconds and redirect
    setTimeout(redirectToLogin, 3000);
</script>
<?php unset($_SESSION['success_message']); endif; ?>

<div class="container">
    <h2>Register</h2>

    <?php
    if (isset($_SESSION['error_message'])) {
        echo "<p class='alert'>" . $_SESSION['error_message'] . "</p>";
        unset($_SESSION['error_message']);
    }
    ?>

    <form action="register.php" method="POST">
        <label>Full Name</label>
        <input type="text" name="fullname" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Select User Type</label>
        <select name="user_type" required>
            <option value="Student">Student</option>
            <option value="Faculty">Faculty</option>
            <option value="Parent">Parent</option>
            <option value="Visitor">Visitor</option>
            <option value="Admin">Admin</option>
        </select>

        <button type="submit">Register</button>
    </form>
    <a class="login-link" href="login.php">Already have an account? Login here</a>
</div>

</body>
</html>
