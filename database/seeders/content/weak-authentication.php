<?php

// Training content for the WEAK AUTHENTICATION PRACTICES topic (used by TrainingContentSeeder).
// The topic page also shows an interactive password-strength exercise (learn/partials/password-checker).

return [
    'topic' => [
        'name' => 'Weak Authentication Practices',
        'slug' => 'weak-authentication',
        'icon' => 'bi-key',
        'description' => 'Avoid weak and reused passwords, credential sharing and missing MFA. Includes a password-strength exercise.',
    ],

    'lessons' => [
        [
            'title' => 'Why Passwords Get Cracked',
            'content' => <<<'HTML'
<p>Attackers rarely "guess" passwords by hand. They use tools that try <strong>billions of combinations per second</strong> and lists of passwords leaked from previous data breaches.</p>
<h3>How passwords are attacked</h3>
<ul>
  <li><strong>Dictionary attacks</strong> - trying common words and passwords like <code>password</code>, <code>123456</code>, <code>iloveyou</code>.</li>
  <li><strong>Personal-info guessing</strong> - names, birthdays, pets, school (<code>JuanDC2004</code>).</li>
  <li><strong>Brute force</strong> - trying every combination. Short passwords fall in seconds.</li>
  <li><strong>Credential stuffing</strong> - using a password leaked from one site to log in to your other accounts.</li>
</ul>
<div class="warning"><strong>Password reuse is the biggest risk:</strong> if one website is breached, every account with the same password is exposed.</div>
<h3>Real-world example</h3>
<p>Billions of leaked usernames and passwords are traded online. Attackers automatically test them on email, social media, e-wallets and school portals.</p>
HTML,
        ],
        [
            'title' => 'Creating Strong Passwords and Passphrases',
            'content' => <<<'HTML'
<h3>Length beats complexity</h3>
<p>A long <strong>passphrase</strong> of random words is stronger and easier to remember than a short complex password.</p>
<ul>
  <li>Weak: <code>Password123</code> - common word + common numbers.</li>
  <li>Weak: <code>JuanDC2004</code> - name + birth year, easy to guess from social media.</li>
  <li>Strong: <code>Blue-Mango-Rides-7-Jeepneys!</code> - long, random, memorable.</li>
</ul>
<h3>Rules to follow</h3>
<ol>
  <li>Use at least <strong>12 characters</strong> (longer is better).</li>
  <li>Use a <strong>different password for every account</strong>.</li>
  <li>Avoid personal information such as names, birthdays and student numbers.</li>
  <li>Use a reputable <strong>password manager</strong> to remember them for you.</li>
</ol>
<div class="tip">Try the <strong>password-strength exercise</strong> on the Weak Authentication topic page to test sample passwords safely.</div>
HTML,
        ],
        [
            'title' => 'Multi-Factor Authentication and Account Sharing',
            'content' => <<<'HTML'
<h3>Multi-factor authentication (MFA)</h3>
<p>MFA asks for two or more proofs of identity:</p>
<ul>
  <li>Something you <strong>know</strong> - password or PIN.</li>
  <li>Something you <strong>have</strong> - phone with an authenticator app or OTP.</li>
  <li>Something you <strong>are</strong> - fingerprint or face.</li>
</ul>
<p>Even if your password is stolen, MFA stops most account takeovers. Turn it on for your school email, e-wallets and social media.</p>
<h3>Never share your account</h3>
<ul>
  <li>Your login is tied to <strong>you</strong>. Anything done with it is recorded under your name.</li>
  <li>If a co-worker's account is locked, they should contact the IT helpdesk, not borrow yours.</li>
  <li>Never share OTP codes, and never write passwords on sticky notes.</li>
  <li>Lock your screen when you leave and always log out of shared computers.</li>
</ul>
HTML,
        ],
        [
            'title' => 'MFA Fatigue, OTP Scams and Account Recovery',
            'content' => <<<'HTML'
<p>MFA stops most account takeovers, so attackers now try to trick you into <strong>approving their sign-in</strong> or <strong>handing over the code</strong>.</p>
<h3>MFA fatigue ("push bombing")</h3>
<p>The attacker already has your password and keeps triggering sign-in approvals, often late at night, hoping you tap <em>Approve</em> just to make them stop. Some will even call or message you pretending to be IT: "Please approve the prompt so we can fix your account."</p>
<div class="warning"><strong>A prompt you did not start means your password is already known.</strong> Tap <strong>Deny</strong>, change your password from the official site, and report it to IT right away.</div>
<h3>OTP scams</h3>
<ul>
  <li>A one-time password (OTP) authorizes a login or a payment. <strong>No real company or office will ever ask you to send it back.</strong></li>
  <li>Read the OTP message itself: it usually says "Never share this code, even with our staff".</li>
  <li>"Customer support" asking for the code "to cancel a transaction" is always a scam.</li>
</ul>
<h3>Sign-in alerts and account recovery</h3>
<ul>
  <li>Treat "new sign-in" alerts seriously. If it was not you, open the portal yourself (not through the email) and change your password.</li>
  <li>Security questions such as "your first pet" can often be guessed from social media. Use made-up answers and store them in a password manager.</li>
  <li>Keep your recovery email and phone number up to date so you can regain access quickly.</li>
</ul>
<h3>Shared and public computers</h3>
<ul>
  <li>Choose <strong>Never</strong> when a lab or library computer offers to save your password.</li>
  <li>Always log out and close the browser. Lock your own screen with <kbd>Windows</kbd> + <kbd>L</kbd> when you step away.</li>
</ul>
HTML,
        ],
    ],

    'followup' => [
        'title' => 'Weak Authentication Review',
        'content' => <<<'HTML'
<p>Quick review before you retake the quiz:</p>
<ul>
  <li><strong>Long passphrases</strong> (12+ characters, random words) beat short complex passwords.</li>
  <li><strong>One account, one password.</strong> Reuse lets one breach unlock everything.</li>
  <li><strong>No personal info</strong> such as names, birthdays or student numbers.</li>
  <li><strong>Turn on MFA</strong> and never share OTPs.</li>
  <li><strong>Never share or borrow accounts.</strong> Locked out? Contact IT.</li>
</ul>
<p>Retake the Weak Authentication quiz to complete your follow-up training.</p>
HTML,
    ],

    'quiz' => [
        'title' => 'Authentication Practices Quiz',
        'questions' => [
            [
                'question' => 'Which password is the STRONGEST?',
                'choices' => ['Password123', 'JuanDC2004', 'Juan@2004', 'Blue-Mango-Rides-7-Jeepneys!'],
                'correct' => 3,
                'explanation' => 'A long passphrase of random words is much harder to crack than short passwords built from common words, names or birth years.',
            ],
            [
                'question' => 'Why is using the same password on many sites dangerous?',
                'choices' => ['It is harder to remember', 'If one site is breached, attackers can log in to your other accounts', 'Websites do not allow it', 'It makes your internet slower'],
                'correct' => 1,
                'explanation' => 'This is called credential stuffing: leaked passwords are automatically tried on other services.',
            ],
            [
                'question' => 'What is multi-factor authentication (MFA)?',
                'choices' => ['Using two or more different proofs of identity, such as a password and a phone code', 'Having many passwords written down', 'Changing your password every day', 'Logging in on multiple devices'],
                'correct' => 0,
                'explanation' => 'MFA combines factors you know, have or are, so a stolen password alone is not enough.',
            ],
            [
                'question' => 'A co-worker asks to borrow your login because their account is locked. What should you do?',
                'choices' => ['Share it since they are trusted', 'Log in for them and let them use your computer', 'Politely refuse and tell them to contact the IT helpdesk', 'Share it, then change your password later'],
                'correct' => 2,
                'explanation' => 'Your account is your identity. Everything done with it is recorded as you. IT can unlock their account safely.',
            ],
            [
                'question' => 'What is the safest way to keep track of many different passwords?',
                'choices' => ['A sticky note on your monitor', 'A text file named passwords.txt', 'A reputable password manager', 'Use the same password everywhere'],
                'correct' => 2,
                'explanation' => 'Password managers store long unique passwords in an encrypted vault protected by one strong master password.',
            ],
            // ---- Image-based questions (mock screenshots in public/images/training/weak-authentication) ----
            [
                'question' => 'You are woken up at 2 AM by these sign-in approval requests that you did not start. What is happening and what should you do?',
                'image' => 'images/training/weak-authentication/mfa-fatigue.svg',
                'image_alt' => 'Phone lock screen at 2:13 AM showing six Authenticator notifications asking to approve a sign-in to your University account',
                'choices' => [
                    'The app is glitching; approve one so the alerts stop',
                    'Someone has your password and is trying MFA fatigue: deny them all, change your password and report it to IT',
                    'It is a normal system update; ignore it',
                    'Turn off MFA so the alerts stop',
                ],
                'correct' => 1,
                'explanation' => 'MFA fatigue ("push bombing") floods you with prompts, hoping you approve one by mistake. The prompts prove your password is already known, so change it right away.',
            ],
            [
                'question' => 'What is the security problem in this picture?',
                'image' => 'images/training/weak-authentication/sticky-note.svg',
                'image_alt' => 'Front desk monitor with a sticky note showing the portal username jdelacruz and password Summer2026!, same for email',
                'choices' => [
                    'The monitor is too old',
                    'The password is written on a sticky note that visitors can read, and the same password is reused for email',
                    'The username is too short',
                    'There is no problem because the office is locked at night',
                ],
                'correct' => 1,
                'explanation' => 'Anyone walking past the front desk can read and reuse the password, and "Summer2026!" is a predictable season + year pattern. Use a password manager and a different password for every account.',
            ],
            [
                'question' => 'Juan uses the same password everywhere, and an online shop he used was breached. What attack is shown here?',
                'image' => 'images/training/weak-authentication/password-reuse.svg',
                'image_alt' => 'Diagram: a breached online shop leaks Juan\'s password and an attacker tool tries it on his school portal, email, e-wallet and social media',
                'choices' => ['Brute force', 'Credential stuffing', 'Shoulder surfing', 'Tailgating'],
                'correct' => 1,
                'explanation' => 'Credential stuffing: automated tools try leaked email and password pairs on many other sites. Unique passwords (and MFA) stop one breach from becoming many.',
            ],
            [
                'question' => 'You received both of these messages. What should you do with the 6-digit code?',
                'image' => 'images/training/weak-authentication/otp-sms.svg',
                'image_alt' => 'SMS with a PayWallet OTP that says never share it, followed by a message from an unknown number claiming to be support and asking for the code',
                'choices' => [
                    'Reply with the code so they can cancel the transfer',
                    'Call the number back and read the code to them',
                    'Never share it: the real OTP message itself says not to give it to anyone, including staff',
                    'Share only the first three digits',
                ],
                'correct' => 2,
                'explanation' => 'An OTP authorizes a login or a transaction. The "support" message is a scam designed to make you hand over the code. Check your account only through the official app.',
            ],
            [
                'question' => 'You live in Davao and were asleep at 3:41 AM. You receive this alert from university.edu.ph. What should you do?',
                'image' => 'images/training/weak-authentication/new-signin-alert.svg',
                'image_alt' => 'Security alert email from no-reply@university.edu.ph about a new sign-in from Lagos, Nigeria at 3:41 AM',
                'choices' => [
                    'Ignore it; alerts like this are usually wrong',
                    'Reply to the email with your password so IT can check',
                    'Open the portal yourself (not through an email link), change your password, check your MFA settings and report it to IT',
                    'Create a new account and stop using the old one',
                ],
                'correct' => 2,
                'explanation' => 'This alert is legitimate (official domain, no request for your password), and it shows someone else signed in with your password. Act fast through official channels.',
            ],
        ],
    ],

    'scenarios' => [
        [
            'title' => 'Borrowing Your Login',
            'type' => 'message',
            'content' => <<<'HTML'
<div class="chat-header"><i class="bi bi-chat-dots"></i> Office chat · Liza (Finance Office)</div>
<div class="chat-bubble"><small>Liza · 4:12 PM</small>Hi! Emergency po. My account got locked after I typed my password wrong too many times.</div>
<div class="chat-bubble"><small>Liza · 4:12 PM</small>I need to encode the payroll before 5 PM. Can I borrow your login for 10 minutes? I promise I'll log out right after.</div>
<div class="chat-bubble"><small>Liza · 4:13 PM</small>Just send your username and password here. Thank you so much!</div>
HTML,
            'options' => [
                ['Send my username and password since Liza is a trusted co-worker', false, 'Unsafe. Sharing credentials breaks accountability, and chat messages can be read by others. Liza\'s account might also be compromised and this could be an attacker.'],
                ['Log in on my computer and let her use it for 10 minutes', false, 'Unsafe. Everything she does will be recorded under your name, and she gets access to all of your data and permissions.'],
                ['Politely refuse and tell her to contact the IT helpdesk to unlock her account', true, 'Safe! IT can unlock her account quickly and safely. Your account stays yours, and accountability is preserved.'],
            ],
        ],
        [
            'title' => 'Choosing a New Password',
            'type' => 'situation',
            'content' => <<<'HTML'
<h4 class="text-navy"><i class="bi bi-person-lock"></i> Student Portal - Password Change Required</h4>
<p>Your password expired. The portal asks you to create a new one. You are thinking of these options:</p>
<ul>
  <li><code>Password123</code></li>
  <li><code>JuanDC2004</code> (your name and birth year)</li>
  <li>The same password you use for Facebook</li>
  <li><code>Blue-Mango-Rides-7-Jeepneys!</code></li>
</ul>
<p>Which one should you choose?</p>
HTML,
            'options' => [
                ['Password123', false, 'Unsafe. It is one of the most common passwords in the world and is cracked instantly by dictionary attacks.'],
                ['JuanDC2004', false, 'Unsafe. Names and birth years are easy to find on social media and are among the first guesses attackers try.'],
                ['The same password I use for Facebook', false, 'Unsafe. If Facebook or any site with that password is breached, attackers will try it on your school account (credential stuffing).'],
                ['Blue-Mango-Rides-7-Jeepneys!', true, 'Safe! A long, unique passphrase of random words is strong and easy to remember. Add MFA for even better protection.'],
            ],
        ],
        [
            'title' => '2 AM Sign-in Approvals',
            'type' => 'message',
            'content' => <<<'HTML'
<div class="chat-header"><i class="bi bi-phone-vibrate"></i> Lock screen notifications · 2:14 AM</div>
<div class="chat-bubble"><small>Authenticator · 2:09 AM</small><strong>Approve sign-in?</strong> University account · Location: unknown</div>
<div class="chat-bubble"><small>Authenticator · 2:11 AM</small><strong>Approve sign-in?</strong> University account · Location: unknown</div>
<div class="chat-bubble"><small>Authenticator · 2:13 AM</small><strong>Approve sign-in?</strong> University account · Location: unknown</div>
<div class="chat-bubble"><small>+63 998 *** 7731 · 2:14 AM</small>Hi, this is IT Security. We are fixing a problem on your account tonight. Please tap APPROVE on the next prompt so the notifications will stop. Thanks!</div>
HTML,
            'options' => [
                ['Tap Approve on the next prompt so the notifications stop and I can sleep', false, 'Unsafe. Approving lets the attacker into your account. Repeated prompts plus a "please approve" message is a textbook MFA fatigue attack.'],
                ['Deny every prompt, change my password from the official portal now, and report it to IT', true, 'Safe! The prompts prove your password is known. Denying blocks the sign-in, and changing the password stops new attempts. IT can check for other compromised accounts.'],
                ['Ignore them and check in the morning', false, 'Unsafe. The attacker keeps trying, and a sleepy tap on Approve later would let them in. Act now: deny, change the password, report.'],
                ['Reply to the "IT Security" number to ask why they need access', false, 'Unsafe. Talking to the attacker only gives them a chance to pressure you further. Real IT staff never ask you to approve a prompt you did not start.'],
            ],
        ],
        [
            'title' => 'Shared Lab Computer: Save Password?',
            'type' => 'situation',
            'image' => 'images/training/scenarios/save-password-prompt.svg',
            'image_alt' => 'Browser on Computer Lab 3, PC-14, offering to save the student portal password',
            'content' => <<<'HTML'
<h4 class="text-navy"><i class="bi bi-pc-display"></i> Computer Lab 3, PC-14</h4>
<p>You signed in to the Student Portal on a lab computer that every class uses. The browser asks whether to <strong>save your password</strong>. Your next class starts in two minutes.</p>
HTML,
            'options' => [
                ['Click Save, so logging in is faster next time', false, 'Unsafe. The next student on PC-14 could open your portal, grades and personal data, or view the saved password in the browser settings.'],
                ['Click Never, then log out of the portal and close the browser before leaving', true, 'Safe! On shared computers never save passwords, always log out, and close the browser so no session stays open.'],
                ['Click Save now and delete it from the browser settings later', false, 'Unsafe. "Later" is easy to forget, and anyone who uses the computer in the meantime has access.'],
                ['Click Never but leave the portal open because the next class may need the computer', false, 'Unsafe. An open session is just as dangerous as a saved password. Always log out on shared computers.'],
            ],
        ],
    ],
];
