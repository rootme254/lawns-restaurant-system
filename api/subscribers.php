<?php
require __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $result = $conn->query(
        "SELECT *, DATEDIFF(CURDATE(), last_visit) AS days_inactive 
         FROM subscribers ORDER BY name ASC"
    );
    $rows = $result->fetch_all(MYSQLI_ASSOC);
    ob_end_clean();
    echo json_encode($rows);
    exit;
}
?>
