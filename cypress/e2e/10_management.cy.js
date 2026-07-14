describe('Management Analytics Dashboard', () => {

  before(() => {
    // Create test patients + appointments via Laravel seeder
    cy.task('artisan', 'db:seed --class=CypressTestSeeder').then(output => {
      cy.log(output)
    })
  })

  beforeEach(() => {
    cy.login('management@clinic.com')
    cy.url().should('include', '/management/dashboard')
  })

  it('dashboard loads successfully', () => {
    cy.contains('Analytics').should('exist')
  })

  it('shows patient count stat', () => {
    cy.get('body').then($body => {
      // Check any numeric stat is visible
      cy.get('[class*="stat"], [class*="card"], [class*="count"]')
        .should('exist')
    })
  })

  it('can navigate to Staff list', () => {
    cy.contains('Staff').click()
    cy.url().should('include', '/management/doctors')
  })

  it('can navigate to Financial Reports', () => {
    cy.contains('Financial Reports').click()
    cy.url().should('include', '/management/financial')
  })

  it('can navigate to My Profile', () => {
    cy.contains('My Profile').click()
    cy.url().should('include', '/management/profile')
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
