# Aprior

Public page for [aprior.ai](https://aprior.ai). This folder is the site project only.

The page explains Aprior as a personal financial AI assistant: it gathers transactions from different places, analyzes spending, suggests cuts, and tracks the budget and goals. The visual style follows the light mobile app. The page does not embed app screens.

Download buttons:

- Google Play: `https://play.google.com/store/apps/details?id=com.financialtimemachine.mobile`
- App Store: the public listing was not found by bundle id `com.financialtimemachine.mobile` on 2026-12-23

The public contact address is hi@aprior.ai.

Legal pages:

- Terms of service: `https://aprior.ai/terms/`
- Privacy policy: `https://aprior.ai/privacy/`
- Delete account: `https://aprior.ai/delete-account/`

## Local preview

```bash
python3 -m http.server 4173
```

Open `http://127.0.0.1:4173`.

## Spaceship MCP

This project connects two Spaceship MCP servers from `.cursor/mcp.json`:

- `spaceship-hosting` — shared hosting files for `aprior.ai`. The access token stays in `~/.aprior/hosting.env` and is read by `scripts/spaceship-hosting-headers.sh`. Do not put the token in git.
- `spaceship` — Spaceship account MCP for domains. Sign in with OAuth when the editor asks.

After changing MCP config, reload MCP servers in the editor. Hosting token expiry is shown in Hosting Manager → Manage → Access.

## DNS

Mail already uses Spaceship Spacemail. Leave these records as they are:

- MX `mx1.spacemail.com` and `mx2.spacemail.com`
- TXT `v=spf1 include:spf.spacemail.com ~all`

Add only the GitHub Pages records:

| Host | Type | Value |
| --- | --- | --- |
| `@` | A | `185.199.108.153` |
| `@` | A | `185.199.109.153` |
| `@` | A | `185.199.110.153` |
| `@` | A | `185.199.111.153` |
| `www` | CNAME | `fly-dream.github.io` |

GitHub Pages serves the site after those records exist. HTTPS for the custom domain is turned on in the repository settings once DNS resolves.
