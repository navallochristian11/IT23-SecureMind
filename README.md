# SecureMind

**A Web-Based Security Awareness and Training Portal with Scenario-Based Assessments and Adaptive Follow-Up Training**

IT23 System Administration and Maintenance · Final Project

SecureMind teaches students, faculty and staff to recognize and avoid four cyberattacks:

| Topic | Icon | What learners practice |
|---|---|---|
| Phishing | `bi-envelope-exclamation` | Fake emails, fake login pages, QR codes (quishing) and smishing, plus a full **phishing inbox simulation** |
| Social Engineering | `bi-people` | Fake IT callers (the 2020 Twitter case), pretexting, tailgating, baiting, authority fraud |
| Unsafe Downloads | `bi-download` | Fake updates, `.pdf.exe` attachments, macros, scareware, fake download buttons, risky extensions |
| Weak Authentication Practices | `bi-key` | Passphrases, MFA fatigue, OTP scams, password reuse, plus a password-strength exercise |

> **Safety rule:** every scenario is a simulation shown only inside the portal. No real emails are sent, no fake login page collects passwords, and no file can be downloaded. Every training image is labelled "SecureMind training simulation", uses fictional brands, and its QR codes only decode to a harmless training message.

---

## What is in the training content

| Per topic | Total |
|---|---|
| 4 lessons + 1 follow-up review lesson | 16 lessons + 4 review lessons |
| 1 quiz with **10 questions**, 5 of them **image-based** (mock screenshots) | 40 questions, 20 with images |
| 4 simulated scenarios (email, chat, **phone call**, **web page** or situation) | 16 scenarios |
| | **Phishing inbox simulation**: 11 emails (6 phishing, 5 legitimate) |
| | **Final assessment exam**: 20 random questions (5 per topic), 30 minutes, 75% to pass |

The 23 training images are SVG files in `public/images/training/` (open them in a browser or any text editor to change them). Trainers can also upload their own JPG/PNG/WEBP/GIF screenshots for any question or scenario.

---

## Tech stack

| Layer | Tool |
|---|---|
| Local server | Laragon (Apache/MySQL), PHP 8.4+ (Laragon ships PHP 8.5) |
| Framework | Laravel 13 (MVC, Eloquent ORM, Blade, migrations, seeders) |
| Auth | Laravel Breeze (Blade), restyled with Bootstrap and hardened (see Security functions) |
| UI | Bootstrap 5.3 + Bootstrap Icons, bundled locally with Vite (works offline) |
| Charts | Chart.js 4 |
| PDF | barryvdh/laravel-dompdf (certificates and reports) |
| QR codes | chillerlan/php-qrcode (certificate verification) |
| CSV | Native `response()->streamDownload()` |
| Database | MySQL 8 (`securemind`) |

> The proposal lists Laravel 11. Composer blocks every Laravel 11 release because of open security advisories (Laravel 11 is end-of-life). Laravel 13 is the supported version and keeps the same structure and syntax.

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

To **run the automated tests** (79 tests): `php artisan test`

> Upgrading an existing copy? Pull the code, then run `composer install`, `npm install`, `npm run build` and `php artisan migrate:fresh --seed` (this resets the demo data and loads the new lessons, questions, images, inbox and exam).

### Deploying (e.g. Railway)

- Set `APP_ENV=production` and **`APP_DEBUG=false`**. The System Configuration page shows a warning while debug mode is on.
- Run `php artisan migrate --force` and, for a demo server, `php artisan db:seed --force` once.
- `php artisan storage:link` is **not** needed: uploaded images are served by the app itself (`/media/training/...`), only to logged-in users.
- On hosts with temporary disks (such as Railway without a volume), images uploaded by trainers are lost on redeploy. The bundled training images are not affected.

---

## Demo accounts

Every account uses the password **`password`**.

| Role | Email | Notes |
|---|---|---|
| Administrator | `admin@securemind.test` | Users, departments, reports, security logs, system configuration, plus everything a trainer can do |
| Trainer | `trainer@securemind.test` | Lessons, quizzes, scenarios, inbox emails, final exam, assignments, monitoring |
| Learner (clean) | `learner@securemind.test` | Juan Dela Cruz, with **no activity**, for the live demo |
| Learners (finished) | `maria.santos@`, `paolo.mendoza@` … `@securemind.test` | Completed every topic and **passed the final exam** (all certificates issued) |
| Learners (in progress) | `jose.reyes@`, `liza.fernandez@`, `ana.garcia@` … `@securemind.test` | A few weeks of sample activity, pending follow-ups, inbox attempts |

New registrations are always **learners**. The demo data also contains sample security events (failed sign-ins, a lockout, a blocked admin-page attempt) so the logs are not empty.

---

## How the system meets the proposal

### Objectives and system flow

| # | System flow step (2nd deliverable) | Where it is in the system |
|---|---|---|
| 1 | User login and role verification | Breeze login + `LoginRequest` (throttling, deactivated accounts) + `RoleMiddleware` |
| 2 | View assigned training modules | Learner dashboard: topic cards with "Assigned · due" badges (`Assignment::forUser`) |
| 3 | Study interactive lessons | `Learner\LessonController`, 16 lessons + 4 review lessons, incl. the 2020 Twitter case study |
| 4 | Take quizzes and safe scenarios | `Learner\QuizController` (image questions), `ScenarioController`, `InboxController`, `ExamController` |
| 5 | Record completion and scores | `lesson_completions`, `quiz_attempts`, `scenario_attempts`, `inbox_attempts`, `exam_attempts` + the activity log |
| 6 | Analyze missed topics | Quiz/inbox/exam results per topic; the exam stores a per-topic score (`exam_attempts.topic_scores`) |
| 7 | Recommend follow-up training | `app/Services/RecommendationService.php` |
| 8 | Generate aggregate reports | `app/Services/ReportService.php`, **Admin → Reports** with PDF/CSV export |

### Detection techniques

| Technique (proposal) | How SecureMind checks it |
|---|---|
| Phishing | Image questions (hover status bar, fake login URLs, QR posters, smishing) and the **Phishing Inbox Simulation**, where every email must be flagged. Reports show the **phishing detection rate**. |
| Social Engineering | Scenarios: fake IT/VPN call, pretext texts, tailgating, USB baiting, gift-card authority fraud |
| Unsafe Downloads | Image questions on double extensions, macros, scareware, fake download buttons and extension permissions |
| Weak Authentication | Password-strength exercise, MFA-fatigue/OTP/credential-stuffing questions and scenarios |
| Overall risky behavior | Recommendations + **at-risk learners** list (2+ pending follow-ups, average score below 70%, or missed phishing emails) on the admin dashboard and reports |

### Follow-up recommendation rules (rule-based, no AI)

A recommendation is **created** for a topic when a learner:
1. scores below the passing score (70%), **or**
2. gets at least one quiz question wrong, **or**
3. chooses an unsafe option in a scenario, or marks a phishing email as legitimate in the inbox simulation, **or**
4. scores below the exam passing score (75%) on that topic's questions in the final exam.

Only one pending recommendation per topic exists at a time. It is **completed** when the learner (a) completes the topic's follow-up review lesson **and** (b) passes the topic quiz in a retake taken after the recommendation was created.

### Certificates

- **Topic certificate**: issued automatically when all lessons of a topic are completed and its quiz is passed.
- **Program certificate**: issued when the learner passes the final exam (unlocked after all 4 topics are completed).
- Each certificate has a random code (e.g. `SM-KAPR-BTXF-UV7L`) and a QR code. Anyone can check it at **`/verify`** (public, rate-limited). **My Certificates** lists them for the learner.

---

## Security functions (the portal practices what it teaches)

### User authentication and login protection
- Login throttling: 5 failed attempts per email + IP, then a temporary lockout (logged as a critical event)
- Deactivated accounts cannot log in, **and are signed out immediately** if they are already signed in (`EnsureUserIsActive`)
- Every sign-in, failed sign-in, lockout, sign-out and blocked page is written to the **security log** with IP address and browser
- Users see their **previous sign-in** (time + IP) on the dashboard and their recent sign-in activity on the Profile page
- Session is regenerated at login and invalidated at logout; HTTP security headers on every response (`SecurityHeaders`)

### Password protection
- Bcrypt hashing; passwords are never logged or shown
- Policy: at least 8 characters with letters and numbers, **plus** `NotCommonPassword`: common/leaked passwords, keyboard and number patterns, and the user's own name or email are refused (works offline)
- Live **strength meter** on every new-password field (register, reset, profile, admin user form)
- Changing or resetting a password **signs the account out of all other devices**; the new password must differ from the current one
- "Forgot password" gives the same answer for every email (no account enumeration); auth forms are rate-limited

### Role-based access control
- `RoleMiddleware` on every management route (learners get **403** on `/manage/*` and `/admin/*`), and **every blocked attempt is logged**
- Learners can only open their own quiz, scenario, inbox and exam attempts
- Admins cannot demote, deactivate or delete themselves; registration always creates a learner

### Other protections found and fixed during the audit
- **Stored XSS:** lesson, scenario and inbox HTML is cleaned by an allow-list sanitizer (`app/Support/HtmlSanitizer.php`) before it is saved
- **Uploads:** only real JPG/PNG/WEBP/GIF up to 2 MB (SVG refused); images are re-encoded to strip hidden metadata; stored outside `public/` with random names
- **CSV/formula injection:** report and log exports neutralize cells starting with `=`, `+`, `-` or `@`
- **Vulnerable dependencies:** Laravel 13.38 → 13.44.1 and Symfony components patched (`composer audit` clean); `npm audit` clean
- CSRF tokens on every form, server-side validation, Eloquent/parameterized queries, `{{ }}` output escaping
- Simulated links are styled text: they can be **hovered** to reveal the real address (like a real mail client) but never opened

---

## Project structure (the files worth knowing)

```
app/
  Http/Middleware/RoleMiddleware.php        role:admin / role:admin,trainer / role:learner (+ logs blocked access)
  Http/Middleware/EnsureUserIsActive.php    signs out deactivated users immediately
  Http/Middleware/SecurityHeaders.php       X-Frame-Options, nosniff, Referrer-Policy, ...
  Http/Controllers/Learner/                 dashboard, topics, lessons, quizzes, scenarios, inbox, exam, progress, certificates
  Http/Controllers/Manage/                  trainer + admin: lessons, quizzes, questions, scenarios, inbox emails, exam, assignments, monitoring
  Http/Controllers/Admin/                   admin only: dashboard, users, departments, reports, activity logs, system configuration
  Http/Controllers/CertificateVerificationController.php   public /verify page
  Models/                                   Eloquent models (incl. ActivityLog, InboxEmail, Exam, Certificate)
  Rules/NotCommonPassword.php               password protection rule
  Services/TrainingService.php              records lessons, grades quizzes and the inbox, saves scenario answers
  Services/ExamService.php                  final exam: random questions, server-side timer, per-topic scores
  Services/RecommendationService.php        adaptive follow-up rules
  Services/CertificateService.php           issues certificates, PDF + QR code
  Services/ReportService.php                aggregate report numbers (page, PDF and CSV all use it)
  Support/HtmlSanitizer.php                 allow-list HTML sanitizer
database/
  migrations/                               one migration per table (+ 2026_11_28_* for the new features)
  seeders/content/*.php                     lessons, quizzes, scenarios per topic, and inbox.php
  seeders/DemoActivitySeeder.php            sample activity (uses the real services) + sample security events
public/images/training/                     23 mock screenshots (SVG) used by questions and scenarios
resources/js/password-strength.js           strength meter shared by the exercise and real password forms
resources/views/
  learn/  manage/  admin/                   pages per module
  partials/scenario-display.blade.php       mock email / chat / phone call / browser / situation renderer
  partials/inbox-email.blade.php            mock email of the inbox simulation
  certificates/                             PDF certificate + public verification page
tests/Feature/                              SecureMindTest, SecurityFunctionsTest, TrainingFeaturesTest (+ Breeze tests)
```
