<?php
// ── whatsapp.php — CallMeBot WhatsApp notifications ───────────────
require __DIR__ . '/db.php';

function getSettings($conn) {
    $r    = $conn->query("SELECT `key`, `value` FROM settings");
    $s    = [];
    while ($row = $r->fetch_assoc()) $s[$row['key']] = $row['value'];
    return $s;
}

function sendWhatsApp($phone, $message, $conn) {
    $settings = getSettings($conn);
    $apiKey   = $settings['callmebot_apikey'] ?? '';
    
    if (empty($apiKey) || empty($phone)) {
        error_log('WhatsApp: missing API key or phone number');
        return false;
    }

    // Clean phone number — remove spaces, ensure starts with +
    $phone = preg_replace('/\s+/', '', $phone);
    if (!str_starts_with($phone, '+')) $phone = '+254' . ltrim($phone, '0');

    $url = 'https://api.callmebot.com/whatsapp.php?' . http_build_query([
        'phone'   => $phone,
        'text'    => $message,
        'apikey'  => $apiKey,
    ]);

    $ctx = stream_context_create(['http' => ['timeout' => 10]]);
    $res = @file_get_contents($url, false, $ctx);
    
    if ($res === false) {
        error_log('WhatsApp: request failed for ' . $phone);
        return false;
    }

    return true;
}

function buildWhatsAppConfirmation($booking) {
    $name    = $booking['name'];
    $date    = date('D d M Y', strtotime($booking['date']));
    $time    = date('g:i A', strtotime($booking['time']));
    $guests  = $booking['guests'];
    $ref     = '#LAWNS-' . str_pad($booking['id'], 4, '0', STR_PAD_LEFT);
    $deposit = (int)$booking['guests'] >= 6
        ? "\n⚠️ *Deposit Required:* KES 500/person. We'll contact you shortly."
        : '';

    return "✅ *Booking Confirmed — The Lawns*\n\n"
         . "Hi *{$name}*! Your table is reserved.\n\n"
         . "📅 *Date:* {$date}\n"
         . "⏰ *Time:* {$time}\n"
         . "👥 *Guests:* {$guests}\n"
         . "🔖 *Ref:* {$ref}"
         . $deposit
         . "\n\n📞 To cancel: +254 700 000 000\n"
         . "🍽️ The Lawns Restaurant · Nairobi";
}

function buildWhatsAppReminder($booking) {
    $name = $booking['name'];
    $time = date('g:i A', strtotime($booking['time']));
    return "🔔 *Reminder — The Lawns*\n\n"
         . "Hi *{$name}*! Just a reminder that your table is booked for *tomorrow at {$time}*.\n\n"
         . "We look forward to welcoming you!\n"
         . "📞 To cancel: +254 700 000 000\n"
         . "🍽️ The Lawns Restaurant · Nairobi";
}

// ── API endpoint ──────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data       = json_decode(file_get_contents('php://input'), true);
    $booking_id = (int)($data['booking_id'] ?? 0);
    $type       = $data['type'] ?? 'confirmation'; // confirmation | reminder

    $res     = $conn->query("SELECT * FROM bookings WHERE id = $booking_id");
    $booking = $res->fetch_assoc();

    if (!$booking) {
        ob_end_clean();
        echo json_encode(['success' => false, 'error' => 'Booking not found']);
        exit;
    }

    $message = $type === 'reminder'
        ? buildWhatsAppReminder($booking)
        : buildWhatsAppConfirmation($booking);

    $sent = sendWhatsApp($booking['phone'], $message, $conn);

    if ($sent) {
        $col = "whatsapp_{$type}";
        $conn->query("UPDATE automations SET $col = 1 WHERE booking_id = $booking_id");
        $conn->query("INSERT INTO message_log (booking_id, channel, type, status) VALUES ($booking_id, 'whatsapp', '$type', 'sent')");
    }

    ob_end_clean();
    echo json_encode(['success' => $sent, 'phone' => $booking['phone']]);
    exit;
}

// ── GET: save CallMeBot settings ──────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['save'])) {
    $phone  = $conn->real_escape_string($_GET['phone']  ?? '');
    $apikey = $conn->real_escape_string($_GET['apikey'] ?? '');
    $conn->query("UPDATE settings SET `value`='$phone'  WHERE `key`='callmebot_phone'");
    $conn->query("UPDATE settings SET `value`='$apikey' WHERE `key`='callmebot_apikey'");
    ob_end_clean();
    echo json_encode(['success' => true]);
    exit;
}
?>
