
## Refreshing Google ratings (manual, e.g. quarterly)
1. Create a Google API key restricted to "Places API (New)" (and ideally your server IP). Add `GOOGLE_PLACES_API_KEY=...` to `.env` on the server (edit in nano, never commit it), then `php artisan config:cache`.
2. `php artisan mdg:refresh-google --dry-run --limit=20` to preview, then `php artisan mdg:refresh-google`.
3. Remove the key from `.env` and run `php artisan config:cache` again. Delete the key in Google Cloud if you will not use it soon.
