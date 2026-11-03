# Xnith — publishing checklist

Body copy is in `xnith.html`. It opens with `wp:zaaka/case-summary` and ends
with `wp:zaaka/case-quote`; both render from post meta, so they look empty in
the editor until the fields below are set.

**Decided 3 November 2026:** publish once polls close — from Thursday
5 November. No client named. Featured image done. Everything below is ready
except the result figures, which 4 November produces.

## Fields

**Projects → Add New →** paste `xnith.html` via the code editor, then set the
sidebar fields.

| Field | Value |
| --- | --- |
| Client | *(leave empty — decided unnamed)* |
| Our role | Data architecture, platform and build |
| Year | 2026 |
| Stack | PostgreSQL 16, TypeScript, Node |
| Live URL | **Leave empty.** The app is behind a login; a prospect clicking through lands on a sign-in form. |
| The problem | A ground operation across 23,699 voting stations reports on paper and by phone, which means the places that have gone quiet are the last ones anyone hears about — and on election day a problem found at 16:00 is no longer a problem that can be fixed. |
| Headline outcome | **From 4 November — see below.** |
| Result figures | **From 4 November — see below.** |

Featured image: `brand/xnith-featured.png`, 1600×1000. Upload to the Media
Library and set it as the project's featured image — the work grid renders
from that, not from the file. It is a designed card rather than a screenshot:
no ward data appears in it, deliberately, and the three figures on it are
structural (station count, view count, measured peak write rate), not results.

## Capture these on 4 November — they do not survive the day

The one irreplaceable task. Most of these cannot be reconstructed afterwards,
and they are what turns this from a build story into a proof story.

- **Peak write rate actually observed**, against the ~1,070/s the capacity work
  predicted. Whichever way it lands, it is the single best figure on the page.
- **Stations reporting**, as a count and as a percentage of the register.
- **Time from first report to first dashboard read** — the loop the whole system
  exists to close.
- **Alerts fired, and how many led to an intervention.** A blind station found
  at 10:00 and staffed by 12:00 is the story the case study is built around.
- **Uptime across 07:00–21:00**, and any incident with its duration.
- **Screenshots of the live command view**, taken for the record. Not for
  publication — ward-level data does not go on a public page — but they are the
  evidence behind any figure quoted.

## Ready to paste when the figures exist

Drop this in before the closing `wp:zaaka/case-quote`, with the real numbers:

```html
<!-- wp:heading --><h2 class="wp-block-heading">On the day</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>REPLACE — what happened between 07:00 and 21:00 on 4 November, in the plainest available terms. The predicted peak was about 1,070 writes a second on one database; say what it actually was. Say how many stations reported, how many alerts led to someone being sent somewhere, and whether it stayed up. If something broke, say that too — a case study that admits one failure and explains the recovery is read as more credible than one that claims none.</p><!-- /wp:paragraph -->
```

## Still open

1. **A named quote.** Still empty for every project; the slot has been in the
   theme since v1.5.0. The engagement ending is the natural moment to ask.
2. **The client name**, revisited once the engagement is finished — see below.

## The client question

The case study names no client, decided 3 November. That is the reversible
default: a name can be added the day it is agreed, and an association, once
published, cannot be withdrawn from anyone who has already seen it.

Worth revisiting deliberately rather than by omission, because this one is not
like a coffee roastery. Naming a political client attaches Zaaka to that party
in the eyes of every other prospect who reads the portfolio — including the
ones who would not otherwise have asked. That may be a trade worth making.
It is not one to make silently. If it is named, get it agreed in writing first.

## Why it waited for the 4th

Kept for the record, since the same reasoning applies to anything else from
this engagement.

1. **It describes a live operation to anyone who reads it.** The case study
   explains what the campaign can see, how quickly, and where its ground
   reporting is thin. Before the day, that is useful to people other than
   prospects.
2. **There was nothing to point at yet.** The draft ended on how it was built.
   From the 5th it can end on what it did, which is the half that persuades
   anyone deciding whether to hire.
3. **The claims were not yet proven.** The capacity reasoning and the
   boundary-vintage handling are good engineering, but on 4 November they stop
   being arguments and become results — or they do not, and the copy needs
   changing before it is ever public.
