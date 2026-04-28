<?php
// ── test_auth.php — Diagnose auth setup issues ────────────────────
// Open: http://localhost/lawns/api/test_auth.php

ini_set('display_errors', 1);
error_reporting(E_ALL);

$results = [];

// 1. Check db.php loads
try {
    require __DIR__ . '/db.php';
    $results['db_connection'] = ['status' => 'ok', 'msg' => 'Connected to lawns_db'];
} catch (Throwable $e) {
    $results['db_connection'] = ['status' => 'fail', 'msg' => $e->getMessage()];
}

// 2. Check users table exists
try {
    $r = $conn->query("SELECT COUNT(*) as cnt FROM users");
    $count = $r->fetch_assoc()['cnt'];
    $results['users_table'] = ['status' => 'ok', 'msg' => "$count user(s) found in users table"];
} catch (Throwable $e) {
    $results['users_table'] = ['status' => 'fail', 'msg' => 'users table missing — run auth_upgrade.sql'];
}

// 3. Check invite_codes table exists
try {
    $r = $conn->query("SELECT COUNT(*) as cnt FROM invite_codes");
    $count = $r->fetch_assoc()['cnt'];
    $results['invite_codes_table'] = ['status' => 'ok', 'msg' => "$count invite code(s) found"];
} catch (Throwable $e) {
    $results['invite_codes_table'] = ['status' => 'fail', 'msg' => 'invite_codes table missing — run auth_upgrade.sql'];
}

// 4. Check users table has correct columns
try {
    $r = $conn->query("DESCRIBE users");
    $cols = [];
    while ($row = $r->fetch_assoc()) $cols[] = $row['Field'];
    $required = ['id','name','email','password','role','active','last_login'];
    $missing  = array_diff($required, $cols);
    if (empty($missing)) {
        $results['users_columns'] = ['status' => 'ok', 'msg' => 'All required columns present: ' . implode(', ', $cols)];
    } else {
        $results['users_columns'] = ['status' => 'fail', 'msg' => 'Missing columns: ' . implode(', ', $missing)];
    }
} catch (Throwable $e) {
    $results['users_columns'] = ['status' => 'fail', 'msg' => $e->getMessage()];
}

// 5. Check admin user exists
try {
    $r = $conn->query("SELECT id, name, email, role, active FROM users WHERE email='admin@thelawns.co.ke'");
    $admin = $r->fetch_assoc();
    if ($admin) {
        $results['admin_user'] = ['status' => 'ok', 'msg' => "Admin found: {$admin['name']} (role: {$admin['role']}, active: {$admin['active']})"];
    } else {
        $results['admin_user'] = ['status' => 'fail', 'msg' => 'Admin user not found — run auth_upgrade.sql'];
    }
} catch (Throwable $e) {
    $results['admin_user'] = ['status' => 'fail', 'msg' => $e->getMessage()];
}

// 6. Check admin password verifies correctly
try {
    $r = $conn->query("SELECT password FROM users WHERE email='admin@thelawns.co.ke'");
    $row = $r->fetch_assoc();
    if ($row) {
        $ok = password_verify('admin123', $row['password']);
        $results['admin_password'] = $ok
            ? ['status' => 'ok',   'msg' => 'Password "admin123" verifies correctly']
            : ['status' => 'fail', 'msg' => 'Password hash mismatch — admin123 does not match stored hash'];
    } else {
        $results['admin_password'] = ['status' => 'skip', 'msg' => 'Skipped — admin user not found'];
    }
} catch (Throwable $e) {
    $results['admin_password'] = ['status' => 'fail', 'msg' => $e->getMessage()];
}

// 7. Check auth.php exists
$authPath = __DIR__ . '/auth.php';
$results['auth_php'] = file_exists($authPath)
    ? ['status' => 'ok',   'msg' => 'auth.php exists at ' . $authPath]
    : ['status' => 'fail', 'msg' => 'auth.php NOT FOUND at ' . $authPath . ' — copy it from the zip'];

// 8. Check users.php exists
$usersPath = __DIR__ . '/users.php';
$results['users_php'] = file_exists($usersPath)
    ? ['status' => 'ok',   'msg' => 'users.php exists at ' . $usersPath]
    : ['status' => 'fail', 'msg' => 'users.php NOT FOUND at ' . $usersPath . ' — copy it from the zip'];

// 9. Check sessions work
session_start();
$_SESSION['test'] = 'working';
$results['sessions'] = isset($_SESSION['test'])
    ? ['status' => 'ok',   'msg' => 'PHP sessions working correctly']
    : ['status' => 'fail', 'msg' => 'PHP sessions not working'];

// 10. Check App.jsx has new login code
$appPath = 'C:/xampp/htdocs/lawns/frontend/src/App.jsx';
if (file_exists($appPath)) {
    $content = file_get_contents($appPath);
    $hasNewLogin = strpos($content, 'AUTOMATION SYSTEM') !== false || strpos($content, 'LoginPage') !== false;
    $hasUsersTab = strpos($content, 'UsersTab') !== false || strpos($content, 'users.php') !== false;
    $results['app_jsx_login'] = $hasNewLogin
        ? ['status' => 'ok',   'msg' => 'App.jsx has new LoginPage component']
        : ['status' => 'fail', 'msg' => 'App.jsx still has OLD login — replace with new App.jsx from zip'];
    $results['app_jsx_users'] = $hasUsersTab
        ? ['status' => 'ok',   'msg' => 'App.jsx has UsersTab component']
        : ['status' => 'fail', 'msg' => 'App.jsx missing UsersTab — replace with new App.jsx from zip'];
} else {
    $results['app_jsx_login'] = ['status' => 'skip', 'msg' => 'Cannot check App.jsx from PHP (different path)'];
    $results['app_jsx_users'] = ['status' => 'skip', 'msg' => 'Cannot check App.jsx from PHP (different path)'];
}

// 11. Check built index.html has new login code
$indexPath = 'C:/xampp/htdocs/lawns/index.html';
if (file_exists($indexPath)) {
    $html = file_get_contents($indexPath);
    // Check script src points to assets
    $hasAssets = strpos($html, '/lawns/assets/') !== false;
    $results['index_html'] = $hasAssets
        ? ['status' => 'ok',   'msg' => 'index.html has correct /lawns/assets/ path']
        : ['status' => 'fail', 'msg' => 'index.html has wrong asset path — run npm run build + xcopy again'];
} else {
    $results['index_html'] = ['status' => 'fail', 'msg' => 'index.html not found — run npm run build + xcopy'];
}

// 12. Test login API call simulation
try {
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND active=1 LIMIT 1");
    $stmt->bind_param("s", $email);
    $email = 'admin@thelawns.co.ke';
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user && password_verify('admin123', $user['password'])) {
        $results['login_simulation'] = ['status' => 'ok', 'msg' => 'Login simulation PASSED — admin can log in'];
    } else {
        $results['login_simulation'] = ['status' => 'fail', 'msg' => 'Login simulation FAILED — check users table'];
    }
} catch (Throwable $e) {
    $results['login_simulation'] = ['status' => 'fail', 'msg' => $e->getMessage()];
}

// ── Render HTML report ────────────────────────────────────────────
$pass  = array_filter($results, fn($r) => $r['status'] === 'ok');
$fail  = array_filter($results, fn($r) => $r['status'] === 'fail');
$skip  = array_filter($results, fn($r) => $r['status'] === 'skip');
$total = count($results);
$score = count($pass) . '/' . $total;
?>
<!DOCTYPE html>
<html>
<head>
  <title>The Lawns — Auth Diagnostic</title>
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: 'Segoe UI', Arial, sans-serif; background: #faf4e8; padding: 30px; }
    .wrap { max-width: 720px; margin: 0 auto; }
    h1 { font-family: Georgia, serif; color: #1a2535; font-size: 24px; margin-bottom: 4px; }
    .sub { color: #8a96a8; font-size: 13px; margin-bottom: 24px; }
    .score { background: <?= count($fail)===0 ? '#edf7f2' : '#fdf0ef' ?>; border: 1px solid <?= count($fail)===0 ? '#27764a' : '#c0392b' ?>; border-radius: 10px; padding: 16px 20px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; }
    .score-num { font-size: 32px; font-weight: 700; color: <?= count($fail)===0 ? '#27764a' : '#c0392b' ?>; font-family: Georgia, serif; }
    .score-label { color: #4a5568; font-size: 14px; }
    .check { background: #fff; border: 1px solid #e8dfc8; border-radius: 10px; padding: 14px 18px; margin-bottom: 10px; display: flex; align-items: flex-start; gap: 14px; }
    .icon { font-size: 18px; flex-shrink: 0; margin-top: 1px; }
    .check-title { font-size: 13px; font-weight: 600; color: #1a2535; margin-bottom: 3px; text-transform: capitalize; }
    .check-msg { font-size: 12px; color: #4a5568; line-height: 1.5; }
    .fix { background: #fdf3dc; border: 1px solid #c9a84c; border-radius: 6px; padding: 6px 10px; margin-top: 6px; font-size: 11px; color: #a07830; font-family: monospace; }
    .section-title { font-size: 10px; font-weight: 700; color: #8a96a8; letter-spacing: 2px; text-transform: uppercase; margin: 20px 0 10px; }
  </style>
</head>
<body>
<div class="wrap">
  <h1>🔍 The Lawns — Auth Diagnostic</h1>
  <p class="sub">Checking all auth requirements at <?= date('Y-m-d H:i:s') ?></p>

  <div class="score">
    <div class="score-num"><?= $score ?></div>
    <div>
      <div class="score-label"><strong><?= count($pass) ?> checks passed</strong> · <?= count($fail) ?> failed · <?= count($skip) ?> skipped</div>
      <div style="color:#8a96a8;font-size:12px;margin-top:2px">
        <?= count($fail)===0 ? '✅ Everything looks good! Make sure you rebuild the frontend.' : '❌ Fix the failed checks below then rebuild.' ?>
      </div>
    </div>
  </div>

  <?php if (!empty($fail)): ?>
  <div class="section-title">❌ Failed — Fix These First</div>
  <?php foreach ($fail as $key => $r): ?>
  <div class="check">
    <div class="icon">❌</div>
    <div>
      <div class="check-title"><?= str_replace('_',' ',$key) ?></div>
      <div class="check-msg"><?= htmlspecialchars($r['msg']) ?></div>
      <?php if (strpos($r['msg'], 'auth_upgrade.sql') !== false): ?>
        <div class="fix">→ Open phpMyAdmin → lawns_db → SQL tab → paste auth_upgrade.sql → click Go</div>
      <?php elseif (strpos($r['msg'], 'from the zip') !== false): ?>
        <div class="fix">→ Unzip lawns-auth-upgrade.zip → copy the file to C:\xampp\htdocs\lawns\api\</div>
      <?php elseif (strpos($r['msg'], 'App.jsx') !== false): ?>
        <div class="fix">→ Unzip lawns-auth-upgrade.zip → copy App.jsx to C:\xampp\htdocs\lawns\frontend\src\ → run npm run build → xcopy dist\* C:\xampp\htdocs\lawns\ /E /Y /I</div>
      <?php elseif (strpos($r['msg'], 'npm run build') !== false): ?>
        <div class="fix">→ Run: npm run build in C:\xampp\htdocs\lawns\frontend\ then xcopy dist\* C:\xampp\htdocs\lawns\ /E /Y /I</div>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
  <?php endif; ?>

  <?php if (!empty($pass)): ?>
  <div class="section-title">✅ Passed</div>
  <?php foreach ($pass as $key => $r): ?>
  <div class="check">
    <div class="icon">✅</div>
    <div>
      <div class="check-title"><?= str_replace('_',' ',$key) ?></div>
      <div class="check-msg"><?= htmlspecialchars($r['msg']) ?></div>
    </div>
  </div>
  <?php endforeach; ?>
  <?php endif; ?>

  <?php if (!empty($skip)): ?>
  <div class="section-title">⏭️ Skipped</div>
  <?php foreach ($skip as $key => $r): ?>
  <div class="check" style="opacity:0.6">
    <div class="icon">⏭️</div>
    <div>
      <div class="check-title"><?= str_replace('_',' ',$key) ?></div>
      <div class="check-msg"><?= htmlspecialchars($r['msg']) ?></div>
    </div>
  </div>
  <?php endforeach; ?>
  <?php endif; ?>

  <div style="margin-top:24px;padding:16px 20px;background:#1a2535;border-radius:10px;color:#8a9ab8;font-size:12px;">
    <strong style="color:#c9a84c">Next steps after fixing all issues:</strong><br><br>
    1. cd C:\xampp\htdocs\lawns\frontend<br>
    2. npm run build<br>
    3. xcopy C:\xampp\htdocs\lawns\dist\* C:\xampp\htdocs\lawns\ /E /Y /I<br>
    4. Open http://localhost/lawns/ and press Ctrl+Shift+R
  </div>
</div>
</body>
</html>
