<?php

// Training content for the PHISHING topic (used by TrainingContentSeeder).

return [
    'topic' => [
        'name' => 'Phishing',
        'slug' => 'phishing',
        'icon' => 'bi-envelope-exclamation',
        'description' => 'Spot fake emails, links and login pages that try to steal your password, money or personal data.',
    ],

    'lessons' => [
        [
            'title' => 'What Is Phishing?',
            'content' => <<<'HTML'
<p><strong>Phishing</strong> is a cyberattack where criminals pretend to be someone you trust (your school, a bank, GCash, a courier or a teacher) to trick you into clicking a link, opening a file or giving away information such as passwords and OTPs.</p>
<h3>Common types</h3>
<ul>
  <li><strong>Email phishing</strong> - mass emails that copy the look of real organizations.</li>
  <li><strong>Spear phishing</strong> - a targeted message that uses your name, department or position.</li>
  <li><strong>Smishing</strong> - phishing through SMS or chat apps ("Your parcel is on hold, pay here").</li>
  <li><strong>Vishing</strong> - phishing through phone calls.</li>
</ul>
<h3>Why schools are targeted</h3>
<p>Student and employee accounts give access to grades, personal records, scholarship funds and payroll. One stolen password can be used to send more phishing emails from a trusted school address.</p>
<div class="tip"><strong>Remember:</strong> legitimate offices will never ask for your password or OTP through email, text or chat.</div>
<h3>Real-world example</h3>
<p>In many universities, attackers send "Your student portal will be deactivated" emails during enrollment week, when students are busy and expect messages from the Registrar. Victims who log in on the fake page lose their accounts within minutes.</p>
HTML,
        ],
        [
            'title' => 'Spotting the Warning Signs',
            'content' => <<<'HTML'
<p>Most phishing messages share the same warning signs. Train yourself to check them every time.</p>
<h3>1. The sender address does not match</h3>
<p>The display name may say "IT Support", but the real address is <code>it-support@secur3mind-helpdesk.com</code>. Look for misspellings (3 instead of e), extra words, or free email domains.</p>
<h3>2. Urgency, threats or prizes</h3>
<p>"Your account will be locked in 24 hours", "Final notice", "You won a laptop". Pressure makes you act before you think.</p>
<h3>3. Suspicious links</h3>
<p>Hover over a link (or long-press on a phone) to see the real address <em>before</em> clicking. A link that says <code>portal.university.edu.ph</code> may actually go to <code>portal-university.verify-login.net</code>.</p>
<h3>4. Unexpected attachments</h3>
<p>Invoices, "grades", "payroll" or "delivery forms" you did not ask for, especially files ending in <code>.exe</code>, <code>.zip</code>, <code>.html</code> or Office files that ask you to "Enable Content".</p>
<h3>5. Requests for credentials or money</h3>
<p>Any message asking you to "verify" your password, OTP, bank details or to send a payment is a major red flag.</p>
<div class="warning"><strong>Generic greeting + urgency + link = stop and verify.</strong></div>
HTML,
        ],
        [
            'title' => 'What To Do With a Suspicious Email',
            'content' => <<<'HTML'
<h3>If you receive a suspicious message</h3>
<ol>
  <li><strong>Do not click</strong> any link, button or attachment.</li>
  <li><strong>Do not reply</strong>, even to say "is this real?".</li>
  <li><strong>Verify</strong> through an official channel you already know: the school website, the office phone number in the directory, or by visiting the office.</li>
  <li><strong>Report</strong> it to the IT Department (use the Report button or forward it as an attachment to the official IT helpdesk address).</li>
  <li><strong>Delete</strong> it after reporting.</li>
</ol>
<h3>If you already clicked or entered your password</h3>
<ol>
  <li>Change your password immediately from the <em>real</em> website.</li>
  <li>Turn on multi-factor authentication (MFA).</li>
  <li>Report to the IT Department right away. The faster they know, the faster they can block the attacker.</li>
  <li>Change the password of any other account that used the same password.</li>
</ol>
<div class="tip"><strong>Reporting is never embarrassing.</strong> Your report helps IT warn everyone else in the institution.</div>
HTML,
        ],
    ],

    'followup' => [
        'title' => 'Phishing Review: The SLAM Method',
        'content' => <<<'HTML'
<p>You missed some phishing questions or chose an unsafe option, so here is a quick review. Use <strong>SLAM</strong> before acting on any email:</p>
<ul>
  <li><strong>S - Sender:</strong> Is the email address exactly the official one? Check every letter.</li>
  <li><strong>L - Links:</strong> Hover first. Does the real link go to the official domain?</li>
  <li><strong>A - Attachments:</strong> Were you expecting it? Is it an executable or macro file?</li>
  <li><strong>M - Message:</strong> Is there urgency, a threat, a prize, or a request for your password/OTP?</li>
</ul>
<div class="warning">If any SLAM check fails: do not click, verify through an official channel, and report to IT.</div>
<p>When you are ready, retake the Phishing quiz to complete your follow-up training.</p>
HTML,
    ],

    'quiz' => [
        'title' => 'Phishing Awareness Quiz',
        'questions' => [
            [
                'question' => 'An email says your school account will be locked in 24 hours unless you "verify now" using a link. What is the biggest red flag?',
                'choices' => ['It uses the school logo', 'It creates urgency and threatens you to make you act fast', 'It was sent in the morning', 'It is written in English'],
                'correct' => 1,
                'explanation' => 'Urgency and threats ("locked in 24 hours") are classic phishing tactics designed to make you act before you think.',
            ],
            [
                'question' => 'What should you do BEFORE clicking a link in an email?',
                'choices' => ['Click it quickly before it expires', 'Forward it to friends to ask', 'Hover over (or long-press) the link to see the real web address', 'Reply to the sender asking if it is safe'],
                'correct' => 2,
                'explanation' => 'Hovering shows the real destination. The text of a link can say one thing while the actual address goes somewhere else.',
            ],
            [
                'question' => 'Which sender address is MOST suspicious?',
                'choices' => ['registrar@university.edu.ph', 'registrar@univ3rsity-edu.com', 'helpdesk@university.edu.ph', 'library@university.edu.ph'],
                'correct' => 1,
                'explanation' => '"univ3rsity-edu.com" uses a number 3 instead of the letter e and a different domain. Attackers register look-alike domains.',
            ],
            [
                'question' => 'You clicked a phishing link and typed your password on the fake page. What should you do FIRST?',
                'choices' => ['Wait and see if anything happens', 'Delete the email so no one knows', 'Change your password on the real site and report it to IT immediately', 'Log out and restart your computer'],
                'correct' => 2,
                'explanation' => 'Change the password right away and report to IT so they can secure your account and warn others.',
            ],
            [
                'question' => 'Phishing done through SMS or text messages is called:',
                'choices' => ['Vishing', 'Smishing', 'Tailgating', 'Spoofing'],
                'correct' => 1,
                'explanation' => 'Smishing = SMS phishing. Vishing is voice (phone call) phishing.',
            ],
        ],
    ],

    'scenarios' => [
        [
            'title' => 'Account Lock Warning',
            'type' => 'email',
            'content' => <<<'HTML'
<div class="mail-meta">
  <strong>From:</strong> SecureMind IT Support &lt;it-support@secur3mind-helpdesk.com&gt;<br>
  <strong>To:</strong> you@university.edu.ph<br>
  <strong>Date:</strong> Today, 7:12 AM
  <span class="mail-subject">URGENT: Your account will be locked in 24 hours</span>
</div>
<p>Dear User,</p>
<p>We detected unusual sign-in activity on your account. For your protection, your email and student portal access <strong>will be locked in 24 hours</strong> unless you verify your identity.</p>
<p>Click below to verify now:</p>
<p><span class="sim-link">http://secur3mind-helpdesk.com/verify-account?id=88213</span></p>
<p>Failure to verify will result in permanent deletion of your files.</p>
<p>Thank you,<br>IT Support Team</p>
HTML,
            'options' => [
                ['Click the link and verify my account', false, 'Unsafe. The sender domain "secur3mind-helpdesk.com" is a look-alike, and the message uses urgency and threats. The link leads to a fake login page that steals passwords.'],
                ['Reply with my username and password so IT can fix it', false, 'Unsafe. No real IT department will ever ask for your password by email. Replying sends your credentials straight to the attacker.'],
                ['Report the email to the IT Department through the official channel', true, 'Safe and best! Reporting lets IT block the sender and warn everyone. You verified nothing through the suspicious message itself.'],
                ['Ignore it and delete the email', true, 'Safe - you avoided the trap. Reporting it first is even better, because it helps IT protect other users who may fall for it.'],
            ],
        ],
        [
            'title' => 'Urgent Payroll Email',
            'type' => 'email',
            'content' => <<<'HTML'
<div class="mail-meta">
  <strong>From:</strong> Finance Office &lt;payroll@finance-office-ph.net&gt;<br>
  <strong>To:</strong> all-staff@university.edu.ph<br>
  <strong>Date:</strong> Thursday, 4:47 PM
  <span class="mail-subject">Payroll Update Required Before Friday Cut-off</span>
</div>
<p>Good afternoon,</p>
<p>Due to our new payroll system, all employees must re-submit their bank account details <strong>before Friday 12:00 NN</strong> or their salary will be delayed.</p>
<p>Please open the attached form, click <em>Enable Content</em>, and fill in your details. You may also update online here: <span class="sim-link">http://finance-office-ph.net/payroll-update</span></p>
<p><span class="sim-attachment"><i class="bi bi-file-earmark-excel"></i> Payroll_Update_Form.xlsm</span></p>
<p>Finance Office</p>
HTML,
            'options' => [
                ['Open the attachment and click "Enable Content"', false, 'Unsafe. Macro-enabled files (.xlsm) that ask you to "Enable Content" can install malware. The sender domain is also not the official school domain.'],
                ['Use the link to update my bank details before the deadline', false, 'Unsafe. This is a payroll-diversion scam: your salary would be sent to the attacker\'s account. The deadline is fake pressure.'],
                ['Call the Finance Office using the number in the school directory to verify', true, 'Safe! Verifying through a channel you already trust (not the one in the email) is the correct way to confirm any request involving money.'],
                ['Forward the email to my co-workers so they can update too', false, 'Unsafe. Forwarding spreads the phishing email. Report it to the IT Department instead so they can warn everyone properly.'],
            ],
        ],
    ],
];
