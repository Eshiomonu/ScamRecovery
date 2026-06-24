<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'scamrecovery_db');
define('DB_USER', 'root');         // Change in production
define('DB_PASS', 'Wonderful1@gg');             // Change in production
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME', 'ScamRecovery Legal Agency');
define('SITE_URL', 'http://localhost/lawagency');
define('SITE_EMAIL', 'contact@scamrecovery.com');

define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', SITE_URL . '/assets/uploads/');
define('MAX_FILE_SIZE', 50 * 1024 * 1024); // 50MB

define('ALLOWED_EXTENSIONS', ['jpg','jpeg','png','gif','webp','mp4','mov','avi','pdf','doc','docx','xlsx','mp3']);
define('ALLOWED_MIME_TYPES', [
    'image/jpeg','image/png','image/gif','image/webp',
    'video/mp4','video/quicktime','video/x-msvideo',
    'application/pdf','application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'audio/mpeg'
]);

// Session config
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die(json_encode(['error' => 'Database connection failed. Please try again later.']));
        }
    }
    return $pdo;
}

function generateCaseNumber(): string {
    return 'SRA-' . date('Y') . '-' . strtoupper(substr(uniqid(), -6));
}

function sanitize(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function formatCurrency(float $amount, string $currency = 'USD'): string {
    return $currency . ' ' . number_format($amount, 2);
}

function timeAgo(string $datetime): string {
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff/60) . 'm ago';
    if ($diff < 86400) return floor($diff/3600) . 'h ago';
    if ($diff < 604800) return floor($diff/86400) . 'd ago';
    return date('M j, Y', $time);
}

function isAdmin(): bool {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function requireAdmin(): void {
    if (!isAdmin()) {
        header('Location: ' . SITE_URL . '/admin/login.php');
        exit;
    }
}
