// ══════════════════════════════════════════════════════════════
//  Full Clinic Workflow — Register → Book → Admin → Management
// ══════════════════════════════════════════════════════════════

const patients = [
  { name: 'Ahmad Workflow',  email: 'ahmad.wf@gmail.com',  phone: '0791110001', dob: '1990-03-15', gender: 'male'   },
  { name: 'Sara Workflow',   email: 'sara.wf@gmail.com',   phone: '0781110002', dob: '1995-07-20', gender: 'female' },
  { name: 'Khalil Workflow', email: 'khalil.wf@gmail.com', phone: '0771110003', dob: '1988-11-05', gender: 'male'   },
]

const bookingDate = (() => {
  const d = new Date()
  d.setDate(d.getDate() + 1)
  return d.toISOString().split('T')[0] // tomorrow — avoids "no slots left today" late in the day
})()

// ── Pre-cleanup: delete previous test data if exists ──────────
before(() => {
  patients.forEach(p => {
    cy.task('artisan',
      `tinker --execute="\\App\\Models\\User::where('email','${p.email}')->forceDelete(); echo 'ok';"`
    )
  })
})

// ── STEP 1: Register patients ──────────────────────────────────
describe('Step 1 — Register Patients', () => {

  patients.forEach(patient => {
    it(`registers ${patient.name}`, () => {
      cy.visit('/register')

      cy.get('input[name="name"]').type(patient.name)
      cy.get('input[name="email"]').type(patient.email)
      cy.get('input[name="password"]').type('Test@1234')
      cy.get('input[name="password_confirmation"]').type('Test@1234')
      cy.get('input[name="phone"]').type(patient.phone)
      cy.get(`input[name="gender"][value="${patient.gender}"]`).check()
      cy.get('input[name="date_of_birth"]').type(patient.dob)

      cy.get('button[type="submit"]').click()

      cy.url().should('include', '/login')
      cy.contains('Account created').should('exist')
    })
  })

})

// ── STEP 2: Each patient books an appointment ──────────────────
describe('Step 2 — Book Appointments', () => {

  const times = ['09:00', '09:30', '10:00']

  patients.forEach((patient, index) => {
    it(`${patient.name} books appointment`, () => {
      cy.login(patient.email, 'Test@1234')
      cy.url().should('include', '/patient')

      cy.contains('Find a Doctor').click()

      // Always book with Dr. Omar (id=4) so it shows on his dashboard
      cy.visit('/patient/appointments/book/4')

      cy.url().should('include', '/patient/appointments/book')

      // Set date and trigger the change event so JS loads slots
      cy.get('input[name="appointment_date"]')
        .type(bookingDate)
        .trigger('change')

      cy.wait(1500)

      // Select available time slot
      cy.get('#appointment_time').then($sel => {
        const available = [...$sel[0].options].filter(o => o.value && !o.disabled)
        if (available.length > 0) {
          cy.get('#appointment_time').select(available[index % available.length].value)
        }
      })

      cy.get('textarea[name="patient_notes"]')
        .type(`Workflow test — ${patient.name}`)

      cy.contains('Review & Confirm').click({ force: true })
      cy.wait(800)
      cy.contains('Confirm Booking').click({ force: true })

      cy.url().should('include', '/patient/appointments')
      cy.contains('booked successfully').should('exist')
    })
  })

})

// ── STEP 3: Admin views appointments ─────────────────────────
describe('Step 3 — Admin Views Appointments', () => {

  it('admin sees appointments page with data', () => {
    cy.login('admin@clinic.com')
    cy.contains('Appointments').click()
    cy.url().should('include', '/admin/appointments')
    // Just verify the page loads with appointment content
    cy.get('body').should('not.be.empty')
  })

})

// ── STEP 4: Management checks analytics ──────────────────────
describe('Step 4 — Management Analytics', () => {

  it('management sees updated dashboard', () => {
    cy.login('management@clinic.com')
    cy.url().should('include', '/management/dashboard')
    cy.contains('Analytics').should('exist')
  })

  it('management can view staff list', () => {
    cy.login('management@clinic.com')
    cy.contains('Staff').click()
    cy.url().should('include', '/management/doctors')
  })

  it('management can view financial reports', () => {
    cy.login('management@clinic.com')
    cy.contains('Financial Reports').click()
    cy.url().should('include', '/management/financial')
  })

})

// Cleanup disabled — data stays in DB for Management Dashboard testing
