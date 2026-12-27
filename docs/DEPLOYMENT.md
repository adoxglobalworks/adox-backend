# Deployment Notes — Adox Backend API

## Requirements
- **PHP:** `>= 8.3` (tested on PHP 8.5.7)
- **Composer:** `>= 2.x`
- **Database:** MySQL / MariaDB (or SQLite for local testing)

## Required Environment Variables
```env
APP_NAME="Adox Global"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://api.adox.in

FRONTEND_URL=https://adox.in
CORS_ALLOWED_ORIGINS=https://adox.in,https://www.adox.in

MAIL_MAILER=smtp
MAIL_FROM_ADDRESS=hello@adox.in
MAIL_FROM_NAME="Adox Global"

CACHE_STORE=database
QUEUE_CONNECTION=database
```

## Deployment Steps
1. `composer install --no-dev --optimize-autoloader`
2. `php artisan migrate --force`
3. `php artisan storage:link` (required for uploaded resumes & CMS media)
4. `php artisan optimize:clear`
5. `php artisan config:cache && php artisan route:cache && php artisan view:cache`

## Frontend Integration (`adox-frontend`)
Set the `data-endpoint` attributes (or `SITE.enquiryEndpoint` in `public/assets/js/pages.js`) to your deployed API URL:
- Consultation popup & Contact form: `https://<api-domain>/api/v1/enquiries`
- Career application form: `https://<api-domain>/api/v1/career-applications`
- Newsletter forms: `https://<api-domain>/api/v1/newsletter/subscribe`
- Blog comment form: `https://<api-domain>/api/v1/blog-comments`
- Because `adox-frontend` uses `output: 'export'`, form submissions are sent directly from the browser (`fetch()` with `FormData` and `Accept: application/json`), so make sure `CORS_ALLOWED_ORIGINS` includes the exact frontend origin(s).

## Security Notes
- Remove/replace default seeded admin credentials before production deployment.
- Do not commit `.env` or expose `APP_KEY` / SMTP secrets.
- Consider setting `'serializable_classes'` in `config/cache.php` once all cached Eloquent models/collections are allowlisted.
- Fix the PHP 8.5 deprecation in `config/database.php` (`PDO::MYSQL_ATTR_SSL_CA` → `Pdo\Mysql::ATTR_SSL_CA`).
