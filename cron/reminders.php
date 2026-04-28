<?php
// ── cron/reminders.php — Daily automated reminders ────────────────
// Run via Windows Task Scheduler every day at 9:00 AM:
//   Program: C:\xampp\php\php.exe
//   Arguments: C:\xampp\htdocs\lawns\cron\reminders.php
//   Start in: C:\xampp\htdocs\lawns\cron\

require __DIR__ . '/../api/db.php';
require __DIR__ . '/../api/mailer.php';

// Optional: include WhatsApp + SMS
$useWhatsApp = true;
$useSMS      = false; // set true when Africa's Talking is configured

$tomorrow = date('Y-m-d', strtotime('+1 day'));
$log      = [];

// ── Find bookings for tomorrow with no reminder sent yet ──────────
$sql = "SELECT b.*, a.id as auto_id, a.reminder, a.whatsapp_reminder, a.sms_reminder
        FROM bookings b
        JOIN automations a ON a.booking_id = b.id
        WHERE b.date = '$tomorrow'
          AND b.status = 'confirmed'
          AND a.reminder = 0";

$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    echo date('Y-m-d H:i:s') . " — No reminders to send for $tomorrow\n";
    exit;
}

while ($booking = $result->fetch_assoc()) {
    $id    = $booking['id'];
    $name  = $booking['name'];
    $email = $booking['email'];
    $phone = $booking['phone'];
    $sent  = [];

    // ── Email reminder ────────────────────────────────────────────
    try {
        $ok = sendEmail($email, $name, 'See You Tomorrow — The Lawns', buildReminderEmail($booking));
        if ($ok) {
            $conn->query("UPDATE automations SET reminder=1 WHERE booking_id=$id");
            $conn->query("INSERT INTO message_log (booking_id,channel,type,status) VALUES ($id,'email','reminder','sent')");
            $sent[] = 'email';
        }
    } catch (\Throwable $e) {
        error_log("Reminder email failed for booking $id: " . $e->getMessage());
    }

    // ── WhatsApp reminder ─────────────────────────────────────────
    if ($useWhatsApp && !$booking['whatsapp_reminder']) {
        require_once __DIR__ . '/../api/whatsapp.php';
        $msg = buildWhatsAppReminder($booking);
        $ok  = sendWhatsApp($phone, $msg, $conn);
        if ($ok) {
            $conn->query("UPDATE automations SET whatsapp_reminder=1 WHERE booking_id=$id");
            $conn->query("INSERT INTO message_log (booking_id,channel,type,status) VALUES ($id,'whatsapp','reminder','sent')");
            $sent[] = 'whatsapp';
        }
    }

    // ── SMS reminder ──────────────────────────────────────────────
    if ($useSMS && !$booking['sms_reminder']) {
        require_once __DIR__ . '/../api/sms.php';
        $msg = buildSMSReminder($booking);
        $ok  = sendSMS($phone, $msg, $conn);
        if ($ok) {
            $conn->query("UPDATE automations SET sms_reminder=1 WHERE booking_id=$id");
            $conn->query("INSERT INTO message_log (booking_id,channel,type,status) VALUES ($id,'sms','reminder','sent')");
            $sent[] = 'sms';
        }
    }

    $channels = implode('+', $sent) ?: 'none';
    $log[]    = "  Booking #$id — $name ($email) — sent via: $channels";
    echo date('Y-m-d H:i:s') . " — Processed booking #$id ($name) via: $channels\n";
}

echo date('Y-m-d H:i:s') . " — Done. Processed " . count($log) . " reminder(s).\n";
?>
