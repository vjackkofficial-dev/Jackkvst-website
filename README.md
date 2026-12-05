# Jackk Vst

VST plugin store: one subscription ($10/month or $80/year) unlocks every plugin. 14-day free trial.

## Folders
- `Final Website/` - public static website (deploy this folder). `site-config.js` reads price/trial settings.
- `Admin-Panel/` - admin panel front end (demo, data in localStorage). Writes the price config the website reads.
- `admin-mockups/` - six admin layout designs (A to F). D was chosen.

## Status
Front end is finished. Login, payments, activation and the admin data are demo only (browser storage).
Next: real backend (database + login, Stripe trial/subscription, `/api/config`, `/api/activate`, signed downloads).

## Local preview
```
python -m http.server 5500
```
Open http://localhost:5500/Final%20Website/index.html and http://localhost:5500/Admin-Panel/index.html (same origin, so admin price changes show on the site).

## Before launch
- Replace `https://YOUR-DOMAIN.com` in sitemap.xml and robots.txt.
- Keep the admin panel behind a real admin login (never public).
