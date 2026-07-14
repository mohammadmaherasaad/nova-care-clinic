describe('Home Page', () => {

  it('loads successfully', () => {
    cy.visit('/')
    cy.get('img[alt="NovaCare"]').should('be.visible')
  })

  it('shows Book Appointment button', () => {
    cy.visit('/')
    cy.contains('Book an Appointment').should('be.visible')
  })

  it('navigates to login from Login button', () => {
    cy.visit('/')
    cy.contains('Login').click()
    cy.url().should('include', '/login')
  })

  it('navigates to register from Sign Up button', () => {
    cy.visit('/')
    cy.contains('Sign Up').click()
    cy.url().should('include', '/register')
  })

  it('shows Doctors section (exists in DOM)', () => {
    cy.visit('/')
    // Section uses scroll animation (opacity:0 initially) — check existence not visibility
    cy.contains('Meet Our Specialists').should('exist')
  })

  it('shows Services section (exists in DOM)', () => {
    cy.visit('/')
    cy.contains('Comprehensive Medical Care').should('exist')
  })

  it('footer shows NovaCare copyright', () => {
    cy.visit('/')
    cy.contains('NovaCare Healthcare').should('exist')
  })

})
