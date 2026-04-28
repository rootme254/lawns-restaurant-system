<?php
// ── capacity.php — Check slot availability before booking ──────────
require __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'];

function getMaxCovers($conn) {
    $r = $conn->query("SELECT `value` FROM settings WHERE `key`='max_covers_per_slot'");
    $row = $r->fetch_assoc();
    return (int)($row['value'] ?? 20);
}

// ── GET: check if a slot is available ────────────────────────────
if ($method === 'GET') {
    $date   = $conn->real_escape_string($_GET['date']   ?? '');
    $time   = $conn->real_escape_string($_GET['time']   ?? '');
    $guests = (int)($_GET['guests'] ?? 1);

    if (!$date || !$time) {
        ob_end_clean();
        echo json_encode(['available' => true]);
        exit;
    }

    // Count booked covers in a 1-hour window around the requested time
    $r = $conn->query(
        "SELECT COALESCE(SUM(guests),0) AS booked 
         FROM bookings 
         WHERE date='$date' 
           AND time BETWEEN SUBTIME('$time','00:59:00') AND ADDTIME('$time','00:59:00')
           AND status NOT IN ('cancelled','no-show')"
    );
    $booked    = (int)$r->fetch_assoc()['booked'];
    $maxCovers = getMaxCovers($conn);
    $available = ($booked + $guests) <= $maxCovers;
    $remaining = max(0, $maxCovers - $booked);

    ob_end_clean();
    echo json_encode([
        'available'   => $available,
        'booked'      => $booked,
        'max_covers'  => $maxCovers,
        'remaining'   => $remaining,
        'requested'   => $guests,
    ]);
    exit;
}

// ── GET all slot availability for a date (for calendar view) ──────
if ($method === 'GET' && isset($_GET['date_overview'])) {
    $date      = $conn->real_escape_string($_GET['date_overview']);
    $maxCovers = getMaxCovers($conn);

    $r = $conn->query(
        "SELECT TIME_FORMAT(time,'%H:%i') AS slot, SUM(guests) AS booked
         FROM bookings 
         WHERE date='$date' AND status NOT IN ('cancelled','no-show')
         GROUP BY TIME_FORMAT(time,'%H:%i')"
    );

    $slots = [];
    while ($row = $r->fetch_assoc()) {
        $slots[$row['slot']] = [
            'booked'    => (int)$row['booked'],
            'remaining' => max(0, $maxCovers - (int)$row['booked']),
            'full'      => (int)$row['booked'] >= $maxCovers,
        ];
    }

    ob_end_clean();
    echo json_encode(['date' => $date, 'max_covers' => $maxCovers, 'slots' => $slots]);
    exit;
}
?>
