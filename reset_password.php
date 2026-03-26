<?php
// ============================================================
//  reset_password.php — Emergency password reset utility
//  Open in browser: http://localhost:5000/reset_password.php
//  DELETE THIS FILE after use!
// ============================================================
require_once __DIR__ . '/config/database.php';

$msg   = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$email || !$password) {
        $error = 'Both fields required.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $pdo  = getDB();
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare('UPDATE users SET password_hash = ? WHERE email = ?');
        $stmt->execute([$hash, $email]);

        if ($stmt->rowCount()) {
            $msg = "✅ Password updated for <b>{$email}</b>. <a href='/login'>Login now</a>.";
        } else {
            // User might not exist — create admin
            $check = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
            $check->execute([$email]);
            if (!$check->fetchColumn()) {
                $pdo->prepare("INSERT INTO users (name, email, password_hash, role, is_active) VALUES ('Administrator', ?, ?, 'admin', 1)")
                    ->execute([$email, $hash]);
                $msg = "✅ Admin user created for <b>{$email}</b>. <a href='/login'>Login now</a>.";
            } else {
                $error = 'Update failed — unknown error.';
            }
        }
    }
}

// Show all users for reference
$pdo   = getDB();
$users = $pdo->query("SELECT id, name, email, role, is_active, last_login FROM users ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html><head>
<meta charset="UTF-8">
<title>Reset Password — StoreOS</title>
<style>
body{font-family:monospace;background:#070b12;color:#f0f4ff;padding:30px;max-width:600px;margin:0 auto}
h2{color:#00d4aa;margin-bottom:20px}
input{width:100%;background:#111827;border:1px solid #333;color:#fff;padding:9px;border-radius:6px;font-family:monospace;font-size:13px;margin-bottom:10px;box-sizing:border-box}
button{background:#00d4aa;color:#000;border:none;padding:10px 24px;border-radius:6px;font-weight:700;cursor:pointer;font-size:13px}
.msg{background:rgba(0,212,170,.12);border:1px solid rgba(0,212,170,.3);padding:12px;border-radius:6px;margin-bottom:16px;color:#00d4aa}
.err{background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.3);padding:12px;border-radius:6px;margin-bottom:16px;color:#ef4444}
table{width:100%;border-collapse:collapse;margin-top:24px;font-size:12px}
th{background:#111827;padding:8px;text-align:left;color:#8892a4}
td{padding:7px 8px;border-bottom:1px solid #1a2030;color:#ccc}
.warn{background:rgba(245,158,11,.1);border:1px solid rgba(245,158,11,.3);padding:12px;border-radius:6px;color:#f59e0b;margin-bottom:20px;font-size:12px}
</style>
</head><body>
<h2>⚡ StoreOS — Password Reset</h2>

<div class="warn">⚠ DELETE this file after use: <code>reset_password.php</code></div>

<?php if ($msg): ?><div class="msg"><?= $msg ?></div><?php endif; ?>
<?php if ($error): ?><div class="err"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<form method="POST">
    <label style="font-size:12px;color:#8892a4;display:block;margin-bottom:4px">Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? 'admin@store.com') ?>" required>
    <label style="font-size:12px;color:#8892a4;display:block;margin-bottom:4px">New Password</label>
    <input type="text" name="password" value="admin123" required>
    <button type="submit">Reset Password</button>
</form>

<table>
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Active</th><th>Last Login</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= $u['id'] ?></td>
        <td><?= htmlspecialchars($u['name']) ?></td>
        <td style="color:#00d4aa"><?= htmlspecialchars($u['email']) ?></td>
        <td><?= $u['role'] ?></td>
        <td><?= $u['is_active'] ? '✅' : '❌' ?></td>
        <td style="color:#8892a4"><?= $u['last_login'] ?? 'Never' ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</body></html>