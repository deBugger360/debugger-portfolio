# Publishing & Rebuild Workflow

Because the Astro frontend (`frontend/`) currently builds in **static output mode** (`output: "static"` in `astro.config.mjs`), content changes saved in Filament (`/admin`) are stored in MariaDB immediately, but the public static HTML is only updated when Astro rebuilds.

## Recommended Approaches

### 1. Explicit Deploy Hook (Recommended for Production)

When content is ready to go live (publishing a project/article, updating settings, or unpublishing):

1. A private deploy hook URL (e.g., Vercel Deploy Hook or GitHub Actions `repository_dispatch` webhook) is stored in `backend/.env` (`FRONTEND_DEPLOY_HOOK_URL`), **never** committed to Git or exposed in public APIs.
2. An authenticated admin action in Filament (e.g. a "Publish Site" action or queued listener on published model changes) sends an HTTP `POST` request to the deploy hook.
3. The hosting/CI platform runs `npm run build` in `frontend/`, fetching the latest `/api/v1/*` data and deploying the updated static bundle atomically.

### 2. Scheduled Rebuild (Fallback / Scheduled Posts)

For posts with a future `published_at` timestamp, a daily or hourly CI cron job (`schedule` in GitHub Actions) triggers a rebuild so scheduled content goes live without manual intervention.

## Security & Operational Implications

- **Secret Protection:** Anyone with a deploy hook URL can trigger builds (potential DoS or quota exhaustion). Keep the URL strictly in `.env` and behind Filament's `Authenticate` middleware.
- **No Synchronous Blocking:** Never block a Filament form save waiting on a remote webhook; use a short timeout, queued job (`ShouldQueue`), or an explicit "Trigger Rebuild" button.
- **Debouncing:** Rapidly editing multiple items should not fire 10 concurrent builds. An explicit "Rebuild Site" action or a debounced/queued job avoids wasted CI minutes.
- **Media & Image Updates:** Uploaded images are served from Laravel's `public/storage` disk. Replacing an image in Filament generates a new filename, so rebuilt HTML points to the new URL without stale CDN cache issues.
- **Failure Handling:** Log the HTTP status code and response body in `storage/logs/laravel.log`. If a rebuild fails, the previous static deployment remains live (atomic rollback/zero downtime), and the admin can retry once the issue is resolved.

