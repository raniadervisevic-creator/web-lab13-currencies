# Currency converter

![CI](https://github.com/raniadervisevic-creator/web-lab13-currencies/actions/workflows/ci.yml/badge.svg)

**Live:** https://web-lab13-currencies-production.up.railway.app

Converts an amount between EUR, USD, GBP, CHF and TRY. The page calls our own PHP endpoint, and the endpoint gets the daily rate from the public API [Frankfurter](https://frankfurter.dev/) (no key needed).

`GET /api/convert.php?amount=100&from=EUR&to=USD`

## Run it locally

```bash
composer install
php -S localhost:8000 -t public      # open http://localhost:8000
vendor/bin/phpunit                   # the unit tests
```

## How it is deployed

- GitHub Actions (`.github/workflows/ci.yml`) runs the tests on every push to `main` and on every pull request.
- Railway builds the `Dockerfile` and deploys `main` only after the CI checks are green (*Wait for CI*).
- `/api/health.php` shows which commit is live.

## Red run (not deployed)

https://github.com/raniadervisevic-creator/web-lab13-currencies/actions/runs/52771601330

Commit `2dc509b` broke a test on purpose. The CI run failed, Railway skipped the deployment, and `/api/health.php` still showed the old commit `44dead1`.
