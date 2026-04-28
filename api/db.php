<?php
ob_start();
ini_set('display_errors', 0);
error_reporting(0);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    ob_end_clean();
    http_response_code(200);
    exit();
}

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'lawns_db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    ob_end_clean();
    http_response_code(500);
    die(json_encode(['error' => 'Database connection failed', 'detail' => $conn->connect_error]));
}
?>
