// Shared commands for all tests

Cypress.Commands.add('login', (email, password = 'password') => {
  cy.visit('/login')
  cy.get('input[name="email"]').type(email)
  cy.get('input[name="password"]').type(password)
  cy.get('button[type="submit"]').click()
})
