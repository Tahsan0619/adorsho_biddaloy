# School Management System

A fully production-ready, enterprise-level School Management System built for Bangladeshi schools.

## Technology Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 11 |
| Frontend | Blade + Livewire 3 |
| CSS | Tailwind CSS 3 |
| Database | MySQL 8.0 |
| Auth | Laravel Sanctum + Spatie Permission |
| PDF | barryvdh/laravel-dompdf |
| Charts | Chart.js 4 |
| Tables | DataTables.js |
| Rich Text | TinyMCE |
| Build Tool | Vite |

## Features

- **Multi-Role System**: Super Admin, Admin, Teacher, Student, Guardian
- **Academic Management**: Classes, Sections, Subjects, Academic Years
- **Student Management**: Registration, Enrollment, Promotion, ID Cards
- **Teacher Management**: Profiles, Subject Assignments, Attendance
- **Exam System**: Exam creation, Mark entry (Livewire real-time), Result publishing
- **Online MCQ Exams**: Timer-based exams with auto-submit
- **GPA Calculation**: Bangladesh Board grading system
- **Attendance**: Livewire-based attendance taking, SMS alerts
- **Fee Management**: Invoice generation, Payment collection, Receipts (PDF)
- **Payroll**: Salary grades, Monthly payroll, Payslip (PDF)
- **Admission**: Online application, Auto account creation on approval
- **Certificate Generator**: Multiple types, PDF output
- **Library Management**: Book catalog, Borrow tracking
- **Transport Management**: Routes, Student assignments
- **Assignment System**: Create, Submit, Grade
- **Notice Board**: Rich text notices with file attachments
- **Gallery**: Photo albums with lightbox
- **Events & Achievements**: Public display
- **Reports**: Attendance, Fee, Exam, Class Performance
- **SMS & Email**: Queue-based notifications
- **REST API**: Sanctum token-based API (v1)
- **Public Website**: Dynamic homepage, About, Contact, Result check

## Requirements

- PHP 8.2+
- MySQL 8.0+
- Composer 2.x
- Node.js 18+
- NPM 9+
- Redis (optional, for queue and cache)

## Installation

```bash
# 1. Clone & install dependencies
git clone <repository-url>
cd school-management-system
composer install
npm install

# 2. Environment setup
cp .env.example .env
php artisan key:generate

# 3. Configure .env
# Set DB_DATABASE, DB_USERNAME, DB_PASSWORD
# Set MAIL_* for email notifications
# Set SMS_API_KEY, SMS_SENDER_ID for SMS (SSL Wireless)

# 4. Database setup
php artisan migrate
php artisan db:seed

# 5. Storage link
php artisan storage:link

# 6. Build frontend assets
npm run build

# 7. Start development server
php artisan serve
```

## Production Setup

```bash
# Queue worker (use Supervisor in production)
php artisan queue:work --daemon

# Scheduler (add to crontab)
# * * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

## Demo Credentials

| Role | Email | Password |
|---|---|---|
| Super Admin | admin@school.com | Admin@123 |
| Admin | admin2@school.com | Admin@123 |
| Teacher | teacher1@school.com | Teacher@123 |
| Student | student1@school.com | Student@123 |
| Guardian | guardian1@school.com | Guardian@123 |

> **Important:** Change all default passwords immediately after deployment.

## Post-Installation Steps

1. Login as admin → Settings → Enter school information
2. Upload school logo
3. Set academic year as current
4. Create/verify classes, sections, subjects
5. Add teachers and assign subjects
6. Begin admissions

## Running Tests

```bash
php artisan test
```

## Artisan Commands

| Command | Description |
|---|---|
| `php artisan students:promote` | Promote students to next class |
| `php artisan attendance:send-alerts` | Send absent alerts via SMS |
| `php artisan fees:generate-monthly` | Generate monthly fee invoices |
| `php artisan backup:database` | Backup MySQL database |

## Bangladesh-Specific Features

- 🇧🇩 BDT (৳) currency throughout
- 📅 DD/MM/YYYY date format
- 📆 Saturday-Thursday working week
- 📱 BD phone validation (01X-XXXXXXXX)
- 📊 Bangladesh Board grading (A+ = 80+, A = 70+, etc.)
- 🏫 EIIN number support
- 🔤 Bengali name fields (name_bn)
- 💳 bKash & Nagad payment methods
- 📧 SSL Wireless SMS gateway

## License

Proprietary — All rights reserved.
