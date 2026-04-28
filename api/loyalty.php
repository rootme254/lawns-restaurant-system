<?php
require 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

function calcTier($points) {
    if ($points >= 1000) return 'Gold';
    if ($points >= 400)  return 'Silver';
    return 'Bronze';
}

if ($method === 'GET') {
    $r = $conn->query("SELECT * FROM loyalty ORDER BY points DESC");
    $guests = [];
    while ($row = $r->fetch_assoc()) $guests[] = $row;

    // Also get recent transactions
    $r = $conn->query("SELECT lt.*, b.date as visit_date FROM loyalty_transactions lt LEFT JOIN bookings b ON b.id=lt.booking_id ORDER BY lt.created_at DESC LIMIT 30");
    $transactions = [];
    while ($row = $r->fetch_assoc()) $transactions[] = $row;

    echo json_encode(['guests' => $guests, 'transactions' => $transactions]);

} elseif ($method === 'POST') {
    $data   = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? '';

    if ($action === 'earn') {
        // Called when a booking is completed — award points
        $email      = $conn->real_escape_string($data['email']  ?? '');
        $name       = $conn->real_escape_string($data['name']   ?? '');
        $phone      = $conn->real_escape_string($data['phone']  ?? '');
        $booking_id = (int)($data['booking_id'] ?? 0);
        $guests     = (int)($data['guests']     ?? 1);
        $points     = max(10, $guests * 10); // 10 pts per guest, min 10

        if (!$email) { echo json_encode(['success'=>false]); exit; }

        // Upsert loyalty record
        $conn->query("INSERT INTO loyalty (guest_email, guest_name, guest_phone, points, total_visits, tier)
                      VALUES ('$email','$name','$phone',$points,1,'".calcTier($points)."')
                      ON DUPLICATE KEY UPDATE
                        points       = points + $points,
                        total_visits = total_visits + 1,
                        guest_name   = '$name',
                        tier         = VALUES(tier)");

        // Update tier based on new total
        $r = $conn->query("SELECT points FROM loyalty WHERE guest_email='$email'");
        $row = $r->fetch_assoc();
        $tier = calcTier((int)$row['points']);
        $conn->query("UPDATE loyalty SET tier='$tier' WHERE guest_email='$email'");

        // Log transaction
        $conn->query("INSERT INTO loyalty_transactions (guest_email,booking_id,points,type,reason) VALUES ('$email',$booking_id,$points,'earn','Dining visit - $guests guests')");

        echo json_encode(['success' => true, 'points_awarded' => $points]);

    } elseif ($action === 'redeem') {
        $email  = $conn->real_escape_string($data['email']  ?? '');
        $points = (int)($data['points'] ?? 0);
        $reason = $conn->real_escape_string($data['reason'] ?? 'Redeemed by staff');

        // Check they have enough
        $r = $conn->query("SELECT points FROM loyalty WHERE guest_email='$email'");
        $row = $r->fetch_assoc();
        if (!$row || (int)$row['points'] < $points) {
            echo json_encode(['success'=>false,'error'=>'Insufficient points']); exit;
        }

        $conn->query("UPDATE loyalty SET points=points-$points WHERE guest_email='$email'");

        // Update tier
        $r = $conn->query("SELECT points FROM loyalty WHERE guest_email='$email'");
        $row = $r->fetch_assoc();
        $tier = calcTier((int)$row['points']);
        $conn->query("UPDATE loyalty SET tier='$tier' WHERE guest_email='$email'");

        $conn->query("INSERT INTO loyalty_transactions (guest_email,points,type,reason) VALUES ('$email',-$points,'redeem','$reason')");

        echo json_encode(['success' => true]);
    }
}
?>
