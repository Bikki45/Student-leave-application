<?php
/**
 * College Leave Application Management System
 * Student Leave Application Form (Main Entry Page)
 */
require_once __DIR__ . '/db.php';

$pageTitle = "Student Leave Application Form";
include __DIR__ . '/header.php';

// Flash message check
$errorMsg = $_SESSION['form_error'] ?? null;
$oldData = $_SESSION['old_input'] ?? [];
unset($_SESSION['form_error'], $_SESSION['old_input']);
?>

<!-- Hero Header -->
<div class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <div class="hero-badge">🎓 Academic Session 2026-2027</div>
            <h2>Student Leave Application Portal</h2>
            <p>
                Submit your official university leave request online. Fill in your student details, department, and leave duration for Counselor &amp; HOD approval.
            </p>
        </div>
    </div>
</div>

<main class="main-content">
    <div class="container">
        
        <?php if (!empty($errorMsg)): ?>
            <div class="alert alert-danger alert-dismissible">
                <span class="alert-icon">⚠️</span>
                <div>
                    <strong>Please resolve the following error:</strong><br>
                    <?= htmlspecialchars($errorMsg) ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="form-layout-grid">
            
            <!-- Main Application Form Card -->
            <div class="card">
                <div class="card-header">
                    <h3>
                        <span class="card-header-icon">📋</span>
                        Leave Application Form
                    </h3>
                    <span style="font-size: 0.8125rem; color: #64748b;">All fields marked with <span style="color:#ef4444;">*</span> are mandatory</span>
                </div>

                <div class="card-body">
                    <form action="submit_leave.php" method="POST" id="leaveApplicationForm" onsubmit="return validateLeaveForm();">
                        
                        <div class="grid-2">
                            <!-- 1. Student Name -->
                            <div class="form-group">
                                <label for="student_name" class="form-label">
                                    Student Full Name <span class="required">*</span>
                                </label>
                                <div class="input-container">
                                    <input 
                                        type="text" 
                                        name="student_name" 
                                        id="student_name" 
                                        class="form-control" 
                                        placeholder="" 
                                        value="<?= htmlspecialchars($oldData['student_name'] ?? '') ?>" 
                                        required 
                                        maxlength="100"
                                        autocomplete="name"
                                    >
                                </div>
                                <div class="form-hint">Enter your official name registered in college records</div>
                            </div>

                            <!-- 2. Roll Number -->
                            <div class="form-group">
                                <label for="roll_number" class="form-label">
                                    Roll Number / Reg ID <span class="required">*</span>
                                </label>
                                <div class="input-container">
                                    <input 
                                        type="text" 
                                        name="roll_number" 
                                        id="roll_number" 
                                        class="form-control" 
                                        placeholder="" 
                                        value="<?= htmlspecialchars($oldData['roll_number'] ?? '') ?>" 
                                        required 
                                        maxlength="50"
                                        style="text-transform: uppercase;"
                                    >
                                </div>
                                <div class="form-hint">Your unique college student roll number</div>
                            </div>
                        </div>

                        <div class="grid-2">
                            <!-- 3. Department -->
                            <div class="form-group">
                                <label for="department" class="form-label">
                                    Department / Branch <span class="required">*</span>
                                </label>
                                <select name="department" id="department" class="form-control" required>
                                    <option value="" disabled <?= empty($oldData['department']) ? 'selected' : '' ?>>-- Select Your Department --</option>
                                    <?php foreach ($DEPARTMENTS as $dept): ?>
                                        <option value="<?= htmlspecialchars($dept) ?>" <?= (isset($oldData['department']) && $oldData['department'] === $dept) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($dept) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- 4. Leave Type -->
                            <div class="form-group">
                                <label for="leave_type" class="form-label">
                                    Leave Type <span class="required">*</span>
                                </label>
                                <select name="leave_type" id="leave_type" class="form-control" required>
                                    <option value="" disabled <?= empty($oldData['leave_type']) ? 'selected' : '' ?>>-- Select Leave Category --</option>
                                    <?php foreach ($LEAVE_TYPES as $type): ?>
                                        <option value="<?= htmlspecialchars($type) ?>" <?= (isset($oldData['leave_type']) && $oldData['leave_type'] === $type) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($type) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="grid-2">
                            <!-- 5. From Date -->
                            <div class="form-group">
                                <label for="from_date" class="form-label">
                                    From Date (Start Date) <span class="required">*</span>
                                </label>
                                <input 
                                    type="date" 
                                    name="from_date" 
                                    id="from_date" 
                                    class="form-control" 
                                    value="<?= htmlspecialchars($oldData['from_date'] ?? date('Y-m-d')) ?>" 
                                    required
                                >
                                <div class="form-hint">First day of leave</div>
                            </div>

                            <!-- 6. To Date -->
                            <div class="form-group">
                                <label for="to_date" class="form-label">
                                    To Date (End Date) <span class="required">*</span>
                                </label>
                                <input 
                                    type="date" 
                                    name="to_date" 
                                    id="to_date" 
                                    class="form-control" 
                                    value="<?= htmlspecialchars($oldData['to_date'] ?? date('Y-m-d')) ?>" 
                                    required
                                >
                                <div class="form-hint">Last day of leave</div>
                            </div>
                        </div>

                        <!-- Dynamic Live Calculation Widget -->
                        <div class="days-preview-card">
                            <div class="days-preview-title">
                                <span>📅</span>
                                <div>
                                    <strong>Calculated Total Leave Duration:</strong>
                                    <div id="days_feedback" style="font-size: 0.8125rem; font-weight: normal; color: #15803d; margin-top: 2px;">
                                        Inclusive of start and end dates
                                    </div>
                                </div>
                            </div>
                            <div class="days-preview-badge" id="total_days_display">
                                1 Day
                            </div>
                            <input type="hidden" name="total_days_preview" id="total_days_input" value="1">
                        </div>

                        <!-- 7. Reason -->
                        <div class="form-group">
                            <label for="reason" class="form-label">
                                Reason for Leave <span class="required">*</span>
                            </label>
                            <textarea 
                                name="reason" 
                                id="reason" 
                                class="form-control" 
                                rows="4" 
                                required
                            ><?= htmlspecialchars($oldData['reason'] ?? '') ?></textarea>
                            <div class="form-hint">Please provide sufficient detail for faculty verification and approval.</div>
                        </div>

                        <!-- Submit Button -->
                        <div style="margin-top: 30px;">
                            <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                                <span>🚀</span> Submit Leave Application
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <!-- Sidebar Info & Instructions -->
            <div class="sidebar-column">
                
                <div class="info-sidebar-card" style="margin-bottom: 20px;">
                    <h4><span>ℹ️</span> Application Steps</h4>
                    <ul class="info-step-list">
                        <li class="info-step-item">
                            <div class="info-step-num">1</div>
                            <div>
                                <strong>Fill Details:</strong> Provide accurate student credentials, department, and leave duration.
                            </div>
                        </li>
                        <li class="info-step-item">
                            <div class="info-step-num">2</div>
                            <div>
                                <strong>Generate ID:</strong> A unique Application ID (e.g. <code>LA-2026-0004</code>) will be generated.
                            </div>
                        </li>
                        <li class="info-step-item">
                            <div class="info-step-num">3</div>
                            <div>
                                <strong>Print Slip:</strong> View the submitted application details card and download/print your acknowledgement slip.
                            </div>
                        </li>
                        <li class="info-step-item">
                            <div class="info-step-num">4</div>
                            <div>
                                <strong>Track Online:</strong> Monitor the live review status anytime using the Track Application tab.
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="info-sidebar-card">
                    <h4><span>🔍</span> Already Submitted?</h4>
                    <p style="font-size: 0.875rem; color: #475569; margin-bottom: 14px; line-height: 1.5;">
                        Have you already submitted an application and want to check if it has been approved?
                    </p>
                    <a href="track_application.php" class="btn btn-secondary" style="width: 100%;">
                        Track My Application
                    </a>
                </div>

            </div>

        </div>

    </div>
</main>

<?php include __DIR__ . '/footer.php'; ?>
