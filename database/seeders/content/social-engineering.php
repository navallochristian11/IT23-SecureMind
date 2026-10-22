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
    ],
];
