# Manual QA: Terms of service

Date: 2026-12-28
Build: local `http://127.0.0.1:4173`

## Design validity

| Check | Result |
| --- | --- |
| Light legal-page style matches privacy and deletion | Pass |
| Landing footer shows Terms of service, Privacy policy, Delete account | Pass |
| Legal pages repeat the same visible links | Pass |
| Touch targets at least 44 | Pass — footer links measured 44px high at 390px |
| Phone layout stacks without horizontal overflow | Pass — 390px width, scrollWidth equals clientWidth |

Design validity score: 5/5
Summary: Valid. The Terms page uses the same light account layout as the other legal pages.

## Behavioral

| Check | Result |
| --- | --- |
| `/terms/` returns the Terms of service page | Pass |
| Homepage footer opens Terms of service | Pass |
| Terms footer opens Privacy policy | Pass |
| Privacy page links to Terms of service | Pass |
| Testing page shows Terms and Privacy in the header, consent text and footer | Pass |
| Delete-account footer shows Terms of service | Pass |

## Live host · 2026-12-28

| Check | Result |
| --- | --- |
| `https://aprior.ai/terms/` returns 200 | Pass |
| `https://www.aprior.ai/terms/` returns 200 | Pass |
| Homepage footer shows Terms of service, Privacy policy, Delete account | Pass |
| Footer Terms link opens the live Terms page | Pass |
| Privacy page links to Terms of service | Pass |

## Notes

Physical Safari remains unverified.
