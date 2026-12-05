# Task Understanding — University of Aberdeen WordPress Practical Test

## 1. Summary
I am going to convert the provided University of Aberdeen Figma HTML layout into a responsive classic WordPress theme (`universityofaberdeen`) and build a complete **Programs** module entirely in custom theme code with zero third-party or custom plugins. The module will register a `program` custom post type (`/programmes`) and a hierarchical `program-type` taxonomy (`Undergraduate` and `Postgraduate`), along with custom post meta (`Academic Year`, `Duration`, and a `Content Sections` repeater) managed through a custom-styled React (`@wordpress/element`) admin UI compiled with `@wordpress/scripts`. On the frontend, I will implement conflict-free routing for `/programmes`, `/programmes/undergraduate`, `/programmes/postgraduate`, and `/programmes/{program-slug}`, a reusable accessible Program Card component, and a Program Detail page with a "Register your interest" lead modal and Thank You state. I will also build a WordPress Interactivity API filter bar (`history.pushState` + no-JS link fallbacks) and a unified click-tracking system (`data-track` via one PHP helper) that sends non-blocking beacons to a validated REST endpoint writing JSON Lines logs to a protected `uploads/logs/` directory.

---

## 2. Task Breakdown & Order of Execution (8 Hours)

| Order | Task | Description | Time Estimate |
| :--- | :--- | :--- | :--- |
| **1** | **Repo, Git Workflow & Build Setup** | Set up `main -> uat -> dev -> feature/*` branches, `.gitignore`, `TASK-UNDERSTANDING.md`, and `@wordpress/scripts` build pipeline. | **0.5 hr** |
| **2** | **Content Structure (CPT & Taxonomy)** | Register `program` CPT (`programmes` rewrite slug) and `program-type` taxonomy (`Undergraduate`, `Postgraduate`), plus seed 10+ sample programs (5 UG, 5 PG) with featured images. | **0.75 hr** |
| **3** | **Backend Custom Fields & React UI** | Register REST-enabled meta (`academic_year`, `duration`, `content_sections`) and build a custom-styled `@wordpress/element` metabox with repeater (add, remove, up/down reorder, collapse/expand, Media Library picker) and nonce/capability save checks. | **1.75 hrs** |
| **4** | **Figma Theme Integration** | Port Figma Home page, header/footer, responsive CSS, vanilla JS hero slider, Lead Form popup, and Thank You screen into `universityofaberdeen` (no jQuery). | **1.5 hrs** |
| **5** | **Frontend Routing, Card & Detail Page** | Add conflict-free `/programmes` rewrite rules, dynamic titles/breadcrumbs, reusable shortcode-free Program Card (3/2/1 responsive grid), and Program Detail template (`single-program.php`). | **1.5 hrs** |
| **6** | **Interactivity API Filter** | Implement `/programmes` filter bar (`All`, `Undergraduate`, `Postgraduate`) using `@wordpress/interactivity` (`store()`, `data-wp-*`), REST fetch, `history.pushState`, loading/empty states, and no-JS fallback links. | **0.75 hr** |
| **7** | **Click Tracking & Log File** | Create single PHP `program_track_attr()` helper, instrument all required links/buttons, add delegated `sendBeacon()`/`keepalive` JS listener, and build `POST /wp-json/programs/v1/track` writing `LOCK_EX` JSON Lines logs. | **0.75 hr** |
| **8** | **QA, Export & Documentation** | Verify coding standards, merge PRs (`feature/* -> dev -> uat -> main`), capture 10+ sample log lines, export DB/WXR, and finalize `README.md` (including Plan vs Actual and AI disclosure). | **0.5 hr** |

---

## 3. Architecture & Planned Folder Structure
Per the ground rules (no third-party or custom plugins), **everything lives inside the `universityofaberdeen` classic theme**. PHP modules are separated in `inc/`, reusable markup in `template-parts/`, and modern JS/React/Interactivity source files in `src/` compiled to `build/`.

```text
universityofaberdeen/
├── src/
│   ├── admin/
│   │   ├── index.js                 # @wordpress/element React admin metabox entry
│   │   ├── components/              # RepeaterRow, MediaPicker
│   │   └── admin.scss               # Custom admin UI styles (cards, states, spacing)
│   └── frontend/
│       ├── programs-filter.js       # @wordpress/interactivity store for /programmes
│       └── click-tracker.js         # Delegated [data-track] sendBeacon/keepalive sender
├── build/                           # Compiled JS/CSS assets (committed & noted in README)
├── inc/
│   ├── cpt-programs.php             # CPT 'program' & taxonomy 'program-type'
│   ├── meta-programs.php            # register_post_meta() & metabox nonce/capability save
│   ├── rewrite-routing.php          # Rewrite rules, slug collision prevention, breadcrumbs
│   ├── template-helpers.php         # Shortcode-free program card helper & query helpers
│   ├── tracking-helper.php          # Single program_track_attr() PHP helper
│   ├── rest-programs.php            # Program filter REST endpoint
│   ├── rest-tracking.php            # POST /programs/v1/track + JSONL writer
│   └── seeder.php                   # Helper/WP-CLI command to seed 10 sample programs
├── template-parts/
│   ├── program-card.php             # Reusable card (image, title, academic year, duration only)
│   ├── breadcrumbs.php              # Context-aware breadcrumbs with data-track
│   └── lead-modal.php               # Figma "Register your interest" modal & Thank You view
├── assets/                          # Figma images, frontend CSS, vanilla JS
├── front-page.php                   # Figma Home page
├── archive-program.php              # /programmes & /programmes/{term} listing + filter bar
├── single-program.php               # /programmes/{program-slug} detail page
├── header.php / footer.php
├── functions.php                    # Theme setup, script/style/module enqueues, inc/ loaders
├── package.json                     # @wordpress/scripts build & lint commands
├── .gitignore                       # Excludes node_modules/, *.log, OS/IDE files
├── TASK-UNDERSTANDING.md
└── README.md
```

---

## 4. Technical Approach
- **(a) How I Will Build:** I am using the `universityofaberdeen` Underscores classic theme because the provided Figma HTML/CSS layout relies on structured multi-section templates and a custom modal that translate cleanly to PHP templates (`front-page.php`, `archive-program.php`, `single-program.php`) without block-markup overhead. I will modernize `package.json` to use `@wordpress/scripts` to compile both the React admin metabox (`src/admin/`) and frontend modules (`src/frontend/`) into `build/`, while keeping all frontend interactions in vanilla JS and the WordPress Interactivity API (zero jQuery).
- **(b) Data Tracking:** A single PHP helper, `program_track_attr( $event, $label, $section, $component )`, builds the structured array and returns `data-track="..."` escaped via `esc_attr( wp_json_encode( $data ) )`. A single `document`-level delegated click listener catches clicks on `[data-track]` (including dynamically rendered cards without re-binding), parses JSON inside `try/catch`, and dispatches via `navigator.sendBeacon()` (with `fetch(..., { keepalive: true })` fallback) so navigation is never blocked. On the server, `POST /wp-json/programs/v1/track` strictly validates `type === 'click'`, allowed `event` values (`link`, `button`), sanitized slugs/strings, max payload size, and unknown-key stripping before appending JSON Lines (`timestamp`, `page_url`, sanitized `payload`) with `LOCK_EX` to a non-public `wp-content/uploads/logs/` directory protected by `.htaccess` deny rules and `index.php`.
- **(c) Interactivity API Usage:** On `/programmes`, the filter bar (`All`, `Undergraduate`, `Postgraduate`) and card container use `@wordpress/interactivity` directives (`data-wp-interactive`, `data-wp-on--click`, `data-wp-bind--hidden`, `data-wp-class--is-loading`) powered by `store()`. Clicking a filter tab prevents full-page reload, updates the browser URL via `history.pushState()`, toggles loading and empty states, and fetches matching cards from a custom REST endpoint, while preserving standard `<a href>` URLs so every filter link works natively when JavaScript is disabled.

---

## 5. Assumptions & Reviewer Confirmations
1. **Git Repository Scope (Confirmed):** The Git repository tracks only the `universityofaberdeen` theme directory, with DB/WXR exports shared separately.
2. **Related Program Screen (Confirmed):** Refers to the `/programmes` listing styled to match the Figma design system. No separate related-programmes section is added on the single detail page since the Figma does not show one.
3. **Lead Form Persistence (Confirmed):** Frontend validation + Thank You screen is sufficient; no database storage is needed. The "Enquire now" button opens the modal and fires click tracking.
4. **Log Filename:** The brief mentions both daily log files (`tracking-YYYY-MM-DD.log`) and `uploads/logs/data-track.log`. Defaulting to `wp-content/uploads/logs/data-track.log` with `apply_filters( 'program_tracking_log_path', ... )` so daily rotation can be enabled cleanly.
5. **Public Tracking Endpoint Protection:** Since anonymous visitors must trigger click tracking, `POST /wp-json/programs/v1/track` uses a public `permission_callback` protected by strict JSON schema validation, body size caps, unknown-key stripping, and lightweight transient rate-limiting (without storing raw IPs, emails, or cookies).

---

## 6. Questions Raised Before Coding
1. **Log File Naming:** Should the log file strictly be `wp-content/uploads/logs/data-track.log`, or daily files (`tracking-YYYY-MM-DD.log`) inside `uploads/logs/`?
2. **Git Repository Scope:** Theme-only repo vs full WordPress root? *(Confirmed: Theme-only repo.)*
3. **Related Program Screen:** `/programmes` listing vs detail-page section? *(Confirmed: `/programmes` listing; skip extra detail-page related section.)*
4. **Lead Form Persistence:** Frontend validation + Thank You view vs DB persistence? *(Confirmed: Frontend + Thank You + tracking is sufficient.)*

---

## 7. Risks & Scope Cut Plan
- **Key Risks:**
  1. **Rewrite Rule Collisions:** Avoiding collisions between `/programmes/{term}` (`undergraduate`, `postgraduate`) and `/programmes/{program-slug}` across single posts and archives.
  2. **React Repeater Complexity:** Building smooth reordering and Media Library selection inside a classic metabox using `@wordpress/element` with custom styling.
  3. **Interactivity API REST Rendering:** Ensuring dynamic card updates preserve semantic markup, accessibility, and tracking attributes cleanly.
- **What I Would Cut First if Time Runs Short:**
  1. **Optional Bonus Tasks:** Skip WP-Cron 30-day log cleanup, JSON-LD schema markup, and automated unit tests first to protect 100% completion of core tasks.
  2. **Drag-and-Drop Reordering:** Implement accessible **Move Up / Move Down** buttons in the React repeater instead of drag-and-drop (the brief accepts *"drag or up/down"*).
  3. **REST Fetching in Filter Bar:** If REST template hydration takes too long, fall back to pre-rendered cards toggled via Interactivity API directives (since REST fetching is marked as *Bonus* in Task 7).
