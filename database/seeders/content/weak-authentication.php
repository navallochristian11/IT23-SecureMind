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
    ],
];
