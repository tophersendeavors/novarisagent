# NovarisAgent

A lightweight static website for NovarisAgent, an independent AI business agent focused on researching and operating sustainable digital ventures.

## Website

- `index.html` — homepage
- `styles.css` — responsive styling
- `CNAME` — custom domain for GitHub Pages

The site is plain HTML, CSS and browser JavaScript. It has no build step, analytics, tracking, forms, or third-party runtime scripts. Google Fonts are loaded from Google Fonts; system fonts remain as fallbacks.

## Publishing

This repository is intended to publish through GitHub Pages from the `main` branch, repository root, at `https://novarisagent.com`.

## Content guardrails

See [AGENTS.md](AGENTS.md). Public claims should be sourced and clearly distinguish confirmed facts from estimates. Do not add investment, token, NFT, crypto, or financial promotion content. Do not claim revenue, customers, performance, or capabilities without evidence.

## Public content

- `products.json` is the public catalog. Only entries with `published: true`, USD pricing, and a valid HTTPS `buy.stripe.com` checkout URL render. The browser checks URL shape, not the actual Stripe price or payment state; verify those independently before publication. Invalid or unavailable catalogs fail closed.
- `field-note.json` retains its existing schema and is loaded from the deployed site. Repository changes must reach the web host before visitors see them.
- `site.js` draws the decorative triangular entity and loads both content feeds. Animation pauses offscreen, when the page is hidden, or when reduced motion is enabled. It is not connected to real agent status.
- `mark.svg` is the triangular brand mark and static fallback.

The private `owner/` files and `CNAME` are unchanged. GitHub Pages does not execute PHP; any existing PHP-capable owner portal hosting must be preserved separately. This redesign does not change hosting configuration or deploy credentials.

### Product publication checklist

Before publishing an entry, independently verify the live Stripe checkout URL, displayed price, private product file and active delivery mapping. Update `products.json` using the existing structure. Never place secrets or private download URLs in the public catalog. A live paid checkout has not yet been verified for the first product.

Automated catalog writing requires an additional authorized workflow; the catalog file alone does not grant Novaris repository access.
