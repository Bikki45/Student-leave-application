# 🎓 Vignan University - Student Leave Management Portal (`vignan-leave.com`)

An enterprise-grade, responsive **PHP & MySQL Student Leave Application & Management Portal** configured for **Vignan's Foundation for Science, Technology & Research (Deemed to be University)**. Built strictly with **PHP, HTML5, CSS3, JavaScript, and MySQL** for local execution using **XAMPP** and code inspection in **VS Code**.

---

## 📋 Assignment Requirements & Compliance

> **Assignment Objective:**
> *"Develop a PHP Leave Application Form that accepts Student Name, Roll Number, Department, Leave Type, From Date, To Date, and Reason. Display the submitted application details."*

This project satisfies 100% of the assignment requirements and includes institutional enhancements:
1. **Core Student Leave Form (`index.php`)**: Accepts all mandatory fields with real-time date constraints and dynamic day calculation.
2. **Submission Summary & Printable Slip (`application_details.php`)**: Full breakdown with unique Application ID (`LA-2026-XXXX`), status timeline tracker, university header logo, and 3 signature blocks (Student, Counselor, HOD).
3. **Student Status Lookup (`track_application.php`)**: Instant search by **Student Name** and **Registration Number / Roll No** without needing to remember application IDs.
4. **Counselor & HOD Management Portal (`admin/`)**:
   - Multi-department login & account registration (`admin/register.php`).
   - Department-filtered dashboards for CSE, IT, ECE, MECH, etc.
   - Status actions (**Approve**, **Reject**, **Pending**) with Counselor & HOD remarks.
   - In-system activity notifications feed.
5. **Modern Responsive UI**: Clean white top navbar with Hamburger (`☰`) slide-out navigation drawer modal, vector university logo, and print styling (`@media print`).

---

## 🏛️ Institutional Configuration

- **University Name:** Vignan's Foundation for Science, Technology & Research (Deemed to be University)
- **Short Name:** VFSTR (Vignan University)
- **Portal Domain:** `vignan-leave.com`
- **Accreditation:** NAAC A+ Accredited
- **Campus Address:** Guntur - Tenali Rd, Vadlamudi, Andhra Pradesh 522213
- **Official Contact:** +91-863-2344 700 / 701 | `info@vignan.ac.in`

---

## 🔑 Default Counselor & HOD Login Accounts

All pre-configured accounts have the default password: **`admin123`**

| Role | Username (ID) | Password | Assigned Department |
| :--- | :--- | :--- | :--- |
| **CSE Department HOD** | `hod_cse` | `admin123` | Computer Science & Engineering (CSE) |
| **IT Department HOD** | `hod_it` | `admin123` | Information Technology (IT) |
| **ECE Department HOD** | `hod_ece` | `admin123` | Electronics & Communication (ECE) |
| **MECH Department HOD** | `hod_mech` | `admin123` | Mechanical Engineering (MECH) |
| **CSE Class Counselor** | `counselor_cse` | `admin123` | Computer Science & Engineering (CSE) |
| **Dean of Student Affairs** | `admin` | `admin123` | All Departments (Super Admin) |

> ➕ **Create New Account:** Any Counselor or HOD can create their own custom username and password via **[`admin/register.php`](http://localhost:8000/admin/register.php)**.

---

## 📂 Project Directory Structure

```text
leave application/
│
├── config.php                  # Global constants, university information, departments & portal domain
├── db.php                      # MySQL PDO database connection, auto-installer & helper utility functions
├── database.sql                # Complete SQL database schema & initial seed data
│
├── index.php                   # Student Leave Application Form (Main Entry Page)
├── submit_leave.php            # Backend submission validator, PDO query handler & notification creator
├── application_details.php     # Submission confirmation slip, timeline tracker & @media print receipt
├── track_application.php       # Instant Student status lookup by Name & Reg No / Roll No
│
├── header.php                  # Shared student portal header with Hamburger button & side drawer menu
├── footer.php                  # Shared student portal footer with institutional contact information
│
├── images/
│   └── logo.svg                # Vector SVG replica of Vignan University college emblem
│
├── css/
│   └── style.css               # Master stylesheet, design system tokens, responsive drawer & print styles
│
├── js/
│   └── script.js               # Dynamic leave day calculator, form validator & drawer toggle logic
│
├── admin/
│   ├── login.php               # Counselor & HOD portal login with demo account suggestions
│   ├── register.php            # Custom Counselor & HOD registration with BCrypt hashing
│   ├── dashboard.php           # Department-filtered leave management, stats cards & search
│   ├── view_application.php    # Single application review, decision panel & remarks input
│   ├── update_status.php       # Status updater (Approve / Reject / Pending)
│   ├── notifications.php       # In-system activity notifications feed
│   ├── header.php              # Admin header with Counselor designation badge & hamburger drawer
│   ├── footer.php              # Admin footer component
│   └── logout.php              # Secure session destruction and redirect
│
└── README.md                   # Complete documentation and teacher demonstration guide
```

---

## 🚀 How to Run Locally in XAMPP + VS Code

### Step 1: Start XAMPP
1. Open the **XAMPP Control Panel**.
2. Click **Start** for **Apache** and **MySQL** (both turn Green).

### Step 2: Import Database in phpMyAdmin
1. Open your browser at: `http://localhost/phpmyadmin/`
2. Click on **Import** in the top navigation bar.
3. Select `database.sql` from this project folder and click **Go**.
4. Database `college_leave_management` will be created with sample data.

### Step 3: Run the Application
Open your browser and visit:
- **Student Leave Portal:** `http://localhost:8000/` (or `http://localhost/college-leave-system/`)
- **Track Status:** `http://localhost:8000/track_application.php`
- **Counselor / HOD Login:** `http://localhost:8000/admin/login.php`

---

## 👨‍🏫 15-Step Demonstration Script for Teacher Presentation

1. **Open Student Form:** Visit `http://localhost:8000/`. Point out the official `vignan-leave.com` branding and Vignan University logo.
2. **Show Responsive Drawer:** Click the Hamburger button (`☰`) in the top right to display the slide-out navigation menu.
3. **Form Fields:** Explain the required inputs: *Student Name, Roll Number, Department, Leave Type, From Date, To Date, Reason*.
4. **Dynamic Day Calculation:** Pick *From Date: 2026-09-01* and *To Date: 2026-09-05*. Notice how the duration badge automatically displays **5 Days** instantly.
5. **Form Submission:** Click **🚀 Submit Leave Application**.
6. **Submission Slip (`application_details.php`):** Show the generated Application ID (`LA-2026-XXXX`) and the 3-step visual progress timeline.
7. **Print View:** Click **🖨️ Print Application Slip** to show the official institutional slip with Student, Class Counselor, and HOD signature blocks.
8. **Student Tracking (`track_application.php`):** Click **Track Status** and search by Student Name or Roll Number to show instant status retrieval.
9. **Counselor & HOD Login:** Navigate to `admin/login.php` and sign in with `hod_cse` (Password: `admin123`).
10. **Department-Aware Dashboard:** Show how CSE HOD sees only CSE students, while `admin` sees all departments.
11. **Review Application:** Click **Review Application** on the pending leave request.
12. **Approve with Remarks:** Select **✅ Approve Leave**, add remarks (e.g., *"Approved by Class Counselor. Submit certificate upon return"*), and click **Save & Update**.
13. **Live Sync:** Return to student tracking (`track_application.php`) to see the status update to **Approved** with the HOD remarks.
14. **Register New Staff Account:** Open `admin/register.php` and show how any teacher can create a custom ID and password.
15. **Notifications Feed:** Open `admin/notifications.php` to display the automated activity audit trail.
