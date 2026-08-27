<?php
/**
 * College Leave Application Management System
 * Database Connection & Global Helper Utilities
 */

require_once __DIR__ . '/config.php';

// Database Configuration (Auto-detects Localhost vs InfinityFree)
$httpHost = $_SERVER['HTTP_HOST'] ?? 'localhost';

if (strpos($httpHost, 'localhost') === false && strpos($httpHost, '127.0.0.1') === false) {
    // InfinityFree Live Server Credentials
    $db_host = 'sql202.infinityfree.com';
    $db_user = 'if0_42760988';
    $db_pass = ''; // Enter your InfinityFree Account Password here
    $db_name = 'if0_42760988_Leave_db';
    $db_port = 3306;
} else {
    // Localhost XAMPP Credentials
    $db_host = '127.0.0.1';
    $db_user = 'root';
    $db_pass = '';
    $db_name = 'college_leave_management';
    $db_port = 3306;
}

try {
    // Attempt PDO Connection
    $dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    // If database doesn't exist, provide an automatic setup/recovery helper
    $errorCode = $e->getCode();
    
    // Check if error is database not found (1049)
    if (strpos($e->getMessage(), 'Unknown database') !== false || $e->getCode() == 1049) {
        // Attempt automatic database & table initialization
        try {
            $rootDsn = "mysql:host={$db_host};port={$db_port};charset=utf8mb4";
            $rootPdo = new PDO($rootDsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            
            $sqlFile = __DIR__ . '/database.sql';
            if (file_exists($sqlFile)) {
                $sqlContent = file_get_contents($sqlFile);
                $rootPdo->exec($sqlContent);
                
                // Reconnect to newly created database
                $pdo = new PDO($dsn, $db_user, $db_pass, $options);
            }
        } catch (Exception $initEx) {
            die_with_db_error("Database '{$db_name}' was not found and could not be auto-created.<br>Please import <strong>database.sql</strong> into <strong>phpMyAdmin</strong>.", $initEx->getMessage());
        }
    } else {
        die_with_db_error("Unable to connect to MySQL database.<br>Please verify that <strong>XAMPP MySQL Service</strong> is started in the XAMPP Control Panel.", $e->getMessage());
    }
}

/**
 * Display a user-friendly diagnostic error page if database connection fails
 */
function die_with_db_error($title, $detail) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Database Setup Required - College Leave Portal</title>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
        <style>
            * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
            body { background: #f8fafc; color: #1e293b; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
            .card { background: white; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); max-width: 600px; width: 100%; border: 1px solid #e2e8f0; overflow: hidden; }
            .header { background: #0f172a; color: white; padding: 24px 30px; }
            .header h1 { font-family: 'Outfit', sans-serif; font-size: 20px; font-weight: 600; display: flex; align-items: center; gap: 10px; }
            .content { padding: 30px; }
            .alert-box { background: #fef2f2; border: 1px solid #fee2e2; border-left: 4px solid #ef4444; padding: 16px; border-radius: 8px; margin-bottom: 20px; color: #991b1b; font-size: 14px; line-height: 1.6; }
            .steps { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px 24px; margin-bottom: 24px; }
            .steps h3 { font-size: 15px; font-weight: 600; color: #334155; margin-bottom: 10px; }
            .steps ol { padding-left: 20px; font-size: 14px; color: #475569; line-height: 1.7; }
            .code-snip { background: #1e293b; color: #38bdf8; padding: 2px 6px; border-radius: 4px; font-family: monospace; font-size: 13px; }
            .btn { display: inline-block; background: #2563eb; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 500; font-size: 14px; transition: background 0.2s; }
            .btn:hover { background: #1d4ed8; }
            .tech-detail { font-family: monospace; font-size: 12px; color: #64748b; background: #f1f5f9; padding: 10px; border-radius: 6px; word-break: break-all; margin-top: 15px; }
        </style>
    </head>
    <body>
        <div class="card">
            <div class="header">
                <h1>⚠️ Database Setup Action Required</h1>
            </div>
            <div class="content">
                <div class="alert-box">
                    <?= $title ?>
                </div>

                <div class="steps">
                    <h3>Quick 3-Step Setup in XAMPP:</h3>
                    <ol>
                        <li>Open <strong>XAMPP Control Panel</strong> and click <strong>Start</strong> next to Apache & MySQL.</li>
                        <li>Open your browser and navigate to <span class="code-snip">http://localhost/phpmyadmin/</span>.</li>
                        <li>Click <strong>Import</strong>, choose the <span class="code-snip">database.sql</span> file from this project folder, and click <strong>Go / Import</strong>.</li>
                    </ol>
                </div>

                <div style="text-align: center;">
                    <a href="javascript:location.reload()" class="btn">🔄 Refresh Page Once Started</a>
                </div>

                <div class="tech-detail">
                    <strong>MySQL Error Details:</strong> <?= htmlspecialchars($detail) ?>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

/**
 * Generate a unique and professional Application ID
 * Format: LA-YYYY-XXXX (e.g. LA-2026-0004)
 */
function generate_application_id($pdo) {
    $year = date('Y');
    
    // Find the current highest ID for the current year
    $stmt = $pdo->prepare("SELECT application_id FROM leave_applications WHERE application_id LIKE :pattern ORDER BY id DESC LIMIT 1");
    $stmt->execute([':pattern' => "LA-{$year}-%"]);
    $lastRecord = $stmt->fetch();
    
    if ($lastRecord) {
        $parts = explode('-', $lastRecord['application_id']);
        $seq = isset($parts[2]) ? (int)$parts[2] + 1 : 1;
    } else {
        $seq = 1;
    }
    
    return sprintf("LA-%s-%04d", $year, $seq);
}

/**
 * Calculate total leave days including both start and end date
 * Formula: To Date - From Date + 1
 */
function calculate_leave_days($fromDate, $toDate) {
    $start = new DateTime($fromDate);
    $end = new DateTime($toDate);
    
    if ($end < $start) {
        return 0;
    }
    
    $interval = $start->diff($end);
    return (int)$interval->format('%a') + 1;
}

/**
 * Sanitize user input string
 */
function sanitize_input($data) {
    if (is_null($data)) return '';
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Insert an in-system notification for Faculty / Admin
 */
function create_notification($pdo, $applicationId, $title, $message) {
    try {
        $stmt = $pdo->prepare("INSERT INTO notifications (application_id, title, message, is_read) VALUES (?, ?, ?, 0)");
        return $stmt->execute([$applicationId, $title, $message]);
    } catch (Exception $e) {
        // Non-fatal notification error
        return false;
    }
}

/**
 * Get count of unread notifications for Admin
 */
function get_unread_notifications_count($pdo) {
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM notifications WHERE is_read = 0");
        $row = $stmt->fetch();
        return (int)($row['count'] ?? 0);
    } catch (Exception $e) {
        return 0;
    }
}

/**
 * Helper to render colored status badge HTML
 */
function format_status_badge($status) {
    $status = ucfirst(trim($status));
    switch ($status) {
        case 'Approved':
            return '<span class="status-badge status-approved"><i class="status-dot"></i> Approved</span>';
        case 'Rejected':
            return '<span class="status-badge status-rejected"><i class="status-dot"></i> Rejected</span>';
        case 'Pending':
        default:
            return '<span class="status-badge status-pending"><i class="status-dot pulse"></i> Pending</span>';
    }
}
