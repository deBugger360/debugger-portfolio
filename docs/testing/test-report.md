# Test Report

## Summary

| Check | Command | Scope | Result |
|---|---|---|---|
| Backend PHPUnit Suite | `cd backend && php artisan test` | 16 tests, 60 assertions (in-memory SQLite + `RefreshDatabase`) | **Passed** (4.03s) |
| Astro Production Build | `cd frontend && npm run build` | Static build of `src/pages/index.astro` + CSS/assets | **Passed** (1.46s) |

## Backend Test Coverage

- **Unit (`tests/Unit/ExampleTest.php`):** 1 test passed.
- **Feature (`tests/Feature/ExampleTest.php`):** 1 test passed.
- **CMS Models & Publishing (`tests/Feature/CmsModelsTest.php`):** 8 tests passed:
  - `Project` ↔ `Technology` many-to-many relationship & `scopePublished()`
  - `technologies.slug` unique constraint enforcement
  - `Organization`, `Service`, `Testimonial`, `Article` `scopePublished()` & casts
  - `SiteSetting::current()` singleton & JSON/boolean casts
  - Filament `/admin` authentication redirect
  - `HasSlug`, `Ordered`, `publicMediaUrl()`, and `Technology` categorization
- **REST API (`tests/Feature/ApiEndpointsTest.php`):** 4 tests passed:
  - `/api/v1/projects`, `/api/v1/projects/featured`, `/api/v1/projects/{slug}`
  - `/api/v1/technologies`, `/api/v1/organizations`, `/api/v1/services`, `/api/v1/testimonials`
  - `/api/v1/articles`, `/api/v1/articles/{slug}` (404 on drafts/scheduled)
  - `/api/v1/site-settings` structured payload

## Known Limitations & Pending Manual Checks

1. **Local MariaDB/XAMPP Migration:** `php artisan test` runs against in-memory SQLite. Running `cd backend && php artisan migrate` against your local XAMPP MariaDB instance is still pending until XAMPP MySQL is started on `127.0.0.1:3306`.
2. **Browser Visual & Responsive QA:** Automated tests do not verify visual layout or interactive Filament Livewire forms in a browser; manually inspect `http://localhost:4321` and `http://localhost:8000/admin` once XAMPP MySQL is active.

