<?php
require_once '../includes/config.php';
session_start();
requireAdmin();

$db = getDB();
$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'update_status') {
        $newStatus = sanitize($_POST['new_status'] ?? '');
        $note = sanitize($_POST['note'] ?? '');
        $lawyerId = (int)($_POST['lawyer_id'] ?? 0) ?: null;
        $validStatuses = ['pending','under_review','assigned','in_progress','resolved','closed'];
        if (in_array($newStatus, $validStatuses)) {
            $oldCase = $db->prepare("SELECT status FROM cases WHERE id=?")->execute([$id]);
            $db->prepare("UPDATE cases SET status=?, assigned_lawyer_id=? WHERE id=?")->execute([$newStatus, $lawyerId, $id]);
            $db->prepare("INSERT INTO case_status_history (case_id, new_status, changed_by, note) VALUES (?,?,?,?)")->execute([$id, $newStatus, $_SESSION['admin_id'], $note ?: null]);
            $_SESSION['toast'] = 'Status updated successfully';
        }
    }
    if ($action === 'add_note') {
        $note = sanitize($_POST['note_text'] ?? '');
        $visible = (int)isset($_POST['visible']);
        if (strlen($note) >= 3) {
            $db->prepare("INSERT INTO case_notes (case_id, admin_id, note, is_client_visible) VALUES (?,?,?,?)")->execute([$id, $_SESSION['admin_id'], $note, $visible]);
            $_SESSION['toast'] = 'Note added';
        }
    }
    header("Location: case_detail.php?id=$id");
    exit;
}

$case = $db->prepare("SELECT c.*, l.full_name AS lawyer_name FROM cases c LEFT JOIN lawyers l ON c.assigned_lawyer_id = l.id WHERE c.id=?")->execute([$id]) ? null : null;
$stmt = $db->prepare("SELECT c.*, l.full_name AS lawyer_name FROM cases c LEFT JOIN lawyers l ON c.assigned_lawyer_id = l.id WHERE c.id=?");
$stmt->execute([$id]);
$case = $stmt->fetch();
if (!$case) { echo "Case not found"; exit; }

$files = $db->prepare("SELECT * FROM evidence_files WHERE case_id=? ORDER BY uploaded_at DESC");
$files->execute([$id]);
$files = $files->fetchAll();

$notes = $db->prepare("SELECT cn.*, au.full_name AS author FROM case_notes cn LEFT JOIN admin_users au ON cn.admin_id = au.id WHERE cn.case_id=? ORDER BY cn.created_at DESC");
$notes->execute([$id]);
$notes = $notes->fetchAll();

$lawyers = $db->query("SELECT id, full_name FROM lawyers WHERE is_active=1")->fetchAll();

$fileIcons = ['screenshot'=>'🖼️', 'video'=>'🎬', 'document'=>'📄', 'audio'=>'🎵', 'other'=>'📎'];
$scamLabels = ['romance_scam'=>'Romance Scam', 'investment_fraud'=>'Investment Fraud', 'crypto_scam'=>'Crypto Scam', 'phishing'=>'Phishing', 'business_email_compromise'=>'BEC Fraud', 'lottery_scam'=>'Lottery Scam', 'tech_support'=>'Tech Support', 'impersonation'=>'Impersonation', 'real_estate'=>'Real Estate Fraud', 'other'=>'Other'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Case Detail — ScamRecovery Admin</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">
<style>
:root {
  --ink: #0a0a0f; --bg: #0f0f1a; --panel: #151525;
  --cream: #f5f0e8; --gold: #c9a84c; --gold-dim: rgba(201,168,76,0.12);
  --border: rgba(255,255,255,0.08); --text-muted: rgba(245,240,232,0.45);
  --success: #51cf66; --warning: #ffd43b; --danger: #ff6b6b; --info: #74c0fc;
}
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--cream); }
.layout { display: flex; min-height: 100vh; }
.sidebar { width: 240px; background: var(--ink); border-right: 1px solid var(--border); flex-shrink: 0; position: fixed; top: 0; left: 0; height: 100vh; display: flex; flex-direction: column; }
.sidebar-logo { padding: 1.5rem; border-bottom: 1px solid var(--border); font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; font-weight: 700; color: var(--gold); }
.sidebar-logo span { color: var(--cream); font-weight: 400; }
.nav-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.65rem 1.5rem; text-decoration: none; color: var(--text-muted); font-size: 0.88rem; font-weight: 500; transition: all 0.2s; border-left: 2px solid transparent; }
.nav-item:hover { color: var(--cream); background: rgba(255,255,255,0.04); }
.nav-icon { font-size: 1rem; width: 20px; text-align: center; }
.main { margin-left: 240px; flex: 1; }
.topbar { background: var(--ink); border-bottom: 1px solid var(--border); padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 10; }
.content { padding: 2rem; }
.back-link { color: var(--text-muted); text-decoration: none; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 0.4rem; margin-bottom: 1.5rem; transition: color 0.2s; }
.back-link:hover { color: var(--gold); }
.case-header { background: var(--panel); border: 1px solid var(--border); border-radius: 6px; padding: 1.5rem 2rem; margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: gap; }
.case-num { font-family: 'Cormorant Garamond', serif; font-size: 2rem; font-weight: 700; color: var(--gold); }
.case-filed { font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem; }
.grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
.grid-3 { display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; }
.panel { background: var(--panel); border: 1px solid var(--border); border-radius: 6px; margin-bottom: 1.5rem; }
.panel-header { padding: 1rem 1.5rem; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
.panel-title { font-weight: 600; font-size: 0.92rem; }
.panel-body { padding: 1.5rem; }
.info-row { display: flex; flex-direction: column; gap: 0.3rem; padding: 0.6rem 0; border-bottom: 1px solid rgba(255,255,255,0.03); }
.info-row:last-child { border-bottom: none; }
.info-label { font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em; color: var(--text-muted); }
.info-val { font-size: 0.95rem; }
.big-amount { font-family: 'Cormorant Garamond', serif; font-size: 2rem; font-weight: 700; color: var(--danger); }
.badge { display: inline-block; padding: 0.3rem 0.75rem; border-radius: 100px; font-size: 0.72rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; }
.badge-pending { background: rgba(255,212,59,0.12); color: #ffd43b; }
.badge-under_review { background: rgba(116,192,252,0.12); color: #74c0fc; }
.badge-assigned { background: rgba(204,133,255,0.12); color: #cc85ff; }
.badge-in_progress { background: rgba(255,165,50,0.12); color: #ffa550; }
.badge-resolved { background: rgba(81,207,102,0.12); color: #51cf66; }
.badge-closed { background: rgba(255,255,255,0.06); color: rgba(245,240,232,0.4); }

/* EVIDENCE FILES */
.evidence-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 0.75rem; }
.evidence-item { border: 1px solid var(--border); border-radius: 4px; overflow: hidden; cursor: pointer; transition: border-color 0.2s; }
.evidence-item:hover { border-color: var(--gold); }
.evidence-preview { height: 100px; background: rgba(255,255,255,0.03); display: grid; place-items: center; font-size: 2.5rem; }
.evidence-info { padding: 0.5rem; }
.evidence-name { font-size: 0.72rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: var(--text-muted); }
.evidence-type { font-size: 0.65rem; color: var(--gold); text-transform: uppercase; font-weight: 600; margin-top: 0.15rem; }

/* STATUS UPDATE FORM */
.update-form select, .update-form textarea, .update-form input {
  background: rgba(255,255,255,0.04); border: 1px solid var(--border);
  color: var(--cream); padding: 0.7rem 1rem; border-radius: 3px;
  font-family: 'DM Sans', sans-serif; font-size: 0.88rem; width: 100%;
  transition: border-color 0.2s; margin-bottom: 0.75rem;
}
.update-form select option { background: #1a1a2e; }
.update-form select:focus, .update-form textarea:focus { outline: none; border-color: var(--gold); }
.update-form textarea { min-height: 90px; resize: vertical; }
.btn { padding: 0.65rem 1.5rem; border-radius: 3px; border: none; cursor: pointer; font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 0.88rem; transition: all 0.2s; }
.btn-gold { background: var(--gold); color: var(--ink); }
.btn-gold:hover { background: #e8d5a3; }

/* NOTES */
.note-item { padding: 0.85rem; background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: 4px; margin-bottom: 0.6rem; }
.note-meta { font-size: 0.72rem; color: var(--text-muted); margin-bottom: 0.4rem; }
.note-text { font-size: 0.88rem; line-height: 1.6; }
.note-visible { font-size: 0.65rem; color: var(--success); padding: 0.1rem 0.4rem; border: 1px solid rgba(81,207,102,0.2); border-radius: 100px; margin-left: 0.4rem; }

/* TOAST */
.toast { position: fixed; bottom: 2rem; right: 2rem; background: #1a2e1a; border: 1px solid rgba(81,207,102,0.3); color: var(--success); padding: 0.75rem 1.5rem; border-radius: 4px; font-size: 0.88rem; font-weight: 500; z-index: 999; opacity: 0; transform: translateY(10px); transition: all 0.3s; pointer-events: none; }
.toast.show { opacity: 1; transform: translateY(0); }
</style>
</head>
<body>


<div class="layout">
<aside class="sidebar">
  <div class="sidebar-logo">ScamRecovery <span>Admin</span></div>
  <a href="index.php" class="nav-item"><span class="nav-icon">📊</span> Dashboard</a>
  <a href="cases.php" class="nav-item"><span class="nav-icon">📋</span> All Cases</a>
  <a href="lawyers.php" class="nav-item"><span class="nav-icon">⚖️</span> Lawyers</a>
  <a href="messages.php" class="nav-item"><span class="nav-icon">✉️</span> Messages</a>
  <a href="../index.php" class="nav-item" style="margin-top:auto;" target="_blank"><span class="nav-icon">🌐</span> View Site</a>
  <a href="logout.php" class="nav-item"><span class="nav-icon">🚪</span> Logout</a>
</aside>

<div class="main">
  <div class="topbar">
    <div><?= $case['case_number'] ?></div>
    <span class="badge badge-<?= $case['status'] ?>"><?= str_replace('_', ' ', $case['status']) ?></span>
  </div>
  <div class="content">
    <a href="index.php" class="back-link">← Back to Dashboard</a>

    <!-- CASE HEADER -->
    <div class="case-header">
      <div>
        <div class="case-num"><?= $case['case_number'] ?></div>
        <div class="case-filed">Filed: <?= date('F j, Y \a\t g:ia', strtotime($case['created_at'])) ?></div>
      </div>
      <div class="big-amount"><?= $case['currency'] ?> <?= number_format($case['amount_lost'], 2) ?></div>
    </div>

    <div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;">
      <!-- LEFT COLUMN -->
      <div>
        <!-- VICTIM INFO -->
        <div class="panel">
          <div class="panel-header"><div class="panel-title">👤 Client Information</div></div>
          <div class="panel-body">
            <div class="info-row"><div class="info-label">Full Name</div><div class="info-val"><?= htmlspecialchars($case['full_name']) ?></div></div>
            <div class="info-row"><div class="info-label">Email</div><div class="info-val"><a href="mailto:<?= htmlspecialchars($case['email']) ?>" style="color:var(--gold);text-decoration:none;"><?= htmlspecialchars($case['email']) ?></a></div></div>
            <div class="info-row"><div class="info-label">Phone</div><div class="info-val"><a href="tel:<?= htmlspecialchars($case['phone']) ?>" style="color:var(--gold);text-decoration:none;"><?= htmlspecialchars($case['phone']) ?></a></div></div>
            <div class="info-row"><div class="info-label">Country</div><div class="info-val"><?= htmlspecialchars($case['country']) ?></div></div>
          </div>
        </div>

        <!-- INCIDENT INFO -->
        <div class="panel">
          <div class="panel-header"><div class="panel-title">🎯 Incident Details</div></div>
          <div class="panel-body">
            <div class="info-row"><div class="info-label">Scam Type</div><div class="info-val"><?= $scamLabels[$case['scam_type']] ?? $case['scam_type'] ?></div></div>
            <div class="info-row"><div class="info-label">Date of Incident</div><div class="info-val"><?= date('F j, Y', strtotime($case['date_of_incident'])) ?></div></div>
            <div class="info-row"><div class="info-label">Platform / Medium</div><div class="info-val"><?= htmlspecialchars($case['scam_platform'] ?: 'Not specified') ?></div></div>
            <div class="info-row"><div class="info-label">Scammer Name/Alias</div><div class="info-val"><?= htmlspecialchars($case['scammer_name'] ?: 'Not provided') ?></div></div>
            <div class="info-row"><div class="info-label">Scammer Contact</div><div class="info-val"><?= htmlspecialchars($case['scammer_contact'] ?: 'Not provided') ?></div></div>
            <div class="info-row"><div class="info-label">Description</div><div class="info-val" style="line-height:1.7;color:rgba(245,240,232,0.8);"><?= nl2br(htmlspecialchars($case['case_description'])) ?></div></div>
          </div>
        </div>

        <!-- EVIDENCE FILES -->
        <div class="panel">
          <div class="panel-header">
            <div class="panel-title">📎 Evidence Files (<?= count($files) ?>)</div>
          </div>
          <div class="panel-body">
            <?php if(empty($files)): ?>
            <p style="color:var(--text-muted);font-size:0.88rem;">No files uploaded</p>
            <?php else: ?>
            <div class="evidence-grid">
              <?php foreach($files as $f): ?>
              <div class="evidence-item" onclick="window.open('../assets/uploads/<?= $case['id'] ?>/<?= htmlspecialchars($f['stored_name']) ?>','_blank')">
                <div class="evidence-preview"><?= $fileIcons[$f['file_type']] ?? '📎' ?></div>
                <div class="evidence-info">
                  <div class="evidence-name" title="<?= htmlspecialchars($f['original_name']) ?>"><?= htmlspecialchars($f['original_name']) ?></div>
                  <div class="evidence-type"><?= $f['file_type'] ?></div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- NOTES -->
        <div class="panel">
          <div class="panel-header"><div class="panel-title">📝 Case Notes</div></div>
          <div class="panel-body">
            <form method="POST" class="update-form" style="margin-bottom:1.5rem;">
              <input type="hidden" name="action" value="add_note">
              <textarea name="note_text" placeholder="Add a case note..." required></textarea>
              <div style="display:flex;justify-content:space-between;align-items:center;">
                <label style="font-size:0.8rem;color:var(--text-muted);display:flex;align-items:center;gap:0.4rem;">
                  <input type="checkbox" name="visible"> Visible to client
                </label>
                <button type="submit" class="btn btn-gold">Add Note</button>
              </div>
            </form>
            <?php foreach($notes as $note): ?>
            <div class="note-item">
              <div class="note-meta">
                <?= htmlspecialchars($note['author'] ?? 'System') ?>
                · <?= timeAgo($note['created_at']) ?>
                <?php if($note['is_client_visible']): ?><span class="note-visible">Client visible</span><?php endif; ?>
              </div>
              <div class="note-text"><?= nl2br(htmlspecialchars($note['note'])) ?></div>
            </div>
            <?php endforeach; ?>
            <?php if(empty($notes)): ?><p style="color:var(--text-muted);font-size:0.85rem;">No notes yet</p><?php endif; ?>
          </div>
        </div>
      </div>

      <!-- RIGHT COLUMN -->
      <div>
        <!-- STATUS UPDATE -->
        <div class="panel">
          <div class="panel-header"><div class="panel-title">⚙️ Update Status</div></div>
          <div class="panel-body">
            <form method="POST" class="update-form">
              <input type="hidden" name="action" value="update_status">
              <label style="font-size:0.72rem;font-weight:600;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-muted);display:block;margin-bottom:0.4rem;">Status</label>
              <select name="new_status">
                <?php foreach(['pending','under_review','assigned','in_progress','resolved','closed'] as $s): ?>
                <option value="<?=$s?>" <?= $case['status']===$s?'selected':'' ?>><?= str_replace('_',' ',ucfirst($s)) ?></option>
                <?php endforeach; ?>
              </select>
              <label style="font-size:0.72rem;font-weight:600;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-muted);display:block;margin-bottom:0.4rem;">Assign Lawyer</label>
              <select name="lawyer_id">
                <option value="">— Unassigned —</option>
                <?php foreach($lawyers as $l): ?>
                <option value="<?=$l['id']?>" <?= $case['assigned_lawyer_id']==$l['id']?'selected':'' ?>><?= htmlspecialchars($l['full_name']) ?></option>
                <?php endforeach; ?>
              </select>
              <label style="font-size:0.72rem;font-weight:600;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-muted);display:block;margin-bottom:0.4rem;">Internal Note</label>
              <textarea name="note" placeholder="Optional note about this update..." style="min-height:70px;"></textarea>
              <button type="submit" class="btn btn-gold" style="width:100%;">Update Case</button>
            </form>
          </div>
        </div>

        <!-- CASE SUMMARY -->
        <div class="panel">
          <div class="panel-header"><div class="panel-title">📊 Summary</div></div>
          <div class="panel-body">
            <div class="info-row"><div class="info-label">Case Number</div><div class="info-val" style="font-family:monospace;color:var(--gold);"><?= $case['case_number'] ?></div></div>
            <div class="info-row"><div class="info-label">Current Status</div><div class="info-val"><span class="badge badge-<?= $case['status'] ?>"><?= str_replace('_',' ',$case['status']) ?></span></div></div>
            <div class="info-row"><div class="info-label">Assigned Lawyer</div><div class="info-val"><?= htmlspecialchars($case['lawyer_name'] ?? 'Unassigned') ?></div></div>
            <div class="info-row"><div class="info-label">Evidence Files</div><div class="info-val"><?= count($files) ?> file(s)</div></div>
            <div class="info-row"><div class="info-label">IP Address</div><div class="info-val" style="font-size:0.8rem;color:var(--text-muted);"><?= htmlspecialchars($case['ip_address'] ?? '—') ?></div></div>
            <div class="info-row"><div class="info-label">Last Updated</div><div class="info-val" style="font-size:0.8rem;"><?= timeAgo($case['updated_at']) ?></div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>

<?php if(isset($_SESSION['toast'])): ?>
<div class="toast show" id="toastMsg"><?= htmlspecialchars($_SESSION['toast']) ?></div>
<?php unset($_SESSION['toast']); ?>
<script>setTimeout(() => document.getElementById('toastMsg').classList.remove('show'), 3000);</script>
<?php endif; ?>
</body>
</html>
