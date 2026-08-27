<?php
/**
 * College Leave Application Management System
 * Global Configuration File
 * Configured for: Vignan's Foundation for Science, Technology & Research (Deemed to be University)
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Institutional & Portal Domain Details
define('PORTAL_DOMAIN', 'vignan-leave.com');
define('COLLEGE_NAME', "Vignan's Foundation for Science, Technology & Research (Deemed to be University)");
define('COLLEGE_SHORT_NAME', "VFSTR (Vignan University)");
define('COLLEGE_PORTAL_TITLE', "vignan-leave.com | Student Leave Management Portal");
define('COLLEGE_CODE', "VFSTR - NAAC A+ Accredited");
define('COLLEGE_EMAIL', "info@vignan.ac.in");
define('COLLEGE_PHONE', "+91-863-2344 700 / 701");
define('COLLEGE_ADDRESS', "Guntur - Tenali Rd, Vadlamudi, Andhra Pradesh 522213");

// Base URL detection for local development (supports subfolders in XAMPP htdocs)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)) ? "https://" : "http://";
$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
$scriptDir = isset($_SERVER['SCRIPT_NAME']) ? dirname($_SERVER['SCRIPT_NAME']) : '';
// Clean script dir for base path
$basePath = rtrim(str_replace('\\', '/', $scriptDir), '/');
if (strpos($basePath, '/admin') !== false) {
    $basePath = substr($basePath, 0, strpos($basePath, '/admin'));
}
define('BASE_URL', $protocol . $host . $basePath);

// Department Options (Vignan University Academic Branches)
$DEPARTMENTS = [
    'Computer Science & Engineering (CSE)',
    'Information Technology (IT)',
    'Artificial Intelligence & Machine Learning (AI&ML)',
    'Electronics & Communication Engineering (ECE)',
    'Electrical & Electronics Engineering (EEE)',
    'Mechanical Engineering (MECH)',
    'Civil Engineering (CIVIL)',
    'Biotechnology & Bioinformatics (BT)',
    'Food Technology & Chemical Engineering',
    'Management Studies (MBA / BBA)',
    'Pharmacy (B.Pharm / M.Pharm)'
];

// Leave Types
$LEAVE_TYPES = [
    'Sick Leave',
    'Casual Leave',
    'Academic / Duty Leave (Hackathon / Seminars)',
    'Emergency Leave',
    'Medical / Hospitalization Leave',
    'Vacation / Semester Break'
];

// Email Notification Settings (Future-Ready Configuration)
$EMAIL_CONFIG = [
    'enabled' => false, // Set to true when SMTP is configured
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => 587,
    'smtp_user' => 'leave-desk@vignan.ac.in',
    'smtp_pass' => 'your-app-password',
    'from_email' => 'noreply@vignan.ac.in',
    'from_name'  => 'VFSTR Student Leave Portal'
];
