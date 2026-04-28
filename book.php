<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Reserve a Table — The Lawns</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    :root{
      --bg:#fdf8f0;--bg-soft:#faf4e8;--bg-card:#ffffff;
      --navy:#1a2535;--gold:#c9a84c;--gold-l:#e8c97a;--gold-d:#a07830;--gold-bg:#fdf3dc;
      --text:#1a2535;--text-l:#4a5568;--text-ll:#8a96a8;
      --border:#e8dfc8;--green:#27764a;--green-bg:#edf7f2;
      --red:#c0392b;--red-bg:#fdf0ef;
      --shadow:rgba(26,37,53,0.08);
    }
    html,body{min-height:100vh;width:100%;background:var(--bg);font-family:'DM Sans',sans-serif;color:var(--text)}
    body::before{content:'';position:fixed;inset:0;background:radial-gradient(ellipse 80% 60% at 10% 10%,#f5e9cc44 0%,transparent 60%),radial-gradient(ellipse 60% 50% at 90% 90%,#e8d5aa22 0%,transparent 60%);pointer-events:none;z-index:0}

    .page{position:relative;z-index:1;min-height:100vh;display:flex;flex-direction:column;align-items:center;padding:40px 20px 60px}

    /* Logo */
    .logo{text-align:center;margin-bottom:32px;animation:fadeDown .5s ease both}
    .logo-circle{width:64px;height:64px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;font-size:28px;margin:0 auto 12px;box-shadow:0 4px 24px #c9a84c55}
    .logo-name{font-family:'Playfair Display',serif;font-size:24px;font-weight:900;color:var(--navy);letter-spacing:2.5px}
    .logo-sub{font-size:10px;color:var(--text-ll);letter-spacing:4px;margin-top:3px}
    .logo-tagline{font-family:'Playfair Display',serif;font-style:italic;font-size:14px;color:var(--gold-d);margin-top:8px}

    /* Card */
    .card{background:var(--bg-card);border:1px solid var(--border);border-radius:20px;box-shadow:0 4px 40px var(--shadow);width:100%;max-width:580px;overflow:hidden;animation:fadeUp .5s .1s ease both}
    .card-header{background:linear-gradient(135deg,var(--navy) 0%,#243550 100%);padding:28px 32px;position:relative;overflow:hidden}
    .card-header::before{content:'';position:absolute;top:-40px;right:-40px;width:160px;height:160px;border-radius:50%;background:#c9a84c18;pointer-events:none}
    .card-header-label{font-size:10px;letter-spacing:3px;color:var(--gold-l);font-weight:600;margin-bottom:5px;position:relative;z-index:1}
    .card-header-title{font-family:'Playfair Display',serif;font-size:22px;font-weight:900;color:#fff;position:relative;z-index:1}
    .card-header-sub{font-size:12px;color:#8a9ab8;margin-top:5px;position:relative;z-index:1}
    .card-body{padding:28px 32px 32px}

    /* Form */
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
    .form-grid .full{grid-column:1/-1}
    .field label{display:block;font-size:10px;font-weight:700;letter-spacing:1.5px;color:var(--text-l);margin-bottom:6px;text-transform:uppercase}
    .field input,.field select,.field textarea{width:100%;background:var(--bg-soft);border:1.5px solid var(--border);border-radius:8px;padding:11px 14px;color:var(--text);font-size:14px;outline:none;font-family:'DM Sans',sans-serif;transition:border-color .15s}
    .field input:focus,.field select:focus,.field textarea:focus{border-color:var(--gold)}
    .field textarea{resize:vertical;min-height:80px}

    /* Deposit notice */
    .deposit-notice{display:none;background:var(--gold-bg);border:1px solid var(--gold);border-radius:10px;padding:12px 16px;margin-top:14px}
    .deposit-notice.show{display:flex;gap:10px;align-items:flex-start}
    .deposit-notice .icon{font-size:18px;flex-shrink:0}
    .deposit-notice .text{font-size:12px;color:var(--gold-d);line-height:1.6}
    .deposit-notice strong{font-weight:700}

    /* Auto triggers preview */
    .triggers{background:var(--bg-soft);border:1px solid var(--border);border-radius:10px;padding:14px 16px;margin-top:16px}
    .triggers-label{font-size:9px;font-weight:700;letter-spacing:2px;color:var(--gold-d);margin-bottom:10px}
    .trigger-row{display:flex;align-items:center;gap:10px;padding:6px 0;border-bottom:1px solid var(--border)}
    .trigger-row:last-child{border-bottom:none}
    .trigger-icon{font-size:15px}
    .trigger-text{flex:1;font-size:12px;font-weight:600;color:var(--text)}
    .trigger-desc{font-size:11px;color:var(--text-ll)}
    .badge{font-size:9px;font-weight:700;padding:3px 8px;border-radius:20px;text-transform:uppercase;letter-spacing:.5px}
    .badge-green{background:var(--green-bg);color:var(--green);border:1px solid #27764a33}
    .badge-gold{background:var(--gold-bg);color:var(--gold-d);border:1px solid #c9a84c33}
    .badge-gray{background:#f0eee8;color:var(--text-ll);border:1px solid var(--border)}

    /* Button */
    .btn{display:block;width:100%;background:var(--gold);color:#fff;border:none;border-radius:10px;padding:14px;font-size:15px;font-weight:700;font-family:'DM Sans',sans-serif;cursor:pointer;box-shadow:0 4px 16px #c9a84c44;transition:all .2s;margin-top:18px;letter-spacing:.3px}
    .btn:hover{background:var(--gold-d);transform:translateY(-1px);box-shadow:0 6px 22px #c9a84c55}
    .btn:disabled{opacity:.6;cursor:not-allowed;transform:none}

    /* Error / success */
    .alert{border-radius:10px;padding:12px 16px;font-size:13px;font-weight:500;margin-bottom:16px;display:none}
    .alert.show{display:flex;gap:8px;align-items:center}
    .alert-error{background:var(--red-bg);border:1px solid #c0392b33;color:var(--red)}
    .alert-success{background:var(--green-bg);border:1px solid #27764a33;color:var(--green)}

    /* Success screen */
    .success-screen{display:none;text-align:center;padding:40px 28px}
    .success-screen.show{display:block}
    .success-circle{width:80px;height:80px;border-radius:50%;background:var(--green-bg);border:3px solid var(--green);display:flex;align-items:center;justify-content:center;font-size:36px;margin:0 auto 20px}
    .success-title{font-family:'Playfair Display',serif;font-size:26px;font-weight:700;color:var(--navy);margin-bottom:8px}
    .success-sub{font-size:14px;color:var(--text-l);line-height:1.7;margin-bottom:6px}
    .success-ref{font-size:13px;color:var(--gold-d);font-weight:600;margin-bottom:24px}
    .btn-outline{display:inline-block;background:transparent;color:var(--gold-d);border:1.5px solid var(--gold);border-radius:10px;padding:11px 28px;font-size:14px;font-weight:600;font-family:'DM Sans',sans-serif;cursor:pointer;transition:all .2s;text-decoration:none}
    .btn-outline:hover{background:var(--gold-bg)}

    /* Footer */
    .footer{margin-top:28px;text-align:center;color:var(--text-ll);font-size:12px;line-height:1.9;animation:fadeUp .5s .3s ease both}
    .footer strong{color:var(--gold-d)}
    .footer a{color:var(--gold-d);text-decoration:none}

    @keyframes fadeDown{from{opacity:0;transform:translateY(-14px)}to{opacity:1;transform:translateY(0)}}
    @keyframes fadeUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}

    @media(max-width:520px){
      .form-grid{grid-template-columns:1fr}
      .form-grid .full{grid-column:1}
      .card-body{padding:20px}
      .card-header{padding:22px 20px}
    }
  </style>
</head>
<body>
<div class="page">

  <!-- Logo -->
  <div class="logo">
    <div class="logo-circle">🍽️</div>
    <div class="logo-name">THE LAWNS</div>
    <div class="logo-sub">RESTAURANT · NAIROBI</div>
    <div class="logo-tagline">Fine dining, unforgettable moments</div>
  </div>

  <div class="card">
    <div class="card-header">
      <div class="card-header-label">ONLINE RESERVATION</div>
      <div class="card-header-title">Reserve Your Table</div>
      <div class="card-header-sub">Instant confirmation · No account required · Free cancellation</div>
    </div>

    <div class="card-body">

      <!-- Alerts -->
      <div class="alert alert-error" id="alert-error">⚠️ <span id="alert-msg">Please fill in all required fields.</span></div>

      <!-- Form -->
      <div id="booking-form">
        <div class="form-grid">
          <div class="field full">
            <label>Full Name *</label>
            <input type="text" id="name" placeholder="Your full name" required/>
          </div>
          <div class="field">
            <label>WhatsApp Number *</label>
            <input type="tel" id="phone" placeholder="0712 345 678" required/>
          </div>
          <div class="field">
            <label>Email Address</label>
            <input type="email" id="email" placeholder="your@email.com"/>
          </div>
          <div class="field">
            <label>Date *</label>
            <input type="date" id="date" required/>
          </div>
          <div class="field">
            <label>Time *</label>
            <select id="time" required>
              <option value="">Select a time</option>
              <optgroup label="Lunch">
                <option>12:00</option><option>12:30</option>
                <option>13:00</option><option>13:30</option><option>14:00</option>
              </optgroup>
              <optgroup label="Dinner">
                <option>18:00</option><option>18:30</option>
                <option>19:00</option><option>19:30</option>
                <option>20:00</option><option>20:30</option><option>21:00</option>
              </optgroup>
            </select>
          </div>
          <div class="field">
            <label>Number of Guests *</label>
            <select id="guests" onchange="checkDeposit()" required>
              <option value="1">1 guest</option>
              <option value="2" selected>2 guests</option>
              <option value="3">3 guests</option>
              <option value="4">4 guests</option>
              <option value="5">5 guests</option>
              <option value="6">6 guests</option>
              <option value="7">7 guests</option>
              <option value="8">8 guests</option>
              <option value="10">10 guests</option>
              <option value="12">12 guests</option>
            </select>
          </div>
          <div class="field">
            <label>Occasion</label>
            <select id="occasion" onchange="updateTriggers()">
              <option>None</option>
              <option>Birthday</option>
              <option>Anniversary</option>
              <option>Business Dinner</option>
              <option>Date Night</option>
              <option>Family Gathering</option>
              <option>Other</option>
            </select>
          </div>
          <div class="field full">
            <label>Special Requests</label>
            <textarea id="notes" placeholder="Dietary requirements, seating preferences, decorations..."></textarea>
          </div>
        </div>

        <!-- Deposit notice for 6+ guests -->
        <div class="deposit-notice" id="deposit-notice">
          <div class="icon">💳</div>
          <div class="text">
            <strong>Deposit Required for Large Groups</strong><br>
            Groups of 6 or more require a deposit of <strong>KES 500 per person</strong> to secure your reservation. Our team will contact you within 2 hours to arrange payment. Your table will be confirmed once the deposit is received.
          </div>
        </div>

        <!-- Automation triggers preview -->
        <div class="triggers">
          <div class="triggers-label">WHAT HAPPENS AFTER YOU BOOK</div>
          <div class="trigger-row">
            <span class="trigger-icon">⚡</span>
            <div style="flex:1">
              <div class="trigger-text">Instant Confirmation</div>
              <div class="trigger-desc">Email sent to your inbox immediately</div>
            </div>
            <span class="badge badge-green">Instant</span>
          </div>
          <div class="trigger-row">
            <span class="trigger-icon">🔔</span>
            <div style="flex:1">
              <div class="trigger-text">24-Hour Reminder</div>
              <div class="trigger-desc">We'll remind you the day before</div>
            </div>
            <span class="badge badge-gold">Auto</span>
          </div>
          <div class="trigger-row" id="trigger-menu">
            <span class="trigger-icon">🍽️</span>
            <div style="flex:1">
              <div class="trigger-text">Menu Sent to Your Email</div>
              <div class="trigger-desc">Browse our menu before you arrive</div>
            </div>
            <span class="badge badge-green">Instant</span>
          </div>
          <div class="trigger-row" id="trigger-occasion" style="display:none">
            <span class="trigger-icon">🎉</span>
            <div style="flex:1">
              <div class="trigger-text" id="trigger-occasion-text">Occasion Package</div>
              <div class="trigger-desc">Special offer prepared for your occasion</div>
            </div>
            <span class="badge badge-gold">Auto</span>
          </div>
        </div>

        <button class="btn" id="submit-btn" onclick="submitBooking()">
          Confirm Reservation →
        </button>
      </div>

      <!-- Success screen -->
      <div class="success-screen" id="success-screen">
        <div class="success-circle">✅</div>
        <div class="success-title">You're Booked!</div>
        <div class="success-sub">A confirmation email is on its way to <strong id="success-email"></strong></div>
        <div class="success-sub">Your table for <strong id="success-guests"></strong> is confirmed on <strong id="success-date"></strong> at <strong id="success-time"></strong>.</div>
        <div class="success-ref" id="success-ref">#LAWNS-0000</div>
        <a href="booking-confirmation.php?id=0" id="success-link" class="btn-outline">View Booking Confirmation →</a>
      </div>

    </div>
  </div>

  <div class="footer">
    <strong>The Lawns Restaurant</strong> · Nairobi, Kenya<br>
    <a href="tel:+254700000000">📞 +254 700 000 000</a> &nbsp;·&nbsp; <a href="/cdn-cgi/l/email-protection#d5a7b0a6b0a7a3b4a1bcbabba695a1bdb0b9b4a2bba6fbb6bafbbeb0">✉️ <span class="__cf_email__" data-cfemail="3c4e594f594e4a5d485553524f7c485459505d4b524f125f53125759">[email&#160;protected]</span></a><br>
    <span style="font-size:11px;margin-top:4px;display:block">Free cancellation up to 24 hours before your reservation</span>
  </div>

</div>

<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script>
const API = 'http://localhost/lawns/api';

// Set min date to today
document.getElementById('date').min = new Date().toISOString().split('T')[0];

function checkDeposit() {
  const guests = parseInt(document.getElementById('guests').value);
  const notice = document.getElementById('deposit-notice');
  notice.classList.toggle('show', guests >= 6);
}

function updateTriggers() {
  const occasion = document.getElementById('occasion').value;
  const row      = document.getElementById('trigger-occasion');
  const text     = document.getElementById('trigger-occasion-text');
  if (occasion !== 'None') {
    row.style.display = 'flex';
    text.textContent  = occasion + ' Package';
  } else {
    row.style.display = 'none';
  }
}

function showError(msg) {
  const el = document.getElementById('alert-error');
  document.getElementById('alert-msg').textContent = msg;
  el.classList.add('show');
  setTimeout(() => el.classList.remove('show'), 4000);
}

async function submitBooking() {
  const name     = document.getElementById('name').value.trim();
  const phone    = document.getElementById('phone').value.trim();
  const email    = document.getElementById('email').value.trim();
  const date     = document.getElementById('date').value;
  const time     = document.getElementById('time').value;
  const guests   = document.getElementById('guests').value;
  const occasion = document.getElementById('occasion').value;
  const notes    = document.getElementById('notes').value.trim();

  if (!name)   return showError('Please enter your full name.');
  if (!phone)  return showError('Please enter your WhatsApp number.');
  if (!date)   return showError('Please select a date.');
  if (!time)   return showError('Please select a time.');

  const btn = document.getElementById('submit-btn');
  btn.disabled    = true;
  btn.textContent = 'Confirming...';

  try {
    const res = await fetch(`${API}/bookings.php`, {
      method:  'POST',
      headers: { 'Content-Type': 'application/json' },
      body:    JSON.stringify({ name, phone, email, date, time, guests, occasion, notes }),
    });
    const data = await res.json();

    if (data.success) {
      // Show success screen
      document.getElementById('booking-form').style.display   = 'none';
      document.getElementById('success-screen').classList.add('show');
      document.getElementById('success-email').textContent  = email || phone;
      document.getElementById('success-guests').textContent = guests + ' guest' + (guests > 1 ? 's' : '');
      document.getElementById('success-date').textContent   = new Date(date).toLocaleDateString('en-GB', { weekday:'long', day:'numeric', month:'long', year:'numeric' });
      document.getElementById('success-time').textContent   = time;
      document.getElementById('success-ref').textContent    = '#LAWNS-' + String(data.booking_id).padStart(4, '0');
      document.getElementById('success-link').href          = `booking-confirmation.php?id=${data.booking_id}`;
    } else {
      showError('Something went wrong. Please try again.');
      btn.disabled  