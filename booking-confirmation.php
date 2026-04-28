<?php
require __DIR__ . '/api/db.php';
header('Content-Type: text/html; charset=utf-8'); // override db.php's application/json
$id      = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$booking = null;
if ($id > 0) {
    $r       = $conn->query("SELECT * FROM bookings WHERE id = $id");
    $booking = $r ? $r->fetch_assoc() : null;
}
$name     = $booking ? htmlspecialchars($booking['name'])     : 'Guest';
$date     = $booking ? date('l, F j, Y', strtotime($booking['date'])) : '—';
$time     = $booking ? date('g:i A',     strtotime($booking['time'])) : '—';
$guests   = $booking ? htmlspecialchars($booking['guests'])   : '—';
$occasion = $booking ? htmlspecialchars($booking['occasion']) : '—';
$ref      = $booking ? '#LAWNS-' . str_pad($booking['id'], 4, '0', STR_PAD_LEFT) : '—';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Booking Confirmed — The Lawns</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,400&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{--bg:#fdf8f0;--bgs:#faf4e8;--navy:#1a2535;--gold:#c9a84c;--gold-d:#a07830;--gold-l:#e8c97a;--text:#1a2535;--textl:#4a5568;--textll:#8a96a8;--border:#e8dfc8;--green:#27764a;--green-bg:#edf7f2}
html,body{min-height:100vh;background:var(--bg);font-family:'DM Sans',sans-serif;color:var(--text)}
.page{min-height:100vh;display:flex;flex-direction:column;align-items:center;padding:40px 20px 60px}
.logo{text-align:center;margin-bottom:28px}
.lc{width:60px;height:60px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;font-size:26px;margin:0 auto 10px;box-shadow:0 4px 20px #c9a84c55}
.ln{font-family:'Playfair Display',serif;font-size:22px;font-weight:900;color:var(--navy);letter-spacing:2.5px}
.ls{font-size:9px;color:var(--textll);letter-spacing:4px;margin-top:3px}
.card{background:#fff;border:1px solid var(--border);border-radius:20px;box-shadow:0 4px 40px rgba(26,37,53,.09);width:100%;max-width:520px;overflow:hidden}
.hero{background:linear-gradient(135deg,#1a2535,#243550);padding:32px 28px;text-align:center;position:relative;overflow:hidden}
.hero::before{content:'';position:absolute;top:-40px;right:-40px;width:150px;height:150px;border-radius:50%;background:#c9a84c18;pointer-events:none}
.hb{width:68px;height:68px;border-radius:50%;background:var(--green-bg);border:3px solid var(--green);display:flex;align-items:center;justify-content:center;font-size:30px;margin:0 auto 16px;position:relative;z-index:1}
.hl{font-size:9px;letter-spacing:3px;color:var(--gold-l);font-weight:600;margin-bottom:5px;position:relative;z-index:1}
.ht{font-family:'Playfair Display',serif;font-size:26px;font-weight:900;color:#fff;position:relative;z-index:1}
.hn{font-family:'Playfair Display',serif;font-style:italic;font-size:15px;color:var(--gold-l);margin-top:6px;position:relative;z-index:1}
.dl{width:56px;height:2px;background:linear-gradient(90deg,transparent,#c9a84c,transparent);margin:14px auto 0;position:relative;z-index:1}
.body{padding:26px 28px 30px}
.sl{font-size:9px;font-weight:700;letter-spacing:2.5px;color:var(--gold-d);margin-bottom:14px;text-transform:uppercase}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:22px}
.di{background:var(--bgs);border:1px solid var(--border);border-radius:12px;padding:13px 14px}
.di-full{grid-column:1/-1}
.dico{font-size:17px;margin-bottom:5px}
.dil{font-size:9px;color:var(--textll);font-weight:700;letter-spacing:1.5px;margin-bottom:3px;text-transform:uppercase}
.div{font-size:13px;font-weight:600;color:var(--text)}
.div.g{color:var(--gold-d)}
hr{border:none;border-top:1px solid var(--border);margin:20px 0}
.bp{display:block;width:100%;background:var(--gold);color:#fff;border-radius:10px;padding:13px;font-size:14px;font-weight:700;text-align:center;text-decoration:none;margin-bottom:10px;box-shadow:0 4px 14px #c9a84c44}
.bo{display:block;width:100%;background:transparent;color:var(--gold-d);border:1.5px solid var(--gold);border-radius:10px;padding:11px;font-size:13px;font-weight:600;text-align:center;text-decoration:none}
.foot{margin-top:26px;text-align:center;color:var(--textll);font-size:12px;line-height:2}
.foot strong{color:var(--gold-d)}
.foot a{color:var(--gold-d);text-decoration:none}
@media(max-width:480px){.grid{grid-template-columns:1fr}.di-full{grid-column:1}}
</style>
</head>
<body>
<div class="page">
  <div class="logo">
    <div class="lc">🍽️</div>
    <div class="ln">THE LAWNS</div>
    <div class="ls">RESTAURANT · NAIROBI</div>
  </div>
  <div class="card">
    <div class="hero">
      <div class="hb">✅</div>
      <div class="hl">RESERVATION CONFIRMED</div>
      <div class="ht">You're all set!</div>
      <div class="hn">Welcome, <?php echo $name; ?></div>
      <div class="dl"></div>
    </div>
    <div class="body">
      <div class="sl">Booking Details</div>
      <div class="grid">
        <div class="di">
          <div class="dico">📅</div>
          <div class="dil">Date</div>
          <div class="div"><?php echo $date; ?></div>
        </div>
        <div class="di">
          <div class="dico">🕐</div>
          <div class="dil">Time</div>
          <div class="div g"><?php echo $time; ?></div>
        </div>
        <div class="di">
          <div class="dico">👥</div>
          <div class="dil">Guests</div>
          <div class="div"><?php echo $guests; ?></div>
        </div>
        <div class="di">
          <div class="dico">🎉</div>
          <div class="dil">Occasion</div>
          <div class="div g"><?php echo $occasion; ?></div>
        </div>
        <div class="di di-full">
          <div class="dico">📋</div>
          <div class="dil">Booking Reference</div>
          <div class="div"><?php echo $ref; ?></div>
        </div>
      </div>
      <hr>
      <a href="#" class="bp">🏡 Visit The Lawns Online</a>
      <a href="tel:+254700000000" class="bo">📞 Call Us to Modify Booking</a>
    </div>
  </div>
  <div class="foot">
    <strong>The Lawns Restaurant</strong><br>
    Nairobi, Kenya · <a href="mailto:reservations@thelawns.co.ke">reservations@thelawns.co.ke</a><br>
    We look forward to welcoming you! 🌿
  </div>
</div>
</body>
</html>
