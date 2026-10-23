# Xnith — publishing checklist

Body copy is in `xnith.html`. It opens with `wp:zaaka/case-summary` and ends
with `wp:zaaka/case-quote`; both render from post meta, so they look empty in
the editor until the fields below are set.

**Not ready to publish.** See "Hold until after 4 November" at the bottom —
this is a timing decision, not an unfinished draft.

## Fields

**Projects → Add New →** paste `xnith.html` via the code editor, then set the
sidebar fields.

| Field | Value |
| --- | --- |
| Client | **Decide.** Drafted with no client named — see below. |
| Our role | Data architecture, platform and build |
| Year | 2026 |
| Stack | PostgreSQL 16, TypeScript, Node |
| Live URL | **Leave empty.** The app is behind a login; a prospect clicking through lands on a sign-in form. |
| The problem | A ground operation across 23,699 voting stations reports on paper and by phone, which means the places that have gone quiet are the last ones anyone hears about — and on election day a problem found at 16:00 is no longer a problem that can be fixed. |
| Headline outcome | **After the election.** |
| Result figures | **After the election.** |

## Still needed

1. **A featured image**, 1600×1000, as with the others — the work grid renders
   from the featured image, so without one the project shows as an empty card.
   The obvious candidate is the station map or the command view, which means
   screenshotting a dashboard full of real ward data. Use the synthetic seed,
   not live data, and check the frame for station names before it goes up.
2. **Result figures.** Cannot exist before 4 November. This is the one project
   where that gap closes on a known date.
3. **A named quote.** Still empty for all projects; the slot has been in the
   theme since v1.5.0.

## The client question

The case study names no client. That is the reversible default: a name can be
added the day it is agreed, and an association, once published, cannot be
withdrawn from anyone who has already seen it.

Worth deciding deliberately rather than by omission, because this one is not
like a coffee roastery. Naming a political client attaches Zaaka to that party
in the eyes of every other prospect who reads the portfolio — including the
ones who would not otherwise have asked. That may be a trade worth making.
It is not one to make silently.

If the client is named, get it agreed by them in writing first.

## Hold until after 4 November

The system goes live for an election on **4 November 2026**, with drills on the
29th and 31st. Three reasons not to publish before then:

1. **It describes a live operation to anyone who reads it.** The case study
   explains what the campaign can see, how quickly, and where its ground
   reporting is thin. Twelve days out, that is useful to people other than
   prospects.
2. **There is nothing to point at yet.** The case study currently ends on how
   it was built. After the 4th it can end on what it did on the day, which is
   the half that persuades anyone deciding whether to hire.
3. **The claims are not yet proven.** The capacity reasoning and the
   boundary-vintage handling are good engineering, but on 4 November they stop
   being arguments and become results — or they do not, and the copy needs
   changing before it is ever public.

Publishing on, say, 10 November costs a week and turns a build story into a
proof story. The draft is ready either way.
