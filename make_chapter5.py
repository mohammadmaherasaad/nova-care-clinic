from docx import Document
from docx.shared import Pt, RGBColor, Inches, Cm
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.oxml.ns import qn
from docx.oxml import OxmlElement
import copy

doc = Document()

# ── Page margins ──────────────────────────────────────────
section = doc.sections[0]
section.top_margin    = Cm(2.5)
section.bottom_margin = Cm(2.5)
section.left_margin   = Cm(3.0)
section.right_margin  = Cm(2.5)

# ── Default paragraph style ───────────────────────────────
style = doc.styles['Normal']
style.font.name = 'Times New Roman'
style.font.size = Pt(12)
para_fmt = style.paragraph_format
para_fmt.space_after  = Pt(6)
para_fmt.line_spacing = Pt(22)

# ── Helper: set font on a run ─────────────────────────────
def fmt(run, bold=False, italic=False, size=12, color=None, font='Times New Roman'):
    run.font.name  = font
    run.font.size  = Pt(size)
    run.bold       = bold
    run.italic     = italic
    if color:
        run.font.color.rgb = RGBColor(*color)

# ── Heading 1 ─────────────────────────────────────────────
def h1(text):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(18)
    p.paragraph_format.space_after  = Pt(10)
    r = p.add_run(text)
    fmt(r, bold=True, size=16, color=(31, 73, 125))
    p.alignment = WD_ALIGN_PARAGRAPH.LEFT
    # bottom border
    pPr = p._p.get_or_add_pPr()
    pBdr = OxmlElement('w:pBdr')
    bottom = OxmlElement('w:bottom')
    bottom.set(qn('w:val'), 'single')
    bottom.set(qn('w:sz'), '6')
    bottom.set(qn('w:space'), '1')
    bottom.set(qn('w:color'), '1F497D')
    pBdr.append(bottom)
    pPr.append(pBdr)
    return p

# ── Heading 2 ─────────────────────────────────────────────
def h2(text):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(14)
    p.paragraph_format.space_after  = Pt(6)
    r = p.add_run(text)
    fmt(r, bold=True, size=13, color=(31, 73, 125))
    return p

# ── Heading 3 ─────────────────────────────────────────────
def h3(text):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(10)
    p.paragraph_format.space_after  = Pt(4)
    r = p.add_run(text)
    fmt(r, bold=True, size=12, color=(68, 114, 196))
    return p

# ── Normal paragraph ──────────────────────────────────────
def body(text):
    p = doc.add_paragraph()
    p.paragraph_format.space_after  = Pt(8)
    p.paragraph_format.first_line_indent = Cm(0)
    r = p.add_run(text)
    fmt(r)
    return p

# ── Bullet ────────────────────────────────────────────────
def bullet(text, level=0):
    p = doc.add_paragraph(style='List Bullet')
    p.paragraph_format.left_indent   = Cm(0.75 + level * 0.5)
    p.paragraph_format.space_after   = Pt(4)
    r = p.add_run(text)
    fmt(r)
    return p

# ── Code block ────────────────────────────────────────────
def code(lines):
    for line in lines:
        p = doc.add_paragraph()
        p.paragraph_format.left_indent  = Cm(1)
        p.paragraph_format.space_after  = Pt(0)
        p.paragraph_format.space_before = Pt(0)
        # shaded background
        pPr = p._p.get_or_add_pPr()
        shd = OxmlElement('w:shd')
        shd.set(qn('w:val'),   'clear')
        shd.set(qn('w:color'), 'auto')
        shd.set(qn('w:fill'),  'F2F2F2')
        pPr.append(shd)
        r = p.add_run(line)
        r.font.name  = 'Courier New'
        r.font.size  = Pt(9)
        r.font.color.rgb = RGBColor(30, 30, 30)

# ── Table helper ─────────────────────────────────────────
def make_table(headers, rows):
    cols = len(headers)
    t = doc.add_table(rows=1+len(rows), cols=cols)
    t.style = 'Table Grid'
    t.alignment = WD_TABLE_ALIGNMENT.CENTER

    # header row
    hrow = t.rows[0]
    for i, h in enumerate(headers):
        cell = hrow.cells[i]
        cell.paragraphs[0].clear()
        run = cell.paragraphs[0].add_run(h)
        fmt(run, bold=True, size=11, color=(255,255,255))
        cell.paragraphs[0].alignment = WD_ALIGN_PARAGRAPH.CENTER
        tcPr = cell._tc.get_or_add_tcPr()
        shd  = OxmlElement('w:shd')
        shd.set(qn('w:val'),   'clear')
        shd.set(qn('w:color'), 'auto')
        shd.set(qn('w:fill'),  '1F497D')
        tcPr.append(shd)

    # data rows
    for ri, row in enumerate(rows):
        trow = t.rows[ri+1]
        fill = 'FFFFFF' if ri % 2 == 0 else 'EBF0F7'
        for ci, val in enumerate(row):
            cell = trow.cells[ci]
            cell.paragraphs[0].clear()
            run = cell.paragraphs[0].add_run(val)
            fmt(run, size=11)
            tcPr = cell._tc.get_or_add_tcPr()
            shd  = OxmlElement('w:shd')
            shd.set(qn('w:val'),   'clear')
            shd.set(qn('w:color'), 'auto')
            shd.set(qn('w:fill'),  fill)
            tcPr.append(shd)
    doc.add_paragraph()

# ═══════════════════════════════════════════════════════════
#   CHAPTER TITLE
# ═══════════════════════════════════════════════════════════
p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
p.paragraph_format.space_before = Pt(0)
p.paragraph_format.space_after  = Pt(20)
r = p.add_run('Chapter 5: System Implementation')
fmt(r, bold=True, size=18, color=(31, 73, 125))

doc.add_paragraph()

# ═══════════════════════════════════════════════════════════
#   5.1 Development Environment
# ═══════════════════════════════════════════════════════════
h1('5.1  Development Environment')
body('The NovaCare Clinic Management System was developed using a modern, full-stack web development environment. The following tools and technologies were used throughout the implementation phase.')

h2('5.1.1  Server-Side Technologies')
make_table(
    ['Component', 'Technology', 'Version'],
    [
        ['Programming Language', 'PHP', '8.3'],
        ['Web Framework', 'Laravel', '13.7'],
        ['Database Management System', 'MySQL', '8.0+'],
        ['Database Collation', 'utf8mb4_unicode_ci', '—'],
        ['Dependency Manager', 'Composer', '2.x'],
    ]
)
body('Laravel 13 was selected as the backend framework due to its expressive syntax, built-in security features, and robust ORM (Eloquent) that simplifies database interactions. PHP 8.3 provides strong typing, named arguments, and improved performance over previous versions.')

h2('5.1.2  Client-Side Technologies')
make_table(
    ['Component', 'Technology', 'Version'],
    [
        ['CSS Framework', 'Tailwind CSS', '4.3'],
        ['JavaScript Framework', 'Alpine.js', '3.x'],
        ['Build Tool', 'Vite', '8.0'],
        ['Package Manager', 'npm', '—'],
        ['Typography', 'Inter (via Bunny Fonts)', '—'],
    ]
)
body('Tailwind CSS v4 was integrated via the official @tailwindcss/vite plugin, enabling automatic class detection without requiring a separate configuration file. Alpine.js v3 was used for lightweight reactive UI components such as dropdowns, modals, and dynamic form interactions, loaded via CDN.')

h2('5.1.3  Testing Frameworks')
make_table(
    ['Component', 'Technology', 'Version'],
    [
        ['Unit & Feature Testing', 'PHPUnit', '12.5'],
        ['End-to-End Testing', 'Cypress', '13.17'],
        ['Test Mocking', 'Mockery', '1.6'],
        ['Fake Data Generation', 'FakerPHP', '1.23'],
    ]
)

h2('5.1.4  Development Tools')
body('The development workflow made use of the following tools:')
bullet('Laravel Pail — real-time log viewer for monitoring server-side events during development.')
bullet('Laravel Pint — an opinionated PHP code style fixer based on PHP-CS-Fixer.')
bullet('Concurrently — enables running multiple processes simultaneously (web server, queue listener, log viewer, and Vite dev server) via a single command.')
bullet('Git — version control throughout the development lifecycle.')
body('The project was developed on Windows 10 using a local environment with MySQL, and the Laravel development server launched via php artisan serve.')

# ═══════════════════════════════════════════════════════════
#   5.2 Database Implementation
# ═══════════════════════════════════════════════════════════
doc.add_page_break()
h1('5.2  Database Implementation')
body('The database schema for NovaCare was implemented using Laravel Migrations, which provide a version-controlled, code-based approach to defining and modifying database tables. The schema is hosted on a MySQL 8.0 database using utf8mb4_unicode_ci collation to support full Unicode character sets.')

h2('5.2.1  Database Schema Overview')
body('The database consists of 15 tables organized across three functional groups:')

h3('Core User Tables:')
bullet('users — Central user table for all six roles (patient, doctor, nurse, admin, management, receptionist)')
bullet('doctor_profiles — Doctor-specific attributes linked to users')
bullet('nurse_profiles — Nurse-specific attributes linked to users')
bullet('patient_profiles — Patient medical background linked to users')

h3('Clinical Operations Tables:')
bullet('appointments — Core scheduling entity')
bullet('medical_records — Clinical notes, diagnoses, and prescriptions')
bullet('medical_services — Available clinic services and pricing')
bullet('working_hours — Doctor/nurse availability schedules')
bullet('referrals — Doctor-to-doctor patient referrals')
bullet('financial_documents — Invoices, bills, payments, and refunds')

h3('System & Audit Tables:')
bullet('activity_logs — Full audit trail of user actions')
bullet('notifications — In-app notification storage')
bullet('sessions — Database-backed session management')
bullet('password_reset_tokens — Secure password reset flow')

h2('5.2.2  Key Table Structures')
body('The users table serves as the single-table inheritance root for all system users. The role is stored as an ENUM column with six possible values: patient, doctor, nurse, admin, management, and receptionist. Security-related columns include failed_login_attempts, locked_until, booking_blocked_until, and force_password_change, all of which drive the system\'s access control and security policies.')
body('The appointments table is the central entity linking patients, doctors, and services. It supports a lifecycle of six statuses: pending, confirmed, checked_in, completed, cancelled, pending_reassignment. It records who created and who cancelled each appointment, along with reasons, enabling full traceability.')
body('Medical records are stored with an is_preliminary flag that distinguishes two types: a preliminary nurse assessment (vital signs) and the full doctor record (diagnosis, prescription, treatment plan). Vital signs are stored as a JSON column.')
body('Financial documents represent invoices, bills, payments, and refunds. They are auto-numbered using a unique DOC- prefix and support four statuses: pending, paid, overdue, and cancelled.')

h2('5.2.3  Migration Strategy')
body('Database changes were managed incrementally through 26 migration files, enabling controlled schema evolution. Key migrations include:')
make_table(
    ['Migration', 'Purpose'],
    [
        ['0001_01_01_000000', 'Base users, sessions, and password_reset_tokens tables'],
        ['2026_05_11_114933', 'Doctor and nurse profile tables'],
        ['2026_05_11_114935', 'Appointments and medical records tables'],
        ['2026_05_11_114936', 'Financial documents and patient profiles'],
        ['2026_05_11_114937', 'Activity logs and referrals'],
        ['2026_05_12_000151', 'Added checked_in status to appointments'],
        ['2026_05_12_003328', 'Notifications table'],
        ['2026_05_14_000001', 'Booking block feature (booking_blocked_until)'],
        ['2026_05_18_002033', 'Preliminary flag on medical records (nurse assessments)'],
        ['2026_05_22_002344', 'Force password change flag'],
    ]
)

h2('5.2.4  Eloquent ORM and Relationships')
body('Laravel\'s Eloquent ORM was used to define all relationships between models. The User model supports role-specific profiles through hasOne relationships, and participates in appointments as either a patient or a doctor through separate hasMany relationships. The Appointment model distinguishes between a full medical record and a preliminary nurse assessment using a where() constraint on the is_preliminary flag.')

h2('5.2.5  Database Seeding')
body('The database includes seeders that populate demo accounts for all six roles, allowing the system to be demonstrated immediately after installation. All demo accounts use the password "password".')
make_table(
    ['Role', 'Email'],
    [
        ['Patient', 'patient@clinic.com'],
        ['Doctor', 'dr.omar@clinic.com'],
        ['Nurse', 'nurse.sara@clinic.com'],
        ['Admin', 'admin@clinic.com'],
        ['Management', 'management@clinic.com'],
        ['Receptionist', 'receptionist@clinic.com'],
    ]
)

# ═══════════════════════════════════════════════════════════
#   5.3 User Interface Implementation
# ═══════════════════════════════════════════════════════════
doc.add_page_break()
h1('5.3  User Interface Implementation')

h2('5.3.1  Frontend Architecture')
body('The NovaCare user interface is built on Laravel Blade, the framework\'s native templating engine, styled with Tailwind CSS v4 and enhanced with Alpine.js v3 for interactive components. The entire frontend asset pipeline is managed by Vite 8.0, which provides hot module replacement during development and optimized, cache-busted bundles for production.')

h2('5.3.2  Layout Structure')
body('A single master layout (resources/views/layouts/app.blade.php) provides the shell used by all authenticated pages. It features:')
bullet('Fixed sidebar (256 px) — displays the NovaCare logo, the authenticated user\'s avatar (or initials fallback), role badge, and role-specific navigation links.')
bullet('Main content area — scrollable region with a top navigation bar showing unread notification count and user actions.')
bullet('Role-based colour coding — each role is associated with a distinct colour: blue (Doctor), pink (Nurse), orange (Admin), purple (Management), teal (Receptionist), green (Patient).')
body('A separate guest layout wraps the public-facing pages: home, services listing, doctors listing, login, and registration.')

h2('5.3.3  Role-Based Views')
body('The view directory is organised by role, ensuring clear separation of each role\'s interface:')
make_table(
    ['Directory', 'Contents'],
    [
        ['layouts/', 'app.blade.php (authenticated shell), guest.blade.php (public shell)'],
        ['auth/', 'login.blade.php, register.blade.php'],
        ['patient/', 'Appointments booking & listing, doctors list, profile, medical records'],
        ['doctor/', 'Dashboard, appointment detail & management, patient records'],
        ['nurse/', 'Dashboard, patient list, vital-sign assessment form'],
        ['admin/', 'Dashboard, appointments management, user management, financial documents'],
        ['management/', 'Analytics dashboard, doctor performance, financial overview'],
        ['receptionist/', 'Dashboard, appointment booking & check-in, patient registration, invoices'],
        ['partials/', 'Shared components: sidebar nav, notification dropdown, alerts'],
    ]
)

h2('5.3.4  Key UI Features')
body('Notification System — A real-time unread notification badge appears in the top navigation bar. An AJAX endpoint (/notifications/unread-count) returns the current unread count without a page reload. Users can mark all notifications as read with a single click.')
body('Profile Photo Upload — All roles can upload a profile photo. Photos are stored in storage/app/public/avatars/ and served through the Laravel storage symlink. If no photo is set, the user\'s initials are displayed in a colour-coded circle matching their role.')
body('Interactive Booking Calendar — The patient appointment booking page uses Alpine.js to render a calendar that greys out unavailable days, highlights fully-booked time slots for the selected doctor, and indicates the patient\'s own existing appointments.')
body('Management Analytics Dashboard — The management dashboard includes multiple data visualisations: monthly appointment trends (bar chart), status distribution (pie chart), peak hours, patient gender and age demographics, and top-used services, all rendered with data passed directly from the controller.')

# ═══════════════════════════════════════════════════════════
#   5.4 Functionality Implementation
# ═══════════════════════════════════════════════════════════
doc.add_page_break()
h1('5.4  Functionality Implementation')

h2('5.4.1  Authentication and Registration')
body('Authentication is implemented using Laravel\'s built-in Auth facade with custom controllers. The login flow handles the following steps in sequence:')
bullet('Input validation — email is required; password is optional to support the force-change scenario.')
bullet('Rate limiter check — a maximum of 5 attempts per IP address per 60-second window using Laravel\'s RateLimiter facade.')
bullet('Account lock check — if locked_until is in the future, login is denied with the remaining lock duration shown to the user.')
bullet('Passwordless login — when an administrator resets a user\'s password, the force_password_change flag is set. The user may then log in with their email only and is immediately redirected to a mandatory password-change screen.')
bullet('Failed attempt tracking — after 5 consecutive failures the account is locked for 30 minutes.')
bullet('On success — session is regenerated to prevent session fixation, the failed-attempts counter is reset, and an activity log entry is created.')
body('After login, users are redirected to their role-specific dashboard via a central /dashboard route that performs a match() expression on the user\'s role value.')
body('Self-registration is available for patients only. Newly registered patients are created with role = patient and is_active = true.')

h2('5.4.2  Role-Based Access Control')
body('Access control is enforced through the RoleMiddleware, which is applied to every role-specific route group. The middleware reads the authenticated user\'s role column and returns HTTP 403 for any mismatch, preventing cross-role access at the routing layer independently of any view-level conditionals.')

h2('5.4.3  Appointment Management')
body('The appointment lifecycle is managed across multiple controllers depending on who performs the action:')
h3('Patient Booking')
body('The patient selects a doctor, views that doctor\'s working hours, and picks an available date and time slot. Double-booking is prevented by checking for existing confirmed appointments for the same doctor at the same date and time. The patient\'s own schedule is also checked to prevent booking two concurrent appointments. A patient who cancels 3 or more appointments within 24 hours is automatically blocked from booking for 1 hour.')
h3('Receptionist Booking')
body('Receptionists can book on behalf of any patient for any active doctor. They can check patients in (status → checked_in), which triggers an in-app notification to the responsible doctor. Cancelled appointments can be reassigned to another doctor of the same specialty; the new appointment starts in pending_reassignment status until the patient accepts or rejects it.')
h3('Doctor Management')
body('Doctors can view their upcoming appointments, mark them as completed, cancel with a reason, or refer the patient to another specialist.')
h3('Admin Management')
body('Administrators have full visibility across all appointments and can override, reschedule, cancel, or reassign any appointment regardless of its current state.')

h2('5.4.4  Medical Records')
body('Medical records use an is_preliminary flag to distinguish two types: a nurse assessment (vital signs recorded when the patient checks in) and a full doctor record (diagnosis, prescription, and treatment plan added after the consultation). Doctors can only create records when the patient has an active checked_in appointment with them specifically — this is enforced by a server-side query check before the record is saved.')
body('Vital signs (blood pressure, heart rate, temperature, weight) are stored as a structured JSON column and validated individually using Laravel\'s validation rules. For example, blood pressure must match the format 120/80. Patients can view their complete medical history from their profile panel.')

h2('5.4.5  Financial Management')
body('Financial documents represent invoices, bills, payments, and refunds. Each is auto-numbered using a unique DOC- prefix. The admin can create and manage all documents and filter by type and status. The receptionist has a simplified daily view for marking invoices as paid. The management role has a read-only overview showing total revenue, pending amounts, and overdue totals.')

h2('5.4.6  Doctor Referrals')
body('When a doctor refers a patient to another specialist, a record is created in the referrals table linking from_doctor_id, to_doctor_id, patient_id, and appointment_id. Referrals carry a status (pending, accepted, declined) and optional referral notes.')

h2('5.4.7  User Management (Admin)')
body('Administrators can create, edit, activate, deactivate, unlock, and reset the passwords of any system user. Role-specific fields (specialty and department) are shown only when creating or editing a doctor or nurse account. Administrators cannot deactivate their own account — this is enforced at both the controller and view levels. When an admin resets a password, the user must change it on their next login.')

h2('5.4.8  In-App Notifications')
make_table(
    ['Notification', 'Triggered When', 'Recipients'],
    [
        ['AppointmentReassigned', 'Receptionist reassigns an appointment', 'Patient, Management'],
        ['AppointmentCancelledByDoctor', 'Patient rejects a reassignment', 'Receptionist'],
        ['PatientArrivedNotification', 'Receptionist checks in a patient', 'Doctor'],
    ]
)
body('All notifications are stored in the notifications table using Laravel\'s database driver and retrieved asynchronously via the /notifications/unread-count endpoint, without requiring a page reload.')

h2('5.4.9  Activity Logging')
body('Every significant system action is recorded by the ActivityLog::record() static helper. Each log entry captures: the authenticated user, the action name, a human-readable description, the affected model type and ID, old and new field values where applicable, client IP address, and user agent string. This provides a complete audit trail for administrators.')

# ═══════════════════════════════════════════════════════════
#   5.5 External Services
# ═══════════════════════════════════════════════════════════
doc.add_page_break()
h1('5.5  Integration of External Services and APIs')
body('The NovaCare system was designed to minimise external dependencies in order to reduce cost, improve privacy, and ensure the system remains functional in restricted network environments. The following external resources are integrated:')

h2('5.5.1  Bunny Fonts (Typography)')
body('Typography is loaded through Bunny Fonts, a privacy-friendly alternative to Google Fonts, integrated directly into the Vite build pipeline via the Laravel Vite plugin\'s bunny() helper. The Inter typeface is loaded at weights 400, 500, and 600. This approach embeds the font preload link into the compiled HTML automatically during the build step.')

h2('5.5.2  Alpine.js (CDN)')
body('Alpine.js v3 is loaded from the jsDelivr CDN via a deferred script tag in the master layout. It provides reactive behaviour for UI components — dropdowns, modal dialogs, notification badges, and the appointment booking calendar — without the overhead of a full JavaScript framework such as Vue or React.')

h2('5.5.3  Vite Asset Pipeline')
body('Vite handles all asset compilation including bundling and minifying CSS and JavaScript, generating content-hashed filenames for browser cache-busting, and providing Hot Module Replacement during development. Production builds are executed via npm run build and output to the public/build/ directory.')

h2('5.5.4  No External Email or SMS Integration')
body('The current implementation uses Laravel\'s database notification driver exclusively. All notifications are stored in the local database and displayed in-app. No third-party email service (such as Mailgun or SendGrid) or SMS gateway is integrated, keeping the system entirely self-contained. This is intentional for the project\'s current scope and may be extended in future iterations.')

# ═══════════════════════════════════════════════════════════
#   5.6 Security Measures
# ═══════════════════════════════════════════════════════════
doc.add_page_break()
h1('5.6  Security Measures')
body('Security was treated as a first-class concern throughout development. The following mechanisms are implemented at multiple layers of the application.')

h2('5.6.1  Password Hashing')
body('All passwords are stored using the bcrypt algorithm via Laravel\'s hashed cast on the password field. Plaintext passwords are never stored, logged, or transmitted.')

h2('5.6.2  Rate Limiting')
body('The login endpoint is protected by Laravel\'s RateLimiter facade, which limits requests to 5 attempts per IP address per 60-second window. Exceeding this limit blocks all further attempts with a user-friendly error message, preventing automated credential stuffing attacks.')

h2('5.6.3  Account Lockout')
body('Independent of the IP-based rate limiter, the system tracks failed_login_attempts per user account. After 5 consecutive failed attempts, the account is locked for 30 minutes via the locked_until timestamp. The number of remaining attempts is communicated to the user on each failed login attempt.')

h2('5.6.4  Session Security')
body('On successful login, session regeneration is performed to prevent session fixation attacks. On logout, the session is fully invalidated and the CSRF token is regenerated. Sessions are stored in the database rather than files, providing visibility into active sessions and enabling future remote-logout functionality.')

h2('5.6.5  Role-Based Access Control (Middleware)')
body('The RoleMiddleware enforces that only users with the correct role can access any given route group, returning HTTP 403 for unauthorised access attempts. The CheckAccountActive middleware runs on every authenticated request and immediately logs out any user whose account has been deactivated or is currently locked, redirecting them to the login page.')

h2('5.6.6  CSRF Protection')
body('Laravel\'s built-in CSRF middleware validates every POST, PUT, PATCH, and DELETE request using a synchroniser token stored in the user\'s session. All Blade forms include the @csrf directive, which embeds the token as a hidden input field.')

h2('5.6.7  SQL Injection Prevention')
body('All database queries are executed through the Eloquent ORM or the Laravel Query Builder, both of which use PDO prepared statements with parameterised queries. No raw SQL strings containing user input are constructed anywhere in the codebase.')

h2('5.6.8  XSS Prevention')
body('All dynamic content rendered in Blade templates is output using the {{ }} double-brace syntax, which automatically HTML-encodes values, preventing cross-site scripting attacks. Raw HTML output using {!! !!} is used only for trusted, developer-controlled content.')

h2('5.6.9  Mass Assignment Protection')
body('All Eloquent models define an explicit $fillable array, preventing unintended fields from being set through bulk-assignment operations. Sensitive fields such as role, is_active, locked_until, failed_login_attempts, and force_password_change can only be updated through dedicated, controlled controller logic.')

h2('5.6.10  Forced Password Change')
body('When an administrator resets a user\'s password, the force_password_change flag is set to true. The ForcePasswordChange middleware intercepts every subsequent request from that user and redirects them to the mandatory password-change screen until a new password is set.')

h2('5.6.11  Booking Abuse Prevention')
body('A patient who cancels 3 or more appointments within a 24-hour period is automatically blocked from booking new appointments for 1 hour via the booking_blocked_until timestamp. This is enforced both on the booking page load and on the form submission.')

h2('5.6.12  Cache-Control Headers')
body('The master layout includes HTTP cache-control meta tags to prevent sensitive dashboard pages from being stored in the browser cache, protecting session data if the device is shared:')
code([
    '<meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate">',
    '<meta http-equiv="Pragma" content="no-cache">',
])
doc.add_paragraph()

# ═══════════════════════════════════════════════════════════
#   5.7 Performance Optimization
# ═══════════════════════════════════════════════════════════
doc.add_page_break()
h1('5.7  Performance Optimization')

h2('5.7.1  Eager Loading')
body('Eloquent\'s N+1 query problem is addressed throughout the application by using eager loading (with()) wherever related models are displayed in lists. For example, the appointment listing for the receptionist loads the patient, doctor profile, service, and cancelling user in a single set of queries, preventing one query per row:')
code([
    "Appointment::with('patient', 'doctor.doctorProfile', 'service', 'cancelledBy')",
    "    ->orderBy('appointment_date')",
    "    ->paginate(20);",
])
doc.add_paragraph()
body('Nested eager loading (doctor.doctorProfile) pre-fetches the doctor\'s specialty and department in the same query chain, avoiding additional database round-trips when displaying the appointment list.')

h2('5.7.2  Pagination')
body('All list views use Laravel\'s built-in pagination rather than loading entire result sets into memory. Page sizes are tuned per context: 20 records per page for receptionist and admin appointment views, 10 for patients, and 15 for financial documents. This ensures database queries remain fast and memory consumption remains constant regardless of total record counts.')

h2('5.7.3  Query Optimisation')
body('The Management Dashboard, which aggregates statistics across the entire dataset, employs several targeted optimisations:')
bullet('DB::raw() with LPAD(MONTH(...), 2, "0") for consistent monthly grouping in MySQL, avoiding PHP-level sorting.')
bullet('withCount() for computing appointment totals per doctor in a single query instead of looping.')
bullet('distinct(\'patient_id\') to count unique patients without fetching all appointment rows.')
bullet('whereDate() and whereBetween() scopes to leverage MySQL date indexes and reduce full-table scans.')

h2('5.7.4  Asset Optimisation')
body('Vite produces an optimised production build that includes:')
bullet('CSS purging — Tailwind CSS v4 automatically removes all unused utility classes from the final bundle, resulting in a minimal stylesheet.')
bullet('JavaScript bundling and minification — all JS modules are bundled and minified into a single entry file.')
bullet('Content-hash filenames — output files include a content hash enabling long-lived browser caching with automatic cache invalidation on any change.')
bullet('Vite manifest — Laravel reads public/build/manifest.json to inject the correct versioned asset URLs via the @vite directive.')

h2('5.7.5  Database-Backed Sessions')
body('Sessions are stored in the sessions database table rather than in flat files. This approach enables horizontal scalability, provides administrators with visibility into active user sessions, and each session record includes user_id, ip_address, user_agent, and last_activity for auditing purposes.')

h2('5.7.6  Eloquent Query Scopes')
body('Local query scopes are defined on the Appointment model for commonly filtered states (pending, confirmed, completed, upcoming). These allow query constraints to be reused cleanly across multiple controllers without duplicating where() clause logic, improving both maintainability and query consistency.')

# ── Save ──────────────────────────────────────────────────
out = r'C:\Users\USER\Desktop\laravel\clinic-system\Chapter5_System_Implementation.docx'
doc.save(out)
print(f'Saved: {out}')
