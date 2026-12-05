JACKK VST - FINAL WEBSITE
=========================

1. SET YOUR DOMAIN (required before going live)
   Every canonical link, Open Graph tag, JSON-LD block, sitemap.xml and robots.txt uses the placeholder
   https://YOUR-DOMAIN.com . Replace it with your real address (with https://, no trailing slash).
   PowerShell, run inside this folder:
     Get-ChildItem -Recurse -Include *.html,*.xml,*.txt | ForEach-Object { (Get-Content $_.FullName -Raw) -replace 'https://YOUR-DOMAIN.com','https://www.yourdomain.com' | Set-Content $_.FullName -NoNewline }

2. PAGES
   Public (indexed, in sitemap): index, vst-plugins, 13 plugin pages (*-vst3.html and master-suite-rack-vst3-bundle),
     download-vst-plugins, vst-plugin-subscription, support-faq, terms-of-use, privacy-policy, license-agreement.
   Private (noindex, nofollow, no-store, not in sitemap): my-account, cart, checkout, login, forgot-password, reset-password.
   404.html is shown for missing pages (noindex).

3. SECURITY FILES
   _headers   for Netlify / Cloudflare Pages.
   .htaccess  for Apache hosting. (Use only the one your host reads.)
   They set: CSP, HTTPS redirect (.htaccess), HSTS, X-Frame-Options, nosniff, Referrer-Policy, Permissions-Policy,
   X-Robots-Tag noindex + Cache-Control no-store on private pages.
   The CSP allows inline scripts/styles because the pages use them. Move scripts to files later and remove 'unsafe-inline'.

4. IMPORTANT - STILL DEMO
   Login, account, checkout, tickets, activation and the ?login=1 shortcut are front-end demos stored in the browser.
   They give NO real protection. Before launch: server-side login/sessions, real payment provider (hosted card fields),
   server-checked trial/subscription, and remove the ?login=1 / ?logout=1 shortcuts in auth.js.

5. AFTER LAUNCH
   Submit https://YOUR-DOMAIN/sitemap.xml in Google Search Console and check the private pages show "noindex".
