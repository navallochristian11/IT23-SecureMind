# SecureMind: How to Use It and How to Demo It

This guide has four parts:

1. Prepare before the defense (5 minutes)
2. How to use SecureMind, role by role
3. A 12-minute demo script with what to click and what to say
4. Likely panel questions, and troubleshooting

All accounts use the password **`password`**.

---

## 1. Before the defense

1. Open **Laragon** and click **Start All**.
2. In VS Code, open a terminal in `IT23_FinalProject` and reset the demo data so Juan starts from zero:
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

> No internet needed: Bootstrap, the icons and Chart.js are bundled locally.

---

## 2. How to use SecureMind

### Learner (student or employee)

| I want to... | Go to |
|---|---|
| See my training at a glance | **Dashboard**: one card per topic with lesson progress, latest quiz score and scenario results |
| Study a topic | Sidebar → topic name → click a lesson → read it → **Mark as complete** |
| Take a quiz | Topic page → **Take quiz** → answer all questions → **Submit answers** |
| See what I got wrong | The result page appears right after submitting. Each question shows ✓/✗, the correct answer and an explanation. |
| Practice a simulation | Topic page → a scenario under **Simulated scenarios** → pick what you would do → **Submit my choice** |
| Do my follow-up training | **Recommendations** → open the review lesson → mark it complete → **Retake quiz** and pass |
| Check my history | **My Progress**: line chart of quiz scores, plus all attempts and completed lessons |
| Get a certificate | Finish all 3 lessons of a topic **and** pass its quiz → topic page → **Download Certificate** |
| Practice passwords safely | **Weak Authentication Practices** topic → **Password-strength exercise** at the bottom |

### Trainer / Training Coordinator

| I want to... | Go to |
|---|---|
| See recent learner activity | **Trainer Dashboard** |
| Add or edit a lesson | **Lessons → New lesson**: pick the topic, write HTML (a live preview shows on the right). Switch on **Follow-up review lesson** for review lessons. |
| Add quiz questions | **Quizzes** → open a quiz → **Add question**: 4 choices; select the correct one; write an explanation |
| Create a scenario | **Scenarios → New scenario**: choose *Mock email*, *Chat / text message* or *Situation*, write the HTML, then add 2-4 options. Mark at least one as **Safe** and write feedback for each. |
| Preview what learners see | The 👁 button on any lesson or scenario |
| Assign training | **Assignments → Assign training**: topic + a department **or** one learner + optional due date |
| Monitor learners | **Monitoring**: completion %, latest scores and pending recommendations; filter by department or topic |

### Administrator

Everything the trainer can do, plus:

| I want to... | Go to |
|---|---|
| Manage accounts | **Users**: search, create, change role/department, **deactivate** (switch off "Account active") or delete |
| Manage colleges/offices | **Departments** |
| See awareness gaps | **Reports**: filter by department, topic and date range. Shows totals, two bar charts, a results-by-topic table and the **10 most-missed questions**. |
| Export a report | **Export PDF** or **Export CSV** on the Reports page (uses the current filters) |

---

## 3. Demo script (about 12 minutes)

The demo follows the **system flow in your proposal**:
*Login → Take Lessons → Answer Quizzes and Scenarios → Record Scores → Recommend Follow-Up Training → Generate Reports*

### Part A: Landing page (30 sec)

- Open `http://127.0.0.1:8000`.
- **Say:** "SecureMind teaches four threats: phishing, social engineering, unsafe downloads and weak authentication. Every simulation stays inside the portal. No real phishing emails, malware or password collection."

### Part B: Learner (5 min), objectives 1–4

1. **Log in** as `learner@securemind.test`.
   **Say:** "Each role lands on its own dashboard. Juan is a new learner, so everything is at 0%."
2. Click **Phishing** (sidebar). Point out the **Assigned · due** badge. A trainer assigned this topic to his department.
3. Open lesson **1. What Is Phishing?** → **Mark as complete**.
   Go back to the topic: the progress bar is now **33%**. *(Objective 1 and 3)*
4. Click **Take quiz**. **Deliberately answer 2 questions wrong** (for example choose "It uses the school logo" for Q1) → **Submit answers**.
   - The result page shows **60% · NOT PASSED**, with ✓/✗ and an explanation for every question. *(Objective 2)*
   - A yellow box appears: **"Follow-up training recommended: Phishing"**.
   **Say:** "This is the adaptive part. The RecommendationService saw a score below 70% and wrong answers, so it automatically recommended the review lesson and a retake." *(Objective 4)*
5. Back on the topic page, open the scenario **Account Lock Warning**.
   **Say:** "This is a mock inbox, clearly labeled TRAINING SIMULATION. The link is only styled text and cannot be clicked."
   Choose **"Click the link and verify my account"** → **Submit**.
   → **Unsafe choice** feedback explains the look-alike domain `secur3mind-helpdesk.com`. All options are explained below it.
6. Click **Recommendations** (sidebar; note the yellow badge). Show the 2-step checklist.
   - Click **Open lesson** (Phishing Review: The SLAM Method) → **Mark as complete**.
   - Click **Retake quiz** → answer **all correctly** → Submit → **100% PASSED**, plus a green message: *"You finished your follow-up training."*
   **Say:** "The recommendation is completed only when both the review lesson is done and the quiz is passed again."
7. Open **Weak Authentication Practices** → scroll to the **Password-strength exercise**. Click the sample buttons:
   `Password123` → *Very weak, instantly*; `JuanDC2004` → *Weak*; `Blue-Mango-Rides-7-Jeepneys!` → *Very strong*.
   **Say:** "This runs only in the browser. Nothing typed is sent to the server."
8. Click **My Progress**: the line chart shows the score going from 60% to 100%. *(Objective 3)*
9. *(Optional: certificate.)* Complete Phishing lessons 2 and 3, then on the Phishing topic page click **Download Certificate**. A PDF opens.

### Part C: Trainer (3 min)

1. Switch to the trainer window and log in as `trainer@securemind.test`.
2. **Lessons → New lesson**: choose *Phishing*, title "QR Code Phishing", type `<p>Never scan QR codes from unknown posters.</p>`, and show the **live preview** → Save.
3. **Quizzes** → *Phishing Awareness Quiz* → **Add question** (4 choices, select the correct one, add an explanation) → Save.
4. **Scenarios** → click 👁 on any scenario to show the preview, then **Edit** to show options with the **Safe choice** switch and feedback.
5. **Assignments → Assign training**: *Social Engineering* → *College of Business* → due date → **Assign**. The table shows "1 / 2 learners" completed (Jose already finished it).
6. **Monitoring**: filter **Department = College of Computer Studies**. Juan's row now shows his new progress and score.
   **Say:** "Trainers can see who is behind and which topics have pending follow-up training."

### Part D: Admin (3 min), objective 5

1. Switch to the admin window and log in as `admin@securemind.test`.
2. **Admin Dashboard**: institution-wide numbers and the average score per topic chart.
3. **Reports**:
   - **Say:** "These are aggregate results of 10 learners over the past few weeks."
   - Point to **Unsafe scenario choices** and the **Most-missed questions** table: *"This shows where awareness is weakest, so IT can plan targeted campaigns."*
   - Filter **Topic = Weak Authentication Practices** and a date range → **Apply**.
   - Click **Export PDF** (open it) and **Export CSV** (open in Excel). Both use the current filters.
4. **Users** → edit *Liza Fernandez* → switch **Account active** off → Save.
   In the learner window, log out and try logging in as `liza.fernandez@securemind.test`: **"This account has been deactivated."** (Turn it back on afterwards.)

### Part E: Security check (30 sec)

- In the learner window, type `http://127.0.0.1:8000/admin/reports` in the address bar → **403 Forbidden**.
  **Say:** "RoleMiddleware protects every management route. Learners also cannot open other learners' quiz results."

---

## 4. Likely panel questions

**How does the system decide to recommend follow-up training?**
It is rule-based, in `app/Services/RecommendationService.php`. After every quiz or scenario it checks three rules: score below the passing mark, at least one wrong answer, or an unsafe scenario choice. If any rule is true and there is no pending recommendation for that topic, it creates one. The recommendation is completed when the learner finishes the topic's review lesson AND passes a retake taken after the recommendation was created.

**How is the quiz score computed?**
Score = correct answers ÷ total questions × 100, rounded. It passes if the score is ≥ the quiz passing score (70% by default). Every attempt is saved, so retakes build a history. See `TrainingService::submitQuiz()`.

**How is the completion rate in the reports computed?**
Lessons completed ÷ (number of learners × number of regular lessons) × 100, within the selected filters. See `ReportService::completionRate()`.

**How do you make sure the phishing simulations are safe?**
Scenarios are HTML shown only inside the portal. Fake links are `<span class="sim-link">` with `pointer-events: none`. Attachments and pop-ups are styled text, not files. No email is ever sent.

**How is the portal itself protected?**
- Bcrypt password hashing and a password policy
- Breeze login throttling
- CSRF tokens on every form
- Server-side validation
- Role middleware
- Ownership checks on attempts
- Eloquent parameterized queries against SQL injection
- `{{ }}` escaping against XSS

**Why Laravel 13 when the proposal says Laravel 11?**
Composer refused to install Laravel 11 because all its versions now have published security advisories (it is end-of-life). Laravel 13 is the supported version with the same MVC structure. For a security portal, running a framework with known vulnerabilities would contradict what we teach.

**Why rule-based instead of AI?**
Rules are transparent, predictable and easy to audit: a coordinator can explain exactly why a learner got a recommendation. That fits the scope of the course.

**How would you add a fifth topic?**
Copy a file in `database/seeders/content/`, add it to `TrainingContentSeeder::TOPICS`, and reseed. Or add the lessons, quiz and scenarios through the trainer screens once the topic row exists.

**Where are the tests?**
`tests/Feature/SecureMindTest.php` covers the acceptance checklist. Run `php artisan test` (46 tests).

---

## Troubleshooting

| Problem | Fix |
|---|---|
| `SQLSTATE[HY000] [2002]` / connection refused | Laragon → **Start All** (MySQL is not running) |
| Page has no styling | `npm run build` |
| "419 Page Expired" after a form | You stayed on a page too long or the server restarted. Refresh the page and try again. |
| "Too many login attempts" | Wait 1 minute (login throttling is working as designed) |
| Port 8000 already in use | `php artisan serve --port=8001` |
| Demo data got messy | `php artisan migrate:fresh --seed` |
