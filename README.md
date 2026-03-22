# JobTrack Pro — Professional Job Portal System

A full-featured PHP/MySQL job portal with three separate role-based panels: **Admin**, **Company**, and **User (Job Seeker)**. Companies register and post job openings; users browse and apply; admins oversee everything.

---

## Features

### 🔐 Admin Panel
- View and delete all registered job seekers
- Approve, reject, activate, or deactivate company accounts
- View all applications across every company and job

### 🏢 Company Panel
- Register (pending admin approval before login)
- Post job openings (title, category, features, seats, schedule, description)
- Edit or close existing job postings
- View incoming applications per job
- Update applicant status: *Pending → Shortlisted → Hired / Rejected*
- View full applicant details

### 👤 User (Job Seeker) Panel
- Register instantly and start browsing
- View all open job listings with company, category, schedule, and description
- Apply for jobs with one click (duplicate protection built-in)
- View all personal applications with live status tracking
- Withdraw pending applications

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 7.4+ |
| Database | MySQL / MariaDB |
| Frontend | HTML5, CSS3, Vanilla JavaScript |
| Icons | Font Awesome 6.4 (CDN) |
| Server | Apache via XAMPP / WAMP / MAMP |

---

## Project Structure

```
htdocs/
├── index.php                   # Home / landing page
├── login.php                   # Login (all roles)
├── logout.php                  # Session destroy & redirect
├── register.php                # User (job seeker) registration
├── company_register.php        # Company registration (pending approval)
│
├── config/
│   └── db.php                  # PDO database connection
│
├── includes/
│   ├── auth.php                # Session helpers & role guards
│   ├── header.php              # Shared HTML header + nav
│   └── footer.php              # Shared HTML footer + JS
│
├── admin/
│   ├── index.php               # Admin dashboard (stats)
│   ├── users.php               # Manage job seekers
│   ├── delete_user.php         # Delete a user safely
│   ├── companies.php           # Manage companies
│   ├── approve_company.php     # Approve / reject / activate company
│   └── applications.php        # View all applications
│
├── company/
│   ├── index.php               # Company dashboard + job list
│   ├── post_job.php            # Post a new job
│   ├── edit_job.php            # Edit an existing job
│   ├── applications.php        # View applications received
│   ├── view_application.php    # View full applicant detail
│   └── update_application.php  # Update application status (POST)
│
├── user/
│   ├── index.php               # User dashboard + job listings
│   ├── apply.php               # Apply for a job
│   └── my_applications.php     # Track all personal applications
│
└── assets/
    ├── style.css               # Global stylesheet
    └── script.js               # Toast notifications + alert auto-hide
```

---

## Installation

### 1. Prerequisites
- [XAMPP](https://www.apachefriends.org/) (or WAMP / MAMP) with **PHP 7.4+** and **MySQL**
- A modern web browser

### 2. Place the Project
Copy the project folder into your XAMPP `htdocs` directory:

```
C:\xampp\htdocs\
```

Make sure the files are placed **directly** in `htdocs/` (not inside a subfolder), so the root URL is:

```
http://localhost/
```

### 3. Create the Database

Open **phpMyAdmin** (`http://localhost/phpmyadmin`) or the MySQL CLI and run:

```sql
CREATE DATABASE IF NOT EXISTS jobtrack_db;
USE jobtrack_db;

-- Users table (admin, company, user roles)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'company', 'user') NOT NULL DEFAULT 'user',
    status ENUM('active', 'pending', 'rejected', 'inactive') NOT NULL DEFAULT 'active',
    company_description TEXT,
    contact_phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Job postings
CREATE TABLE job_postings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    category ENUM('internship', 'job', 'training') NOT NULL,
    features TEXT,
    seats INT NOT NULL DEFAULT 1,
    scheduling_time DATETIME NOT NULL,
    description TEXT,
    status ENUM('open', 'closed') DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Applications
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT NOT NULL,
    user_id INT NOT NULL,
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'shortlisted', 'rejected', 'hired') DEFAULT 'pending',
    notes TEXT,
    FOREIGN KEY (job_id) REFERENCES job_postings(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_application (job_id, user_id)
);

-- Default admin account (password: admin123)
INSERT INTO users (email, password, name, role, status) VALUES
('admin@jobtrack.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin', 'active');
```

### 4. Configure the Database Connection

Open `config/db.php` and confirm the settings match your environment:

```php
$host     = 'localhost';
$dbname   = 'jobtrack_db';
$username = 'root';
$password = '';           // Leave empty for default XAMPP setup
```

### 5. Start the Server

1. Open the **XAMPP Control Panel**
2. Start **Apache** and **MySQL**
3. Visit: `http://localhost/`

---

## Default Admin Login

| Field | Value |
|-------|-------|
| **URL** | `http://localhost/login.php` |
| **Email** | `admin@jobtrack.com` |
| **Password** | `admin123` |

> ⚠️ **Change the admin password immediately after first login** for security.

---

## User Roles & Access

| Role | Registration | Login Redirect | Key Actions |
|------|-------------|----------------|-------------|
| **Admin** | Seeded in DB | `/admin/` | Manage users, companies, view all apps |
| **Company** | `/company_register.php` | `/company/` (after approval) | Post jobs, review applicants |
| **User** | `/register.php` | `/user/` | Browse jobs, apply, track status |

---

## Application Status Flow

```
User Applies → [pending] → Shortlisted → [shortlisted]
                        ↘ Rejected   → [rejected]
                        ↘ Hired      → [hired]
```

Users can **withdraw** applications only while they are in `pending` status.

---

## Security Notes

- All user inputs are sanitised with `htmlspecialchars()` before output
- Passwords are hashed using PHP's `password_hash()` (bcrypt)
- Database queries use **PDO prepared statements** (no SQL injection risk)
- Role checks are enforced on every protected page via `redirectIfNotRole()`
- Company update actions verify ownership before modifying records

---

## License

This project is open source and free to use for educational and personal purposes.