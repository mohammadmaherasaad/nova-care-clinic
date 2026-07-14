describe('Patient Flow', () => {

  beforeEach(() => {
    cy.login('patient@clinic.com')
  })

  it('sees My Appointments page', () => {
    cy.url().should('include', '/patient')
    cy.contains('My Appointments').should('be.visible')
  })

  it('can navigate to Find a Doctor', () => {
    cy.contains('Find a Doctor').click()
    cy.url().should('include', '/patient/doctors')
  })

  it('can navigate to Medical Records', () => {
    cy.contains('Medical Records').click()
    cy.url().should('include', '/patient/medical-records')
  })

  it('can navigate to My Profile', () => {
    cy.contains('My Profile').click()
    cy.url().should('include', '/patient/profile')
    // Text in HTML is "Personal Information" (CSS makes it uppercase visually)
    cy.contains('Personal Information').should('exist')
  })

  it('cannot access admin dashboard — server returns 403', () => {
    cy.request({ url: '/admin/dashboard', failOnStatusCode: false })
      .its('status').should('eq', 403)
  })

  it('cannot access doctor dashboard — server returns 403', () => {
    cy.request({ url: '/doctor/dashboard', failOnStatusCode: false })
      .its('status').should('eq', 403)
  })

})
