# Manual QA: Aprior site

Date: 2026-12-23
Build: local `http://127.0.0.1:4173`

## Design validity

| Check | Result |
| --- | --- |
| Light app tokens and card style | Pass |
| Page explains the product, no app screen mockups | Pass |
| Hero, problem, how it works, capabilities, assistant, download | Pass |
| Touch targets at least 44 | Pass |
| Phone layout stacks | Pass |

Design validity score: 5/5
Summary: Valid as a project landing in the mobile app’s graphic style.

## Behavioral

| Check | Result |
| --- | --- |
| Desktop page loads | Pass |
| Mobile menu opens | Pass |
| Google Play button opens the package listing URL | Fail — Play returns Not Found for `com.financialtimemachine.mobile` |
| Play testing URL exists | Pass — `https://play.google.com/apps/testing/com.financialtimemachine.mobile` asks for Google sign-in |
| App Store listing by bundle id | Fail — iTunes lookup returned no app |

## Notes

Looked at Cleo, Copilot Money, and Monarch landings: they lead with a promise, then how it works, then download. Public store pages for Aprior were not found on 2026-12-23.

## Published landing update, 2026-12-27

- Pass. HTML matches on the apex and www hosts.
- Pass. Chromium widths 320, 375, 390, 430, 768, 1024 and 1440. Checked loaded images, four benefit cards, mobile menu and page overflow.
- Pending. Physical Safari and store release availability.
