<?php
require __DIR__ . '/db.php';
session_start();

// Only admin can manage users
$user = $_SESSION['lawns_user'] ?? null;
if (!$user || $user['role'] !== 'admin') {
    ob_end_clean();
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

// ── GET: list all users ───────────────────────────────────────────
if ($method === 'GET' && !isset($_GET['action'])) {
    $r    = $conn->query("SELECT id,name,email,role,active,last_login,created_at FROM users ORDER BY role,name");
    $rows = $r->fetch_all(MYSQLI_ASSOC);
    ob_end_clean();
    echo json_encode($rows);
    exit;
}

// ── POST: create user ─────────────────────────────────────────────
if ($method === 'POST' && ($_GET['action'] ?? '') === 'create') {
    $data     = json_decode(file_get_contents('php://input'), true);
    $name     = trim($data['name']     ?? '');
    $email    = trim($data['email']    ?? '');
    $password = trim($data['password'] ?? '');
    $role     = trim($data['role']     ?? 'staff');

    if (!$name || !$email || !$password) {
        ob_end_clean();
        echo json_encode(['success' => false, 'error' => 'Name, email and password required']);
        exit;
    }

    $allowed = ['admin','manager','staff','waiter'];
    if (!in_array($role, $allowed)) $role = 'staff';

    // Check email unique
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    if ($stmt->get_result()->fetch_assoc()) {
        ob_end_clean();
        echo json_encode(['success' => false, 'error' => 'Email already exists']);
        exit;
    }

    $hash       = password_hash($password, PASSWORD_BCRYPT);
    $created_by = $user['id'];
    $stmt = $conn->prepare("INSERT INTO users (name,email,password,role,created_by) VALUES (?,?,?,?,?)");
    $stmt->bind_param("ssssi", $name, $email, $hash, $role, $created_by);
    $stmt->execute();

    ob_end_clean();
    echo json_encode(['success' => true, 'id' => $conn->insert_id]);
    exit;
}

// ── POST: update user (name/email/role/active) ────────────────────
if ($method === 'POST' && ($_GET['action'] ?? '') === 'update') {
    $data   = json_decode(file_get_contents('php://input'), true);
    $id     = (int)($data['id']     ?? 0);
    $name   = trim($data['name']    ?? '');
    $email  = trim($data['email']   ?? '');
    $role   = trim($data['role']    ?? 'staff');
    $active = (int)($data['active'] ?? 1);

    if (!$id || !$name || !$email) {
        ob_end_clean();
        echo json_encode(['success' => false, 'error' => 'ID, name and email required']);
        exit;
    }

    // Prevent admin from demoting themselves
    if ($id === $user['id'] && $role !== 'admin') {
        ob_end_clean();
        echo json_encode(['success' => false, 'error' => 'Cannot change your own role']);
        exit;
    }

    $allowed = ['admin','manager','staff','waiter'];
    if (!in_array($role, $allowed)) $role = 'staff';

    $stmt = $conn->prepare("UPDATE users SET name=?,email=?,role=?,active=? WHERE id=?");
    $stmt->bind_param("sssii", $name, $email, $role, $active, $id);
    $stmt->execute();

    ob_end_clean();
    echo json_encode(['success' => true]);
    exit;
}

// ── POST: reset password ──────────────────────────────────────────
if ($method === 'POST' && ($_GET['action'] ?? '') === 'reset_password') {
    $data     = json_decode(file_get_contents('php://input'), true);
    $id       = (int)($data['id']           ?? 0);
    $password = trim($data['new_password']  ?? '');

    if (!$id || strlen($password) < 6) {
        ob_end_clean();
        echo json_encode(['success' => false, 'error' => 'ID and password (min 6 chars) required']);
        exit;
    }

    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
    $stmt->bind_param("si", $hash, $id);
    $stmt->execute();

    ob_end_clean();
    echo json_encode(['success' => true]);
    exit;
}

// ── POST: delete user ─────────────────────────────────────────────
if ($method === 'POST' && ($_GET['action'] ?? '') === 'delete') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id   = (int)($data['id'] ?? 0);

    if ($id === $user['id']) {
        ob_end_clean();
        echo json_encode(['success' => false, 'error' => 'Cannot delete your own account']);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    ob_end_clean();
    echo json_encode(['success' => $conn->affected_rows > 0]);
    exit;
}

// ── GET invite codes ──────────────────────────────────────────────
if ($method === 'GET' && ($_GET['action'] ?? '') === 'invite_codes') {
    $r    = $conn->query("SELECT ic.*, u.name as creator FROM invite_codes ic LEFT JOIN users u ON u.id=ic.created_by ORDER BY ic.created_at DESC");
    $rows = $r->fetch_all(MYSQLI_ASSOC);
    ob_end_clean();
    echo json_encode($rows);
    exit;
}

// ── POST: create invite code ──────────────────────────────────────
if ($method === 'POST' && ($_GET['action'] ?? '') === 'create_invite') {
    $data    = json_decode(file_get_contents('php://input'), true);
    $role    = trim($data['role']      ?? 'staff');
    $uses    = (int)($data['uses']     ?? 1);
    $expires = trim($data['expires']   ?? '');

    $allowed = ['manager','staff','waiter'];
    if (!in_array($role, $allowed)) $role = 'staff';

    // Generate unique 8-char code
    do {
        $code = strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));
        $r    = $conn->query("SELECT id FROM invite_codes WHERE code='$code'");
    } while ($r->num_rows > 0);

    $creator = $user['id'];
    $exp     = $expires ? "'$expires'" : 'NULL';

    $conn->query("INSERT INTO invite_codes (code,role,uses_left,created_by,expires_at)
                  VALUES ('$code','$role',$uses,$creator,$exp)");

    ob_end_clean();
    echo json_encode(['success' => true, 'code' => $code]);
    exit;
}

// ── POST: delete invite code ──────────────────────────────────────
if ($method === 'POST' && ($_GET['action'] ?? '') === 'delete_invite') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id   = (int)($data['id'] ?? 0);
    $conn->query("DELETE FROM invite_codes WHERE id=$id");
    ob_end_clean();
    echo json_encode(['success' => true]);
    exit;
}

ob_end_clean();
echo json_encode(['error' => 'Unknown action']);
?>
