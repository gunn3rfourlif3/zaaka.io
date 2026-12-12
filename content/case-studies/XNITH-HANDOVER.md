# Xnith — published

**Live since 4 November 2026: https://zaaka.io/work/xnith/**
Post ID 9175, featured image media ID 9177, slug `xnith`.

`xnith.html` remains the source of the body copy. If it is edited here, the
change has to be pasted into the post — the post content lives in the database,
not in this repo.

## What is set

| Field | Value |
| --- | --- |
| Client | *empty — published unnamed, by decision* |
| Our role | Data architecture, platform and build |
| Year | 2026 |
| Stack | PostgreSQL 16, TypeScript, Node |
| Live URL | *empty — the app is behind a login* |
| The problem | set |
| Headline outcome / The result | *empty* |
| Result figures | *empty* |
| Testimonial | *empty* |
| Discipline | Engineering, Platform |
| Sector | *none set — see below* |

The summary block therefore renders "the problem" and "what we did" only. It
hides the rest rather than showing empty frames, which is the intended
behaviour.

Featured image: a designed card, not a screenshot — 4,488 cells, one per ward,
with three structural figures. No ward data appears in it, deliberately. The
source that generated it is `brand/xnith-featured.png`.

## Still outstanding

### 1. Result figures — capture them on 4 November

The case study currently ends on how it was built. These are what let it end
on what it did, and most cannot be reconstructed afterwards:

- **Peak write rate actually observed**, against the ~1,070/s the capacity work
  predicted. Whichever way it lands, it is the best figure available.
- **Stations reporting**, as a count and as a share of the register.
- **Time from first report to first dashboard read.**
- **Alerts fired, and how many led to an intervention.** A blind station found
  at 10:00 and staffed by 12:00 is the story the case study is built around.
- **Uptime across 07:00–21:00**, and any incident with its duration.
- **Screenshots of the live command view, for the record** — evidence behind
  any figure quoted, not for publication.

Add them in two places: the **Result figures** field (`figure | label`, one per
line, real numbers only) and a closing section in the body. Paste this at the end
of the post's content, in the code editor. (The summary box and testimonial come
from the project template; never paste those blocks into the body, or they
render twice.)

```html
<!-- wp:heading --><h2 class="wp-block-heading">On the day</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>REPLACE — what happened between 07:00 and 21:00 on 4 November, in the plainest available terms. The predicted peak was about 1,070 writes a second on one database; say what it actually was. Say how many stations reported, how many alerts led to someone being sent somewhere, and whether it stayed up. If something broke, say that too — a case study that admits one failure and explains the recovery is read as more credible than one that claims none.</p><!-- /wp:paragraph -->
```

Mirror the same text back into `xnith.html` so this repo stays the source.

### 2. Sector taxonomy — deliberately left unset

Every other project carries a sector. None of the existing terms fits, and
creating one would put a public label on the domain. That is a positioning
decision, not a tagging decision: `enterprise-positioning.md` recommends
narrowing to three sectors (property and proptech, financial services and
payments, professional services), and a one-off term for this project cuts
against that. Decide it with the narrowing, not before.

### 3. A named quote

Still empty for every project. The engagement ending is the natural moment to
ask.

### 4. The client name

Published unnamed — the reversible default. A name can be added the day it is
agreed; an association, once published, cannot be withdrawn from anyone who has
already seen it. Naming a political client attaches Zaaka to that party for
every other prospect who reads the portfolio. Worth revisiting deliberately
once the engagement is finished, and if it is named, agreed in writing first.
