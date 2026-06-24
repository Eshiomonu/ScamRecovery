<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>File a Case — ScamRecovery Legal Agency</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
  --ink: #0a0a0f; --cream: #f5f0e8; --gold: #c9a84c;
  --gold-light: #e8d5a3; --border: rgba(201,168,76,0.2);
  --input-bg: rgba(255,255,255,0.04);
  --input-border: rgba(255,255,255,0.12);
  --input-focus: rgba(201,168,76,0.5);
  --error: #ff6b6b; --success: #51cf66;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body {
  font-family: 'DM Sans', sans-serif;
  background: var(--ink); color: var(--cream);
  min-height: 100vh;
}
nav {
  display: flex; align-items: center; justify-content: space-between;
  padding: 1.25rem 5%; background: rgba(10,10,15,0.9);
  border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 100;
}
.nav-logo {
  font-family: 'Cormorant Garamond', serif; font-size: 1.4rem;
  font-weight: 700; color: var(--gold); text-decoration: none;
}
.nav-logo span { color: var(--cream); font-weight: 300; }
.nav-back { color: rgba(245,240,232,0.6); text-decoration: none; font-size: 0.85rem; display: flex; align-items: center; gap: 0.4rem; transition: color 0.2s; }
.nav-back:hover { color: var(--gold); }

.page-header {
  background: linear-gradient(180deg, #111220 0%, var(--ink) 100%);
  padding: 4rem 5% 3rem; text-align: center;
  border-bottom: 1px solid var(--border);
}
.page-header h1 { font-family: 'Cormorant Garamond', serif; font-size: 3rem; font-weight: 700; }
.page-header h1 em { color: var(--gold); font-style: italic; }
.page-header p { color: rgba(245,240,232,0.55); margin-top: 0.75rem; font-size: 1rem; }

/* PROGRESS BAR */
.progress-wrap { max-width: 700px; margin: 0 auto; padding: 2.5rem 5%; }
.progress-bar { display: flex; align-items: center; gap: 0; }
.progress-step {
  display: flex; flex-direction: column; align-items: center; flex: 1;
  position: relative;
}
.progress-step:not(:last-child)::after {
  content: ''; position: absolute; top: 16px; left: 50%; right: -50%;
  height: 2px; background: var(--border); z-index: 0;
}
.progress-step.completed::after { background: var(--gold); }
.step-circle {
  width: 32px; height: 32px; border-radius: 50%;
  border: 2px solid var(--border); background: var(--ink);
  display: grid; place-items: center; font-size: 0.75rem;
  font-weight: 600; color: rgba(245,240,232,0.4);
  z-index: 1; transition: all 0.3s;
}
.progress-step.active .step-circle { border-color: var(--gold); color: var(--gold); background: rgba(201,168,76,0.1); }
.progress-step.completed .step-circle { background: var(--gold); border-color: var(--gold); color: var(--ink); }
.step-label { font-size: 0.7rem; font-weight: 500; color: rgba(245,240,232,0.4); margin-top: 0.5rem; text-align: center; white-space: nowrap; }
.progress-step.active .step-label, .progress-step.completed .step-label { color: var(--gold); }

/* FORM CONTAINER */
.form-container { max-width: 800px; margin: 0 auto; padding: 1rem 5% 4rem; }

/* FORM PANELS */
.form-panel { display: none; }
.form-panel.active { display: block; animation: slideIn 0.3s ease; }
@keyframes slideIn { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: translateX(0); } }

.panel-title {
  font-family: 'Cormorant Garamond', serif; font-size: 1.8rem; font-weight: 700;
  margin-bottom: 0.4rem;
}
.panel-subtitle { color: rgba(245,240,232,0.5); font-size: 0.9rem; margin-bottom: 2rem; }

.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.25rem; }
.form-row.single { grid-template-columns: 1fr; }
.form-row.triple { grid-template-columns: 1fr 1fr 1fr; }

.field { display: flex; flex-direction: column; gap: 0.4rem; }
label { font-size: 0.8rem; font-weight: 600; letter-spacing: 0.05em; color: rgba(245,240,232,0.7); text-transform: uppercase; }
label span { color: var(--error); }

input, select, textarea {
  background: var(--input-bg); border: 1px solid var(--input-border);
  color: var(--cream); padding: 0.85rem 1rem; border-radius: 3px;
  font-family: 'DM Sans', sans-serif; font-size: 0.95rem;
  transition: border-color 0.2s, background 0.2s;
  width: 100%;
}
input::placeholder, textarea::placeholder { color: rgba(245,240,232,0.2); }
input:focus, select:focus, textarea:focus {
  outline: none; border-color: var(--gold);
  background: rgba(201,168,76,0.05);
}
select option { background: #1a1a2e; color: var(--cream); }
textarea { resize: vertical; min-height: 140px; }

.field-hint { font-size: 0.75rem; color: rgba(245,240,232,0.35); margin-top: 0.2rem; }
.field-error { font-size: 0.75rem; color: var(--error); margin-top: 0.2rem; display: none; }
.field.has-error input, .field.has-error select, .field.has-error textarea { border-color: var(--error); }
.field.has-error .field-error { display: block; }

/* CURRENCY FIELD */
.currency-input { display: flex; }
.currency-select {
  width: 90px; border-radius: 3px 0 0 3px; border-right: none;
  flex-shrink: 0;
}
.currency-amount { border-radius: 0 3px 3px 0; }

/* UPLOAD ZONE */
.upload-zone {
  border: 2px dashed rgba(201,168,76,0.3);
  border-radius: 6px; padding: 2.5rem 1.5rem;
  text-align: center; cursor: pointer;
  transition: all 0.25s; background: rgba(201,168,76,0.02);
  position: relative;
}
.upload-zone:hover, .upload-zone.dragover {
  border-color: var(--gold); background: rgba(201,168,76,0.06);
}
.upload-zone input[type="file"] {
  position: absolute; inset: 0; opacity: 0; cursor: pointer;
  width: 100%; height: 100%;
}
.upload-icon { font-size: 2.5rem; margin-bottom: 0.75rem; }
.upload-title { font-weight: 600; font-size: 1rem; margin-bottom: 0.4rem; }
.upload-desc { font-size: 0.82rem; color: rgba(245,240,232,0.4); line-height: 1.5; }
.upload-types { margin-top: 0.75rem; display: flex; gap: 0.5rem; flex-wrap: wrap; justify-content: center; }
.upload-type { font-size: 0.7rem; padding: 0.2rem 0.6rem; border: 1px solid var(--border); border-radius: 100px; color: rgba(245,240,232,0.4); }

.file-preview { display: flex; flex-direction: column; gap: 0.5rem; margin-top: 1rem; }
.file-item {
  display: flex; align-items: center; gap: 0.75rem;
  background: rgba(255,255,255,0.04); border: 1px solid var(--border);
  padding: 0.6rem 0.9rem; border-radius: 4px;
}
.file-type-badge {
  font-size: 0.65rem; font-weight: 700; padding: 0.2rem 0.4rem;
  border-radius: 2px; background: rgba(201,168,76,0.15); color: var(--gold);
  text-transform: uppercase; flex-shrink: 0;
}
.file-name { font-size: 0.85rem; flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.file-size { font-size: 0.75rem; color: rgba(245,240,232,0.35); flex-shrink: 0; }
.file-remove {
  cursor: pointer; color: rgba(245,240,232,0.3); font-size: 1.1rem;
  transition: color 0.2s; background: none; border: none; padding: 0; flex-shrink: 0;
}
.file-remove:hover { color: var(--error); }

/* NAVIGATION BUTTONS */
.form-nav {
  display: flex; justify-content: space-between; align-items: center;
  margin-top: 2.5rem; padding-top: 2rem;
  border-top: 1px solid var(--border);
}
.btn-next, .btn-prev, .btn-submit {
  padding: 0.9rem 2rem; border-radius: 3px; font-weight: 600;
  font-family: 'DM Sans', sans-serif; font-size: 0.95rem;
  cursor: pointer; border: none; transition: all 0.2s; letter-spacing: 0.02em;
}
.btn-next, .btn-submit { background: var(--gold); color: var(--ink); }
.btn-next:hover, .btn-submit:hover { background: var(--gold-light); }
.btn-prev { background: transparent; color: var(--cream); border: 1px solid var(--border); }
.btn-prev:hover { border-color: var(--gold); color: var(--gold); }
.btn-submit { display: flex; align-items: center; gap: 0.5rem; }

/* REVIEW PANEL */
.review-section { margin-bottom: 1.5rem; }
.review-section h4 {
  font-size: 0.75rem; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase;
  color: var(--gold); padding-bottom: 0.5rem; border-bottom: 1px solid var(--border); margin-bottom: 0.75rem;
}
.review-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem 2rem; }
.review-item { padding: 0.4rem 0; }
.review-key { font-size: 0.75rem; color: rgba(245,240,232,0.4); }
.review-val { font-size: 0.9rem; font-weight: 500; }

/* SUCCESS STATE */
.success-panel {
  text-align: center; padding: 3rem 2rem;
}
.success-icon { font-size: 4rem; margin-bottom: 1.5rem; }
.success-panel h2 { font-family: 'Cormorant Garamond', serif; font-size: 2.5rem; font-weight: 700; }
.success-panel h2 em { color: var(--gold); font-style: italic; }
.case-number-box {
  margin: 2rem auto; padding: 1.5rem 2rem;
  border: 2px solid var(--gold); max-width: 400px;
  border-radius: 4px; background: rgba(201,168,76,0.06);
}
.case-number-label { font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em; color: rgba(245,240,232,0.5); margin-bottom: 0.5rem; }
.case-number { font-family: 'Cormorant Garamond', serif; font-size: 2.2rem; font-weight: 700; color: var(--gold); }
.success-desc { color: rgba(245,240,232,0.6); line-height: 1.7; max-width: 500px; margin: 0 auto 2rem; }
.success-actions { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }

/* LOADING */
.loading-overlay {
  position: fixed; inset: 0; background: rgba(10,10,15,0.8);
  display: grid; place-items: center; z-index: 999; display: none;
}
.loading-overlay.show { display: grid; }
.spinner {
  width: 48px; height: 48px; border: 3px solid var(--border);
  border-top-color: var(--gold); border-radius: 50%; animation: spin 0.7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* NOTICE */
.confidential-notice {
  background: rgba(201,168,76,0.06); border: 1px solid var(--border);
  border-radius: 4px; padding: 1rem 1.25rem;
  display: flex; gap: 0.75rem; margin-bottom: 2rem;
  font-size: 0.85rem; color: rgba(245,240,232,0.65); line-height: 1.6;
}

@media (max-width: 600px) {
  .form-row { grid-template-columns: 1fr; }
  .form-row.triple { grid-template-columns: 1fr; }
  .review-grid { grid-template-columns: 1fr; }
}
</style>
</head>
<body>

<nav>
  <a href="index.php" class="nav-logo">ScamRecovery <span>Legal</span></a>
  <a href="index.php" class="nav-back">← Back to Home</a>
</nav>

<div class="page-header">
  <h1>File a <em>Case</em></h1>
  <p>Confidential · Secure · Free to Start</p>
</div>

<!-- PROGRESS -->
<div class="progress-wrap">
  <div class="progress-bar">
    <div class="progress-step active" id="ps1">
      <div class="step-circle">1</div>
      <div class="step-label">Your Info</div>
    </div>
    <div class="progress-step" id="ps2">
      <div class="step-circle">2</div>
      <div class="step-label">Incident</div>
    </div>
    <div class="progress-step" id="ps3">
      <div class="step-circle">3</div>
      <div class="step-label">Evidence</div>
    </div>
    <div class="progress-step" id="ps4">
      <div class="step-circle">4</div>
      <div class="step-label">Review</div>
    </div>
  </div>
</div>

<div class="form-container">
  <div class="confidential-notice">
    🔒 <span>All information submitted is strictly confidential and protected by attorney-client privilege. Your data is encrypted and only accessible to our legal team.</span>
  </div>

  <form id="caseForm" enctype="multipart/form-data">

    <!-- PANEL 1: VICTIM INFO -->
    <div class="form-panel active" id="panel1">
      <h2 class="panel-title">Your Information</h2>
      <p class="panel-subtitle">Tell us about yourself so our attorneys can contact you.</p>

      <div class="form-row">
        <div class="field" id="f-full_name">
          <label>Full Name <span>*</span></label>
          <input type="text" name="full_name" placeholder="Your complete legal name">
          <div class="field-error">Please enter your full name</div>
        </div>
        <div class="field" id="f-email">
          <label>Email Address <span>*</span></label>
          <input type="email" name="email" placeholder="your@email.com">
          <div class="field-error">Please enter a valid email</div>
        </div>
      </div>
      <div class="form-row">
        <div class="field" id="f-phone">
          <label>Phone Number <span>*</span></label>
          <input type="tel" name="phone">
          <div class="field-error">Please enter your phone number</div>
        </div>
        <div class="field" id="f-country">
          <label>Country <span>*</span></label>
          <select name="country">
            <option value="">— Select Country —</option>
            <option value="United States" selected>United States</option>
            <option value="United Kingdom">United Kingdom</option>
            <option value="France">France</option>
            <option value="Canada">Canada</option>
            <option value="Australia">Australia</option>
            <option value="Germany">Germany</option>
            <option value="Japan">Japan</option>
            <option value="Nigeria">Nigeria</option>
            <option value="Ghana">Ghana</option>
            <option value="Kenya">Kenya</option>
            <option value="South Africa">South Africa</option>
            <option value="Other">Other</option>
          </select>
          <div class="field-error">Please select your country</div>
        </div>
      </div>

      <div class="form-nav">
        <div></div>
        <button type="button" class="btn-next" onclick="nextStep(1)">Continue → Incident Details</button>
      </div>
    </div>

    <!-- PANEL 2: INCIDENT INFO -->
    <div class="form-panel" id="panel2">
      <h2 class="panel-title">The Incident</h2>
      <p class="panel-subtitle">Describe what happened and provide details about the fraud.</p>

      <div class="form-row">
        <div class="field" id="f-scam_type">
          <label>Type of Scam <span>*</span></label>
          <select name="scam_type">
            <option value="">— Select Scam Type —</option>
            <option value="romance_scam">Romance Scam</option>
            <option value="investment_fraud">Investment / Ponzi Fraud</option>
            <option value="crypto_scam">Cryptocurrency Scam</option>
            <option value="phishing">Phishing / Fake Website</option>
            <option value="business_email_compromise">Business Email Compromise (BEC)</option>
            <option value="lottery_scam">Lottery / Prize Scam</option>
            <option value="tech_support">Tech Support Scam</option>
            <option value="impersonation">Impersonation Scam</option>
            <option value="real_estate">Real Estate Fraud</option>
            <option value="other">Other</option>
          </select>
          <div class="field-error">Please select the type of scam</div>
        </div>
        <div class="field" id="f-date_of_incident">
          <label>Date of Incident <span>*</span></label>
          <input type="date" name="date_of_incident" max="<?= date('Y-m-d') ?>">
          <div class="field-error">Please select the incident date</div>
        </div>
      </div>

      <div class="form-row">
        <div class="field">
          <label>Amount Lost <span>*</span></label>
          <div class="currency-input">
            <select name="currency" class="currency-select">
              <option value="USD">USD $</option>
              <option value="GBP">GBP £</option>
              <option value="EUR">EUR €</option>
              <option value="BTC">BTC ₿</option>
              <option value="USDT">USDT</option>
            </select>
            <input type="number" name="amount_lost" class="currency-amount" placeholder="0.00" min="0" step="0.01" id="amount_lost_input">
          </div>
          <div class="field-error" id="amount-error">Please enter the amount lost</div>
        </div>
        <div class="field">
          <label>Platform / Medium</label>
          <input type="text" name="scam_platform" placeholder="e.g. WhatsApp, Telegram, Instagram">
          <div class="field-hint">Where did the scam happen?</div>
        </div>
      </div>

      <div class="form-row">
        <div class="field">
          <label>Scammer's Name / Alias</label>
          <input type="text" name="scammer_name" placeholder="Name or username used by scammer">
        </div>
        <div class="field">
          <label>Scammer's Contact</label>
          <input type="text" name="scammer_contact" placeholder="Phone, email, or social media handle">
        </div>
      </div>

      <div class="form-row single">
        <div class="field" id="f-case_description">
          <label>Describe What Happened <span>*</span></label>
          <textarea name="case_description" placeholder="Provide a detailed account: how you were contacted, what was promised, how money was transferred, timeline of events, and anything else relevant..."></textarea>
          <div class="field-hint">The more detail you provide, the better we can assess your case.</div>
          <div class="field-error">Please describe what happened (minimum 50 characters)</div>
        </div>
      </div>

      <div class="form-nav">
        <button type="button" class="btn-prev" onclick="prevStep(2)">← Back</button>
        <button type="button" class="btn-next" onclick="nextStep(2)">Continue → Upload Evidence</button>
      </div>
    </div>

    <!-- PANEL 3: EVIDENCE UPLOAD -->
    <div class="form-panel" id="panel3">
      <h2 class="panel-title">Upload Evidence</h2>
      <p class="panel-subtitle">Screenshots, videos, payment receipts — everything helps build your case.</p>

      <div class="upload-zone" id="uploadZone">
        <input type="file" name="evidence[]" id="evidenceFiles" multiple accept=".jpg,.jpeg,.png,.gif,.webp,.mp4,.mov,.avi,.pdf,.doc,.docx,.xlsx,.mp3">
        <div class="upload-icon">📎</div>
        <div class="upload-title">Drag & Drop Files Here</div>
        <div class="upload-desc">or click to browse your device</div>
        <div class="upload-types">
          <span class="upload-type">Screenshots</span>
          <span class="upload-type">Videos</span>
          <span class="upload-type">PDF Documents</span>
          <span class="upload-type">Chat Exports</span>
          <span class="upload-type">Payment Receipts</span>
        </div>
      </div>
      <p style="font-size:0.78rem;color:rgba(245,240,232,0.35);margin-top:0.5rem;">Max 50MB per file. All file types accepted. You can upload up to 20 files.</p>

      <div class="file-preview" id="filePreview"></div>

      <div style="margin-top:2rem;padding:1.25rem;border:1px solid var(--border);border-radius:4px;background:rgba(255,255,255,0.02);">
        <p style="font-size:0.85rem;color:rgba(245,240,232,0.6);line-height:1.7;">
          <strong style="color:var(--gold);">💡 Evidence Tips:</strong><br>
          • Take screenshots of <strong>all conversations</strong> with the scammer<br>
          • Screenshot payment confirmations (bank transfers, crypto transactions)<br>
          • Save any fake websites or investment platforms they used<br>
          • Include any contracts or agreements they sent you<br>
          • Even partial evidence is valuable — upload everything you have
        </p>
      </div>

      <div class="form-nav">
        <button type="button" class="btn-prev" onclick="prevStep(3)">← Back</button>
        <button type="button" class="btn-next" onclick="nextStep(3)">Continue → Review Case</button>
      </div>
    </div>

    <!-- PANEL 4: REVIEW -->
    <div class="form-panel" id="panel4">
      <h2 class="panel-title">Review & Submit</h2>
      <p class="panel-subtitle">Please review your information before submitting.</p>

      <div id="reviewContent"></div>

      <div style="margin-top:1.5rem;padding:1.25rem;border:1px solid rgba(201,168,76,0.3);border-radius:4px;background:rgba(201,168,76,0.05);">
        <label style="display:flex;gap:0.75rem;align-items:flex-start;cursor:pointer;">
          <input type="checkbox" id="consentCheck" style="width:18px;height:18px;margin-top:2px;flex-shrink:0;">
          <span style="font-size:0.85rem;color:rgba(245,240,232,0.65);line-height:1.6;">
            I confirm that the information provided is accurate to the best of my knowledge, and I consent to ScamRecovery Legal Agency storing and processing my data for the purpose of legal case assessment and representation.
          </span>
        </label>
      </div>

      <div class="form-nav">
        <button type="button" class="btn-prev" onclick="prevStep(4)">← Back</button>
        <button type="submit" class="btn-submit" id="submitBtn">
          <span>⚖️</span> Submit Case
        </button>
      </div>
    </div>

    <!-- SUCCESS PANEL -->
    <div id="successPanel" style="display:none;">
      <div class="success-panel">
        <div class="success-icon">✅</div>
        <h2>Case <em>Filed Successfully</em></h2>
        <div class="case-number-box">
          <div class="case-number-label">Your Case Number</div>
          <div class="case-number" id="caseNumberDisplay">—</div>
        </div>
        <p class="success-desc">
          Your case has been received and assigned to our legal team. An attorney will review your file and contact you at the email and phone number provided within <strong>24 hours</strong>.<br><br>
          Save your case number — you'll need it to track your case status.
        </p>
        <div class="success-actions">
          <a href="track.php" class="btn-next" style="text-decoration:none;display:inline-flex;align-items:center;gap:0.5rem;padding:0.9rem 1.75rem;background:var(--gold);color:var(--ink);border-radius:3px;font-weight:600;">🔍 Track My Case</a>
          <a href="index.php" style="text-decoration:none;display:inline-flex;align-items:center;gap:0.5rem;padding:0.9rem 1.75rem;border:1px solid var(--border);color:var(--cream);border-radius:3px;font-weight:500;">← Back to Home</a>
        </div>
      </div>
    </div>

  </form>
</div>

<div class="loading-overlay" id="loadingOverlay">
  <div class="spinner"></div>
</div>

<script>
let currentStep = 1;
const totalSteps = 4;
let selectedFiles = [];

// Step Navigation
function nextStep(step) {
  if (!validateStep(step)) return;
  currentStep = step + 1;
  updateUI();
  if (step === 3) buildReview();
}
function prevStep(step) {
  currentStep = step - 1;
  updateUI();
}
function updateUI() {
  document.querySelectorAll('.form-panel').forEach((p,i) => {
    p.classList.toggle('active', i + 1 === currentStep);
  });
  for (let i = 1; i <= 4; i++) {
    const el = document.getElementById('ps' + i);
    el.classList.toggle('active', i === currentStep);
    el.classList.toggle('completed', i < currentStep);
  }
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Validation
function validateStep(step) {
  let valid = true;
  const show = (fieldId, msg) => {
    const el = document.getElementById(fieldId);
    if (!el) return;
    el.classList.add('has-error');
    if (msg) el.querySelector('.field-error').textContent = msg;
    valid = false;
  };
  const clear = (fieldId) => {
    const el = document.getElementById(fieldId);
    if (el) el.classList.remove('has-error');
  };
  const val = (name) => (document.querySelector(`[name="${name}"]`)?.value || '').trim();

  if (step === 1) {
    clear('f-full_name'); clear('f-email'); clear('f-phone'); clear('f-country');
    if (!val('full_name')) show('f-full_name');
    if (!val('email') || !val('email').includes('@')) show('f-email', 'Please enter a valid email address');
    if (!val('phone')) show('f-phone');
    if (!val('country')) show('f-country');
  }
  if (step === 2) {
    clear('f-scam_type'); clear('f-date_of_incident'); clear('f-case_description');
    document.getElementById('amount-error').style.display = 'none';
    if (!val('scam_type')) show('f-scam_type');
    if (!val('date_of_incident')) show('f-date_of_incident');
    if (!val('amount_lost') || parseFloat(val('amount_lost')) <= 0) {
      document.getElementById('amount-error').style.display = 'block';
      valid = false;
    }
    if (!val('case_description') || val('case_description').length < 50) show('f-case_description', 'Please describe what happened (minimum 50 characters)');
  }
  return valid;
}

// Build Review
function buildReview() {
  const v = (n) => (document.querySelector(`[name="${n}"]`)?.value || '—').trim();
  const scamTypes = {
    romance_scam:'Romance Scam', investment_fraud:'Investment Fraud', crypto_scam:'Crypto Scam',
    phishing:'Phishing', business_email_compromise:'BEC Fraud', lottery_scam:'Lottery Scam',
    tech_support:'Tech Support Scam', impersonation:'Impersonation', real_estate:'Real Estate Fraud', other:'Other'
  };
  document.getElementById('reviewContent').innerHTML = `
    <div class="review-section">
      <h4>Personal Information</h4>
      <div class="review-grid">
        <div class="review-item"><div class="review-key">Full Name</div><div class="review-val">${v('full_name')}</div></div>
        <div class="review-item"><div class="review-key">Email</div><div class="review-val">${v('email')}</div></div>
        <div class="review-item"><div class="review-key">Phone</div><div class="review-val">${v('phone')}</div></div>
        <div class="review-item"><div class="review-key">Country</div><div class="review-val">${v('country')}</div></div>
      </div>
    </div>
    <div class="review-section">
      <h4>Incident Details</h4>
      <div class="review-grid">
        <div class="review-item"><div class="review-key">Scam Type</div><div class="review-val">${scamTypes[v('scam_type')] || v('scam_type')}</div></div>
        <div class="review-item"><div class="review-key">Date</div><div class="review-val">${v('date_of_incident')}</div></div>
        <div class="review-item"><div class="review-key">Amount Lost</div><div class="review-val">${v('currency')} ${parseFloat(v('amount_lost')||0).toLocaleString()}</div></div>
        <div class="review-item"><div class="review-key">Platform</div><div class="review-val">${v('scam_platform') || '—'}</div></div>
        <div class="review-item"><div class="review-key">Scammer Name</div><div class="review-val">${v('scammer_name') || '—'}</div></div>
        <div class="review-item"><div class="review-key">Scammer Contact</div><div class="review-val">${v('scammer_contact') || '—'}</div></div>
      </div>
      <div class="review-item" style="margin-top:0.75rem"><div class="review-key">Description</div><div class="review-val" style="font-weight:400;font-size:0.85rem;color:rgba(245,240,232,0.7);line-height:1.6;">${v('case_description')}</div></div>
    </div>
    <div class="review-section">
      <h4>Evidence Files</h4>
      <div class="review-val">${selectedFiles.length > 0 ? selectedFiles.map(f => f.name).join(', ') : 'No files attached'}</div>
    </div>
  `;
}

// File Upload UI
document.getElementById('evidenceFiles').addEventListener('change', function() {
  const newFiles = Array.from(this.files);
  newFiles.forEach(f => {
    if (!selectedFiles.find(x => x.name === f.name && x.size === f.size)) selectedFiles.push(f);
  });
  renderFiles();
});

const zone = document.getElementById('uploadZone');
zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
zone.addEventListener('drop', e => {
  e.preventDefault(); zone.classList.remove('dragover');
  const dt = e.dataTransfer.files;
  Array.from(dt).forEach(f => {
    if (!selectedFiles.find(x => x.name === f.name)) selectedFiles.push(f);
  });
  renderFiles();
});

function renderFiles() {
  const preview = document.getElementById('filePreview');
  preview.innerHTML = selectedFiles.map((f, i) => {
    const ext = f.name.split('.').pop().toUpperCase();
    const size = f.size < 1024*1024 ? (f.size/1024).toFixed(0)+'KB' : (f.size/1024/1024).toFixed(1)+'MB';
    return `<div class="file-item">
      <span class="file-type-badge">${ext}</span>
      <span class="file-name">${f.name}</span>
      <span class="file-size">${size}</span>
      <button class="file-remove" onclick="removeFile(${i})">×</button>
    </div>`;
  }).join('');
}
function removeFile(idx) { selectedFiles.splice(idx, 1); renderFiles(); }

// Form Submit
document.getElementById('caseForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  if (!document.getElementById('consentCheck').checked) {
    alert('Please check the consent box to submit your case.');
    return;
  }
  document.getElementById('loadingOverlay').classList.add('show');
  const fd = new FormData(this);
  // Re-attach selected files
  fd.delete('evidence[]');
  selectedFiles.forEach(f => fd.append('evidence[]', f));

  try {
    const res = await fetch('submit_case.php', { method: 'POST', body: fd });
    const data = await res.json();
    if (data.success) {
      document.getElementById('panel4').style.display = 'none';
      document.getElementById('successPanel').style.display = 'block';
      document.getElementById('caseNumberDisplay').textContent = data.case_number;
      document.getElementById('loadingOverlay').classList.remove('show');
      document.querySelector('.progress-wrap').style.display = 'none';
    } else {
      alert('Error: ' + (data.message || 'Submission failed. Please try again.'));
      document.getElementById('loadingOverlay').classList.remove('show');
    }
  } catch (err) {
    alert('Network error. Please check your connection and try again.');
    document.getElementById('loadingOverlay').classList.remove('show');
  }
});
</script>
</body>
</html>
