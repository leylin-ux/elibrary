# 📚 E-Library - Digital & Academic Library Management System
### ប្រព័ន្ធគ្រប់គ្រងបណ្ណាល័យអេឡិចត្រូនិក និងសាកលវិទ្យាល័យ

<p align="center">
  <img src="public/images/logo.png" alt="E-Library Logo" width="130" style="border-radius: 20px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);">
</p>

<p align="center">
  <strong>A modern, enterprise-ready, bilingual (Khmer & English) Digital and Physical Library Management System built with Laravel 12, Tailwind CSS v4, Alpine.js, and MySQL.</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2%2B%20%7C%208.4-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/Tailwind_CSS-v4.0-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS v4">
  <img src="https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpinedotjs&logoColor=white" alt="Alpine.js">
  <img src="https://img.shields.io/badge/Vite-7.x-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite 7">
  <img src="https://img.shields.io/badge/MySQL-8.0%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
</p>

---

## 📖 Table of Contents
- [About The Project](#-about-the-project)
- [Key Features](#-key-features)
- [System Architecture & Roles](#-system-architecture--roles)
- [Technology Stack](#-technology-stack)
- [Prerequisites](#-prerequisites)
- [Step-by-Step Installation Guide](#-step-by-step-installation-guide)
  - [1. Clone Repository](#1-clone-the-repository)
  - [2. Install Composer Dependencies](#2-install-php-dependencies)
  - [3. Install Node.js Dependencies](#3-install-frontend-dependencies)
  - [4. Environment Configuration](#4-environment-configuration)
  - [5. Database Setup & Migration](#5-database-setup--migration)
  - [6. Storage Symlink & Build Assets](#6-storage-link--frontend-build)
  - [7. Run the Application](#7-run-the-application)
- [Default Login Credentials](#-default-login-credentials)
- [Automated Backups & Windows Scheduler](#-automated-backups--windows-scheduler)
- [Testing & Quality Assurance](#-testing--quality-assurance)
- [Troubleshooting & FAQs](#-troubleshooting--faqs)
- [License](#-license)

---

## 🌟 About The Project

**E-Library** is a full-featured institutional library management solution crafted specifically for higher education, universities, and specialized institutes. It bridges the gap between traditional physical book circulation and modern digital assets (E-Books, Research Papers, Course Bundles) with an interactive and responsive user experience.

### Why E-Library?
- 🇰🇭 **Bilingual by Design**: Seamless real-time switching between Khmer (`km`) and English (`en`) across every interface, notification, and report.
- ⚡ **Dual Circulation & Reading Experience**: Support for physical circulation (shelf locations, barcode/patron card ID check, reservations, fines) alongside instant digital reading (in-browser PDF flip reader, download tracking).
- 🛡️ **Enterprise Disaster Recovery**: Built-in automated midnight database and asset backups to Server Drive D (`D:\E-Library-Backups`) with single-click UI recovery.
- 🎓 **Curated for Academic Disciplines**: Filter and recommend books specifically tailored for Computer Science, Business & Management, Economics, Law, Engineering, Languages, and Cambodia History/Culture.

---

## 🚀 Key Features

### 1. 📚 Digital & Physical Catalog Management
* **Dual Format Support**: Manage physical printed books and digital E-Books (PDFs).
* **In-Browser PDF Reader & Offline Download**: Responsive, full-screen document reader with zoom, page navigation, download tracking, and offline PDF saving on Android.
* **Automatic Cover Extraction**: Auto-extract high-quality cover thumbnails directly from uploaded PDF front pages.
* **Academic Discipline Showcases**: Categorization by faculty, major, and target academic year (Year 1 to Year 4 + General).
* **Curated Academic Bundles**: Group relevant textbooks, syllabi, and lecture materials into unified bundles.
* **Interactive Carousel & Quick Search**: Real-time slide-over filter drawer with live search, discipline pills, and view/download tracking.

### 2. 🔄 Circulation & Reservation Engine
* **Fast Patron Checkout / Return**: Check out books via Student Card ID, Barcode, or Patron Search.
* **Automated Overdue Fines**: Real-time calculation of late fines (custom configurable KHR/USD daily rate).
* **Fine Settle & Waive System**: Super Admins can settle paid fines or administratively waive fees with audit justification.
* **Self-Service Book Reservations**: Students can queue for available physical books; when physical stock reaches 0, the system clearly notifies them while keeping online PDF reading & download available.

### 3. 👥 Patron & Member Directory
* **Tiered Member Types**:
  * **Students**: Enrolled university students with academic year and major tracking.
  * **Lecturers / Faculty**: VIP patron quota (up to 10 books simultaneously).
  * **General Public Patrons**: Community memberships with customizable period & quota management.
* **Privacy Protection**: Pre-imported students remain protected from public directory listings until initial activation.
* **Dual Login Authentication**: Sign in via Email/Password, Student Card ID, or Google OAuth 2.0.

### 4. 🔐 Security, Password Recovery & RBAC (2 Official Roles)
* **Super Admin (`admin`)**: Complete master control (Catalog & PDFs, Circulation & Fines, Members, Reports & Analytics, System Settings, Drive D Backups, User Roles).
* **Member / Patron (`member`)**: Personalized student/faculty dashboard, borrow history, PDF reading & offline download, reservations, saved books, and profile preferences.
* **Real Email Password Recovery**: Forgot Password sends both a **6-digit verification OTP** and a **clickable Reset Password link** via SMTP (Gmail App Password supported) across both Web and Android App.
* **Interactive Role Switcher**: One-click profile switcher in development/demo mode (`/switch-role/admin`, `/switch-role/member`).
* **Google OAuth 2.0 Integration**: Sign in with official Google accounts.

### 5. 📱 Android Mobile Application & REST API
* **Full REST API (`/api/*` & `/api/v1/*`)**: Syncs books, academic-year recommendations, loans, reservations, saved books, reading history, notifications, and profile updates.
* **Offline PDF Downloads**: Members can download allowed E-Book PDFs directly to their device's Downloads folder and track download statistics.
* **Loans & Reservations Tracking**: Dedicated bottom-navigation tab displaying active physical loans, overdue/unpaid fines summary, and reservation statuses.

### 6. 🛡️ Automated Backups & Disaster Recovery
* **Drive D Redundancy**: Automatically creates timestamped, compressed ZIP packages combining MySQL SQL dumps and uploaded media.
* **Scheduled Auto-Backups**: Scheduled daily execution at 00:00 AM (midnight) via Windows Task Scheduler or Laravel Console Worker.
* **One-Click UI Restore**: Safely rollback and restore database tables directly from the administrative web panel.
* **Retention Policy**: Automatic pruning of expired backups according to retention settings.

### 7. 📊 Reports, Analytics & Auditing
* **ApexCharts Visual Analytics**: Monthly checkout trends, category distributions, active loans, and overdue statistics.
* **CSV Export**: Instant export of patron logs, overdue fines, and book transaction records.
* **System Audit Trail**: Complete activity logging of every circulation event, administrative edit, and system alteration.

---

## 🏛️ System Architecture & Roles

```
               ┌────────────────────────────────────────────────────────┐
               │                  E-Library Platform                    │
               └───────────────────────────┬────────────────────────────┘
                                           │
                         ┌─────────────────┴─────────────────┐
                         ▼                                   ▼
              ┌────────────────────┐              ┌────────────────────┐
              │    Super Admin     │              │  Student / Patron  │
              │ (អភិបាលប្រព័ន្ធ)   │              │     (សមាជិក)       │
              ├────────────────────┤              ├────────────────────┤
              │• Book & PDF Catalog│              │• Search & Browse   │
              │• Circulation Desk  │              │• Read & Save PDF   │
              │• Member Directory  │              │• Download Offline  │
              │• Approve Reserve   │              │• Reserve Books     │
              │• Reports & Fines   │              │• Loans & Fines     │
              │• System & Backups  │              │• Android App Sync  │
              └────────────────────┘              └────────────────────┘
```

---

## 💻 Technology Stack

| Layer | Technologies |
| :--- | :--- |
| **Backend Framework** | [Laravel 12.x](https://laravel.com/) |
| **Language Runtime** | [PHP 8.2+](https://www.php.net/) (Tested on PHP 8.4.15) |
| **Database** | [MySQL 8.0+](https://www.mysql.com/) / MariaDB |
| **Styling & Design** | [Tailwind CSS v4.0](https://tailwindcss.com/) |
| **Frontend Javascript** | [Alpine.js 3.x](https://alpinejs.dev/), [Axios](https://axios-http.com/) |
| **Charting Engine** | [ApexCharts 7.x](https://apexcharts.com/) |
| **Build Tool** | [Vite 7.x](https://vitejs.dev/) |
| **Authentication** | Laravel Session Auth, [Laravel Socialite](https://laravel.com/docs/socialite) (Google OAuth) |
| **Automation** | Windows Task Scheduler (`schtasks`), Laravel Artisan Scheduler |

---

## 📋 Prerequisites

Before installing the project, verify that your development or server environment has the following tools installed:

1. **PHP >= 8.2** (Recommended: PHP 8.2, 8.3, or 8.4)
   * Verify via `php -v`
   * Required PHP Extensions: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `zip`, `gd`, `curl`.
2. **Composer >= 2.x**
   * Verify via `composer -V`
3. **Node.js >= 18.x** and **npm >= 9.x**
   * Verify via `node -v` and `npm -v`
4. **MySQL >= 8.0** or **MariaDB >= 10.4** (e.g., via XAMPP, Laragon, Docker, or native service)
5. **Git** installed on your terminal.

---

## 🛠️ Step-by-Step Installation Guide

Follow these steps to set up and run the project locally on your machine.

### 1. Clone the Repository
```bash
git clone https://github.com/leylin-ux/elibrary.git
cd elibrary
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Install Frontend Dependencies
```bash
npm install
```

### 4. Environment Configuration
Copy the sample environment file to create your active `.env`:
```bash
# On Windows (PowerShell / Command Prompt)
copy .env.example .env

# On Linux / macOS
cp .env.example .env
```

Generate your unique application encryption key:
```bash
php artisan key:generate
```

Open `.env` in your editor and configure your database connection:
```env
APP_NAME=ELibrary
APP_URL=http://localhost:8000
APP_LOCALE=km
APP_FALLBACK_LOCALE=en

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=elibrary
DB_USERNAME=root
DB_PASSWORD=
```

> **Note**: If your MySQL database `elibrary` does not exist yet, create it using your database management tool (e.g., phpMyAdmin, HeidiSQL, MySQL Workbench, or command line: `CREATE DATABASE elibrary CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`).

### 5. Database Setup & Migration

You have **two options** to populate your database:

#### Option A: Fresh Migrations with Complete Seeders (Recommended for Developers)
Runs all migrations and executes seeders to populate faculties, demo academic books, student accounts, managers, and sample loans:
```bash
php artisan migrate:fresh --seed
```

#### Option B: Import Pre-built SQL Dump (Instant Setup)
If you prefer to restore the exact prepared dataset including all Cambodian academic curriculum data, import the included `elibrary_database.sql`:
```bash
# Using MySQL CLI
mysql -u root -p elibrary < elibrary_database.sql

# Or import elibrary_database.sql directly through phpMyAdmin or HeidiSQL
```

### 6. Storage Link & Frontend Build
Link the Laravel storage directory to `public/storage`:
```bash
php artisan storage:link
```

Build the frontend assets using Vite:
```bash
# Build for production
npm run build

# OR run Vite in development mode (hot reloading)
npm run dev
```

### 7. Run the Application
Start the local PHP development server:
```bash
php artisan serve
```

Visit the application in your browser:
👉 **`http://127.0.0.1:8000`**

---

## 🔑 Default Login Credentials

The seeders provide pre-configured accounts for each role so you can evaluate the platform immediately:

| Role | Name | Email | Password | Card ID |
| :--- | :--- | :--- | :--- | :--- |
| **Super Admin** | Sokha Chan | `admin@elibrary.com` | `password` | `LIB-ADM-001` |
| **Student (CS Year 2)** | Vannak Keo | `vannak.keo@student.edu.kh` | `password` | `LIB-2025-010` |
| **Student (Business Year 3)** | Sreymom Pich | `sreymom.pich@student.edu.kh` | `password` | `LIB-2025-011` |
| **Faculty / Lecturer** | Dr. Rithy Seng | `rithy.seng@faculty.edu.kh` | `password` | `LIB-2025-002` |
| **General Public Patron** | Dara Samnang | `dara.samnang@gmail.com` | `password` | `LIB-2025-019` |

> 💡 **Pro-Tip for Testing**: When logged in during development, you can also navigate to `/switch-role/admin` or `/switch-role/member` to test interfaces instantly without entering passwords!

---

## ⏰ Automated Backups & Windows Scheduler

E-Library includes an integrated disaster recovery system that compresses the entire database SQL dump and all uploaded assets into `D:\E-Library-Backups` (or your customized backup path configured in Settings).

### Setting Up the Automation:

#### Method 1: One-Click Windows Task Scheduler (Recommended for Servers)
Right-click on `setup-backup-scheduler.bat` in the project root and select **"Run as Administrator"**:
* It automatically registers a persistent Windows Task named `ELibraryAutoBackup`.
* The task executes `php artisan schedule:run` every minute to ensure midnight backups run reliably without human intervention.

#### Method 2: Manual Schedule Worker (Development / Testing)
Double-click `run-scheduler.bat` or run the following command in a separate terminal:
```bash
php artisan schedule:work
```

#### Method 3: Trigger an Instant Backup via CLI
You can test creating an immediate backup at any time:
```bash
php artisan backup:run --force
```

---

## 🧪 Testing & Quality Assurance

To execute automated feature and unit tests:
```bash
php artisan test
```

Or run specific feature test suites:
```bash
# Test Backup and Disaster Recovery system
php artisan test tests/Feature/BackupTest.php

# Test Patron Login and Directory Privacy
php artisan test tests/Feature/StudentLoginAndDirectoryTest.php
```

---

## ❓ Troubleshooting & FAQs

### 1. `413 Request Entity Too Large` / File Upload Errors when uploading PDFs
* E-Books and academic textbooks can be large (30 MB – 100 MB+). Ensure your `php.ini` has adequate limits:
  ```ini
  upload_max_filesize = 100M
  post_max_size = 100M
  memory_limit = 512M
  max_execution_time = 300
  ```
* In MySQL/MariaDB (`my.ini`):
  ```ini
  max_allowed_packet = 128M
  ```

### 2. Missing Book Covers or PDF Thumbnails
* Run `php artisan storage:link` to confirm the public symlink exists.
* Ensure `public/uploads` has write permissions for the web server process.

### 3. Git Push Rejected with Large File Size Error
* GitHub enforces a strict 100 MB limit per file. Uploaded user PDFs in `public/uploads/pdfs/` are automatically excluded via `.gitignore` to keep the repository lightweight and fast to clone.
* If you need to store large sample documents in version control, consider enabling [Git LFS](https://git-lfs.com/).

### 4. Language Not Changing
* Ensure your session driver is functioning properly (`SESSION_DRIVER=database` or `SESSION_DRIVER=file`). Run `php artisan session:table` and `php artisan migrate` if using the database session driver.

---

## 📄 License
This project is open-source software licensed under the [MIT License](https://opensource.org/licenses/MIT).