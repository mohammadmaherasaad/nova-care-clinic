describe('Doctor Flow', () => {

  beforeEach(() => {
    cy.login('dr.omar@clinic.com')
  })

  // ── Navigation ──
  it('reaches doctor dashboard after login', () => {
    cy.url().should('include', '/doctor/dashboard')
  })

  it('can navigate to Appointments', () => {
    cy.contains('Appointments').click()
    cy.url().should('include', '/doctor/appointments')
  })

  it('can navigate to Patients', () => {
    cy.contains('Patients').click()
    cy.url().should('include', '/doctor/patients')
  })

  it('can navigate to My Profile', () => {
    cy.contains('My Profile').click()
    cy.url().should('include', '/doctor/profile')
  })

  // ── Permissions ──
  it('cannot access admin dashboard — 403', () => {
    cy.request({ url: '/admin/dashboard', failOnStatusCode: false })
      .its('status').should('eq', 403)
  })

  it('cannot access management dashboard — 403', () => {
    cy.request({ url: '/management/dashboard', failOnStatusCode: false })
      .its('status').should('eq', 403)
  })

  it('cannot access nurse dashboard — 403', () => {
    cy.request({ url: '/nurse/dashboard', failOnStatusCode: false })
      .its('status').should('eq', 403)
  })

  it('cannot access admin users page — 403', () => {
    cy.request({ url: '/admin/users', failOnStatusCode: false })
      .its('status').should('eq', 403)
  })

  // ── Profile update ──
  it('can update profile name', () => {
    cy.visit('/doctor/profile')
    cy.get('input[name="name"]').clear().type('Dr. Omar Hassan Updated')
    cy.get('#profileForm button[type="submit"]').click()
    // Check for any success indicator (green message or staying on profile page)
    cy.url().should('include', '/doctor/profile')
    cy.get('input[name="name"]').should('have.value', 'Dr. Omar Hassan Updated')
    // Revert
    cy.get('input[name="name"]').clear().type('Dr. Omar Hassan')
    cy.get('#profileForm button[type="submit"]').click()
  })

})
