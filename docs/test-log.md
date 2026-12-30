# Test log

Run on 30 December 2026 by Claude (AI) on a local WordPress Playground copy (PHP 8.3, latest WordPress), in a Chromium browser; tests 1 and 8 on the public demo link. Re-run these yourself before relying on them.

| # | Test | Result |
| --- | --- | --- |
| 1 | Open the demo link in a private window | Pass: loaded with content in about 20 seconds in headless Chrome and Edge, fresh profile, no login. Audience page, search and resource page worked. It did not start in the Claude desktop app's built-in browser (service worker error) |
| 2 | Search "bullying" | Pass: 2 resources, both about bullying |
| 3 | Combine filters; empty result | Pass: parents + reporting gives 2; an empty result says what to do |
| 4 | Audience page | Pass: `/teachers/?ss_audience=young-people` still shows teacher resources only |
| 5 | Past review date | Pass: "Overdue" on the resource page and first in the register |
| 6 | Keyboard only | **Partial.** All 26 controls on the library page take focus with a visible outline; mobile menu closes on Escape. No full manual walkthrough |
| 7 | 360, 768, 1440 px and 200% zoom | Pass for sideways scrolling on 9 pages at 360, 720, 768 and 1440 px (720 px stands in for 200% zoom). Real browser zoom not tried |
| 8 | Chrome, Edge, Firefox | **Partial.** Demo link journeys pass in headless Chrome and Edge. Firefox not tried |
| 9 | Follow every link | **Partial.** Internal pages all load. External links not all verified: Childline and NSPCC block automated checks and CEOP shows a CAPTCHA. Click each one by hand |
| 10 | WAVE and Lighthouse | Lighthouse (home, library, one resource): accessibility 100, best practices 100, SEO 100, performance 95 to 97. **WAVE not run** |

Also passed: 8 status-rule checks (`tests/status-test.php`); publishing an empty resource leaves a draft and lists what is missing; CSV export downloads 8 rows and is refused (403) without its security token.

Not measured: the 30-second find and 5-minute publish targets. An automated score does not prove WCAG compliance.

## Fault log

| Symptom | Cause | Fix |
| --- | --- | --- |
| "Menu" button showed on desktop | A later `.ss-button` rule overrode the hide rule | More specific selector |
| "bullying" search returned the CEOP guide | Its text mentioned bullying | Reworded the sentence |
| Homepage links would break in the online demo | Links started with `/`, and Playground serves from a sub-folder | Full site addresses |
