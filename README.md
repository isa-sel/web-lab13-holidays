# Public Holidays

![CI](https://github.com/isa-sel/web-lab13-holidays/actions/workflows/ci.yml/badge.svg)

**Live:** https://web-lab13-holidays-a4m2.onrender.com

Choose a country and a year: the page lists the public holidays, says which one is next, and counts how many fall on a weekend. IT 2001 Web Programming, Lab 13.

## How it works

```text
page (public/js/app.js)  ->  our endpoint (public/api/holidays.php)  ->  Nager.Date API
```

The browser never calls the public API itself.

| Endpoint | Answer |
|---|---|
| `GET api/holidays.php?country=BA&year=2027` | the holidays as JSON; 400 for wrong input, 502 when Nager.Date does not answer |
| `GET api/countries.php` | the countries and years the page offers |
| `GET api/health.php` | `{"status":"ok","commit":"3f2a9c1"}`, the commit that is live |

- `src/NagerDateClient.php` is the only class that uses the network.
- `src/Holidays.php` has only pure functions, so they are tested with answers written by hand.

[Nager.Date](https://date.nager.at) needs no key, so this project has no secrets.

## Run it

```bash
composer install
php -S localhost:8000 -t public
vendor/bin/phpunit
```

## CI and deployment

GitHub Actions runs the tests on every push to `main` and on every pull request. Render builds the `Dockerfile` and deploys only **after the CI checks pass**.

### Red run (not deployed)

[Run #2: Break a test on purpose](https://github.com/isa-sel/web-lab13-holidays/actions/runs/52984845173) (commit `a21d8ed`)

One test was broken on purpose. The run is red, Render did not start a deploy, and `api/health.php` kept showing the previous commit.

## AI usage

The app was written with Claude Code (Claude Opus 5.6).
