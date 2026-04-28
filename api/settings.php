<?php
// ── settings.php — Get/update restaurant settings ─────────────────
require __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $r    = $conn->query("SELECT `key`, `value` FROM settings");
    $data = [];
    while ($row = $r->fetch_assoc()) $data[$row['key']] = $row['value'];
    ob_end_clean();
    echo json_encode($data);
    exit;
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    foreach ($data as $key => $value) {
        $k = $conn->real_escape_string($key);
        $v = $conn->real_escape_string($value);
        $conn->query("INSERT INTO settings (`key`, `value`) VALUES ('$k','$v')
                      ON DUPLICATE KEY UPDATE `value`='$v'");
    }
    ob_end_clean();
    echo json_encode(['success' => true]);
    exit;
}
?>
