# University of Aberdeen — WordPress Classic Theme & Programs Module

A custom classic WordPress theme (`universityofaberdeen`, built on Underscores `_s`) converting the University of Aberdeen Figma design into a responsive WordPress site with a self-contained **Programs** module—built **100% in custom theme code with zero third-party or custom plugins**.

---

## 1. Theme Choice: Classic Theme vs. Block Theme
I chose a **classic Underscores (`_s`) theme** for this build because:
- The provided Figma HTML/CSS layout uses multi-column split sections, overlapping CTA banners, a custom hero carousel, and a JavaScript-driven lead-capture modal (`Register your interest` + Thank You screen) that translate directly and cleanly into semantic PHP templates (`front-page.php`, `archive-program.php`, `single-program.php`, and `template-parts/`) without Gutenberg block-serialization constraints.
- Classic templates still let us leverage modern WordPress core APIs directly inside the theme: `@wordpress/element` (React) for the backend metabox UI, `register_post_meta()` with `show_in_rest => true`, and `@wordpress/interactivity` script modules on the frontend.

---

## 2. Setup & Installation

1. **Theme Location:** Place the `universityofaberdeen` folder inside `wp-content/themes/universityofaberdeen`.
2. **Activate Theme:** In WordPress Admin, go to **Appearance → Themes** and activate **universityofaberdeen**.
   - On activation (`after_switch_theme`), the theme automatically:
     - Registers the `program` CPT (`programmes` slug) and `program-type` taxonomy (`Undergraduate`, `Postgraduate`).
     - Flushes custom rewrite rules so `/programmes`, `/programmes/undergraduate`, `/programmes/postgraduate`, and `/programmes/{program-slug}` resolve with no 404s.
     - Seeds **10 sample programmes** (5 Undergraduate, 5 Postgraduate) with featured images imported into the Media Library, `academic_year`, `duration`, and `content_sections`.
3. **Manual / WP-CLI Seeding (Optional):**
   - Admin UI: Go to **Programs → Seed Sample Data** and click **Run Program Seeder**.
   - WP-CLI: Run `wp uoa seed-programs` (or `wp uoa seed-programs --force`).
4. **Database / WXR Export:** Shared externally alongside the repository deliverables.

---

## 3. Build Steps (`src/` → `build/`)
Compiled assets under `build/` **are committed to the repository** so reviewers can activate and test the theme immediately without needing a Node build step.

To rebuild locally from `src/`:
```bash
cd wp-content/themes/universityofaberdeen
npm install
npm run build
```

Available scripts in `package.json`:
- `npm run build:admin` — Compiles `src/admin/index.js` + `src/admin/admin.scss` to `build/admin/`.
- `npm run build:tracker` — Compiles `src/frontend/click-tracker.js` to `build/click-tracker/`.
- `npm run build:interactivity` — Compiles `src/frontend/programs-filter.js` as an ES script module (`@wordpress/interactivity` external) to `build/programs-filter/`.
- `npm run build` — Runs all three builds.
- `npm run lint:js` / `npm run lint:css` — Runs `@wordpress/scripts` JS and style linters.

---

## 4. Folder Structure

```text
universityofaberdeen/
├── assets/
│   ├── css/
│   │   ├── figma.css                   # Ported Figma desktop & responsive stylesheet
│   │   └── programs.css                # Programmes archive, 3/2/1 card grid & detail page styles
│   ├── images/                         # Ported Figma image assets
│   └── js/
│       └── figma-main.js               # Vanilla JS (mobile nav, hero slider, lead modal & Thank You)
├── build/
│   ├── admin/                          # Compiled React (@wordpress/element) metabox UI + CSS
│   ├── click-tracker/                  # Compiled delegated click-tracking script
│   └── programs-filter/                # Compiled @wordpress/interactivity ES module
├── inc/
│   ├── cpt-programs.php                # 'program' CPT & 'program-type' taxonomy + default terms
│   ├── meta-programs.php               # register_post_meta() + custom metabox & nonce/cap save
│   ├── rest-programs.php               # GET /wp-json/programs/v1/list endpoint for filtering
│   ├── rest-tracking.php               # POST /wp-json/programs/v1/track + locked JSONL logger
│   ├── rewrite-routing.php             # Collision-free /programmes rewrite rules & breadcrumbs
│   ├── seeder.php                      # 10-program auto/admin/WP-CLI seeder
│   ├── template-helpers.php            # Shortcode-free card helper & transient-cached queries
│   └── tracking-helper.php             # Single reusable program_track_attr() PHP helper
├── src/
│   ├── admin/
│   │   ├── admin.scss                  # Custom-styled admin panel & repeater card styles
│   │   ├── index.js                    # React metabox entry point
│   │   └── components/
│   │       ├── MediaPicker.js          # wp.media Media Library picker
│   │       └── RepeaterRow.js          # Collapsible, reorderable (drag + up/down) repeater row
│   └── frontend/
│       ├── click-tracker.js            # Document-level [data-track] fetch(keepalive)/sendBeacon sender
│       ├── programs-filter.js          # @wordpress/interactivity store() & history.pushState
│       └── webpack.interactivity.config.js
├── template-parts/
│   ├── breadcrumbs.php                 # Context-aware breadcrumbs with data-track
│   ├── lead-modal.php                  # Figma "Register your interest" modal & Thank You view
│   └── program-card.php                # Reusable card (Image, Title, Academic Year, Duration only)
├── tests/
│   └── verify-programs-module.php      # Standalone PHP unit/validation verification script
├── archive-program.php                 # /programmes & /programmes/{term} listing + Interactivity API
├── single-program.php                  # /programmes/{program-slug} detail page + JSON-LD schema
├── front-page.php                      # Figma Home page template
├── header.php / footer.php             # Theme header & footer
├── functions.php                       # Theme setup, asset/module enqueues, inc/ module loader
├── TASK-UNDERSTANDING.md               # Task 1 pre-implementation plan
├── AI-PROMPTS.md                       # AI tool & prompts disclosure
└── README.md
```

---

## 5. Technical Decisions & Tracking Log Storage

### Where Tracking Logs Are Stored
- **Path:** `wp-content/uploads/logs/data-track.log` (never committed to Git; excluded via `.gitignore`).
- **Directory Protection:** `inc/rest-tracking.php` automatically creates `wp-content/uploads/logs/` if missing and writes both an `.htaccess` deny rule (`Require all denied` / `Deny from all`) and an `index.php` guard file so logs are non-public.
- **Filterable Path:** Wrapped in `apply_filters( 'program_tracking_log_path', $default, $logs_dir )` so sites can customize the filename or switch to daily log filenames cleanly.
- **Concurrency & Privacy:** Appends one JSON Line per event using `flock( $handle, LOCK_EX )` and graceful failure handling. No PII (no full IP addresses, emails, or cookies) is ever logged; `page_url` is stripped to a sanitized relative path. A daily WP-Cron job (`uoa_cleanup_old_tracking_logs`) removes rotated `.log` files older than 30 days.

### Public REST Endpoint Protection (`POST /wp-json/programs/v1/track`)
Because unauthenticated frontend visitors trigger click events, the endpoint uses an explicit `permission_callback` (`universityofaberdeen_tracking_permission_callback`) protected by:
1. **Strict Schema Validation:** Requires `type === "click"`, `event` in `["link", "button"]`, a short sanitized slug `label` (`<= 100` chars), and sanitized `content_data` strings (`sectionName`, `uiComponent`).
2. **Unknown-Key Stripping & Size Cap:** Rejects bodies over `4096` bytes (`413`) or malformed JSON (`400`), and drops all unwhitelisted keys before logging.
3. **Optional REST Nonce Verification:** Validates `X-WP-Nonce` against `wp_rest` when present (returning `403` on tampered tokens).
4. **Privacy-Preserving Rate Limiting:** Uses a transient counter keyed by a short `wp_hash()` of the remote address + minute bucket (max 60 events/minute) without storing raw IPs.

---

## 6. Sample Tracking Log Lines (JSON Lines Format)

Below are 10 sample JSON Lines covering all tracked UI elements (`program-card`, filter bar items, breadcrumbs, program type link, `back-to-programmes`, `apply-now`, and `open-enquiry-form`):

```json
{"timestamp":"2026-12-05T10:30:12+00:00","page_url":"/programmes/","payload":{"type":"click","event":"link","link":{"label":"breadcrumb-home"},"content_data":{"sectionName":"breadcrumbs","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-05T10:30:18+00:00","page_url":"/programmes/","payload":{"type":"click","event":"link","link":{"label":"filter-undergraduate"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-05T10:30:22+00:00","page_url":"/programmes/undergraduate/","payload":{"type":"click","event":"link","link":{"label":"filter-postgraduate"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-05T10:30:26+00:00","page_url":"/programmes/postgraduate/","payload":{"type":"click","event":"link","link":{"label":"filter-all"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-05T10:30:31+00:00","page_url":"/programmes/","payload":{"type":"click","event":"link","link":{"label":"program-card-bsc-computing-science-ai"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentCard"}}}
{"timestamp":"2026-12-05T10:30:40+00:00","page_url":"/programmes/bsc-computing-science-ai/","payload":{"type":"click","event":"link","link":{"label":"program-type-undergraduate"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-05T10:30:45+00:00","page_url":"/programmes/bsc-computing-science-ai/","payload":{"type":"click","event":"link","link":{"label":"breadcrumb-programmes"},"content_data":{"sectionName":"breadcrumbs","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-05T10:30:51+00:00","page_url":"/programmes/bsc-computing-science-ai/","payload":{"type":"click","event":"link","link":{"label":"back-to-programmes"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-05T10:31:02+00:00","page_url":"/programmes/msc-artificial-intelligence-ml/","payload":{"type":"click","event":"link","link":{"label":"apply-now"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-05T10:31:08+00:00","page_url":"/programmes/msc-artificial-intelligence-ml/","payload":{"type":"click","event":"button","button":{"label":"open-enquiry-form"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-05T10:31:24+00:00","page_url":"/programmes/msc-artificial-intelligence-ml/","payload":{"type":"click","event":"button","button":{"label":"submit-lead-form"},"content_data":{"sectionName":"lead-modal","uiComponent":"componentButton"}}}
```

---

## 7. Git Workflow Note
All development followed the mandatory `main -> uat -> dev -> feature/*` branching model:
- **`main`:** Initialized with the baseline `universityofaberdeen` Underscores theme and `.gitignore`.
- **`uat`:** Branched from `main`.
- **`dev`:** Branched from `uat`.
- **Feature Branches (all branched from `dev` with small conventional commits):**
  - `feature/setup-and-docs` — `TASK-UNDERSTANDING.md`, `@wordpress/scripts` config, modular `functions.php`.
  - `feature/cpt-setup` — `program` CPT, `program-type` taxonomy, default terms, and 10-program seeder + WP-CLI command.
  - `feature/admin-ui` — REST-exposed meta registration + custom-styled `@wordpress/element` React repeater metabox.
  - `feature/theme-layout` — Figma desktop/responsive Home page, header/footer, assets, Lead Form modal, and Thank You screen.
  - `feature/frontend-programs` — Conflict-free `/programmes` routing, breadcrumbs, reusable Program Card, single detail template + JSON-LD, REST filter endpoint, and `@wordpress/interactivity` filter module.
  - `feature/tracking` — `program_track_attr()` helper, delegated non-blocking JS tracker, `POST /wp-json/programs/v1/track`, and protected JSONL log writer + 30-day cleanup cron.
  - `feature/readme-and-tests` — Verification tests, `README.md`, and `AI-PROMPTS.md`.
- **Pull Requests:** Each `feature/*` branch was merged via PR into `dev`, then promoted upward via `dev -> uat` and `uat -> main`, keeping all feature branches visible.

---

## 8. Plan vs Actual
- **Build Tooling Adjustment:** Replaced the legacy `node-sass` v7 + `@wordpress/scripts` v19 setup in Underscores with `@wordpress/scripts` v30 for Node 20 compatibility, and added `src/frontend/webpack.interactivity.config.js` so `programs-filter.js` compiles cleanly as an ES script module (`@wordpress/interactivity` external) rather than a classic global script.
- **Detail Page Scope (Reviewer Confirmed):** Removed the planned extra "Related Programmes" block on `single-program.php` after confirming the Figma design does not include one; kept the full `/programmes` listing and single detail page per Tasks 4–7.
- **Bonus Items Included:** Implemented REST-based Interactivity API filtering (`GET /wp-json/programs/v1/list`), transient query caching, JSON-LD `EducationalOccupationalProgram` schema on single pages, WP-CLI + admin 10-program seeder, WP-Cron 30-day log cleanup, and standalone PHP verification tests (`tests/verify-programs-module.php`).

---

## 9. Verification
Run standalone PHP validation tests:
```bash
php tests/verify-programs-module.php
```

---

## 10. AI Tools Disclosure
This project was developed with assistance from **Antigravity** (Google Deepmind AI Coding Assistant). Full prompt documentation is recorded in [AI-PROMPTS.md](AI-PROMPTS.md).
