<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us — ScamRecovery Legal Agency</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root { --ink: #0a0a0f; --cream: #f5f0e8; --gold: #c9a84c; --border: rgba(201,168,76,0.2); }
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:var(--ink);color:var(--cream);}
nav{display:flex;align-items:center;justify-content:space-between;padding:1.25rem 5%;background:rgba(10,10,15,0.9);border-bottom:1px solid var(--border);position:sticky;top:0;z-index:100;}
.nav-logo{font-family:'Cormorant Garamond',serif;font-size:1.4rem;font-weight:700;color:var(--gold);text-decoration:none;}
.nav-logo span{color:var(--cream);font-weight:300;}
.nav-back{color:rgba(245,240,232,0.6);text-decoration:none;font-size:0.85rem;}
.nav-back:hover{color:var(--gold);}
.page-header{background:linear-gradient(180deg,#111220 0%,var(--ink) 100%);padding:4rem 5%;text-align:center;border-bottom:1px solid var(--border);}
.page-header h1{font-family:'Cormorant Garamond',serif;font-size:3rem;font-weight:700;}
.page-header h1 em{color:var(--gold);font-style:italic;}
.contact-grid{display:grid;grid-template-columns:1fr 1fr;gap:4rem;max-width:1100px;margin:4rem auto;padding:0 5%;}
.info-section h2{font-family:'Cormorant Garamond',serif;font-size:2rem;font-weight:700;margin-bottom:1rem;}
.info-section h2 em{color:var(--gold);font-style:italic;}
.info-section p{color:rgba(245,240,232,0.6);line-height:1.8;margin-bottom:2rem;}
.contact-item{display:flex;gap:1rem;margin-bottom:1.25rem;align-items:flex-start;}
.ci-icon{font-size:1.4rem;flex-shrink:0;margin-top:0.1rem;}
.ci-label{font-size:0.72rem;font-weight:600;text-transform:uppercase;letter-spacing:0.1em;color:rgba(245,240,232,0.4);margin-bottom:0.2rem;}
.ci-val{font-size:0.95rem;}
.ci-val a{color:var(--gold);text-decoration:none;}
.contact-form .field{margin-bottom:1.1rem;}
label{font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.1em;color:rgba(245,240,232,0.6);display:block;margin-bottom:0.4rem;}
input,textarea,select{width:100%;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.1);color:var(--cream);padding:0.85rem 1rem;border-radius:3px;font-family:'DM Sans',sans-serif;font-size:0.95rem;transition:border-color 0.2s;}
input::placeholder,textarea::placeholder{color:rgba(245,240,232,0.2);}
input:focus,textarea:focus,select:focus{outline:none;border-color:var(--gold);}
textarea{min-height:130px;resize:vertical;}
.btn-submit{background:var(--gold);color:#0a0a0f;border:none;padding:0.9rem 2rem;border-radius:3px;font-weight:600;font-family:'DM Sans',sans-serif;font-size:0.95rem;cursor:pointer;transition:background 0.2s;width:100%;}
.btn-submit:hover{background:#e8d5a3;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}
.success-msg{background:rgba(81,207,102,0.1);border:1px solid rgba(81,207,102,0.3);color:#51cf66;padding:1rem 1.25rem;border-radius:3px;font-size:0.88rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:0.5rem;}
footer{background:#070709;padding:2rem 5%;text-align:center;border-top:1px solid var(--border);font-size:0.8rem;color:rgba(245,240,232,0.3);}
@media(max-width:768px){.contact-grid{grid-template-columns:1fr}.form-row{grid-template-columns:1fr}}
</style>
</head>
<body>
<?php
require_once 'includes/config.php';
$sent = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $phone = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    if ($name && $email && strlen($message) >= 20) {
        try {
            $db = getDB();
            $db->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?,?,?,?,?)")->execute([$name, $email, $phone, $subject, $message]);
            $sent = true;
        } catch(Exception $e) { $error = 'Submission failed. Please try again.'; }
    } else { $error = 'Please fill in all required fields (name, email, message must be 20+ characters).'; }
}
?>
<nav>
  <a href="index.php" class="nav-logo">ScamRecovery <span>Legal</span></a>
  <a href="index.php" class="nav-back">← Home</a>
</nav>
<div class="page-header">
  <h1>Get In <em>Touch</em></h1>
  <p>Questions about your case? We're here to help.</p>
</div>
<div class="contact-grid">
  <div class="info-section">
    <h2>We're Ready to <em>Help</em></h2>
    <p>Whether you need to ask a question before filing, want an update, or need urgent advice — our team is available during business hours and responds to all inquiries within 24 hours.</p>
    <div class="contact-item"><div class="ci-icon">📧</div><div><div class="ci-label">Email</div><div class="ci-val"><a href="mailto:contact@scamrecovery.com">contact@scamrecovery.com</a></div></div></div>
    <div class="contact-item"><div class="ci-icon">📞</div><div><div class="ci-label">Phone</div><div class="ci-val"><a href="tel:+2348001234567">+917 123 4567</a></div></div></div>
    <div class="contact-item"><div class="ci-icon">🕐</div><div><div class="ci-label">Hours</div><div class="ci-val">Monday – Friday: 8:00 AM – 6:00 PM WAT<br>Emergencies: 24/7 email response</div></div></div>
    <div class="contact-item"><div class="ci-icon">📍</div><div><div class="ci-label">Address</div><div class="ci-val">Texas, USA</div></div></div>
  </div>
  <div class="contact-form">
    <?php if($sent): ?>
    <div class="success-msg">✅ Message sent! We'll respond to <?= htmlspecialchars($_POST['email'] ?? '') ?> within 24 hours.</div>
    <?php elseif($error): ?>
    <div style="background:rgba(255,107,107,0.1);border:1px solid rgba(255,107,107,0.3);color:#ff6b6b;padding:0.85rem 1rem;border-radius:3px;margin-bottom:1rem;font-size:0.85rem;">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
      <div class="form-row">
        <div class="field"><label>Full Name *</label><input type="text" name="name" required placeholder="Your name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"></div>
        <div class="field"><label>Email *</label><input type="email" name="email" required placeholder="your@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></div>
      </div>
      <div class="form-row">
        <div class="field"><label>Phone</label><input type="tel" name="phone" placeholder="+917 123 4567"></div>
        <div class="field"><label>Subject</label>
          <select name="subject">
            <option value="">— Select Topic —</option>
            <option value="General Inquiry">General Inquiry</option>
            <option value="Case Status">Case Status Update</option>
            <option value="New Case">New Case Question</option>
            <option value="Urgent">Urgent Assistance</option>
            <option value="Other">Other</option>
          </select>
        </div>
      </div>
      <div class="field"><label>Message *</label><textarea name="message" required placeholder="Describe your situation or question..."><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea></div>
      <button type="submit" class="btn-submit">→ Send Message</button>
      <p style="font-size:0.75rem;color:rgba(245,240,232,0.3);text-align:center;margin-top:0.75rem;">All messages are confidential and handled with attorney-client privilege.</p>
    </form>
  </div>
</div>
<footer>© <?= date('Y') ?> ScamRecovery Legal Agency · All Rights Reserved</footer>
</body>
</html>
