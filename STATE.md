# State
Updated: 2026-12-30 by Claude (Opus 5.6)

## Now

1.3.6 is the PHP guard release (`php-guard.php`, minimum PHP 8.1). It also ships the fleet "current and consistent" pass: PHPStan at level 5 with a day-one baseline (12 errors), `config.platform.php` pinned to `Requires PHP` 8.1, the fleet exclusion list in `.distignore` and `.gitattributes`, the shared PHPStan workflow, and `mai-sites.json` gitignored.

## Next

Nothing planned.

## Blocked / waiting on

Nothing.

## Verify

- `php <deployable-guard v1>/bin/deployable-guard check --root=.` prints OK.
- Smoke: sportsdataio.test symlinks this repo. Plugin active, homepage 200, no new Mai or PUC lines in `debug.log`.

## Gotchas

- Paid plugin: pushing an annotated `X.Y.Z` tag creates the GitHub Release through `.github/workflows/release.yml`.
- Depends on Mai Engine (`mai_get_svg_icon`), Genesis (`genesis_markup`) and ACF (`get_field`). PHPStan has no stubs for them, so those calls sit in the baseline.
- No test suite and no npm build.
- A dev `composer install` writes dev packages into `vendor/composer/installed.json`. Run `composer install --no-dev && composer dump-autoload --no-dev` before committing vendor.
