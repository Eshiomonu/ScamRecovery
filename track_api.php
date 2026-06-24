<?php
// track_api.php - Public case tracking API
header('Content-Type: application/json');
require_once 'includes/config.php';

$caseNumber = strtoupper(trim($_GET['case_number'] ?? ''));

if (empty($caseNumber) || !preg_match('/^SRA-\d{4}-[A-Z0-9]{6}$/', $caseNumber)) {
    echo json_encode(['found' => false, 'message' => 'Invalid case number format']);
    exit;
}

try {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT c.id, c.case_number, c.full_name, c.scam_type, c.amount_lost, c.currency,
               c.status, c.created_at, c.assigned_lawyer_id,
               l.full_name AS lawyer_name,
               COUNT(ef.id) AS file_count
        FROM cases c
        LEFT JOIN lawyers l ON c.assigned_lawyer_id = l.id
        LEFT JOIN evidence_files ef ON ef.case_id = c.id
        WHERE c.case_number = ?
        GROUP BY c.id
    ");
    $stmt->execute([$caseNumber]);
    $case = $stmt->fetch();

    if (!$case) {
        echo json_encode(['found' => false]);
        exit;
    }

    // Mask the name for privacy (show first name + last initial)
    $parts = explode(' ', $case['full_name']);
    $maskedName = $parts[0] . (count($parts) > 1 ? ' ' . strtoupper(substr(end($parts), 0, 1)) . '.' : '');

    echo json_encode([
        'found'           => true,
        'case_number'     => $case['case_number'],
        'name_masked'     => $maskedName,
        'scam_type'       => $case['scam_type'],
        'amount_lost'     => $case['amount_lost'],
        'currency'        => $case['currency'],
        'status'          => $case['status'],
        'created_at'      => $case['created_at'],
        'file_count'      => (int)$case['file_count'],
        'assigned_lawyer' => $case['lawyer_name'] ?? null,
    ]);

} catch (Exception $e) {
    error_log("Track API error: " . $e->getMessage());
    echo json_encode(['found' => false, 'message' => 'Server error']);
}
