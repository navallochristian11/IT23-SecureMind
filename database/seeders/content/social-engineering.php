<?php

// Training content for the SOCIAL ENGINEERING topic (used by TrainingContentSeeder).

return [
    'topic' => [
        'name' => 'Social Engineering',
        'slug' => 'social-engineering',
        'icon' => 'bi-people',
        'description' => 'Recognize manipulation tricks such as fake IT callers, pretexting and tailgating that target people instead of computers.',
    ],

    'lessons' => [
        [
            'title' => 'What Is Social Engineering?',
            'content' => <<<'HTML'
<p><strong>Social engineering</strong> is the art of manipulating people into giving up information or access. Instead of hacking a computer, the attacker "hacks" human trust, helpfulness and fear.</p>
<h3>Common techniques</h3>
<ul>
  <li><strong>Pretexting</strong> - inventing a believable story ("I'm from IT", "I'm the new dean's assistant").</li>
  <li><strong>Impersonation</strong> - pretending to be a teacher, officer, bank agent or delivery rider.</li>
  <li><strong>Baiting</strong> - leaving infected USB drives or offering free items to make you take an action.</li>
  <li><strong>Tailgating</strong> - following an authorized person into a restricted area.</li>
  <li><strong>Quid pro quo</strong> - offering a favor (free software, a fix) in exchange for information.</li>
</ul>
<h3>Psychological triggers attackers use</h3>
<p><strong>Authority</strong> ("The VP needs this now"), <strong>urgency</strong> ("in 10 minutes"), <strong>fear</strong> ("you will be suspended"), <strong>helpfulness</strong> ("please, my hands are full") and <strong>curiosity</strong> ("Salary list 2026.xlsx").</p>
<div class="tip"><strong>Golden rule:</strong> Stop, verify through an official channel, then act.</div>
HTML,
        ],
        [
            'title' => 'Pretexting and Fake IT Support',
            'content' => <<<'HTML'
<p>One of the most common attacks in schools is a call or chat from someone claiming to be from the <strong>IT Department</strong>, the bank, or a government office.</p>
<h3>How the attack usually goes</h3>
<ol>
  <li>The caller knows your name and department (often taken from social media or the school website).</li>
  <li>They describe a "problem" with your account to make you worried.</li>
  <li>They ask you to read back an <strong>OTP</strong>, give your password, or install a "remote support" app.</li>
</ol>
<div class="warning"><strong>An OTP is like the key to your house.</strong> The real IT Department never needs your OTP or password to fix your account.</div>
<h3>What to do</h3>
<ul>
  <li>Politely refuse and end the call or chat.</li>
  <li>Contact the IT helpdesk using the number or email on the official school website.</li>
  <li>Report the incident so others can be warned.</li>
</ul>
<h3>Real-world example</h3>
<p>Many e-wallet users in the Philippines have lost their savings after a "customer support agent" asked them to share the OTP sent to their phone "to cancel a suspicious transaction".</p>
HTML,
        ],
        [
            'title' => 'Tailgating, Shoulder Surfing and Baiting',
            'content' => <<<'HTML'
<p>Social engineering also happens in the physical world, inside campus buildings and offices.</p>
<h3>Tailgating (piggybacking)</h3>
<p>Someone without access follows you through a secured door, for example into the Registrar's records room, the server room or a faculty office. They often carry boxes or look busy so you will hold the door.</p>
<h3>Shoulder surfing</h3>
<p>Someone watches you type your password or PIN, or reads your screen in the library or computer lab.</p>
<h3>Baiting</h3>
<p>A USB drive labeled "Exam Answers" or "Faculty Salaries" is left in a hallway. Plugging it in can install malware.</p>
<h3>What to do</h3>
<ul>
  <li>Do not let people follow you into restricted areas. Ask them to use their own ID, or call security.</li>
  <li>Shield your screen and keyboard; lock your computer (<kbd>Windows</kbd> + <kbd>L</kbd>) when you leave.</li>
  <li>Never plug in unknown USB drives. Turn them over to the IT Department.</li>
</ul>
HTML,
        ],
        [
            'title' => 'Case Study: The 2020 Twitter Phone-Phishing Attack',
            'content' => <<<'HTML'
<p>On <strong>July 15, 2020</strong>, attackers took over dozens of famous Twitter accounts (politicians, celebrities and companies) and posted a Bitcoin scam. No malware was used. The attack worked because <strong>people were tricked over the phone</strong>.</p>
<h3>How the attack worked</h3>
<ol>
  <li><strong>Research:</strong> the attackers found Twitter employees who were working from home during the pandemic.</li>
  <li><strong>Vishing:</strong> they phoned those employees pretending to be from the company's <strong>IT department</strong>, saying they were fixing <strong>VPN problems</strong>, which were common at the time.</li>
  <li><strong>Fake VPN page:</strong> employees were sent to a look-alike VPN login page. As the employee typed their username, password and multi-factor code, the attackers used them on the real site <strong>in real time</strong>.</li>
  <li><strong>Internal tools:</strong> with those accounts, the attackers reached Twitter's internal admin tools and took control of high-profile accounts.</li>
</ol>
<h3>Impact</h3>
<ul>
  <li>Twitter reported that <strong>130 accounts</strong> were targeted, tweets were sent from <strong>45</strong>, private messages of <strong>36</strong> were accessed, and data from <strong>7</strong> was downloaded.</li>
  <li>The Bitcoin scam collected <strong>over US$118,000</strong> within hours.</li>
  <li>The New York State Department of Financial Services (NYDFS) noted weak access controls on internal tools, limited monitoring, and that Twitter had <strong>no Chief Information Security Officer</strong> at the time.</li>
</ul>
<h3>Lessons for our institution</h3>
<ul>
  <li><strong>Verify callers through a separate channel.</strong> Hang up and call the IT helpdesk using the number in the official directory. Caller ID can be faked.</li>
  <li><strong>Never type your password or read a code while someone waits on the phone.</strong> Real IT staff never need them.</li>
  <li><strong>Check the address of every login page</strong>, even when "IT" sends it.</li>
  <li><strong>Use phishing-resistant MFA</strong> (security keys or number matching) and give admin tools only to people who need them.</li>
  <li><strong>Report suspicious calls immediately</strong>, so IT can warn everyone before the attacker calls the next person.</li>
</ul>
<div class="tip"><strong>Practice it:</strong> try the "VPN Helpdesk Call" scenario on this topic page.</div>
<p class="small text-muted">Sources: NYDFS, <em>Twitter Investigation Report</em> (October 2020); Twitter Support, "An update on our security incident" (July 2020).</p>
HTML,
        ],
    ],

    'followup' => [
        'title' => 'Social Engineering Review: Stop, Verify, Report',
        'content' => <<<'HTML'
<p>Social engineers rely on you acting quickly and politely. Slow down with these three steps:</p>
<ol>
  <li><strong>Stop</strong> - notice the trigger: authority, urgency, fear, a favor or curiosity.</li>
  <li><strong>Verify</strong> - confirm the person or request through an official channel you already know (directory number, office visit, school website).</li>
  <li><strong>Report</strong> - tell the IT Department or security, even if you are not sure.</li>
</ol>
<div class="warning">Never share an OTP or password, never hold a secured door for someone without an ID, and never plug in a found USB drive.</div>
<p>Retake the Social Engineering quiz to complete your follow-up training.</p>
HTML,
    ],

    'quiz' => [
        'title' => 'Social Engineering Quiz',
        'questions' => [
            [
                'question' => 'A caller says he is from the IT Department and needs the OTP sent to your phone to "fix your account". What should you do?',
                'choices' => ['Give the OTP because he knows your name', 'Give only half of the OTP', 'Refuse, end the call, and contact IT through the official helpdesk number', 'Ask him to call again tomorrow'],
                'correct' => 2,
                'explanation' => 'IT staff never need your OTP. Knowing your name proves nothing. Verify through the official helpdesk number.',
            ],
            [
                'question' => 'What is "tailgating"?',
                'choices' => ['Following an authorized person into a restricted area without using your own access', 'Sending many emails at once', 'Guessing passwords using a list', 'Watching videos while driving'],
                'correct' => 0,
                'explanation' => 'Tailgating (piggybacking) is entering a secured area by following someone who has access.',
            ],
            [
                'question' => '"Send the files now or you will be suspended!" Which psychological triggers does this message use?',
                'choices' => ['Curiosity and reward', 'Urgency and fear', 'Helpfulness and friendship', 'None, it is a normal request'],
                'correct' => 1,
                'explanation' => 'Pressure to act "now" (urgency) combined with a threat (fear) is a classic social engineering pattern.',
            ],
            [
                'question' => 'You find a USB drive labeled "Faculty Salaries 2026" in the parking lot. What is the best action?',
                'choices' => ['Plug it into a lab computer to find the owner', 'Plug it into your own laptop', 'Turn it over to the IT Department without plugging it in', 'Keep it as a spare USB'],
                'correct' => 2,
                'explanation' => 'This is baiting. The tempting label is meant to make you plug it in. Give it to IT without connecting it.',
            ],
            [
                'question' => 'Pretexting means:',
                'choices' => ['Writing a text before sending it', 'Creating a fake story or identity to trick someone into giving information', 'Encrypting a message', 'Backing up files before an update'],
                'correct' => 1,
                'explanation' => 'In pretexting, the attacker invents a believable scenario (the "pretext") to gain your trust.',
            ],
            // ---- Image-based questions (mock screenshots in public/images/training/social-engineering) ----
            [
                'question' => 'Your phone shows this caller ID. The caller asks you to log in to a "new VPN page" and read back the code you receive. What should you do?',
                'image' => 'images/training/social-engineering/vishing-call.svg',
                'image_alt' => 'Incoming call from University IT Helpdesk; the caller asks you to log in to a new VPN page and read back a 6-digit code',
                'choices' => [
                    'Follow the steps, because the caller ID says "University IT Helpdesk"',
                    'Give the code but not your password',
                    'End the call and call the IT helpdesk back using the number in the official directory',
                    'Ask for the caller\'s full name, then continue',
                ],
                'correct' => 2,
                'explanation' => 'Caller ID can be faked (spoofed). This is exactly how the 2020 Twitter attackers worked. Verify through a separate channel you look up yourself, and never read a code to anyone.',
            ],
            [
                'question' => 'During the same call, the "helpdesk" sends you this page and waits on the line. What gives it away?',
                'image' => 'images/training/social-engineering/fake-vpn-page.svg',
                'image_alt' => 'University Remote Access VPN sign-in page on vpn-university-support.com asking for username, password and MFA code',
                'choices' => [
                    'The page has a blue header',
                    'It asks for a username',
                    'The domain vpn-university-support.com is not the university\'s domain, and it asks for your password AND MFA code while the caller waits',
                    'The Connect button is too big',
                ],
                'correct' => 2,
                'explanation' => 'A real-time phishing page passes your password and MFA code to the attacker instantly, which defeats normal SMS or app codes. That is why caller verification and phishing-resistant MFA matter.',
            ],
            [
                'question' => 'What social engineering technique is shown in this picture?',
                'image' => 'images/training/social-engineering/tailgating-door.svg',
                'image_alt' => 'An employee taps an ID at the Records Room door while a visitor carrying boxes asks them to hold the door',
                'choices' => ['Phishing', 'Tailgating (piggybacking)', 'Shoulder surfing', 'Baiting'],
                'correct' => 1,
                'explanation' => 'The visitor uses friendliness and full hands to follow an authorized person through a secured door. Offer to carry the boxes while they tap their own ID, or call security.',
            ],
            [
                'question' => 'You receive these messages from an unknown number claiming to be the University President. What should you do?',
                'image' => 'images/training/social-engineering/president-gift-cards.svg',
                'image_alt' => 'Chat from an unknown number named Dr. Ramon Santos (President) asking you to buy five gift cards and send photos of the codes, and to keep it confidential',
                'choices' => [
                    'Buy the gift cards quickly because the President is busy',
                    'Send photos of only half of the codes',
                    'Do not buy anything; verify by calling the President\'s office using the official directory number, then report the messages',
                    'Reply and ask for proof such as an employee ID number',
                ],
                'correct' => 2,
                'explanation' => 'Gift cards, urgency, secrecy and a new number are the signature of authority ("CEO") fraud. Gift card codes work like cash and cannot be recovered once sent.',
            ],
            [
                'question' => 'Why is commenting your "hacker name" on this post risky?',
                'image' => 'images/training/social-engineering/social-media-quiz.svg',
                'image_alt' => 'Social media post asking people to comment their first pet, the street they grew up on and their mother\'s maiden name',
                'choices' => [
                    'It is not risky; it is only for fun',
                    'Your answers match common security questions used to reset passwords',
                    'It uses too much mobile data',
                    'The post might be deleted later',
                ],
                'correct' => 1,
                'explanation' => 'First pets, childhood streets and maiden names are classic password-reset questions. These "fun" posts collect them in public. Use made-up answers for security questions and store them in a password manager.',
            ],
        ],
    ],

    'scenarios' => [
        [
            'title' => 'The "IT Department" Message',
            'type' => 'message',
            'content' => <<<'HTML'
<div class="chat-header"><i class="bi bi-phone"></i> Text message · +63 917 *** 4821</div>
<div class="chat-bubble"><small>+63 917 *** 4821 · 8:03 AM</small>Good morning po! This is Mark from the University IT Department. We detected a problem with your student portal account.</div>
<div class="chat-bubble"><small>+63 917 *** 4821 · 8:04 AM</small>To avoid losing your enrollment records, we will reset it for you now. We just sent a 6-digit OTP to your phone.</div>
<div class="chat-bubble"><small>+63 917 *** 4821 · 8:04 AM</small>Please reply with the OTP within 5 minutes so we can finish. Thank you!</div>
<div class="chat-bubble me"><small>You · 8:05 AM</small>Oh, I did get a code...</div>
HTML,
            'options' => [
                ['Reply with the OTP so they can fix my account quickly', false, 'Unsafe. The OTP lets the attacker log in as you or reset your password. Real IT staff never ask for your OTP.'],
                ['Ask for his employee ID first, then send the OTP if he gives one', false, 'Unsafe. An ID number can be made up in seconds. Never share an OTP with anyone, no matter what proof they give.'],
                ['Do not share the code; contact the IT helpdesk through the official number or office', true, 'Safe! You stopped the attack and verified through a trusted channel. Also report the number to IT so they can warn others.'],
            ],
        ],
        [
            'title' => 'Someone Behind You at the Records Room',
            'type' => 'situation',
            'content' => <<<'HTML'
<h4 class="text-navy"><i class="bi bi-door-closed"></i> Registrar's Records Room - Restricted Area</h4>
<p>You tap your ID card to enter the records room where student files are kept. A man in a polo shirt carrying two big boxes walks up right behind you.</p>
<blockquote class="border-start border-4 ps-3 fst-italic">"Hi! I'm from the maintenance contractor. Could you hold the door for me? My hands are full and my ID is in my pocket. Thanks po!"</blockquote>
<p>He is smiling and seems to be in a hurry. You do not recognize him.</p>
HTML,
            'options' => [
                ['Hold the door open - he looks busy and polite', false, 'Unsafe. This is tailgating. Being polite and carrying boxes is a common trick to get into restricted areas without an ID.'],
                ['Politely offer to hold his boxes while he taps his own ID, or ask him to wait for security', true, 'Safe! You stayed helpful without giving away access. Everyone entering a restricted area must use their own credentials.'],
                ['Let him in but keep an eye on him', false, 'Unsafe. Once inside, he can take photos of records or plug in a device in seconds. Access control only works if every person badges in.'],
                ['If he insists, report it to the office head or campus security', true, 'Safe. Reporting suspicious behavior protects student records and helps security check whether he is really a contractor.'],
            ],
        ],
        [
            'title' => 'The VPN Helpdesk Call',
            'type' => 'call',
            'content' => <<<'HTML'
<div class="call-header">
  <div class="call-avatar"><i class="bi bi-headset"></i></div>
  <div class="call-name">University IT Helpdesk</div>
  <div class="call-meta">(082) 555-0143 · 02:37 · You are working from home</div>
</div>
<div class="call-line"><strong>Caller</strong>Good morning! This is Mark from the IT Helpdesk. We are moving all faculty and staff to the new VPN today because of the problems with remote access.</div>
<div class="call-line you"><strong>You</strong>Oh, yes, the VPN has been slow this week.</div>
<div class="call-line"><strong>Caller</strong>Exactly. I just sent you a link by text: <span class="sim-link" data-href="https://vpn-university-support.com/remote/login">vpn-university-support.com</span>. Please log in there with your usual username and password while I stay on the line.</div>
<div class="call-line"><strong>Caller</strong>Then you will receive a 6-digit code on your phone. Just read it to me so I can activate your new access. We need to finish in five minutes before the old VPN shuts down.</div>
HTML,
            'options' => [
                ['Log in on the link and read the code so the setup is finished in time', false, 'Unsafe. This is the exact method used in the 2020 Twitter attack: the fake page sends your password and code to the attacker in real time, and they log in as you immediately.'],
                ['Log in on the link, but keep the 6-digit code to myself', false, 'Unsafe. Your password is already stolen the moment you type it on the fake page, and the attacker can trigger new codes or try MFA fatigue.'],
                ['Tell the caller you will call the helpdesk back, hang up, and call the number in the official directory', true, 'Safe! Verifying through a separate channel you look up yourself defeats vishing. Report the call so IT can warn other staff before the attacker calls them.'],
                ['Ask the caller to send the instructions by email instead', false, 'Unsafe. An email from the attacker proves nothing; it can be spoofed or sent from a look-alike domain. Verify by calling the official number yourself.'],
            ],
        ],
        [
            'title' => 'USB Drive in the Faculty Lounge',
            'type' => 'situation',
            'image' => 'images/training/scenarios/usb-faculty-lounge.svg',
            'image_alt' => 'A USB drive with a tag reading Confidential Faculty Salary Adjustments 2026 left on a faculty lounge table',
            'content' => <<<'HTML'
<h4 class="text-navy"><i class="bi bi-usb-drive"></i> Faculty Lounge, 7:30 AM</h4>
<p>You are the first one in the lounge. On the table is a USB drive with a tag that says <strong>"CONFIDENTIAL - Faculty Salary Adjustments 2026"</strong>. The lounge computer is right beside you, and you are curious about the salary adjustments.</p>
HTML,
            'options' => [
                ['Plug it into the lounge computer to find out who owns it', false, 'Unsafe. This is baiting. A USB drive can install malware or act as a keyboard that types commands the moment it is plugged in, infecting the shared computer and the network.'],
                ['Plug it into my own laptop, since my antivirus is up to date', false, 'Unsafe. Some malicious USB devices do not need you to open any file, and new malware is often not detected yet. Your laptop and accounts would be at risk.'],
                ['Hand it to the IT Department without plugging it in, and tell them where you found it', true, 'Safe! IT can examine it safely on an isolated machine and return it to the owner if it is genuine. The tempting label is the bait.'],
                ['Leave it on the table and pretend I did not see it', false, 'Unsafe. The next person may plug it in. Turning it in to IT protects everyone.'],
            ],
        ],
    ],
];
