# alekseipoponin.com

Personal site of Aleksei Poponin. Laravel 13 + Inertia 3 + Vue 3 + Tailwind 4, one page, no database.

## Run locally

```bash
composer install
npm install
cp .env.example .env && php artisan key:generate
npm run build            # or `npm run dev` while editing
php artisan serve
```

Contact-form mail goes to `storage/logs/laravel.log` locally (`MAIL_MAILER=log`).

```bash
php artisan test
```

## Editing content

All text (bio, jobs, education, skills, projects, links, map location) lives in
`resources/js/content.js`. Project images are in `public/assets/projects/`.

## Production

- Needs PHP ≥ 8.3 (Laravel 13).
- Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://alekseipoponin.com`, and the SMTP `MAIL_*` settings
  for the mail server in `.env`.
- Deploy: `composer install --no-dev -o && npm ci && npm run build && php artisan optimize`.

Design and plan: `docs/superpowers/specs/2026-11-29-website-redesign-design.md`,
`docs/superpowers/plans/2026-11-29-website-redesign.md`.
