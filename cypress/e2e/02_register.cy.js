describe('Register Page', () => {

  beforeEach(() => {
    cy.visit('/register')
  })

  it('shows the registration form', () => {
    cy.get('input[name="name"]').should('be.visible')
    cy.get('input[name="email"]').should('be.visible')
    cy.get('input[name="password"]').should('be.visible')
  })

  it('rejects weak password (less than 2 criteria)', () => {
    cy.get('input[name="name"]').type('Test User')
    cy.get('input[name="email"]').type('newuser@gmail.com')
    cy.get('input[name="password"]').type('password')
    cy.get('input[name="password_confirmation"]').type('password')
    cy.get('input[name="gender"][value="male"]').check()
    cy.get('input[name="date_of_birth"]').type('2000-01-01')
    cy.get('button[type="submit"]').click()
    cy.url().should('include', '/register')
  })

  it('rejects invalid phone number (not 077/078/079)', () => {
    cy.get('input[name="name"]').type('Test User')
    cy.get('input[name="email"]').type('newuser2@gmail.com')
    cy.get('input[name="password"]').type('Password1!')
    cy.get('input[name="password_confirmation"]').type('Password1!')
    cy.get('input[name="phone"]').type('0551234567')
    cy.get('input[name="gender"][value="male"]').check()
    cy.get('input[name="date_of_birth"]').type('2000-01-01')
    cy.get('button[type="submit"]').click()
    cy.url().should('include', '/register')
  })

  it('rejects age under 18', () => {
    cy.get('input[name="name"]').type('Young User')
    cy.get('input[name="email"]').type('young@gmail.com')
    cy.get('input[name="password"]').type('Password1!')
    cy.get('input[name="password_confirmation"]').type('Password1!')
    cy.get('input[name="gender"][value="female"]').check()
    cy.get('input[name="date_of_birth"]').type('2015-01-01')
    cy.get('button[type="submit"]').click()
    cy.url().should('include', '/register')
  })

  it('rejects mismatched passwords', () => {
    cy.get('input[name="name"]').type('Test User')
    cy.get('input[name="email"]').type('mismatch@gmail.com')
    cy.get('input[name="password"]').type('Password1!')
    cy.get('input[name="password_confirmation"]').type('Different1!')
    cy.get('input[name="gender"][value="male"]').check()
    cy.get('input[name="date_of_birth"]').type('2000-01-01')
    cy.get('button[type="submit"]').click()
    cy.url().should('include', '/register')
  })

})
