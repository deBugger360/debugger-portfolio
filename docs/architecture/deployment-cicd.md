# CI/CD Deployment to Namecheap (Backend API)

Automated deployments are configured in [deploy-backend.yml](../../.github/workflows/deploy-backend.yml). Every push to `master` that touches `backend/**` (or a manual `workflow_dispatch`) runs the full Laravel test suite first and, only if tests pass, syncs `backend/` to Namecheap via `rsync` over SSH and runs migrations/caches.

## 1. Required GitHub Repository Secrets

Add these under **GitHub Repository → Settings → Secrets and variables → Actions → Secrets**:

| Secret | Example / Notes |
|---|---|
| `NAMECHEAP_HOST` | Server hostname or IP (e.g. `server123.web-hosting.com`) |
| `NAMECHEAP_PORT` | `21098` (Namecheap shared hosting SSH port) or `22` (VPS) |
| `NAMECHEAP_USER` | Your cPanel / SSH username |
| `NAMECHEAP_SSH_KEY` | Private key (`ed25519` or `rsa`) whose public key is authorized in cPanel **SSH Access** |
| `NAMECHEAP_DEPLOY_PATH` | Absolute path to the Laravel app root on the server (e.g. `/home/username/api.churchillemmanuel.dev`) |

Optional **Repository Variable** (under **Variables** tab):
- `NAMECHEAP_PHP_BIN`: Override if Namecheap's default `php` CLI is older than 8.3 (e.g. `/usr/local/bin/ea-php83`).

## 2. One-Time Server Setup on Namecheap

1. **Create a Subdomain** (e.g., `api.churchillemmanuel.dev`) in cPanel **Domains** and point its Document Root to `<DEPLOY_PATH>/public`.
2. **Create MySQL Database & User** in cPanel **MySQL Databases**.
3. **Create Production `.env` on the server** (`<DEPLOY_PATH>/.env`) — `rsync` explicitly excludes `.env` and `storage/` so deployments never overwrite them:
   - Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://api.churchillemmanuel.dev`, `APP_TIMEZONE=Africa/Lagos`
   - Generate `APP_KEY` (`php artisan key:generate --show` locally or on server)
   - Set `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
4. **Ensure `storage/` directories exist** on the server before the first deploy:
   ```bash
   mkdir -p storage/app/public storage/framework/{cache,sessions,views} storage/logs bootstrap/cache
   ```
5. **Create your admin user** after the first deploy:
   ```bash
   php artisan make:filament-user
   ```

