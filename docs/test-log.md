# Test log

Run on 30 December 2026 by Claude (AI) after the 2.0 redesign: local WordPress Playground, headless Chrome, and a fresh online Playground. Re-run these yourself before relying on them.

| # | Test | Result |
| --- | --- | --- |
| 1 | Fresh online demo | Pass: loads with artwork, menu, fonts and search |
| 2 | Home search for "bullying" | Pass: 2 resources |
| 3 | Combined filters, removing a filter tag, empty result | Pass |
| 4 | Audience page with another audience in the address | Pass: stays on its own audience |
| 5 | Past review date | Pass |
| 6 | Keyboard | **Partial.** 36 tab stops on the homepage show focus; mobile menu closes on Escape. No full manual walkthrough |
| 7 | 1440, 768 and 375 px | Pass: no sideways scrolling on the pages checked. 200% browser zoom not tried |
| 8 | Chrome, Edge, Firefox | **Partial.** Chrome, and Edge for the demo link. Firefox and Safari not tried |
| 9 | External links | **Not all checked.** Click each one by hand |
| 10 | Lighthouse (home, library, a resource, get help) | Accessibility 100, best practices 100, SEO 100, performance 95 to 97. **WAVE and screen reader not tried** |

Also passed: reduced motion shows no animation; sensitive guides are still; menu and filters work without JavaScript; review register and CSV export (8 rows); the homepage opens in the block editor with no invalid blocks.

An automated score does not prove WCAG compliance.

## Fault log

| Symptom | Cause | Fix |
| --- | --- | --- |
| "Menu" button showed on desktop | A later `.ss-button` rule overrode the hide rule | More specific selector |
| "bullying" search returned the CEOP guide | Its text mentioned bullying | Reworded the sentence |
| Homepage links would break in the online demo | Links started with `/`, and Playground serves from a sub-folder | Full site addresses |
| Topic pictures were cut off in circles | The shape cropped the artwork | Arch-shaped window |
