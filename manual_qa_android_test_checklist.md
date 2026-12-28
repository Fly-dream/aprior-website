# Android test access · 28 December 2026

- Pass. Production HTTPS returned the expected privacy and deletion pages and the landing page links both.
- Pass. Chromium checked the homepage and all three routes at 320, 390, 768 and 1280 CSS pixels. All images loaded without horizontal overflow.
- Pass. Invalid email and missing consent returned HTTP 400. Duplicate synthetic submissions redirected to the acknowledgement and created one row. The synthetic row was removed.
- Pass. Private export created a mode 0600 CSV with zero real requests. No messages sent.
- Partial design validity. Responsive browser checks passed. Physical mobile devices and mailbox delivery unverified.
