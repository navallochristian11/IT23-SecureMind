# SecureMind: How to Use It and How to Demo It

This guide has four parts:

1. Prepare before the defense (5 minutes)
2. How to use SecureMind, role by role
3. A 15-minute demo script with what to click and what to say
4. Likely panel questions, and troubleshooting

All accounts use the password **`password`**.

---

## 1. Before the defense

1. Open **Laragon** and click **Start All**.
2. In VS Code, open a terminal in the project folder and reset the demo data so Juan starts from zero:
   ```bash
   php artisan migrate:fresh --seed
   php artisan serve
   ```
3. Open **http://127.0.0.1:8000**.
4. Use **three browser windows**, so you can switch roles without logging out:
   - a normal Chrome window for the **Learner** (`learner@securemind.test`)
   - an Incognito window for the **Trainer** (`trainer@securemind.test`)
   - a Microsoft Edge window for the **Admin** (`admin@securemind.test`)
5. Zoom the browser to about 110% so the panel can read the projector.

> No internet needed: Bootstrap, the icons, Chart.js and all training images are bundled locally.

---

## 2. How to use SecureMind

### Learner (student or employee)

| I want to... | Go to |
|---|---|
| See my training at a glance | **Dashboard**: topic cards, the phishing inbox, the final exam card and my previous sign-in |
| Study a topic | Sidebar → topic name → click a lesson → read it → **Mark as complete** |
| Take a quiz | Topic page → **Take quiz** → answer all 10 questions (half show a screenshot; click it to enlarge) → **Submit answers** |
| See what I got wrong | The result page appears right after submitting: ✓/✗, the correct answer and an explanation |
| Practice a simulation | Topic page → a scenario (email, chat, phone call, web page or situation) → **Submit my choice** |
| Practice spotting phishing emails | **Phishing Inbox** → open each email, hover over links, check the sender → **Report as phishing** or **It's legitimate** → **Submit** |
| Take the final exam | **Final Exam** (unlocks after all 4 topics are completed) → **Start** → 30-minute timer → **Submit exam** |
| Do my follow-up training | **Recommendations** → open the review lesson → mark it complete → **Retake quiz** and pass |
| Check my history | **My Progress**: line chart of quiz scores, plus all attempts and completed lessons |
| Get certificates | **My Certificates**: a topic certificate appears automatically when a topic is completed; the program certificate after passing the exam |
| Practice passwords safely | **Weak Authentication Practices** topic → **Password-strength exercise** at the bottom |
| Check my account security | **Profile & Security**: change password (with strength meter) and see recent sign-ins |

### Trainer / Training Coordinator

| I want to... | Go to |
|---|---|
| See recent learner activity | **Trainer Dashboard** |
| Add or edit a lesson | **Lessons → New lesson**: pick the topic, write HTML (live preview). Unsafe HTML such as scripts is removed when saved. |
| Add quiz questions (with an image) | **Quizzes** → open a quiz → **Add question**: optional screenshot, 4 choices, the correct one, an explanation |
| Create a scenario | **Scenarios → New scenario**: *Mock email*, *Chat*, *Phone call*, *Web page* or *Situation*, optional image, 2-4 options with at least one **Safe** |
| Manage the inbox simulation | **Inbox Simulation**: add phishing or legitimate emails, with the explanation shown after submitting |
| Configure the final exam | **Final Exam**: questions per topic, time limit, passing score, and the latest results |
| Assign training | **Assignments → Assign training**: topic + a department **or** one learner + optional due date |
| Monitor learners | **Monitoring**: completion %, latest scores, inbox result, exam score and pending recommendations |

### Administrator

Everything the trainer can do, plus:

| I want to... | Go to |
|---|---|
| Manage accounts | **Users**: search, create, change role/department, **deactivate** or delete; see each user's last sign-in |
| Manage colleges/offices | **Departments** |
| See awareness gaps | **Reports**: filter by department, topic and date range. Shows totals, phishing detection rate, exam pass rate, charts, results by topic, **learners at risk** and the **10 most-missed questions** |
| Export a report | **Export PDF** or **Export CSV** on the Reports page (uses the current filters) |
| Review security events | **Security & Activity Logs**: sign-ins, failed sign-ins, lockouts, blocked access, training alerts, learning activity and admin changes; filter and export CSV |
| See how the system is configured | **System Configuration** |

---

## 3. Demo script (about 15 minutes)

The demo follows the **final system flow of the 2nd deliverable**:
*Login & role verification → View assigned modules → Study lessons → Quizzes & safe scenarios → Record scores → Analyze missed topics → Recommend follow-up → Aggregate reports*

### Part A: Landing page (30 sec)

- Open `http://127.0.0.1:8000`.
- **Say:** "SecureMind teaches four threats: phishing, social engineering, unsafe downloads and weak authentication. Every simulation stays inside the portal. No real phishing emails, malware or password collection."

### Part B: Learner (6 min)

1. **Log in** as `learner@securemind.test`.
   **Say:** "Each role lands on its own dashboard. Juan is a new learner, so everything is at 0%. The final exam is locked until he finishes all topics."
2. Click **Phishing** (sidebar). Point out the **Assigned · due** badge.
3. Open lesson **1. What Is Phishing?** → **Mark as complete**. The progress bar is now **25%** (1 of 4 lessons).
4. Click **Take quiz**. Scroll to question 6 (the "mailbox full" screenshot) and click the image to enlarge it.
   **Say:** "Half the questions are screenshots of realistic attacks. Here the status bar at the bottom shows where the button really goes."
   **Deliberately answer 4 questions wrong** → **Submit answers** → **60% · NOT PASSED**, with explanations and a yellow **"Follow-up training recommended"** box.
5. Open **Phishing Inbox** (sidebar).
   **Say:** "This is the phishing inbox simulation from our proposal."
   Open the **IT Service Desk** email and **hover over "Keep My Current Password"**. The real address appears at the bottom-left: `keep-password.site`. Flag a few emails, deliberately mark one phishing email as legitimate → **Submit**. The result explains the red flags of every email.
6. Open **Social Engineering → The VPN Helpdesk Call**.
   **Say:** "This replays the 2020 Twitter attack from our case study: a fake IT caller, a fake VPN page and a request for the MFA code." Choose the safe option.
7. Click **Recommendations** (yellow badge). Show the 2-step checklist → open the review lesson → mark complete → **Retake quiz** → answer all correctly → **100% PASSED** and *"You finished your follow-up training."*
8. Open **Weak Authentication Practices** → **Password-strength exercise**: `Password123` → *Very weak*; `JuanDC2004` → *Weak*; `Blue-Mango-Rides-7-Jeepneys!` → *Very strong*.
9. Click **Profile & Security**: type `JuanDC2004` as a new password to show the live meter. Point to **Recent sign-in activity**.

### Part C: Final exam and certificates (2 min)

1. Log out and log in as `maria.santos@securemind.test` (she finished every topic).
2. **Final Exam** → show the unlocked checklist, her past result with **per-topic scores**, and **Download certificate**.
   **Say:** "The exam draws 5 random questions per topic, the timer is enforced on the server, and weak topics get follow-up training automatically."
3. **My Certificates** → open **Verification page** (or scan the QR code on the PDF with a phone on the same network).
   **Say:** "Anyone can confirm a certificate is genuine at /verify. Codes are random, so they cannot be guessed."

### Part D: Trainer (2 min)

1. Switch to the trainer window (`trainer@securemind.test`).
2. **Quizzes** → *Phishing Awareness Quiz* → edit a question to show the **image upload** field.
3. **Scenarios** → 👁 on *"Grades Are Out!" Login Page* (web page type).
4. **Inbox Simulation** → show which emails learners miss most ("Flagged correctly" column).
5. **Monitoring**: filter **Department = College of Computer Studies**. Juan's row shows his new scores and inbox result.

### Part E: Admin (3 min)

1. Switch to the admin window (`admin@securemind.test`).
2. **Admin Dashboard**: **Security alerts** (failed sign-ins, a lockout, a blocked page) and **Learners at risk**.
3. **Reports**: phishing detection rate, exam pass rate, the at-risk table and most-missed questions. Click **Export PDF** and **Export CSV**.
4. **Security & Activity Logs** → **Security** tab → filter **Severity = Critical** to show the lockout.
5. **Users** → edit *Liza Fernandez* → switch **Account active** off → Save. If Liza is logged in somewhere, her next click signs her out. Logging in shows **"This account has been deactivated."** (Turn it back on afterwards.)
6. **System Configuration**: password policy, login protection and session settings in one place.

### Part F: Security check (1 min)

- In the learner window, open `http://127.0.0.1:8000/admin/reports` → **403 Forbidden**. Back in the admin window, the **Security & Activity Logs** page shows an `access.denied` entry for it.
- Log out and try 6 wrong passwords for the learner → **"Too many login attempts"**. The log shows 5 `login.failed` entries and a `login.lockout`, and **no passwords**.

---

## 4. Likely panel questions

**How does the system decide to recommend follow-up training?**
It is rule-based, in `app/Services/RecommendationService.php`: a score below the passing mark, any wrong quiz answer, an unsafe scenario choice, a missed phishing email in the inbox, or a topic below 75% in the final exam. One pending recommendation per topic; it is completed after the review lesson AND a passing retake.

**How is the quiz score computed?**
Score = correct answers ÷ total questions × 100, rounded. It passes at ≥ 70%. Choices are shown in random order. See `TrainingService::submitQuiz()`.

**How does the final exam stop cheating with the timer?**
The deadline is saved in the database when the exam starts. The browser timer only displays it; if answers arrive after the deadline (+60 s grace), the server ignores them. Questions are drawn at random each attempt. See `app/Services/ExamService.php`.

**How do you make sure the simulations are safe?**
Scenarios and inbox emails are HTML shown only inside the portal. Fake links are `<span>` elements that can be hovered but never opened. Attachments are text. Training images use fictional brands, are labelled as simulations, and their QR codes only contain a harmless training message.

**How is the portal itself protected?** (the three security functions)
- **Authentication & login protection:** throttling with lockout, deactivated accounts blocked and signed out, security log of every sign-in/failure/lockout, previous sign-in shown to the user, session regeneration, security headers.
- **Password protection:** bcrypt, a policy that refuses common/personal passwords, a live strength meter, other devices signed out after a password change, no account enumeration on "forgot password".
- **Role-based access control:** `RoleMiddleware`, ownership checks on every attempt, blocked attempts logged, admins cannot lock themselves out.
- Plus: CSRF, server-side validation, parameterized queries, HTML sanitizer for trainer content, safe image uploads, CSV formula-injection protection, patched dependencies.

**What did the audit find?**
Stored XSS was possible through trainer HTML, "forgot password" revealed which emails had accounts, deactivated users stayed signed in, CSV exports allowed formula injection, the topic page would crash on new scenario types, and Laravel/Symfony had published security advisories. All are fixed and covered by tests.

**Why Laravel 13 when the proposal says Laravel 11?**
Composer refused to install Laravel 11 because all its versions have published security advisories (it is end-of-life). For a security portal, running a framework with known vulnerabilities would contradict what we teach.

**How would you add a fifth topic?**
Copy a file in `database/seeders/content/`, add it to `TrainingContentSeeder::TOPICS`, and reseed. Or add the lessons, quiz and scenarios through the trainer screens once the topic row exists. The final exam picks up the new topic automatically.

**Where are the tests?**
`tests/Feature/SecureMindTest.php`, `SecurityFunctionsTest.php` and `TrainingFeaturesTest.php`. Run `php artisan test` (79 tests).

---

## Troubleshooting

| Problem | Fix |
|---|---|
| `SQLSTATE[HY000] [2002]` / connection refused | Laragon → **Start All** (MySQL is not running) |
| Page has no styling | `npm run build` |
| Images or new pages missing after pulling the code | `composer install`, `npm run build`, `php artisan migrate:fresh --seed` |
| "419 Page Expired" after a form | You stayed on a page too long or the server restarted. Refresh the page and try again. |
| "Too many login attempts" | Wait 1 minute (login throttling is working as designed) |
| Port 8000 already in use | `php artisan serve --port=8001` |
| Password reset email | `MAIL_MAILER=log`: the reset link is written to `storage/logs/laravel.log` |
| Demo data got messy | `php artisan migrate:fresh --seed` |
