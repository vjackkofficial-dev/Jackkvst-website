# Jackk Vst: Plugin Activation API (draft v1)

Used by the JUCE plugin (Windows VST3) to activate on a computer.
All calls are HTTPS, JSON in and out. Base URL: `https://YOUR-DOMAIN.com/api`

## Rules
- Plugin login is email + password typed inside the plugin.
- A subscription in status `trial` or `active` may activate. Anything else is refused.
- Max computers per user comes from settings (`maxComputers`, default 3).
- Licence works offline for **7 days** (`offlineDays`, can be changed in admin). After that the plugin must contact the server again.
- The password is sent once, over HTTPS, and never stored by the plugin. The plugin keeps only the licence token.

## 1. POST /api/activate
Request
```json
{ "email": "user@mail.com", "password": "secret",
  "machineId": "hash-of-device-id", "machineName": "STUDIO-PC",
  "os": "Windows 11", "plugin": "tarang", "version": "1.2.0" }
```
Success 200
```json
{ "licence": "<signed token>", "expiresAt": "2026-12-12T10:00:00Z",
  "plan": "trial", "trialEndsAt": "2026-12-19", "computersUsed": 2, "computersMax": 3 }
```
Errors (HTTP code, `error` code, plugin message)
| HTTP | error | Show in plugin |
|---|---|---|
| 401 | `bad_credentials` | Wrong email or password |
| 403 | `no_subscription` | No active plan. Start your free trial on the website |
| 403 | `subscription_past_due` | Payment failed. Update your card in My Account |
| 403 | `limit_reached` | You are using all 3 computers. Deactivate one in My Account |
| 429 | `rate_limited` | Too many tries. Wait a minute |
| 422 | `invalid_request` | Check the details |

Activating the same `machineId` again returns the same slot (it does not use a second one).

## 2. POST /api/licence/refresh
Called by the plugin when it starts online, and at least once every 7 days.
Request: `{ "licence": "<token>", "machineId": "...", "version": "1.2.0" }`
Success 200: same body as activate with a new `licence` and `expiresAt`.
Errors: `licence_revoked`, `no_subscription`, `machine_deactivated`. Plugin must lock itself.

## 3. POST /api/deactivate
Plugin menu "Deactivate this computer". Request: `{ "licence": "<token>", "machineId": "..." }` Success 200: `{ "ok": true }`
(Users can also deactivate from My Account.)

## 4. GET /api/config (public, no login)
`{ "monthly": 10, "yearly": 80, "trialDays": 14, "maxComputers": 3 }` Read by the website (`site-config.js`).

## Licence token
- Server signs it with a **private key** (RSA 2048 or Ed25519). The plugin has the **public key** built in and checks the signature offline.
- Token contains: userId, machineId, plan, issuedAt, expiresAt. If the machineId in the token is not this computer, the plugin refuses it.
- Never put the private key in the plugin or in git.

## JUCE notes (plugin side)
- HTTPS calls: `juce::URL` with `createInputStream` / `WebInputStream`. Do not call the network on the audio thread; use a background thread and show the result in the UI.
- Machine ID: build it from `juce::SystemStats::getUniqueDeviceID()` and hash it (SHA256) before sending.
- Save the licence token in the user's app data folder (`juce::File::getSpecialLocation(userApplicationDataDirectory)`).
- Verify the signature with the embedded public key (for example `juce::RSAKey`, or libsodium for Ed25519).
- The plugin must still load and pass audio if the licence check is slow. Lock the sound output only after a failed check.

## Server side (Laravel, module 6)
- `licences` table: id, user_id, machine_id, machine_name, os, plugin, status (`active`/`revoked`), activated_at, last_seen_at.
- Rate limit on `/api/activate`: 5 tries per minute per IP and email.
- When Stripe says the plan is cancelled or unpaid, set the user's licences to refuse on the next refresh.
- Never log passwords.
