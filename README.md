# SecureMind

**A Web-Based Security Awareness and Training Portal with Scenario-Based Assessments and Adaptive Follow-Up Training**

IT23 System Administration and Maintenance · Final Project

SecureMind teaches students, faculty and staff to recognize and avoid four cyberattacks:

| Topic | Icon | What learners practice |
|---|---|---|
| Phishing | `bi-envelope-exclamation` | Spotting fake emails in a simulated inbox |
| Social Engineering | `bi-people` | Fake IT callers, pretexting, tailgating |
| Unsafe Downloads | `bi-download` | Fake updates, `.pdf.exe` attachments, pirated software |
| Weak Authentication Practices | `bi-key` | Passphrases, MFA, account sharing, plus a password-strength exercise |

> **Safety rule:** every scenario is a simulation shown only inside the portal. No real emails are sent, no fake login page collects passwords, and no file can be downloaded.

---

## Tech stack

| Layer | Tool |
|---|---|
| Local server | Laragon (Apache/MySQL), PHP 8.3+ (Laragon ships PHP 8.5) |
| Framework | Laravel 13 (MVC, Eloquent ORM, Blade, migrations, seeders) |
| Auth | Laravel Breeze (Blade), restyled with Bootstrap |
| UI | Bootstrap 5.3 + Bootstrap Icons, bundled locally with Vite (works offline) |
| Charts | Chart.js 4 |
| PDF | barryvdh/laravel-dompdf (certificates and reports) |
| CSV | Native `response()->streamDownload()` |
| Database | MySQL 8 (`securemind`) |

> The proposal lists Laravel 11. Composer now blocks every Laravel 11 release because of open security advisories (Laravel 11 is end-of-life). Laravel 13 is the supported version and keeps the same structure and syntax.

---

## Setup (Laragon)

1. Start **Laragon** and click **Start All** (MySQL must be running).
2. Open a terminal in the project folder and run:

```bash
composer install
copy .env.example .env          # Windows (use cp on Mac/Linux)
php artisan key:generate
```

3. Create the database. In Laragon click **Database**, or run:

```bash
mysql -u root -e "CREATE DATABASE securemind"
```

`.env` is already set to `DB_DATABASE=securemind`, user `root`, no password (Laragon default).

4. Build the tables, the demo data and the front-end:

```bash
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```

5. Open **http://127.0.0.1:8000**

To **reset the demo** at any time: `php artisan migrate:fresh --seed`

To **run the automated tests** (46 tests): `php artisan test`

---

## Demo accounts

Every account uses the password **`password`**.

| Role | Email | Notes |
|---|---|---|
| Administrator | `admin@securemind.test` | Users, departments, reports, plus everything a trainer can do |
| Trainer | `trainer@securemind.test` | Lessons, quizzes, scenarios, assignments, monitoring |
| Learner (clean) | `learner@securemind.test` | Juan Dela Cruz, with **no activity**, for the live demo |
| Learners (with history) | `maria.santos@`, `jose.reyes@`, `liza.fernandez@`, `ana.garcia@` … `@securemind.test` | 9 learners with a few weeks of sample activity for reports |

New registrations are always **learners**.

---

## How the system meets the proposal objectives

| # | Objective | Where it is in the system |
|---|---|---|
| 1 | Deliver interactive lessons on the 4 topics | `Learner\TopicController`, `Learner\LessonController`, 16 seeded lessons |
| 2 | Quizzes and safe simulated scenarios | `Learner\QuizController` (auto-scoring and explanations), `Learner\ScenarioController` (mock inbox, chat and situation views) |
| 3 | Track completion, quiz scores and scenario results in MySQL | `lesson_completions`, `quiz_attempts`, `attempt_answers` and `scenario_attempts` tables; the **My Progress** page |
| 4 | Automatically recommend follow-up training | `app/Services/RecommendationService.php` |
| 5 | Aggregate reports by department, topic and time period | `app/Services/ReportService.php`, **Admin → Reports** with PDF/CSV export |

### Follow-up recommendation rules (rule-based, no AI)

A recommendation is **created** for a topic when a learner:
1. scores below the passing score (70%), **or**
2. gets at least one quiz question wrong, **or**
3. chooses an unsafe option in a scenario.

Only one pending recommendation per topic exists at a time.

It is **completed** when the learner:
- (a) completes the topic's follow-up review lesson, **and**
- (b) passes the topic quiz in a retake taken after the recommendation was created.

---

## Project structure (the files worth knowing)

```
app/
  Http/Middleware/RoleMiddleware.php     role:admin / role:admin,trainer / role:learner
  Http/Controllers/Learner/              dashboard, topics, lessons, quizzes, scenarios, progress, certificates
  Http/Controllers/Manage/               trainer + admin: lessons, quizzes, questions, scenarios, assignments, monitoring
  Http/Controllers/Admin/                admin only: dashboard, users, departments, reports (PDF/CSV)
  Models/                                15 Eloquent models with relationships
  Services/TrainingService.php           records lessons, grades quizzes, saves scenario answers
  Services/RecommendationService.php     adaptive follow-up rules
  Services/ReportService.php             aggregate report numbers (page, PDF and CSV all use it)
database/
  migrations/2026_10_22_0000xx_*.php     one migration per table
  seeders/content/*.php                  lesson, quiz and scenario content for each topic
  seeders/DemoActivitySeeder.php         sample learner activity (uses the real services)
resources/views/
  layouts/                               app layout (navbar + role-based sidebar), guest layout
  learn/  manage/  admin/                pages per module
  partials/scenario-display.blade.php    mock email / chat / situation renderer
  learn/partials/password-checker.blade.php   password-strength exercise (browser-only)
  certificates/certificate.blade.php     PDF certificate
routes/web.php                           all routes grouped by role
tests/Feature/SecureMindTest.php         acceptance-checklist tests
```

---

## Security features (the portal practices what it teaches)

- Passwords hashed with bcrypt; at least 8 characters with letters and numbers (`AppServiceProvider`)
- Login throttling: 5 failed attempts and the account is locked out temporarily (Breeze)
- Deactivated accounts cannot log in (`LoginRequest`)
- CSRF token on every form (`@csrf`)
- Server-side validation on every form, with errors shown under each field
- `RoleMiddleware` on every management route (learners get **403** on `/manage/*` and `/admin/*`)
- Learners can only open their own quiz and scenario attempts (checked in the controllers)
- Eloquent / query builder only, so queries are parameterized (no SQL injection)
- Output escaped with `{{ }}`. `{!! !!}` is used only for lesson and scenario HTML written by trusted admins/trainers.
- Simulated links are styled text with `pointer-events: none`; they can never be clicked.
- The password-strength exercise runs only in the browser. What the learner types is never sent or saved.
