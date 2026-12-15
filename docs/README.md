# Debugger Portfolio — Headless CMS Documentation

## Documentation Index

- [LEARNING_LOG.md](./LEARNING_LOG.md) — Chronological record of implementation milestones, concepts learned, and decisions.
- [Database & Content Architecture](./architecture/database-design.md) — Models, relationships, shared `Concerns`, publishing rules, and media storage conventions.
- [REST API Architecture](./architecture/api-architecture.md) — `/api/v1/*` endpoints, response contracts, and security rules.
- [Frontend Architecture](./architecture/frontend-architecture.md) — Astro 7 component structure, central API client (`src/lib/api.js`), and fallback behavior.
- [Publishing & Rebuild Workflow](./architecture/publishing-workflow.md) — Static rebuild strategy, deploy hooks, and failure handling.
- [CI/CD Deployment to Namecheap](./architecture/deployment-cicd.md) — GitHub Actions SSH/rsync pipeline, secrets, and cPanel setup.
- [Architecture Decision Records](./decisions/architecture-decisions.md) — Key architectural decisions and trade-offs.
- [Test Report](./testing/test-report.md) — Automated verification results and known limitations.

## Production Deployment & Environment Checklist

### Backend (`backend/`)

1. Set production `.env` values:
   - `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://api.yourdomain.com`
   - `DB_CONNECTION=mysql` with production MariaDB/MySQL credentials
   - `FILESYSTEM_DISK=public` (or keep `local` since all CMS uploads explicitly use `disk('public')`)
2. Install dependencies & run migrations:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan migrate --force
   php artisan storage:link
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   ```
3. Ensure `backend/storage/app/public` is backed up alongside the MariaDB database (`mysqldump`), since uploaded project/organization/testimonial/article images live there.

### Frontend (`frontend/`)

1. Set `PUBLIC_API_BASE_URL=https://api.yourdomain.com/api/v1` in the hosting environment (e.g., Vercel or CI).
2. Build static output using Node.js `>=22.23.4`:
   ```bash
   npm ci
   npm run build
   ```
3. Deploy `frontend/dist/` (or connect GitHub repo to Vercel with Root Directory `frontend`).

