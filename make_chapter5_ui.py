"""
Rebuilds ONLY section 5.3 with real UI screenshots embedded.
Appends after the existing Chapter5 doc, or creates a standalone UI section doc.
"""
from docx import Document
from docx.shared import Pt, RGBColor, Inches, Cm
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml.ns import qn
from docx.oxml import OxmlElement
import os, re

SCREENSHOTS = r'C:\Users\USER\Desktop\laravel\clinic-system\ui_screenshots'
OUT = r'C:\Users\USER\Desktop\laravel\clinic-system\Chapter5_System_Implementation.docx'

doc = Document(OUT)

# ── helpers ───────────────────────────────────────────────
def fmt(run, bold=False, size=12, color=None):
    run.font.name = 'Times New Roman'
    run.font.size = Pt(size)
    run.bold = bold
    if color:
        run.font.color.rgb = RGBColor(*color)

def h1(text):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(18)
    p.paragraph_format.space_after  = Pt(10)
    r = p.add_run(text)
    fmt(r, bold=True, size=16, color=(31,73,125))
    pPr = p._p.get_or_add_pPr()
    pBdr = OxmlElement('w:pBdr')
    bottom = OxmlElement('w:bottom')
    bottom.set(qn('w:val'), 'single'); bottom.set(qn('w:sz'), '6')
    bottom.set(qn('w:space'), '1');   bottom.set(qn('w:color'), '1F497D')
    pBdr.append(bottom); pPr.append(pBdr)

def h2(text):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(14)
    p.paragraph_format.space_after  = Pt(6)
    r = p.add_run(text)
    fmt(r, bold=True, size=13, color=(31,73,125))

def h3(text):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(10)
    p.paragraph_format.space_after  = Pt(4)
    r = p.add_run(text)
    fmt(r, bold=True, size=12, color=(68,114,196))

def body(text):
    p = doc.add_paragraph()
    p.paragraph_format.space_after = Pt(8)
    r = p.add_run(text)
    fmt(r)

def caption(text):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.space_before = Pt(2)
    p.paragraph_format.space_after  = Pt(14)
    r = p.add_run(text)
    r.font.name  = 'Times New Roman'
    r.font.size  = Pt(10)
    r.italic     = True
    r.font.color.rgb = RGBColor(100,100,100)

def add_img(filename, cap):
    path = os.path.join(SCREENSHOTS, filename)
    if not os.path.exists(path):
        body(f'[Screenshot not found: {filename}]')
        return
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.space_before = Pt(6)
    p.paragraph_format.space_after  = Pt(2)
    run = p.add_run()
    run.add_picture(path, width=Inches(5.8))
    caption(cap)

# ═══════════════════════════════════════════════════════
doc.add_page_break()
h1('5.3  User Interface Implementation')

# ── 5.3.1  Architecture ──────────────────────────────
h2('5.3.1  Frontend Architecture')
body('The NovaCare user interface is built on Laravel Blade, styled with Tailwind CSS v4, and enhanced with Alpine.js v3 for interactive components. The entire asset pipeline is managed by Vite 8.0, which provides Hot Module Replacement during development and optimised, content-hashed bundles for production.')
body('A single master layout (resources/views/layouts/app.blade.php) provides the authenticated shell: a fixed 256 px sidebar with the NovaCare logo, user avatar, role badge, and role-specific navigation; a scrollable main area; and a top bar showing unread notification count. A separate guest layout wraps the public-facing pages.')

# ── 5.3.2  Public Pages ──────────────────────────────
h2('5.3.2  Public Pages')

h3('Home Page')
body('The home page introduces the clinic, highlights key services, and provides quick access to the doctor listing and appointment booking. Visitors can browse without logging in.')
add_img('home.png', 'Figure 5.1 — NovaCare Home Page')

h3('Services Page')
body('The services page lists all medical services offered by the clinic, with the service name, department, description, and price displayed in a card layout.')
add_img('services.png', 'Figure 5.2 — Medical Services Listing Page')

h3('Doctors Page')
body('The doctors page presents all active physicians with their specialty, department, and consultation fee. Patients can click through to a doctor\'s profile to book an appointment.')
add_img('doctors.png', 'Figure 5.3 — Doctors Listing Page')

h3('Login Page')
body('The login page accepts email and password. It supports rate-limited login attempts, shows remaining attempts before lockout, and redirects to a mandatory password-change screen when an administrator has reset the user\'s password.')
add_img('login.png', 'Figure 5.4 — Login Page')

# ── 5.3.3  Admin Interface ───────────────────────────
h2('5.3.3  Administrator Interface')
body('The administrator interface provides full control over users, appointments, and financial documents. The dashboard displays key statistics: total patients, total doctors, today\'s appointments, and pending invoices.')

h3('Admin Dashboard')
add_img('admin_dashboard.png', 'Figure 5.5 — Administrator Dashboard')

h3('User Management')
body('Administrators can create, edit, activate/deactivate, unlock, and reset passwords for all system users. Role-specific fields (specialty and department) appear dynamically when creating a doctor or nurse account.')
add_img('admin_users.png', 'Figure 5.6 — User Management Panel')

h3('Appointment Management')
body('Administrators have full visibility over all appointments and can reschedule, cancel, or reassign any appointment regardless of its status.')
add_img('admin_appointments.png', 'Figure 5.7 — Admin Appointment Management')

# ── 5.3.4  Doctor Interface ──────────────────────────
h2('5.3.4  Doctor Interface')
body('The doctor interface focuses on the clinical workflow: reviewing today\'s appointments, updating appointment statuses, and creating medical records for checked-in patients.')

h3('Doctor Dashboard')
add_img('doctor_dashboard.png', 'Figure 5.8 — Doctor Dashboard')

h3('Doctor Appointments')
body('Doctors can view their appointment list filtered by date and status, mark appointments as completed, cancel with a reason, or refer a patient to another specialist.')
add_img('doctor_appointments.png', 'Figure 5.9 — Doctor Appointment List')

h3('Patient Records')
body('Doctors can access the full medical history of any patient who has had an appointment with them, and add new records (diagnosis, prescription, treatment plan, vital signs) when the patient is checked in.')
add_img('doctor_patients.png', 'Figure 5.10 — Doctor Patient Records View')

# ── 5.3.5  Nurse Interface ───────────────────────────
h2('5.3.5  Nurse Interface')
body('The nurse interface supports the initial patient assessment workflow. Nurses record preliminary vital signs (blood pressure, heart rate, temperature, weight) when the patient arrives, before the doctor\'s consultation.')

h3('Nurse Dashboard')
add_img('nurse_dashboard.png', 'Figure 5.11 — Nurse Dashboard')

h3('Patient Assessment')
body('Nurses can view the list of patients scheduled for the day and complete a vital-signs assessment for any checked-in patient.')
add_img('nurse_patients.png', 'Figure 5.12 — Nurse Patient Assessment View')

# ── 5.3.6  Receptionist Interface ───────────────────
h2('5.3.6  Receptionist Interface')
body('The receptionist interface covers the front-desk workflow: booking appointments, checking patients in, managing walk-in registrations, reassigning cancelled appointments, and processing invoice payments.')

h3('Receptionist Dashboard')
add_img('receptionist_dashboard.png', 'Figure 5.13 — Receptionist Dashboard')

h3('Appointment Management')
body('Receptionists can book appointments on behalf of patients, filter the daily schedule by status, check patients in (which notifies the doctor), cancel with a reason, or reassign cancelled appointments to another available doctor of the same specialty.')
add_img('receptionist_appointments.png', 'Figure 5.14 — Receptionist Appointment Management')

h3('Patient Registration')
body('Receptionists can register new patients directly from the front-desk without the patient needing to use the self-registration flow.')
add_img('receptionist_patients.png', 'Figure 5.15 — Patient Registration by Receptionist')

h3('Financial Documents')
body('Receptionists can view all pending and paid invoices for the day and mark invoices as paid when cash or card payment is received.')
add_img('receptionist_financial.png', 'Figure 5.16 — Receptionist Financial Documents View')

# ── 5.3.7  Management Interface ─────────────────────
h2('5.3.7  Management Interface')
body('The management dashboard is an analytics-focused read-only view that aggregates clinic-wide performance data. It includes KPI cards, monthly appointment trends, status distribution charts, peak hour analysis, doctor performance tables, patient demographics, and active alerts for anomalies such as high cancellation rates or overloaded doctors.')
add_img('management_dashboard.png', 'Figure 5.17 — Management Analytics Dashboard')

# ── 5.3.8  Patient Interface ─────────────────────────
h2('5.3.8  Patient Interface')
body('The patient interface allows registered patients to browse doctors, book and manage appointments, view their medical history, and update their profile.')

h3('Appointments')
body('Patients can view all their past and upcoming appointments, cancel confirmed appointments, and respond to reassignment requests (accept or reject a new doctor assigned by the receptionist).')
add_img('patient_appointments.png', 'Figure 5.18 — Patient Appointments Page')

h3('Doctor Booking')
body('Patients can browse all active doctors filtered by specialty. The booking page displays the doctor\'s working hours as an interactive calendar, greys out fully-booked time slots, and prevents double-booking at the same time as an existing appointment.')
add_img('patient_doctors.png', 'Figure 5.19 — Patient Doctor Browsing Page')

h3('Patient Profile')
body('Patients can update their personal information, medical background (blood type, allergies, chronic diseases, insurance), and emergency contact details.')
add_img('patient_profile.png', 'Figure 5.20 — Patient Profile Page')

h3('Medical Records')
body('Patients can view their complete medical history, including all past diagnoses, prescriptions, and treatment plans created by their doctors.')
add_img('patient_records.png', 'Figure 5.21 — Patient Medical Records View')

doc.save(OUT)
print(f'Done. Saved: {OUT}')
