# Architecture Decision Records (ADRs)

## ADR-001: Headless Monorepo (Laravel 13 + Filament 5 + Astro 7)

- **Context:** The portfolio already had an established vanilla HTML/CSS/JS frontend, and needed a maintainable CMS without sacrificing the existing design.
- **Problem:** Coupling Blade templates to the portfolio would require rewriting the frontend in PHP/Blade and mixing presentation with admin logic.
- **Options Considered:** (1) Traditional Laravel + Blade monolith, (2) Headless Laravel + Filament API consumed by Astro.
- **Selected Approach:** Headless monorepo (`backend/` + `frontend/`) communicating over `/api/v1/*`.
- **Reason:** Clean separation of concerns; Filament provides a full admin UI out of the box while Astro preserves the exact static frontend performance and markup.
- **Consequences:** Requires an API contract (`JsonResource`s) and a frontend rebuild/fetch step when content changes.

## ADR-002: Static Astro Build with Explicit/Webhook Rebuild vs. Always-On SSR

- **Context:** Astro 7 defaults to `output: "static"` (`dist/`).
- **Problem:** Static builds do not automatically reflect CMS edits until rebuilt.
- **Options Considered:** (1) Astro SSR on every request, (2) Static build triggered by a secured deploy hook / CI schedule.
- **Selected Approach:** Static build with a secured deploy hook / scheduled rebuild (documented in `docs/architecture/publishing-workflow.md`).
- **Reason:** Portfolio content changes infrequently, and static HTML delivers maximum performance, zero runtime database load, and resilience even if the backend goes offline.
- **Consequences:** Content updates require a rebuild trigger; future scheduled posts rely on a cron rebuild or manual trigger.

## ADR-003: Shared Model Concerns & Singleton `SiteSetting`

- **Context:** Multiple CMS models (`Project`, `Organization`, `Service`, `Testimonial`, `Article`) share publishing, ordering, slugging, and public media URL logic, while homepage/footer copy is global.
- **Problem:** Duplicating `scopePublished()` and URL helpers across models increases maintenance risk.
- **Selected Approach:** Focused traits in `app/Models/Concerns/` (`Publishable`, `Ordered`, `HasSlug`, `HasPublicMedia`) and a single-row `site_settings` table (`SiteSetting::current()`) edited via a custom Filament `Page`.
- **Consequences:** Consistent query patterns across all controllers with minimal boilerplate.

