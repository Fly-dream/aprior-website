# Session handoff

## Current
**T166 closed-test readiness** (2026-12-28). Delete-account copy points to Account. Privacy notes reported AI answers. Mail relay is `mail/send.php`. Plan: [docs/plans/t166-play-readiness.md](plans/t166-play-readiness.md). Live Spaceship deploy is still pending.

## Prior
**Terms of service** (2026-12-28). Live page `https://aprior.ai/terms/` plus visible legal links on the landing page and legal pages. Plan: [docs/plans/terms-of-service.md](plans/terms-of-service.md). Checklist: [manual_qa_terms_of_service_checklist.md](../manual_qa_terms_of_service_checklist.md).

## Prior
**Aprior project landing** (2026-12-23). The page explains the product in the light app style and no longer shows app screens. Google Play listing `com.financialtimemachine.mobile` returned Not Found; a Play testing URL exists. No public App Store listing was found by bundle id.

Plan: [docs/plans/aprior-ai-site.md](plans/aprior-ai-site.md)

Local preview: `python3 -m http.server 4173`

The rebuilt page is not published yet. Live `aprior.ai` is on Spaceship shared hosting.

MCP: project `.cursor/mcp.json` defines `spaceship-hosting` (token from `~/.aprior/hosting.env`) and `spaceship` (OAuth).

## Aprior T162 · 2026-12-27

See [implementation and verification](plans/aprior-unified.md) for rollout order and open checks.

## T163

The live host runs PHP under aprior.ai. See docs/plans/android-test.md for the private volunteer export and deletion process.
