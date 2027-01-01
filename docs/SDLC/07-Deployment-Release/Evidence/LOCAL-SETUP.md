# GitForge local setup

This guide preserves the established development environment from the project README. See the [current collaboration guide](../../05-Implementation/Evidence/Features/repository-collaboration.md) for the V2 Actions worker, and the [production deployment runbook](04-deployment-runbook.md) for a separate production-oriented setup. Follow [LICENSE](../../../../LICENSE) before executing the application.

## Validated Toolchain

Use the validated V1.0.0 baseline for reproducible setup:

- PHP 8.4;
- Composer 2;
- PostgreSQL 18;
- Node.js 24;
- npm;
- system Git.

The backend Composer manifest retains Laravel-skeleton compatibility metadata, but the validated V1.0.0 CI/deployment/release baseline is PHP 8.4.

## Quick start

### 1. PostgreSQL

Create a local database and application role matching the backend environment, for example:

```text
Database: git_hosting_platform
User:     git_hosting_app
```

Set the password you choose in `backend/.env`.

### 2. Backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
# Edit DB_PASSWORD (and other DB values if needed) in .env
php artisan migrate
php artisan serve --host=127.0.0.1 --port=8000
```

If `GITFORGE_REPOSITORY_ROOT` is omitted, local managed repositories use Laravel storage under `backend/storage/app/git/repositories`.

### 3. Frontend

In a second terminal:

```bash
cd frontend
npm ci
npm run dev
```

Open `http://127.0.0.1:5173`. Vite uses this fixed port and reports an error if it is already occupied, instead of silently switching to another address.

The Vite development server proxies `/api` to `http://127.0.0.1:8000`, so the default local frontend/backend configuration works without a separate API base URL.

## Typical Product Workflow

1. Register or log in through the web UI.
2. Create a public or private repository.
3. Create a personal access token for authenticated Git operations.
4. Clone/fetch using the repository Smart HTTP URL.
5. Push as the repository owner using the PAT.
6. Browse branches, paginated commits, tags, trees, text files, and PDFs in the web UI.
7. Revoke PATs that are no longer needed.

## Built-in checks

To process Actions runs, use the [worker instructions](../../05-Implementation/Evidence/Features/repository-collaboration.md#actions). The prototype is separate and requires no backend: [open locally](../../../prototype/README.md).
