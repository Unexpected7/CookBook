<?php
session_start();
// DB connection settings (match register.php)
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'uiux_db';

$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($mysqli->connect_error) {
    // If not a POST request, fall through to display HTML
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'DB connection failed']);
        exit;
    }
} else {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        header('Content-Type: application/json');
        $username = isset($_POST['username']) ? trim($_POST['username']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';

        if ($username === '' || $password === '') {
            echo json_encode(['status' => 'error', 'message' => 'Missing fields']);
            exit;
        }

        $stmt = $mysqli->prepare('SELECT password FROM users WHERE username = ? LIMIT 1');
        if (!$stmt) {
            echo json_encode(['status' => 'error', 'message' => 'Query prepare failed']);
            exit;
        }
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 0) {
            $stmt->close();
            echo json_encode(['status' => 'user_not_found']);
            exit;
        }
        $stmt->bind_result($hashed);
        $stmt->fetch();
        $stmt->close();

        if (!password_verify($password, $hashed)) {
            echo json_encode(['status' => 'wrong_password']);
            exit;
        }

        $_SESSION['loggedin'] = true;
        echo json_encode(['status' => 'success']);
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="cooking.png">
    <title>Login Page</title>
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
        .login-container {
            background-color: rgba(255,255,255,0.95);
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.12);
            width: 400px;
            max-width: calc(100% - 40px);
            margin: 24px;
            border-left: 6px solid rgba(255,122,24,0.95);
        }
        .login-container h2 {
            text-align: center;
            margin-top: 0;
        }
        .login-container input {
            width: 90%;
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 3px;
        }
        .login-container button {
            width: 50%;
            padding: 10px;
            background-color: salmon;
            border: none;
            color: white;
            border-radius: 10px;
            cursor: pointer;
            margin-left: 25%;
        }
        .login-container button:hover {
            background-color: darkred;
        }
        .login-container input[type="text"], .login-container input[type="password"] {
            width: 90%;
        }
        .register {
            text-align: center;
            margin-top: 50px;
            font-size: 15px;
        }
        .register a {
            color: salmon;
            text-decoration: none;
        }
        .register a:hover {
            text-decoration: underline;
        }
        .login-container input:focus {
            border-color: salmon;
            outline: none;
        }
        .register a:focus {
            outline: none;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <form action="login.php" method="post">
            <label for="username">Username:</label><br>
            <input type="text" id="username" name="username" required><br><br>
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" required><br><br>
            <button type="submit">Login</button>
            <p class="register">Don't have an account? <a href="register.php">Register here</a></p>
        </form>
    </div>
</body>
</body>
<script>
    // Submit via fetch and handle server JSON responses
    const form = document.querySelector('form');
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        fetch('login.php', { method: 'POST', body: formData, credentials: 'same-origin' })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    window.location.href = 'index1.html';
                } else if (data.status === 'user_not_found') {
                    alert("User doesn't exist please register");
                } else if (data.status === 'wrong_password') {
                    alert('Invalid password. Please try again.');
                } else {
                    alert('Login error.');
                }
            })
            .catch(err => console.error(err));
    });
</script>

</html>
