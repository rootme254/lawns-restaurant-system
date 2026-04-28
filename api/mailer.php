<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

require __DIR__ . '/../vendor/autoload.php';

define('BASE_URL', 'http://localhost/lawns');
define('MENU_URL', BASE_URL . '/menu.pdf'); // ← upload your menu PDF here

function sendEmail($toEmail, $toName, $subject, $htmlBody) {
    if (empty($toEmail)) return false;
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'simongersonuk@gmail.com';
        $mail->Password   = 'YOUR_APP_PASSWORD_HERE';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->setFrom('simongersonuk@gmail.com', 'The Lawns Restaurant');
        $mail->addAddress($toEmail, $toName);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Mailer error: ' . $mail->ErrorInfo);
        return false;
    }
}

function emailWrap($content) {
    return '
    <div style="font-family:Arial,sans-serif;background:#faf4e8;padding:30px 16px">
    <div style="background:#ffffff;border:1px solid #e8dfc8;border-radius:14px;max-width:560px;margin:0 auto;overflow:hidden">
        <div style="background:linear-gradient(135deg,#1a2535,#243550);padding:24px 28px;text-align:center">
            <div style="font-size:28px;margin-bottom:8px">🍽️</div>
            <div style="font-family:Georgia,serif;font-size:18px;font-weight:bold;color:#fff;letter-spacing:2px">THE LAWNS</div>
            <div style="font-size:9px;color:#8a9ab8;letter-spacing:3px;margin-top:3px">RESTAURANT · NAIROBI</div>
        </div>
        <div style="padding:28px">' . $content . '</div>
        <div style="background:#faf4e8;border-top:1px solid #e8dfc8;padding:14px 28px;text-align:center">
            <p style="color:#8a96a8;font-size:11px;margin:0">The Lawns Restaurant · Nairobi, Kenya</p>
            <p style="color:#8a96a8;font-size:11px;margin:4px 0 0">reservations@thelawns.co.ke · +254 700 000 000</p>
        </div>
    </div></div>';
}

function goldBtn($url, $text) {
    return '<a href="'.$url.'" style="display:inline-block;background:#c9a84c;color:#fff;padding:12px 22px;border-radius:8px;font-weight:bold;text-decoration:none;font-size:13px;margin:5px 3px">'.$text.'</a>';
}
function outlineBtn($url, $text) {
    return '<a href="'.$url.'" style="display:inline-block;background:transparent;color:#a07830;border:2px solid #c9a84c;padding:10px 20px;border-radius:8px;font-weight:bold;text-decoration:none;font-size:12px;margin:5px 3px">'.$text.'</a>';
}

// ── Confirmation ──────────────────────────────────────────────────
function buildConfirmationEmail($b) {
    $id          = $b['id'] ?? 0;
    $cancelToken = $b['cancel_token'] ?? '';
    $confirmUrl  = BASE_URL . '/booking-confirmation.php?id=' . $id;
    $cancelUrl   = BASE_URL . '/cancel.php?token=' . $cancelToken;
    $depositNote = (int)($b['guests'] ?? 0) >= 6
        ? '<div style="background:#fdf3dc;border:1px solid #c9a84c;border-radius:8px;padding:12px 14px;margin:12px 0;font-size:13px;color:#a07830"><strong>💳 Deposit Required:</strong> Groups of 6+ require a deposit of KES 500 per person. Our team will contact you shortly to arrange payment.</div>'
        : '';

    $content = '
        <h2 style="color:#c9a84c;font-family:Georgia,serif;margin:0 0 8px">Booking Confirmed! ✅</h2>
        <p style="color:#4a5568;margin:0 0 14px">Dear <strong>'.htmlspecialchars($b['name']).'</strong>, your table is confirmed. We look forward to welcoming you!</p>
        <div style="background:#faf4e8;border:1px solid #e8dfc8;border-radius:10px;padding:14px;margin-bottom:14px">
            <table style="width:100%;font-size:13px;color:#4a5568">
                <tr><td style="padding:4px 0;color:#8a96a8;font-size:10px;text-transform:uppercase;letter-spacing:1px">Date</td><td style="font-weight:bold;color:#1a2535;text-align:right">'.date('l, F j, Y',strtotime($b['date'])).'</td></tr>
                <tr><td style="padding:4px 0;color:#8a96a8;font-size:10px;text-transform:uppercase;letter-spacing:1px">Time</td><td style="font-weight:bold;color:#a07830;text-align:right">'.date('g:i A',strtotime($b['time'])).'</td></tr>
                <tr><td style="padding:4px 0;color:#8a96a8;font-size:10px;text-transform:uppercase;letter-spacing:1px">Guests</td><td style="font-weight:bold;color:#1a2535;text-align:right">'.htmlspecialchars($b['guests']).'</td></tr>
                <tr><td style="padding:4px 0;color:#8a96a8;font-size:10px;text-transform:uppercase;letter-spacing:1px">Occasion</td><td style="font-weight:bold;color:#a07830;text-align:right">'.htmlspecialchars($b['occasion']?:'None').'</td></tr>
                <tr><td style="padding:4px 0;color:#8a96a8;font-size:10px;text-transform:uppercase;letter-spacing:1px">Reference</td><td style="font-weight:bold;color:#1a2535;text-align:right">#LAWNS-'.str_pad($id,4,'0',STR_PAD_LEFT).'</td></tr>
            </table>
        </div>
        '.$depositNote.'
        <p style="color:#4a5568;font-size:13px;margin-bottom:14px">🍽️ Browse our menu before you arrive and plan your meal:</p>
        <div style="text-align:center;margin:14px 0">
            '.goldBtn($confirmUrl,'📋 View Booking').'
            '.goldBtn(MENU_URL,'🍽️ View Menu').'
        </div>
        <div style="text-align:center;margin:6px 0">
            '.outlineBtn($cancelUrl,'✕ Cancel Booking').'
        </div>
        <p style="color:#8a96a8;font-size:10px;text-align:center;margin-top:8px">Free cancellation available · To modify call +254 700 000 000</p>';

    return emailWrap($content);
}

// ── Reminder ──────────────────────────────────────────────────────
function buildReminderEmail($b) {
    $cancelUrl = BASE_URL . '/cancel.php?token=' . ($b['cancel_token'] ?? '');
    $content = '
        <h2 style="color:#c9a84c;font-family:Georgia,serif;margin:0 0 8px">See You Tomorrow! 🔔</h2>
        <p style="color:#4a5568;margin:0 0 14px">Hi <strong>'.htmlspecialchars($b['name']).'</strong>, just a friendly reminder that your table is booked for <strong>tomorrow</strong> at <strong>'.date('g:i A',strtotime($b['time'])).'</strong>.</p>
        <p style="color:#4a5568;font-size:13px;margin-bottom:14px">🍽️ Haven\'t seen our menu yet? Browse it now!</p>
        <div style="text-align:center;margin:14px 0">
            '.goldBtn(MENU_URL,'🍽️ Browse the Menu').'
            '.outlineBtn($cancelUrl,'✕ Need to Cancel?').'
        </div>';
    return emailWrap($content);
}

// ── Upsell ────────────────────────────────────────────────────────
function buildUpsellEmail($b) {
    $occasion = htmlspecialchars($b['occasion'] ?? 'special occasion');
    $content = '
        <h2 style="color:#c9a84c;font-family:Georgia,serif;margin:0 0 8px">Make It Extra Special 🎉</h2>
        <p style="color:#4a5568;margin:0 0 14px">Hi <strong>'.htmlspecialchars($b['name']).'</strong>, we noticed you\'re celebrating a <strong>'.$occasion.'</strong>. Let us make it unforgettable!</p>
        <div style="background:#fdf3dc;border:1px solid #c9a84c;border-radius:10px;padding:14px;margin-bottom:16px">
            <p style="color:#a07830;font-weight:bold;margin:0 0 8px">🌟 We can arrange:</p>
            <ul style="color:#4a5568;font-size:13px;padding-left:18px;line-height:1.9;margin:0">
                <li>Personalised birthday / anniversary cake</li>
                <li>Private dining area decoration</li>
                <li>Set menu &amp; wine pairing</li>
                <li>Complimentary champagne toast</li>
                <li>Photography corner setup</li>
            </ul>
        </div>
        <div style="text-align:center">'.goldBtn('tel:+254700000000','📞 Call to Arrange').'</div>';
    return emailWrap($content);
}

// ── Follow-up ─────────────────────────────────────────────────────
function buildFollowupEmail($b) {
    $feedbackUrl = BASE_URL . '/feedback.php?id=' . ($b['id'] ?? 0);
    $bookUrl     = BASE_URL . '/book.php';
    $content = '
        <h2 style="color:#c9a84c;font-family:Georgia,serif;margin:0 0 8px">Thank You for Visiting! 💌</h2>
        <p style="color:#4a5568;margin:0 0 14px">Hi <strong>'.htmlspecialchars($b['name']).'</strong>, thank you for dining with us. We hope it was wonderful!</p>
        <div style="background:#edf7f2;border:1px solid #27764a33;border-radius:10px;padding:14px;text-align:center;margin-bottom:14px">
            <p style="color:#27764a;font-weight:bold;font-size:15px;margin:0 0 4px">🎁 10% Off Your Next Visit</p>
            <p style="color:#4a5568;font-size:13px;margin:0">Just mention this email when you book!</p>
        </div>
        <p style="color:#4a5568;font-size:13px;margin-bottom:14px">We\'d love to hear your thoughts — it only takes 2 minutes:</p>
        <div style="text-align:center;margin:14px 0">
            '.goldBtn($feedbackUrl,'⭐ Share Your Feedback').'
            '.outlineBtn($bookUrl,'📅 Book Again').'
        </div>';
    return emailWrap($content);
}

// ── Campaign ──────────────────────────────────────────────────────
function buildCampaignEmail($type, $name) {
    $bookUrl = BASE_URL . '/book.php';
    $data = [
        'newsletter'   => ['title'=>"What\'s New at The Lawns 📰",       'body'=>"Hi <strong>$name</strong>, our chef has exciting new seasonal dishes this month. Come discover something new!"],
        'birthday'     => ['title'=>"A Special Gift For You 🎂",          'body'=>"Hi <strong>$name</strong>, enjoy <strong>15% off your next visit</strong> to celebrate your special occasion. Show this email on arrival!"],
        'reengagement' => ['title'=>"We Miss You! Come Back 💤",           'body'=>"Hi <strong>$name</strong>, it\'s been a while! We\'d love to welcome you back. Enjoy <strong>20% off</strong> this week only."],
        'festival'     => ['title'=>"Celebrate the Season With Us 🎉",     'body'=>"Hi <strong>$name</strong>, join us for a special seasonal celebration with festive menus and live entertainment!"],
        'menu'         => ['title'=>"Exciting New Menu Additions 🍽️",      'body'=>"Hi <strong>$name</strong>, we have exciting new dishes to share. Come taste the difference!"],
    ];
    $d = $data[$type] ?? $data['newsletter'];
    $content = '
        <h2 style="color:#c9a84c;font-family:Georgia,serif;margin:0 0 14px">'.$d['title'].'</h2>
        <p style="color:#4a5568;font-size:14px;line-height:1.7;margin-bottom:20px">'.$d['body'].'</p>
        <div style="text-align:center">'.goldBtn($bookUrl,'📅 Reserve Your Table').'</div>';
    return emailWrap($content);
}
?>
