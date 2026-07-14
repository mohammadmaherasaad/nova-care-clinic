import puppeteer from 'puppeteer';
import fs from 'fs';
import path from 'path';

const BASE = 'http://127.0.0.1:8000';
const OUT  = './ui_screenshots';

if (!fs.existsSync(OUT)) fs.mkdirSync(OUT);

async function login(page, email, password = 'password') {
    // clear cookies to ensure clean session
    const client = await page.createCDPSession();
    await client.send('Network.clearBrowserCookies');
    await page.goto(`${BASE}/login`, { waitUntil: 'networkidle2' });
    await page.waitForSelector('input[name=email]', { timeout: 10000 });
    await page.type('input[name=email]', email);
    await page.type('input[name=password]', password);
    await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle2' }),
        page.click('button[type=submit]'),
    ]);
}

async function shot(page, name, url = null) {
    if (url) await page.goto(`${BASE}${url}`, { waitUntil: 'networkidle2' });
    await new Promise(r => setTimeout(r, 800));
    const file = path.join(OUT, `${name}.png`);
    await page.screenshot({ path: file, fullPage: false });
    console.log(`  saved: ${name}.png`);
}

const browser = await puppeteer.launch({
    headless: true,
    defaultViewport: { width: 1440, height: 820 },
    args: ['--no-sandbox', '--disable-setuid-sandbox'],
});

const pages = [
    // [email, password, filename, url]
    // ── Admin ───────────────────────────────────────────────
    { role: 'Admin',        email: 'admin@clinic.com',         shots: [
        ['admin_dashboard',    '/admin/dashboard'],
        ['admin_users',        '/admin/users'],
        ['admin_appointments', '/admin/appointments'],
    ]},
    // ── Doctor ──────────────────────────────────────────────
    { role: 'Doctor',       email: 'dr.omar@clinic.com',       shots: [
        ['doctor_dashboard',   '/doctor/dashboard'],
        ['doctor_appointments','/doctor/appointments'],
        ['doctor_patients',    '/doctor/patients'],
    ]},
    // ── Nurse ───────────────────────────────────────────────
    { role: 'Nurse',        email: 'nurse.sara@clinic.com',    shots: [
        ['nurse_dashboard',    '/nurse/dashboard'],
        ['nurse_patients',     '/nurse/patients'],
    ]},
    // ── Receptionist ────────────────────────────────────────
    { role: 'Receptionist', email: 'receptionist@clinic.com',  shots: [
        ['receptionist_dashboard',   '/receptionist/dashboard'],
        ['receptionist_appointments','/receptionist/appointments'],
        ['receptionist_patients',    '/receptionist/patients'],
        ['receptionist_financial',   '/receptionist/financial'],
    ]},
    // ── Management ──────────────────────────────────────────
    { role: 'Management',   email: 'management@clinic.com',    shots: [
        ['management_dashboard', '/management/dashboard'],
    ]},
    // ── Patient ─────────────────────────────────────────────
    { role: 'Patient',      email: 'patient@clinic.com',       shots: [
        ['patient_appointments', '/patient/appointments'],
        ['patient_doctors',      '/patient/doctors'],
        ['patient_profile',      '/patient/profile'],
        ['patient_records',      '/patient/medical-records'],
    ]},
];

// Public pages (no login)
const pub = await browser.newPage();
await shot(pub, 'home',     '/');
await shot(pub, 'services', '/services');
await shot(pub, 'doctors',  '/doctors');
await shot(pub, 'login',    '/login');
await pub.close();

for (const group of pages) {
    console.log(`\n[${group.role}]`);
    const page = await browser.newPage();
    await login(page, group.email);
    for (const [name, url] of group.shots) {
        await shot(page, name, url);
    }
    await page.close();
}

await browser.close();
console.log('\nAll screenshots saved to ./ui_screenshots/');
