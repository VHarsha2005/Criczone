# CricZone – Cricket & Box Cricket Management System

A full-stack cricket and box-cricket management platform built on **Laravel 12**, **MySQL**, **Blade**, and **Bootstrap 5**.

CricZone lets you manage teams, players, venues (including box-cricket arenas), schedule
matches with weather/toss/overs handling, run ball-by-ball live scoring, generate scorecards,
organize tournaments with auto-generated fixtures and a self-updating points table, track
statistics (Orange Cap, Purple Cap, best economy, etc.), and publish news & photo galleries.

---

## 1. Tech Stack

| Layer          | Technology                                   |
|-----------------|-----------------------------------------------|
| Backend         | Laravel 12 (PHP 8.2+), MVC architecture       |
| Database        | MySQL 8+                                      |
| Frontend        | Blade templates, Bootstrap 5, Chart.js, vanilla JS |
| Auth            | Laravel Breeze-style session auth (custom, role-based) |
| PDF export      | barryvdh/laravel-dompdf                       |
| Excel export    | maatwebsite/excel                             |

---

## 2. Features

- **Authentication** — Register, Login, Forgot/Reset Password, 4 roles (Admin, Team Manager, Player, Viewer)
- **Dashboard** — team/player/tournament counts, upcoming/live/completed match counts, Chart.js charts for runs, wickets & tournament status
- **Team Management** — CRUD with logo upload, captain, coach, home ground, contact info
- **Player Management** — CRUD with photo, age, jersey #, role, batting/bowling style, career stats
- **Venue Management** — Cricket Ground or Box Cricket (arena name, indoor/outdoor, turf type, max players)
- **Match Management** — team selection, date/time, overs picker (5/6/8/10/12/15/20/25/50 or **custom 1–100** with validation), weather capture with rain/thunderstorm warning banner, toss recording, 7-state match status workflow
- **Live Scoring** — ball-by-ball entry (runs, extras, wickets), automatic over/strike rotation, current run rate & required run rate, partnership tracker, last-6-balls strip, bowler change, batsman retirement/replacement
- **Scorecard** — full batting (R/B/4s/6s/SR) and bowling (O/M/R/W/Econ) tables per innings
- **Tournament Management** — create tournaments (League / Knockout / Round Robin), add teams, **auto-generate fixtures**, track progress to a Winner
- **Points Table** — Played/Won/Lost/Tied/Points/NRR, **auto-recalculated after every completed match**
- **Statistics** — Orange Cap, Purple Cap, highest strike rate, best economy, highest team score, highest successful chase
- **News & Gallery** — articles with cover image, photo albums linked to tournaments/matches
- **Exports** — scorecard as **PDF**, points table as **Excel**, printable match report
- **UI** — responsive Bootstrap 5, sidebar + navbar, dashboard cards, search & filters, pagination, validation & flash alerts, blue/green cricket theme

---

## 3. Requirements

- PHP >= 8.2 with extensions: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `gd`
- Composer 2.x
- MySQL 8+ (or MariaDB 10.4+)
- Node.js is **not required** — Bootstrap/Chart.js are loaded via CDN, so no `npm run build` step is needed.

---

## 4. Installation

```bash
# 1. Extract the ZIP and enter the project folder
unzip CricZone_Advanced_Cricket_Management_System.zip
cd CricZone

# 2. Install PHP dependencies
composer install

# 3. Copy the environment file
cp .env.example .env

# 4. Generate the application key
php artisan key:generate

# 5. Configure your database
#    Edit .env and set:
#    DB_DATABASE=criczone
#    DB_USERNAME=root
#    DB_PASSWORD=your_password

# 6. Create the database (example using the MySQL CLI)
mysql -u root -p -e "CREATE DATABASE criczone CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 7. Run migrations and seed sample data
php artisan migrate --seed

# 8. Link the public storage disk (needed for uploaded logos/photos)
php artisan storage:link

# 9. Serve the application
php artisan serve
```

The app will be available at **http://127.0.0.1:8000**.

### Demo accounts (created by the seeder)

| Role          | Email                   | Password  |
|---------------|--------------------------|-----------|
| Admin         | admin@criczone.test      | password  |
| Team Manager  | manager@criczone.test    | password  |
| Viewer        | viewer@criczone.test     | password  |

---

## 5. Project Structure (high level)

```
app/
 ├─ Http/Controllers/       Dashboard, Team, Player, Venue, Match, LiveScoring,
 │                          Tournament, PointsTable, Statistics, News, Gallery,
 │                          Export, Auth/* controllers
 ├─ Http/Middleware/        RoleMiddleware (role:admin,team_manager, etc.)
 ├─ Models/                 User, Team, Player, Venue, Tournament, CricketMatch,
 │                          Inning, BattingScore, BowlingScore, Ball, PointsTable,
 │                          News, Gallery, GalleryPhoto
 ├─ Services/                PlayerStatsService, PointsTableService
 └─ Exports/                 PointsTableExport (maatwebsite/excel)

database/
 ├─ migrations/              15 migrations covering the full schema
 ├─ factories/                Factories for every core model
 └─ seeders/                  DatabaseSeeder with realistic sample data

resources/views/
 ├─ layouts/                 app.blade.php (authenticated shell), guest.blade.php
 ├─ dashboard/, teams/, players/, venues/, matches/, tournaments/,
 │  points/, statistics/, news/, gallery/, auth/
```

---

## 6. Key Workflows

### Scheduling & playing a match
1. **Matches → Schedule Match**: pick teams, venue, date/time, overs (or Custom 1–100), and optional weather.
2. Open the match → **Record Toss** (winner + bat/bowl decision). This auto-creates Innings 1.
3. Click **Live Scoring** → set opening striker/non-striker/bowler → record balls one at a time.
   The console keeps CRR/RRR, partnership, and the last-6-balls strip in sync automatically.
4. **End Innings** to move to innings 2 (auto-created) and again to complete the match — the winner
   and result summary are computed automatically, career stats are rolled up, and (if the match
   belongs to a tournament) the points table is updated.

### Running a tournament
1. **Tournaments → Create Tournament**, choose a format (League / Round Robin / Knockout), add teams.
2. On the tournament page, **Generate Fixtures** (pick a venue + start date). League/Round Robin
   creates a full round-robin; Knockout creates a single-elimination bracket.
3. Play matches as above — the **Points Table** updates itself after each completed match.

### Exporting
- Match page → **PDF** button → downloads the full scorecard as a PDF.
- Match page → **Print Report** → opens a print-friendly report (use the browser's print dialog).
- Tournament → Points Table → **Export to Excel**.

---

## 7. Notes & Known Simplifications

This project was generated as a complete, runnable Laravel skeleton covering every module in the
spec. A few areas are intentionally simplified compared to a production system, and you may want
to harden them before going live:

- **Live scoring concurrency**: scoring assumes a single scorer per innings; there's no
  optimistic locking for simultaneous edits.
- **NRR calculation**: uses a standard runs/overs differential; teams bowled out early are
  credited with the full match overs (standard cricket convention), but extreme edge cases
  (very short matches, DLS-affected games) aren't specially handled.
- **Knockout fixture generation** seeds a bracket for one round at a time; you generate the next
  round manually once winners are known.
- **File storage** uses the local `public` disk — switch to S3 or another cloud disk in
  `config/filesystems.php` for production.
- **Testing**: no automated test suite is included; add PHPUnit/Pest tests for critical services
  (`PlayerStatsService`, `PointsTableService`, `LiveScoringController`) before production use.

---

## 8. License

MIT — feel free to adapt this for your own cricket club, box-cricket league, or tournament app.
