<?php
/**
 * College Leave Application Management System
 * Display Submitted Application Details
 */
require_once __DIR__ . '/db.php';

$appId = sanitize_input($_GET['app_id'] ?? '');

if (empty($appId)) {
    header('Location: index.php');
    exit;
}

// Fetch application details from MySQL
$stmt = $pdo->prepare("SELECT * FROM leave_applications WHERE application_id = ? LIMIT 1");
$stmt->execute([$appId]);
$application = $stmt->fetch();

if (!$application) {
    $pageTitle = "Application Not Found";
    include __DIR__ . '/header.php';
    ?>
    <main class="main-content">
        <div class="container">
            <div class="card" style="max-width: 600px; margin: 40px auto; text-align: center;">
                <div class="card-body" style="padding: 40px;">
                    <div style="font-size: 3rem; margin-bottom: 16px;">🔍</div>
                    <h2>Application Not Found</h2>
                    <p style="color: #64748b; margin: 12px 0 24px;">
                        No leave application matching ID <strong><?= htmlspecialchars($appId) ?></strong> was found in our records.
                    </p>
                    <a href="index.php" class="btn btn-primary">Back to Leave Form</a>
                </div>
            </div>
        </div>
    </main>
    <?php
    include __DIR__ . '/footer.php';
    exit;
}

$justSubmitted = isset($_SESSION['just_submitted']) && $_SESSION['just_submitted'] === true;
unset($_SESSION['just_submitted']);

$pageTitle = "Leave Application Details - " . $application['application_id'];
include __DIR__ . '/header.php';
?>

<!-- Hero Section -->
<div class="page-hero no-print">
    <div class="container">
        <div class="page-hero-content">
            <div class="hero-badge">✅ Submission Confirmation</div>
            <h2>Leave Application Details</h2>
            <p>
                Your leave request has been securely registered in the college management database. Keep your Application ID for future reference and status tracking.
            </p>
        </div>
    </div>
</div>

<main class="main-content">
    <div class="container" style="max-width: 860px;">

        <?php if ($justSubmitted): ?>
            <!-- Success Flash Alert -->
            <div class="alert alert-success no-print alert-dismissible">
                <span class="alert-icon">🎉</span>
                <div>
                    <strong>Leave Application Submitted Successfully!</strong><br>
                    Your request has been dispatched to your Department Counselor and HOD for review. Your generated Application ID is <strong><?= htmlspecialchars($application['application_id']) ?></strong>.
                </div>
            </div>
        <?php endif; ?>

        <!-- Printable College Institutional Header for Official Slip -->
        <div class="print-only-header">
            <?php if (file_exists(__DIR__ . '/images/logo.svg')): ?>
                <img src="images/logo.svg" alt="College Logo" style="max-height: 65px; margin-bottom: 8px;">
            <?php elseif (file_exists(__DIR__ . '/images/logo.png')): ?>
                <img src="images/logo.png" alt="College Logo" style="max-height: 65px; margin-bottom: 8px;">
            <?php elseif (file_exists(__DIR__ . '/images/logo.jpg')): ?>
                <img src="images/logo.jpg" alt="College Logo" style="max-height: 65px; margin-bottom: 8px;">
            <?php endif; ?>
            <h1><?= htmlspecialchars(COLLEGE_NAME) ?></h1>
            <p><?= htmlspecialchars(COLLEGE_ADDRESS) ?> &bull; Phone: <?= htmlspecialchars(COLLEGE_PHONE) ?></p>
            <h3 style="margin-top: 10px; font-size: 14pt; text-decoration: underline;">OFFICIAL STUDENT LEAVE ACKNOWLEDGEMENT SLIP</h3>
        </div>

        <!-- Main Application Card -->
        <div class="card">
            
            <div class="card-header">
                <h3>
                    <span class="card-header-icon">📄</span>
                    Application Summary
                </h3>
                <div class="no-print">
                    <?= format_status_badge($application['status']) ?>
                </div>
            </div>

            <div class="card-body">
                
                <!-- ID & Quick Reference Row -->
                <div class="details-summary-header">
                    <div>
                        <div style="font-size: 0.8125rem; color: #64748b; margin-bottom: 4px;">UNIQUE REFERENCE NUMBER</div>
                        <div class="app-id-pill">
                            <?= htmlspecialchars($application['application_id']) ?>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 0.8125rem; color: #64748b; margin-bottom: 4px;">SUBMISSION TIMESTAMP</div>
                        <div style="font-weight: 600; color: #1e293b;">
                            <?= date('d M Y, h:i A', strtotime($application['submitted_at'])) ?>
                        </div>
                    </div>
                </div>

                <!-- Status Progress Timeline Tracker (Interactive Visual) -->
                <div class="timeline-tracker no-print">
                    <div class="timeline-step completed">
                        <div class="timeline-step-icon">✓</div>
                        <div class="timeline-step-label">1. Submitted</div>
                    </div>
                    <div class="timeline-step <?= ($application['status'] === 'Pending') ? 'active' : 'completed' ?>">
                        <div class="timeline-step-icon">⏳</div>
                        <div class="timeline-step-label">2. Counselor / HOD Review</div>
                    </div>
                    <div class="timeline-step <?= ($application['status'] !== 'Pending') ? 'active' : '' ?>">
                        <div class="timeline-step-icon">
                            <?= ($application['status'] === 'Approved') ? '✅' : (($application['status'] === 'Rejected') ? '❌' : '📋') ?>
                        </div>
                        <div class="timeline-step-label">
                            3. <?= ($application['status'] === 'Approved') ? 'Approved' : (($application['status'] === 'Rejected') ? 'Rejected' : 'Final Decision') ?>
                        </div>
                    </div>
                </div>

                <!-- Complete Details Grid -->
                <div class="detail-row-grid">
                    
                    <!-- Student Name -->
                    <div class="detail-item">
                        <div class="detail-item-label">Student Full Name</div>
                        <div class="detail-item-value"><?= htmlspecialchars($application['student_name']) ?></div>
                    </div>

                    <!-- Roll Number -->
                    <div class="detail-item">
                        <div class="detail-item-label">Roll Number / Reg ID</div>
                        <div class="detail-item-value" style="font-family: monospace; letter-spacing: 0.03em;">
                            <?= htmlspecialchars($application['roll_number']) ?>
                        </div>
                    </div>

                    <!-- Department -->
                    <div class="detail-item">
                        <div class="detail-item-label">Department / Branch</div>
                        <div class="detail-item-value"><?= htmlspecialchars($application['department']) ?></div>
                    </div>

                    <!-- Leave Type -->
                    <div class="detail-item">
                        <div class="detail-item-label">Leave Category</div>
                        <div class="detail-item-value"><?= htmlspecialchars($application['leave_type']) ?></div>
                    </div>

                    <!-- From Date -->
                    <div class="detail-item">
                        <div class="detail-item-label">Leave Start Date (From)</div>
                        <div class="detail-item-value">
                            📅 <?= date('d M Y (D)', strtotime($application['from_date'])) ?>
                        </div>
                    </div>

                    <!-- To Date -->
                    <div class="detail-item">
                        <div class="detail-item-label">Leave End Date (To)</div>
                        <div class="detail-item-value">
                            📅 <?= date('d M Y (D)', strtotime($application['to_date'])) ?>
                        </div>
                    </div>

                    <!-- Total Leave Days -->
                    <div class="detail-item">
                        <div class="detail-item-label">Total Leave Duration</div>
                        <div class="detail-item-value highlight-days">
                            ⏱️ <?= (int)$application['total_days'] ?> <?= ((int)$application['total_days'] == 1) ? 'Day' : 'Days' ?>
                        </div>
                    </div>

                    <!-- Application Status -->
                    <div class="detail-item">
                        <div class="detail-item-label">Current Status</div>
                        <div class="detail-item-value">
                            <?= format_status_badge($application['status']) ?>
                        </div>
                    </div>

                    <!-- Reason -->
                    <div class="detail-item full-width">
                        <div class="detail-item-label">Reason for Leave</div>
                        <div class="detail-item-value" style="font-weight: 400; font-size: 0.95rem; line-height: 1.6; white-space: pre-wrap; background: white; padding: 10px; border-radius: 6px; border: 1px solid #e2e8f0; margin-top: 6px;"><?= nl2br(htmlspecialchars($application['reason'])) ?></div>
                    </div>

                    <!-- Counselor / HOD Remarks (If any) -->
                    <?php if (!empty($application['admin_remarks'])): ?>
                        <div class="detail-item full-width" style="background: <?= ($application['status'] === 'Approved') ? '#ecfdf5' : '#fef2f2' ?>; border-color: <?= ($application['status'] === 'Approved') ? '#a7f3d0' : '#fecaca' ?>;">
                            <div class="detail-item-label" style="color: <?= ($application['status'] === 'Approved') ? '#047857' : '#b91c1c' ?>;">
                                Counselor / HOD Remarks (Decision Date: <?= date('d M Y, h:i A', strtotime($application['action_date'])) ?>)
                            </div>
                            <div class="detail-item-value" style="font-weight: 500; font-size: 0.95rem; color: #1e293b;">
                                <?= nl2br(htmlspecialchars($application['admin_remarks'])) ?>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- Print Signatures Section (Only visible on paper print) -->
                <div class="print-signatures">
                    <div class="print-signature-box">
                        Student's Signature
                    </div>
                    <div class="print-signature-box">
                        Class Counselor / Mentor Signature
                    </div>
                    <div class="print-signature-box">
                        Head of Department (HOD) Signature
                    </div>
                </div>

            </div>

            <!-- Action Footer Buttons -->
            <div class="card-footer no-print">
                <div>
                    <a href="index.php" class="btn btn-secondary">
                        ➕ Submit Another Leave
                    </a>
                </div>
                <div style="display: flex; gap: 10px;">
                    <button onclick="printApplicationSlip()" class="btn btn-primary">
                        🖨️ Print Application Slip
                    </button>
                    <a href="track_application.php?app_id=<?= urlencode($application['application_id']) ?>" class="btn btn-outline">
                        🔍 Track Status
                    </a>
                </div>
            </div>

        </div>

    </div>
</main>

<?php include __DIR__ . '/footer.php'; ?>
