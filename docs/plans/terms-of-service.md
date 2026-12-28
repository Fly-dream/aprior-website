# Terms of service on aprior.ai

## Goal

Publish a public Terms of service page for store registration and show legal links that visitors can open from the site.

## Plan

- Add `https://aprior.ai/terms/` in the same light legal-page style as privacy and account deletion.
- Put Terms of service, Privacy policy and Delete account in the landing footer and on every legal page.
- Keep the copy aligned with the product: Aprior organizes records and explains backend calculations. It is not a bank, broker or regulated adviser.
- Deploy the static files to the live Spaceship host and confirm the public URLs.

## Done

Added `/terms/` and visible Terms of service, Privacy policy and Delete account links on the landing page and legal pages. Local Chromium checks passed on desktop and 390px. Live `https://aprior.ai/terms/` returns 200, and the homepage footer opens that page.

## Not done / deferred

- In-app consent copy still points at the privacy policy only.

## How to verify

Open `/`, `/terms/`, `/privacy/`, `/delete-account/` and `/testing/` on desktop and phone widths. Confirm the Terms page returns 200 and the legal links are visible.

## Links

- Privacy: https://aprior.ai/privacy/
- Delete account: https://aprior.ai/delete-account/
