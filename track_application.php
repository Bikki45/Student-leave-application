<?php
/**
 * College Leave Application Management System
 * Track Application Status by Student Name & Registration Number (Roll No)
 */
require_once __DIR__ . '/db.php';

$studentName = sanitize_input($_GET['student_name'] ?? ($_POST['student_name'] ?? ''));
$rollNumber  = strtoupper(trim(sanitize_input($_GET['roll_number'] ?? ($_POST['roll_number'] ?? ''))));
$appId       = strtoupper(trim(sanitize_input($_GET['app_id'] ?? ($_POST['app_id'] ?? ''))));

$searched = (!empty($rollNumber) || !empty($studentName) || !empty($appId));
$applications = [];
$searchError = null;

if ($searched) {
    try {
        if (!empty($appId)) {
            // Search by Application ID
            $stmt = $pdo->prepare("SELECT * FROM leave_applications WHERE application_id = ? ORDER BY id DESC");
            $stmt->execute([$appId]);
        } elseif (!empty($rollNumber) && !empty($studentName)) {
            // Search by Roll Number AND Name
            $stmt = $pdo->prepare("SELECT * FROM leave_applications WHERE roll_number LIKE ? AND student_name LIKE ? ORDER BY id DESC");
            $stmt->execute(['%' . $rollNumber . '%', '%' . $studentName . '%']);
        } elseif (!empty($rollNumber)) {
            // Search by Roll Number
            $stmt = $pdo->prepare("SELECT * FROM leave_applications WHERE roll_number LIKE ? ORDER BY id DESC");
            $stmt->execute(['%' . $rollNumber . '%']);
        } else {
            // Search by Name
            $stmt = $pdo->prepare("SELECT * FROM leave_applications WHERE student_name LIKE ? ORDER BY id DESC");
            $stmt->execute(['%' . $studentName . '%']);
        }

        $applications = $stmt->fetchAll();

        if (empty($applications)) {
            $searchCriteria = [];
            if (!empty($studentName)) $searchCriteria[] = "Name: " . htmlspecialchars($studentName);
            if (!empty($rollNumber))  $searchCriteria[] = "Reg No: " . htmlspecialchars($rollNumber);
            if (!empty($appId))       $searchCriteria[] = "App ID: " . htmlspecialchars($appId);

            $searchError = "No leave application found for " . implode(', ', $searchCriteria) . ". Please check the entered details.";
        }
    } catch (PDOException $e) {
        $searchError = "Database search error: " . $e->getMessage();
    }
}

$pageTitle = "Track Application Status";
include __DIR__ . '/header.php';
?>

<!-- Hero Header -->
<div class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <div class="hero-badge">🔍 Live Status Lookup</div>
            <h2>Track Student Leave Application Status</h2>
            <p>
                Enter your <strong>Registration Number (Roll No)</strong> or <strong>Student Name</strong> to instantly check if your leave application is <strong>Pending, Approved, or Rejected</strong>.
            </p>
        </div>
    </div>
</div>

<main class="main-content">
    <div class="container" style="max-width: 900px;">

        <!-- Student Search Form Card -->
        <div class="card" style="margin-bottom: 30px;">
            <div class="card-header">
                <h3>
                    <span class="card-header-icon">🔎</span>
                    Check Application Status
                </h3>
                <span style="font-size: 0.82rem; color: #64748b;">Instant lookup using your student details</span>
            </div>
            <div class="card-body">
                <form action="track_application.php" method="GET">
                    <div class="grid-2">
                        
                        <!-- 1. Student Name -->
                        <div class="form-group">
                            <label for="student_name" class="form-label">
                                Student Full Name
                            </label>
                            <input 
                                type="text" 
                                name="student_name" 
                                id="student_name" 
                                class="form-control" 
                                placeholder="Enter your full name" 
                                value="<?= htmlspecialchars($studentName) ?>"
                            >
                            <div class="form-hint">Registered name</div>
                        </div>

                        <!-- 2. Roll / Reg Number -->
                        <div class="form-group">
                            <label for="roll_number" class="form-label">
                                Reg No / Roll No <span class="required">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="roll_number" 
                                id="roll_number" 
                                class="form-control" 
                                placeholder="Enterr your roll no" 
                                value="<?= htmlspecialchars($rollNumber) ?>"
                                style="text-transform: uppercase;"
                            >
                            <div class="form-hint">Student reg no</div>
                        </div>

                    </div>

                    <!-- Optional App ID Accordion -->
                    <div style="margin-top: -6px; margin-bottom: 16px;">
                        <details style="font-size: 0.85rem; color: #475569; cursor: pointer;">
                            <summary style="font-weight: 600; color: #2563eb;">Or search by Application ID (e.g. LA-2026-0001)</summary>
                            <div style="margin-top: 10px;">
                                <input 
                                    type="text" 
                                    name="app_id" 
                                    id="app_id" 
                                    class="form-control" 
                                    placeholder="" 
                                    value="<?= htmlspecialchars($appId) ?>"
                                    style="max-width: 320px;"
                                >
                            </div>
                        </details>
                    </div>

                    <div style="text-align: right;">
                        <button type="submit" class="btn btn-primary btn-lg" style="width: auto; padding: 12px 32px;">
                            <span>🔍</span> Check Status 
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Search Error Alert -->
        <?php if (!empty($searchError)): ?>
            <div class="alert alert-danger">
                <span class="alert-icon">⚠️</span>
                <div>
                    <strong>Application Not Found:</strong><br>
                    <?= $searchError ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Application Search Results -->
        <?php if (!empty($applications)): ?>
            
            <div style="margin-bottom: 16px; font-weight: 600; color: #334155;">
                📋 Found <?= count($applications) ?> Application(s) for your search:
            </div>

            <?php foreach ($applications as $application): ?>
                <div class="card" style="margin-bottom: 24px;">
                    
                    <div class="card-header">
                        <h3>
                            <span class="card-header-icon">📄</span>
                            Application ID: <span style="color: #1e3a8a; font-family: monospace;"><?= htmlspecialchars($application['application_id']) ?></span>
                        </h3>
                        <div>
                            <?= format_status_badge($application['status']) ?>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <!-- Interactive Status Tracker -->
                        <div class="timeline-tracker">
                            <div class="timeline-step completed">
                                <div class="timeline-step-icon">✓</div>
                                <div class="timeline-step-label">Submitted</div>
                            </div>
                            <div class="timeline-step <?= ($application['status'] === 'Pending') ? 'active' : 'completed' ?>">
                                <div class="timeline-step-icon">⏳</div>
                                <div class="timeline-step-label">Counselor / HOD Review</div>
                            </div>
                            <div class="timeline-step <?= ($application['status'] !== 'Pending') ? 'active' : '' ?>">
                                <div class="timeline-step-icon">
                                    <?= ($application['status'] === 'Approved') ? '✅' : (($application['status'] === 'Rejected') ? '❌' : '📋') ?>
                                </div>
                                <div class="timeline-step-label">
                                    <?= ($application['status'] === 'Approved') ? 'Approved' : (($application['status'] === 'Rejected') ? 'Rejected' : 'Decision') ?>
                                </div>
                            </div>
                        </div>

                        <!-- Details Grid -->
                        <div class="detail-row-grid">
                            
                            <div class="detail-item">
                                <div class="detail-item-label">Student Name</div>
                                <div class="detail-item-value"><?= htmlspecialchars($application['student_name']) ?></div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-item-label">Registration / Roll No</div>
                                <div class="detail-item-value" style="font-family: monospace;">
                                    <?= htmlspecialchars($application['roll_number']) ?>
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-item-label">Department</div>
                                <div class="detail-item-value"><?= htmlspecialchars($application['department']) ?></div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-item-label">Leave Category</div>
                                <div class="detail-item-value"><?= htmlspecialchars($application['leave_type']) ?></div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-item-label">Duration Period</div>
                                <div class="detail-item-value">
                                    📅 <?= date('d M Y (D)', strtotime($application['from_date'])) ?> &rarr; <?= date('d M Y (D)', strtotime($application['to_date'])) ?>
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-item-label">Total Leave Days</div>
                                <div class="detail-item-value highlight-days">
                                    ⏱️ <?= (int)$application['total_days'] ?> <?= ((int)$application['total_days'] == 1) ? 'Day' : 'Days' ?>
                                </div>
                            </div>

                            <div class="detail-item full-width">
                                <div class="detail-item-label">Reason for Leave</div>
                                <div class="detail-item-value" style="font-weight: normal; font-size: 0.95rem; line-height: 1.5; background: white; padding: 12px; border-radius: 6px; border: 1px solid #e2e8f0; margin-top: 4px;">
                                    <?= nl2br(htmlspecialchars($application['reason'])) ?>
                                </div>
                            </div>

                            <!-- Counselor / HOD Remarks -->
                            <?php if (!empty($application['admin_remarks'])): ?>
                                <div class="detail-item full-width" style="background: <?= ($application['status'] === 'Approved') ? '#ecfdf5' : '#fef2f2' ?>; border-color: <?= ($application['status'] === 'Approved') ? '#a7f3d0' : '#fecaca' ?>;">
                                    <div class="detail-item-label" style="color: <?= ($application['status'] === 'Approved') ? '#047857' : '#b91c1c' ?>;">
                                        Counselor &amp; HOD Remarks (Updated: <?= date('d M Y, h:i A', strtotime($application['action_date'])) ?>)
                                    </div>
                                    <div class="detail-item-value" style="font-size: 0.95rem; color: #1e293b; font-weight: 500;">
                                        <?= nl2br(htmlspecialchars($application['admin_remarks'])) ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                        </div>

                    </div>

                    <div class="card-footer">
                        <div>
                            <span style="font-size: 0.85rem; color: #64748b;">
                                Submitted: <?= date('d M Y, h:i A', strtotime($application['submitted_at'])) ?>
                            </span>
                        </div>
                        <div>
                            <a href="application_details.php?app_id=<?= urlencode($application['application_id']) ?>" class="btn btn-primary btn-sm">
                                🖨️ View Full Slip &amp; Print
                            </a>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>

        <?php endif; ?>

    </div>
</main>

<?php include __DIR__ . '/footer.php'; ?>
