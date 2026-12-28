# T166 · Closed-test readiness

## Goal

Keep the public legal pages aligned with the app and add a signed mail relay for one-time codes.

## Plan

- Point delete-account steps at the Account screen.
- Mention reported AI answers on the privacy page.
- Add `mail/send.php` as a signed HTTPS relay outside the document root.

## Done

- Delete-account step 1: Sign in and tap the profile icon to open **Account**.
- Privacy policy notes that reported AI answers and reasons are kept for team review.
- PHP relay reads the secret from `../aprior-mail/secret`, checks HMAC and a 120s timestamp window, and sends from `Aprior <noreply@aprior.ai>`.

## Not done / deferred

- Live Spaceship deploy of these files. The secret file is not in git.

## How to verify

Open https://aprior.ai/delete-account/ after deploy and confirm the Account wording. Lint: `php -l mail/send.php`.
