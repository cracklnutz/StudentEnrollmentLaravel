# Student Enrollment System (CS06 Final Project — Group 10)

A Laravel-based Student Enrollment System implementing course registration, prerequisite and slot validation, admin approval workflows, operational reporting, and audit logging.

## Group 10 Members & Roles
- **MARTINEZ, Jireh** — System Architecture, Database Migrations, Enrollment Transactions (`Enrollment`, `EnrollmentItem`, `AuditLog`, `EnrollmentService`), Approval Workflow, & Automated Feature Tests
- **ABANG, Faith Justmine Castro** — User & Admin Role Management, Account Activation, & Operational Reports (`ReportInterface`, `EnrollmentSummaryReport`, `StudentCORReport`)
- **PROVIDA, James Andrie Campos** — Course & Prerequisite Catalog CRUD and Polymorphic Registration Rules (`RegistrationRule`, `PrerequisiteRule`, `SlotRule`)

## Tech Stack
- **Backend:** PHP 8.3, Laravel 13 (MVC + Service Layer)
- **Database:** MySQL / MariaDB
- **Frontend:** Blade Templates, Tailwind CSS, Alpine.js (Laravel Breeze)
- **Testing:** PHPUnit

## Installation & Setup
1. Clone the repository and enter the folder:
   ```bash
   git clone [https://github.com/cracklnutz/StudentEnrollmentLaravel.git](https://github.com/cracklnutz/StudentEnrollmentLaravel.git)
   cd StudentEnrollmentLaravel
   ```
2. Install PHP and frontend dependencies:
   ```bash
   composer install
   npm install && npm run build
   ```
3. Configure environment variables:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `DB_CONNECTION=mysql`, `DB_DATABASE=student_enrollment`, `DB_USERNAME=root`, and `DB_PASSWORD=` in `.env`.
4. Run database migrations and seeders:
   ```bash
   php artisan migrate --seed
   ```
5. Start the development server and run tests:
   ```bash
   php artisan serve
   php artisan test
   ```
