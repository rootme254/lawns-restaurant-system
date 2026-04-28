<?php
require 'db.php';

$out = [];

// ── Total bookings ────────────────────────────────────────────────
$r = $conn->query("SELECT COUNT(*) AS total FROM bookings WHERE status != 'cancelled'");
$out['total_bookings'] = (int)$r->fetch_assoc()['total'];

// ── This month ────────────────────────────────────────────────────
$r = $conn->query("SELECT COUNT(*) AS cnt FROM bookings WHERE MONTH(date)=MONTH(CURDATE()) AND YEAR(date)=YEAR(CURDATE()) AND status!='cancelled'");
$out['this_month'] = (int)$r->fetch_assoc()['cnt'];

// ── Total guests served ───────────────────────────────────────────
$r = $conn->query("SELECT SUM(guests) AS total FROM bookings WHERE status!='cancelled'");
$out['total_guests'] = (int)($r->fetch_assoc()['total'] ?? 0);

// ── Busiest days of week ──────────────────────────────────────────
$r = $conn->query("SELECT DAYNAME(date) AS day, COUNT(*) AS cnt FROM bookings WHERE status!='cancelled' GROUP BY DAYNAME(date), DAYOFWEEK(date) ORDER BY DAYOFWEEK(date)");
$out['by_day'] = [];
while ($row = $r->fetch_assoc()) $out['by_day'][] = $row;

// ── Peak hours ────────────────────────────────────────────────────
$r = $conn->query("SELECT HOUR(time) AS hour, COUNT(*) AS cnt FROM bookings WHERE status!='cancelled' GROUP BY HOUR(time) ORDER BY hour");
$out['by_hour'] = [];
while ($row = $r->fetch_assoc()) $out['by_hour'][] = ['hour' => (int)$row['hour'], 'cnt' => (int)$row['cnt']];

// ── Occasions breakdown ───────────────────────────────────────────
$r = $conn->query("SELECT occasion, COUNT(*) AS cnt FROM bookings WHERE status!='cancelled' AND occasion IS NOT NULL AND occasion!='' AND occasion!='None' GROUP BY occasion ORDER BY cnt DESC");
$out['by_occasion'] = [];
while ($row = $r->fetch_assoc()) $out['by_occasion'][] = $row;

// ── Last 30 days daily bookings ───────────────────────────────────
$r = $conn->query("SELECT DATE_FORMAT(date,'%b %d') AS label, date, COUNT(*) AS cnt FROM bookings WHERE date >= DATE_SUB(CURDATE(),INTERVAL 30 DAY) AND status!='cancelled' GROUP BY date ORDER BY date");
$out['last_30'] = [];
while ($row = $r->fetch_assoc()) $out['last_30'][] = $row;

// ── Cancellation rate ─────────────────────────────────────────────
$r = $conn->query("SELECT COUNT(*) AS cnt FROM bookings WHERE status='cancelled'");
$cancelled = (int)$r->fetch_assoc()['cnt'];
$r = $conn->query("SELECT COUNT(*) AS cnt FROM bookings");
$total_all = (int)$r->fetch_assoc()['cnt'];
$out['cancellation_rate'] = $total_all > 0 ? round($cancelled / $total_all * 100, 1) : 0;

// ── Deposit required count ────────────────────────────────────────
$r = $conn->query("SELECT COUNT(*) AS cnt FROM bookings WHERE deposit_required=1 AND status!='cancelled'");
$out['deposit_required'] = (int)($r->fetch_assoc()['cnt'] ?? 0);

// ── Top occasions (with colours for chart) ────────────────────────
$colors = ['#c9a84c','#1a2535','#27764a','#e8c97a','#a07830','#4a5568'];
foreach ($out['by_occasion'] as $i => &$o) {
    $o['color'] = $colors[$i % count($colors)];
}
unset($o);

echo json_encode($out);
?>
