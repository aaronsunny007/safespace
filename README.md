# SafeSpace

A small WordPress resource hub that shows one thing: safeguarding content can be kept accurate and current. Every resource has an owner, a source, a review date and a review status that is calculated, never typed.

SafeSpace is an independent portfolio demonstration. It is not a support service and is not connected to INEQE or any safeguarding organisation.

[![22-second SafeSpace promo: the homepage, resource library, an overdue resource and the review register](docs/promo/safespace-promo.gif)](docs/promo/safespace-promo.mp4?raw=true)

[Download the video with sound effects (MP4, 4 MB)](docs/promo/safespace-promo.mp4?raw=true)

## Try it

[Open the demo in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/aaronsunny007/safespace/main/blueprint.json). It runs in your browser and gives you a private copy, signed in as administrator. The link works only while this repository is public.

The review register is under **Resources → Review register**.

## Screens

| Homepage | Phone |
| --- | --- |
| <img src="docs/screenshots/home.webp" alt="SafeSpace homepage" width="520"> | <img src="docs/screenshots/home-mobile.webp" alt="Homepage on a phone" width="180"> |

| Resource library | Resource page |
| --- | --- |
| <img src="docs/screenshots/library.webp" alt="Resource library filtered by bullying" width="400"> | <img src="docs/screenshots/resource.webp" alt="A resource page with source and review details" width="400"> |

## What is in version 2.0

- Its own identity: logo, favicon, colours, type and original illustrations
- Homepage with search, three audience paths, topic discovery, featured guidance and a source trail
- Resource library: keyword search with audience, topic and type filters, removable filter tags and shareable addresses
- Resource pages with artwork, review details, related guidance and support contacts
- Review register with overdue, due soon and current resources, and CSV export
- A resource with a missing required field is kept as a draft
- Works without JavaScript; motion respects the reduced-motion setting
- Eight demonstration resources, one deliberately overdue

Review dates are demonstration data. The guidance has not been verified by a safeguarding professional.

## How it is built

| Folder | Holds |
| --- | --- |
| `safespace-core/` | Plugin: resource type, fields, status rules, search, cards, topic and featured shortcodes, register, export, banner |
| `safespace-theme/` | Child theme of Hello Elementor: templates, styles, script, artwork, fonts |
| `tools/make_art.py` | Draws the artwork |
| `blueprint.json` | Sets up the Playground demo |

The homepage is ordinary blocks and shortcodes, so its words, featured resources and artwork can be changed in the page editor.

**Not used:** the Elementor page builder (only its free Hello Elementor theme is the parent), ACF, Yoast SEO and animation libraries.

## Run it locally

```
npm install -g @wp-playground/cli
node tests/local.js
```

Then open http://127.0.0.1:9400. Start-up fails if the status-rule tests fail.

## Not built yet

Staff-only area, learning module, installable mobile version, data feed, contact form, print layout, more resources, Figma wireframe, walkthrough video.

More: [test log](docs/test-log.md) · [AI log](docs/ai-log.md) · [style guide](docs/style-guide.md) · [asset sources](docs/assets.md)

## Licence

Code and artwork: GPL-2.0-or-later. The fonts are under the SIL Open Font Licence (see `safespace-theme/fonts/`).
