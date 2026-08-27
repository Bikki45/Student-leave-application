<?php
/**
 * College Leave Application Management System
 * Backend Submission Handler
 */
require_once __DIR__ . '/db.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Extract and sanitize input data
$studentName = sanitize_input($_POST['student_name'] ?? '');
$rollNumber  = strtoupper(sanitize_input($_POST['roll_number'] ?? ''));
$department  = sanitize_input($_POST['department'] ?? '');
$leaveType   = sanitize_input($_POST['leave_type'] ?? '');
$fromDate    = sanitize_input($_POST['from_date'] ?? '');
$toDate      = sanitize_input($_POST['to_date'] ?? '');
$reason      = sanitize_input($_POST['reason'] ?? '');

// Preserve input in case of validation error
$oldInput = [
    'student_name' => $studentName,
    'roll_number'  => $rollNumber,
    'department'   => $department,
    'leave_type'   => $leaveType,
    'from_date'    => $fromDate,
    'to_date'      => $toDate,
    'reason'       => $reason
];

// Server-side Validation
$errors = [];

if (empty($studentName)) {
    $errors[] = "Student Name cannot be empty.";
} elseif (strlen($studentName) < 2 || strlen($studentName) > 100) {
    $errors[] = "Student Name must be between 2 and 100 characters.";
}

if (empty($rollNumber)) {
    $errors[] = "Roll Number cannot be empty.";
} elseif (strlen($rollNumber) < 2 || strlen($rollNumber) > 50) {
    $errors[] = "Roll Number must be between 2 and 50 characters.";
}

if (empty($department)) {
    $errors[] = "Department must be selected.";
}

if (empty($leaveType)) {
    $errors[] = "Leave Type must be selected.";
}

if (empty($fromDate)) {
    $errors[] = "From Date cannot be empty.";
}

if (empty($toDate)) {
    $errors[] = "To Date cannot be empty.";
}

if (!empty($fromDate) && !empty($toDate)) {
    $fromTimestamp = strtotime($fromDate);
    $toTimestamp   = strtotime($toDate);

    if ($fromTimestamp === false || $toTimestamp === false) {
        $errors[] = "Invalid date format provided.";
    } elseif ($toTimestamp < $fromTimestamp) {
        $errors[] = "To Date cannot be earlier than From Date.";
    }
}

if (empty($reason)) {
    $errors[] = "Reason for leave cannot be empty.";
} elseif (strlen($reason) < 5) {
    $errors[] = "Reason for leave must contain at least 5 characters.";
}

// If validation errors exist, redirect back with message
if (!empty($errors)) {
    $_SESSION['form_error'] = implode(' ', $errors);
    $_SESSION['old_input']  = $oldInput;
    header('Location: index.php');
    exit;
}

try {
    // 1. Calculate Total Leave Days: (To Date - From Date + 1)
    $totalDays = calculate_leave_days($fromDate, $toDate);

    // 2. Generate Unique Application ID (e.g. LA-2026-0004)
    $applicationId = generate_application_id($pdo);

    // 3. Insert Application into MySQL Database
    $sql = "INSERT INTO leave_applications 
            (application_id, student_name, roll_number, department, leave_type, from_date, to_date, total_days, reason, status, submitted_at) 
            VALUES 
            (:app_id, :student_name, :roll_number, :department, :leave_type, :from_date, :to_date, :total_days, :reason, 'Pending', NOW())";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':app_id'       => $applicationId,
        ':student_name' => $studentName,
        ':roll_number'  => $rollNumber,
        ':department'   => $department,
        ':leave_type'   => $leaveType,
        ':from_date'    => $fromDate,
        ':to_date'      => $toDate,
        ':total_days'   => $totalDays,
        ':reason'       => $reason
    ]);

    // 4. Create In-System Notification for Admin / Faculty
    $notifTitle = "New Leave Application Received";
    $notifMessage = sprintf(
        "Application ID: %s | Student: %s (Roll: %s) from %s submitted %s for %d day(s).",
        $applicationId,
        $studentName,
        $rollNumber,
        $department,
        $leaveType,
        $totalDays
    );
    create_notification($pdo, $applicationId, $notifTitle, $notifMessage);

    // 5. Store flash success indicator
    $_SESSION['just_submitted'] = true;

    // 6. Redirect to Display Submitted Application Details page
    header("Location: application_details.php?app_id=" . urlencode($applicationId));
    exit;

} catch (PDOException $e) {
    $_SESSION['form_error'] = "Database error occurred while processing application: " . $e->getMessage();
    $_SESSION['old_input']  = $oldInput;
    header('Location: index.php');
    exit;
}
