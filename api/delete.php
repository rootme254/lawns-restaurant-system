<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'DELETE' || $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data       = json_decode(file_get_contents('php://input'), true);
    $booking_id = (int)($data['booking_id'] ?? 0);

    if ($booking_id <= 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid booking ID']);
        exit;
    }

    // Delete from all related tables first, then bookings
    $conn->query("DELETE FROM message_log  WHERE booking_id = $booking_id");
    $conn->query("DELETE FROM automations  WHERE booking_id = $booking_id");
    $conn->query("DELETE FROM subscribers  WHERE booking_id = $booking_id");
    $conn->query("DELETE FROM bookings     WHERE id         = $booking_id");

    $deleted = $conn->affected_rows > 0;
    echo json_encode(['success' => $deleted]);
}
?>
