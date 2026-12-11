# Deploying to Hostinger Shared Business

Flow: `git push` to `main` -> GitHub Actions builds `production` (vendor + compiled assets) -> hPanel Git redeploys `production`.
Hostinger's Git deploy only copies files; it does not run `composer` or `npm`, which is why CI builds them.

## One-time setup
1. hPanel -> Websites -> your site -> **Advanced -> PHP Configuration**: choose **PHP 8.3** (or newer). Enable extensions `mbstring`, `pdo_mysql`, `curl`, `zip`, `fileinfo`, `intl`, `bcmath`.
2. hPanel -> **Databases -> MySQL**: create a database + user. Note host (usually `localhost`), name, user, password.
3. Push this repo and wait for the "Build production branch" Action to go green (repo -> Actions). A `production` branch appears.
4. hPanel -> **Advanced -> Git**: connect the `praveenkuk/mobiledoggroomer` repo (install the Hostinger GitHub app when asked), branch `production`, deploy directory = the site's web folder (`public_html`). Leave auto-deployment on.
   - Try this on a throwaway subdomain first. Confirm a redeploy does not delete `.env` or `storage/`.
5. File Manager (or SSH) -> in the deploy folder copy `.env.example` to `.env` and set:
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://mobiledoggroomer.co.uk
   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_DATABASE=...  DB_USERNAME=...  DB_PASSWORD=...
   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=sync
   ```
6. Over SSH (hPanel -> Advanced -> SSH Access) in the deploy folder:
   ```
   php artisan key:generate --force
   php artisan migrate --force
   php artisan db:seed --force      # first time only: imports the 1,195 listings
   php artisan storage:link
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   ```
   Make sure the SSH `php` is 8.3+ (`php -v`). If not, call the versioned binary Hostinger documents.
7. Change the seeded admin password and keep the Google API key out of the repo.
8. hPanel -> **SSL**: enable the free certificate, force HTTPS.

## Every release
Push to `main`. When the Action finishes, Hostinger redeploys `production`. If a release adds migrations, run `php artisan migrate --force` and the three `cache` commands over SSH.

## Notes
- The root `.htaccess` routes requests into `public/` and blocks `.env`, `vendor/`, `storage/` etc.
- `.env` is never committed. Do not copy the local `.env` (sqlite) to production.
- Postcode search uses real distance only on MySQL; test it after the first deploy.
- Shared hosting has no always-on workers: keep `QUEUE_CONNECTION=sync` and use a cron job (`php artisan schedule:run` every minute) if scheduling is added later.
