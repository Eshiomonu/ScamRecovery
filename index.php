<?php
require_once 'includes/config.php';
try {
  $db = getDB();
  $lawyers = $db->query("SELECT * FROM lawyers WHERE is_active=1 ORDER BY cases_handled DESC")->fetchAll();
} catch(Exception $e) { $lawyers = []; }
$defaultLawyers = [
  ['full_name'=>'Thomas Smith','specialization'=>'Cyber Fraud & Financial Recovery','bio'=>'Senior counsel with 8 years specializing in digital fraud recovery and international asset tracing.','cases_handled'=>142,'success_rate'=>87.50,'emoji'=>'👩🏾‍⚖️'],
  ['full_name'=>'Emily Johnson','specialization'=>'Investment Fraud & Cryptocurrency','bio'=>'Expert in blockchain forensics and cross-border fraud litigation with a proven track record.','cases_handled'=>98,'success_rate'=>82.65,'emoji'=>'👨🏾‍⚖️'],
  ['full_name'=>'Fatima Al-Hassan','specialization'=>'Romance & Identity Fraud','bio'=>'Dedicated advocate for victims of online romance scams and identity theft with strong investigative skills.','cases_handled'=>76,'success_rate'=>79.20,'emoji'=>'👩🏽‍⚖️'],
  ['full_name'=>'Ahmed Mohammed','specialization'=>'Real Estate & Identity Fraud','bio'=>'Experienced attorney with a focus on real estate fraud and identity theft cases.','cases_handled'=>65,'success_rate'=>75.40,'emoji'=>'👨🏽‍⚖️'],
];
$displayLawyers = !empty($lawyers) ? $lawyers : $defaultLawyers;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ScamRecovery Legal Agency — Fight Back. Recover What's Yours.</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
  --ink: #0a0a0f;
  --cream: #f5f0e8;
  --gold: #c9a84c;
  --gold-light: #e8d5a3;
  --crimson: #8b1a1a;
  --slate: #2c3347;
  --mist: #e8eaf0;
  --text-body: #3a3a4a;
  --border: rgba(201,168,76,0.25);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

html { scroll-behavior: smooth; }

body {
  font-family: 'DM Sans', sans-serif;
  background: var(--ink);
  color: var(--cream);
  overflow-x: hidden;
}

/* ── NAV ── */
nav {
  position: fixed; top: 0; left: 0; right: 0; z-index: 100;
  display: flex; align-items: center; justify-content: space-between;
  padding: 1.25rem 5%;
  background: rgba(10,10,15,0.85);
  backdrop-filter: blur(12px);
  border-bottom: 1px solid var(--border);
}
.nav-logo {
  font-family: 'Cormorant Garamond', serif;
  font-size: 1.5rem; font-weight: 700;
  color: var(--gold); letter-spacing: 0.02em;
  text-decoration: none;
}
.nav-logo span { color: var(--cream); font-weight: 300; }
.nav-links { display: flex; gap: 2.5rem; list-style: none; }
.nav-links a {
  color: rgba(245,240,232,0.7); text-decoration: none;
  font-size: 0.85rem; font-weight: 500; letter-spacing: 0.08em;
  text-transform: uppercase; transition: color 0.2s;
}
.nav-links a:hover { color: var(--gold); }
.nav-cta {
  background: var(--gold); color: var(--ink) !important;
  padding: 0.6rem 1.5rem; border-radius: 2px;
  font-weight: 600 !important;
}
.nav-cta:hover { background: var(--gold-light) !important; color: var(--ink) !important; }

/* ── HERO ── */
.hero {
  min-height: 100vh;
  display: grid; place-items: center;
  padding: 8rem 5% 4rem;
  position: relative;
  background:
    radial-gradient(ellipse 80% 60% at 50% 0%, rgba(201,168,76,0.08) 0%, transparent 60%),
    linear-gradient(180deg, #0a0a0f 0%, #111220 100%);
}
.hero::before {
  content: '';
  position: absolute; inset: 0;
  background-image: repeating-linear-gradient(
    0deg, transparent, transparent 79px,
    rgba(201,168,76,0.04) 79px, rgba(201,168,76,0.04) 80px
  ),
  repeating-linear-gradient(
    90deg, transparent, transparent 79px,
    rgba(201,168,76,0.04) 79px, rgba(201,168,76,0.04) 80px
  );
  pointer-events: none;
}
.hero-inner { text-align: center; max-width: 900px; position: relative; }

.hero-badge {
  display: inline-flex; align-items: center; gap: 0.5rem;
  background: rgba(201,168,76,0.12); border: 1px solid var(--border);
  padding: 0.4rem 1rem; border-radius: 100px;
  font-size: 0.78rem; font-weight: 500; letter-spacing: 0.1em;
  text-transform: uppercase; color: var(--gold);
  margin-bottom: 2rem;
  animation: fadeUp 0.8s ease both;
}
.hero-badge::before { content: '⚖'; font-size: 0.9rem; }

h1 {
  font-family: 'Cormorant Garamond', serif;
  font-size: clamp(3rem, 7vw, 6rem);
  font-weight: 700; line-height: 1.05;
  letter-spacing: -0.02em;
  animation: fadeUp 0.8s 0.1s ease both;
}
h1 em { font-style: italic; color: var(--gold); }

.hero-sub {
  font-size: 1.15rem; color: rgba(245,240,232,0.6);
  max-width: 600px; margin: 1.5rem auto 0;
  line-height: 1.75; font-weight: 300;
  animation: fadeUp 0.8s 0.2s ease both;
}

.hero-actions {
  display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;
  margin-top: 3rem;
  animation: fadeUp 0.8s 0.3s ease both;
}
.btn-primary {
  display: inline-flex; align-items: center; gap: 0.6rem;
  background: var(--gold); color: var(--ink);
  padding: 1rem 2.5rem; border-radius: 2px;
  font-weight: 600; font-size: 0.95rem;
  text-decoration: none; letter-spacing: 0.03em;
  transition: all 0.2s; border: 2px solid var(--gold);
}
.btn-primary:hover { background: transparent; color: var(--gold); }
.btn-secondary {
  display: inline-flex; align-items: center; gap: 0.6rem;
  background: transparent; color: var(--cream);
  padding: 1rem 2.5rem; border-radius: 2px;
  font-weight: 500; font-size: 0.95rem;
  text-decoration: none; letter-spacing: 0.03em;
  border: 1px solid rgba(245,240,232,0.25);
  transition: all 0.2s;
}
.btn-secondary:hover { border-color: var(--gold); color: var(--gold); }

.hero-stats {
  display: flex; gap: 4rem; justify-content: center;
  margin-top: 5rem; padding-top: 3rem;
  border-top: 1px solid var(--border);
  animation: fadeUp 0.8s 0.4s ease both;
}
.stat-item { text-align: center; }
.stat-number {
  font-family: 'Cormorant Garamond', serif;
  font-size: 2.8rem; font-weight: 700; color: var(--gold);
  line-height: 1;
}
.stat-label {
  font-size: 0.78rem; color: rgba(245,240,232,0.5);
  text-transform: uppercase; letter-spacing: 0.1em;
  margin-top: 0.4rem;
}

/* ── MARQUEE ── */
.marquee-bar {
  background: var(--gold);
  padding: 0.75rem 0; overflow: hidden;
}
.marquee-track {
  display: flex; gap: 3rem;
  animation: marquee 25s linear infinite;
  white-space: nowrap;
}
.marquee-item {
  font-size: 0.78rem; font-weight: 600; letter-spacing: 0.15em;
  text-transform: uppercase; color: var(--ink);
  flex-shrink: 0;
}
.marquee-dot { color: rgba(10,10,15,0.4); }

/* ── SECTION COMMON ── */
section { padding: 6rem 5%; }
.section-label {
  font-size: 0.75rem; font-weight: 600; letter-spacing: 0.2em;
  text-transform: uppercase; color: var(--gold);
  margin-bottom: 1rem;
}
.section-title {
  font-family: 'Cormorant Garamond', serif;
  font-size: clamp(2.2rem, 4vw, 3.5rem);
  font-weight: 700; line-height: 1.1;
}
.section-title em { color: var(--gold); font-style: italic; }
.section-desc {
  color: rgba(245,240,232,0.55); font-size: 1rem;
  line-height: 1.8; max-width: 550px; font-weight: 300;
}

/* ── HOW IT WORKS ── */
.how-section { background: #0d0d14; }
.how-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 2px; margin-top: 4rem;
  border: 1px solid var(--border);
}
.how-step {
  padding: 2.5rem 2rem;
  background: rgba(255,255,255,0.02);
  border: 1px solid var(--border);
  position: relative; transition: background 0.3s;
}
.how-step:hover { background: rgba(201,168,76,0.05); }
.step-num {
  font-family: 'Cormorant Garamond', serif;
  font-size: 4rem; font-weight: 700;
  color: rgba(201,168,76,0.15); line-height: 1;
  margin-bottom: 1rem;
}
.step-icon { font-size: 1.8rem; margin-bottom: 1rem; }
.step-title { font-weight: 600; font-size: 1.05rem; margin-bottom: 0.6rem; }
.step-desc { font-size: 0.88rem; color: rgba(245,240,232,0.5); line-height: 1.7; }

/* ── SCAM TYPES ── */
.scams-section { background: var(--ink); }
.scams-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
  gap: 1rem; margin-top: 3rem;
}
.scam-card {
  padding: 1.5rem;
  border: 1px solid var(--border);
  border-radius: 4px;
  background: rgba(255,255,255,0.02);
  transition: all 0.25s; cursor: default;
}
.scam-card:hover {
  border-color: var(--gold);
  background: rgba(201,168,76,0.06);
  transform: translateY(-3px);
}
.scam-icon { font-size: 1.8rem; margin-bottom: 0.75rem; }
.scam-name { font-size: 0.9rem; font-weight: 600; }
.scam-desc { font-size: 0.78rem; color: rgba(245,240,232,0.45); margin-top: 0.3rem; line-height: 1.5; }

/* ── LAWYERS ── */
.lawyers-section { background: #0d0d14; }
.lawyers-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3.5rem; }
.lawyers-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 1.5rem;
}
.lawyer-card {
  border: 1px solid var(--border);
  overflow: hidden;
  transition: transform 0.3s, border-color 0.3s;
}
.lawyer-card:hover { transform: translateY(-4px); border-color: var(--gold); }
.lawyer-photo {
  height: 240px; background: linear-gradient(135deg, #1a1a2e 0%, #2c3347 100%);
  display: grid; place-items: center; font-size: 5rem;
  position: relative; overflow: hidden;
}
.lawyer-photo::after {
  content: ''; position: absolute; bottom: 0; left: 0; right: 0;
  height: 40%; background: linear-gradient(transparent, rgba(13,13,20,0.8));
}
.lawyer-info { padding: 1.5rem; }
.lawyer-name { font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; font-weight: 700; }
.lawyer-spec { font-size: 0.8rem; color: var(--gold); font-weight: 500; margin: 0.3rem 0 0.8rem; }
.lawyer-bio { font-size: 0.85rem; color: rgba(245,240,232,0.55); line-height: 1.6; }
.lawyer-stats {
  display: flex; gap: 1.5rem; margin-top: 1rem;
  padding-top: 1rem; border-top: 1px solid var(--border);
}
.lstat { font-size: 0.78rem; color: rgba(245,240,232,0.5); }
.lstat strong { display: block; color: var(--gold); font-size: 1rem; font-weight: 600; }

/* ── CTA BAND ── */
.cta-band {
  background: var(--gold);
  padding: 5rem 5%;
  text-align: center;
}
.cta-band h2 {
  font-family: 'Cormorant Garamond', serif;
  font-size: clamp(2.5rem, 5vw, 4rem);
  font-weight: 700; color: var(--ink);
  margin-bottom: 1rem;
}
.cta-band p { color: rgba(10,10,15,0.65); margin-bottom: 2.5rem; font-size: 1.05rem; }
.btn-dark {
  display: inline-flex; align-items: center; gap: 0.6rem;
  background: var(--ink); color: var(--gold);
  padding: 1rem 2.5rem; border-radius: 2px;
  font-weight: 600; text-decoration: none;
  letter-spacing: 0.03em; transition: all 0.2s;
}
.btn-dark:hover { background: #1a1a2e; }

/* ── FOOTER ── */
footer {
  background: #070709;
  padding: 4rem 5% 2rem;
  border-top: 1px solid var(--border);
}
.footer-grid {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1fr;
  gap: 3rem; margin-bottom: 3rem;
}
.footer-brand p { font-size: 0.88rem; color: rgba(245,240,232,0.4); line-height: 1.7; margin-top: 1rem; }
.footer-col h4 {
  font-size: 0.78rem; font-weight: 600; letter-spacing: 0.15em;
  text-transform: uppercase; color: var(--gold); margin-bottom: 1rem;
}
.footer-col ul { list-style: none; }
.footer-col li { margin-bottom: 0.5rem; }
.footer-col a { color: rgba(245,240,232,0.45); text-decoration: none; font-size: 0.88rem; transition: color 0.2s; }
.footer-col a:hover { color: var(--gold); }
.footer-bottom {
  padding-top: 2rem; border-top: 1px solid var(--border);
  display: flex; justify-content: space-between; align-items: center;
  font-size: 0.8rem; color: rgba(245,240,232,0.3);
}

/* ── ALERT BANNER ── */
.alert-banner {
  background: rgba(139,26,26,0.3);
  border: 1px solid rgba(139,26,26,0.5);
  border-radius: 4px;
  padding: 1rem 1.5rem;
  font-size: 0.88rem;
  color: #ffaaaa;
  display: flex; align-items: center; gap: 0.75rem;
  max-width: 800px; margin: 2rem auto 0;
  text-align: left;
  animation: fadeUp 0.8s 0.5s ease both;
}

/* ── ANIMATIONS ── */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: translateY(0); }
}
@keyframes marquee {
  from { transform: translateX(0); }
  to   { transform: translateX(-50%); }
}

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
  .nav-links { display: none; }
  .hero-stats { gap: 2rem; flex-wrap: wrap; }
  .footer-grid { grid-template-columns: 1fr 1fr; }
  .lawyers-header { flex-direction: column; gap: 1rem; }
}
</style>
</head>
<body>

<!-- NAVIGATION -->
<nav>
  <a href="index.php" class="nav-logo">ScamRecovery <span>Legal</span></a>
  <ul class="nav-links">
    <li><a href="#how-it-works">How It Works</a></li>
    <li><a href="#scam-types">Scam Types</a></li>
    <li><a href="#our-lawyers">Our Lawyers</a></li>
    <li><a href="track.php">Track Case</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li><a href="file-case.php" class="nav-cta">File a Case</a></li>
  </ul>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-inner">
    <span class="hero-badge">Certified Fraud Recovery Attorneys</span>
    <h1>You Were <em>Deceived.</em><br>We Will <em>Fight Back.</em></h1>
    <p class="hero-sub">ScamRecovery Legal Agency connects fraud victims with experienced attorneys who specialize in recovering money, assets, and justice from scammers and fraudsters — nationally and internationally.</p>

    <div class="hero-actions">
      <a href="file-case.php" class="btn-primary">→ File Your Case Today</a>
      <a href="track.php" class="btn-secondary">Track Existing Case</a>
    </div>

    <div class="alert-banner">
      ⚠️ <strong>Urgent?</strong> If you were scammed recently (within 72 hours), contact us immediately — early action dramatically increases recovery chances.
    </div>

    <div class="hero-stats">
      <div class="stat-item">
        <div class="stat-number">$2.4B+</div>
        <div class="stat-label">Recovered for Clients</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">850+</div>
        <div class="stat-label">Cases Resolved</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">84%</div>
        <div class="stat-label">Success Rate</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">5+</div>
        <div class="stat-label">Expert Attorneys</div>
      </div>
    </div>
  </div>
</section>

<!-- MARQUEE -->
<div class="marquee-bar">
  <div class="marquee-track">
    <?php $items = ['Romance Scams','Investment Fraud','Crypto Recovery','Phishing Attacks','BEC Fraud','Lottery Scams','Tech Support Fraud','Impersonation','Real Estate Fraud','Identity Theft'];
    $html = '';
    for($i=0;$i<3;$i++) foreach($items as $item) $html .= "<span class='marquee-item'>$item <span class='marquee-dot'>◆</span></span>";
    echo $html; ?>
  </div>
</div>

<!-- HOW IT WORKS -->
<section class="how-section" id="how-it-works">
  <div class="section-label">The Process</div>
  <h2 class="section-title">Simple Steps to <em>Recovery</em></h2>
  <div class="how-grid">
    <div class="how-step">
      <div class="step-num">01</div>
      <div class="step-icon">📋</div>
      <div class="step-title">File Your Report</div>
      <div class="step-desc">Complete our secure online form with details about the scam — who, what, when, and how much was lost.</div>
    </div>
    <div class="how-step">
      <div class="step-num">02</div>
      <div class="step-icon">📎</div>
      <div class="step-title">Upload Evidence</div>
      <div class="step-desc">Attach screenshots, videos, chat logs, payment receipts, and any communication you have with the fraudster.</div>
    </div>
    <div class="how-step">
      <div class="step-num">03</div>
      <div class="step-icon">⚖️</div>
      <div class="step-title">Lawyer Review</div>
      <div class="step-desc">One of our specialized fraud attorneys will review your case and contact you within 24 hours to discuss next steps.</div>
    </div>
    <div class="how-step">
      <div class="step-num">04</div>
      <div class="step-icon">🎯</div>
      <div class="step-title">Legal Action</div>
      <div class="step-desc">We pursue every legal avenue — civil litigation, criminal complaints, asset tracing, and international cooperation.</div>
    </div>
    <div class="how-step">
      <div class="step-num">05</div>
      <div class="step-icon">💰</div>
      <div class="step-title">Asset Recovery</div>
      <div class="step-desc">We work to recover your money, assets, and goods through court orders, enforcement actions, and settlements.</div>
    </div>
  </div>
</section>

<!-- SCAM TYPES -->
<section class="scams-section" id="scam-types">
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:start;max-width:1400px;margin:0 auto;">
    <div>
      <div class="section-label">We Handle</div>
      <h2 class="section-title">All Types of <em>Fraud</em></h2>
      <p class="section-desc" style="margin-top:1rem;">From online romance scams to sophisticated investment fraud — our attorneys have seen it all and know how to fight back.</p>
      <a href="file-case.php" class="btn-primary" style="margin-top:2rem;display:inline-flex;">File Your Case →</a>
    </div>
    <div class="scams-grid">
      <?php
      $scams = [
        ['💘','Romance Scam','Fake relationships designed to extort money'],
        ['📈','Investment Fraud','Ponzi schemes, fake brokers, fake returns'],
        ['₿','Crypto Scam','Fake exchanges, rug pulls, wallet draining'],
        ['🎣','Phishing','Fake websites and emails stealing credentials'],
        ['📧','BEC Fraud','Business email compromise and wire fraud'],
        ['🏆','Lottery Scam','Fake prizes requiring upfront payment'],
        ['💻','Tech Support','Fake IT support gaining remote access'],
        ['🎭','Impersonation','Fake officials, banks, or government agents'],
        ['🏠','Real Estate','Fake property listings and title fraud'],
        ['🪪','Identity Theft','Fraudulent use of personal information'],
      ];
      foreach($scams as [$icon,$name,$desc]):
      ?>
      <div class="scam-card">
        <div class="scam-icon"><?=$icon?></div>
        <div class="scam-name"><?=$name?></div>
        <div class="scam-desc"><?=$desc?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- OUR LAWYERS -->

<section class="lawyers-section" id="our-lawyers">
  <div class="lawyers-header">
    <div>
      <div class="section-label">Our Team</div>
      <h2 class="section-title">Expert <em>Attorneys</em></h2>
    </div>
    <p class="section-desc">Each lawyer on our team is specifically trained in fraud law, digital forensics, and asset recovery.</p>
  </div>
  <div class="lawyers-grid">
    <?php foreach($displayLawyers as $l): ?>
    <div class="lawyer-card">
      <div class="lawyer-photo"><?= $l['emoji'] ?? '⚖️' ?></div>
      <div class="lawyer-info">
        <div class="lawyer-name"><?= htmlspecialchars($l['full_name']) ?></div>
        <div class="lawyer-spec"><?= htmlspecialchars($l['specialization']) ?></div>
        <div class="lawyer-bio"><?= htmlspecialchars($l['bio']) ?></div>
        <div class="lawyer-stats">
          <div class="lstat"><strong><?= $l['cases_handled'] ?>+</strong>Cases</div>
          <div class="lstat"><strong><?= number_format($l['success_rate'],1) ?>%</strong>Success</div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- CTA BAND -->
<div class="cta-band">
  <h2>Don't Wait. Every Hour Matters.</h2>
  <p>The faster you act, the better your chances of recovering what's yours.</p>
  <a href="file-case.php" class="btn-dark">→ File Your Case Now — It's Free to Start</a>
</div>

<!-- FOOTER -->
<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <a href="index.php" class="nav-logo" style="font-size:1.4rem;">ScamRecovery <span>Legal</span></a>
      <p>Leading fraud recovery legal agency. We fight for victims of scams and fraudsters, recovering money, assets, and justice through expert legal action.</p>
    </div>
    <div class="footer-col">
      <h4>Services</h4>
      <ul>
        <li><a href="file-case.php">File a Case</a></li>
        <li><a href="track.php">Track Case</a></li>
        <li><a href="#how-it-works">How It Works</a></li>
        <li><a href="#scam-types">Scam Types</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Company</h4>
      <ul>
        <li><a href="#our-lawyers">Our Lawyers</a></li>
        <li><a href="contact.php">Contact Us</a></li>
        <li><a href="#">Privacy Policy</a></li>
        <li><a href="#">Terms of Service</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Contact</h4>
      <ul>
        <li><a href="mailto:contact@scamrecovery.com">contact@scamrecovery.com</a></li>
        <li><a href="tel:+2348001234567">+917 123 4567</a></li>
        <li><a href="#">Texas, USA</a></li>
        <li><a href="#">Mon–Fri: 8AM–6PM</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© <?= date('Y') ?> ScamRecovery Legal Agency. All rights reserved.</span>
    <span>NBA Certified · Confidential & Secure</span>
  </div>
</footer>

</body>
</html>
