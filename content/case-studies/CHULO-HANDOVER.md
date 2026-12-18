# Chulo — publishing checklist

Body copy is in `chulo.html`. The project template adds the case-summary box and
the testimonial itself, from the fields below — so the body copy must not include
`wp:zaaka/case-summary` or `wp:zaaka/case-quote`, or they render twice. It
doesn't; keep it that way if you edit it.

**Projects → Add project →** paste `chulo.html` via the code editor (⋮ → Code
editor), then set the fields below in the sidebar and the "Case study summary"
box.

Source: `C:\xampp\htdocs\development\AF-all` (the repo README is the only
documentation; everything in the case study is drawn from it). If the case study
is edited in WordPress, mirror the change back into `chulo.html` — the post
content lives in the database, not in this repo.

## Fields

| Field | Value |
| --- | --- |
| Title | Chulo |
| Slug | `chulo` |
| Client | *leave empty — published unnamed, by decision* |
| Our role / What we did | Product, design, mobile and platform engineering |
| Year | 2026 |
| Stack | Expo (React Native) · TypeScript · Supabase (Postgres) · Node and ffmpeg |
| Live URL | `https://chulo.africa` — **read the flag below before setting this** |
| Status | In build |
| The problem | Creators in South Africa, Nigeria and Kenya wait out a payout cycle to be paid into accounts that often don't suit them — and their audiences watch on mobile data bought by the megabyte, so every extra megabyte the app spends is money that was never tipped. |
| The result / Headline outcome | Tipping, the 80/20 split, payout accounts and cash-out running end to end on a double-entry ledger, with a feed that defaults to about 2 MB of data a minute. In build: payments are still in the partner's sandbox. |
| Result figures | *empty — see "Still needed"* |
| Testimonial | *empty* |

`zaaka_role` and `zaaka_outcome` each appear under two labels — "Our role" in the
sidebar and "What we did" in the summary box; "Headline outcome" and "The
result". They are the same field. Set them once.

**Excerpt** (the work grid shows the first 22 words):

> Short and long video for African creators, built for the cost of mobile data
> and three countries' payment rails — a tip reaches the creator in two taps,
> and leaves for a bank account or M-Pesa in minutes.

## Taxonomies

| Taxonomy | Terms | Why |
| --- | --- | --- |
| Discipline | Mobile, Product, Platform | All three exist already. Add Engineering too if you want it to sit beside Uberfi in the discipline archives. |
| Sector | Fintech | Exists. The payments half is the half a buyer in a regulated sector cares about, and it is one of the three sectors `enterprise-positioning.md` recommends narrowing to. |

**Do not create a "Media" or "Creator economy" sector for this.** Same argument
as Xnith: a one-off term cuts against the narrowing to three sectors, and that is
a positioning decision rather than a tagging one.

## Order — this changes the homepage

The homepage grid shows the **first four projects by menu_order ascending**, not
the four most recent. Current orders: Locare 1, Uberfi 2, BuddhaPets 3, Cofifi 4;
Xnith was added after the import file and its order isn't recorded here — check
it before you set Chulo's.

Giving Chulo order 3 puts it on the homepage and pushes one project off. That is
defensible — it is the strongest recent mobile-and-payments proof in the
portfolio, and the homepage currently leads with two e-commerce builds — but it
is your call, not a technical one. Setting a high order (6+) publishes it to
`/work/` without touching the homepage.

## Featured image

`brand/chulo-featured.jpg` (1600×1000, 87 KB) — upload to the Media Library and
set as the project's featured image. The work grid renders from the media item,
not from the file in this repo. `brand/chulo-featured.png` is the lossless
source.

Built from the live chulo.africa hero rather than drawn from scratch, so the
card carries the product's own type, colour and phone mock — but summarised for
a portfolio grid, where a full-page capture reads as a screenshot of somebody
else's website. The navigation bar is removed, the Chulo logo is lifted out of
it and set large above the headline, and the lead paragraph and the two calls to
action are dropped. What stays is the headline, the three claims under it
(low-data default, tips in three currencies, Android first) and the phone mock.

The amounts in the mock — the R20 tip, the KSh 4,850 cash-out — are sample
figures, and the page's own "Sample creator and amounts" caption is kept in
frame deliberately. Nothing in the card claims real traction, which matters
while the project's Result figures are empty.

Rebuild it with `python3 tools/featured/chulo-card.py` (needs `playwright` and
`pillow`) whenever the landing page changes. If the page's markup changes, the
selectors in that script are what breaks: `nav`, `#top`, `.lead`, `.ctas`,
`.pays`, and the `#logo` sprite in the page's inline SVG.

## One flag — the Live URL

**`chulo.africa` currently serves a coming-soon waitlist page, not the app or the
share page.** A visitor who clicks through from the portfolio lands on a signup
form with a headline, a phone mock-up and a WhatsApp-or-email field.

This is the same situation the 12 December review flagged for Cofifi, with one
difference in Chulo's favour: the case study says "In build" and the body ends on
a list of what is still open, so the waitlist page is roughly what a reader is led
to expect. It is still worth a decision rather than a default:

- **Set it** if you are happy for the portfolio to drive signups to the waitlist.
  It is a reasonable call — the page is well built and on-message.
- **Leave it empty** if you would rather a prospect read the case study and
  contact Zaaka than land on a form for a different product. Emptying `Live URL`
  hides the link and leaves the case study intact; put it back on launch day.

Either way, note that `single-project.html` does not currently render `zaaka_url`
at all — that is an open item in `site-review-2026-12.md`, so today the field
changes nothing on the page. Fix that first if the link is meant to be seen.

## Still needed

1. **Result figures.** Nothing here can be invented, and a pre-launch app has few
   honest numbers. The ones that will exist and are worth capturing on launch:
   creators onboarded, median time from tip to money in a creator's account
   (the "minutes" claim, measured), share of viewing served at 240p, and the
   average uploaded megabytes per minute before and after on-device compression.
   That last one is measurable **today** and is the single best figure available
   before launch.
2. **A named quote.** Still empty for every project. A launch creator is the
   natural source for this one.
3. **The client decision.** Published unnamed, the reversible default. If Chulo
   is in fact a Zaaka in-house product, "Zaaka — in-house product" in the Client
   field is the stronger studio claim — it is the same argument
   `client-appeal-strategy.md` makes for Locare — and it can be set the day you
   decide.
