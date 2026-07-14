# Nova Care — Clinic Management System

A full-stack web application that replaces paper-based clinic workflows with an online appointment booking and medical records platform. Built with Laravel 13, PHP 8.3, and MySQL 8.

Six user roles, role-based access control, real-time analytics dashboards, and a 94-test automated suite.

> Graduation project — B.Sc. Computer Science, Middle East University (2026)

---

## Table of Contents

- [Overview](#overview)
- [Tech Stack](#tech-stack)
- [Key Features](#key-features)
- [Screenshots](#screenshots)
- [Architecture](#architecture)
- [Security](#security)
- [Testing](#testing)
- [Installation](#installation)
- [Authors](#authors)

---

## Overview

Small and mid-sized clinics still run on paper: patients fill in registration forms by hand, files sit in racks, and retrieving a medical history means digging through folders. The result is wasted time, misplaced records, and fewer patients served.

Nova Care digitizes that entire workflow. Patients browse doctors and book appointments online. Receptionists register walk-ins and collect invoices. Doctors and nurses access medical records instantly. Management sees the clinic's performance on a live dashboard.

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 13.7, PHP 8.3 |
| Database | MySQL 8.0, Eloquent ORM |
| Frontend | Blade, Tailwind CSS v4, Alpine.js |
| Charts | Chart.js |
| Build | Vite 8, npm |
| Testing | PHPUnit 12.5, Cypress 13.17 |
| Tooling | Composer, Git, Laravel Pint |

---

## Key Features

### Role-Based System — Six Roles

| Role | Capabilities |
|---|---|
| **Patient** | Browse doctors and services, book/cancel appointments, view own medical records and invoices |
| **Doctor** | View assigned appointments, create medical records, manage patient history |
| **Nurse** | Access patient records, support clinical workflow |
| **Receptionist** | Register walk-in patients, check in appointments, reschedule, collect invoices |
| **Management** | Analytics dashboard, HR (doctor working hours and fees), financial reporting |
| **Admin** | Full user account management — create, edit, activate/deactivate, unlock, reset passwords |

### Appointment Booking with Conflict Prevention

Time slots are generated from each doctor's configured working hours. Before any booking is confirmed, a server-side conflict check runs — guaranteeing **one confirmed reservation per doctor per time slot**, even when two patients submit simultaneously.

### Analytics Dashboard

Live Chart.js visualizations for management: appointment status distribution, busiest hours by time of day, monthly revenue trends, doctor performance, and eight KPI cards.

### Activity Logging

Every significant action is logged through an `ActivityLog` model capturing the action type, acting user, affected record, old values, new values, and timestamp — covering logins, bookings, cancellations, record creation, account changes, and invoice payments.

---

## Screenshots

### Patient Booking Flow
| Home | Browse Doctors | My Appointments |
|---|---|---|
| ![Home](ui_screenshots/home.png) | ![Doctors](ui_screenshots/patient_doctors.png) | ![Appointments](ui_screenshots/patient_appointments.png) |

### Management & Admin
| Management Dashboard | Admin Users | Admin Appointments |
|---|---|---|
| ![Management](ui_screenshots/management_dashboard.png) | ![Users](ui_screenshots/admin_users.png) | ![Appointments](ui_screenshots/admin_appointments.png) |

### Clinical Staff
| Doctor Dashboard | Doctor Patients | Nurse Dashboard |
|---|---|---|
| ![Doctor](ui_screenshots/doctor_dashboard.png) | ![Patients](ui_screenshots/doctor_patients.png) | ![Nurse](ui_screenshots/nurse_dashboard.png) |

### Reception & Billing
| Reception Dashboard | Financial | Patient Records |
|---|---|---|
| ![Reception](ui_screenshots/receptionist_dashboard.png) | ![Financial](ui_screenshots/receptionist_financial.png) | ![Records](ui_screenshots/patient_records.png) |

---

## Architecture

The application follows Laravel's MVC pattern, with controllers segregated into **role-specific namespaces** (`Admin`, `Doctor`, `Nurse`, `Patient`, `Receptionist`, `Management`) so each role's business logic is isolated — changing one role's behavior can't produce side effects in another.

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # User account management
│   │   ├── Doctor/         # Appointments, medical records
│   │   ├── Management/     # Analytics, HR, financial reports
│   │   ├── Nurse/          # Patient records
│   │   ├── Patient/        # Booking, own records
│   │   └── Receptionist/   # Walk-ins, check-in, invoicing
│   └── Middleware/
│       ├── RoleMiddleware.php        # RBAC enforcement
│       ├── CheckAccountActive.php    # Terminates deactivated sessions
│       └── ForcePasswordChange.php
└── Models/
```

**Query performance:** appointment listings eager-load `patient`, `doctor`, `service`, and `financialDocument` relationships via Eloquent's `with()`, systematically eliminating N+1 query bottlenecks.

---

## Security

| Measure | Implementation |
|---|---|
| Password storage | bcrypt hashing |
| Access control | `RoleMiddleware` verifies role on every protected route; returns HTTP 403 on violation |
| Session control | `CheckAccountActive` immediately terminates sessions of deactivated or locked accounts |
| CSRF | Tokens required on all state-changing operations |
| SQL injection | Eloquent ORM uses PDO prepared statements throughout |
| XSS | Blade auto-escaping on all output |
| Brute force | Account locks for 30 minutes after 5 failed login attempts |
| Rate limiting | IP-based throttling — 5 login requests per minute |

---

## Testing

**94 automated test cases** across two tiers:

- **PHPUnit 12.5** — backend unit and feature tests covering server-side logic and validation rules
- **Cypress 13.17** — 92 end-to-end browser tests across 11 spec files and 19 describe blocks, automating complete user workflows for every role

```bash
php artisan test          # PHPUnit
npx cypress run           # Cypress E2E
```

---

## Installation

**Requirements:** PHP 8.3+, MySQL 8.0+, Node.js 18+, Composer, npm

```bash
# 1. Clone
git clone https://github.com/mohammadmaherasaad/nova-care-clinic.git
cd nova-care-clinic

# 2. Install dependencies
composer install
npm install

# 3. Configure environment
cp .env.example .env
php artisan key:generate
# Then edit .env with your database credentials

# 4. Set up the database
php artisan migrate --seed

# 5. Build assets and serve
npm run build
php artisan serve
```

The application will be available at `http://localhost:8000`.

---

## Authors

**Mohammad Maher Asaad**
[GitHub](https://github.com/mohammadmaherasaad) · [LinkedIn](https://www.linkedin.com/in/mohammad-maher-asaad-854900309)

**Omar Bayat** — co-developer

Supervised by Dr. Shadi Ettantawi · Middle East University, Faculty of Information Technology
