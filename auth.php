<?php
session_start();
header('Content-Type: application/json');
$logged = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
echo json_encode(['loggedin' => $logged]);
exit;
?>
