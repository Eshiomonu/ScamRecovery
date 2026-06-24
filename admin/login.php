<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — ScamRecovery Legal</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root { --ink: #0a0a0f; --cream: #f5f0e8; --gold: #c9a84c; --border: rgba(201,168,76,0.2); --danger: #ff6b6b; }
* { box-sizing: border-box; margin: 0; padding: 0; }
body {
  font-family: 'DM Sans', sans-serif; background: var(--ink); color: var(--cream);
  min-height: 100vh; display: grid; place-items: center;
  background-image: repeating-linear-gradient(0deg, transparent, transparent 79px, rgba(201,168,76,0.03) 79px, rgba(201,168,76,0.03) 80px),
                    repeating-linear-gradient(90deg, transparent, transparent 79px, rgba(201,168,76,0.03) 79px, rgba(201,168,76,0.03) 80px);
}
.login-card {
  background: #0f0f1a; border: 1px solid var(--border); border-radius: 8px;
  padding: 2.5rem; width: 100%; max-width: 400px; margin: 1rem;
}
.login-logo { font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; font-weight: 700; color: var(--gold); text-align: center; margin-bottom: 0.25rem; }
.login-logo span { color: var(--cream); font-weight: 400; }
.login-sub { text-align: center; font-size: 0.82rem; color: rgba(245,240,232,0.4); margin-bottom: 2rem; }
.field { margin-bottom: 1.1rem; }
label { font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em; color: rgba(245,240,232,0.6); display: block; margin-bottom: 0.4rem; }
input {
  width: 100%; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1);
  color: var(--cream); padding: 0.85rem 1rem; border-radius: 3px;
  font-family: 'DM Sans', sans-serif; font-size: 0.95rem; transition: border-color 0.2s;
}
input:focus { outline: none; border-color: var(--gold); }
.btn-login {
  width: 100%; background: var(--gold); color: #0a0a0f; border: none; padding: 0.9rem;
  border-radius: 3px; font-weight: 600; font-family: 'DM Sans', sans-serif; font-size: 1rem;
  cursor: pointer; transition: background 0.2s; margin-top: 0.5rem;
}
.btn-login:hover { background: #e8d5a3; }
.error-msg { background: rgba(255,107,107,0.1); border: 1px solid rgba(255,107,107,0.3); color: var(--danger); padding: 0.75rem 1rem; border-radius: 3px; font-size: 0.85rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem; }
.back-link { display: block; text-align: center; margin-top: 1.5rem; color: rgba(245,240,232,0.35); text-decoration: none; font-size: 0.82rem; transition: color 0.2s; }
.back-link:hover { color: var(--gold); }
</style>
</head>
<body>
<?php
require_once '../includes/config.php';
session_start();
if (isAdmin()) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        try {
            $db = getDB();
            $stmt = $db->prepare("SELECT * FROM admin_users WHERE (username=? OR email=?) AND is_active=1");
            $stmt->execute([$username, $username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['full_name'];
                $_SESSION['admin_role'] = $admin['role'];
                $db->prepare("UPDATE admin_users SET last_login=NOW() WHERE id=?")->execute([$admin['id']]);
                header('Location: index.php');
                exit;
            } else {
                $error = 'Invalid username or password';
                // Add small delay to prevent brute force
                sleep(1);
            }
        } catch(Exception $e) {
            $error = 'Login failed. Please try again.';
        }
    } else {
        $error = 'Please enter both username and password';
    }
}
?>
<div class="login-card">
  <div class="login-logo">ScamRecovery <span>Legal</span></div>
  <div class="login-sub">Admin Portal · Secure Access Only</div>

  <?php if($error): ?>
  <div class="error-msg">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" autocomplete="off">
    <div class="field">
      <label>Username or Email</label>
      <input type="text" name="username" placeholder="admin@scamrecovery.com" required autofocus value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
    </div>
    <div class="field">
      <label>Password</label>
      <input type="password" name="password" placeholder="••••••••" required>
    </div>
    <button type="submit" class="btn-login">→ Sign In</button>
  </form>
  <a href="../index.php" class="back-link">← Return to Website</a>
</div>
</body>
</html>
