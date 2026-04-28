<?php
// Run this at: http://localhost/lawns/api/generate_hash.php
// It will show you the correct SQL to fix the password

$password = 'admin123';
$hash = password_hash($password, PASSWORD_BCRYPT);

echo '<pre style="font-family:monospace;background:#1a2535;color:#c9a84c;padding:30px;font-size:14px;border-radius:10px">';
echo "Password: $password\n";
echo "Hash:     $hash\n\n";
echo "-- COPY AND RUN THIS SQL IN phpMyAdmin:\n\n";
echo "USE lawns_db;\n\n";
echo "-- Update admin password\n";
echo "UPDATE users SET password = '$hash' WHERE email = 'admin@thelawns.co.ke';\n\n";
echo "-- OR recreate all users fresh:\n";
echo "DELETE FROM users;\n";
echo "INSERT INTO users (name, email, password, role) VALUES\n";
echo "('Admin User',   'admin@thelawns.co.ke',   '$hash', 'admin'),\n";
echo "('Staff Member', 'staff@thelawns.co.ke',   '$hash', 'staff'),\n";
echo "('Manager',      'manager@thelawns.co.ke', '$hash', 'manager'),\n";
echo "('Waiter',       'waiter@thelawns.co.ke',  '$hash', 'waiter');\n";
echo '</pre>';
echo '<p style="font-family:Arial;padding:20px;color:#27764a;font-weight:bold;">✅ Copy the SQL above and run it in phpMyAdmin → lawns_db → SQL tab</p>';
?>
