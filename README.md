# ONN Security — team handoff

Editable snapshot of published version 9, 29 October 2026.
Source commit: 05b254a3db3e87f8db0d752b46cf23c388ddefdd
Live demo: https://onn-security-concept-atharv.chirpy-bud-4058.chatgpt.site

## Run locally
Extract the ZIP, open this folder in your editor (including Antigravity), then run:

```sh
python3 -m http.server 8000 --directory dist
```

Windows alternative: `py -m http.server 8000 --directory dist`.
Open http://localhost:8000 . Python 3 is required for this command.
Do not double-click index.html: root-relative assets and fetch navigation require HTTP.
No npm install, framework, compilation or build step is needed.

## Where to edit
- `dist/*.html`: editable page source, not generated output.
- `dist/style.css`: branding, responsive layout and motion.
- `dist/app.js`: navigation, security-scan overlay, video, job filters and demo forms.
- `dist/assets/`: included images and videos; current hero is guards-wide.mp4 with guards-wide.jpg poster.
- `dist/ASSET_CREDITS.txt`: sources and stock-footage licence information.
- `ANTIGRAVITY_PROMPTS.md`: initial handoff and focused follow-up prompts.

Pages: homepage, services, products, careers, recruitment, about, contact and policies. industries.html redirects to services.html#environments.
Header/footer markup is repeated in HTML pages: update consistently. Navigation replaces only main content, so initialise new page behaviours in initialisePage() and clean up listeners when needed.

## Current design
Navy/red/white branding, original headline “Confidence. At every step.”, full-width cropped guard footage with no blurred padding, muted inline looping playback without visible play/pause controls. Reduced-motion preference pauses the video. Security shield and moving scan accompany page navigation and pending requests. No visible loading text.

## Demo boundaries
Enquiry and application forms do not send or store submissions. Careers are sample roles, not confirmed vacancies. Products are enquiry-only, with no checkout. There is no admin authentication, database or production backend in this ZIP.
Production work requires enquiry delivery, secure recruitment/CV handling and server validation, approved privacy/retention rules, admin authentication, live vacancy management and client-approved business information.

## Validation and deployment
Latest checks: JavaScript syntax, desktop video playback (muted/loop/no controls), navigation, browser Back and mobile width/overflow. Slow-network behaviour, reduced motion, all target devices and native CV selection still need team acceptance testing.
Test every page via a direct URL; mobile menu; browser back/forward; fast repeated navigation; reduced motion; unavailable video; job filters; recruitment review/edit/completion; contact demo feedback. Confirm no console errors, broken local links or overflow.
Deploy the CONTENTS of dist as the web root on a static HTTP host. Root-relative links assume a root deployment, not a subdirectory. No SPA rewrite is required; retain individual HTML files. ZIP excludes Git history, credentials and hosting-account configuration. Editing this copy does not update the live demo automatically.
