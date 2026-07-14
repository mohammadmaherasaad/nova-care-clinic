# Chapter 5: System Implementation

---

## 5.1 Development Environment

The NovaCare Clinic Management System was developed using a modern, full-stack web development environment. The following tools and technologies were used throughout the implementation phase.

### 5.1.1 Server-Side Technologies

| Component | Technology | Version |
|-----------|-----------|---------|
| Programming Language | PHP | 8.3 |
| Web Framework | Laravel | 13.7 |
| Database Management System | MySQL | 8.0+ |
| Database Collation | utf8mb4_unicode_ci | — |
| Dependency Manager | Composer | 2.x |

Laravel 13 was selected as the backend framework due to its expressive syntax, built-in security features, and robust ORM (Eloquent) that simplifies database interactions. PHP 8.3 provides strong typing, named arguments, and improved performance over previous versions.

### 5.1.2 Client-Side Technologies

| Component | Technology | Version |
|-----------|-----------|---------|
| CSS Framework | Tailwind CSS | 4.3 |
| JavaScript Framework | Alpine.js | 3.x |
| Build Tool | Vite | 8.0 |
| Package Manager | npm | — |
| Typography | Inter (via Bunny Fonts) | — |

Tailwind CSS v4 was integrated via the official `@tailwindcss/vite` plugin, enabling automatic class detection without requiring a separate configuration file. Alpine.js v3 was used for lightweight reactive UI components such as dropdowns, modals, and dynamic form interactions, loaded via CDN.

### 5.1.3 Testing Frameworks

| Component | Technology | Version |
|-----------|-----------|---------|
| Unit & Feature Testing | PHPUnit | 12.5 |
| End-to-End Testing | Cypress | 13.17 |
| Test Mocking | Mockery | 1.6 |
| Fake Data Generation | FakerPHP | 1.23 |

### 5.1.4 Development Tools

The development workflow made use of the following tools:
- **Laravel Pail** — real-time log viewer for monitoring server-side events during development.
- **Laravel Pint** — an opinionated PHP code style fixer based on PHP-CS-Fixer.
- **Concurrently** — enables running multiple processes simultaneously (web server, queue listener, log viewer, and Vite dev server) via a single `composer dev` command.
- **Git** — version control throughout the development lifecycle.

The project was developed on **Windows 10** using a local environment with MySQL served via XAMPP/MySQL Workbench, and the Laravel development server launched via `php artisan serve`.

---

## 5.2 Database Implementation

The database schema for NovaCare was implemented using **Laravel Migrations**, which provide a version-controlled, code-based approach to defining and modifying database tables. The schema is hosted on a **MySQL 8.0** database using `utf8mb4_unicode_ci` collation to support full Unicode character sets.

### 5.2.1 Database Schema Overview

The database consists of **15 tables** organized across three functional groups:

**Core User Tables:**
- `users` — Central user table for all six roles (patient, doctor, nurse, admin, management, receptionist)
- `doctor_profiles` — Doctor-specific attributes linked to users
- `nurse_profiles` — Nurse-specific attributes linked to users
- `patient_profiles` — Patient medical background linked to users

**Clinical Operations Tables:**
- `appointments` — Core scheduling entity
- `medical_records` — Clinical notes, diagnoses, and prescriptions
- `medical_services` — Available clinic services and pricing
- `working_hours` — Doctor/nurse availability schedules
- `referrals` — Doctor-to-doctor patient referrals
- `financial_documents` — Invoices, bills, payments, and refunds

**System & Audit Tables:**
- `activity_logs` — Full audit trail of user actions
- `notifications` — In-app notification storage (polymorphic)
- `sessions` — Database-backed session management
- `password_reset_tokens` — Secure password reset flow
- `cache` and `jobs` — Laravel framework internal tables

### 5.2.2 Key Table Structures

**users Table**

The `users` table serves as the single-table inheritance root for all system users. The role is stored as an `ENUM` column with six possible values: `patient`, `doctor`, `nurse`, `admin`, `management`, and `receptionist`. Security-related columns include `failed_login_attempts`, `locked_until`, `booking_blocked_until`, and `force_password_change`, all of which drive the system's access control and security policies.

```
users
├── id (BIGINT PK)
├── name, email (UNIQUE), phone, password (hashed)
├── role ENUM('patient','doctor','nurse','admin','management','receptionist')
├── gender, date_of_birth, address
├── is_active (BOOLEAN, default: true)
├── failed_login_attempts (INT, default: 0)
├── locked_until (TIMESTAMP, nullable)
├── booking_blocked_until (TIMESTAMP, nullable)
├── force_password_change (BOOLEAN, default: false)
├── profile_photo (VARCHAR, nullable)
└── created_at, updated_at
```

**appointments Table**

The `appointments` table is the central entity linking patients, doctors, and services. It supports a lifecycle of seven statuses: `pending`, `confirmed`, `checked_in`, `completed`, `cancelled`, `pending_reassignment`. It records who created and who cancelled each appointment, along with reasons, enabling full traceability.

```
appointments
├── id (BIGINT PK)
├── patient_id (FK → users)
├── doctor_id (FK → users)
├── service_id (FK → medical_services, nullable)
├── appointment_date (DATE), appointment_time (TIME)
├── status ENUM('pending','confirmed','checked_in','completed','cancelled','pending_reassignment')
├── patient_notes, doctor_notes (TEXT)
├── created_by, cancelled_by (FK → users, nullable)
├── cancellation_reason, cancelled_at
├── reassigned_from_doctor_id (FK → users, nullable)
├── reassignment_reason (TEXT, nullable)
└── created_at, updated_at
```

**medical_records Table**

```
medical_records
├── id (BIGINT PK)
├── patient_id (FK → users), doctor_id (FK → users)
├── appointment_id (FK → appointments, nullable)
├── diagnosis, prescription, treatment_plan, notes (TEXT)
├── vital_signs (JSON) — blood_pressure, heart_rate, temperature, weight
├── is_preliminary (BOOLEAN) — distinguishes nurse assessment from doctor record
├── updated_by (FK → users, nullable)
└── created_at, updated_at
```

**financial_documents Table**

```
financial_documents
├── id (BIGINT PK)
├── patient_id (FK → users, nullable)
├── appointment_id (FK → appointments, nullable)
├── document_number (VARCHAR, UNIQUE)
├── type ENUM('invoice','bill','payment','refund')
├── amount (DECIMAL 10,2), status ENUM('pending','paid','overdue','cancelled')
├── description (TEXT), due_date (DATE)
├── paid_at (TIMESTAMP, nullable)
├── created_by (FK → users, nullable)
└── created_at, updated_at
```

### 5.2.3 Migration Strategy

Database changes were managed incrementally through **26 migration files**, enabling controlled schema evolution. Key migrations include:

- `0001_01_01_000000` — Base users, sessions, and password_reset_tokens tables
- `2026_05_11_114933` — Doctor and nurse profiles
- `2026_05_11_114935` — Appointments and medical records
- `2026_05_11_114936` — Financial documents and patient profiles
- `2026_05_11_114937` — Activity logs and referrals
- `2026_05_12_000151` — Added `checked_in` status to appointments
- `2026_05_12_003328` — Notifications table
- `2026_05_14_000001` — Booking block feature (`booking_blocked_until`)
- `2026_05_18_002033` — Preliminary flag on medical records (nurse assessments)
- `2026_05_22_002344` — Force password change flag

### 5.2.4 Eloquent ORM and Relationships

Laravel's Eloquent ORM was used to define relationships between models. The `User` model demonstrates the extensible design:

```php
// User has role-specific profile
public function doctorProfile()  { return $this->hasOne(DoctorProfile::class); }
public function nurseProfile()   { return $this->hasOne(NurseProfile::class); }
public function patientProfile() { return $this->hasOne(PatientProfile::class); }

// User participates in appointments as either patient or doctor
public function appointmentsAsPatient() { return $this->hasMany(Appointment::class, 'patient_id'); }
public function appointmentsAsDoctor()  { return $this->hasMany(Appointment::class, 'doctor_id'); }
```

The `Appointment` model uses polymorphic scope methods and distinguishes between a full medical record and a preliminary nurse assessment:

```php
public function medicalRecord()    { return $this->hasOne(MedicalRecord::class)->where('is_preliminary', false); }
public function nurseAssessment()  { return $this->hasOne(MedicalRecord::class)->where('is_preliminary', true); }
public function financialDocument(){ return $this->hasOne(FinancialDocument::class); }
```

### 5.2.5 Database Seeding

The database includes seeders that populate demo accounts for all six roles, allowing the system to be demonstrated and tested immediately after installation. All demo accounts use the password `password` and are activated by default.

| Role | Email |
|------|-------|
| Patient | patient@clinic.com |
| Doctor | dr.omar@clinic.com |
| Nurse | nurse.sara@clinic.com |
| Admin | admin@clinic.com |
| Management | management@clinic.com |
| Receptionist | receptionist@clinic.com |

---

## 5.3 User Interface Implementation

### 5.3.1 Frontend Architecture

The NovaCare user interface is built on **Laravel Blade**, the framework's native templating engine, styled with **Tailwind CSS v4** and enhanced with **Alpine.js v3** for interactive components. The entire frontend asset pipeline is managed by **Vite 8.0**, which provides hot module replacement during development and optimized, cache-busted bundles for production.

The Vite configuration integrates the official Laravel plugin, the Tailwind CSS Vite plugin, and the Bunny Fonts provider to load the **Inter** typeface without relying on Google Fonts CDN at runtime:

```javascript
export default defineConfig({
    plugins: [
        laravel({ input: ['resources/css/app.css', 'resources/js/app.js'], refresh: true,
            fonts: [ bunny('Instrument Sans', { weights: [400, 500, 600] }) ]
        }),
        tailwindcss(),
    ],
});
```

### 5.3.2 Layout Structure

A single master layout (`resources/views/layouts/app.blade.php`) provides the shell used by all authenticated pages. It features:

- **Fixed sidebar (256px)** — displays the NovaCare logo, the authenticated user's avatar (or initials fallback), role badge, and role-specific navigation links.
- **Main content area** — scrollable region with a top navigation bar showing unread notification count and user actions.
- **Role-based color coding** — each role is associated with a color: blue (Doctor), pink (Nurse), orange (Admin), purple (Management), teal (Receptionist), green (Patient).

A separate guest layout (`resources/views/layouts/guest.blade.php`) wraps the public-facing pages (home, services, doctors, login, register).

### 5.3.3 Role-Based Views

The view directory is organized by role, ensuring clear separation of each role's interface:

```
resources/views/
├── layouts/          — app.blade.php, guest.blade.php
├── auth/             — login.blade.php, register.blade.php
├── patient/          — appointments/, doctors/, profile, medical-records
├── doctor/           — dashboard, appointments/, patients/
├── nurse/            — dashboard, patients/
├── admin/            — dashboard, appointments/, users/, financial/
├── management/       — dashboard, profile
├── receptionist/     — dashboard, appointments/, patients/, financial/
├── partials/         — shared UI components (notifications, sidebar nav, etc.)
├── home.blade.php    — public landing page
├── services.blade.php— public services listing
└── doctors.blade.php — public doctors listing
```

### 5.3.4 Key UI Features

**Notification System** — A real-time unread notification badge appears in the top navigation bar. An AJAX endpoint (`/notifications/unread-count`) returns the current unread count, and users can mark all as read with a single click.

**Profile Photo Upload** — All roles can upload a profile photo via a dedicated controller (`ProfilePhotoController`). Photos are stored in `storage/app/public/avatars/` and served through the `storage` symlink. If no photo is set, the user's initials are shown in a colored circle.

**Responsive Design** — Tailwind's utility-first classes ensure the interface adapts across desktop and tablet viewports. The sidebar collapses on smaller screens.

**Interactive Booking Calendar** — The appointment booking page for patients uses Alpine.js to render an interactive calendar that grays out unavailable days and time slots already taken by the selected doctor, and highlights the patient's own existing appointments.

**Management Dashboard Charts** — The management dashboard includes multiple data visualizations: appointments by month (bar chart), appointments by status (pie chart), appointments by hour of day, gender distribution of patients, age group distribution, and top used services — all rendered via JavaScript chart libraries with data passed directly from the Laravel controller.

---

## 5.4 Functionality Implementation

### 5.4.1 Authentication and Registration

Authentication is implemented using Laravel's built-in `Auth` facade with custom controllers, without relying on pre-built starter kits. The login flow (`LoginController`) handles:

1. Input validation (email required, password optional for force-change scenario).
2. Rate limiter check — maximum 5 attempts per IP per 60-second window via `RateLimiter`.
3. Account lock check — if `locked_until` is in the future, login is denied.
4. **Passwordless login** — when an admin resets a user's password, the `force_password_change` flag is set. The user can then log in with email only and is immediately redirected to the password-change screen.
5. Failed attempt tracking — after 5 consecutive failures, the account is locked for 30 minutes.
6. On success: session regeneration, failed-attempt counter reset, activity log entry.

After login, users are redirected to their role-specific dashboard via a central `/dashboard` route that performs a `match()` on the user's role.

Self-registration is available for patients only. Newly registered patients are created with `role = 'patient'` and `is_active = true`.

### 5.4.2 Role-Based Access Control

Access control is enforced through the `RoleMiddleware`, which is applied to every role-specific route group:

```php
Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    // Doctor-only routes
});
```

The middleware reads the authenticated user's `role` column and aborts with HTTP 403 if it does not match the required role. This prevents any cross-role access at the routing layer, independent of any view-level conditionals.

### 5.4.3 Appointment Management

The appointment lifecycle is managed across multiple controllers depending on who is performing the action:

**Patient booking** (`Patient\AppointmentController`):
- The patient selects a doctor, views the doctor's working hours, and picks an available date and time slot.
- Double-booking is prevented by checking for existing `confirmed` appointments for the same doctor at the same date and time.
- The patient's own schedule is also checked to prevent booking two appointments at the same time.
- Confirmed appointments can be cancelled by the patient. If a patient cancels 3 or more times within 24 hours, a 1-hour booking block is applied.

**Receptionist booking** (`Receptionist\AppointmentController`):
- Receptionists can book on behalf of any patient for any doctor.
- They can check patients in (status → `checked_in`), which triggers a real-time notification to the doctor.
- Cancelled appointments can be reassigned to another doctor of the same specialty. The new appointment starts in `pending_reassignment` status until the patient accepts or rejects it.

**Doctor management** (`Doctor\AppointmentController`):
- Doctors can view their upcoming appointments, mark them as completed, cancel, or refer a patient to another doctor.

**Admin management** (`Admin\AppointmentController`):
- Admins have full visibility across all appointments and can override, reschedule, cancel, or reassign any appointment.

### 5.4.4 Medical Records

Medical records are stored in the `medical_records` table with an `is_preliminary` flag that distinguishes two types:

- **Nurse Assessment** (`is_preliminary = true`) — nurses record initial vital signs (blood pressure, heart rate, temperature, weight) when the patient checks in.
- **Doctor Record** (`is_preliminary = false`) — doctors add diagnosis, prescription, and treatment plan after consulting with the patient.

Doctors can only create records when the patient has an active `checked_in` appointment with them, enforced by a server-side check:

```php
$hasActiveVisit = Appointment::where('doctor_id', auth()->id())
    ->where('patient_id', $patient->id)
    ->where('status', 'checked_in')->exists();
abort_if(!$hasActiveVisit, 403);
```

Vital sign fields are stored as a JSON column and are individually validated (e.g., blood pressure must match the format `120/80`).

Patients can view their own medical history from their profile panel.

### 5.4.5 Financial Management

Financial documents represent invoices, bills, payments, and refunds. They are auto-numbered using a unique `DOC-` prefix combined with a `uniqid()` value. The system supports the following statuses: `pending`, `paid`, `overdue`, `cancelled`.

- **Admin** can create, view, and mark documents as paid, with full filtering by type and status.
- **Receptionist** has a simplified view showing pending and paid invoices for the current day, with a mark-as-paid action.
- **Management** has a read-only financial overview showing total revenue, pending amounts, and overdue totals.

### 5.4.6 Doctor Referrals

When a doctor needs to refer a patient to another specialist, a referral record is created in the `referrals` table linking `from_doctor_id`, `to_doctor_id`, `patient_id`, and `appointment_id`. Referrals carry a status (`pending`, `accepted`, `declined`) and optional referral notes.

### 5.4.7 User Management (Admin)

The Admin can:
- Create new users of any role, with role-specific fields (specialty and department for doctors/nurses).
- Edit any user's profile information.
- Activate/deactivate accounts (`is_active` toggle).
- Unlock temporarily locked accounts.
- Reset a user's password, which sets a random secure password and activates the `force_password_change` flag, requiring the user to set a new password on next login.
- An admin cannot deactivate their own account (enforced at both the controller and view level).

### 5.4.8 Notifications

The system uses **Laravel's database notification driver**. Three notification classes are implemented:

| Notification | Triggered When | Recipients |
|---|---|---|
| `AppointmentReassigned` | Receptionist reassigns an appointment | Patient, Management |
| `AppointmentCancelledByDoctor` | Doctor cancels; patient rejects reassignment | Receptionist |
| `PatientArrivedNotification` | Receptionist checks in a patient | Doctor |

All notifications are stored in the `notifications` table and retrieved asynchronously via the `/notifications/unread-count` endpoint.

### 5.4.9 Activity Logging

Every significant system action is recorded by the `ActivityLog::record()` static helper, which captures the authenticated user, action name, human-readable description, the affected model (type and ID), old and new values where applicable, client IP address, and user agent. This provides a complete audit trail accessible to administrators.

---

## 5.5 Integration of External Services and APIs

The NovaCare system was designed to minimize external dependencies in order to reduce cost, improve privacy, and ensure the system remains functional in restricted network environments. The following external resources are integrated:

### 5.5.1 Bunny Fonts (Typography CDN)

Typography is loaded through **Bunny Fonts**, a privacy-friendly alternative to Google Fonts, integrated directly into the Vite build pipeline via the Laravel Vite plugin's `bunny()` helper. The **Inter** typeface is loaded at weights 400, 500, and 600.

```javascript
fonts: [ bunny('Instrument Sans', { weights: [400, 500, 600] }) ]
```

This approach embeds the font preload link into the compiled HTML automatically, avoiding any runtime API calls to Google's servers.

### 5.5.2 Alpine.js (CDN)

Alpine.js v3 is loaded from the jsDelivr CDN via a `<script defer>` tag in the master layout. It provides reactive behavior for UI components such as dropdown menus, modal dialogs, notification badges, and the appointment booking calendar — without the overhead of a full JavaScript framework.

```html
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
```

### 5.5.3 Vite Asset Pipeline

Vite handles all asset compilation, including:
- Bundling and minifying CSS (via the Tailwind CSS Vite plugin) and JavaScript.
- Generating content-hashed filenames for cache-busting in production.
- Hot Module Replacement (HMR) during development via `npm run dev`.
- Production builds via `npm run build` that output to `public/build/`.

### 5.5.4 No External Email or SMS Integration

The current implementation uses Laravel's database notification driver exclusively. All notifications are stored in the local database and displayed in-app. No third-party email service (Mailgun, SendGrid, etc.) or SMS gateway is integrated, keeping the system self-contained. This is by design for the project's current scope and could be extended in future iterations.

---

## 5.6 Security Measures

Security was treated as a first-class concern throughout development. The following mechanisms are implemented at multiple layers of the application.

### 5.6.1 Authentication Security

**Password Hashing** — All passwords are stored using the `bcrypt` algorithm via Laravel's `hashed` cast on the `password` field. Plaintext passwords are never stored or logged.

**Rate Limiting** — The login endpoint is protected by Laravel's `RateLimiter` facade, which limits requests to **5 attempts per IP address per 60-second window**. Exceeding this limit blocks all further attempts with a user-friendly error message.

**Account Lockout** — Independent of the IP-based rate limiter, the system tracks `failed_login_attempts` per user account. After **5 consecutive failed attempts**, the account is locked for **30 minutes** via the `locked_until` timestamp. Remaining attempts are communicated to the user on each failed login.

**Session Security** — On successful login, `$request->session()->regenerate()` is called to prevent session fixation attacks. On logout, the session is fully invalidated and the CSRF token is regenerated.

### 5.6.2 Authorization Security

**Role-Based Middleware** — The `RoleMiddleware` enforces that only users with the correct role can access any given route group, returning HTTP 403 for unauthorized access attempts:

```php
public function handle(Request $request, Closure $next, string ...$roles): Response
{
    if (!auth()->check()) return redirect()->route('login');
    if (!in_array(auth()->user()->role, $roles)) abort(403, 'Unauthorized access.');
    return $next($request);
}
```

**Account Status Middleware** — The `CheckAccountActive` middleware runs on every authenticated request, checking that the user's account is both active (`is_active = true`) and not locked (`locked_until` not in the future). If either condition fails, the user is immediately logged out and redirected to the login page with a clear message.

**Object-Level Authorization** — Controllers enforce ownership and business rules before any action. For example, a patient can only cancel their own appointments; a doctor can only create a medical record if the patient has a `checked_in` appointment with them specifically.

### 5.6.3 CSRF Protection

Laravel's built-in CSRF middleware validates every POST, PUT, PATCH, and DELETE request using a synchronizer token stored in the user's session. All Blade forms include the `@csrf` directive automatically.

### 5.6.4 SQL Injection Prevention

All database queries are executed through the **Eloquent ORM** or the **Laravel Query Builder**, both of which use PDO prepared statements with parameterized queries. No raw SQL strings with user input are constructed.

### 5.6.5 XSS Prevention

All dynamic content rendered in Blade templates is output using `{{ }}` double-brace syntax, which automatically HTML-encodes the value, preventing cross-site scripting attacks. Raw HTML is only rendered where explicitly required using `{!! !!}` and only for trusted content.

### 5.6.6 Mass Assignment Protection

All Eloquent models define an explicit `$fillable` array, preventing unintended fields from being set through bulk-assignment operations (e.g., from request inputs). Sensitive fields such as `role`, `is_active`, `locked_until`, and `failed_login_attempts` are not included in user-facing fillable arrays and can only be updated through dedicated controller logic.

### 5.6.7 Forced Password Change

When an administrator resets a user's password, the `force_password_change` flag is set to `true`. The `ForcePasswordChange` middleware intercepts every request from that user and redirects them to the password-change screen until they set a new password. This ensures temporary passwords cannot be used long-term.

### 5.6.8 Patient Booking Abuse Prevention

A patient who cancels **3 or more appointments within a 24-hour period** is automatically blocked from booking new appointments for **1 hour** via the `booking_blocked_until` timestamp. This is checked both on the booking page load and on the form submission.

### 5.6.9 Cache and Sensitive Data Headers

The master layout includes HTTP headers to prevent sensitive dashboard pages from being cached by the browser:

```html
<meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
```

---

## 5.7 Performance Optimization

### 5.7.1 Eager Loading

Eloquent's N+1 query problem is addressed throughout the application by using **eager loading** (`with()`) wherever related models are displayed in lists. For example, the appointment listing loads all associated models in a single set of queries:

```php
Appointment::with('patient', 'doctor.doctorProfile', 'service', 'cancelledBy')
    ->orderBy('appointment_date')
    ->paginate(20);
```

Nested eager loading (`doctor.doctorProfile`) pre-fetches the doctor's specialty and department in the same query chain.

### 5.7.2 Pagination

All list views use **Laravel's cursor and offset pagination** (`paginate()`) rather than loading entire result sets. Page sizes are tuned per context:
- Appointments (receptionist/admin): 20 per page
- Appointments (patient): 10 per page
- Financial documents: 15 per page

This ensures database queries remain fast regardless of total record counts.

### 5.7.3 Query Optimization

The Management Dashboard, which aggregates statistics across the entire dataset, uses:
- `DB::raw()` with `LPAD(MONTH(...), 2, "0")` for consistent monthly grouping in MySQL.
- `withCount()` for computing doctor appointment statistics in a single query.
- `distinct('patient_id')` to count unique patients without loading all records.
- Targeted `whereDate()` and `whereBetween()` scopes to reduce full-table scans.

### 5.7.4 Asset Optimization

Vite produces an optimized production build that includes:
- **CSS purging** — Tailwind CSS v4 automatically removes all unused utility classes from the final bundle, resulting in a minimal CSS file.
- **JavaScript bundling and minification** — All JS modules are bundled and minified into a single entry file.
- **Content-hash filenames** — Output files include a content hash (e.g., `app-a1b2c3d4.css`) enabling long-lived browser caching with automatic invalidation on changes.
- **Vite's manifest** — Laravel reads `public/build/manifest.json` to inject the correct versioned asset URLs via the `@vite` directive.

### 5.7.5 Database-Backed Sessions

Sessions are stored in the `sessions` database table rather than in flat files, enabling horizontal scalability and providing visibility into active user sessions. Each session record includes `user_id`, `ip_address`, `user_agent`, and `last_activity` timestamp.

### 5.7.6 Model Scopes

Eloquent local scopes are defined on the `Appointment` model for commonly filtered states (`pending`, `confirmed`, `completed`, `upcoming`), allowing query constraints to be reused cleanly across controllers without repeating `where()` clauses:

```php
public function scopeUpcoming($query) {
    return $query->whereIn('status', ['pending', 'confirmed'])
                 ->where('appointment_date', '>=', now()->toDateString());
}
```

---

*End of Chapter 5*
