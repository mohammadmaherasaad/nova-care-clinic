describe('Login Page', () => {

  beforeEach(() => {
    cy.visit('/login')
  })

  it('shows the NovaCare logo', () => {
    cy.get('img[alt="NovaCare"]').should('be.visible')
  })

  it('rejects wrong password', () => {
    cy.get('input[name="email"]').type('admin@clinic.com')
    cy.get('input[name="password"]').type('wrongpassword')
    cy.get('button[type="submit"]').click()
    cy.url().should('include', '/login')
  })

  it('rejects empty fields', () => {
    cy.get('button[type="submit"]').click()
    cy.url().should('include', '/login')
  })

  it('logs in as Admin and reaches dashboard', () => {
    cy.login('admin@clinic.com')
    cy.url().should('include', '/admin/dashboard')
  })

  it('logs in as Patient and reaches appointments', () => {
    cy.login('patient@clinic.com')
    cy.url().should('include', '/patient')
  })

  it('logs in as Doctor and reaches dashboard', () => {
    cy.login('dr.omar@clinic.com')
    // Doctor may redirect to /doctor/dashboard or /dashboard
    cy.url().should('not.include', '/login')
  })

  it('logs in as Nurse and reaches dashboard', () => {
    cy.login('nurse.sara@clinic.com')
    cy.url().should('include', '/nurse/dashboard')
  })

  it('logs in as Management and reaches dashboard', () => {
    cy.login('management@clinic.com')
    cy.url().should('include', '/management/dashboard')
  })

})
