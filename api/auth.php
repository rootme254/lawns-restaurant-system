<?php
// ── auth.php — Session auth (ob_start compatible with db.php) ──────
session_start(); // MUST be before db.php require

require __DIR__ . '/db.php';
// Note: db.php calls ob_start() — that is fine, session_start() is already done

$action = $_GET['action'] ?? 'check';
$method = $_SERVER['REQUEST_METHOD'];

// ── CHECK SESSION ─────────────────────────────────────────────────
if ($action === 'check') {
    ob_end_clean();
    header('Content-Type: application/json');
    echo json_encode(isset($_SESSION['lawns_user'])
        ? ['logged_in' => true,  'user' => $_SESSION['lawns_user']]
        : ['logged_in' => false]
    );
    exit;
}

// ── LOGIN ─────────────────────────────────────────────────────────
if ($action === 'login' && $method === 'POST') {
    $raw  = file_get_contents('php://input');
    $data = json_decode($raw, true);

    $email    = trim($data['email']    ?? '');
    $password = trim($data['password'] ?? '');

    if (!$email || !$password) {
        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Email and password required']);
        exit;
    }

    $stmt = $conn->prepare(
        "SELECT id, name, email, password, role, active FROM users WHERE email = ? LIMIT 1"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user) {
        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Invalid email or password']);
        exit;
    }

    if (!(int)$user['active']) {
        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Account is inactive. Contact admin.']);
        exit;
    }

    if (!password_verify($password, $user['password'])) {
        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Invalid email or password']);
        exit;
    }

    // Success
    $conn->query("UPDATE users SET last_login=NOW() WHERE id={$user['id']}");

    $sessionUser = [
        'id'    => (int)$user['id'],
        'name'  => $user['name'],
        'email' => $user['email'],
        'role'  => $user['role'],
    ];
    $_SESSION['lawns_user'] = $sessionUser;

    ob_end_clean();
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'user' => $sessionUser]);
    exit;
}

// ── REGISTER WITH INVITE CODE ─────────────────────────────────────
if ($action === 'register' && $method === 'POST') {
    $data     = json_decode(file_get_contents('php://input'), true);
    $name     = trim($data['name']     ?? '');
    $email    = trim($data['email']    ?? '');
    $password = trim($data['password'] ?? '');
    $code     = strtoupper(trim($data['code'] ?? ''));

    if (!$name || !$email || !$password || !$code) {
        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'All fields required']);
        exit;
    }

    // Validate invite code
    $stmt = $conn->prepare(
        "SELECT * FROM invite_codes
         WHERE code = ? AND uses_left > 0
           AND (expires_at IS NULL OR expires_at > NOW())
         LIMIT 1"
    );
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $invite = $stmt->get_result()->fetch_assoc();

    if (!$invite) {
        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Invalid or expired invite code']);
        exit;
    }

    // Check email not taken
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    if ($stmt->get_result()->fetch_assoc()) {
        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Email already registered']);
        exit;
    }

    $hash       = password_hash($password, PASSWORD_BCRYPT);
    $role       = $invite['role'];
    $created_by = (int)$invite['created_by'];

    $stmt = $conn->prepare(
        "INSERT INTO users (name, email, password, role, created_by) VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("ssssi", $name, $email, $hash, $role, $created_by);
    $stmt->execute();
    $userId = $conn->insert_id;

    // Use up the invite code
    $conn->query("UPDATE invite_codes SET uses_left = uses_left - 1 WHERE id = {$invite['id']}");

    $sessionUser = [
        'id'    => (int)$userId,
        'name'  => $name,
        'email' => $email,
        'role'  => $role,
    ];
    $_SESSION['lawns_user'] = $sessionUser;

    ob_end_clean();
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'user' => $sessionUser]);
    exit;
}

// ── LOGOUT ────────────────────────────────────────────────────────
if ($action === 'logout') {
    $_SESSION = [];
    session_destroy();
    ob_end_clean();
    header('Content-Type: application/json');
    echo json_encode(['success' => true]);
    exit;
}

// ── CHANGE OWN PASSWORD ───────────────────────────────────────────
if ($action === 'change_password' && $method === 'POST') {
    if (!isset($_SESSION['lawns_user'])) {
        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Not logged in']);
        exit;
    }
    $data    = json_decode(file_get_contents('php://input'), true);
    $current = $data['current_password'] ?? '';
    $new     = $data['new_password']     ?? '';
    $uid     = (int)$_SESSION['lawns_user']['id'];

    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!password_verify($current, $row['password'])) {
        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Current password incorrect']);
        exit;
    }

    $hash = password_hash($new, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $hash, $uid);
    $stmt->execute();

    ob_end_clean();
    header('Content-Type: application/json');
    echo json_encode(['success' => true]);
    exit;
}

ob_end_clean();
header('Content-Type: application/json');
echo json_encode(['error' => 'Unknown action: ' . $action]);
?>
