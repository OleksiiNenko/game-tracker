# Game Tracker

Game Tracker is a web app for browsing game matches, player rankings, and individual match history. It includes generated demo data so you can explore the app locally.

- **Dashboard** shows matches with server, map, status, and participating players.
- **Players** lists players by experience.
- **Player profiles** show level, experience, and match history with team, score, and outcome.

## Tech stack

Laravel 12, PHP 8.2+, SQLite, React 19, React Router, Vite, and Tailwind CSS.

The React frontend consumes a Laravel JSON API. The API controllers delegate player and match reads to services, and repositories contain the Eloquent queries. Matches and players have a many-to-many relationship that stores team, score, and outcome for each participant.

## Run locally

Install PHP with PDO SQLite, Composer, and Node.js 22.12 or later.

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed --seeder=GameSeeder

npm ci
npm run build
php artisan serve
```

Open [Game Tracker](http://127.0.0.1:8000/). The seeder creates 20 players and 10 matches.

## API and tests

| Endpoint | Returns |
| --- | --- |
| `GET /api/game-matches` | Matches ordered by start time, most recent first |
| `GET /api/game-matches/{id}` | A match and its players |
| `GET /api/players` | Players ordered by experience |
| `GET /api/players/{id}` | A player and their match history |

Run `php artisan test` to execute the Laravel test suite. The API tests run against an in-memory SQLite database.

## Continuous integration

GitHub Actions checks PHP style with Laravel Pint, builds the React frontend, and runs the unit and feature tests for pull requests targeting `main`. To apply PHP style fixes locally, run `vendor/bin/pint`.

Make the **PHP style, tests and build** check required in the GitHub rules for `main` to enforce it before merging. Successful runs on `main` upload the compiled frontend from `public/build/` as a downloadable artifact.
