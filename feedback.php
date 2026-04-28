<?php
// ── feedback.php v2 — with Google Reviews auto-send ───────────────
require __DIR__ . '/api/db.php';
require __DIR__ . '/api/mailer.php';

header('Content-Type: text/html; charset=utf-8');

$booking_id = (int)($_GET['id'] ?? 0);
$submitted  = false;
$error      = '';
$booking    = null;

// Load google reviews URL from settings
$r = $conn->query("SELECT `value` FROM settings WHERE `key`='google_reviews_url'");
$googleReviewsUrl = $r ? $r->fetch_assoc()['value'] : '';

if ($booking_id) {
    $r       = $conn->query("SELECT * FROM bookings WHERE id = $booking_id");
    $booking = $r->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = htmlspecialchars($_POST['name']      ?? '');
    $email     = htmlspecialchars($_POST['email']     ?? '');
    $rating    = (int)($_POST['rating']    ?? 5);
    $food      = (int)($_POST['food']      ?? 5);
    $service   = (int)($_POST['service']   ?? 5);
    $ambience  = (int)($_POST['ambience']  ?? 5);
    $comment   = htmlspecialchars($_POST['comment']   ?? '');
    $recommend = isset($_POST['recommend']) ? 1 : 0;
    $bid       = (int)($_POST['booking_id'] ?? 0);

    if ($name && $email && $rating) {
        $stmt = $conn->prepare(
            "INSERT INTO feedback (booking_id,name,email,rating,food,service,ambience,comment,recommend)
             VALUES (?,?,?,?,?,?,?,?,?)"
        );
        $stmt->bind_param("issiiiiisi", $bid,$name,$email,$rating,$food,$service,$ambience,$comment,$recommend);

        if ($stmt->execute()) {
            $submitted = true;

            // ── Send Google Reviews email for 4 or 5 star ratings ────
            if ($rating >= 4 && !empty($googleReviewsUrl) && !empty($email)) {
                $googleBody = buildGoogleReviewEmail($name, $googleReviewsUrl);
                try {
                    sendEmail($email, $name, 'Share Your Experience on Google — The Lawns', $googleBody);
                    // Mark as sent
                    $fid = $conn->insert_id;
                    $conn->query("UPDATE feedback SET google_review_sent=1 WHERE id=$fid");
                } catch (\Throwable $e) {
                    error_log('Google review email failed: ' . $e->getMessage());
                }
            }
        } else {
            $error = 'Could not save feedback. Please try again.';
        }
    } else {
        $error = 'Please fill in all required fields.';
    }
}

function buildGoogleReviewEmail($name, $url) {
    $content = '
        <h2 style="color:#c9a84c;font-family:Georgia,serif;margin:0 0 8px">Thank You for Your Kind Words! 🌟</h2>
        <p style="color:#4a5568;margin:0 0 14px">Hi <strong>'.htmlspecialchars($name).'</strong>, we are so glad you enjoyed your experience at The Lawns!</p>
        <p style="color:#4a5568;margin:0 0 14px">Would you mind sharing your experience on Google? It only takes 30 seconds and makes a huge difference for us:</p>
        <div style="background:#fdf3dc;border:1px solid #c9a84c;border-radius:10px;padding:16px;text-align:center;margin-bottom:16px">
            <p style="color:#a07830;font-size:22px;margin:0 0 4px">⭐⭐⭐⭐⭐</p>
            <p style="color:#a07830;font-weight:bold;margin:0">Your review helps other guests discover us!</p>
        </div>
        <div style="text-align:center;margin:14px 0">
            <a href="'.$url.'" style="display:inline-block;background:#c9a84c;color:#fff;padding:14px 28px;border-radius:8px;font-weight:bold;text-decoration:none;font-size:15px">
                📝 Write a Google Review
            </a>
        </div>
        <p style="color:#8a96a8;font-size:11px;text-align:center;margin-top:12px">Takes less than 30 seconds · Your feedback means the world to us</p>';
    return emailWrap($content);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Share Your Feedback — The Lawns</title>
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: 'Segoe UI',Arial,sans-serif; background:#faf4e8; padding:20px; }
    .card { background:#fff; border:1px solid #e8dfc8; border-radius:16px; max-width:540px; margin:0 auto; overflow:hidden; }
    .header { background:linear-gradient(135deg,#1a2535,#2d3f55); padding:28px; text-align:center; }
    .header h1 { font-family:Georgia,serif; color:#c9a84c; font-size:22px; }
    .header p { color:#8a9ab8; font-size:12px; margin-top:5px; }
    .body { padding:28px; }
    .stars { display:flex; gap:8px; margin:8px 0 16px; }
    .stars input { display:none; }
    .stars label { font-size:28px; cursor:pointer; color:#ddd; transition:color 0.2s; }
    .stars input:checked ~ label,
    .stars label:hover,
    .stars label:hover ~ label { color:#c9a84c; }
    .stars { flex-direction: row-reverse; justify-content: flex-end; }
    .form-group { margin-bottom:16px; }
    label.field { display:block; font-size:12px; font-weight:600; color:#8a96a8; letter-spacing:1px; text-transform:uppercase; margin-bottom:6px; }
    input, textarea, select { width:100%; padding:10px 12px; border:1px solid #e8dfc8; border-radius:8px; font-size:14px; font-family:inherit; background:#faf4e8; }
    input:focus, textarea:focus { outline:none; border-color:#c9a84c; background:#fff; }
    .cat-grid { display:grid; grid-template-columns:1fr 1fr 1fr; gap:10px; }
    .cat-item { text-align:center; }
    .cat-item label { font-size:11px; color:#8a96a8; display:block; margin-bottom:4px; }
    .cat-item select { text-align:center; }
    .btn { width:100%; background:#c9a84c; color:#fff; border:none; padding:14px; border-radius:10px; font-size:15px; font-weight:600; cursor:pointer; margin-top:8px; }
    .btn:hover { background:#a07830; }
    .success { text-align:center; padding:40px 28px; }
    .success h2 { color:#27764a; font-family:Georgia,serif; margin-bottom:12px; }
    .success p { color:#4a5568; font-size:14px; line-height:1.6; }
    .google-box { background:#fdf3dc; border:1px solid #c9a84c; border-radius:10px; padding:16px; margin-top:16px; text-align:center; }
    .google-btn { display:inline-block; background:#c9a84c; color:#fff; padding:12px 24px; border-radius:8px; font-weight:bold; text-decoration:none; margin-top:8px; }
    .error { background:#fdf0ef; color:#c0392b; padding:10px 14px; border-radius:8px; margin-bottom:16px; font-size:13px; }
  </style>
</head>
<body>
<div class="card">
  <div class="header">
    <div style="font-size:32px;margin-bottom:8px">🍽️</div>
    <h1>THE LAWNS</h1>
    <p>RESTAURANT · NAIROBI</p>
  </div>

  <?php if ($submitted): ?>
  <div class="success">
    <div style="font-size:48px;margin-bottom:12px">⭐</div>
    <h2>Thank You!</h2>
    <p>Your feedback means a lot to us.<br>We look forward to welcoming you back soon!</p>
    <?php if (!empty($googleReviewsUrl)): ?>
    <div class="google-box">
      <p style="color:#a07830;font-weight:bold;margin-bottom:4px">Love The Lawns? 🌟</p>
      <p style="color:#4a5568;font-size:13px">Share your experience on Google — it helps us grow!</p>
      <a href="<?= htmlspecialchars($googleReviewsUrl) ?>" class="google-btn" target="_blank">📝 Write a Google Review</a>
    </div>
    <?php endif; ?>
  </div>

  <?php else: ?>
  <div class="body">
    <h2 style="color:#1a2535;font-family:Georgia,serif;margin-bottom:4px">How was your visit?</h2>
    <p style="color:#8a96a8;font-size:13px;margin-bottom:20px">Your honest feedback helps us improve.</p>

    <?php if ($error): ?>
      <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
      <input type="hidden" name="booking_id" value="<?= $booking_id ?>">

      <div class="form-group">
        <label class="field">Overall Rating *</label>
        <div class="stars">
          <?php for ($i = 5; $i >= 1; $i--): ?>
            <input type="radio" name="rating" id="star<?=$i?>" value="<?=$i?>" <?=$i===5?'checked':''?>>
            <label for="star<?=$i?>">★</label>
          <?php endfor; ?>
        </div>
      </div>

      <div class="form-group">
        <label class="field">Category Ratings</label>
        <div class="cat-grid">
          <?php foreach (['food'=>'Food','service'=>'Service','ambience'=>'Ambience'] as $k=>$l): ?>
          <div class="cat-item">
            <label><?=$l?></label>
            <select name="<?=$k?>">
              <?php for ($i=5;$i>=1;$i--): ?>
                <option value="<?=$i?>" <?=$i===5?'selected':''?>><?=$i?> ★</option>
              <?php endfor; ?>
            </select>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="form-group">
        <label class="field">Full Name *</label>
        <input type="text" name="name" required value="<?= htmlspecialchars($booking['name'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label class="field">Email *</label>
        <input type="email" name="email" required value="<?= htmlspecialchars($booking['email'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label class="field">Your Comments</label>
        <textarea name="comment" rows="3" placeholder="Tell us about your experience..."></textarea>
      </div>

      <div class="form-group" style="display:flex;align-items:center;gap:10px">
        <input type="checkbox" name="recommend" id="rec" checked style="width:auto">
        <label for="rec" style="color:#4a5568;font-size:14px">I would recommend The Lawns to a friend</label>
      </div>

      <button type="submit" class="btn">Submit Feedback ✓</button>
    </form>
  </div>
  <?php endif; ?>
</div>
</body>
</html>
