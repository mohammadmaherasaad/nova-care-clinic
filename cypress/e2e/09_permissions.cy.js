describe('Role Permissions (Security)', () => {

  const routes = {
    admin:       '/admin/dashboard',
    doctor:      '/doctor/dashboard',
    nurse:       '/nurse/dashboard',
    patient:     '/patient/appointments',
    management:  '/management/dashboard',
    receptionist:'/receptionist/dashboard',
  }

  // ── Patient cannot access other roles ──
  describe('Patient restrictions', () => {
    beforeEach(() => cy.login('patient@clinic.com'))

    it('blocked from admin',       () => cy.request({ url: routes.admin,       failOnStatusCode: false }).its('status').should('eq', 403))
    it('blocked from doctor',      () => cy.request({ url: routes.doctor,      failOnStatusCode: false }).its('status').should('eq', 403))
    it('blocked from nurse',       () => cy.request({ url: routes.nurse,       failOnStatusCode: false }).its('status').should('eq', 403))
    it('blocked from management',  () => cy.request({ url: routes.management,  failOnStatusCode: false }).its('status').should('eq', 403))
    it('blocked from receptionist',() => cy.request({ url: routes.receptionist,failOnStatusCode: false }).its('status').should('eq', 403))
  })

  // ── Doctor cannot access other roles ──
  describe('Doctor restrictions', () => {
    beforeEach(() => cy.login('dr.omar@clinic.com'))

    it('blocked from admin',       () => cy.request({ url: routes.admin,       failOnStatusCode: false }).its('status').should('eq', 403))
    it('blocked from nurse',       () => cy.request({ url: routes.nurse,       failOnStatusCode: false }).its('status').should('eq', 403))
    it('blocked from management',  () => cy.request({ url: routes.management,  failOnStatusCode: false }).its('status').should('eq', 403))
    it('blocked from patient area',() => cy.request({ url: routes.patient,     failOnStatusCode: false }).its('status').should('eq', 403))
    it('blocked from receptionist',() => cy.request({ url: routes.receptionist,failOnStatusCode: false }).its('status').should('eq', 403))
  })

  // ── Nurse cannot access other roles ──
  describe('Nurse restrictions', () => {
    beforeEach(() => cy.login('nurse.sara@clinic.com'))

    it('blocked from admin',       () => cy.request({ url: routes.admin,       failOnStatusCode: false }).its('status').should('eq', 403))
    it('blocked from doctor',      () => cy.request({ url: routes.doctor,      failOnStatusCode: false }).its('status').should('eq', 403))
    it('blocked from management',  () => cy.request({ url: routes.management,  failOnStatusCode: false }).its('status').should('eq', 403))
    it('blocked from patient area',() => cy.request({ url: routes.patient,     failOnStatusCode: false }).its('status').should('eq', 403))
    it('blocked from receptionist',() => cy.request({ url: routes.receptionist,failOnStatusCode: false }).its('status').should('eq', 403))
  })

  // ── Admin cannot access other roles ──
  describe('Admin restrictions', () => {
    beforeEach(() => cy.login('admin@clinic.com'))

    it('blocked from doctor',      () => cy.request({ url: routes.doctor,     failOnStatusCode: false }).its('status').should('eq', 403))
    it('blocked from nurse',       () => cy.request({ url: routes.nurse,      failOnStatusCode: false }).its('status').should('eq', 403))
    it('blocked from management',  () => cy.request({ url: routes.management, failOnStatusCode: false }).its('status').should('eq', 403))
    it('blocked from patient area',() => cy.request({ url: routes.patient,    failOnStatusCode: false }).its('status').should('eq', 403))
  })

  // ── Unauthenticated user ──
  // Guest gets 302 redirect to login — use followRedirect:false to see the real status
  describe('Guest restrictions', () => {
    it('blocked from admin dashboard — redirected to login', () => {
      cy.request({ url: routes.admin, failOnStatusCode: false, followRedirect: false })
        .its('status').should('eq', 302)
    })
    it('blocked from doctor dashboard — redirected to login', () => {
      cy.request({ url: routes.doctor, failOnStatusCode: false, followRedirect: false })
        .its('status').should('eq', 302)
    })
    it('blocked from patient area — redirected to login', () => {
      cy.request({ url: routes.patient, failOnStatusCode: false, followRedirect: false })
        .its('status').should('eq', 302)
    })
    it('blocked from management — redirected to login', () => {
      cy.request({ url: routes.management, failOnStatusCode: false, followRedirect: false })
        .its('status').should('eq', 302)
    })
  })

})
