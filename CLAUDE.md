# Fin-Boy

Single-file web app: everything lives in `index.html` (HTML, CSS and JavaScript, no build step, no external requests). Open it directly in a browser or serve the repo with GitHub Pages.

All user data stays in the browser's `localStorage` under the key `finboy` (amounts in euros, rates as percent numbers). Profile → "Sicherung herunterladen / laden" exports and imports it as JSON.

## Workflow rules
- Keep the app in the one file. Do not add frameworks, CDNs or a build step. The only extra files are the install/offline helpers (`manifest.webmanifest`, `sw.js`, `icon-192.png`, `icon-512.png`); no app code goes there.
- Always bump the version line in `<p id="ver">` in `index.html` (format: `Version X.Y · Stand DD.MM.YYYY HH:MM` (no time zone label)) with each change. Take the time from the shell (`TZ=Europe/Berlin date '+%d.%m.%Y %H:%M'`), never guess it, so "Stand" is never in the future.
- Merge your own pull request into `master` as soon as it is ready, without waiting to be asked (standing instruction from the owner). GitHub Pages then redeploys the live site (https://notsosecret.github.io/finance-dashboard/) from `master`.
- Every merged change must carry a new version number, so the live site's version line shows which build is running.
- Languages: German is the source text in the code; the English version is a translation layer (`D` exact strings, `P` patterns, `tl(de,en)` for sentences with markup) near the top of the script. Every new visible German string needs an English entry there. The DE/EN button in the header switches and remembers the language (key `finboy_ui`).
- Calculations run in today's money: returns are taken minus inflation, savings grow only by the salary increase above inflation. Convert to euros of a future year only for display (`dispData`) or inside the withdrawal plan (`wpSim`). Exception: the retirement depot (`avdCalc`) keeps contribution and allowances fixed in euros and only then converts the result to today's money (owner's decision). Show projected amounts with both values: today's money and the same amount in euros of the target year (`futTxt`, `dualTbl`).
