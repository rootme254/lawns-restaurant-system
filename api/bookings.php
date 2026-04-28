<?php
// ── bookings.php v2 — with capacity check + WhatsApp + SMS ────────
require __DIR__ . '/db.php';
require __DIR__ . '/mailer.php';

function getSettings($conn) {
    $r = $conn->query("SELECT `key`, `value` FROM settings");
    $s = [];
    while ($row = $r->fetch_assoc()) $s[$row['key']] = $row['value'];
    return $s;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $sql = "SELECT b.*, a.confirmation, a.reminder, a.upsell, a.followup,
                   a.whatsapp_confirmation, a.whatsapp_reminder,
                   a.sms_confirmation, a.sms_reminder
            FROM bookings b
            LEFT JOIN automations a ON a.booking_id = b.id
            ORDER BY b.date ASC, b.time ASC";
    $result = $conn->query($sql);
    $rows   = $result->fetch_all(MYSQLI_ASSOC);
    foreach ($rows as &$row) {
        $row['confirmation']        = (bool)$row['confirmation'];
        $row['reminder']            = (bool)$row['reminder'];
        $row['upsell']              = (bool)$row['upsell'];
        $row['followup']            = (bool)$row['followup'];
        $row['whatsapp_confirmation']= (bool)$row['whatsapp_confirmation'];
        $row['whatsapp_reminder']   = (bool)$row['whatsapp_reminder'];
        $row['sms_confirmation']    = (bool)$row['sms_confirmation'];
        $row['sms_reminder']        = (bool)$row['sms_reminder'];
    }
    ob_end_clean();
    echo json_encode($rows);
    exit;
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        ob_end_clean();
        echo json_encode(['success' => false, 'error' => 'Invalid request data']);
        exit;
    }

    // ── Capacity check ────────────────────────────────────────────
    $settings  = getSettings($conn);
    $maxCovers = (int)($settings['max_covers_per_slot'] ?? 20);
    $date      = $conn->real_escape_string($data['date'] ?? '');
    $time      = $conn->real_escape_string($data['time'] ?? '');
    $guests    = (int)($data['guests'] ?? 1);

    $r = $conn->query(
        "SELECT COALESCE(SUM(guests),0) AS booked FROM bookings
         WHERE date='$date'
           AND time BETWEEN SUBTIME('$time','00:59:00') AND ADDTIME('$time','00:59:00')
           AND status NOT IN ('cancelled','no-show')"
    );
    $booked = (int)$r->fetch_assoc()['booked'];

    if (($booked + $guests) > $maxCovers) {
        ob_end_clean();
        echo json_encode([
            'success'   => false,
            'error'     => 'Sorry, this time slot is fully booked.',
            'remaining' => max(0, $maxCovers - $booked),
            'requested' => $guests,
        ]);
        exit;
    }

    $cancel_token     = bin2hex(random_bytes(24));
    $deposit_required = $guests >= 6 ? 1 : 0;

    $stmt = $conn->prepare(
        "INSERT INTO bookings (name,phone,email,date,time,guests,occasion,status,cancel_token,deposit_required)
         VALUES (?,?,?,?,?,?,?,'confirmed',?,?)"
    );
    $stmt->bind_param(
        "sssssissi",
        $data['name'], $data['phone'], $data['email'],
        $data['date'], $data['time'], $data['guests'], $data['occasion'],
        $cancel_token, $deposit_required
    );

    if (!$stmt->execute()) {
        ob_end_clean();
        echo json_encode(['success' => false, 'error' => $conn->error]);
        exit;
    }

    $booking_id           = $conn->insert_id;
    $data['id']           = $booking_id;
    $data['cancel_token'] = $cancel_token;

    $conn->query("INSERT INTO automations (booking_id,confirmation) VALUES ($booking_id,1)");
    $conn->query("INSERT INTO message_log (booking_id,channel,type,status) VALUES ($booking_id,'email','confirmation','sent')");

    // Subscriber
    if (!empty($data['email'])) {
        $stmt2 = $conn->prepare("INSERT IGNORE INTO subscribers (booking_id,name,email,phone,occasion) VALUES (?,?,?,?,?)");
        $stmt2->bind_param("issss", $booking_id, $data['name'], $data['email'], $data['phone'], $data['occasion']);
        $stmt2->execute();
    }

    // Loyalty points
    if (!empty($data['email'])) {
        $email  = $conn->real_escape_string($data['email']);
        $name   = $conn->real_escape_string($data['name']);
        $phone  = $conn->real_escape_string($data['phone'] ?? '');
        $points = max(10, $guests * 10);

        $conn->query("INSERT INTO loyalty (guest_email,guest_name,guest_phone,points,total_visits,tier)
                      VALUES ('$email','$name','$phone',$points,1,'Bronze')
                      ON DUPLICATE KEY UPDATE points=points+$points,total_visits=total_visits+1,guest_name='$name'");
        $r = $conn->query("SELECT points FROM loyalty WHERE guest_email='$email'");
        $row = $r->fetch_assoc();
        $p   = (int)$row['points'];
        $tier = $p >= 1000 ? 'Gold' : ($p >= 400 ? 'Silver' : 'Bronze');
        $conn->query("UPDATE loyalty SET tier='$tier' WHERE guest_email='$email'");
        $conn->query("INSERT INTO loyalty_transactions (guest_email,booking_id,points,type,reason)
                      VALUES ('$email',$booking_id,$points,'earn','Dining visit - $guests guests')");
    }

    // ── Email confirmation ────────────────────────────────────────
    try {
        sendEmail($data['email'], $data['name'], "Your Table is Reserved @ The Lawns", buildConfirmationEmail($data));
    } catch (\Throwable $e) {
        error_log('Email failed: ' . $e->getMessage());
    }

    // ── WhatsApp confirmation ─────────────────────────────────────
    $waKey = $settings['callmebot_apikey'] ?? '';
    if (!empty($waKey) && !empty($data['phone'])) {
        require_once __DIR__ . '/whatsapp.php';
        $msg = buildWhatsAppConfirmation(array_merge($data, ['id' => $booking_id]));
        $ok  = sendWhatsApp($data['phone'], $msg, $conn);
        if ($ok) {
            $conn->query("UPDATE automations SET whatsapp_confirmation=1 WHERE booking_id=$booking_id");
            $conn->query("INSERT INTO message_log (booking_id,channel,type,status) VALUES ($booking_id,'whatsapp','confirmation','sent')");
        }
    }

    // ── SMS confirmation ──────────────────────────────────────────
    $smsKey = $settings['africastalking_key'] ?? '';
    if (!empty($smsKey) && !empty($data['phone'])) {
        require_once __DIR__ . '/sms.php';
        $msg = buildSMSConfirmation(array_merge($data, ['id' => $booking_id]));
        $ok  = sendSMS($data['phone'], $msg, $conn);
        if ($ok) {
            $conn->query("UPDATE automations SET sms_confirmation=1 WHERE booking_id=$booking_id");
            $conn->query("INSERT INTO message_log (booking_id,channel,type,status) VALUES ($booking_id,'sms','confirmation','sent')");
        }
    }

    ob_end_clean();
    echo json_encode(['success' => true, 'booking_id' => $booking_id]);
    exit;
}
?>
