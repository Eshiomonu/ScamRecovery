<?php
require_once '../includes/config.php';
session_start();
requireAdmin();

$db = getDB();

// Fetch stats
$stats = $db->query("
  SELECT
    COUNT(*) AS total_cases,
    SUM(CASE WHEN status='pending' THEN 1 ELSE 0 END) AS pending,
    SUM(CASE WHEN status='resolved' THEN 1 ELSE 0 END) AS resolved,
    SUM(amount_lost) AS total_amount
  FROM cases
")->fetch();

$pendingCount = $stats['pending'] ?? 0;

// Filters
$statusFilter = $_GET['status'] ?? '';
$search = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;

$where = [];
$params = [];
if ($statusFilter) { $where[] = "c.status = ?"; $params[] = $statusFilter; }
if ($search) { $where[] = "(c.case_number LIKE ? OR c.full_name LIKE ? OR c.email LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%"; }
$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $db->prepare("SELECT COUNT(*) FROM cases c $whereSQL");
$countStmt->execute($params);
$totalRows = $countStmt->fetchColumn();
$totalPages = ceil($totalRows / $perPage);
$offset = ($page - 1) * $perPage;

$dataStmt = $db->prepare("
  SELECT c.*, l.full_name AS lawyer_name,
    (SELECT COUNT(*) FROM evidence_files ef WHERE ef.case_id = c.id) AS file_count
  FROM cases c
  LEFT JOIN lawyers l ON c.assigned_lawyer_id = l.id
  $whereSQL
  ORDER BY c.created_at DESC
  LIMIT $perPage OFFSET $offset
");
$dataStmt->execute($params);
$cases = $dataStmt->fetchAll();

$adminName = $_SESSION['admin_name'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard — ScamRecovery Legal</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">
<style>
:root {
  --ink: #0a0a0f; --bg: #0f0f1a; --panel: #151525;
  --cream: #f5f0e8; --gold: #c9a84c; --gold-dim: rgba(201,168,76,0.15);
  --border: rgba(255,255,255,0.08); --text-muted: rgba(245,240,232,0.45);
  --success: #51cf66; --warning: #ffd43b; --danger: #ff6b6b; --info: #74c0fc;
}
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--cream); display: flex; min-height: 100vh; }

/* SIDEBAR */
.sidebar {
  width: 240px; background: var(--ink); border-right: 1px solid var(--border);
  display: flex; flex-direction: column; flex-shrink: 0; position: fixed;
  top: 0; left: 0; height: 100vh; overflow-y: auto;
}
.sidebar-logo {
  padding: 1.5rem; border-bottom: 1px solid var(--border);
  font-family: 'Cormorant Garamond', serif; font-size: 1.2rem;
  font-weight: 700; color: var(--gold);
}
.sidebar-logo span { color: var(--cream); font-weight: 400; }
.sidebar-section { padding: 0.75rem 0; }
.sidebar-label {
  font-size: 0.65rem; font-weight: 600; letter-spacing: 0.2em;
  text-transform: uppercase; color: var(--text-muted);
  padding: 0.5rem 1.5rem; margin-top: 0.5rem;
}
.nav-item {
  display: flex; align-items: center; gap: 0.75rem;
  padding: 0.65rem 1.5rem; text-decoration: none;
  color: var(--text-muted); font-size: 0.88rem; font-weight: 500;
  transition: all 0.2s; border-left: 2px solid transparent;
}
.nav-item:hover, .nav-item.active { color: var(--cream); background: rgba(255,255,255,0.04); }
.nav-item.active { border-left-color: var(--gold); color: var(--gold); }
.nav-icon { font-size: 1rem; width: 20px; text-align: center; }
.nav-badge {
  margin-left: auto; background: var(--danger); color: white;
  font-size: 0.65rem; font-weight: 700; padding: 0.15rem 0.4rem;
  border-radius: 100px; min-width: 18px; text-align: center;
}

/* MAIN */
.main { margin-left: 240px; flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
.topbar {
  background: var(--ink); border-bottom: 1px solid var(--border);
  padding: 1rem 2rem; display: flex; justify-content: space-between;
  align-items: center; position: sticky; top: 0; z-index: 10;
}
.topbar-title { font-size: 1.1rem; font-weight: 600; }
.topbar-right { display: flex; align-items: center; gap: 1.5rem; }
.admin-badge {
  display: flex; align-items: center; gap: 0.5rem;
  font-size: 0.85rem; color: var(--text-muted);
}
.admin-avatar {
  width: 32px; height: 32px; background: var(--gold-dim);
  border-radius: 50%; display: grid; place-items: center;
  font-size: 0.75rem; color: var(--gold); font-weight: 700;
}
.logout-link { font-size: 0.8rem; color: var(--text-muted); text-decoration: none; }
.logout-link:hover { color: var(--danger); }

.content { padding: 2rem; flex: 1; }

/* STAT CARDS */
.stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 2rem; }
.stat-card {
  background: var(--panel); border: 1px solid var(--border);
  border-radius: 6px; padding: 1.25rem;
  display: flex; flex-direction: column; gap: 0.5rem;
}
.stat-card-label { font-size: 0.72rem; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; color: var(--text-muted); }
.stat-card-value { font-family: 'Cormorant Garamond', serif; font-size: 2.2rem; font-weight: 700; line-height: 1; }
.stat-card-sub { font-size: 0.78rem; color: var(--text-muted); }
.stat-card.gold .stat-card-value { color: var(--gold); }
.stat-card.green .stat-card-value { color: var(--success); }
.stat-card.blue .stat-card-value { color: var(--info); }
.stat-card.red .stat-card-value { color: var(--danger); }

/* PANELS */
.panel { background: var(--panel); border: 1px solid var(--border); border-radius: 6px; margin-bottom: 1.5rem; }
.panel-header {
  padding: 1.1rem 1.5rem; border-bottom: 1px solid var(--border);
  display: flex; justify-content: space-between; align-items: center;
}
.panel-title { font-weight: 600; font-size: 0.95rem; }
.panel-body { padding: 1.5rem; }

/* TABLE */
.data-table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
.data-table th {
  text-align: left; padding: 0.65rem 1rem; font-size: 0.7rem;
  font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase;
  color: var(--text-muted); border-bottom: 1px solid var(--border);
}
.data-table td { padding: 0.9rem 1rem; border-bottom: 1px solid rgba(255,255,255,0.03); vertical-align: middle; }
.data-table tr:hover td { background: rgba(255,255,255,0.02); }
.data-table tr:last-child td { border-bottom: none; }

/* STATUS BADGES */
.badge {
  display: inline-block; padding: 0.25rem 0.65rem; border-radius: 100px;
  font-size: 0.68rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em;
}
.badge-pending    { background: rgba(255,212,59,0.12); color: #ffd43b; }
.badge-under_review { background: rgba(116,192,252,0.12); color: #74c0fc; }
.badge-assigned   { background: rgba(204,133,255,0.12); color: #cc85ff; }
.badge-in_progress { background: rgba(255,165,50,0.12); color: #ffa550; }
.badge-resolved   { background: rgba(81,207,102,0.12); color: #51cf66; }
.badge-closed     { background: rgba(255,255,255,0.06); color: rgba(245,240,232,0.4); }

/* PRIORITY BADGES */
.priority-urgent { color: var(--danger); font-weight: 700; font-size: 0.8rem; }
.priority-high { color: var(--warning); font-weight: 700; font-size: 0.8rem; }
.priority-medium { color: var(--info); font-size: 0.8rem; }
.priority-low { color: var(--text-muted); font-size: 0.8rem; }

/* ACTIONS */
.action-link {
  color: var(--gold); text-decoration: none; font-size: 0.8rem;
  font-weight: 500; padding: 0.3rem 0.6rem; border: 1px solid rgba(201,168,76,0.3);
  border-radius: 3px; transition: all 0.2s;
}
.action-link:hover { background: var(--gold-dim); }

/* FILTER BAR */
.filter-bar {
  display: flex; gap: 0.75rem; margin-bottom: 1.5rem; flex-wrap: wrap;
}
.filter-select {
  background: var(--panel); border: 1px solid var(--border); color: var(--cream);
  padding: 0.55rem 1rem; border-radius: 4px; font-family: 'DM Sans', sans-serif;
  font-size: 0.85rem; cursor: pointer;
}
.filter-select:focus { outline: none; border-color: var(--gold); }
.search-field {
  background: var(--panel); border: 1px solid var(--border); color: var(--cream);
  padding: 0.55rem 1rem; border-radius: 4px; font-family: 'DM Sans', sans-serif;
  font-size: 0.85rem; min-width: 220px;
}
.search-field::placeholder { color: var(--text-muted); }
.search-field:focus { outline: none; border-color: var(--gold); }

.btn-sm {
  padding: 0.45rem 1rem; font-size: 0.8rem; border-radius: 3px; border: none;
  cursor: pointer; font-family: 'DM Sans', sans-serif; font-weight: 600;
  background: var(--gold); color: var(--ink); transition: background 0.2s;
  text-decoration: none; display: inline-block;
}
.btn-sm:hover { background: #e8d5a3; }
.btn-sm.danger { background: rgba(255,107,107,0.15); color: var(--danger); border: 1px solid rgba(255,107,107,0.3); }
.btn-sm.danger:hover { background: rgba(255,107,107,0.25); }

/* PAGINATION */
.pagination { display: flex; gap: 0.5rem; justify-content: center; margin-top: 1.5rem; align-items: center; }
.page-btn {
  min-width: 34px; height: 34px; display: grid; place-items: center;
  border: 1px solid var(--border); background: transparent; color: var(--text-muted);
  border-radius: 3px; cursor: pointer; font-family: 'DM Sans', sans-serif; font-size: 0.85rem;
  transition: all 0.2s; text-decoration: none;
}
.page-btn:hover, .page-btn.active { border-color: var(--gold); color: var(--gold); }
.page-info { font-size: 0.8rem; color: var(--text-muted); }
</style>
</head>
<body>


<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-logo">ScamRecovery <span>Admin</span></div>
  <div class="sidebar-section">
    <div class="sidebar-label">Main</div>
    <a href="index.php" class="nav-item active"><span class="nav-icon">📊</span> Dashboard <?php if($pendingCount > 0): ?><span class="nav-badge"><?= $pendingCount ?></span><?php endif; ?></a>
    <a href="cases.php" class="nav-item"><span class="nav-icon">📋</span> All Cases</a>
    <a href="lawyers.php" class="nav-item"><span class="nav-icon">⚖️</span> Lawyers</a>
    <a href="messages.php" class="nav-item"><span class="nav-icon">✉️</span> Messages</a>
  </div>
  <div class="sidebar-section" style="margin-top:auto;border-top:1px solid var(--border);">
    <a href="../index.php" class="nav-item" target="_blank"><span class="nav-icon">🌐</span> View Site</a>
    <a href="logout.php" class="nav-item"><span class="nav-icon">🚪</span> Logout</a>
  </div>
</aside>

<!-- MAIN -->
<div class="main">
  <div class="topbar">
    <div class="topbar-title">Dashboard</div>
    <div class="topbar-right">
      <div class="admin-badge">
        <div class="admin-avatar"><?= strtoupper(substr($adminName, 0, 2)) ?></div>
        <span><?= htmlspecialchars($adminName) ?></span>
      </div>
      <a href="logout.php" class="logout-link">Logout</a>
    </div>
  </div>

  <div class="content">
    <!-- STAT CARDS -->
    <div class="stat-grid">
      <div class="stat-card gold">
        <div class="stat-card-label">Total Cases</div>
        <div class="stat-card-value"><?= number_format($stats['total_cases']) ?></div>
        <div class="stat-card-sub">All time</div>
      </div>
      <div class="stat-card red">
        <div class="stat-card-label">Pending Review</div>
        <div class="stat-card-value"><?= number_format($stats['pending']) ?></div>
        <div class="stat-card-sub">Needs attention</div>
      </div>
      <div class="stat-card green">
        <div class="stat-card-label">Resolved Cases</div>
        <div class="stat-card-value"><?= number_format($stats['resolved']) ?></div>
        <div class="stat-card-sub">Successfully closed</div>
      </div>
      <div class="stat-card blue">
        <div class="stat-card-label">Total Amount at Stake</div>
        <div class="stat-card-value" style="font-size:1.6rem;">₦<?= number_format($stats['total_amount'] ?? 0, 0) ?></div>
        <div class="stat-card-sub">Across all cases</div>
      </div>
    </div>

    <!-- CASES TABLE -->
    <div class="panel">
      <div class="panel-header">
        <div class="panel-title">Case Management</div>
        <a href="cases.php" class="action-link">View All →</a>
      </div>
      <div class="panel-body">
        <!-- FILTERS -->
        <div class="filter-bar">
          <input class="search-field" type="text" placeholder="Search case, name, email..." value="<?= htmlspecialchars($search) ?>" id="searchInput">
          <select class="filter-select" id="statusFilter">
            <option value="">All Statuses</option>
            <option value="pending" <?= $statusFilter==='pending'?'selected':'' ?>>Pending</option>
            <option value="under_review" <?= $statusFilter==='under_review'?'selected':'' ?>>Under Review</option>
            <option value="assigned" <?= $statusFilter==='assigned'?'selected':'' ?>>Assigned</option>
            <option value="in_progress" <?= $statusFilter==='in_progress'?'selected':'' ?>>In Progress</option>
            <option value="resolved" <?= $statusFilter==='resolved'?'selected':'' ?>>Resolved</option>
            <option value="closed" <?= $statusFilter==='closed'?'selected':'' ?>>Closed</option>
          </select>
          <button class="btn-sm" onclick="applyFilter()">Filter</button>
        </div>

        <table class="data-table">
          <thead>
            <tr>
              <th>Case #</th>
              <th>Client</th>
              <th>Scam Type</th>
              <th>Amount Lost</th>
              <th>Status</th>
              <th>Files</th>
              <th>Filed</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if(empty($cases)): ?>
            <tr><td colspan="8" style="text-align:center;padding:2rem;color:var(--text-muted);">No cases found</td></tr>
            <?php else: foreach($cases as $c): ?>
            <tr>
              <td><strong style="color:var(--gold);font-family:monospace;font-size:0.82rem;"><?= $c['case_number'] ?></strong></td>
              <td>
                <div style="font-weight:500;"><?= htmlspecialchars($c['full_name']) ?></div>
                <div style="font-size:0.75rem;color:var(--text-muted);"><?= htmlspecialchars($c['email']) ?></div>
              </td>
              <td style="font-size:0.82rem;"><?= str_replace('_', ' ', ucwords($c['scam_type'], '_')) ?></td>
              <td style="font-weight:600;"><?= $c['currency'] ?> <?= number_format($c['amount_lost'], 0) ?></td>
              <td><span class="badge badge-<?= $c['status'] ?>"><?= str_replace('_', ' ', $c['status']) ?></span></td>
              <td style="color:var(--text-muted);font-size:0.85rem;"><?= $c['file_count'] ?> file(s)</td>
              <td style="font-size:0.78rem;color:var(--text-muted);"><?= date('M j, Y', strtotime($c['created_at'])) ?></td>
              <td><a href="case_detail.php?id=<?= $c['id'] ?>" class="action-link">View</a></td>
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>

        <!-- PAGINATION -->
        <?php if($totalPages > 1): ?>
        <div class="pagination">
          <span class="page-info"><?= $totalRows ?> total &nbsp;·&nbsp;</span>
          <?php for($p=1;$p<=$totalPages;$p++): ?>
          <a href="?page=<?=$p?>&status=<?=urlencode($statusFilter)?>&q=<?=urlencode($search)?>" class="page-btn <?= $p==$page?'active':'' ?>"><?=$p?></a>
          <?php endfor; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
function applyFilter() {
  const q = document.getElementById('searchInput').value;
  const s = document.getElementById('statusFilter').value;
  window.location = `?q=${encodeURIComponent(q)}&status=${encodeURIComponent(s)}`;
}
document.getElementById('searchInput').addEventListener('keypress', e => { if(e.key === 'Enter') applyFilter(); });
</script>
</body>
</html>
