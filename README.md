# Game Tracker

A game review and backlog tracker built with Laravel 11.

## The problem

Players lose track of their games. What they own, what they're halfway through, what they finished and what they gave up on ends up spread across launchers, wishlists and memory. Opinions are scattered too: deciding whether a game is worth your time means digging through store pages and forums.

Game Tracker puts both in one place. You keep a personal backlog of every game you care about, sorted by status, and you read and write short scored reviews from other players.

## Features

**For everyone (no account needed)**
- Home page with new releases, the latest reviews, top-rated, trending and most-tracked games
- Game catalog with search, genre and platform filters, sorting, and a poster or list view
- Game pages with the average score, chart rank, reviews, a "You might also like" row and a Game info section (synopsis, developer, publisher, release year, genres, platforms)
- Top games ranking by score (at least two reviews) or by popularity
- All reviews, filterable by score

**For logged-in users**
- Register, log in and log out
- Add a game to your backlog as Wishlist, Playing, Finished or Dropped, change its status, log hours played, or remove it
- My backlog page with a tab per status
- Write, edit and delete one review per game (a 1 to 10 score plus text)
- Profile page to change your name, email and password

**For admins**
- Admin area at `/admin` with catalog numbers and recent reviews
- Create, edit and delete games, including cover image upload, genres, platforms, developer, publisher and the About text
- Manage genres and platforms
- Moderate reviews: delete any review that breaks the rules

## Built with

- Laravel 11 (PHP 8.2), MySQL / MariaDB via XAMPP
- Blade views, Bootstrap 5, Tailwind CSS (utilities with a `tw-` prefix), Vite
- PHPUnit feature tests

How it fits together:
- **MVC:** routes in `routes/web.php` call controllers in `app/Http/Controllers`, which render Blade views in `resources/views`.
- **Data:** migrations in `database/migrations`; Eloquent models (`Game`, `Genre`, `Platform`, `Review`, `UserGame`, `User`) in `app/Models`.
- **Access:** the `auth` and `guest` middleware protect pages, the custom `admin` middleware guards `/admin`, and policies make sure only owners can change their own reviews and backlog entries.
- **Forms:** every form uses `@csrf` and server-side validation, and actions confirm with session flash messages.

## Running it locally

Requirements: PHP 8.2+, Composer, Node.js 18+, and MySQL or MariaDB (XAMPP works).

1. Clone the repository and install dependencies:
   ```bash
   git clone https://github.com/rryayaw/WebProgProject.git
   cd WebProgProject
   composer install
   npm install
   ```
2. Create the environment file and app key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Start MySQL (for example from the XAMPP control panel) and create an empty database called `game_tracker`. If your MySQL user isn't `root` with no password, update the `DB_*` values in `.env`.
4. Create the tables and load the demo data (40 games with covers, demo users, backlogs and reviews):
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
5. Build the frontend and start the server:
   ```bash
   npm run build
   php artisan serve
   ```
   Then open http://localhost:8000.

To start over with fresh demo data at any time, run `php artisan migrate:fresh --seed`.

## Test accounts

Every account's password is `password`.

| Role | Email |
|---|---|
| Admin | `admin@demo.test` |
| Normal user | `user1@demo.test` (also `user2` to `user10`) |

## Tests

```bash
php artisan test
```

The feature tests cover authentication, access control, the backlog, reviews, the admin area, rankings, the catalog and the seeded data.
