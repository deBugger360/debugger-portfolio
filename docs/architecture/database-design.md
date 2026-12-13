# Database & Content Architecture

This document describes the relational schema, shared model behaviors, publishing rules, and media conventions for the Debugger Portfolio Headless CMS.

## Content Models

| Model | Table | Key Relationships | Publishing Rules | Ordering |
|---|---|---|---|---|
| `Project` | `projects` | `belongsToMany(Technology)` via `project_technology` | `status = 'published'` & `published_at <= now()` | `sort_order`, `id` |
| `Technology` | `technologies` | `belongsToMany(Project)` via `project_technology` | Always public (categorized via `category`) | `sort_order`, `id` |
| `Organization` | `organizations` | — | `status = 'published'` | `sort_order`, `id` |
| `Service` | `services` | — | `status = 'published'` | `sort_order`, `id` |
| `Testimonial` | `testimonials` | — | `status = 'published'` | `sort_order`, `id` |
| `Article` | `articles` | — | `status = 'published'` & `published_at <= now()` | `sort_order`, `id` |
| `SiteSetting` | `site_settings` | — | Singleton (`SiteSetting::current()`) | N/A |

## Shared Model Concerns (`app/Models/Concerns/`)

1. **`Publishable`**
   - Provides `scopePublished(Builder $query)` across `Project`, `Organization`, `Service`, `Testimonial`, and `Article`.
   - Enforces `status = 'published'`.
   - For models with `published_at` in `$fillable` (`Project`, `Article`), also enforces `published_at IS NOT NULL` and `published_at <= now()` to support scheduled publishing.
2. **`Ordered`**
   - Provides `scopeOrdered(Builder $query)` (`orderBy('sort_order')->orderBy('id')`) for deterministic ordering across all listable models.
3. **`HasSlug`**
   - Hooks into Eloquent's `creating` event to auto-populate `slug` from `slugSource()` (`'title'` by default, overridden to `'name'` on `Technology` and `Organization`) whenever `slug` is omitted.
4. **`HasPublicMedia`**
   - Provides `publicMediaUrl(?string $path)` to convert relative `public` disk paths (e.g. `projects/cover.png`) into full URLs via `Storage::disk('public')->url($path)`, while passing through `null` or full `http(s)://` URLs unchanged.

## Media Storage Conventions

- All public CMS uploads (`Project.cover_image`, `Organization.logo`, `Testimonial.avatar`, `Article.cover_image`) use the `public` disk (`backend/storage/app/public`), exposed via `backend/public/storage`.
- Subdirectories are named after the plural resource (`projects/`, `organizations/`, `testimonials/`, `articles/`).

