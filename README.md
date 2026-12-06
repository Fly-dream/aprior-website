# Aprior

Public page for [aprior.ai](https://aprior.ai). One static page from the desktop landing frame. The only public address is hi@aprior.ai.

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
