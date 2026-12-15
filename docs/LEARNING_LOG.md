# Learning Log — Debugger Portfolio Headless CMS

This is a chronological record of implementation milestones, architectural concepts, decisions, and lessons learned while building the headless portfolio CMS (Laravel + Filament + Astro).

---

## 2026-12-13 — Repository Audit, `.gitignore` Fix, and Completing `TechnologyResource` & `ProjectsTable`

### What Was Implemented

1. **Repository & `.gitignore` Housekeeping:**
   - Audited the monorepo (`index.html`/`style.css`/`script.js` at root, Laravel 13 + Filament 5 in `backend/`, Astro 7 scaffold in `frontend/`).
   - Updated root `.gitignore` to whitelist `!docs/**/*.md` so documentation and this learning log are tracked by Git despite the root `*.md` ignore rule.
2. **Completed `TechnologyResource`:**
   - Updated `backend/app/Filament/Resources/Technologies/Schemas/TechnologyForm.php` with `maxLength(255)`, `unique(ignoreRecord: true)` validation on both `name` and `slug`, and automatic slug generation when `name` loses focus (`live(onBlur: true)` + `afterStateUpdated`).
   - Updated `backend/app/Filament/Resources/Technologies/Tables/TechnologiesTable.php` to make `name` and `slug` sortable and added a `projects_count` column using `->counts('projects')`.
   - Updated `backend/app/Filament/Resources/Technologies/Schemas/TechnologyInfolist.php` to display linked projects via `TextEntry::make('projects.title')->badge()`.
3. **Polished `ProjectsTable`:**
   - Updated `backend/app/Filament/Resources/Projects/Tables/ProjectsTable.php` to explicitly set `->disk('public')` on `ImageColumn::make('cover_image')`, display `technologies.name` as badges, badge/color-code `status`, and add `SelectFilter::make('status')` and `TernaryFilter::make('is_featured')`.

### Concepts Learned

- **Filament Form Validation vs. Database Constraints:** Having a `->unique()` column in a migration protects data integrity at the database level, but without `->unique(ignoreRecord: true)` on the Filament `TextInput`, submitting a duplicate value causes an unhandled SQL `QueryException` instead of a clean form validation message. `ignoreRecord: true` tells Laravel's validation rule to exclude the current record's ID when editing.
- **Smart Auto-Slug Generation:** Using `if (($get('slug') ?? '') !== Str::slug($old ?? '')) { return; }` ensures the slug updates automatically as you type/blur `name`, *unless* you have manually customized the slug—preventing accidental overwrites.
- **Filament Storage Disks:** Because `backend/.env` sets `FILESYSTEM_DISK=local` (private storage), any `FileUpload` or `ImageColumn` serving public files must explicitly specify `->disk('public')` so URLs resolve through `public/storage`.
- **Eager Count Queries (`counts()`):** Filament's `TextColumn::make('projects_count')->counts('projects')` uses Eloquent's `withCount('projects')` under the hood, avoiding N+1 queries when rendering the table.

### How It Works

- When creating or editing a Technology in `/admin/technologies`, blurring the `name` field triggers a Livewire request that computes `Str::slug($state)` and populates `slug` if it hasn't been manually diverged.
- On save, Laravel validates uniqueness against the `technologies` table while ignoring the current record on updates.
- In `/admin/projects`, `ImageColumn` reads from the `public` disk (`storage/app/public/projects/...`) and `SelectFilter` / `TernaryFilter` append `WHERE` clauses to the Eloquent table query.

### Important Decisions

- **Infolist Badge vs. Dedicated Relation Manager for `TechnologyResource`:** Chose `TextEntry::make('projects.title')->badge()` in `TechnologyInfolist` plus `projects_count` in `TechnologiesTable` instead of generating a separate `ProjectsRelationManager` class, keeping the UI clean and avoiding unnecessary boilerplate since project-technology assignment is already managed on `ProjectForm`.

### Challenges and Solutions

- **`.gitignore` Blocking `docs/`:** The root `.gitignore` had `*.md` with only `!README.md` and `!LICENSE.md` exceptions, which would have silently prevented `docs/LEARNING_LOG.md` from being tracked. Adding `!docs/**/*.md` resolved this cleanly.

### Questions to Revisit

- When we reach Phase 2 (Content Architecture), should `FILESYSTEM_DISK` in `backend/.env` stay `local` (with explicit `->disk('public')` on public media) or switch to `public`?
- How does Filament's `RichEditor` store uploaded inline images (if used) vs. `FileUpload`?

### Useful References

- [Filament Forms — Validation (`unique`)](https://filamentphp.com/docs/5.x/forms/validation)
- [Filament Tables — Counting Relationships](https://filamentphp.com/docs/5.x/tables/columns/text#counting-relationships)
- [Laravel Filesystem — The Public Disk](https://laravel.com/docs/13.x/filesystem#the-public-disk)


---

## 2026-12-13 — Organizations Module (`Organization` Model, Migration, and Filament Resource)

### What Was Implemented

1. **Inspected Original Portfolio (`index.html` `section.client`):**
   - Verified the existing "Projects, Platforms & Organizations I've Worked With" section displays logos (Debug Lab, Ekiti State House of Assembly, Kinplus Technologies, Softicu Technologies) and uses a `reversed-logo` CSS class on light/monochrome logos for dark-mode inversion.
2. **Database Migration (`2026_12_13_225717_create_organizations_table.php`):**
   - Added `name`, unique `slug`, nullable `description`, `logo`, `is_reversed_logo` (boolean, default `false`), `website_url`, `role`, `started_at`, `ended_at`, `sort_order` (default `0`), `status` (default `'draft'`), timestamps, and composite index `['status', 'sort_order']`.
3. **Eloquent Model (`backend/app/Models/Organization.php`):**
   - Configured `$fillable`, `casts()` (`is_reversed_logo` boolean, `started_at` and `ended_at` date), and `scopePublished()`.
4. **Filament Resource (`OrganizationResource`, `OrganizationForm`, `OrganizationsTable`):**
   - Form includes auto-slug generation, unique slug validation, `FileUpload` (`public` disk, `organizations/` directory), `is_reversed_logo` toggle, date pickers, `status` select, and `sort_order`.
   - Table defaults to sorting by `sort_order`, displays `logo` (`disk('public')`), `name`, `role`, `is_reversed_logo` icon, `status` badge, and a `status` filter.

### Concepts Learned

- **Design-Driven Schema Modeling:** Inspecting `index.html` before writing the migration revealed the `reversed-logo` CSS class. Adding `is_reversed_logo` to the `organizations` table lets the headless CMS preserve the exact dark/light-mode logo inversion behavior without hardcoding organization names in Astro.
- **Composite Index for Public Queries:** Indexing `['status', 'sort_order']` supports the common public API query (`WHERE status = 'published' ORDER BY sort_order`).

### Challenges and Solutions

- **Database Migration Blocked by Local MariaDB Auth (`SQLSTATE[HY000] [1698]`):** Running `php artisan migrate` failed with `Access denied for user 'deBugger360'@'localhost'` on `127.0.0.1:3306` (consistent with system MariaDB vs. XAMPP MariaDB noted in the project setup). Migration file and model are ready to run once XAMPP MySQL is active.

### Questions to Revisit

- Which MariaDB instance (XAMPP vs. system MariaDB) should be active on port 3306 during local development?

---

## 2026-12-13 — Services / Capabilities Module (`Service` Model, Migration, and Filament Resource)

### What Was Implemented

1. **Inspected Original Portfolio (`index.html` `section.value-prop`, `section.approach`, `section.skills`):**
   - `section.value-prop` ("Engineering Beyond Websites") presents 3 core capabilities (`Systems Engineering`, `Product Development`, `Platform Thinking`) with an icon and short description.
   - `section.skills` ("Engineering Stack & Capabilities") groups technical stack tags (`Backend Engineering`, `Frontend Engineering`, `Infrastructure & Tools`).
2. **Database Migration (`2026_12_13_230121_create_services_table.php`):**
   - Added `title`, unique `slug`, nullable `short_description`, nullable `full_description`, nullable `icon`, `sort_order` (default `0`), `status` (default `'draft'`), timestamps, and composite index `['status', 'sort_order']`.
3. **Eloquent Model (`backend/app/Models/Service.php`):**
   - Configured `$fillable` and `scopePublished()`.
4. **Filament Resource (`ServiceResource`, `ServiceForm`, `ServicesTable`):**
   - Form includes auto-slug generation on `title` blur, unique slug validation, `icon` identifier input, `short_description` textarea, `full_description` `RichEditor`, `status` select, and `sort_order`.
   - Table defaults to sorting by `sort_order` with `status` badge and `SelectFilter::make('status')`.
5. **Frontend Dev Server:**
   - Started Astro 7 dev server using Node.js `v22.23.5` (with `ASTRO_TELEMETRY_DISABLED=1`) on `http://127.0.0.1:4321`.

### Concepts Learned

- **Separating Services from Technologies:** Per Section 6.8, broader professional capabilities (`Service` — e.g., Systems Engineering, Product Development, Platform Thinking) are kept separate from technical stack items (`Technology` — e.g., Laravel, React, Docker) so neither concept is duplicated.
- **Node Version Management for Astro 7:** Astro 7 requires Node.js `>=22.23.4`. When an older default Node (`v20.19.5`) is first in `PATH`, explicitly prepending `~/.nvm/versions/node/v22.23.5/bin` ensures Astro runs on the supported runtime.

### Challenges and Solutions

- **Astro Telemetry & Sandbox:** Astro's telemetry check tried to create `~/.config/astro` outside the workspace. Setting `ASTRO_TELEMETRY_DISABLED=1` allows `astro dev` to run cleanly inside the sandbox.

---

## 2026-12-14 — Testimonials Module (`Testimonial` Model, Migration, and Filament Resource) + Live Preview Server Fix

### What Was Implemented

1. **Fixed Live Preview Servers (Backend & Frontend):**
   - Restarted both `php artisan serve` (`http://127.0.0.1:8000`) and `astro dev` (`http://127.0.0.1:4321`) outside the terminal sandbox so they bind to host loopback ports and are reachable from the browser.
2. **Inspected Original Portfolio (`index.html` lines 493–500):**
   - Confirmed the Testimonials section is currently commented out (`<!-- Testimonials Section commented out to optimize flow ... -->`) and `assets/images/testimonials/` contains avatar assets.
3. **Database Migration (`2026_12_13_230437_create_testimonials_table.php`):**
   - Added `author_name`, nullable `author_role`, nullable `organization`, `content`, nullable `avatar`, `sort_order` (default `0`), `status` (default `'draft'`), timestamps, and composite index `['status', 'sort_order']`.
4. **Eloquent Model (`backend/app/Models/Testimonial.php`):**
   - Configured `$fillable` and `scopePublished()`.
5. **Filament Resource (`TestimonialResource`, `TestimonialForm`, `TestimonialsTable`):**
   - Form includes `author_name`, `author_role`, `organization`, `FileUpload` (`->avatar()`, `public` disk, `testimonials/` directory), `content` textarea, `status` select, and `sort_order`.
   - Table defaults to sorting by `sort_order` with circular `ImageColumn`, `status` badge, and `SelectFilter::make('status')`.

### Concepts Learned

- **Terminal Sandbox vs. Host Browser Loopback:** Processes started inside a sandboxed shell cannot be reached by the host browser (or reach host services like MySQL on `127.0.0.1:3306`). Running long-lived dev servers with host port binding allows the host browser to connect, while MySQL still requires the active database credentials/service to match `backend/.env`.

---

## 2026-12-14 — Articles Module (`Article` Model, Migration, and Filament Resource)

### What Was Implemented

1. **Inspected Original Portfolio (`index.html` `section.article`):**
   - Observed that articles display a title, excerpt, optional cover illustration (`featured-article`), external link (`dev.to` "Continue reading"), and reaction count (`heart-outline.svg`).
2. **Database Migration (`2026_12_13_231007_create_articles_table.php`):**
   - Added `title`, unique `slug`, `excerpt`, `body`, `cover_image`, `external_url`, `category`, `is_featured`, `reaction_count`, `sort_order`, `status`, `published_at`, `seo_title`, `seo_description`, `canonical_url`, timestamps, and composite index `['status', 'is_featured']`.
3. **Eloquent Model (`backend/app/Models/Article.php`):**
   - Configured `$fillable`, `casts()` (`is_featured` boolean, `published_at` datetime), and `scopePublished()` matching `Project`'s publishing rules.
4. **Filament Resource (`ArticleResource`, `ArticleForm`, `ArticlesTable`):**
   - Form includes auto-slug generation, unique slug validation, `RichEditor` body, `FileUpload` (`public` disk, `articles/`), `external_url`, `is_featured` toggle, `reaction_count`, `published_at` picker, and a collapsed `SEO & Metadata` section.
   - Table includes `ImageColumn` (`disk('public')`), `status` badge, `is_featured` icon, `reaction_count`, and `status`/`is_featured` filters.

### Concepts Learned

- **Supporting Both External & Self-Hosted Articles:** Making `body` nullable and adding `external_url` allows existing `dev.to` articles to be managed in the CMS right away while supporting full self-hosted articles later without schema changes.
- **Collapsible Filament Sections:** Grouping `seo_title`, `seo_description`, and `canonical_url` inside `Section::make('SEO & Metadata')->collapsed()` keeps the main writing form uncluttered.

---

## 2026-12-14 — Homepage / Hero & Global Site Settings (`SiteSetting` + `SiteSettings` Filament Page)

### What Was Implemented

1. **Inspected Original Portfolio (`index.html` `header`, `section.cta-banner`, `footer`):**
   - Identified hero fields (eyebrow, gradient headline, intro, primary/secondary CTAs, micro-line), CTA banner fields, availability indicator (`is_available`, `availability_text`), social links, footer text, and copyright year.
2. **Database Migration (`2026_12_13_231152_create_site_settings_table.php`):**
   - Created a single `site_settings` table storing identity, hero, CTA banner, availability, JSON `social_links`, footer, and SEO defaults.
3. **Eloquent Model (`backend/app/Models/SiteSetting.php`):**
   - Configured `$fillable`, `casts()` (`is_available` boolean, `social_links` array), and `SiteSetting::current()` singleton helper (`firstOrCreate([])`).
4. **Filament Settings Page (`backend/app/Filament/Pages/SiteSettings.php` & `site-settings.blade.php`):**
   - Built a tabbed Filament `Page` (`Hero`, `CTA & Availability`, `Identity & Footer`, `Social Links` `Repeater`, `SEO Defaults`) bound to `data` via `statePath('data')`.

### Concepts Learned

- **Singleton Settings Pattern:** For global site configuration and homepage hero copy, a single-row `site_settings` table accessed via `SiteSetting::current()` avoids creating separate key-value tables or unnecessary CRUD tables for a 1-record entity.
- **Custom Filament `Page` with `Schema`:** Filament v5 `Page` extends `BasePage`, which includes `InteractsWithSchemas`. Defining `form(Schema $schema)` with `->statePath('data')` and calling `$this->form->fill(...)` in `mount()` gives full Filament form validation, `Tabs`, and `Repeater` support on a custom page.

---

## 2026-12-14 — Phase 1g: Backend Feature Tests (`CmsModelsTest`)

### What Was Implemented

- Created `backend/tests/Feature/CmsModelsTest.php` using `RefreshDatabase` (in-memory SQLite per `phpunit.xml`) to verify:
  - All 8 migrations run cleanly together (`users`, `cache`, `jobs`, `projects`, `technologies`, `project_technology`, `organizations`, `services`, `testimonials`, `articles`, `site_settings`).
  - `Project` ↔ `Technology` many-to-many relationship and `technologies.slug` unique constraint.
  - `scopePublished()` filtering across `Project`, `Organization`, `Service`, `Testimonial`, and `Article` (including draft exclusion and future `published_at` exclusion).
  - `SiteSetting::current()` singleton persistence and `array`/`boolean` casts.
  - Filament `/admin` authentication guard (redirects unauthenticated requests to `/admin/login`).

### Concepts Learned

- **`RefreshDatabase` with In-Memory SQLite:** `phpunit.xml` overrides `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:`. This lets `php artisan test` migrate a fresh database on every test run in milliseconds without touching local MariaDB/XAMPP data.

---

## 2026-12-14 — Phase 2: Content Architecture & Data Quality (`Concerns` + `Technology` Categorization)

### What Was Implemented

1. **Shared Model Concerns (`backend/app/Models/Concerns/`):**
   - `Publishable`: unified `scopePublished()` across `Project`, `Organization`, `Service`, `Testimonial`, and `Article` (automatically checking `published_at <= now()` for models with `published_at`).
   - `Ordered`: unified `scopeOrdered()` (`orderBy('sort_order')->orderBy('id')`) across all listable models.
   - `HasSlug`: Eloquent `creating` hook to auto-generate `slug` from `title` (or `name` via `slugSource()`) if omitted outside Filament forms.
   - `HasPublicMedia`: `publicMediaUrl()` helper + accessors (`cover_image_url`, `logo_url`, `avatar_url`) for consistent `public` disk URL resolution.
2. **Technology Categorization:**
   - Added migration `2026_12_13_231541_add_category_and_sort_order_to_technologies_table.php` (`category`, `sort_order`) and updated `TechnologyForm` / `TechnologiesTable` so `Technology` can also power the grouped "Engineering Stack & Capabilities" section without duplicating data.
3. **Architecture Documentation:**
   - Created `docs/architecture/database-design.md` documenting models, relationships, publishing rules, ordering, and media conventions.

### Concepts Learned

- **PHP Traits (`Concerns`) in Laravel:** Extracting repeated query scopes (`scopePublished`, `scopeOrdered`) and model lifecycle hooks (`bootHasSlug`) into `App\Models\Concerns` keeps models DRY without introducing inheritance hierarchies.
- **Eloquent `boot{TraitName}()` Convention:** Laravel automatically calls `bootHasSlug()` on any model using `HasSlug`, allowing traits to register `static::creating(...)` listeners cleanly.

---

## 2026-12-14 — Phase 3: REST API Development (`/api/v1`)

### What Was Implemented

1. **Laravel API Resources (`backend/app/Http/Resources/`):**
   - Created `ProjectResource`, `TechnologyResource`, `OrganizationResource`, `ServiceResource`, `TestimonialResource`, `ArticleResource`, and `SiteSettingResource`.
2. **Versioned API Controllers (`backend/app/Http/Controllers/Api/V1/`):**
   - Created read-only controllers for all 7 content modules, applying `->published()->ordered()` and eager-loading `technologies` on `ProjectController`.
3. **API Routing (`backend/routes/api.php` & `backend/bootstrap/app.php`):**
   - Registered `/api/v1/*` routes with `[a-z0-9-]+` slug constraints and wired `routes/api.php` in `bootstrap/app.php`.
4. **API Feature Tests & Documentation:**
   - Added `backend/tests/Feature/ApiEndpointsTest.php` and `docs/architecture/api-architecture.md`.

### Concepts Learned

- **API Resource Transformation (`JsonResource`):** Returning Eloquent models directly from controllers risks leaking internal columns (`status`, timestamps, or future fields). `JsonResource` acts as an explicit contract between Laravel and Astro.
- **`whenLoaded()` for Relationships:** `TechnologyResource::collection($this->whenLoaded('technologies'))` prevents accidental N+1 queries by only serializing relationships that were explicitly eager-loaded via `->with('technologies')`.

---

## 2026-12-14 — Phase 4: Astro Frontend Integration

### What Was Implemented

1. **Preserved Original Assets, CSS, and Interactions:**
   - Copied `assets/` to `frontend/public/assets/`, `style.css` to `frontend/src/styles/portfolio.css` (updating relative `assets/` URLs to `/assets/`), and `script.js` to `frontend/public/scripts/portfolio.js` (enhancing the typewriter to read `data-text` from the CMS hero headline).
2. **Central API Client (`frontend/src/lib/api.js` & `frontend/.env.example`):**
   - Implemented `fetchPortfolioData()` to fetch all 7 `/api/v1/*` endpoints in parallel with graceful fallback to `fallbackData` when the API is unavailable or unseeded.
3. **Modular Astro Components (`frontend/src/components/` & `src/pages/index.astro`):**
   - Built `HeroHeader`, `Organizations`, `Capabilities`, `SelectedWork`, `ApproachPhilosophy`, `SkillsStack`, `ArticlesSection`, `TestimonialsSection`, `NowPlaying`, and `FooterSection`, preserving all original CSS classes, animations, theme toggle, and responsive behavior.

### Concepts Learned

- **Build-Time / SSR Data Fetching in Astro Frontmatter:** Code inside `--- ... ---` in `index.astro` runs on the server/build step (`await fetchPortfolioData()`), keeping API calls out of client-side JavaScript bundles while rendering clean HTML.
- **Graceful Degradation:** Returning `fallbackData` when `fetch()` fails or collections are empty prevents broken builds or blank pages if the backend is offline during frontend work.

---

## 2026-12-14 — Phase 5: Publishing & Rebuild Workflow + ADRs

### What Was Implemented

- Documented the static rebuild & deploy-hook workflow, security implications, and failure-handling strategy in `docs/architecture/publishing-workflow.md`.
- Recorded architectural decisions (ADR-001 through ADR-003) in `docs/decisions/architecture-decisions.md`.

### Concepts Learned

- **Static Rebuild vs. SSR Trade-Offs:** Static Astro output (`output: "static"`) gives zero-latency HTML and immunity to backend downtime, at the cost of needing a deploy hook or scheduled CI rebuild when CMS content changes.
- **Deploy Hook Security:** Deploy hook URLs are bearer secrets; they must stay in `.env`, never be exposed to client JS, and be triggered asynchronously or explicitly by authenticated admins so rapid edits don't flood CI builds.

---

## 2026-12-14 — Phase 6: Quality Assurance, Deployment Guide, and Project Completion

### What Was Implemented

- Ran the full Laravel test suite (`16 tests, 60 assertions` passed) and Astro production static build (`1.46s` passed).
- Created `docs/README.md` (documentation index, production deployment checklist, and backup/recovery notes) and `docs/testing/test-report.md`.

### Concepts Learned

- **Automated vs. Manual Verification:** Automated tests (`RefreshDatabase` + `astro build`) prove schema integrity, API contracts, and build health, while visual design preservation and live database connectivity still require manual verification in the target environment.

---

## 2026-12-14 — CI/CD Pipeline for Namecheap Backend (`.github/workflows/deploy-backend.yml`)

### What Was Implemented

- Created `.github/workflows/deploy-backend.yml` with two jobs:
  1. `test`: installs Composer dependencies and runs `php artisan test` against SQLite `:memory:`.
  2. `deploy` (`needs: test`): installs `--no-dev --optimize-autoloader` dependencies, syncs `backend/` to Namecheap via `rsync` over SSH (excluding `.env`, `storage/`, `public/storage`, `tests/`), and runs `migrate --force`, `storage:link`, and cache optimization remotely.
- Created `docs/architecture/deployment-cicd.md` documenting GitHub Secrets and one-time Namecheap cPanel setup.

### Concepts Learned

- **Test-Gated Deployments (`needs: test`):** Putting `deploy` behind `needs: test` ensures failing migrations or API regressions never reach production.
- **Stateful Exclusions in `rsync --delete`:** Using `--delete` keeps production clean of deleted files, so `.env`, `storage/`, and `public/storage` *must* be excluded to avoid wiping production credentials or uploaded images.
