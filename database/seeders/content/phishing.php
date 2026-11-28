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
        [
            'title' => 'Fake Login Pages, QR Codes and Smishing',
            'content' => <<<'HTML'
<p>Most phishing messages lead to a <strong>fake login page</strong> that looks exactly like the real one. The only reliable way to tell is to <strong>read the web address</strong>.</p>
<h3>How to read a web address</h3>
<p>The real owner of a site is the part right before the first single <code>/</code> (the <em>domain</em>). Words in front of it are decoys:</p>
<ul>
  <li><code>https://portal.university.edu.ph/login</code> - the domain is <strong>university.edu.ph</strong>. Legitimate.</li>
  <li><code>https://university-edu-ph.portal-login.co/sso</code> - the domain is <strong>portal-login.co</strong>. Fake.</li>
  <li><code>https://university.edu.ph.grades-portal.info/login</code> - the domain is <strong>grades-portal.info</strong>. Fake.</li>
</ul>
<div class="warning"><strong>The padlock does not mean "safe".</strong> It only means the connection is encrypted. Attackers get free padlock (HTTPS) certificates for their fake sites in minutes.</div>
<h3>Hover before you click</h3>
<p>On a computer, rest your mouse on a link or button: the real address appears at the bottom-left of the window. On a phone, press and hold the link. In the <strong>Phishing Inbox Simulation</strong> you can practice this on every link.</p>
<h3>QR code phishing ("quishing")</h3>
<p>A QR code is just a hidden link, so you cannot hover over it. Attackers print fake posters ("Free Wi-Fi", "Pay your parking fine") or stick their own QR code over a real one. If a QR code leads to a login or payment page, close it and go to the official site yourself.</p>
<h3>Smishing (SMS phishing)</h3>
<p>Fake courier fees, "account locked" alerts and prize messages arrive by text. Small amounts (like P35) are used so you do not think twice, but the real goal is your card, e-wallet or account details.</p>
<div class="tip"><strong>Safe habit:</strong> never log in from a link in a message. Type the address you know, or use the official app or a saved bookmark.</div>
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
            // ---- Image-based questions (mock screenshots in public/images/training/phishing) ----
            [
                'question' => 'You hover your mouse over the button in this email. Look at the bottom-left corner of the window. What does it tell you?',
                'image' => 'images/training/phishing/mailbox-full.svg',
                'image_alt' => 'Email from Mail Administrator saying the mailbox is 98% full, with the real link shown in the status bar',
                'choices' => [
                    'The button really goes to univ-mailcenter.com, not to the university\'s own domain, so the email is phishing',
                    'The email is safe because it comes from the "Mail Administrator"',
                    'The email is safe because the storage bar shows a real problem',
                    'Hovering is useless; you have to click the link to see where it goes',
                ],
                'correct' => 0,
                'explanation' => 'Hovering shows the real destination in the status bar. "univ-mailcenter.com" is not "university.edu.ph". Fake "mailbox full" warnings with a 24-hour deadline are one of the most common credential-phishing lures.',
            ],
            [
                'question' => 'A link in a text message opened this page. It shows a padlock and the school name. Should you sign in?',
                'image' => 'images/training/phishing/fake-portal-login.svg',
                'image_alt' => 'Browser showing a University Student Portal sign-in page on university-edu-ph.portal-login.co with a padlock',
                'choices' => [
                    'Yes, the padlock proves the site is official',
                    'Yes, because the address starts with https://',
                    'No. The real domain is portal-login.co; a padlock only means the connection is encrypted, not that the site is genuine',
                    'Only if the page loads quickly',
                ],
                'correct' => 2,
                'explanation' => 'Read the domain right before the first single "/": here it is portal-login.co. "university-edu-ph" at the front is only a decoy. Attackers get free HTTPS certificates too, so type the real portal address yourself instead.',
            ],
            [
                'question' => 'You have not ordered anything recently. What is the safest response to this text message?',
                'image' => 'images/training/phishing/smishing-parcel.svg',
                'image_alt' => 'SMS from SwiftParcel asking you to pay a 35 peso customs fee within 12 hours through a link',
                'choices' => [
                    'Pay the P35 because it is only a small amount',
                    'Tap the link just to check the parcel details',
                    'Do not tap the link; check your orders in the courier\'s official app or website, then delete and report the text',
                    'Reply STOP so they remove your number',
                ],
                'correct' => 2,
                'explanation' => 'This is smishing. A small "fee" is used to steal card or e-wallet details. The domain delivery-fee.top is not the courier. Replying, even with STOP, confirms that your number is active.',
            ],
            [
                'question' => 'You see this poster in a hallway. The QR code looks like a sticker pasted over the printed one. What is the main risk?',
                'image' => 'images/training/phishing/qr-wifi-poster.svg',
                'image_alt' => 'Poster for free campus Wi-Fi asking you to scan a QR code sticker and sign in with your student portal account',
                'choices' => [
                    'None, QR codes cannot be malicious',
                    'Quishing: the code can open a fake login page that steals your student portal password',
                    'The QR code will use up all your mobile data',
                    'The Wi-Fi might be slow',
                ],
                'correct' => 1,
                'explanation' => 'QR phishing ("quishing") hides the link inside an image, so you cannot hover to check it. A sticker over a printed code is a strong sign of tampering. Get Wi-Fi instructions from the official IT website or office.',
            ],
            [
                'question' => 'Which set of red flags appears in this scholarship email?',
                'image' => 'images/training/phishing/scholarship-gmail.svg',
                'image_alt' => 'Email from scholarship.office.univ@gmail.com announcing a 15,000 peso grant and asking for bank details, ID photos and a 500 peso fee',
                'choices' => [
                    'It congratulates you and mentions a grant amount',
                    'A free Gmail sender, a different Reply-To, requests for bank details and IDs, an upfront "processing fee" and a 48-hour deadline',
                    'It was sent late at night',
                    'It is addressed to your school email',
                ],
                'correct' => 1,
                'explanation' => 'Real scholarship offices use the official school domain and never charge a fee to release a grant. Requests for IDs and bank details, plus secrecy and a deadline, point to fraud and identity theft.',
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
        [
            'title' => '"Grades Are Out!" Login Page',
            'type' => 'webpage',
            'content' => <<<'HTML'
<div class="browser-tabs"><div class="browser-tab"><i class="bi bi-mortarboard"></i> Student Portal - Sign in</div></div>
<div class="browser-bar">
  <i class="bi bi-arrow-left"></i> <i class="bi bi-arrow-clockwise"></i>
  <div class="browser-url"><i class="bi bi-lock-fill"></i> https://<span class="url-host">university.edu.ph.grades-portal.info</span>/login</div>
</div>
<div class="browser-page">
  <p class="small text-muted mb-3">A classmate posted <em>"Grades are out na! Check here"</em> with a link in your class group chat. You tapped it and this page opened:</p>
  <div class="fake-login">
    <div class="text-center mb-3"><strong class="text-navy">University Student Portal</strong><div class="small text-muted">Sign in to view your final grades</div></div>
    <div class="fake-input">Student number or email</div>
    <div class="fake-input">Password</div>
    <span class="fake-button btn-blue">Sign in</span>
  </div>
</div>
HTML,
            'options' => [
                ['Sign in quickly to see my grades', false, 'Unsafe. The domain is grades-portal.info. "university.edu.ph" at the start is only a decoy subdomain. Your password would go straight to the attacker, who can then post the same link from YOUR account.'],
                ['Read the address bar, close the page, and open the portal by typing portal.university.edu.ph myself', true, 'Safe! You checked the real domain (the part right before the first single "/") and used the address you already know.'],
                ['Type a fake password first to test whether the page is real', false, 'Unsafe. Fake pages accept any password, so the test proves nothing, and the page may still try to install malware or collect what you type next.'],
                ['Tell the classmate and the group chat that the link is fake, and report it to IT', true, 'Safe. Your classmate\'s account may already be compromised. Warning the group and reporting it stops others from falling for it.'],
            ],
        ],
        [
            'title' => 'Parking Fine QR Code',
            'type' => 'situation',
            'image' => 'images/training/scenarios/qr-parking-ticket.svg',
            'image_alt' => 'Parking violation notice under a windshield wiper with a QR code to pay a 500 peso fine within 24 hours',
            'content' => <<<'HTML'
<h4 class="text-navy"><i class="bi bi-car-front"></i> Faculty Parking Area, 4:50 PM</h4>
<p>You return to your car and find this "Parking Violation Notice" under the wiper. It says you must pay a <strong>P500 fine within 24 hours</strong> or the car will be towed, and gives only a QR code to pay with your e-wallet.</p>
<p>You do not remember parking in a restricted zone.</p>
HTML,
            'options' => [
                ['Scan the QR code and pay right away to avoid towing', false, 'Unsafe. Fake parking tickets with QR codes are a real quishing scam. The code can lead to a fake payment page that steals your e-wallet login or card details.'],
                ['Verify with the campus security or traffic office in person or through their official number before paying anything', true, 'Safe! Official fines can be confirmed and paid through the real office. If it is fake, they will know and can warn others.'],
                ['Scan it only to see where it goes, without paying', false, 'Unsafe. Opening the link can already take you to a malicious page, and you cannot check the address before scanning.'],
                ['Take a photo of the notice and report it to campus security', true, 'Safe. Reporting helps security remove fake notices from other cars before someone pays.'],
            ],
        ],
    ],
];
