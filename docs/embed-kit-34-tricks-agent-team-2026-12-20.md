# Calculator Embed Kit — 34 Researched Tricks, Keywords and Agent Team Rules

Owner-approved 2026-12-20. Researched first on Google (items 1–18), then on
YouTube (items 19–34), then locked here with keywords and the full working
rules. Public text is English-only; owner reporting stays in the owner's own
language (Roman Urdu, "aap").

Honesty boundary, locked: the small visible "Powered by tooljethub.com"
attribution always stays, with a branded anchor and `rel="nofollow"` in
distributed code — never a keyword-rich dofollow anchor, never removal as a
growth trick. Results are never email-gated (an optional next step after the
result is fine). No "hundreds of backlinks" or conversion-multiplier claims
as guarantees. A plain iframe fallback is mandatory; script-only embeds are
rejected.

Live today: widget builder https://tooljethub.com/calculator-widgets/ and
the ROAS embed https://tooljethub.com/embed/roas-calculator/ (noindex).
More widgets ship by observed demand, never claimed before they are live.

## Google — items 1–18

1. **Smart script + plain iframe fallback.** Offer the one-line script
   embed for auto-height and customisation, and always a plain iframe
   version too, so platforms that strip scripts (Google Sites, locked-down
   editors, some LMS/CMS roles) can still embed the calculator.
2. **Auto-height with postMessage + ResizeObserver.** The embed reports its
   height to the host; the host checks the sender origin, answers a
   ping-back handshake, and guards against height loops (ignore tiny or
   repeating changes) so the page never jumps or grows forever.
3. **Lazy-load before the viewport, reserve the height.** Start loading
   when the widget is ~400px from the viewport and reserve its space up
   front, so embedding a calculator never causes layout shift (CLS) on the
   host page.
4. **Facade/preview option above the fold.** Where a widget sits high on the
   page, show a light preview first and load the real iframe on click or
   when it nears the viewport — the host's LCP stays theirs, not ours.
5. **Accessible iframe, always.** Every iframe carries a clear English
   `title`; inside, keyboard focus is visible, every input has a label, and
   the result is announced (aria-live) so screen-reader users hear the
   answer, not silence.
6. **Sandbox and allow: only what the calculator needs.** Test and write
   down the minimum sandbox tokens and `allow` features; a calculator
   needs no camera, microphone, geolocation or payment permissions, so it
   never asks for them.
7. **Framing allowed on the embed route only.** `/embed/<slug>/` may be
   framed by anyone; the rest of the site keeps
   `frame-ancestors`/X-Frame-Options protection so tool pages cannot be
   clickjacked or mirrored.
8. **`noindex, indexifembedded` + canonical to the tool page.** The thin
   embed endpoint never competes in search; its canonical points to the
   full calculator page, which keeps the ranking, guide and FAQ.
9. **Powered-by attribution: small, visible, branded, nofollow.** One
   honest branded anchor ("Powered by tooljethub.com") that a reader can
   see and a host is proud to keep — never keyword-rich anchor text, never
   hidden, never removed to chase links.
10. **oEmbed discovery.** An oEmbed link + endpoint so pasting the tool URL
    into WordPress, Ghost or similar editors turns into the widget
    automatically — zero code for the host.
11. **Name each platform's real blocker in the guide.** WordPress
    role/security-plugin script stripping, Wix fixed-height boxes, Shopify
    Custom Liquid, Squarespace JavaScript plan limits, Google Sites plain
    iframe only — the guide solves the actual failure, not a generic one.
12. **Builder with live desktop + mobile preview.** Compact/full variants,
    width control, transparent background option and a colour-contrast
    warning before copy — the host sees exactly what visitors will see.
13. **Prefill from URL/data attributes.** Default values, currency and
    heading come from the embed code, so a host article's worked example
    starts inside the widget with the same numbers as the text around it.
14. **Lightweight embed page.** No ads, no tracking, no cookies in the
    embed; if third-party localStorage is blocked, fall back to in-memory
    state instead of breaking.
15. **Privacy-safe analytics.** Measure origin+path referrer only, UTM on
    the Powered-by link, and copy/calculate events via postMessage — never
    depend on third-party cookies to prove the widget works.
16. **Featured widgets per niche, ready for outreach.** For each niche: a
    preview image, a live demo and ready-to-paste code in one place — a
    page a site owner can act on in a minute, not just a directory list.
17. **Builder page schema that matches visible text.** WebApplication +
    FAQ schema on the builder/hub page, identical to what visitors read.
    There is no separate "Calculator" schema type — never invent one, and
    never add an "offers" price-0 block.
18. **One versioned loader for many widgets.** A single loader script
    handles every widget on a page, survives being included twice, and
    exposes a `scan()`-style refresh for single-page apps that swap content
    without reloading.

## YouTube — items 19–34

19. **Responsive or fixed height — with phone preview before copy.** The
    builder asks the choice explicitly and shows the phone rendering first;
    most embed breakage is discovered on mobile after publishing.
20. **Lazy loading, sandbox and permissions as separate switches.**
    Explain each in one plain line; defaults are the minimum the
    calculator needs, advanced hosts can tighten further.
21. **"Use a Custom HTML/embed block" warning beside the code.** If the
    pasted code shows as text, the host used a paragraph/text block — say
    so right where they copy, before they give up.
22. **Paste-a-link embed + WordPress shortcode.** Pasting the normal tool
    link creates the embed where the platform supports it, and WordPress
    gets `[tooljet_calculator slug="..."]` for widget areas and builders.
23. **Separate tabs per platform.** Gutenberg, Elementor and Shopify steps
    live in their own tabs with their own screenshots — one mixed mega-guide
    helps nobody mid-install.
24. **WordPress block/plugin option.** Pick the calculator from a searchable
    list inside the editor and publish — no code handling for non-technical
    site owners.
25. **Match the host's branding.** Background, button, title and final
    result message colours/fonts follow the host site (editable hex +
    picker), while the small Powered-by line stays visible and honest.
26. **Preview → Save → copy flow, made explicit.** Desktop + mobile preview
    first, "Save" finalises the code, then copy — hosts never paste a
    half-configured snippet and blame the widget.
27. **Save layout, colours and fonts, then verify live.** After copying,
    the guide's last step is always: refresh the live page, change an
    input, confirm the result — embed proven on the host, not assumed.
28. **Lazy placeholder with reserved space.** The placeholder holds the
    widget's exact height and swaps in the iframe as it approaches the
    screen, so surrounding text never jumps.
29. **Never blindly lazy-load an above-the-fold widget.** Check LCP/CLS in
    field data, not only a lab score; a hero-position calculator loads
    eagerly or as a facade (item 4).
30. **Verify the postMessage sender origin.** Height and event messages are
    accepted only from the real embed origin — otherwise any page could
    send the widget fake messages.
31. **Wix height set by hand — publish the recommended height.** Wix boxes
    do not auto-resize; the Wix guide states the recommended box height
    next to the code so nothing is cut off.
32. **Result first, optional next step after.** Show the full result
    immediately; a lead/next-step option may follow it, but the answer is
    never locked behind an email form.
33. **Events to GTM/GA4 via a postMessage listener.** Calculate/copy events
    reach the host's analytics through a documented listener snippet, tested
    in DebugView — hosts keep widgets they can measure.
34. **Simple, beautiful widget, then relevant outreach.** Nobody embeds an
    ugly neon box; a clean widget that matches the host page earns embeds,
    then outreach goes to genuinely relevant sites with the niche demo
    (item 16) — honest value first, never paid or spam links.

## Keywords

Use naturally in README, docs, the builder page and platform guides — one
primary keyword per page/doc, stuffing banned, honesty labels always win
over SEO.

- **Core:** calculator widget for website, free calculator widget,
  embeddable calculator, embed calculator on website, calculator embed
  code, website calculator widget, add calculator to website.
- **Platform:** embed calculator wordpress, calculator shortcode wordpress,
  shopify calculator widget, wix calculator embed, squarespace calculator
  widget, webflow calculator embed, blogger calculator widget.
- **Niche calculators:** roas calculator widget, profit margin calculator
  embed, break even calculator widget, cpm cpc ctr calculator embed,
  ecommerce calculator widget, saas metrics calculator widget.
- **Customisation:** customizable calculator widget, calculator widget
  colours, white label calculator widget, responsive calculator embed,
  auto height iframe embed, lazy load iframe widget.
- **SEO/AEO/GEO:** calculator widgets for backlinks (honest attribution
  only), embeddable tools for blogs, interactive calculator for seo,
  ai recommended calculator widget.

## Agent + subagent division (locked)

Work is divided by main-agent role; each agent splits its work into small
parts and **every part gets its own subagent** — as many subagents as
parts. One writer at a time on shared files.

| Agent | Owns | Example subagent parts |
|---|---|---|
| Coordinator | Sequence, queue, owner questions, final report | one subagent per repository/batch |
| Research | Google first, then YouTube; competitor/niche study | one subagent per source/topic |
| Embed engineering | Loader, iframe fallback, auto-height, sandbox, oEmbed, WordPress block/shortcode | one subagent per feature/platform |
| Builder & design | Builder UI, previews, colours/branding, platform guide tabs | one subagent per platform/variant |
| SEO/AEO/GEO | Keywords, title/meta, FAQ = schema, canonical/noindex, internal links, indexing | one subagent per page/surface |
| Outreach | Niche featured widgets, demos, honest relevant-site outreach | one subagent per niche |
| Professional testing | Independent of builders; point-by-point live test | one subagent per checklist area |

## All working rules (locked, owner-approved)

- **Never stop before complete.** Small parts, quality first; on a
  limit/block report immediately (proven cause only, never invented),
  keep other parts moving, auto-resume from verified state after reset
  without being asked. Never stop silently; a local file is never
  "live/fixed" before push + read-back. Owner-caught mistakes enter
  rules + testing the same day.
- **Complete structure, everything clean and user-friendly.** Title +
  short description at top, working tool/builder immediately below,
  guide/FAQ below that; no empty sections, no overlap, no broken
  links/pictures, perfect alignment like the older ToolJet tools,
  desktop + mobile checked. Text reads human-written — no robotic tone,
  no repeated lines — and gives real value an AI would recommend.
- **Ask the owner before visible changes.** Before changing a profile,
  cover, thumbnail or design, show 2–3 professional samples and ask;
  apply only the owner's selection. Ask what to change and what to
  optimise; report ranking/viral chances honestly — factors that help,
  never a guarantee. Ranking is Google's/platform's decision.
- **Full optimisation where the website is touched.** Technical +
  on-page + off-page SEO + AEO + GEO, and Google Search Console /
  Hostinger / Bing Webmaster / WordPress errors removed — backup first,
  one writer, purge, live-verify; destructive changes need evidence +
  owner approval; never touch a performing page.
- **Testing loop.** On apparent completion, one full point-by-point test
  (files + live state, desktop/mobile, numbers/links/design, pre-push
  secret scan, GitHub read-back). Anything incomplete → fix → check →
  check again until everything passes, telling the owner re-testing is
  in progress meanwhile.
- **Final report only when complete and testing passes:** what was
  missing, what was changed, what was broken, what was fixed, exact
  counts, done / live-verified / still-owed kept separate. Report in
  the owner's own language (Shahaab: Roman Urdu, "aap"); public
  repository text stays English-only. Wording is "200+" until the owner
  fixes a final tool number.
- **Safety:** no secrets in repo, logs or chat; keys only through secure
  entry; official routes only; no spam, paid links or limit
  circumvention; account safety beats every shortcut.

## Apply checklist (testing agent, point by point)

- [ ] Script embed and plain iframe fallback both install and calculate
- [ ] Auto-height works, origin-checked, no height loop, no CLS jump
- [ ] Lazy-load/facade correct above and below the fold; field LCP/CLS ok
- [ ] Iframe title, labels, keyboard focus, aria-live result verified
- [ ] Sandbox/allow minimal; framing only on `/embed/` route
- [ ] Embed endpoint noindex + canonical to full tool page
- [ ] Powered-by visible, branded, nofollow; result never email-gated
- [ ] Builder previews (desktop/mobile), colours/contrast, save→copy flow
- [ ] Platform guides match reality (WordPress/Shopify/Wix/Squarespace/…)
- [ ] Numbers agree: defaults = worked example = FAQ = host prefill
- [ ] Keywords natural, one primary per page; schema = visible text
- [ ] Secret scan clean; push read back from GitHub and matched
