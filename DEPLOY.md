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
After Hostinger redeploys, ALWAYS run this over SSH (stale cached routes/config/views caused a site-wide "Route [login] not defined" error on 12 Dec 2026):
```
cd ~/domains/mobiledoggroomer.co.uk/public_html
php artisan optimize:clear
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
```
Original notes:
Push to `main`. When the Action finishes, Hostinger redeploys `production`. If a release adds migrations, run `php artisan migrate --force` and the three `cache` commands over SSH.

## Notes
- The root `.htaccess` routes requests into `public/` and blocks `.env`, `vendor/`, `storage/` etc.
- `.env` is never committed. Do not copy the local `.env` (sqlite) to production.
- Postcode search uses real distance only on MySQL; test it after the first deploy.
- Shared hosting has no always-on workers: keep `QUEUE_CONNECTION=sync` and use a cron job (`php artisan schedule:run` every minute) if scheduling is added later.

## Email, admin and owner accounts (added 11 Dec 2026)
1. In hPanel go to Emails and create the mailbox for the contact address (`contact@mobiledoggroomer.co.uk`). Until the domain's DNS points at Hostinger, the mailbox cannot receive mail.
2. In the server `.env`, uncomment and fill the `MAIL_*` lines from `.env.example` (host `smtp.hostinger.com`, port 465, `MAIL_SCHEME=smtps`). While `MAIL_MAILER=log` nothing is sent and emails are written to `storage/logs/laravel.log`.
3. Run `php artisan migrate --force` after deploying (no new tables this release, but run it anyway), then `php artisan view:cache`.
4. Admin login is at `/login` (the seeded admin user). Approving a claim creates the owner's account and emails a set-password link valid for 24 hours. If email is not configured, the admin screen says so; use "Forgot password" on the login page.
5. New: `/sitemap.xml` (cached 12 hours) and `public/robots.txt`. Submit the sitemap in Google Search Console once the site is on its final domain.
6. If a claim is approved while email is failing, the owner can still use "Forgot password" once mail works.
