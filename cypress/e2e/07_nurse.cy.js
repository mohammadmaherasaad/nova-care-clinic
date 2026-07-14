describe('Nurse Flow', () => {

  beforeEach(() => {
    cy.login('nurse.sara@clinic.com')
  })

  // ── Navigation ──
  it('reaches nurse dashboard after login', () => {
    cy.url().should('include', '/nurse/dashboard')
  })

  it('can navigate to Patients', () => {
    cy.contains('Patients').click()
    cy.url().should('include', '/nurse/patients')
  })

  it('can navigate to My Profile', () => {
    cy.contains('My Profile').click()
    cy.url().should('include', '/nurse/profile')
  })

  // ── Permissions ──
  it('cannot access admin dashboard — 403', () => {
    cy.request({ url: '/admin/dashboard', failOnStatusCode: false })
      .its('status').should('eq', 403)
  })

  it('cannot access doctor dashboard — 403', () => {
    cy.request({ url: '/doctor/dashboard', failOnStatusCode: false })
      .its('status').should('eq', 403)
  })

  it('cannot access management dashboard — 403', () => {
    cy.request({ url: '/management/dashboard', failOnStatusCode: false })
      .its('status').should('eq', 403)
  })

  it('cannot access admin users — 403', () => {
    cy.request({ url: '/admin/users', failOnStatusCode: false })
      .its('status').should('eq', 403)
  })

  it('cannot access patient appointments — 403', () => {
    cy.request({ url: '/patient/appointments', failOnStatusCode: false })
      .its('status').should('eq', 403)
  })

})
