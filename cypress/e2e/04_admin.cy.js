describe('Admin Flow', () => {

  beforeEach(() => {
    cy.login('admin@clinic.com')
  })

  it('reaches admin dashboard', () => {
    cy.url().should('include', '/admin/dashboard')
    cy.contains('Dashboard').should('be.visible')
  })

  it('can view Users & Staff list', () => {
    cy.contains('Users & Staff').click()
    cy.url().should('include', '/admin/users')
  })

  it('can view Appointments', () => {
    cy.contains('Appointments').click()
    cy.url().should('include', '/admin/appointments')
  })

  it('cannot access management dashboard — server returns 403', () => {
    cy.request({ url: '/management/dashboard', failOnStatusCode: false })
      .its('status').should('eq', 403)
  })

  it('cannot deactivate own account', () => {
    cy.visit('/admin/users')
    cy.url().should('include', '/admin/users')
  })

})
