# Testing Theme.Bootstrap

## Automated

- `php -l` all PHP files.
- `php _build/build.transport.php` on MODX 3.2.
- `php _build/test/smoke.php` after build.

## Manual smoke

- Install package on MODX 2.8 and 3.2.
- Verify chunks, template, settings.
- Frontend: title, navbar active, pagination, footer debug hidden unless debug=1.