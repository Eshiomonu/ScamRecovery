<?php
// submit_case.php - Handles case form submission
header('Content-Type: application/json');
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Rate limiting (simple IP-based, 3 submissions per hour)
session_start();
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateLimitKey = 'submissions_' . md5($ip);
$now = time();
if (!isset($_SESSION[$rateLimitKey])) $_SESSION[$rateLimitKey] = [];
$_SESSION[$rateLimitKey] = array_filter($_SESSION[$rateLimitKey], fn($t) => $now - $t < 3600);
if (count($_SESSION[$rateLimitKey]) >= 5) {
    echo json_encode(['success' => false, 'message' => 'Too many submissions. Please wait before trying again.']);
    exit;
}

// Collect and sanitize inputs
$full_name        = sanitize($_POST['full_name'] ?? '');
$email            = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$phone            = sanitize($_POST['phone'] ?? '');
$country          = sanitize($_POST['country'] ?? '');
$scam_type        = sanitize($_POST['scam_type'] ?? '');
$date_of_incident = sanitize($_POST['date_of_incident'] ?? '');
$amount_lost      = floatval($_POST['amount_lost'] ?? 0);
$currency         = sanitize($_POST['currency'] ?? 'USD');
$scammer_name     = sanitize($_POST['scammer_name'] ?? '');
$scammer_contact  = sanitize($_POST['scammer_contact'] ?? '');
$scam_platform    = sanitize($_POST['scam_platform'] ?? '');
$case_description = sanitize($_POST['case_description'] ?? '');

// Validate required
$errors = [];
if (empty($full_name))        $errors[] = 'Full name is required';
if (!$email)                  $errors[] = 'Valid email is required';
if (empty($phone))            $errors[] = 'Phone number is required';
if (empty($country))          $errors[] = 'Country is required';
if (empty($scam_type))        $errors[] = 'Scam type is required';
if (empty($date_of_incident)) $errors[] = 'Date of incident is required';
if ($amount_lost <= 0)        $errors[] = 'Valid amount lost is required';
if (strlen($case_description) < 50) $errors[] = 'Case description must be at least 50 characters';

$valid_scam_types = ['romance_scam','investment_fraud','crypto_scam','phishing','business_email_compromise','lottery_scam','tech_support','impersonation','real_estate','other'];
if (!in_array($scam_type, $valid_scam_types)) $errors[] = 'Invalid scam type';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode('. ', $errors)]);
    exit;
}

// Validate date
$incidentDate = DateTime::createFromFormat('Y-m-d', $date_of_incident);
if (!$incidentDate || $incidentDate > new DateTime()) {
    echo json_encode(['success' => false, 'message' => 'Invalid date of incident']);
    exit;
}

try {
    $db = getDB();
    $db->beginTransaction();

    // Generate unique case number
    do {
        $caseNumber = generateCaseNumber();
        $exists = $db->prepare("SELECT id FROM cases WHERE case_number = ?");
        $exists->execute([$caseNumber]);
    } while ($exists->fetch());

    // Insert case
    $stmt = $db->prepare("
        INSERT INTO cases (case_number, full_name, email, phone, country, scam_type,
            scammer_name, scammer_contact, scam_platform, amount_lost, currency,
            date_of_incident, case_description, ip_address)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)
    ");
    $stmt->execute([
        $caseNumber, $full_name, $email, $phone, $country, $scam_type,
        $scammer_name, $scammer_contact, $scam_platform, $amount_lost, $currency,
        $date_of_incident, $case_description, $ip
    ]);
    $caseId = $db->lastInsertId();

    // Process uploaded files
    if (!empty($_FILES['evidence']) && is_array($_FILES['evidence']['name'])) {
        $uploadDir = UPLOAD_DIR . $caseId . '/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $fileCount = count($_FILES['evidence']['name']);
        for ($i = 0; $i < min($fileCount, 20); $i++) {
            if ($_FILES['evidence']['error'][$i] !== UPLOAD_ERR_OK) continue;
            if ($_FILES['evidence']['size'][$i] > MAX_FILE_SIZE) continue;

            $originalName = basename($_FILES['evidence']['name'][$i]);
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            if (!in_array($ext, ALLOWED_EXTENSIONS)) continue;

            // Check MIME type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['evidence']['tmp_name'][$i]);
            finfo_close($finfo);
            if (!in_array($mime, ALLOWED_MIME_TYPES)) continue;

            // Sanitize and store
            $storedName = uniqid('evidence_', true) . '.' . $ext;
            if (move_uploaded_file($_FILES['evidence']['tmp_name'][$i], $uploadDir . $storedName)) {
                // Determine file type category
                $fileType = 'other';
                if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) $fileType = 'screenshot';
                elseif (in_array($ext, ['mp4','mov','avi'])) $fileType = 'video';
                elseif (in_array($ext, ['pdf','doc','docx','xlsx'])) $fileType = 'document';
                elseif ($ext === 'mp3') $fileType = 'audio';

                $fStmt = $db->prepare("
                    INSERT INTO evidence_files (case_id, original_name, stored_name, file_type, file_size, mime_type)
                    VALUES (?,?,?,?,?,?)
                ");
                $fStmt->execute([$caseId, $originalName, $storedName, $fileType, $_FILES['evidence']['size'][$i], $mime]);
            }
        }
    }

    // Log initial status
    $logStmt = $db->prepare("INSERT INTO case_status_history (case_id, new_status, note) VALUES (?, 'pending', 'Case filed online')");
    $logStmt->execute([$caseId]);

    $db->commit();

    // Rate limit track
    $_SESSION[$rateLimitKey][] = $now;

    // Send acknowledgment email (if mail configured)
    $subject = "Case Filed: $caseNumber — ScamRecovery Legal Agency";
    $body = "Dear $full_name,\n\nYour case has been successfully filed.\n\nCase Number: $caseNumber\nAmount Lost: $currency " . number_format($amount_lost, 2) . "\n\nAn attorney will contact you within 24 hours.\n\nKeep your case number safe.\n\n— ScamRecovery Legal Agency";
    @mail($email, $subject, $body, "From: " . SITE_EMAIL . "\r\nReply-To: " . SITE_EMAIL);

    echo json_encode([
        'success' => true,
        'case_number' => $caseNumber,
        'case_id' => $caseId,
        'message' => 'Case filed successfully'
    ]);

} catch (Exception $e) {
    if ($db->inTransaction()) $db->rollBack();
    error_log("Case submission error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'A server error occurred. Please try again.']);
}
