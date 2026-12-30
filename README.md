# SafeSpace

A small WordPress resource hub that shows one thing: safeguarding content can be kept accurate and current. Every resource has an owner, a source, a review date and a review status that is calculated, never typed.

SafeSpace is an independent portfolio demonstration. It is not a support service and is not connected to INEQE or any safeguarding organisation.

[![22-second SafeSpace promo: the homepage, resource library, an overdue resource and the review register](docs/promo/safespace-promo.gif)](docs/promo/safespace-promo.mp4?raw=true)

[Download the video with sound effects (MP4, 4 MB)](docs/promo/safespace-promo.mp4?raw=true)

## Try it

[Open the demo in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/aaronsunny007/safespace/main/blueprint.json). It runs in your browser and gives you a private copy, signed in as administrator. The link works only while this repository is public.

The review register is under **Resources → Review register**.

## What is in version 1

- Homepage and three audience pages (Teachers, Parents, Young people)
- Resource library: keyword search combined with audience, topic and type filters
- Resource pages with summary, source, owner, review dates, status and related resources
- Review register with overdue, due soon and current resources, and CSV export
- A resource with a missing required field is kept as a draft
- Get help page, demonstration banner on every page, no comments or forms
- Eight demonstration resources, one deliberately overdue

## How it is built

| Folder | Holds |
| --- | --- |
| `safespace-core/` | Plugin: resource type, fields, status rules, search, register, export, banner |
| `safespace-theme/` | Child theme of Hello Elementor: header, footer, styles, resource page |
| `blueprint.json` | Sets up the Playground demo |

The content lives in the plugin, so it survives a change of theme.

**Not used:** Elementor (the audience pages are ordinary WordPress pages with a shortcode), ACF and Yoast SEO. Version 1 does the fields and page descriptions in its own code.

## Run it locally

```
npm install -g @wp-playground/cli
node tests/local.js
```

Then open http://127.0.0.1:9400. Start-up fails if the status-rule tests fail. In LocalWP, copy the two folders into `wp-content`, install Hello Elementor, activate both, then run `wp eval-file wp-content/plugins/safespace-core/demo/seed.php`.

## Not built yet

Version 2: staff-only area, learning module, installable mobile version, data feed, contact form, print layout, up to 24 resources. Also outstanding: Figma wireframe, walkthrough video.

More: [test log](docs/test-log.md) · [AI log](docs/ai-log.md) · [style guide](docs/style-guide.md)

## Licence

Code: GPL-2.0-or-later. The Inter and Manrope fonts are under the SIL Open Font Licence (see `safespace-theme/fonts/`).
