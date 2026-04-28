<?php
require 'db.php';
require 'mailer.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$data = json_decode(file_get_contents('php://input'), true);
$type = $data['type']; // newsletter|birthday|reengagement|festival|menu
// Pick the right audience
if ($type === 'reengagement') {
$sql = 'SELECT * FROM subscribers WHERE DATEDIFF(CURDATE(),last_visit) >= 60';
} elseif ($type === 'birthday') {
$sql = "SELECT * FROM subscribers WHERE occasion IN ('Birthday','Anniversary')";
} else {
$sql = 'SELECT * FROM subscribers WHERE email IS NOT NULL';
}
$result = $conn->query($sql);
$audience = $result->fetch_all(MYSQLI_ASSOC);
$sent = 0;
$subjects = [
'newsletter' => 'What\'s New at The Lawns This Month',
'birthday' => 'A Special Gift Just For You',
'reengagement' => 'We Miss You — Come Back!',
'festival' => 'Celebrate the Season at The Lawns',
'menu' => 'Exciting New Menu Additions',
];
foreach ($audience as $sub) {
$ok = sendEmail(
$sub['email'], $sub['name'],
$subjects[$type] ?? 'Message from The Lawns',
buildCampaignEmail($type, $sub['name'])
);
if ($ok) $sent++;
}
// Log the campaign
$stmt = $conn->prepare(
'INSERT INTO campaigns (type, sent_to, subject) VALUES (?,?,?)'
);
$stmt->bind_param('sis', $type, $sent, $subjects[$type]);
$stmt->execute();
echo json_encode(['success'=>true,'sent'=>$sent,'audience'=>count($audience)]);
}
function buildCampaignEmail($type, $name) {
$bodies = [
'newsletter' => "Hi $name, our chef has been busy with new seasonal dishes. Join us this month!",
'birthday' => "Hi $name, enjoy 15% off your bill this month to celebrate your special occasion!",
'reengagement' => "Hi $name, we miss you! Come back this week and enjoy 20% off your next visit.",
'festival' => "Hi $name, celebrate the season at The Lawns. Special menus and live entertainment await!",
'menu' => "Hi $name, we have exciting new dishes to share. Come taste the difference!",
];
$body = $bodies[$type] ?? 'Thank you for being a loyal guest.';
return "<div style='font-family:Arial;padding:30px;background:#0a1520'>
<div style='background:#111f30;border-top:4px solid #c9a84c;padding:30px;max-width:560px;margin:0 auto;border-radius:8px'>
<h2 style='color:#c9a84c'>The Lawns Restaurant</h2>
<p style='color:#ccc'>$body</p>
<a href='http://localhost/lawns' style='display:inline-block;background:#c9a84c;color:#0a1520;padding:12px 24px;border-radius:6px;font-weight:bold;text-decoration:none;margin-top:16px'>Reserve Your Table</a>
<p style='color:#555;font-size:11px;margin-top:20px'>The Lawns Restaurant · Nairobi</p>
</div>
</div>";
}
?>