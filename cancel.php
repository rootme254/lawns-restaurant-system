<?php
require __DIR__ . '/api/db.php';
header('Content-Type: text/html; charset=utf-8');

$token    = $_GET['token'] ?? '';
$booking  = null;
$status   = ''; // pending | success | error | expired | already_cancelled

if ($token) {
    $safe = $conn->real_escape_string($token);
    $res  = $conn->query("SELECT * FROM bookings WHERE cancel_token = '$safe'");
    $booking = $res ? $res->fetch_assoc() : null;

    if (!$booking) {
        $status = 'expired';
    } elseif ($booking['status'] === 'cancelled') {
        $status = 'already_cancelled';
    } elseif (isset($_POST['confirm_cancel'])) {
        // Do the cancellation
        $id = (int)$booking['id'];
        $conn->query("UPDATE bookings SET status='cancelled', cancelled_at=NOW() WHERE id=$id");
        $booking['status'] = 'cancelled';
        $status = 'success';
    } else {
        $status = 'pending';
    }
}

function niceDate($d) { return $d ? date('l, F j, Y', strtotime($d)) : ''; }
function niceTime($t) { return $t ? date('g:i A', strtotime($t)) : ''; }

// Days until booking
$daysUntil = $booking ? (int)floor((strtotime($booking['date']) - time()) / 86400) : 0;
$lateCancellation = $daysUntil < 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Cancel Booking — The Lawns</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,400&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    :root{
      --bg:#fdf8f0;--bg-soft:#faf4e8;--bg-card:#ffffff;
      --navy:#1a2535;--gold:#c9a84c;--gold-l:#e8c97a;--gold-d:#a07830;--gold-bg:#fdf3dc;
      --text:#1a2535;--text-l:#4a5568;--text-ll:#8a96a8;--border:#e8dfc8;
      --green:#27764a;--green-bg:#edf7f2;--red:#c0392b;--red-bg:#fdf0ef;
      --shadow:rgba(26,37,53,0.08);
    }
    html,body{min-height:100vh;width:100%;background:var(--bg);font-family:'DM Sans',sans-serif;color:var(--text)}
    body::before{content:'';position:fixed;inset:0;background:radial-gradient(ellipse 80% 60% at 10% 10%,#f5e9cc44 0%,transparent 60%);pointer-events:none;z-index:0}
    .page{position:relative;z-index:1;min-height:100vh;display:flex;flex-direction:column;align-items:center;padding:40px 20px 60px}
    .logo{text-align:center;margin-bottom:28px}
    .logo-circle{width:56px;height:56px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;font-size:24px;margin:0 auto 10px;box-shadow:0 4px 20px #c9a84c55}
    .logo-name{font-family:'Playfair Display',serif;font-size:20px;font-weight:900;color:var(--navy);letter-spacing:2.5px}
    .logo-sub{font-size:9px;color:var(--text-ll);letter-spacing:4px;margin-top:3px}
    .card{background:var(--bg-card);border:1px solid var(--border);border-radius:20px;box-shadow:0 4px 40px var(--shadow);width:100%;max-width:500px;overflow:hidden}
    .card-hero{background:linear-gradient(135deg,var(--navy) 0%,#243550 100%);padding:28px;text-align:center;position:relative;overflow:hidden}
    .card-hero::before{content:'';position:absolute;top:-40px;right:-40px;width:130px;height:130px;border-radius:50%;background:#c9a84c18;pointer-events:none}
    .hero-icon{font-size:40px;margin-bottom:12px}
    .hero-label{font-size:9px;letter-spacing:3px;color:var(--gold-l);font-weight:600;margin-bottom:5px;position:relative;z-index:1}
    .hero-title{font-family:'Playfair Display',serif;font-size:22px;font-weight:900;color:#fff;position:relative;z-index:1}
    .card-body{padding:26px 28px 30px}
    .section-label{font-size:9px;font-weight:700;letter-spacing:2.5px;color:var(--gold-d);margin-bottom:12px;text-transform:uppercase}
    .detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:20px}
    .detail-item{background:var(--bg-soft);border:1px solid var(--border);border-radius:10px;padding:12px 14px}
    .detail-icon{font-size:16px;margin-bottom:4px}
    .detail-label{font-size:9px;color:var(--text-ll);font-weight:700;letter-spacing:1.5px;margin-bottom:2px;text-transform:uppercase}
    .detail-value{font-size:13px;font-weight:600;color:var(--text)}
    .detail-value.gold{color:var(--gold-d)}
    .divider{border:none;border-top:1px solid var(--border);margin:18px 0}
    .warning-box{background:var(--red-bg);border:1px solid #c0392b33;border-radius:10px;padding:14px 16px;margin-bottom:16px;font-size:13px;color:var(--red);line-height:1.6}
    .warning-box strong{font-weight:700}
    .notice-box{background:var(--gold-bg);border:1px solid var(--gold);border-left:4px solid var(--gold);border-radius:0 10px 10px 0;padding:12px 16px;margin-bottom:16px;font-size:12px;color:var(--gold-d);line-height:1.6}
    .btn-danger{display:block;width:100%;background:var(--red);color:#fff;border:none;border-radius:10px;padding:13px;font-size:14px;font-weight:700;font-family:'DM Sans',sans-serif;cursor:pointer;transition:all .2s;margin-bottom:10px}
    .btn-danger:hover{background:#a0281e;transform:translateY(-1px)}
    .btn-safe{display:block;width:100%;background:transparent;color:var(--gold-d);border:1.5px solid var(--gold);border-radius:10px;padding:11px;font-size:14px;font-weight:600;font-family:'DM Sans',sans-serif;cursor:pointer;transition:all .2s;text-decoration:none;text-align:center}
    .btn-safe:hover{background:var(--gold-bg)}
    .success-icon{font-size:56px;text-align:center;margin:0 auto 16px;display:block}
    .success-title{font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:var(--navy);text-align:center;margin-bottom:8px}
    .success-sub{font-size:13px;color:var(--text-l);text-align:center;line-height:1.7;margin-bottom:20px}
    .footer{margin-top:24px;text-align:center;color:var(--text-ll);font-size:12px;line-height:1.9}
    .footer strong{color:var(--gold-d)}
    .footer a{color:var(--gold-d);text-decoration:none}
    @media(max-width:480px){.detail-grid{grid-template-columns:1fr}}
  </style>
</head>
<body>
<div class="page">

  <div class="logo">
    <div class="logo-circle">🍽️</div>
    <div class="logo-name">THE LAWNS</div>
    <div class="logo-sub">RESTAURANT · NAIROBI</div>
  </div>

  <div class="card">

    <?php if ($status === 'success'): ?>
    <!-- CANCELLED SUCCESSFULLY -->
    <div class="card-hero">
      <div class="hero-label">BOOKING CANCELLED</div>
      <div class="hero-title">Cancellation Confirmed</div>
    </div>
    <div class="card-body" style="text-align:center">
      <div style="font-size:56px;margin-bottom:16px">🙏</div>
      <div class="success-title">We're sorry to see you go</div>
      <div class="success-sub">
        Your booking for <strong><?= htmlspecialchars($booking['name']) ?></strong> on
        <strong><?= niceDate($booking['date']) ?></strong> has been cancelled.<br><br>
        We hope to welcome you another time. If you'd like to rebook, we're always here!
      </div>
      <a href="book.php" class="btn-safe">Make a New Booking</a>
    </div>

    <?php elseif ($status === 'already_cancelled'): ?>
    <!-- ALREADY CANCELLED -->
    <div class="card-hero">
      <div class="hero-label">BOOKING STATUS</div>
      <div class="hero-title">Already Cancelled</div>
    </div>
    <div class="card-body" style="text-align:center">
      <div style="font-size:48px;margin-bottom:16px">ℹ️</div>
      <div class="success-title">This booking was already cancelled</div>
      <div class="success-sub">No further action is needed.</div>
      <a href="book.php" class="btn-safe" style="margin-top:8px">Make a New Booking</a>
    </div>

    <?php elseif ($status === 'expired'): ?>
    <!-- TOKEN NOT FOUND -->
    <div class="card-hero">
      <div class="hero-label">CANCELLATION</div>
      <div class="hero-title">Link Not Found</div>
    </div>
    <div class="card-body" style="text-align:center">
      <div style="font-size:48px;margin-bottom:16px">🔍</div>
      <div class="success-title">Invalid cancellation link</div>
      <div class="success-sub">This link may have expired or is invalid. Please contact us directly to cancel.</div>
      <a href="tel:+254700000000" class="btn-safe" style="margin-top:8px">📞 Call Us to Cancel</a>
    </div>

    <?php elseif ($status === 'pending' && $booking): ?>
    <!-- CONFIRMATION STEP -->
    <div class="card-hero">
      <div class="hero-label">CANCEL RESERVATION</div>
      <div class="hero-title">Are you sure?</div>
    </div>
    <div class="card-body">

      <div class="section-label">Booking to Cancel</div>
      <div class="detail-grid">
        <div class="detail-item">
          <div class="detail-icon">📅</div>
          <div class="detail-label">Date</div>
          <div class="detail-value"><?= niceDate($booking['date']) ?></div>
        </div>
        <div class="detail-item">
          <div class="detail-icon">🕐</div>
          <div class="detail-label">Time</div>
          <div class="detail-value gold"><?= niceTime($booking['time']) ?></div>
        </div>
        <div class="detail-item">
          <div class="detail-icon">👥</div>
          <div class="detail-label">Guests</div>
          <div class="detail-value"><?= htmlspecialchars($booking['guests']) ?></div>
        </div>
        <div class="detail-item">
          <div class="detail-icon">📋</div>
          <div class="detail-label">Reference</div>
          <div class="detail-value">#LAWNS-<?= str_pad($booking['id'],4,'0',STR_PAD_LEFT) ?></div>
        </div>
      </div>

      <?php if ($lateCancellation): ?>
      <div class="warning-box">
        ⚠️ <strong>Late Cancellation:</strong> Your booking is within 24 hours. Late cancellations may affect your ability to book during peak times in future.
      </div>
      <?php else: ?>
      <div class="notice-box">
        ✅ Free cancellation — your booking is more than 24 hours away.
      </div>
      <?php endif; ?>

      <form method="POST">
        <button type="submit" name="confirm_cancel" class="btn-danger">
          Yes, Cancel My Booking
        </button>
        <a href="booking-confirmation.php?id=<?= $booking['id'] ?>" class="btn-safe">
          No, Keep My Booking
        </a>
      </form>
    </div>

    <?php else: ?>
    <!-- NO TOKEN -->
    <div class="card-hero">
      <div class="hero-label">CANCELLATION</div>
      <div class="hero-title">No Booking Found</div>
    </div>
    <div class="card-body" style="text-align:center">
      <div style="font-size:48px;margin-bottom:16px">📋</div>
      <div class="success-sub">Please use the cancellation link from your confirmation email, or contact us directly.</div>
      <a href="tel:+254700000000" class="btn-safe" style="margin-top:16px">📞 Call Us</a>
    </div>
    <?php endif; ?>

  </div>

  <div class="footer">
    <strong>The Lawns Restaurant</strong> · Nairobi, Kenya<br>
    <a href="tel:+254700000000">📞 +254 700 000 000</a>
  </div>
</div>
</body>
</html>
