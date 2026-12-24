# Plan: Aprior project landing

## Goal

Make `aprior.ai` a project page that explains the product. Use the mobile app’s light graphic style. Do not paste app screens onto the page. Send people to the stores.

## Plan

- Keep the site in the `aprior.ai` folder.
- Explain the product the way other finance landings do: promise, problem, how it works, capabilities, assistant, download.
- Use app tokens, cards, and the Aprior mark. No phone mockups of Now, Spend, Aprior, Plan, or Pots.
- Link Google Play and the App Store.

## Done

- The landing is a product story page in the app’s light style.
- App screen mockups were removed.

## Not done / deferred

- Public Google Play listing for `com.financialtimemachine.mobile` returned Not Found on 2026-12-23. A Play testing URL exists and asks for Google sign-in.
- Public App Store listing by bundle id was not found.

## How to verify

```bash
cd /home/alex/financial_adviser/aprior.ai
python3 -m http.server 4173
```

Open the page on desktop and phone widths. Confirm there are no app screens, and that the store buttons open the store URLs.

## Links

- Cleo: https://web.meetcleo.com/
- Copilot Money: https://www.copilot.money/
- Monarch: https://www.monarch.com/
