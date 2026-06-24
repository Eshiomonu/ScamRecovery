<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Track Your Case — ScamRecovery Legal Agency</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
  --ink: #0a0a0f; --cream: #f5f0e8; --gold: #c9a84c;
  --border: rgba(201,168,76,0.2); --input-bg: rgba(255,255,255,0.04);
  --input-border: rgba(255,255,255,0.12);
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'DM Sans', sans-serif; background: var(--ink); color: var(--cream); min-height: 100vh; }
nav {
  display: flex; align-items: center; justify-content: space-between;
  padding: 1.25rem 5%; background: rgba(10,10,15,0.9);
  border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 100;
}
.nav-logo { font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; font-weight: 700; color: var(--gold); text-decoration: none; }
.nav-logo span { color: var(--cream); font-weight: 300; }
.nav-back { color: rgba(245,240,232,0.6); text-decoration: none; font-size: 0.85rem; }
.nav-back:hover { color: var(--gold); }

.track-hero {
  background: linear-gradient(180deg, #111220 0%, var(--ink) 100%);
  padding: 5rem 5% 4rem; text-align: center;
  border-bottom: 1px solid var(--border);
}
.track-hero h1 { font-family: 'Cormorant Garamond', serif; font-size: 3rem; font-weight: 700; }
.track-hero h1 em { color: var(--gold); font-style: italic; }
.track-hero p { color: rgba(245,240,232,0.55); margin-top: 0.75rem; }

.track-container { max-width: 600px; margin: 3rem auto; padding: 0 5%; }

.search-box {
  display: flex; gap: 0.75rem;
}
.search-input {
  flex: 1; background: var(--input-bg); border: 1px solid var(--input-border);
  color: var(--cream); padding: 1rem 1.25rem; border-radius: 3px;
  font-family: 'DM Sans', sans-serif; font-size: 1rem;
  text-transform: uppercase; letter-spacing: 0.05em;
  transition: border-color 0.2s;
}
.search-input::placeholder { text-transform: none; letter-spacing: 0; color: rgba(245,240,232,0.25); }
.search-input:focus { outline: none; border-color: var(--gold); }
.search-btn {
  background: var(--gold); color: var(--ink); border: none; cursor: pointer;
  padding: 1rem 1.75rem; border-radius: 3px; font-weight: 600;
  font-family: 'DM Sans', sans-serif; font-size: 0.95rem; transition: background 0.2s;
  white-space: nowrap;
}
.search-btn:hover { background: #e8d5a3; }

/* RESULT */
.result-panel {
  margin-top: 2.5rem; border: 1px solid var(--border);
  border-radius: 6px; overflow: hidden;
}
.result-header {
  background: rgba(201,168,76,0.08); padding: 1.5rem;
  border-bottom: 1px solid var(--border);
  display: flex; justify-content: space-between; align-items: flex-start;
}
.result-case-num {
  font-family: 'Cormorant Garamond', serif; font-size: 1.6rem; font-weight: 700; color: var(--gold);
}
.result-name { font-size: 0.85rem; color: rgba(245,240,232,0.6); margin-top: 0.2rem; }
.status-badge {
  padding: 0.35rem 0.9rem; border-radius: 100px; font-size: 0.75rem;
  font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em;
}
.status-pending    { background: rgba(255,200,50,0.15); color: #ffd700; border: 1px solid rgba(255,200,50,0.3); }
.status-under_review { background: rgba(100,150,255,0.15); color: #7ba4ff; border: 1px solid rgba(100,150,255,0.3); }
.status-assigned   { background: rgba(150,100,255,0.15); color: #b088ff; border: 1px solid rgba(150,100,255,0.3); }
.status-in_progress { background: rgba(255,150,50,0.15); color: #ffa550; border: 1px solid rgba(255,150,50,0.3); }
.status-resolved   { background: rgba(80,200,100,0.15); color: #51cf66; border: 1px solid rgba(80,200,100,0.3); }
.status-closed     { background: rgba(200,200,200,0.1); color: rgba(245,240,232,0.5); border: 1px solid rgba(200,200,200,0.2); }

.result-body { padding: 1.5rem; }
.result-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem 2rem; }
.info-item { padding: 0.6rem 0; border-bottom: 1px solid rgba(255,255,255,0.04); }
.info-label { font-size: 0.72rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em; color: rgba(245,240,232,0.35); margin-bottom: 0.25rem; }
.info-val { font-size: 0.95rem; font-weight: 500; }

.progress-track {
  margin-top: 1.5rem; padding-top: 1.5rem;
  border-top: 1px solid var(--border);
}
.progress-track h4 {
  font-size: 0.75rem; font-weight: 600; letter-spacing: 0.15em;
  text-transform: uppercase; color: var(--gold); margin-bottom: 1.25rem;
}
.timeline { display: flex; flex-direction: column; gap: 0; }
.timeline-item { display: flex; gap: 1rem; padding-bottom: 1.5rem; position: relative; }
.timeline-item:not(:last-child)::before {
  content: ''; position: absolute; left: 11px; top: 24px; bottom: 0;
  width: 2px; background: var(--border);
}
.timeline-item.done::before { background: rgba(201,168,76,0.4); }
.tl-dot {
  width: 24px; height: 24px; border-radius: 50%; flex-shrink: 0;
  border: 2px solid var(--border); background: var(--ink);
  display: grid; place-items: center; font-size: 0.65rem; position: relative; z-index: 1;
}
.timeline-item.done .tl-dot { background: var(--gold); border-color: var(--gold); color: var(--ink); font-size: 0.7rem; }
.timeline-item.current .tl-dot { border-color: var(--gold); color: var(--gold); background: rgba(201,168,76,0.1); }
.tl-content {}
.tl-title { font-weight: 600; font-size: 0.9rem; }
.tl-desc { font-size: 0.8rem; color: rgba(245,240,232,0.45); margin-top: 0.2rem; line-height: 1.5; }
.tl-time { font-size: 0.72rem; color: rgba(245,240,232,0.3); margin-top: 0.2rem; }

.no-result {
  margin-top: 2rem; text-align: center; padding: 2.5rem;
  border: 1px dashed var(--border); border-radius: 6px;
}
.no-result-icon { font-size: 2.5rem; margin-bottom: 0.75rem; }
.no-result h3 { font-family: 'Cormorant Garamond', serif; font-size: 1.6rem; margin-bottom: 0.5rem; }
.no-result p { color: rgba(245,240,232,0.5); font-size: 0.88rem; line-height: 1.6; }

.spinner { width: 32px; height: 32px; border: 3px solid var(--border); border-top-color: var(--gold); border-radius: 50%; animation: spin 0.7s linear infinite; margin: 2rem auto; }
@keyframes spin { to { transform: rotate(360deg); } }
</style>
</head>
<body>
<nav>
  <a href="index.php" class="nav-logo">ScamRecovery <span>Legal</span></a>
  <a href="index.php" class="nav-back">← Home</a>
</nav>

<div class="track-hero">
  <h1>Track Your <em>Case</em></h1>
  <p>Enter your case number to see the latest status and updates</p>
</div>

<div class="track-container">
  <div class="search-box">
    <input type="text" class="search-input" id="caseInput" placeholder="e.g. SRA-2025-A1B2C3" maxlength="20">
    <button class="search-btn" onclick="trackCase()">🔍 Track</button>
  </div>

  <div id="resultArea"></div>
</div>

<script>
const statusLabels = {
  pending: 'Pending Review', under_review: 'Under Review', assigned: 'Lawyer Assigned',
  in_progress: 'In Progress', resolved: 'Resolved', closed: 'Closed'
};
const statusSteps = ['pending','under_review','assigned','in_progress','resolved'];
const stepDetails = [
  { title: 'Case Filed', desc: 'Your report has been received by our team.' },
  { title: 'Under Review', desc: 'Our legal team is reviewing your case details and evidence.' },
  { title: 'Lawyer Assigned', desc: 'A specialist attorney has been assigned to your case.' },
  { title: 'In Progress', desc: 'Legal proceedings are underway. Your attorney will contact you.' },
  { title: 'Resolved', desc: 'Your case has been resolved. Check your email for details.' },
];

async function trackCase() {
  const num = document.getElementById('caseInput').value.trim().toUpperCase();
  if (!num || num.length < 5) {
    alert('Please enter a valid case number');
    return;
  }
  document.getElementById('resultArea').innerHTML = '<div class="spinner"></div>';
  try {
    const res = await fetch(`track_api.php?case_number=${encodeURIComponent(num)}`);
    const data = await res.json();
    if (data.found) renderResult(data);
    else renderNotFound(num);
  } catch (e) {
    document.getElementById('resultArea').innerHTML = '<div class="no-result"><div class="no-result-icon">⚠️</div><h3>Connection Error</h3><p>Could not connect. Please try again.</p></div>';
  }
}

function renderResult(d) {
  const statusIdx = statusSteps.indexOf(d.status);
  const timelineHTML = stepDetails.map((step, i) => {
    const done = i < statusIdx; const current = i === statusIdx;
    return `<div class="timeline-item ${done ? 'done' : ''} ${current ? 'current' : ''}">
      <div class="tl-dot">${done ? '✓' : i+1}</div>
      <div class="tl-content">
        <div class="tl-title">${step.title}</div>
        <div class="tl-desc">${step.desc}</div>
        ${current ? `<div class="tl-time">Current status</div>` : ''}
      </div>
    </div>`;
  }).join('');

  const scamNames = {
    romance_scam:'Romance Scam', investment_fraud:'Investment Fraud', crypto_scam:'Crypto Scam',
    phishing:'Phishing', business_email_compromise:'BEC Fraud', lottery_scam:'Lottery Scam',
    tech_support:'Tech Support Scam', impersonation:'Impersonation', real_estate:'Real Estate Fraud', other:'Other'
  };

  document.getElementById('resultArea').innerHTML = `
    <div class="result-panel">
      <div class="result-header">
        <div>
          <div class="result-case-num">${d.case_number}</div>
          <div class="result-name">Filed by ${d.name_masked}</div>
        </div>
        <span class="status-badge status-${d.status}">${statusLabels[d.status] || d.status}</span>
      </div>
      <div class="result-body">
        <div class="result-grid">
          <div class="info-item"><div class="info-label">Scam Type</div><div class="info-val">${scamNames[d.scam_type] || d.scam_type}</div></div>
          <div class="info-item"><div class="info-label">Amount Lost</div><div class="info-val">${d.currency} ${parseFloat(d.amount_lost).toLocaleString()}</div></div>
          <div class="info-item"><div class="info-label">Filed On</div><div class="info-val">${new Date(d.created_at).toLocaleDateString('en-GB', {day:'numeric',month:'long',year:'numeric'})}</div></div>
          <div class="info-item"><div class="info-label">Evidence Files</div><div class="info-val">${d.file_count} file(s) attached</div></div>
          ${d.assigned_lawyer ? `<div class="info-item"><div class="info-label">Assigned Lawyer</div><div class="info-val">${d.assigned_lawyer}</div></div>` : ''}
        </div>
        <div class="progress-track">
          <h4>Case Progress</h4>
          <div class="timeline">${timelineHTML}</div>
        </div>
      </div>
    </div>`;
}

function renderNotFound(num) {
  document.getElementById('resultArea').innerHTML = `
    <div class="no-result">
      <div class="no-result-icon">🔍</div>
      <h3>Case Not Found</h3>
      <p>No case was found with number <strong>${num}</strong>.<br>Please check your case number and try again.<br><br>If you recently filed, please allow a few minutes for the system to update.</p>
    </div>`;
}

// Auto-search if case number in URL
const params = new URLSearchParams(window.location.search);
if (params.get('case')) {
  document.getElementById('caseInput').value = params.get('case');
  trackCase();
}

document.getElementById('caseInput').addEventListener('keypress', e => { if (e.key === 'Enter') trackCase(); });
</script>
</body>
</html>
