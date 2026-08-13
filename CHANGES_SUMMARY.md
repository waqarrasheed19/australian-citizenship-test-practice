# Stage 1 — Changes Summary
Australian Citizenship Test Practice — citizenshiptestpractice.com.au

Stage 1 scope, per your instructions: question database/schema, starter
question bank, practice engine, server-side scoring, mock test engine
(20-question/45-minute/5-Australian-Values format), correct scoring/pass
rules, results page, basic responsive UI.

---

## What was built

### Database (11 tables total; Stage 1 uses 6, the rest are empty and ready for Stage 2/3)

- `question_categories` — the 4 official test categories (Australia and Its
  People; Democratic Beliefs, Rights and Liberties; Government and the Law;
  Australian Values), with the Values category flagged so the mock test
  engine knows to always draw exactly 5 questions from it.
- `questions` — 112 practice questions, `status` field (active/disabled/
  draft) so you can retire or stage questions without deleting them,
  `difficulty` and `source` fields for future filtering.
- `test_attempts` / `test_answers` — every practice session and mock test
  is a row here, with per-question answers recorded individually. This is
  the audit trail the scoring engine reads from — nothing about a result
  is trusted from the browser, everything is recalculated from these rows.
- Six more tables (`users`, `email_verifications`, `password_resets`,
  `mistakes`, `bookmarks`, `user_progress`, `payments`) exist now, empty,
  so Stage 2/3 can build on top without any schema changes.

### Question bank

112 questions, written in original wording, grounded in the publicly
available official booklet *Australian Citizenship: Our Common Bond*
(Dept. of Home Affairs — confirmed Creative Commons Attribution 4.0
licensed, fetched directly from the department's own site). Every
question is labeled in the database as "based on official study material,"
never presented as an official exam question.

| Category | Questions |
|---|---|
| Australia and Its People | 34 |
| Democratic Beliefs, Rights and Liberties | 20 |
| Government and the Law | 32 |
| Australian Values | 26 |
| **Total** | **112** |

This is enough to make randomization meaningful (a mock test won't draw
the same 20 questions every time) without spending Stage 1 building the
entire eventual bank, per your instruction.

### Practice engine

- Pick one category or mix all four; choose 10/20/30 questions
- Each question answered one at a time with instant server-scored
  feedback (correct/incorrect + explanation) before moving to the next
- Results page: score, category-by-category breakdown, full answer review

### Mock test engine

- Always exactly 20 questions, always exactly 5 from the Australian Values
  category, remaining 15 randomized across the other three
- 45-minute timer, enforced server-side (see Security section below —
  this was actually tested adversarially, not just built and assumed)
- No feedback shown during the test — matches the real test's format
- Question grid lets you jump between questions and see which are answered
- Pass rule implemented exactly as specified: ≥75% overall **AND** all 5
  values questions correct. Missing either condition fails the test, even
  if the other is comfortably met.
- Results page shows the pass/fail outcome, a visual pass-bar with the merged
  ≥75% threshold marked, a 5-dot "values gate" showing which of the 5 were
  right or wrong, and a clarifying message for the specific case where
  someone clears 75% but still fails because of a missed values question
  (this is the single most counterintuitive part of the real test's rule,
  so the UI calls it out explicitly rather than leaving someone confused
  by a "fail" next to a 95%)

### Design

Followed the brief's constraints exactly (light mode only, white/blue/
black/red/grey, blue as primary action colour, red reserved for wrong
answers and warnings, green for correct/pass) while avoiding a generic
template look — a serif/sans pairing for some institutional weight
appropriate to a civics test, and a "pass bar" component (a threshold
indicator with the 75% line marked and the values gate shown as discrete
pass/fail dots rather than folded into one blended percentage) used
consistently across the homepage, results pages, and mock test intro,
since that rule is the one thing this whole product is organized around.

---

## Bugs found and fixed during testing

Flagging these specifically because they were genuinely wrong at first and
only surfaced through actual end-to-end testing, not code review — worth
knowing about even though they're now fixed.

### 1. Question bank answer-letter distribution (content bug)

While testing the practice flow by hand, guessing "b" for every question
scored 10/10 in the Values category. Checked the full bank: **68% of all
112 questions had "b" as the correct answer**, with 0% on "d" — I'd fallen
into a lazy pattern while writing the seed data, consistently placing the
right answer in the second slot. This would have made the practice test
meaningfully guessable, undermining the whole point of it.

Fixed by writing a one-time rebalancing script that shuffles each
question's four options into a new random order (updating which letter is
marked correct to match), leaving the actual question/answer content
untouched. Verified afterward: distribution is now roughly even (20-33 per
letter), and re-tested the "guess the same letter every time" scenario —
it now scores close to the ~25% chance would predict, not 100%.

### 2. Seed data character encoding corruption (data bug)

The corrected question bank was exported as a new canonical seed file
(`database/seed_questions.sql`) via `mysqldump`. On the first attempt,
every em-dash (—) in the file came out as a garbled multi-byte sequence.
Traced this to how the *original* seed files had been loaded into MySQL in
the first place: the `mysql` CLI's default connection charset wasn't
explicitly set to UTF-8 when the `.sql` files were loaded, so it silently
misread the UTF-8 bytes and re-encoded them, corrupting 25 rows in the
live database.

Reproduced the bug on a throwaway test database to confirm the exact cause
(loading without `--default-character-set=utf8mb4` reproduces it every
time), fixed the 25 corrupted rows directly, and confirmed the fix by
loading the corrected seed file into a **completely fresh database** using
only the documented command — 112 questions, correct answer-distribution,
correct em-dashes, all verified from scratch. The requirement is now
called out explicitly in `DEPLOYMENT.md` and in the seed file's own header
comment so it can't be silently lost later.

Separately confirmed this was **only a CLI-loading issue**, not an
application bug — the live PHP app connects via PDO with `charset=utf8mb4`
already set on every connection, and I verified with a direct write-then-
read test that content typed through the actual application handles UTF-8
correctly. So this won't recur through any future admin panel — it was
specific to the one-time manual data-loading step.

### 3. URL routing (three interacting bugs)

`/practice` was redirecting to `/practice/` instead of loading directly.
Root cause turned out to be three separate things compounding:
- Apache's own automatic directory-trailing-slash behavior was firing
  before my custom rewrite rules got a chance to run
- My `.htaccess` rule order had the generic `.php`-stripping rule ahead of
  the specific `index.php`-to-`/` rule, so `index.php` was matching the
  generic pattern first and redirecting to `/index` instead of `/`
- I'd created both a `practice.php` file and a `practice/` directory at the
  same URL level, which is an inherent naming collision

Fixed by disabling Apache's automatic slash behavior, reordering the
rewrite rules so specific cases are checked first, and restructuring so
each section lives at `sectionname/index.php` inside its own directory
with no colliding file. Verified every combination afterward: `/practice`,
`/practice/`, `/practice.php`, `/practice/session`, `/practice/
session.php` (with query strings preserved through the redirect),
`/index.php`, and a nonexistent URL — all resolve to the right place.

### 4. API endpoints going through the same `.php`-stripping rule (bug caught before it shipped)

The clean-URL rule that strips `.php` from public page URLs was also
catching `/api/practice.php`, redirecting it to `/api/practice`. This
matters specifically because the practice/mock-test JavaScript calls these
endpoints with `POST` requests carrying a JSON body — a 301 redirect on a
POST can drop the request body or change the method depending on the
client, which would have silently broken every answer submission. Fixed by
excluding `/api/` from the `.php`-stripping rule, since API endpoints
aren't meant to be pretty browser-bar URLs anyway.

### 5. Mobile layout gaps (caught during a deliberate final review pass)

Several homepage and practice-setup sections used hardcoded inline
`grid-template-columns` (3 and 4 fixed columns) with no mobile breakpoint,
which would have forced cramped multi-column layouts on a phone screen —
a direct miss against the spec's mobile-responsiveness requirement. Moved
these into proper CSS classes with breakpoints that stack to 1-2 columns
under 780px. I want to flag a limitation honestly here: I verified this
structurally (the CSS rules are correct and the pages still render) but
did **not** visually confirm it on an actual narrow viewport, since this
environment has no headless browser available — worth a quick look on a
real phone or browser dev tools before considering it fully signed off.

---

## What was tested, and how

**Automated test suite** (`tests/test_scoring_logic.php`, runnable any time
with `php tests/test_scoring_logic.php`): 40 assertions covering category
setup, mock test assembly (exactly 20 questions, exactly 5 values, no
duplicates), practice scoring math, and — most importantly — two
adversarial pass/fail scenarios: a mock test scoring 95% that still fails
because 1 of 5 values questions was wrong, and a mock test with a perfect
5/5 on values that still fails because overall was only 70%. Both
correctly fail, confirming the two-condition pass rule is genuinely
independent, not one condition silently overriding the other.

**Manual end-to-end testing over real HTTP** (not just the isolated test
suite): full practice and mock test flows run through actual page loads
and API calls, including:
- Confirmed the API never sends `correct_answer` in the question payload
  before an answer is submitted
- Confirmed a second anonymous session cannot read or answer another
  session's in-progress attempt (gets "Attempt not found")
- Confirmed mock test mode gives zero feedback during the test (unlike
  practice), matching the real test's format
- Backdated a mock test's start time by 46 minutes directly in the
  database and confirmed the server independently rejects further answers
  based on its own elapsed-time calculation — a client can't extend time
  by lying about how much has passed
- Ran the passing scenario (18/20, 5/5 values) and the two failing
  scenarios (95% but 4/5 values; 70% but 5/5 values) all the way through
  to the rendered results page, confirming the pass-bar colour, badge
  text, and 5-dot values gate all display correctly for each case
- Confirmed an incomplete/abandoned attempt viewed via its results URL
  shows a graceful "not found" message rather than crashing on missing data
- Confirmed cross-type access is blocked (a practice attempt ID can't be
  viewed via the mock test results page and vice versa)
- Tested malformed input across the API (invalid JSON, wrong HTTP method,
  unknown actions, an answer letter outside a-d) — all fail gracefully
  with appropriate status codes, nothing leaks a stack trace, and genuine
  errors are logged server-side per the spec's error-handling requirement

**What was explicitly checked and found already correct:** friendly error
pages when the database is unreachable (returns a proper 500 with no raw
PHP error exposed); every PHP file passes `php -l` syntax linting; no
duplicate answer-option text within any question after the rebalancing
script ran.

---

## Known gaps / things to look at before Stage 2

1. **Mobile layout — structurally fixed, not visually confirmed.** See bug
   #5 above. Worth a real look on a phone or in browser dev tools.
2. **Navigation links to unbuilt pages.** The header/footer link to
   `/pricing`, `/blog`, `/login`, `/faq`, etc. — these are Stage 2-4 work
   and currently 404 gracefully. This is expected, not a bug, but flagging
   so it's not mistaken for something broken during your review.
3. **This sandbox environment needed MySQL/Apache restarted several times**
   after periods of inactivity during the build — this is a property of
   the development sandbox, not the application. It's mentioned in case
   you notice references to it in the build process, but it has no bearing
   on how the app behaves on real, persistent hosting.
4. **Database credentials for local testing.** The `.env` used during this
   build is a development-only file with a placeholder password and is not
   part of the deliverable — you'll set real credentials per
   `DEPLOYMENT.md` section 3.1.

---

## Before you review

1. Read `DEPLOYMENT.md` and get the database + `.env` set up on whatever
   you're using to preview this (a local PHP/MySQL setup, or a staging
   host)
2. Load the schema and seed data in the documented order, **with the
   charset flag**
3. Walk through the smoke test in `DEPLOYMENT.md` section 4
4. Take a look at the mobile layout specifically, given the caveat above
