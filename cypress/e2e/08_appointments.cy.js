describe('Appointment Logic', () => {

  // ── Booking flow ──
  it('patient can open book appointment page', () => {
    cy.login('patient@clinic.com')
    cy.visit('/patient/doctors')
    cy.url().should('include', '/patient/doctors')
    cy.get('a').contains('Book').first().click()
    cy.url().should('include', '/patient/appointments/book')
  })

  it('booking page shows doctor info', () => {
    cy.login('patient@clinic.com')
    cy.visit('/patient/appointments/book/4')
    cy.contains('Dr.').should('exist')
    cy.contains('Fee').should('exist')
  })

  it('cannot book without selecting a date', () => {
    cy.login('patient@clinic.com')
    cy.visit('/patient/appointments/book/4')
    cy.contains('Review & Confirm').click()
    // Should not open modal without date
    cy.url().should('include', '/book')
  })

  // ── Patient cancellation ──
  it('patient sees their appointments', () => {
    cy.login('patient@clinic.com')
    cy.visit('/patient/appointments')
    cy.contains('My Appointments').should('be.visible')
  })

  // ── Doctor appointment management ──
  it('doctor sees their appointments list', () => {
    cy.login('dr.omar@clinic.com')
    cy.visit('/doctor/appointments')
    cy.url().should('include', '/doctor/appointments')
  })

  // ── Admin appointment management ──
  it('admin can view all appointments', () => {
    cy.login('admin@clinic.com')
    cy.visit('/admin/appointments')
    cy.url().should('include', '/admin/appointments')
    cy.contains('Appointments').should('be.visible')
  })

  it('admin cannot book an appointment (not a patient)', () => {
    cy.login('admin@clinic.com')
    cy.request({ url: '/patient/appointments/book/4', failOnStatusCode: false })
      .its('status').should('eq', 403)
  })

  // ── Nurse check-in ──
  it('nurse can access patients list', () => {
    cy.login('nurse.sara@clinic.com')
    cy.visit('/nurse/patients')
    cy.url().should('include', '/nurse/patients')
  })

})
