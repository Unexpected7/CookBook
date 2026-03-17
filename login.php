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
