<?php
// pages/login.php
// Loaded by index.php — session.php and app.php already required.
// Do NOT require them again here.

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$email || !$password) {
        $error = 'Email and password are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        require_once __DIR__ . '/../config/database.php';
        $pdo  = getDB();
        $stmt = $pdo->prepare(
            'SELECT id, name, email, password_hash, role, is_active FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $error = 'Invalid email or password.';
        } elseif (!$user['is_active']) {
            $error = 'Account disabled. Contact an administrator.';
        } else {
            // Sign JWT
            $token = jwtSign([
                'user_id' => $user['id'],
                'name'    => $user['name'],
                'email'   => $user['email'],
                'role'    => $user['role'],
            ]);

            // Create PHP session
            sessionLogin($token, $user);

            // Update last login
            $pdo->prepare('UPDATE users SET last_login = NOW() WHERE id = ?')
                ->execute([$user['id']]);

            // Redirect to dashboard
            redirect('dashboard');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — <?= APP_NAME ?></title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script>(function(){const t=localStorage.getItem('theme')||'dark';document.documentElement.setAttribute('data-theme',t);})()</script>
<style>
:root{--bg:#070b12;--surf:#0d1320;--card:#111827;--elev:#161f30;--bdr:rgba(255,255,255,0.06);--bdr2:rgba(255,255,255,0.11);--acc:#00d4aa;--acc-d:rgba(0,212,170,0.12);--acc-g:rgba(0,212,170,0.22);--bl:#3b82f6;--rd:#ef4444;--rd-d:rgba(239,68,68,0.12);--t1:#f0f4ff;--t2:#8892a4;--t3:#4b5563;--fn:'Outfit',sans-serif;--fm:'Space Mono',monospace;--tr:0.2s ease;--r:12px;--rs:8px;}
[data-theme="light"]{--bg:#f1f4f9;--surf:#fff;--card:#fff;--elev:#f0f2f8;--bdr:rgba(0,0,0,0.07);--bdr2:rgba(0,0,0,0.13);--t1:#0f172a;--t2:#64748b;--t3:#94a3b8;}
*,*::before,*::after{box-sizing:border-box;}
body{font-family:var(--fn);background:var(--bg);color:var(--t1);margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;}
.bg-grid{position:fixed;inset:0;background-image:linear-gradient(rgba(0,212,170,0.03) 1px,transparent 1px),linear-gradient(90deg,rgba(0,212,170,0.03) 1px,transparent 1px);background-size:48px 48px;pointer-events:none;z-index:0;}
.wrap{position:relative;z-index:1;width:100%;max-width:420px;padding:16px;}
.brand{text-align:center;margin-bottom:28px;}
.brand-logo{width:52px;height:52px;background:linear-gradient(135deg,var(--acc),var(--bl));border-radius:14px;display:inline-flex;align-items:center;justify-content:center;font-size:24px;color:#fff;margin-bottom:12px;}
.brand-name{font-size:26px;font-weight:700;letter-spacing:-.5px;}
.brand-sub{font-size:13px;color:var(--t2);}
.card{background:var(--card);border:1px solid var(--bdr);border-radius:var(--r);padding:32px;box-shadow:0 24px 48px rgba(0,0,0,.3);}
.card-title{font-size:18px;font-weight:700;margin-bottom:4px;}
.card-sub{font-size:12.5px;color:var(--t2);margin-bottom:24px;}
.form-group{margin-bottom:16px;}
.form-lbl{font-size:11.5px;font-weight:600;color:var(--t2);margin-bottom:6px;display:block;}
.input-wrap{position:relative;}
.input-wrap .ico{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--t3);font-size:15px;pointer-events:none;}
.form-input{width:100%;background:var(--elev);border:1px solid var(--bdr2);color:var(--t1);border-radius:var(--rs);font-family:var(--fn);font-size:13.5px;padding:10px 12px 10px 38px;outline:none;transition:all var(--tr);}
.form-input:focus{border-color:var(--acc);box-shadow:0 0 0 3px var(--acc-g);}
.form-input::placeholder{color:var(--t3);}
.toggle-pass{position:absolute;right:12px;top:50%;transform:translateY(-50%);color:var(--t3);font-size:15px;cursor:pointer;}
.btn-login{width:100%;background:var(--acc);color:#000;border:none;border-radius:var(--rs);padding:12px;font-family:var(--fn);font-size:14px;font-weight:700;cursor:pointer;transition:all var(--tr);margin-top:8px;}
.btn-login:hover{background:#00e6b8;transform:translateY(-1px);}
.error-banner{background:var(--rd-d);border:1px solid rgba(239,68,68,.3);border-radius:var(--rs);padding:10px 13px;font-size:12.5px;color:var(--rd);margin-bottom:16px;display:flex;align-items:center;gap:8px;}
.divider{display:flex;align-items:center;gap:10px;margin:20px 0;color:var(--t3);font-size:11px;}
.divider::before,.divider::after{content:'';flex:1;height:1px;background:var(--bdr);}
.demo-box{background:var(--elev);border:1px solid var(--bdr);border-radius:var(--rs);padding:12px 14px;}
.demo-row{display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px;}
.demo-row:last-child{margin-bottom:0;}
.demo-lbl{color:var(--t2);}
.demo-val{font-family:var(--fm);font-size:11px;color:var(--acc);cursor:pointer;padding:2px 6px;border-radius:4px;}
.demo-val:hover{background:var(--acc-d);}
.footer{text-align:center;margin-top:16px;font-size:11px;color:var(--t3);}
.theme-float{position:fixed;top:16px;right:16px;width:36px;height:36px;background:var(--surf);border:1px solid var(--bdr);border-radius:var(--rs);display:flex;align-items:center;justify-content:center;cursor:pointer;color:var(--t2);font-size:15px;}
</style>
</head>
<body>
<div class="bg-grid"></div>
<div class="theme-float" onclick="toggleTheme()"><i class="bi bi-moon-stars-fill" id="themeIco"></i></div>

<div class="wrap">
  <div class="brand">
    <div class="brand-logo"><i class="bi bi-lightning-charge-fill"></i></div>
    <div class="brand-name"><?= APP_NAME ?></div>
    <div class="brand-sub">Inventory Management System</div>
  </div>

  <div class="card">
    <div class="card-title">Welcome back</div>
    <div class="card-sub">Sign in to your account to continue</div>

    <?php if ($error): ?>
    <div class="error-banner">
      <i class="bi bi-exclamation-circle-fill"></i>
      <span><?= htmlspecialchars($error) ?></span>
    </div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label class="form-lbl">Email address</label>
        <div class="input-wrap">
          <i class="bi bi-envelope ico"></i>
          <input class="form-input" type="email" name="email" placeholder="admin@store.com"
                 autocomplete="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
      </div>
      <div class="form-group">
        <label class="form-lbl">Password</label>
        <div class="input-wrap">
          <i class="bi bi-lock ico"></i>
          <input class="form-input" type="password" id="pw" name="password"
                 placeholder="Enter your password" autocomplete="current-password">
          <i class="bi bi-eye toggle-pass" onclick="togglePw()"></i>
        </div>
      </div>
      <button type="submit" class="btn-login">Sign In</button>
    </form>

    <div class="divider">Demo credentials</div>
    <div class="demo-box">
      <div class="demo-row"><span class="demo-lbl">Email</span><span class="demo-val" onclick="fill()">admin@store.com</span></div>
      <div class="demo-row"><span class="demo-lbl">Password</span><span class="demo-val" onclick="fill()">admin123</span></div>
    </div>
  </div>

  <div class="footer"><?= APP_NAME ?> v<?= APP_VERSION ?> &nbsp;·&nbsp; &copy; <?= date('Y') ?></div>
</div>

<script>
function toggleTheme(){const c=document.documentElement.getAttribute('data-theme')||'dark',n=c==='dark'?'light':'dark';document.documentElement.setAttribute('data-theme',n);localStorage.setItem('theme',n);document.getElementById('themeIco').className=n==='dark'?'bi bi-moon-stars-fill':'bi bi-sun-fill';}
function togglePw(){const p=document.getElementById('pw');p.type=p.type==='password'?'text':'password';}
function fill(){document.querySelector('[name=email]').value='admin@store.com';document.querySelector('[name=password]').value='admin123';}
(function(){const t=localStorage.getItem('theme')||'dark';document.getElementById('themeIco').className=t==='dark'?'bi bi-moon-stars-fill':'bi bi-sun-fill';})();
</script>
</body>
</html>
<?php exit; // Stop index.php from adding layout after this ?>