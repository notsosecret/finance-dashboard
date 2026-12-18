# Fin-Boy

Single-file web app: everything lives in `index.html` (HTML, CSS and JavaScript, no build step, no external requests). Open it directly in a browser or serve the repo with GitHub Pages.

All user data stays in the browser's `localStorage` under the key `finboy` (amounts in euros, rates as percent numbers). Profile → "Sicherung herunterladen / laden" exports and imports it as JSON.

## Workflow rules
- Keep the app in the one file. Do not add frameworks, CDNs or a build step.
- Bump the version line in `<p id="ver">` in `index.html` (format: `Version X.Y · Stand DD.MM.YYYY HH:MM` (no time zone label)) with each change. Take the time from the shell (`TZ=Europe/Berlin date '+%d.%m.%Y %H:%M'`), never guess it, so "Stand" is never in the future.
