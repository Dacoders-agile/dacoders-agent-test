# DACoders Enterprise Commerce Platform — Login Page (Task DAC-530)

This repository branch contains the pure HTML5 login page deliverable for **Task DAC-530** (`build login page`), built by `dac-frontend` to DACoders' UI/UX and accessibility standards.

## Files
- `login.html` — The standalone, pure HTML5 enterprise login page (no CSS, no JavaScript).
- `index.html` — The portal entry index linking to `login.html` and summarizing compliance details.

## Technical Specifications & Compliance
1. **Zero CSS & Zero JavaScript:**
   - Adheres strictly to the requirement: *without css and javascript*.
   - Uses clean, standard HTML5 semantic elements (`<header>`, `<main>`, `<section>`, `<form>`, `<fieldset>`, `<legend>`, `<footer>`).
2. **Accessibility & WCAG 2.1 AA Compliance:**
   - Includes a `<nav aria-label="Skip links">` skip-to-main-content link at the top of the page.
   - Form fields include `<label for="...">`, `required`, `aria-required="true"`, and `aria-describedby` linking to helpful hint and error containers.
   - Includes an accessible error summary box (`role="alert"`, `aria-labelledby="error-summary-title"`) for server-side validation feedback.
3. **Enterprise Authentication Baseline:**
   - Dedicated hidden CSRF token inputs (`<input type="hidden" name="csrf_token">`).
   - Explicit `autocomplete="username"` and `autocomplete="current-password"` attributes for browser password managers.
   - Secondary authentication options for Enterprise Single Sign-On (SSO): Google Workspace, Microsoft Entra ID, and Okta.
   - Session persistence option ("Remember this device for 30 days") and password reset navigation ("Forgot password?").
4. **Brand Alignment:**
   - Follows DACoders positioning as an enterprise commerce and digital engineering firm (*Build once. Reuse forever. Learn continuously. Improve relentlessly.*).
