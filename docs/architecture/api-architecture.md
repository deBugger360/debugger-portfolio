# REST API Architecture (`/api/v1`)

All public portfolio content is served read-only over JSON from `backend/routes/api.php` (prefixed with `/api/v1`). Responses are transformed using Laravel `JsonResource` classes (`app/Http/Resources/`) and filtered using `scopePublished()` and `scopeOrdered()`.

## Endpoints

| Method | Endpoint | Description | Notes |
|---|---|---|---|
| `GET` | `/api/v1/projects` | List published projects | Supports `?featured=true`; includes `technologies` |
| `GET` | `/api/v1/projects/featured` | List published featured projects | Ordered by `sort_order` |
| `GET` | `/api/v1/projects/{slug}` | Single published project | `slug` constrained to `[a-z0-9-]+`; 404 if draft/future |
| `GET` | `/api/v1/technologies` | List technologies | Ordered by `sort_order`; includes `category` |
| `GET` | `/api/v1/organizations` | List published organizations | Ordered by `sort_order`; includes `is_reversed_logo` |
| `GET` | `/api/v1/services` | List published services/capabilities | Ordered by `sort_order` |
| `GET` | `/api/v1/testimonials` | List published testimonials | Ordered by `sort_order` |
| `GET` | `/api/v1/articles` | List published articles | Ordered by `sort_order` |
| `GET` | `/api/v1/articles/{slug}` | Single published article | `slug` constrained to `[a-z0-9-]+`; 404 if draft/future |
| `GET` | `/api/v1/site-settings` | Global settings & homepage copy | Returns `identity`, `hero`, `cta`, `availability`, `social_links`, `footer`, `seo` |

## Security & Error Handling

- Only published records (`status = 'published'` and `published_at <= now()` where applicable) are queried.
- Internal fields (e.g., `status`, `created_at`, `updated_at`) are omitted by `JsonResource` classes.
- `bootstrap/app.php` configures `$exceptions->shouldRenderJsonWhen(...)` for `api/*` so 404s and errors return JSON rather than HTML.

