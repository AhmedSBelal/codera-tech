# Codera Tech Academy

<p align="center">
  <img src="public/defaults/images/utjsaT01.svg" alt="Codera Tech Academy Logo" width="200">
</p>

<p align="center">
  <strong>Your Gateway to Tech Mastery!</strong>
</p>

<p align="center">
  A comprehensive educational management platform designed to help academies build technically skilled and professionally capable individuals.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.28.1-FF2D20?style=flat-square&logo=laravel" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.4.16-777BB4?style=flat-square&logo=php" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-8.0.46-4479A1?style=flat-square&logo=mysql" alt="MySQL">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4.0-06B6D4?style=flat-square&logo=tailwindcss" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/Vite-7.0-646CFF?style=flat-square&logo=vite" alt="Vite">
  <img src="https://img.shields.io/badge/Version-1.1.0-blue?style=flat-square" alt="Version">
  <img src="https://img.shields.io/badge/License-Proprietary-red?style=flat-square" alt="License">
</p>

---

## Table of Contents

* [Overview](#overview)
* [Core Features](#core-features)
* [What's New in v1.1.0](#whats-new-in-v110)
* [Technology Stack](#technology-stack)
* [Requirements](#requirements)
* [Installation](#installation)
* [Configuration](#configuration)
* [Running the Application](#running-the-application)
* [Production Deployment](#production-deployment)
* [Roles & Permissions](#roles--permissions)
* [Application Usage](#application-usage)
* [Development Workflow](#development-workflow)
* [Testing](#testing)
* [Contributing](#contributing)
* [Changelog](#changelog)
* [License](#license)

---

## Overview

**Codera Tech Academy** is a full-featured educational management platform built specifically for technology academies and educational organizations.

The platform centralizes academic, administrative, financial, marketing, and operational workflows into a single management system.

Its core vision is simple:

> **Build professionals who combine strong technical skills with essential personal and professional skills.**

The system provides dedicated tools for managing:

* Multiple academy branches
* Administrators and staff
* Instructors and instructor performance
* Students and academic progress
* Courses and educational content
* Groups and lecture schedules
* Attendance and student evaluations
* Leads and marketing sources
* Payments and installments
* Financial reporting
* Database and file backups
* Google Drive backup storage
* Backup restoration workflows
* Arabic and English localization

---

## Core Features

### 🏢 Organization Management

* Multi-branch academy management
* Branch-specific management and administration
* Centralized administrative dashboard
* Advanced role-based access control
* Financial and operational reporting
* Analytics and performance overview

### 👥 User & Staff Management

* Administrator management
* Instructor management
* Employee and staff management
* Instructor profiles
* Instructor performance evaluations
* Attendance tracking
* Role and permission management

### 🎓 Academic Management

* Course creation and management
* Multilingual course information
* Flexible group management
* Lecture scheduling
* Online, offline, and hybrid lectures
* Student enrollment
* Student attendance tracking
* Post-lecture student evaluations
* Academic progress tracking
* Automated future lecture generation

### 📈 Leads & Marketing

* Lead management
* Lead status tracking
* Dynamic lead source management
* Marketing source analysis
* Lead-to-student conversion workflow
* Lead acquisition tracking
* Conversion history

### 💰 Financial Management

* Student payment management
* Installment management
* Payment history
* Outstanding payment tracking
* Automatic and manual discounts
* Overdue installment management
* Monthly financial reports
* Financial transaction tracking

### 🗄️ Backup & Recovery

* Automated database backups
* Application file backups
* Google Drive backup storage
* Scheduled backups
* Backup notifications
* Backup management through the administration panel
* Database restoration
* Dedicated restore queue
* Queue-based restoration workflow
* Separate development and production backup paths

### 🔐 Authentication & Authorization

* Secure authentication
* Email verification
* Password reset
* Profile management
* Password updates
* Role-based access control
* Permission-based authorization

### 🌐 Localization

* Arabic and English support
* Dynamic RTL/LTR interfaces
* Localized URLs
* Localized validation and system messages
* Multilingual educational content
* Configurable application locale and fallback locale

### 🎨 User Experience

* Modern responsive interface
* Tailwind CSS 4
* Dark mode
* Mobile-friendly layouts
* Custom SVG icons
* Rich text editing with Summernote
* Advanced dropdowns with Select2
* User-friendly alerts with SweetAlert2
* IBM Plex Sans Arabic typography

---

## What's New in v1.1.0

### 💾 Backup & Restore

Introduced a complete backup and recovery workflow supporting:

* Automated database backups
* Application file backups
* Google Drive storage
* Dedicated `restores` queue
* Backup management
* Database restoration from the administration dashboard

### 📊 Dynamic Lead Sources

Replaced the static lead-source approach with a dedicated database-driven **Lead Sources** system supporting:

* Create
* Read
* Update
* Delete
* Dynamic marketing source management
* Improved marketing analysis

### 👤 Student Improvements

Improved the lead-to-student conversion workflow by making the student's email address optional during conversion.

### ⚡ Performance Improvements

Improved the performance of `generateFutureLectures` by replacing repeated daily queries with a more efficient query strategy.

### 🛠️ Development Workflow

The development environment now supports running the complete development stack through:

```bash
composer run dev
```

This command starts all **six** required development processes:

1. Laravel development server
2. Main application queue worker
3. Backup restore queue worker
4. Real-time application logs
5. Vite development server
6. Laravel scheduler

For the complete release history, see [CHANGELOG.md](CHANGELOG.md).

---

## Technology Stack

### Backend

| Technology | Version |
| ---------- | ------: |
| PHP        |  8.4.16 |
| Laravel    | 12.28.1 |
| MySQL      |  8.0.46 |
| Composer   |   2.8.3 |

### Frontend

| Technology           | Version     | Purpose                  |
| -------------------- | ----------- | ------------------------ |
| Tailwind CSS         | ^4.0.0      | CSS framework            |
| Vite                 | ^7.0.4      | Frontend build tool      |
| Laravel Vite Plugin  | ^2.0.0      | Laravel/Vite integration |
| jQuery               | ^3.7.1      | JavaScript utilities     |
| Select2              | ^4.1.0-rc.0 | Advanced dropdowns       |
| Summernote           | ^0.9.1      | Rich text editor         |
| SweetAlert2          | ^11.23.0    | User notifications       |
| IBM Plex Sans Arabic | —           | Arabic typography        |

### Laravel Packages

| Package                             | Version | Purpose                         |
| ----------------------------------- | ------: | ------------------------------- |
| `spatie/laravel-permission`         |   ^6.21 | Roles and permissions           |
| `spatie/laravel-backup`             |    ^9.3 | Backup management               |
| `mcamara/laravel-localization`      |    ^2.3 | Localization and localized URLs |
| `laravel/fortify`                   |   ^1.30 | Authentication                  |
| `maatwebsite/excel`                 |    ^4.0 | Excel import/export             |
| `google/apiclient`                  |   ^2.19 | Google API integration          |
| `masbug/flysystem-google-drive-ext` |    ^2.5 | Google Drive filesystem         |
| `sweetalert2/laravel`               |    ^1.0 | SweetAlert2 integration         |
| `laravel/tinker`                    | ^2.10.1 | Interactive REPL                |

### Development Tools

| Tool             | Version | Purpose                        |
| ---------------- | ------: | ------------------------------ |
| Laravel Pint     |   ^1.24 | Code formatting                |
| Laravel Pail     |  ^1.2.2 | Real-time application logs     |
| Laravel Sail     |   ^1.41 | Docker development environment |
| Laravel Debugbar |    ^4.4 | Development debugging          |
| Collision        |    ^8.6 | Console error reporting        |
| PHPUnit          | ^11.5.3 | Automated testing              |
| Faker            |   ^1.23 | Test data generation           |
| Mockery          |    ^1.6 | Mocking                        |

---

## Requirements

Before installing the application, make sure your environment includes:

* **PHP 8.4+**
* **Composer 2.8+**
* **MySQL 8.0+**
* **Node.js 20+**
* **NPM**
* **Git**

### Current Development Environment

The current development environment uses:

```text
PHP       8.4.16
Laravel   12.28.1
MySQL     8.0.46
Composer  2.8.3
Node.js   20.19.5
```

### Required PHP Extensions

The application requires the following PHP extensions:

```text
BCMath
Ctype
cURL
DOM
Fileinfo
GD
JSON
Mbstring
OpenSSL
PCRE
PDO
PDO_MySQL
Tokenizer
XML
Zip
```

To inspect the PHP extensions available in the current PHP runtime:

```bash
php -m
```

To verify the platform requirements of all installed Composer packages:

```bash
composer check-platform-reqs
```

> If PHP CLI and PHP-FPM use different PHP installations, verify the extensions in the PHP runtime used by the web server as well.

---

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url> codera-tech
cd codera-tech
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Frontend Dependencies

```bash
npm install
```

### 4. Configure the Environment

Create the environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 5. Create the Storage Link

```bash
php artisan storage:link
```

### 6. Configure the Database

Create a MySQL database and configure the following variables in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=codera_tech
DB_USERNAME=
DB_PASSWORD=
```

### 7. Run Database Migrations

```bash
php artisan migrate
```

For a fresh installation with seed data:

```bash
php artisan migrate --seed
```

### 8. Seed Roles & Permissions

```bash
php artisan db:seed --class=Database\\Seeders\\RolesAndPermissionsSeeder
```

### 9. Seed Lead Sources

```bash
php artisan db:seed --class=Database\\Seeders\\LeadSourceSeeder
```

### 10. Build Frontend Assets

For development:

```bash
npm run dev
```

For production:

```bash
npm run build
```

---

## Configuration

The application uses Laravel's `.env` file for environment-specific configuration.

### Application

```env
APP_NAME="Codera Tech"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_VERSION=1.1.0
```

### Database

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=codera_tech
DB_USERNAME=
DB_PASSWORD=
```

### Queue

The application uses the database queue driver:

```env
QUEUE_CONNECTION=database
```

### Localization

```env
APP_LOCALE=ar
APP_FALLBACK_LOCALE=ar
APP_FAKER_LOCALE=ar_EG
```

### Google Drive

Google Drive is used as the backup storage disk.

```env
GOOGLE_DRIVE_CLIENT_ID=
GOOGLE_DRIVE_CLIENT_SECRET=
GOOGLE_DRIVE_REFRESH_TOKEN=
GOOGLE_DRIVE_FOLDER_ID=
```

### Backup Configuration

Development:

```env
BACKUP_NAME=codera-tech-dev
BACKUP_DISK=google
BACKUP_PATH_PREFIX=
BACKUP_NOTIFICATION_LOCALE=ar
```

Production example:

```env
BACKUP_NAME=codera-tech
BACKUP_DISK=google
BACKUP_PATH_PREFIX=production-backups/
BACKUP_NOTIFICATION_LOCALE=ar
```

> Never commit `.env` files, Google credentials, refresh tokens, API keys, or other secrets to the repository.

---

## Running the Application

The project provides a unified development command that starts the complete local development environment.

### Development

```bash
composer run dev
```

The command starts **six processes simultaneously**:

| Process       | Command                                                                   | Purpose                           |
| ------------- | ------------------------------------------------------------------------- | --------------------------------- |
| Server        | `php artisan serve`                                                       | Laravel development server        |
| Queue         | `php artisan queue:work --timeout=120 --tries=1`                          | Main application queue            |
| Restore Queue | `php artisan queue:work restore --timeout=120 --tries=1 --queue=restores` | Backup restoration queue          |
| Logs          | `php artisan pail --timeout=0`                                            | Real-time application logs        |
| Vite          | `npm run dev`                                                             | Frontend development & hot reload |
| Schedule      | `php artisan schedule:work`                                               | Laravel scheduled tasks           |

This allows the complete development environment to be started with a single command.

To stop all processes:

```text
Ctrl + C
```

### Running Processes Individually

If you need to run a specific process separately:

#### Laravel Server

```bash
php artisan serve
```

#### Main Queue

```bash
php artisan queue:work --timeout=120 --tries=1
```

#### Restore Queue

```bash
php artisan queue:work restore --timeout=120 --tries=1 --queue=restores
```

#### Application Logs

```bash
php artisan pail --timeout=0
```

#### Vite

```bash
npm run dev
```

#### Scheduler

```bash
php artisan schedule:work
```

---

## Production Deployment

For production deployments, install PHP dependencies without development packages:

```bash
composer install --no-dev --optimize-autoloader
```

Install and build frontend assets:

```bash
npm install
npm run build
```

Run database migrations:

```bash
php artisan migrate --force
```

Update roles and permissions:

```bash
php artisan db:seed --class=Database\\Seeders\\RolesAndPermissionsSeeder --force
```

Clear and rebuild Laravel caches:

```bash
php artisan optimize
```

### Queue Workers

Run the main application queue:

```bash
php artisan queue:work --timeout=120 --tries=1
```

Run the dedicated restore queue:

```bash
php artisan queue:work restore --timeout=120 --tries=1 --queue=restores
```

For production environments, these long-running processes should be managed by a process manager such as **Supervisor** or **systemd**.

### Scheduler

Laravel's scheduler can be executed using:

```bash
php artisan schedule:work
```

For traditional cron-based scheduling, add the following cron entry:

```cron
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### Web Server

The application should be served through a properly configured production web server such as:

* Nginx
* Apache

The web server document root must point to:

```text
/public
```

The following command is intended for local development:

```bash
php artisan serve
```

It should not normally be used as the production web server.

### Production Optimization

After deployment, run:

```bash
php artisan optimize
```

Make sure:

* `APP_ENV=production`
* `APP_DEBUG=false`
* Production database credentials are configured securely
* Queue workers are running
* Scheduled tasks are running
* Google Drive credentials are configured when backups are enabled
* The web server points to the `/public` directory

---

## Roles & Permissions

Authorization is handled using:

```text
spatie/laravel-permission
```

The application uses centralized permission definitions together with database-backed roles and permissions.

### Permission Definition

Permissions are defined in:

```text
app/Enums/Permission.php
```

### Adding a New Permission

When adding a new permission, update **both**:

1. `App\Enums\Permission`
2. The project's permissions seeder

The permission should then be applied wherever authorization is required, including:

* Controllers
* Routes
* Middleware
* Policies
* Blade views

After adding the permission, test both authorized and unauthorized access.

### Permission Seeder

Run the permissions seeder with:

```bash
php artisan db:seed --class=Database\\Seeders\\RolesAndPermissionsSeeder
```

The seeder is responsible for registering the project's permissions and ensuring the required roles and permissions exist in the database.

> Whenever a new permission is introduced, make sure both the enum and permission seeder remain synchronized.

---

## Application Usage

The administration dashboard provides access to the main modules of the platform.

### 🏢 Branches

Manage academy branches and branch-specific operations.

### 👥 Users & Staff

Manage:

* Administrators
* Instructors
* Employees
* Staff profiles
* Roles
* Permissions

### 🎓 Courses & Groups

Manage:

* Courses
* Groups
* Course information
* Student enrollment
* Lecture schedules
* Online sessions
* Offline sessions
* Hybrid sessions

### 📅 Lectures

Manage:

* Lecture scheduling
* Future lecture generation
* Attendance
* Lecture status
* Student evaluations

### 👨‍🎓 Students

Manage student records and monitor:

* Course enrollment
* Attendance
* Academic progress
* Evaluations
* Payment status

### 📈 Leads

Manage prospective students and track:

* Lead information
* Lead status
* Lead sources
* Marketing channels
* Follow-ups
* Lead conversion

### 💰 Finance

Manage:

* Payments
* Installments
* Discounts
* Outstanding balances
* Overdue installments
* Payment history
* Monthly financial reports

### 💾 Backups

Manage:

* Database backups
* Application file backups
* Google Drive storage
* Available backups
* Backup restoration
* Restore operations

---

## Development Workflow

The project follows a structured development workflow designed to keep the codebase maintainable and consistent.

### 1. Create a Feature Branch

```bash
git checkout -b feature/feature-name
```

Example:

```bash
git checkout -b feature/student-certificates
```

### 2. Implement the Feature

Follow Laravel conventions and keep business logic organized.

### 3. Format the Code

Run Laravel Pint:

```bash
./vendor/bin/pint
```

To check formatting without modifying files:

```bash
./vendor/bin/pint --test
```

### 4. Run Tests

```bash
php artisan test
```

### 5. Verify Database Changes

If the feature introduces migrations:

```bash
php artisan migrate
```

Test the migration on a clean database whenever possible.

### 6. Verify Permissions

If the feature requires new permissions:

* Add the permission to `App\Enums\Permission`
* Add/register it in the permissions seeder
* Apply it to the relevant authorization checks
* Test authorized and unauthorized scenarios

### 7. Verify Localization

Any user-facing text should be properly localized.

### 8. Build Frontend Assets

Before deployment:

```bash
npm run build
```

### 9. Review & Merge

Open a Pull Request for review before merging changes into `main`.

### Branch Naming

Use descriptive branch names:

```text
feature/lead-sources
feature/student-certificates
feature/course-evaluations
fix/installment-calculation
fix/lecture-numbering
refactor/backup-service
```

---

## Testing

Run the complete test suite:

```bash
php artisan test
```

Run a specific test:

```bash
php artisan test --filter=TestName
```

### Recommended Pre-Commit Checks

Before committing significant changes:

```bash
./vendor/bin/pint --test
php artisan test
```

If database-related functionality was modified, also verify migrations and seeders.

---

## Contributing

Codera Tech Academy is a **proprietary internal project**, and contributions are limited to authorized members of the development team.

### Contribution Guidelines

1. Create a dedicated feature or fix branch.
2. Follow the project's coding standards.
3. Keep changes focused and maintainable.
4. Add or update tests where appropriate.
5. Update permissions when introducing protected functionality.
6. Keep migrations and seeders consistent.
7. Verify localization for user-facing content.
8. Run code formatting and tests before submitting changes.
9. Submit changes through a Pull Request.
10. Obtain code review before merging into `main`.

---

## Changelog

All notable changes are documented in:

[CHANGELOG.md](CHANGELOG.md)

### Current Release

**v1.1.0**

Major additions include:

* Complete backup and restore system
* Google Drive backup storage
* Dedicated restore queue
* Dynamic Lead Sources
* Improved lead-to-student conversion
* Optional student email during conversion
* `generateFutureLectures` performance improvements
* Improved development workflow
* Integrated scheduler in the development environment

---

## License

**Codera Tech Academy** is proprietary software.

All rights reserved.

Unauthorized copying, distribution, modification, sublicensing, or use of this software is strictly prohibited without prior written permission from the copyright owner.

---

<p align="center">
  <strong>Codera Tech Academy</strong>
  <br>
  Your Gateway to Tech Mastery!
</p>

<p align="center">
  Built with ❤️ by the Codera Tech Academy development team.
</p>
