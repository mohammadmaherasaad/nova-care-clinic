import puppeteer from 'puppeteer';
import fs from 'fs';

const BASE = 'http://127.0.0.1:8000';

async function login(page, email, password = 'password') {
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

async function measure(page, label, url) {
    // First load (cold) — clear HTTP cache first
    const client = await page.createCDPSession();
    await client.send('Network.setCacheDisabled', { cacheDisabled: true });
    await page.goto(`${BASE}${url}`, { waitUntil: 'load' });
    const cold = await page.evaluate(() => {
        const nav = performance.getEntriesByType('navigation')[0];
        return {
            domContentLoaded: Math.round(nav.domContentLoadedEventEnd),
            load: Math.round(nav.loadEventEnd),
        };
    });

    // Cached load — re-enable cache, reload
    await client.send('Network.setCacheDisabled', { cacheDisabled: false });
    await page.goto(`${BASE}${url}`, { waitUntil: 'load' });
    const cached = await page.evaluate(() => {
        const nav = performance.getEntriesByType('navigation')[0];
        return {
            domContentLoaded: Math.round(nav.domContentLoadedEventEnd),
            load: Math.round(nav.loadEventEnd),
        };
    });

    console.log(`  ${label.padEnd(28)} first: ${String(cold.load).padStart(5)}ms   cached: ${String(cached.load).padStart(5)}ms`);
    return { label, coldMs: cold.load, cachedMs: cached.load };
}

const browser = await puppeteer.launch({
    headless: true,
    defaultViewport: { width: 1440, height: 820 },
    args: ['--no-sandbox', '--disable-setuid-sandbox'],
});

const results = [];

console.log('Public pages:');
const pub = await browser.newPage();
results.push(await measure(pub, 'Login Page', '/login'));
results.push(await measure(pub, 'Home Page', '/'));
await pub.close();

const roles = [
    { label: 'Patient Dashboard',     email: 'patient@clinic.com',      url: '/patient/appointments' },
    { label: 'Appointment Booking',   email: 'patient@clinic.com',      url: '/patient/doctors' },
    { label: 'Doctor Dashboard',      email: 'dr.omar@clinic.com',      url: '/doctor/dashboard' },
    { label: 'Nurse Dashboard',       email: 'nurse.sara@clinic.com',   url: '/nurse/dashboard' },
    { label: 'Admin Users List',      email: 'admin@clinic.com',        url: '/admin/users' },
    { label: 'Receptionist Dashboard',email: 'receptionist@clinic.com', url: '/receptionist/dashboard' },
    { label: 'Management Dashboard',  email: 'management@clinic.com',   url: '/management/dashboard' },
];

for (const r of roles) {
    console.log(`\nLogging in as ${r.label} (${r.email})...`);
    const page = await browser.newPage();
    await login(page, r.email);
    results.push(await measure(page, r.label, r.url));
    await page.close();
}

await browser.close();

// Write a markdown table matching the report's Table 6.x format
let md = '| Page | First Load | Cached Load | Status |\n|---|---|---|---|\n';
for (const r of results) {
    const status = r.coldMs < 1500 ? 'Acceptable' : 'Slow';
    md += `| ${r.label} | ~${r.coldMs} ms | ~${r.cachedMs} ms | ${status} |\n`;
}
fs.writeFileSync('./performance_results.md', md);
console.log('\n\nSaved table to performance_results.md\n');
console.log(md);
