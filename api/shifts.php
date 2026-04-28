<?php
require 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Return shifts for next 14 days + booking count per day
    $r = $conn->query("SELECT * FROM shifts WHERE shift_date >= CURDATE() AND shift_date <= DATE_ADD(CURDATE(), INTERVAL 14 DAY) ORDER BY shift_date, shift_start");
    $shifts = [];
    while ($row = $r->fetch_assoc()) $shifts[] = $row;

    // Bookings per day for the next 14 days
    $r = $conn->query("SELECT date, COUNT(*) AS bookings, SUM(guests) AS guests FROM bookings WHERE date >= CURDATE() AND date <= DATE_ADD(CURDATE(), INTERVAL 14 DAY) AND status!='cancelled' GROUP BY date");
    $bookings_by_day = [];
    while ($row = $r->fetch_assoc()) $bookings_by_day[$row['date']] = ['bookings'=>(int)$row['bookings'], 'guests'=>(int)$row['guests']];

    echo json_encode(['shifts' => $shifts, 'bookings_by_day' => $bookings_by_day]);

} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? 'add';

    if ($action === 'delete') {
        $id = (int)($data['id'] ?? 0);
        $conn->query("DELETE FROM shifts WHERE id=$id");
        echo json_encode(['success' => true]);
    } else {
        // Add shift
        $date  = $conn->real_escape_string($data['shift_date'] ?? '');
        $name  = $conn->real_escape_string($data['staff_name'] ?? '');
        $start = $conn->real_escape_string($data['shift_start'] ?? '09:00');
        $end   = $conn->real_escape_string($data['shift_end']   ?? '17:00');
        $role  = $conn->real_escape_string($data['role']        ?? 'Floor Staff');
        $note  = $conn->real_escape_string($data['note']        ?? '');

        if (!$date || !$name) { echo json_encode(['success'=>false,'error'=>'Date and name required']); exit; }

        $conn->query("INSERT INTO shifts (shift_date,staff_name,shift_start,shift_end,role,note) VALUES ('$date','$name','$start','$end','$role','$note')");
        echo json_encode(['success' => true, 'id' => $conn->insert_id]);
    }
}
?>
