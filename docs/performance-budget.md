# Embed Performance Budget

Embeds run on other people's websites, so they must stay light by default.
These are budget targets for this kit, not measured claims about any host
page — measure on the real host page before and after adding an embed.

## The budget

- **No library by default.** The production embed is a lazy-loaded iframe
  (see `examples/iframe-embed.html`). No animation library, framework, or
  tracker is added to the host page.
- **Host snippet stays tiny.** The iframe plus attribution link is the whole
  integration; keep it under roughly 1 KB of HTML.
- **Lazy and reserved.** Always `loading="lazy"`, with a reserved
  `min-height` so the embed does not shift the host page layout (CLS).
- **Animation is opt-in and demo-only.** `examples/animated-result-embed.html`
  shows an optional count-up for a host landing page. It pins anime.js
  3.2.2 (MIT) on cdnjs and loads it on the demo page only — never inside
  the embed or the WordPress shortcode.
- **Reduced motion wins.** If the visitor prefers reduced motion, or the
  CDN fails, show the final value immediately with no movement. The final
  value lives in the HTML, so it is correct with JavaScript off.
- **Animate cheap properties.** Count text or use transform/opacity; do not
  animate width, height, or layout, and keep one animation engine per page.

## Before you ship an animated variant

1. Check the host page with the embed lazy-loaded below the fold.
2. Confirm no layout shift when the iframe loads.
3. Test with reduced motion on and with JavaScript off.
4. Confirm the numbers in the animation, the worked example, and the tool
   page all agree.
