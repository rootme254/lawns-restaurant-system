<?php
// ── sms.php — Africa's Talking SMS notifications ──────────────────
require __DIR__ . '/db.php';

function getSettings($conn) {
    $r = $conn->query("SELECT `key`, `value` FROM settings");
    $s = [];
    while ($row = $r->fetch_assoc()) $s[$row['key']] = $row['value'];
    return $s;
}

function sendSMS($phone, $message, $conn) {
    $settings   = getSettings($conn);
    $apiKey     = $settings['africastalking_key']    ?? '';
    $senderId   = $settings['africastalking_sender'] ?? 'TheLawns';

    if (empty($apiKey)) {
        error_log('SMS: Africa\'s Talking API key not configured');
        return false;
    }

    // Clean phone — ensure E.164 format
    $phone = preg_replace('/\s+/', '', $phone);
    if (!str_starts_with($phone, '+')) $phone = '+254' . ltrim($phone, '0');

    $postData = http_build_query([
        'username' => 'sandbox', // change to your AT username in production
        'to'       => $phone,
        'message'  => $message,
        'from'     => $senderId,
    ]);

    $ch = curl_init('https://api.africastalking.com/version1/messaging');
    curl_setopt($ch, CURLOPT_POST,           true);
    curl_setopt($ch, CURLOPT_POSTFIELDS,     $postData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER,     [
        'apiKey: ' . $apiKey,
        'Accept: application/json',
        'Content-Type: application/x-www-form-urlencoded',
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 201) {
        error_log('SMS failed: ' . $response);
        return false;
    }

    $decoded = json_decode($response, true);
    $status  = $decoded['SMSMessageData']['Recipients'][0]['status'] ?? '';
    return $status === 'Success';
}

function buildSMSConfirmation($booking) {
    $date = date('d M', strtotime($booking['date']));
    $time = date('g:ia', strtotime($booking['time']));
    $ref  = 'LAWNS-' . str_pad($booking['id'], 4, '0', STR_PAD_LEFT);
    return "The Lawns: Hi {$booking['name']}, table confirmed for {$date} at {$time} ({$booking['guests']} guests). Ref: {$ref}. To cancel call +254700000000.";
}

function buildSMSReminder($booking) {
    $time = date('g:ia', strtotime($booking['time']));
    return "The Lawns: Reminder - your table is booked for TOMORROW at {$time}. See you soon! To cancel call +254700000000.";
}

// ── API endpoint ──────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data       = json_decode(file_get_contents('php://input'), true);
    $booking_id = (int)($data['booking_id'] ?? 0);
    $type       = $data['type'] ?? 'confirmation';

    $res     = $conn->query("SELECT * FROM bookings WHERE id = $booking_id");
    $booking = $res->fetch_assoc();

    if (!$booking) {
        ob_end_clean();
        echo json_encode(['success' => false, 'error' => 'Booking not found']);
        exit;
    }

    $message = $type === 'reminder'
        ? buildSMSReminder($booking)
        : buildSMSConfirmation($booking);

    $sent = sendSMS($booking['phone'], $message, $conn);

    if ($sent) {
        $col = "sms_{$type}";
        $conn->query("UPDATE automations SET $col = 1 WHERE booking_id = $booking_id");
        $conn->query("INSERT INTO message_log (booking_id, channel, type, status) VALUES ($booking_id, 'sms', '$type', 'sent')");
    }

    ob_end_clean();
    echo json_encode(['success' => $sent, 'phone' => $booking['phone']]);
    exit;
}
?>
