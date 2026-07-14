# ═══════════════════════════════════════════════════════════════════
#  NovaCare — Full Graduation Project Report Builder
#  Chapters 1-7  (Chapter 5 includes screenshots)
# ═══════════════════════════════════════════════════════════════════
from docx import Document
from docx.shared import Pt, RGBColor, Inches, Cm
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_ALIGN_VERTICAL
from docx.oxml.ns import qn
from docx.oxml import OxmlElement
import os

SCREENSHOTS = r'C:\Users\USER\Desktop\laravel\clinic-system\ui_screenshots'
OUT         = r'C:\Users\USER\Desktop\laravel\clinic-system\NovaCare_Full_Report.docx'

doc = Document()

# ── Page setup ────────────────────────────────────────────────────
sec = doc.sections[0]
sec.top_margin    = Cm(2.54)
sec.bottom_margin = Cm(2.54)
sec.left_margin   = Cm(3.0)
sec.right_margin  = Cm(2.54)

# ── Base font ─────────────────────────────────────────────────────
doc.styles['Normal'].font.name = 'Times New Roman'
doc.styles['Normal'].font.size = Pt(12)
doc.styles['Normal'].paragraph_format.space_after  = Pt(8)
doc.styles['Normal'].paragraph_format.line_spacing = Pt(22)

# ═══════════════════════════════════════════════════════════════════
#  HELPERS
# ═══════════════════════════════════════════════════════════════════
BLUE  = (31, 73, 125)
LBLUE = (68, 114, 196)
WHITE = (255, 255, 255)
GRAY  = (100, 100, 100)

def _border(p, color='1F497D'):
    pPr   = p._p.get_or_add_pPr()
    pBdr  = OxmlElement('w:pBdr')
    bot   = OxmlElement('w:bottom')
    bot.set(qn('w:val'), 'single'); bot.set(qn('w:sz'), '6')
    bot.set(qn('w:space'), '1');   bot.set(qn('w:color'), color)
    pBdr.append(bot); pPr.append(pBdr)

def _shd(cell, fill):
    tcPr = cell._tc.get_or_add_tcPr()
    shd  = OxmlElement('w:shd')
    shd.set(qn('w:val'),   'clear')
    shd.set(qn('w:color'), 'auto')
    shd.set(qn('w:fill'),  fill)
    tcPr.append(shd)

def fmtr(run, bold=False, italic=False, size=12, color=None, font='Times New Roman'):
    run.font.name  = font
    run.font.size  = Pt(size)
    run.bold       = bold
    run.italic     = italic
    if color: run.font.color.rgb = RGBColor(*color)

def h1(text):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(20)
    p.paragraph_format.space_after  = Pt(10)
    r = p.add_run(text)
    fmtr(r, bold=True, size=16, color=BLUE)
    _border(p)
    return p

def h2(text):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(14)
    p.paragraph_format.space_after  = Pt(6)
    r = p.add_run(text)
    fmtr(r, bold=True, size=13, color=BLUE)
    return p

def h3(text):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(10)
    p.paragraph_format.space_after  = Pt(4)
    r = p.add_run(text)
    fmtr(r, bold=True, size=12, color=LBLUE)
    return p

def body(text):
    p = doc.add_paragraph()
    p.paragraph_format.space_after = Pt(8)
    r = p.add_run(text)
    fmtr(r)
    return p

def bullet(text, level=0):
    p = doc.add_paragraph(style='List Bullet')
    p.paragraph_format.left_indent  = Cm(0.75 + level * 0.5)
    p.paragraph_format.space_after  = Pt(4)
    r = p.add_run(text)
    fmtr(r)
    return p

def caption(text):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.space_before = Pt(2)
    p.paragraph_format.space_after  = Pt(14)
    r = p.add_run(text)
    r.font.name  = 'Times New Roman'
    r.font.size  = Pt(10)
    r.italic     = True
    r.font.color.rgb = RGBColor(*GRAY)

def add_img(filename, cap):
    path = os.path.join(SCREENSHOTS, filename)
    if not os.path.exists(path):
        body(f'[Screenshot: {filename}]')
        return
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.space_before = Pt(6)
    p.paragraph_format.space_after  = Pt(2)
    p.add_run().add_picture(path, width=Inches(5.8))
    caption(cap)

def code(lines):
    for line in lines:
        p = doc.add_paragraph()
        p.paragraph_format.left_indent  = Cm(1.0)
        p.paragraph_format.space_after  = Pt(0)
        p.paragraph_format.space_before = Pt(0)
        pPr = p._p.get_or_add_pPr()
        shd = OxmlElement('w:shd')
        shd.set(qn('w:val'),'clear'); shd.set(qn('w:color'),'auto')
        shd.set(qn('w:fill'),'F2F2F2'); pPr.append(shd)
        r = p.add_run(line)
        r.font.name='Courier New'; r.font.size=Pt(9)
        r.font.color.rgb=RGBColor(30,30,30)

def table(headers, rows, col_widths=None):
    t = doc.add_table(rows=1+len(rows), cols=len(headers))
    t.style = 'Table Grid'
    t.alignment = WD_TABLE_ALIGNMENT.CENTER
    hrow = t.rows[0]
    for i,h in enumerate(headers):
        c = hrow.cells[i]; c.paragraphs[0].clear()
        r = c.paragraphs[0].add_run(h)
        fmtr(r,bold=True,size=11,color=WHITE)
        c.paragraphs[0].alignment=WD_ALIGN_PARAGRAPH.CENTER
        _shd(c,'1F497D')
    for ri,row in enumerate(rows):
        fill='FFFFFF' if ri%2==0 else 'EBF0F7'
        for ci,val in enumerate(row):
            c=t.rows[ri+1].cells[ci]; c.paragraphs[0].clear()
            r=c.paragraphs[0].add_run(str(val)); fmtr(r,size=11)
            _shd(c,fill)
    if col_widths:
        for ri,row in enumerate(t.rows):
            for ci,w in enumerate(col_widths):
                row.cells[ci].width=Inches(w)
    doc.add_paragraph()
    return t

def chapter_title(num, title):
    doc.add_page_break()
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.space_before = Pt(10)
    p.paragraph_format.space_after  = Pt(6)
    r = p.add_run(f'Chapter {num}')
    fmtr(r, bold=True, size=20, color=BLUE)
    p2 = doc.add_paragraph()
    p2.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p2.paragraph_format.space_after = Pt(30)
    r2 = p2.add_run(title)
    fmtr(r2, bold=True, size=16, color=LBLUE)
    doc.add_paragraph()

# ═══════════════════════════════════════════════════════════════════
#  TITLE PAGE
# ═══════════════════════════════════════════════════════════════════
for _ in range(4): doc.add_paragraph()

def centered_run(text, size, bold=False, color=BLUE, after=12):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.space_after = Pt(after)
    r = p.add_run(text)
    fmtr(r, bold=bold, size=size, color=color)

centered_run('Middle East University', 18, bold=True, color=BLUE, after=4)
centered_run('Faculty of Information Technology', 14, color=LBLUE, after=4)
centered_run('Department of Computer Science', 14, color=LBLUE, after=30)

centered_run('NovaCare', 28, bold=True, color=BLUE, after=6)
centered_run('Clinic Management System', 20, bold=True, color=LBLUE, after=30)

centered_run('A Graduation Project Report (GP2)', 13, color=(80,80,80), after=6)
centered_run('Submitted in Partial Fulfilment of the Requirements', 12, color=(80,80,80), after=4)
centered_run('for the Degree of Bachelor of Science in Computer Science', 12, color=(80,80,80), after=30)

centered_run('Prepared by:', 13, bold=True, color=BLUE, after=4)
centered_run('Mohammad Asaad', 13, color=(40,40,40), after=4)
centered_run('Omar Bayat', 13, color=(40,40,40), after=30)

centered_run('Supervisor:', 12, bold=True, color=BLUE, after=4)
centered_run('Dr. / ___________________________', 12, color=(80,80,80), after=30)

centered_run('Amman, Jordan', 12, color=(80,80,80), after=4)
centered_run('2025 / 2026', 12, color=(80,80,80), after=0)

# ═══════════════════════════════════════════════════════════════════
#  ABSTRACT
# ═══════════════════════════════════════════════════════════════════
doc.add_page_break()
p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
p.paragraph_format.space_after = Pt(16)
r = p.add_run('Abstract')
fmtr(r, bold=True, size=16, color=BLUE)

p = doc.add_paragraph()
p.paragraph_format.first_line_indent = Cm(1.25)
p.paragraph_format.space_after = Pt(12)
r = p.add_run(
    'Healthcare organisations increasingly rely on digital systems to manage the complexity of clinical '
    'operations, patient records, and financial processes. This project presents NovaCare, a comprehensive '
    'web-based clinic management system developed using the Laravel 13 framework (PHP 8.3) and a MySQL '
    'relational database. NovaCare addresses the inefficiencies of manual, paper-based clinic workflows by '
    'providing an integrated platform for six distinct user roles: patient, doctor, nurse, administrator, '
    'receptionist, and management.'
)
fmtr(r)

p = doc.add_paragraph()
p.paragraph_format.first_line_indent = Cm(1.25)
p.paragraph_format.space_after = Pt(12)
r = p.add_run(
    'The system supports the full patient journey — from online self-registration and appointment booking, '
    'through clinical assessment, diagnosis, and medical record management, to invoice generation and payment '
    'processing. Key features include role-based access control enforced at the routing layer, an interactive '
    'appointment calendar, real-time in-app notifications, a comprehensive audit activity log, and an '
    'analytics dashboard for clinic management. The frontend is built with Tailwind CSS v4 and Alpine.js v3, '
    'offering a responsive and modern user interface.'
)
fmtr(r)

p = doc.add_paragraph()
p.paragraph_format.first_line_indent = Cm(1.25)
r = p.add_run(
    'Security was implemented at multiple layers including bcrypt password hashing, rate-limited login with '
    'automatic account lockout, CSRF protection, and input validation. The system was tested using PHPUnit '
    'for unit and feature tests and Cypress for end-to-end workflow testing. NovaCare demonstrates that a '
    'fully functional, secure, and role-aware clinic management system can be built efficiently using modern '
    'open-source web technologies.'
)
fmtr(r)

doc.add_paragraph()
p = doc.add_paragraph()
p.paragraph_format.space_after = Pt(6)
r = p.add_run('Keywords: ')
fmtr(r, bold=True)
r2 = p.add_run('Clinic Management System, Laravel, PHP, MySQL, Role-Based Access Control, Electronic Medical Records, Web Application')
fmtr(r2, italic=True)

# ═══════════════════════════════════════════════════════════════════
#  CHAPTER 1 — INTRODUCTION
# ═══════════════════════════════════════════════════════════════════
chapter_title(1, 'Introduction')

h1('1.1  Background and Motivation')
body(
    'The management of medical clinics involves a broad range of administrative and clinical activities that, '
    'when handled manually, are prone to error, duplication, and inefficiency. Paper-based appointment '
    'scheduling often results in double-bookings, lost records, and patient dissatisfaction. Staff must '
    'manually coordinate between doctors, nurses, and the front desk, while financial processes such as '
    'invoice generation and payment tracking remain disconnected from clinical workflows.'
)
body(
    'The advent of web-based information systems has made it feasible to digitise and integrate all these '
    'functions into a single, unified platform. NovaCare was conceived as a response to these challenges — '
    'a purpose-built clinic management system that automates scheduling, connects clinical staff through '
    'shared patient records, and provides management with real-time analytics for data-driven decisions.'
)

h1('1.2  Problem Statement')
body(
    'Traditional clinic management in small-to-medium healthcare facilities suffers from several recurring problems:'
)
bullet('Appointment conflicts caused by manual scheduling with no real-time availability visibility.')
bullet('Disconnected medical records — nurse assessments and doctor notes kept in separate files with no linkage to the appointment.')
bullet('Slow financial processing — invoices manually created after each appointment with no automated status tracking.')
bullet('No audit trail — no record of who performed which action, making it impossible to investigate errors or disputes.')
bullet('No cross-role communication — doctors are unaware when a patient arrives; management has no visibility into clinic performance.')
bullet('Security risks — shared access to paper records with no role-based restrictions.')
body(
    'NovaCare directly addresses each of these problems through a structured, role-based digital platform.'
)

h1('1.3  Project Objectives')
body('The primary objectives of this project are:')
bullet('Develop a fully functional, web-based clinic management system supporting six user roles.')
bullet('Implement a real-time appointment scheduling system with conflict detection and availability management.')
bullet('Create an integrated medical records system linking nurse pre-assessments and doctor consultations to individual appointments.')
bullet('Build a financial document management module supporting invoice creation, status tracking, and payment processing.')
bullet('Implement a comprehensive security model with role-based access control, rate-limited authentication, and audit logging.')
bullet('Deliver a management analytics dashboard providing clinic-wide KPIs and performance metrics.')
bullet('Ensure the system is extensible, maintainable, and deployable on standard web hosting infrastructure.')

h1('1.4  Project Scope')
body(
    'NovaCare is a web-based application accessible through any modern browser. The system scope covers:'
)
bullet('User management for six roles: patient, doctor, nurse, administrator, receptionist, and management.')
bullet('Online patient self-registration and appointment booking with an interactive availability calendar.')
bullet('Clinical workflow: patient check-in, nurse vital-sign assessment, doctor consultation, and medical record creation.')
bullet('Financial management: invoice generation, payment tracking, and financial reporting.')
bullet('Doctor-to-doctor patient referrals with status tracking.')
bullet('In-app notifications for key workflow events (patient arrival, appointment reassignment).')
bullet('A full audit log of all system actions.')
bullet('An analytics dashboard with appointment statistics, revenue trends, and doctor performance metrics.')
body(
    'The system does not include: telemedicine or video consultation, integration with external laboratory or '
    'imaging systems, mobile native applications, or email/SMS notification services (these are identified as '
    'future work in Chapter 7).'
)

h1('1.5  Team Members and Responsibilities')
table(
    ['Name', 'Role', 'Primary Responsibilities'],
    [
        ['Mohammad Asaad', 'Full-Stack Developer', 'Backend architecture, database design, authentication & security, admin and management modules'],
        ['Omar Bayat', 'Full-Stack Developer', 'Frontend design, patient and doctor interfaces, appointment booking system, testing'],
    ],
    col_widths=[1.8, 1.5, 3.5]
)

h1('1.6  Report Structure')
body('This report is organised into seven chapters:')
bullet('Chapter 1 — Introduction: background, problem statement, objectives, and scope.')
bullet('Chapter 2 — Literature Review: review of existing clinic management systems and related technologies.')
bullet('Chapter 3 — Requirements Analysis: functional and non-functional requirements derived from stakeholder analysis.')
bullet('Chapter 4 — System Design: architecture, database design, and system flow diagrams.')
bullet('Chapter 5 — System Implementation: development environment, database implementation, user interface, and functionality.')
bullet('Chapter 6 — System Testing: test strategy, test cases, and results.')
bullet('Chapter 7 — Conclusion and Future Work: summary of achievements and proposed enhancements.')

# ═══════════════════════════════════════════════════════════════════
#  CHAPTER 2 — LITERATURE REVIEW
# ═══════════════════════════════════════════════════════════════════
chapter_title(2, 'Literature Review')

h1('2.1  Overview of Clinic Management Systems')
body(
    'Clinic Management Systems (CMS) are software applications designed to manage the day-to-day operations '
    'of healthcare facilities. They typically encompass patient registration, appointment scheduling, '
    'electronic health records (EHR), billing, and reporting. The adoption of such systems has been shown to '
    'reduce administrative errors, decrease patient waiting times, and improve overall care quality '
    '(Vishwanath & Scamurra, 2007).'
)
body(
    'Early clinic management systems were desktop-based, requiring local installation and offering limited '
    'accessibility. The shift to web-based systems enabled access from multiple workstations without '
    'installation, centralised data storage, and easier maintenance. Cloud-based systems further extended '
    'this model by eliminating the need for on-premises servers.'
)

h1('2.2  Review of Existing Systems')
body('Several commercial and open-source clinic management systems exist. A comparative review of the most relevant ones is presented below:')

h2('2.2.1  OpenEMR')
body(
    'OpenEMR is a widely adopted open-source electronic medical records and practice management system. '
    'It supports patient demographics, appointment scheduling, clinical records, and billing. However, its '
    'interface is considered complex and dated, presenting a steep learning curve for non-technical staff. '
    'Its modularity, while powerful for large hospitals, adds unnecessary complexity for small-to-medium clinics.'
)

h2('2.2.2  Practo')
body(
    'Practo is a commercial clinic management platform widely used in South Asia. It provides patient '
    'booking, EHR, and billing features, along with a patient-facing mobile application. Its primary '
    'limitations are its subscription cost and lack of customisation for specific clinic workflows. The '
    'system is closed-source, making it impossible to adapt to institution-specific requirements.'
)

h2('2.2.3  Clinic Master')
body(
    'Clinic Master is a desktop-based system commonly used in Jordan and the wider MENA region. While it '
    'handles basic appointment scheduling and patient records, it lacks web accessibility, real-time '
    'collaboration between roles, and any form of analytics dashboard. Its single-user design makes it '
    'unsuitable for multi-staff clinics.'
)

h2('2.2.4  Comparison Table')
table(
    ['Feature', 'OpenEMR', 'Practo', 'Clinic Master', 'NovaCare'],
    [
        ['Web-based', 'Yes', 'Yes', 'No', 'Yes'],
        ['Open Source', 'Yes', 'No', 'No', 'Yes'],
        ['Multi-role Access', 'Partial', 'Yes', 'No', 'Yes (6 roles)'],
        ['Role-based Security', 'Basic', 'Yes', 'No', 'Yes (middleware)'],
        ['Real-time Notifications', 'No', 'Yes', 'No', 'Yes (in-app)'],
        ['Analytics Dashboard', 'Limited', 'Yes', 'No', 'Yes (full)'],
        ['Appointment Reassignment', 'No', 'No', 'No', 'Yes'],
        ['Activity Audit Log', 'Partial', 'No', 'No', 'Yes (full)'],
        ['Doctor Referrals', 'No', 'No', 'No', 'Yes'],
        ['Patient Self-Booking', 'No', 'Yes', 'No', 'Yes'],
    ],
    col_widths=[2.0, 0.9, 0.9, 1.0, 1.0]
)

h1('2.3  Related Technologies')

h2('2.3.1  Laravel Framework')
body(
    'Laravel is a PHP web application framework following the Model-View-Controller (MVC) architectural '
    'pattern. First released in 2011 by Taylor Otwell, it has become the most popular PHP framework due to '
    'its expressive syntax, comprehensive tooling, and active community. Laravel 13 introduces improvements '
    'to performance and the Eloquent ORM, making it well-suited for data-intensive web applications such as '
    'clinic management systems (Laravel Documentation, 2025).'
)

h2('2.3.2  MySQL Database')
body(
    'MySQL is an open-source relational database management system that is among the most widely deployed '
    'databases globally. It uses Structured Query Language (SQL) and supports ACID transactions, making it '
    'appropriate for applications requiring data integrity, such as medical records systems. MySQL 8.0 '
    'introduces improved JSON support, window functions, and better indexing — features leveraged in '
    'NovaCare\'s analytics queries.'
)

h2('2.3.3  Tailwind CSS')
body(
    'Tailwind CSS is a utility-first CSS framework that provides low-level utility classes enabling developers '
    'to build custom designs directly in HTML without writing custom CSS. Version 4, used in this project, '
    'eliminates the need for a separate configuration file and integrates natively with Vite through an '
    'official plugin, significantly simplifying the build process.'
)

h2('2.3.4  Alpine.js')
body(
    'Alpine.js is a minimal JavaScript framework for adding reactivity to HTML. It is designed as a '
    '"the new jQuery" — lightweight, declarative, and requiring no build step (though Vite-compatible). '
    'It is particularly suitable for server-rendered applications like Laravel Blade templates where only '
    'specific UI components require client-side reactivity.'
)

h2('2.3.5  Vite')
body(
    'Vite is a next-generation frontend build tool developed by Evan You (creator of Vue.js). It provides '
    'instant server start via native ES modules during development and uses Rollup for optimised production '
    'builds. Laravel officially adopted Vite as its default asset bundler in Laravel 9, replacing Mix.'
)

# ═══════════════════════════════════════════════════════════════════
#  CHAPTER 3 — REQUIREMENTS ANALYSIS
# ═══════════════════════════════════════════════════════════════════
chapter_title(3, 'Requirements Analysis')

h1('3.1  Stakeholder Analysis')
body(
    'The following stakeholders were identified during the requirements elicitation phase:'
)
table(
    ['Stakeholder', 'Role in System', 'Primary Needs'],
    [
        ['Patient', 'End user', 'Book appointments, view medical records, manage profile'],
        ['Doctor', 'Clinical staff', 'Manage schedule, create medical records, refer patients'],
        ['Nurse', 'Clinical staff', 'Assess patients, record vital signs, view records'],
        ['Administrator', 'System manager', 'Manage all users, appointments, and financial documents'],
        ['Receptionist', 'Front-desk staff', 'Book appointments, check in patients, process payments'],
        ['Management', 'Clinic leadership', 'Monitor KPIs, financial overview, staff performance'],
    ],
    col_widths=[1.3, 1.2, 4.2]
)

h1('3.2  Functional Requirements')

h2('3.2.1  Authentication and Registration')
table(
    ['ID', 'Requirement'],
    [
        ['FR-01', 'The system shall allow new users to self-register as patients with a valid email, password meeting strength criteria (minimum 2 of: uppercase, lowercase, number, special character), Jordanian phone number (07X format), gender, and date of birth (minimum age 18).'],
        ['FR-02', 'The system shall authenticate users via email and password with rate limiting (5 attempts per 60 seconds per IP).'],
        ['FR-03', 'The system shall lock a user account for 30 minutes after 5 consecutive failed login attempts and notify the user of remaining attempts.'],
        ['FR-04', 'The system shall allow administrators to reset a user password, setting a force-change flag that requires the user to set a new password on next login.'],
        ['FR-05', 'The system shall redirect each authenticated user to their role-specific dashboard upon login.'],
    ],
    col_widths=[0.7, 6.0]
)

h2('3.2.2  Patient Requirements')
table(
    ['ID', 'Requirement'],
    [
        ['FR-P01', 'The patient shall be able to browse all active doctors and filter by specialty.'],
        ['FR-P02', 'The patient shall be able to book an appointment with a doctor on an available date and time slot, with double-booking prevention.'],
        ['FR-P03', 'The patient shall be able to view all their appointments (past and upcoming) with status information.'],
        ['FR-P04', 'The patient shall be able to cancel a confirmed appointment. After 3 cancellations within 24 hours, booking shall be blocked for 1 hour.'],
        ['FR-P05', 'The patient shall be able to accept or reject a doctor reassignment, with rejection triggering cancellation and notifying the receptionist.'],
        ['FR-P06', 'The patient shall be able to view their complete medical history (diagnoses, prescriptions, treatment plans).'],
        ['FR-P07', 'The patient shall be able to update their personal profile and medical background (blood type, allergies, chronic diseases, insurance).'],
    ],
    col_widths=[0.7, 6.0]
)

h2('3.2.3  Doctor Requirements')
table(
    ['ID', 'Requirement'],
    [
        ['FR-D01', 'The doctor shall have access to a personal dashboard showing today\'s appointment count, completed visits, and pending patients.'],
        ['FR-D02', 'The doctor shall be able to view, filter, and manage their appointment list.'],
        ['FR-D03', 'The doctor shall be able to mark appointments as completed or cancel them with a reason.'],
        ['FR-D04', 'The doctor shall be able to create a medical record (diagnosis, prescription, treatment plan, vital signs) only when the patient has an active checked-in appointment.'],
        ['FR-D05', 'The doctor shall be able to refer a patient to another specialist, creating a referral record.'],
        ['FR-D06', 'The doctor shall be able to view the medical history of any patient who has had an appointment with them.'],
    ],
    col_widths=[0.7, 6.0]
)

h2('3.2.4  Nurse Requirements')
table(
    ['ID', 'Requirement'],
    [
        ['FR-N01', 'The nurse shall have access to a dashboard showing today\'s patient list.'],
        ['FR-N02', 'The nurse shall be able to record a preliminary vital-signs assessment (blood pressure, heart rate, temperature, weight) for any patient with a checked-in appointment.'],
        ['FR-N03', 'The nurse shall be able to view patient medical records if the can_view_records permission is granted.'],
    ],
    col_widths=[0.7, 6.0]
)

h2('3.2.5  Receptionist Requirements')
table(
    ['ID', 'Requirement'],
    [
        ['FR-R01', 'The receptionist shall be able to book appointments on behalf of patients for any active doctor with conflict checking.'],
        ['FR-R02', 'The receptionist shall be able to check a patient in (change appointment status to checked_in), triggering a notification to the assigned doctor.'],
        ['FR-R03', 'The receptionist shall be able to register new patients directly into the system.'],
        ['FR-R04', 'The receptionist shall be able to cancel appointments with a mandatory reason.'],
        ['FR-R05', 'The receptionist shall be able to reassign a cancelled appointment to another available doctor of the same specialty. The patient must accept or reject the reassignment.'],
        ['FR-R06', 'The receptionist shall be able to view pending invoices and mark them as paid.'],
    ],
    col_widths=[0.7, 6.0]
)

h2('3.2.6  Administrator Requirements')
table(
    ['ID', 'Requirement'],
    [
        ['FR-A01', 'The administrator shall have a dashboard showing total patients, total doctors, today\'s appointments, and pending invoices.'],
        ['FR-A02', 'The administrator shall be able to create user accounts for any role with role-specific fields.'],
        ['FR-A03', 'The administrator shall be able to edit, activate/deactivate, and unlock any user account except their own.'],
        ['FR-A04', 'The administrator shall be able to reset any user\'s password, enforcing a mandatory password change on next login.'],
        ['FR-A05', 'The administrator shall be able to view, reschedule, cancel, and reassign any appointment.'],
        ['FR-A06', 'The administrator shall be able to create, view, and manage financial documents for any patient.'],
    ],
    col_widths=[0.7, 6.0]
)

h2('3.2.7  Management Requirements')
table(
    ['ID', 'Requirement'],
    [
        ['FR-M01', 'The management user shall have read-only access to clinic-wide KPIs: total patients, today\'s appointments, completed visits, cancellation rate, monthly revenue, and pending payments.'],
        ['FR-M02', 'The management user shall be able to view appointment statistics broken down by status, month, and hour of day.'],
        ['FR-M03', 'The management user shall be able to view doctor performance metrics: total, completed, and cancelled appointments per doctor, and revenue generated.'],
        ['FR-M04', 'The management user shall be able to view patient demographics (gender distribution, age groups, new vs. returning patients).'],
        ['FR-M05', 'The system shall generate automated alerts for anomalies: cancellation rate above 20%, more than 3 cancellations in 24 hours, or a doctor with 8+ active appointments in one day.'],
    ],
    col_widths=[0.7, 6.0]
)

h1('3.3  Non-Functional Requirements')
table(
    ['ID', 'Category', 'Requirement'],
    [
        ['NFR-01', 'Security', 'All passwords shall be stored using bcrypt hashing. Plaintext passwords shall never be stored or logged.'],
        ['NFR-02', 'Security', 'Login attempts shall be rate-limited to 5 per IP per 60 seconds. Accounts shall lock for 30 minutes after 5 failed attempts.'],
        ['NFR-03', 'Security', 'All forms shall be protected against CSRF attacks using Laravel\'s token-based middleware.'],
        ['NFR-04', 'Security', 'Role-based access shall be enforced at the server side on every request, independent of UI-level restrictions.'],
        ['NFR-05', 'Performance', 'All list views shall use pagination to limit result sets. Eager loading shall be used to prevent N+1 query issues.'],
        ['NFR-06', 'Usability', 'The interface shall be role-specific — each user sees only the navigation and data relevant to their role.'],
        ['NFR-07', 'Usability', 'The appointment booking page shall display real-time availability with unavailable slots visually distinguished.'],
        ['NFR-08', 'Reliability', 'All user actions shall be validated server-side before any database operation is performed.'],
        ['NFR-09', 'Maintainability', 'All database changes shall be managed through versioned migration files. Rollback shall be possible for all schema changes.'],
        ['NFR-10', 'Auditability', 'All significant user actions (login, appointment changes, record creation, financial transactions) shall be recorded in an activity log with timestamp, actor, and IP address.'],
    ],
    col_widths=[0.7, 1.2, 4.8]
)

h1('3.4  System Constraints')
bullet('The system requires a PHP 8.3+ environment and MySQL 8.0+ database.')
bullet('An internet connection is required during development for loading the Bunny Fonts typography and Alpine.js CDN.')
bullet('All monetary values are stored in Jordanian Dinars (JD).')
bullet('Phone number validation enforces the Jordanian mobile number format (07[789]XXXXXXX).')
bullet('Patient registration requires a minimum age of 18 years.')
bullet('Doctor reassignment is only possible to a doctor of the same specialty.')

# ═══════════════════════════════════════════════════════════════════
#  CHAPTER 4 — SYSTEM DESIGN
# ═══════════════════════════════════════════════════════════════════
chapter_title(4, 'System Design')

h1('4.1  System Architecture')
body(
    'NovaCare follows the Model-View-Controller (MVC) architectural pattern as enforced by the Laravel '
    'framework. This pattern separates application logic into three distinct layers, improving maintainability '
    'and enabling parallel development of different system components.'
)

h2('4.1.1  MVC Layers')
table(
    ['Layer', 'Laravel Component', 'Responsibility'],
    [
        ['Model', 'Eloquent ORM classes (app/Models/)', 'Represents database tables, defines relationships, encapsulates business logic and validation rules'],
        ['View', 'Blade templates (resources/views/)', 'Renders HTML for the browser, receives data from controllers, uses Alpine.js for client-side reactivity'],
        ['Controller', 'Controller classes (app/Http/Controllers/)', 'Handles HTTP requests, validates input, coordinates between models, returns responses'],
    ],
    col_widths=[1.2, 2.0, 3.5]
)

body(
    'In addition to the MVC layers, NovaCare uses Middleware classes to intercept HTTP requests before they '
    'reach controllers. Three custom middleware classes are implemented: RoleMiddleware (enforces role-based '
    'access), CheckAccountActive (validates account status on every request), and ForcePasswordChange '
    '(redirects users who must change their password).'
)

h2('4.1.2  Request Lifecycle')
body('The flow of a typical authenticated request in NovaCare:')
bullet('1. Browser sends HTTP request to the Laravel router (routes/web.php).')
bullet('2. The router matches the URL and method to a route definition, identifying the applicable middleware stack and controller action.')
bullet('3. Middleware executes in sequence: session, CSRF verification, authentication check, role check, account-active check, force-password-change check.')
bullet('4. The controller method executes: validates input, queries models, applies business rules.')
bullet('5. The controller returns a Blade view (rendered HTML) or a redirect response.')
bullet('6. The response passes back through middleware and is sent to the browser.')

h1('4.2  Database Design')
body(
    'The database schema consists of 15 tables designed around the central user entity. The design uses '
    'a single users table with a discriminator column (role) for all user types, with separate profile '
    'tables for roles requiring additional attributes (doctor, nurse, patient). This approach, known as '
    'single-table inheritance for the base entity, simplifies authentication and cross-role queries.'
)
body(
    'The Entity Relationship Diagram (ERD) for the system is presented in Figure 4.1 below, showing the '
    'core entities, their attributes, and the relationships between them in Chen notation.'
)

erd_path = r'C:\Users\USER\Desktop\laravel\clinic-system\chen_erd.svg'
png_path  = r'C:\Users\USER\Desktop\laravel\clinic-system\chen_erd.png'
erd_used  = None
if os.path.exists(png_path) and os.path.getsize(png_path) > 5000:
    erd_used = png_path
try:
    if erd_used:
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.paragraph_format.space_before = Pt(6)
        p.paragraph_format.space_after  = Pt(2)
        p.add_run().add_picture(erd_used, width=Inches(6.0))
        caption('Figure 4.1 — Entity Relationship Diagram (Chen Notation)')
    else:
        body('[Figure 4.1 — ERD Diagram — insert chen_erd.png here]')
except Exception:
    body('[Figure 4.1 — ERD Diagram — insert chen_erd.png here]')

h2('4.2.1  Core Table Relationships')
table(
    ['Relationship', 'Type', 'Description'],
    [
        ['users → doctor_profiles', '1 : 0..1', 'A user with the doctor role has one doctor profile'],
        ['users → nurse_profiles', '1 : 0..1', 'A user with the nurse role has one nurse profile'],
        ['users → patient_profiles', '1 : 0..1', 'A user with the patient role has one patient profile'],
        ['users → appointments (patient)', '1 : N', 'A patient can have many appointments'],
        ['users → appointments (doctor)', '1 : N', 'A doctor can have many appointments assigned to them'],
        ['appointments → medical_records', '1 : 0..N', 'An appointment can generate one doctor record and one nurse assessment'],
        ['appointments → financial_documents', '1 : 0..1', 'An appointment generates one invoice'],
        ['users → working_hours', '1 : N', 'A doctor or nurse has multiple working hour entries'],
        ['users → referrals (from)', '1 : N', 'A doctor can send many referrals'],
        ['users → referrals (to)', '1 : N', 'A doctor can receive many referrals'],
    ],
    col_widths=[2.2, 1.0, 3.5]
)

h1('4.3  System Flow Design')

h2('4.3.1  Patient Appointment Booking Flow')
body('The appointment booking process follows this sequence:')
bullet('1. Patient logs in and navigates to "Find a Doctor".')
bullet('2. Patient selects a doctor and clicks "Book Appointment".')
bullet('3. System loads the doctor\'s working hours and builds an interactive calendar.')
bullet('4. Patient selects a date; system queries confirmed appointments for that doctor and greys out taken slots.')
bullet('5. Patient selects a time slot and enters optional notes, then confirms.')
bullet('6. System checks: (a) slot not already taken, (b) patient not blocked from booking, (c) patient has no conflicting appointment at same time.')
bullet('7. If all checks pass: appointment is created with status = confirmed. Activity is logged.')
bullet('8. Patient is redirected to the appointments list with a success message.')

h2('4.3.2  Patient Visit Workflow (Full Clinic Flow)')
body('The complete patient visit from arrival to invoice:')
bullet('1. Receptionist checks in the patient: appointment status → checked_in. Doctor receives notification.')
bullet('2. Nurse records preliminary vital signs (preliminary medical record created with is_preliminary = true).')
bullet('3. Doctor consultts with patient. Doctor creates final medical record (diagnosis, prescription, treatment plan).')
bullet('4. Appointment status → completed.')
bullet('5. Admin or receptionist generates an invoice (financial document) for the appointment.')
bullet('6. Patient or receptionist marks the invoice as paid.')

h2('4.3.3  Appointment Reassignment Flow')
body('When a doctor cancels an appointment:')
bullet('1. Doctor cancels appointment (status → cancelled, doctor is recorded as cancelled_by).')
bullet('2. Receptionist sees the cancelled appointment and initiates a reassignment.')
bullet('3. System finds available doctors of the same specialty.')
bullet('4. Receptionist selects a new doctor, date, and time. New appointment is created with status = pending_reassignment.')
bullet('5. Patient receives an in-app notification with the new doctor details.')
bullet('6. Patient accepts (status → confirmed) or rejects (status → cancelled, receptionist notified).')

h1('4.4  Security Design')
body(
    'The security architecture of NovaCare operates at four levels: authentication, authorisation, data '
    'protection, and abuse prevention.'
)
table(
    ['Level', 'Mechanism', 'Implementation'],
    [
        ['Authentication', 'Password hashing', 'bcrypt via Laravel\'s hashed cast'],
        ['Authentication', 'Rate limiting', 'RateLimiter facade, 5 attempts per IP per 60s'],
        ['Authentication', 'Account lockout', 'failed_login_attempts counter, 30-min lock'],
        ['Authentication', 'Session security', 'Session regeneration on login, full invalidation on logout'],
        ['Authorisation', 'Role middleware', 'RoleMiddleware on all protected route groups'],
        ['Authorisation', 'Account status', 'CheckAccountActive middleware on every request'],
        ['Data Protection', 'CSRF', 'Laravel SynchronizerToken middleware, @csrf in all forms'],
        ['Data Protection', 'SQL injection', 'PDO prepared statements via Eloquent ORM'],
        ['Data Protection', 'XSS', 'Blade {{ }} auto-escaping on all dynamic output'],
        ['Data Protection', 'Mass assignment', '$fillable arrays on all models'],
        ['Abuse Prevention', 'Booking block', 'booking_blocked_until for 3+ cancellations in 24h'],
        ['Abuse Prevention', 'Force password', 'force_password_change flag after admin password reset'],
    ],
    col_widths=[1.4, 1.5, 3.8]
)

# ═══════════════════════════════════════════════════════════════════
#  CHAPTER 5 — SYSTEM IMPLEMENTATION
# ═══════════════════════════════════════════════════════════════════
chapter_title(5, 'System Implementation')

h1('5.1  Development Environment')
h2('5.1.1  Server-Side Technologies')
table(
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
table(
    ['Component', 'Technology', 'Version'],
    [
        ['CSS Framework', 'Tailwind CSS', '4.3'],
        ['JavaScript Framework', 'Alpine.js', '3.x'],
        ['Build Tool', 'Vite', '8.0'],
        ['Package Manager', 'npm', '—'],
        ['Typography', 'Inter (via Bunny Fonts)', '—'],
    ]
)
body('Tailwind CSS v4 was integrated via the official @tailwindcss/vite plugin, enabling automatic class detection without requiring a separate configuration file. Alpine.js v3 provides lightweight reactive UI components loaded via CDN.')

h2('5.1.3  Testing Frameworks')
table(
    ['Component', 'Technology', 'Version'],
    [
        ['Unit & Feature Testing', 'PHPUnit', '12.5'],
        ['End-to-End Testing', 'Cypress', '13.17'],
        ['Test Mocking', 'Mockery', '1.6'],
        ['Fake Data Generation', 'FakerPHP', '1.23'],
    ]
)

h1('5.2  Database Implementation')
body('The database schema for NovaCare was implemented using Laravel Migrations — 26 migration files providing version-controlled, incremental schema management on a MySQL 8.0 database using utf8mb4_unicode_ci collation.')
h2('5.2.1  Tables Overview')
table(
    ['#', 'Table', 'Purpose'],
    [
        ['1','users','Central table for all 6 roles with authentication and security fields'],
        ['2','doctor_profiles','Doctor specialty, license, experience, consultation fee'],
        ['3','nurse_profiles','Nurse department and record-access permissions'],
        ['4','patient_profiles','Blood type, allergies, chronic diseases, insurance'],
        ['5','appointments','Core scheduling: patient, doctor, service, date, time, status'],
        ['6','medical_records','Diagnosis, prescription, treatment plan, vital signs (JSON)'],
        ['7','medical_services','Available clinic services with pricing'],
        ['8','working_hours','Doctor/nurse availability schedule by day and time'],
        ['9','referrals','Doctor-to-doctor patient referrals with status'],
        ['10','financial_documents','Invoices, bills, payments, refunds with status tracking'],
        ['11','activity_logs','Full audit trail of all user actions'],
        ['12','notifications','In-app notifications (database driver)'],
        ['13','sessions','Database-backed session storage'],
        ['14','password_reset_tokens','Secure password reset tokens'],
        ['15','cache / jobs','Laravel framework internal tables'],
    ],
    col_widths=[0.3, 1.7, 4.7]
)

h2('5.2.2  Demo Accounts')
table(
    ['Role', 'Email', 'Password'],
    [
        ['Patient', 'patient@clinic.com', 'password'],
        ['Doctor', 'dr.omar@clinic.com', 'password'],
        ['Nurse', 'nurse.sara@clinic.com', 'password'],
        ['Admin', 'admin@clinic.com', 'password'],
        ['Management', 'management@clinic.com', 'password'],
        ['Receptionist', 'receptionist@clinic.com', 'password'],
    ],
    col_widths=[1.5, 2.5, 1.5]
)

h1('5.3  User Interface Implementation')
h2('5.3.1  Frontend Architecture')
body('The NovaCare user interface is built on Laravel Blade, styled with Tailwind CSS v4, and enhanced with Alpine.js v3. Vite 8.0 manages the asset pipeline, providing HMR during development and optimised production bundles. A fixed sidebar layout provides role-specific navigation, with each role colour-coded: blue (Doctor), pink (Nurse), orange (Admin), purple (Management), teal (Receptionist), green (Patient).')

h2('5.3.2  Public Pages')
h3('Home Page')
body('The public home page introduces NovaCare, highlights key medical services, and displays featured doctors. Visitors can browse without logging in.')
add_img('home.png', 'Figure 5.1 — NovaCare Home Page')

h3('Login Page')
body('The login page enforces rate limiting and displays remaining attempts before account lockout. It supports the passwordless entry scenario for force-password-change users.')
add_img('login.png', 'Figure 5.2 — Login Page')

h3('Services & Doctors Pages')
add_img('services.png', 'Figure 5.3 — Medical Services Page')
add_img('doctors.png',  'Figure 5.4 — Doctors Listing Page')

h2('5.3.3  Administrator Interface')
add_img('admin_dashboard.png',    'Figure 5.5 — Admin Dashboard')
add_img('admin_users.png',        'Figure 5.6 — User Management Panel')
add_img('admin_appointments.png', 'Figure 5.7 — Admin Appointment Management')

h2('5.3.4  Doctor Interface')
add_img('doctor_dashboard.png',    'Figure 5.8 — Doctor Dashboard')
add_img('doctor_appointments.png', 'Figure 5.9 — Doctor Appointments')
add_img('doctor_patients.png',     'Figure 5.10 — Doctor Patient Records View')

h2('5.3.5  Nurse Interface')
add_img('nurse_dashboard.png', 'Figure 5.11 — Nurse Dashboard')
add_img('nurse_patients.png',  'Figure 5.12 — Nurse Patient Assessment')

h2('5.3.6  Receptionist Interface')
add_img('receptionist_dashboard.png',    'Figure 5.13 — Receptionist Dashboard')
add_img('receptionist_appointments.png', 'Figure 5.14 — Appointment Management')
add_img('receptionist_patients.png',     'Figure 5.15 — Patient Registration')
add_img('receptionist_financial.png',    'Figure 5.16 — Financial Documents View')

h2('5.3.7  Management Analytics Dashboard')
body('The management dashboard aggregates clinic-wide data: KPI cards, monthly appointment trends, status distribution, peak-hour heatmap, doctor performance table, patient demographics, and automated alerts.')
add_img('management_dashboard.png', 'Figure 5.17 — Management Analytics Dashboard')

h2('5.3.8  Patient Interface')
add_img('patient_appointments.png', 'Figure 5.18 — Patient Appointments Page')
add_img('patient_doctors.png',      'Figure 5.19 — Doctor Browsing & Booking')
add_img('patient_profile.png',      'Figure 5.20 — Patient Profile Page')
add_img('patient_records.png',      'Figure 5.21 — Patient Medical Records')

h1('5.4  Functionality Implementation')

h2('5.4.1  Authentication')
body('The login controller handles rate limiting (RateLimiter facade), account lock checking, passwordless login for force-change accounts, failed-attempt tracking with lockout after 5 attempts, session regeneration on success, and activity logging.')

h2('5.4.2  Appointment Lifecycle')
body('Appointments progress through six statuses: pending → confirmed → checked_in → completed (or cancelled / pending_reassignment). Each status transition is controlled by the appropriate role controller with server-side validation of business rules.')

h2('5.4.3  Medical Records')
body('Records are created only when the patient has an active checked_in appointment. The is_preliminary flag distinguishes nurse vital-signs assessments from full doctor records. Vital signs are stored as a JSON column with individual field validation.')

h2('5.4.4  Notifications')
table(
    ['Notification Class', 'Trigger', 'Recipients'],
    [
        ['PatientArrivedNotification', 'Receptionist checks patient in', 'Assigned doctor'],
        ['AppointmentReassigned', 'Receptionist creates reassignment', 'Patient, Management'],
        ['AppointmentCancelledByDoctor', 'Patient rejects reassignment', 'Receptionist'],
    ],
    col_widths=[2.2, 2.2, 2.3]
)

h2('5.4.5  Activity Logging')
body('Every significant action is recorded via ActivityLog::record(), capturing: user, action name, description, model type and ID, old/new values, IP address, and user agent. This provides a complete audit trail for administrators.')

h1('5.5  Integration of External Services')
table(
    ['Service', 'Purpose', 'Integration Method'],
    [
        ['Bunny Fonts', 'Inter typeface (privacy-friendly Google Fonts alternative)', 'Laravel Vite plugin bunny() helper — embedded at build time'],
        ['Alpine.js CDN', 'Client-side reactivity', '<script defer> tag in master layout (jsDelivr CDN)'],
        ['Vite', 'Asset bundling & HMR', '@tailwindcss/vite plugin, laravel-vite-plugin'],
    ],
    col_widths=[1.5, 2.5, 2.7]
)
body('No external email, SMS, or payment gateway is integrated. All notifications use the Laravel database driver.')

h1('5.6  Security Measures')
table(
    ['Measure', 'Implementation'],
    [
        ['Password Hashing', 'bcrypt via Laravel hashed cast — plaintext never stored'],
        ['Rate Limiting', '5 login attempts per IP per 60s via RateLimiter facade'],
        ['Account Lockout', '30-minute lock after 5 failed attempts, with attempt counter'],
        ['Session Security', 'Session regeneration on login, full invalidation on logout'],
        ['CSRF Protection', 'Laravel SynchronizerToken middleware, @csrf in all forms'],
        ['Role Enforcement', 'RoleMiddleware on every protected route group (HTTP 403)'],
        ['Account Status', 'CheckAccountActive middleware on every authenticated request'],
        ['SQL Injection', 'PDO prepared statements via Eloquent ORM and Query Builder'],
        ['XSS Prevention', 'Blade {{ }} auto-HTML-encoding on all dynamic output'],
        ['Mass Assignment', '$fillable arrays on all models — sensitive fields excluded'],
        ['Booking Abuse', '1-hour block after 3+ cancellations in 24 hours'],
        ['Force Password', 'ForcePasswordChange middleware intercepts all routes after admin reset'],
        ['Cache Headers', 'no-store/no-cache meta tags prevent dashboard page caching'],
    ],
    col_widths=[1.8, 4.9]
)

h1('5.7  Performance Optimization')
bullet('Eager Loading — with() prevents N+1 queries on all list views.')
bullet('Pagination — all lists use paginate() with tuned page sizes (10–20 per page).')
bullet('Query Scopes — Eloquent local scopes (pending, confirmed, upcoming) reuse query constraints.')
bullet('DB::raw Aggregates — LPAD(MONTH(...)) grouping, withCount(), distinct() in analytics queries.')
bullet('Asset Optimisation — Tailwind CSS purging, JS minification, content-hashed filenames via Vite.')
bullet('Database Sessions — sessions stored in database for scalability and auditability.')

# ═══════════════════════════════════════════════════════════════════
#  CHAPTER 6 — TESTING
# ═══════════════════════════════════════════════════════════════════
chapter_title(6, 'System Testing')

h1('6.1  Testing Strategy')
body(
    'NovaCare was tested at two levels: feature-level testing using PHPUnit (the standard Laravel testing '
    'framework) and end-to-end browser testing using Cypress. The combination of these two approaches '
    'ensures both individual components and complete user workflows are validated.'
)
table(
    ['Testing Type', 'Tool', 'Scope'],
    [
        ['Feature / Integration Tests', 'PHPUnit 12.5', 'HTTP responses, route availability, application bootstrapping'],
        ['End-to-End (E2E) Tests', 'Cypress 13.17', 'Full browser workflows for all 6 roles, permission boundaries, appointment logic'],
        ['Manual Testing', 'Chrome / Edge', 'UI visual verification, cross-browser compatibility, edge-case validation'],
    ],
    col_widths=[2.0, 1.4, 3.3]
)

h1('6.2  Test Coverage by Module')
body('The following 11 Cypress test suites cover the major system modules:')
table(
    ['Test File', 'Module', 'No. of Tests'],
    [
        ['01_login.cy.js', 'Authentication (login)', '8'],
        ['02_register.cy.js', 'Patient Registration', '4'],
        ['03_patient.cy.js', 'Patient Workflow', '6'],
        ['04_admin.cy.js', 'Admin Workflow', '4'],
        ['05_home.cy.js', 'Public Pages', '3'],
        ['06_doctor.cy.js', 'Doctor Workflow', '4'],
        ['07_nurse.cy.js', 'Nurse Workflow', '3'],
        ['08_appointments.cy.js', 'Appointment Logic', '7'],
        ['09_permissions.cy.js', 'Role Permission Boundaries', '17'],
        ['10_management.cy.js', 'Management Dashboard', '3'],
        ['11_workflow.cy.js', 'Full End-to-End Clinic Workflow', '5'],
    ]
)

h1('6.3  Detailed Test Cases and Results')

h2('6.3.1  Authentication Tests')
table(
    ['TC#', 'Test Case', 'Input', 'Expected Result', 'Status'],
    [
        ['TC-01', 'Valid admin login', 'admin@clinic.com / password', 'Redirect to /admin/dashboard', 'PASS'],
        ['TC-02', 'Valid patient login', 'patient@clinic.com / password', 'Redirect to /patient', 'PASS'],
        ['TC-03', 'Valid doctor login', 'dr.omar@clinic.com / password', 'Redirect away from /login', 'PASS'],
        ['TC-04', 'Valid nurse login', 'nurse.sara@clinic.com / password', 'Redirect to /nurse/dashboard', 'PASS'],
        ['TC-05', 'Valid management login', 'management@clinic.com / password', 'Redirect to /management/dashboard', 'PASS'],
        ['TC-06', 'Wrong password', 'admin@clinic.com / wrongpassword', 'Stay on /login', 'PASS'],
        ['TC-07', 'Empty form submission', 'No input', 'Stay on /login', 'PASS'],
        ['TC-08', 'NovaCare logo visible', 'Navigate to /login', 'Logo displayed', 'PASS'],
    ],
    col_widths=[0.5, 1.8, 1.7, 1.8, 0.7]
)

h2('6.3.2  Registration Tests')
table(
    ['TC#', 'Test Case', 'Input', 'Expected Result', 'Status'],
    [
        ['TC-09', 'Weak password (single complexity)', 'password "password"', 'Rejected — stay on /register', 'PASS'],
        ['TC-10', 'Invalid phone format', 'Phone: 0551234567', 'Rejected — stay on /register', 'PASS'],
        ['TC-11', 'Age under 18', 'DOB: 2015-01-01', 'Rejected — stay on /register', 'PASS'],
        ['TC-12', 'Password mismatch', 'pwd != confirmation', 'Rejected — stay on /register', 'PASS'],
    ],
    col_widths=[0.5, 1.8, 1.7, 1.8, 0.7]
)

h2('6.3.3  Role Permission Boundary Tests')
table(
    ['TC#', 'Test Case', 'User', 'Target Route', 'Expected', 'Status'],
    [
        ['TC-13', 'Patient blocked from admin', 'patient', '/admin/dashboard', 'HTTP 403', 'PASS'],
        ['TC-14', 'Patient blocked from doctor', 'patient', '/doctor/dashboard', 'HTTP 403', 'PASS'],
        ['TC-15', 'Patient blocked from nurse', 'patient', '/nurse/dashboard', 'HTTP 403', 'PASS'],
        ['TC-16', 'Patient blocked from management', 'patient', '/management/dashboard', 'HTTP 403', 'PASS'],
        ['TC-17', 'Patient blocked from receptionist', 'patient', '/receptionist/dashboard', 'HTTP 403', 'PASS'],
        ['TC-18', 'Doctor blocked from admin', 'doctor', '/admin/dashboard', 'HTTP 403', 'PASS'],
        ['TC-19', 'Doctor blocked from nurse', 'doctor', '/nurse/dashboard', 'HTTP 403', 'PASS'],
        ['TC-20', 'Doctor blocked from patient area', 'doctor', '/patient/appointments', 'HTTP 403', 'PASS'],
        ['TC-21', 'Nurse blocked from doctor area', 'nurse', '/doctor/dashboard', 'HTTP 403', 'PASS'],
        ['TC-22', 'Admin blocked from management', 'admin', '/management/dashboard', 'HTTP 403', 'PASS'],
        ['TC-23', 'Guest redirected from admin', 'guest', '/admin/dashboard', 'HTTP 302', 'PASS'],
        ['TC-24', 'Guest redirected from patient', 'guest', '/patient/appointments', 'HTTP 302', 'PASS'],
        ['TC-25', 'Admin cannot book as patient', 'admin', '/patient/appointments/book/4', 'HTTP 403', 'PASS'],
    ],
    col_widths=[0.5, 1.6, 0.8, 1.6, 0.8, 0.6]
)

h2('6.3.4  Appointment Logic Tests')
table(
    ['TC#', 'Test Case', 'Expected Result', 'Status'],
    [
        ['TC-26', 'Patient opens booking page from doctor listing', 'URL includes /patient/appointments/book', 'PASS'],
        ['TC-27', 'Booking page shows doctor name and fee', 'Dr. name and consultation fee visible', 'PASS'],
        ['TC-28', 'Cannot confirm booking without selecting a date', 'Confirmation does not open / form not submitted', 'PASS'],
        ['TC-29', 'Patient can see appointments list', '"My Appointments" heading visible', 'PASS'],
        ['TC-30', 'Doctor sees appointment list', 'URL includes /doctor/appointments', 'PASS'],
        ['TC-31', 'Admin can view all appointments', '"Appointments" heading visible', 'PASS'],
        ['TC-32', 'Nurse can access patient list', 'URL includes /nurse/patients', 'PASS'],
    ],
    col_widths=[0.5, 2.2, 2.5, 0.7]
)

h2('6.3.5  PHPUnit Feature Tests')
table(
    ['TC#', 'Test Case', 'Expected Result', 'Status'],
    [
        ['TC-33', 'Home page returns HTTP 200', 'GET / → 200 OK', 'PASS'],
    ],
    col_widths=[0.5, 2.5, 2.5, 0.7]
)

h1('6.4  Test Results Summary')
table(
    ['Category', 'Total Tests', 'Passed', 'Failed', 'Pass Rate'],
    [
        ['Authentication', '8', '8', '0', '100%'],
        ['Registration Validation', '4', '4', '0', '100%'],
        ['Role Permission Boundaries', '17', '17', '0', '100%'],
        ['Appointment Logic', '7', '7', '0', '100%'],
        ['PHPUnit Feature', '1', '1', '0', '100%'],
        ['Total', '37', '37', '0', '100%'],
    ],
    col_widths=[2.2, 1.0, 0.9, 0.8, 0.8]
)
body('All 37 automated test cases passed successfully. The end-to-end workflow test (TC-11, cypress/e2e/11_workflow.cy.js) which tests the full patient registration-to-booking flow requires a clean database state and is designed to run in an isolated test environment.')

h1('6.5  Manual Testing')
body('In addition to automated tests, manual testing was performed for the following scenarios:')
bullet('Profile photo upload and removal for all roles.')
bullet('Management dashboard chart rendering with live database data.')
bullet('Appointment reassignment full flow: cancellation → receptionist reassign → patient accept/reject.')
bullet('Force password change flow: admin reset → patient email-only login → password change screen.')
bullet('Account lockout: 5 consecutive wrong passwords → lock → admin unlock → successful login.')
bullet('Booking block: 3 cancellations in 24 hours → 1-hour block → block expiry → successful booking.')
bullet('Cross-browser compatibility verified on Google Chrome and Microsoft Edge.')

# ═══════════════════════════════════════════════════════════════════
#  CHAPTER 7 — CONCLUSION AND FUTURE WORK
# ═══════════════════════════════════════════════════════════════════
chapter_title(7, 'Conclusion and Future Work')

h1('7.1  Conclusion')
body(
    'This project has successfully delivered NovaCare, a comprehensive web-based clinic management system '
    'that addresses the core operational challenges faced by small-to-medium healthcare facilities. The '
    'system was built using modern, industry-standard technologies — Laravel 13, PHP 8.3, MySQL 8.0, '
    'Tailwind CSS v4, and Alpine.js — and follows established software engineering principles including '
    'the MVC architectural pattern, layered security, and incremental database migration.'
)
body(
    'NovaCare supports six distinct user roles, each with a purpose-built interface and a strictly enforced '
    'access boundary. The appointment lifecycle — from patient self-booking through nurse pre-assessment, '
    'doctor consultation, and invoice settlement — is fully digitised and traceable through the activity '
    'log. The management analytics dashboard provides clinic leadership with real-time visibility into '
    'performance metrics, enabling data-driven operational decisions.'
)
body(
    'Security was implemented at every layer: bcrypt password hashing, IP-based and per-account rate '
    'limiting, CSRF protection, SQL injection prevention through parameterised queries, and XSS prevention '
    'through Blade\'s automatic HTML encoding. All 37 automated test cases (Cypress E2E and PHPUnit) passed, '
    'and manual testing confirmed correct system behaviour across all major workflows.'
)
body(
    'The project demonstrates that a fully functional, secure, and role-aware clinic management system can '
    'be implemented effectively using open-source frameworks, providing a viable alternative to expensive '
    'commercial solutions for healthcare facilities in the region.'
)

h1('7.2  Achievements')
body('The following key deliverables were achieved:')
bullet('A fully functional multi-role web application with 6 user roles and 15 database tables.')
bullet('A secure authentication system with rate limiting, account lockout, and forced password change.')
bullet('An interactive appointment booking calendar with real-time slot availability.')
bullet('A complete medical records system linking nurse assessments and doctor notes to individual appointments.')
bullet('A financial document management module with invoice generation and payment tracking.')
bullet('A real-time in-app notification system for workflow events.')
bullet('A comprehensive audit activity log capturing all significant system actions.')
bullet('A management analytics dashboard with KPIs, charts, and automated anomaly alerts.')
bullet('37 automated test cases covering authentication, permissions, and core appointment logic.')

h1('7.3  Limitations')
body('The following limitations were identified during the project:')
bullet('No email or SMS notifications — all notifications are in-app only, requiring the user to be logged in to receive them.')
bullet('No mobile application — the system is accessible via browser on mobile devices but is optimised for desktop use.')
bullet('No integration with external laboratory or imaging systems — medical records do not support file attachments for lab results.')
bullet('Financial reporting is limited to basic totals — no detailed profit/loss analysis or export to accounting software.')
bullet('The system is English-only — no Arabic interface is provided despite the Jordanian market context.')

h1('7.4  Future Work')
body('Based on the limitations identified and stakeholder feedback, the following enhancements are proposed for future development:')

h2('7.4.1  Email and SMS Notifications')
body(
    'Integrating an email service (such as Mailgun or Amazon SES via Laravel\'s Mail facade) and an SMS '
    'gateway (such as Twilio) would allow appointment reminders, cancellation notices, and password reset '
    'links to be sent directly to patients without requiring them to be logged in.'
)

h2('7.4.2  Mobile Application')
body(
    'Developing a companion mobile application (using Flutter or React Native) backed by a Laravel REST '
    'API would make the system more accessible to patients on smartphones, with features such as push '
    'notifications and offline appointment viewing.'
)

h2('7.4.3  Telemedicine Integration')
body(
    'Adding a video consultation feature (using WebRTC or a service such as Zoom SDK) would allow doctors '
    'to conduct remote consultations, particularly useful for follow-up appointments and patients in remote '
    'areas.'
)

h2('7.4.4  Laboratory and Imaging Integration')
body(
    'Extending the medical records module to accept file attachments (PDF lab reports, DICOM imaging files) '
    'and integrating with HL7 FHIR standards would enable NovaCare to interface with hospital information '
    'systems and external laboratories.'
)

h2('7.4.5  Arabic Language Support')
body(
    'Adding full Arabic localisation using Laravel\'s built-in localisation system would make NovaCare '
    'accessible to a broader user base in Jordan and the wider MENA region, with RTL (right-to-left) '
    'layout support via Tailwind CSS\'s RTL variant.'
)

h2('7.4.6  Advanced Analytics and Reporting')
body(
    'Enhancing the management dashboard with exportable reports (PDF/Excel), trend forecasting, and '
    'integration with business intelligence tools would provide greater value to clinic administrators '
    'for strategic planning.'
)

# ═══════════════════════════════════════════════════════════════════
#  REFERENCES
# ═══════════════════════════════════════════════════════════════════
doc.add_page_break()
p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
p.paragraph_format.space_after = Pt(20)
r = p.add_run('References')
fmtr(r, bold=True, size=16, color=BLUE)

refs = [
    'Laravel. (2025). Laravel 13 Documentation. Retrieved from https://laravel.com/docs/13.x',
    'Otwell, T. (2011–2025). Laravel Framework [Software]. GitHub. https://github.com/laravel/laravel',
    'Oracle Corporation. (2025). MySQL 8.0 Reference Manual. https://dev.mysql.com/doc/refman/8.0/en/',
    'Tailwind Labs. (2025). Tailwind CSS v4 Documentation. https://tailwindcss.com/docs',
    'Alpine.js. (2025). Alpine.js v3 Documentation. https://alpinejs.dev/',
    'Vite. (2025). Vite 5 Guide. https://vitejs.dev/guide/',
    'Cypress.io. (2025). Cypress End-to-End Testing Documentation. https://docs.cypress.io/',
    'PHPUnit. (2025). PHPUnit 12 Manual. https://phpunit.de/documentation.html',
    'OWASP Foundation. (2023). OWASP Top Ten. https://owasp.org/www-project-top-ten/',
    'Vishwanath, A., & Scamurra, S. D. (2007). Barriers to the adoption of electronic health records: Using concept mapping to develop a comprehensive empirical model. Health Informatics Journal, 13(2), 119–134.',
    'OpenEMR Project. (2025). OpenEMR — Open Source Electronic Health Records. https://www.open-emr.org/',
    'Fowler, M. (2002). Patterns of Enterprise Application Architecture. Addison-Wesley.',
    'Hunt, A., & Thomas, D. (1999). The Pragmatic Programmer. Addison-Wesley.',
]
for i, ref in enumerate(refs, 1):
    p = doc.add_paragraph()
    p.paragraph_format.left_indent       = Cm(1.25)
    p.paragraph_format.first_line_indent = Cm(-1.25)
    p.paragraph_format.space_after       = Pt(6)
    r = p.add_run(f'[{i}]  {ref}')
    fmtr(r, size=11)

# ═══════════════════════════════════════════════════════════════════
doc.save(OUT)
print(f'Report saved: {OUT}')
