<?php
require 'db.php';
require 'mailer.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $data       = json_decode(file_get_contents('php://input'), true);
    $booking_id = (int)$data['booking_id'];
    $step       = $data['step']; // confirmation | reminder | upsell | followup

    // Fetch the booking details
    $res     = $conn->query("SELECT * FROM bookings WHERE id = $booking_id");
    $booking = $res->fetch_assoc();

    if (!$booking) {
        echo json_encode(['success' => false, 'error' => 'Booking not found']);
        exit;
    }

    $sent = false;

    // ── Send the right email for each step ──────────────────
    switch ($step) {
        case 'confirmation':
            $sent = sendEmail(
                $booking['email'],
                $booking['name'],
                'Your Table is Reserved — The Lawns',
                buildConfirmationEmail($booking)
            );
            break;

        case 'reminder':
            $sent = sendEmail(
                $booking['email'],
                $booking['name'],
                'See You Tomorrow — The Lawns',
                buildReminderEmail($booking)
            );
            break;

        case 'upsell':
            $sent = sendEmail(
                $booking['email'],
                $booking['name'],
                'Make Your Visit Extra Special — The Lawns',
                buildUpsellEmail($booking)
            );
            break;

        case 'followup':
            $sent = sendEmail(
                $booking['email'],
                $booking['name'],
                'Thank You for Visiting — The Lawns',
                buildFollowupEmail($booking)
            );
            break;
    }

    // ── Mark the step as done in the database ───────────────
    if ($sent) {
        $conn->query("UPDATE automations SET $step = 1 WHERE booking_id = $booking_id");
        $conn->query(
            "INSERT INTO message_log (booking_id, channel, type, status) 
             VALUES ($booking_id, 'email', '$step', 'sent')"
        );
    }

    echo json_encode([
        'success' => $sent,
        'step'    => $step,
        'email'   => $booking['email'],
    ]);
}
?>
