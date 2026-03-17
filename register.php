<?php
// Simple registration handler with MySQL (mysqli)
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'uiux_db';

$conn = new mysqli($dbHost, $dbUser, $dbPass);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Create database if it doesn't exist
$conn->query("CREATE DATABASE IF NOT EXISTS `" . $conn->real_escape_string($dbName) . "`");
$conn->select_db($dbName);

// Create users table if missing
$createTableSql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fname VARCHAR(100) NOT NULL,
    lname VARCHAR(100) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($createTableSql);

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = isset($_POST['fname']) ? trim($_POST['fname']) : '';
    $lname = isset($_POST['lname']) ? trim($_POST['lname']) : '';
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($fname === '' || $lname === '' || $username === '' || $password === '') {
        $message = 'Please fill in all fields.';
    } else {
        // Check if username already exists
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $message = 'Username already taken.';
            $stmt->close();
        } else {
            $stmt->close();
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare('INSERT INTO users (fname, lname, username, password) VALUES (?, ?, ?, ?)');
            $ins->bind_param('ssss', $fname, $lname, $username, $hashed);
            if ($ins->execute()) {
                $ins->close();
                $conn->close();
                header('Location: login.php');
                exit;
            } else {
                $message = 'Registration failed. Try again.';
                $ins->close();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="cooking.png">
    <title>Register Page</title>
    <style>
        body{
            font-family: Segoe UI, Roboto, Arial, sans-serif;
            background: linear-gradient(180deg,#ff7a18 0%, #ffb96b 45%, #f7f7f6 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .register-container {
            background-color: rgba(255,255,255,0.95);
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.12);
            width: 400px;
            max-width: calc(100% - 40px);
            margin: 24px;
            border-left: 6px solid rgba(255,122,24,0.95);
        }
        .register-container h2 {
            text-align: center;
            margin-top: 0;
        }
        .register-container input {
            width: 90%;
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 3px;
        }
        .register-container button {
            width: 50%;
            padding: 10px;
            background-color: salmon;
            border: none;
            color: white;
            border-radius: 10px;
            cursor: pointer;
            margin-left: 25%;
        }
        .register-container button:hover {
            background-color: darkred;
        }
        .register-container input[type="text"], .register-container input[type="password"] {
            width: 90%;
        }
        .login {
            text-align: center;
            margin-top: 50px;
            font-size: 15px;
        }
        .login a {
            color: salmon;
            text-decoration: none;
        }
        .login a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>Register</h2>
        <?php if ($message !== ''): ?>
            <p style="color: red; text-align: center;"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <form method="post" action="register.php">
            <label for="fname">First Name:</label>
            <input type="text" id="fname" name="fname" required><br><br>
            <label for="lname">Last Name:</label>
            <input type="text" id="lname" name="lname" required><br><br>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required><br><br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required><br><br>
            <button type="submit">Register</button>
        </form>
        <div class="login">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</body>
</html>