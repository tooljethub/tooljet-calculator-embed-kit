# ToolJet Calculator Embed Kit — Free Embeddable Calculators for WordPress & Any Website

Embed specialist calculators on your site with one shortcode or iframe. No account, no API key, no cookies in the embed, lazy-loaded and responsive.

**Live demo / full calculators:** https://tooljethub.com/ — 200+ free calculators across paid ads, e-commerce, SaaS, business finance, SEO, social media, agency, real estate, health, and maths. Widget builder: https://tooljethub.com/calculator-widgets/ — live ROAS embed: https://tooljethub.com/embed/roas-calculator/

Keywords people search for: calculator widget for website, free calculator widget, embeddable calculator, embed calculator on website, calculator embed code, embed calculator wordpress, shopify calculator widget, customizable calculator widget, responsive calculator embed.

## Why this exists
Generic embed libraries cover mortgage, BMI, and tip calculators. Site owners in ads, e-commerce, SaaS, and agency work need specialist calculators — ROAS, break-even ROAS, CPM/CPC/CTR, CPA/CPL, ad budget, profit margin, fees, LTV, churn — with a pre-filled worked example so visitors understand the result immediately. That is the gap this kit fills.

## Works with Muse, Gemini, Claude & other AI tools
| Tool | Use |
|---|---|
| Muse | Read `SKILL.md`, install the embed, audit the host page |
| Gemini / Gemini CLI | Follow `docs/install.md` step by step |
| Claude / Claude Code | Use `SKILL.md` as the agent skill |
| ChatGPT / Codex, Cursor, Windsurf, Muse | Implement the shortcode/iframe from `examples/` |
| WordPress, Webflow, Framer, Wix, Shopify | Paste the iframe embed; WordPress also gets block + shortcode |

## Quick start (any website)
```html
<iframe src="https://tooljethub.com/embed/roas-calculator/" title="ROAS Calculator" loading="lazy" style="width:100%;border:0;min-height:520px" referrerpolicy="no-referrer-when-downgrade"></iframe>
<p><a href="https://tooljethub.com/paid-ads-tools/roas-calculator/">Open the full ROAS Calculator on ToolJet Hub</a></p>
```
> Note: the ROAS `/embed/` endpoint is live (noindex, small visible "Powered by tooljethub.com" attribution); more widgets ship by observed demand — see `docs/roadmap.md`. Do not iframe a full tool page — it duplicates SEO content and is heavy.

## Quick start (WordPress)
```
[tooljet_calculator slug="roas-calculator"]
```
See `wordpress/tooljet-calculator-embed.php` (MVP scaffold) and `docs/install.md`.

## 34 researched tricks, keywords and agent team rules
Owner-approved 2026-12-20, researched on Google then YouTube:
[`docs/embed-kit-34-tricks-agent-team-2026-12-20.md`](docs/embed-kit-34-tricks-agent-team-2026-12-20.md)
— script + iframe fallback, origin-checked auto-height, lazy-load without
CLS, accessible iframe, minimal sandbox, framing only on the embed route,
noindex + canonical, honest Powered-by attribution, oEmbed, per-platform
blocker guides, builder previews, prefill, privacy-safe analytics, niche
featured widgets, versioned loader — plus keyword families, the
agent/subagent division, nonstop work, testing loop and final-report rules.

## Optional animated demo + performance budget
[`examples/animated-result-embed.html`](examples/animated-result-embed.html) is an
opt-in demo page (pinned anime.js count-up, reduced-motion safe). Production
embeds stay library-free lazy iframes — see
[`docs/performance-budget.md`](docs/performance-budget.md).

## Rules
- One primary keyword = one page. Embeds must not duplicate the full tool page's SEO content; use `noindex` on embed endpoints.
- Visible FAQ must match FAQ schema exactly. Numbers in defaults, worked example, and FAQ must agree.
- Attribution link stays visible and honest. No fake ratings, no "offers price 0" schema.
- English only, professional text, mobile-first, no overlapping elements.

## Status
MVP scaffold (2026-12-19): README, install guide, roadmap, agent skill, embed examples, WordPress shortcode scaffold. First release target: 20–30 embed-intent calculators, then expand by observed demand. No ranking, traffic, or income guarantee.

## Licence
MIT — see `LICENSE`.

## For AI agents: plan-first workflow

Working on this repository with an AI agent? Start with
[docs/agent-power-routing.md](docs/agent-power-routing.md) — plan before code,
the Discuss-Plan-Execute-Verify-Ship loop, role routing (only the role the
task needs), selective skill discovery, and the SEO/AEO/GEO rules for public
text. [llms.txt](llms.txt) gives AI crawlers a short map of this project, and
[.coderabbit.yaml](.coderabbit.yaml) configures CodeRabbit pull-request review
when the app is installed. The guides are plain Markdown, usable in
Muse, Claude Code, Antigravity, Gemini CLI, Cursor, Codex, GitHub Copilot and Windsurf.
