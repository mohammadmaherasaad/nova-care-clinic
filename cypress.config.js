import { defineConfig } from 'cypress'
import { exec } from 'child_process'
import path from 'path'

export default defineConfig({
  e2e: {
    baseUrl: 'http://127.0.0.1:8000',
    viewportWidth: 1280,
    viewportHeight: 720,
    defaultCommandTimeout: 8000,
    setupNodeEvents(on) {
      on('task', {
        artisan(command) {
          return new Promise((resolve, reject) => {
            const projectPath = path.resolve('.')
            exec(
              `php artisan ${command}`,
              { cwd: projectPath },
              (err, stdout, stderr) => {
                if (err) reject(stderr || err.message)
                else resolve(stdout || 'done')
              }
            )
          })
        }
      })
    }
  },
})
