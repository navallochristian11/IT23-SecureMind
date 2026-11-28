<?php

// Training content for the UNSAFE DOWNLOADS topic (used by TrainingContentSeeder).
// Safety: no real files are offered anywhere - attachments and pop-ups are only styled text.

return [
    'topic' => [
        'name' => 'Unsafe Downloads',
        'slug' => 'unsafe-downloads',
        'icon' => 'bi-download',
        'description' => 'Learn how malware hides in attachments, pirated software and fake updates, and build safe download habits.',
    ],

    'lessons' => [
        [
            'title' => 'How Malware Hides in Downloads',
            'content' => <<<'HTML'
<p><strong>Malware</strong> (malicious software) is any program designed to harm your device or steal your data. Most infections start with something the user downloaded or opened.</p>
<h3>Types of malware</h3>
<ul>
  <li><strong>Virus / worm</strong> - spreads to other files or computers.</li>
  <li><strong>Trojan</strong> - looks like a useful program but secretly does harm.</li>
  <li><strong>Ransomware</strong> - encrypts your files and demands payment.</li>
  <li><strong>Spyware / keylogger</strong> - records what you type, including passwords.</li>
</ul>
<h3>Where it hides</h3>
<ul>
  <li>Email and chat attachments ("invoice", "grades", "payroll").</li>
  <li>Pirated or "cracked" software, games and activators.</li>
  <li>Fake update pop-ups on websites ("Your player is outdated").</li>
  <li>Free movie, music and file-sharing sites full of misleading download buttons.</li>
  <li>Unknown USB drives.</li>
</ul>
<h3>Real-world example</h3>
<p>Ransomware attacks have shut down school and hospital systems for days. Many began with a single employee opening an infected attachment.</p>
HTML,
        ],
        [
            'title' => 'Spotting Dangerous Files',
            'content' => <<<'HTML'
<h3>Check the file extension</h3>
<p>Windows may hide extensions, so <code>Grades.pdf.exe</code> can appear as <code>Grades.pdf</code>. Turn on "File name extensions" in File Explorer.</p>
<p><strong>High-risk extensions:</strong> <code>.exe</code>, <code>.scr</code>, <code>.bat</code>, <code>.cmd</code>, <code>.msi</code>, <code>.js</code>, <code>.vbs</code>, <code>.jar</code>, <code>.iso</code> and Office macro files like <code>.docm</code> or <code>.xlsm</code>.</p>
<h3>Watch for these tricks</h3>
<ul>
  <li><strong>Double extensions</strong> - <code>invoice.pdf.exe</code>.</li>
  <li><strong>"Enable Content" / "Enable Macros"</strong> - documents that ask this can run hidden code.</li>
  <li><strong>Password-protected ZIP files</strong> from strangers - used to hide malware from scanners.</li>
  <li><strong>Unexpected files</strong> - even from a friend whose account may have been hacked.</li>
</ul>
<div class="warning">A file you did not expect is suspicious until verified, no matter who sent it.</div>
HTML,
        ],
        [
            'title' => 'Safe Download Habits',
            'content' => <<<'HTML'
<ul>
  <li><strong>Download only from official sources</strong>: the developer's website, Microsoft Store, Google Play or the Apple App Store.</li>
  <li><strong>Update through system settings</strong>, never through website pop-ups. Real updates come from Windows Update or the app itself.</li>
  <li><strong>Avoid pirated software.</strong> Use free and legal alternatives (LibreOffice, school-licensed Microsoft 365).</li>
  <li><strong>Keep antivirus on and updated</strong> (Windows Security is built in) and scan downloads.</li>
  <li><strong>Read before you click</strong>: on download sites, the big green "Download" button is often an ad.</li>
  <li><strong>Back up important files</strong> so ransomware cannot hold them hostage.</li>
</ul>
<div class="tip"><strong>If you think you opened malware:</strong> disconnect from Wi-Fi, do not enter any passwords, and report to the IT Department immediately.</div>
HTML,
        ],
        [
            'title' => 'Scareware, Fake Installers and Browser Extensions',
            'content' => <<<'HTML'
<h3>Scareware and "tech support" pop-ups</h3>
<p>Some websites show a full-screen alert like <em>"Your computer is infected with 5 viruses! Call support now"</em>. A web page <strong>cannot scan your computer</strong>. These scams want you to call a number, pay for fake cleaning, or install a "remote support" tool that gives them control.</p>
<div class="tip"><strong>What to do:</strong> do not call or click. Close the tab or the whole browser (press <kbd>Ctrl</kbd> + <kbd>Shift</kbd> + <kbd>Esc</kbd> to open Task Manager if it will not close), then run a scan with your real antivirus and tell IT.</div>
<h3>Download sites full of fake buttons</h3>
<ul>
  <li>Big green <strong>"DOWNLOAD NOW"</strong> buttons are often <strong>ads</strong> that install other programs.</li>
  <li>"Download managers", "optimizers", <strong>cracks, keygens and activators</strong> are a favorite hiding place for trojans and info-stealers.</li>
  <li><strong>Any page that tells you to turn off your antivirus is a red flag.</strong></li>
</ul>
<p>Get software only from the developer's official website or an official app store. The school also provides licensed software through the IT Department.</p>
<h3>Browser extensions and mobile apps</h3>
<p>An extension that can <em>"read and change all your data on all websites"</em> can see your passwords, messages and grades. Before adding one, check:</p>
<ul>
  <li>Do I really need it? Who publishes it, and how many users does it have?</li>
  <li>Are the permissions reasonable for what it does? (A PDF converter does not need your browsing history.)</li>
  <li>On phones, never install <code>.apk</code> files sent through chat or links. Use the official app store only.</li>
</ul>
HTML,
        ],
    ],

    'followup' => [
        'title' => 'Unsafe Downloads Review',
        'content' => <<<'HTML'
<p>Quick review before you retake the quiz:</p>
<ul>
  <li>Check the <strong>real file extension</strong>. <code>.exe</code> files pretending to be PDFs are always malicious.</li>
  <li><strong>Never "Enable Content"</strong> on documents you did not expect.</li>
  <li>Get software and updates only from <strong>official stores and system settings</strong>, never pop-ups.</li>
  <li><strong>Pirated software</strong> is one of the most common ways malware is spread.</li>
  <li>Not sure? <strong>Do not open it</strong>. Ask the IT Department.</li>
</ul>
<p>Retake the Unsafe Downloads quiz to complete your follow-up training.</p>
HTML,
    ],

    'quiz' => [
        'title' => 'Unsafe Downloads Quiz',
        'questions' => [
            [
                'question' => 'Which file name is MOST suspicious?',
                'choices' => ['Syllabus_IT23.pdf', 'Grades_Report.pdf.exe', 'Class_Photo.jpg', 'Lecture_Notes.docx'],
                'correct' => 1,
                'explanation' => 'A double extension ending in .exe is a program disguised as a PDF. Opening it runs the program.',
            ],
            [
                'question' => 'A website pop-up says "Your Flash Player is outdated - download update.exe". What should you do?',
                'choices' => ['Download the update quickly', 'Close the pop-up and update software only through official settings or app stores', 'Click "Allow notifications" first', 'Download it but do not run it'],
                'correct' => 1,
                'explanation' => 'Fake update pop-ups are a common malware trap. Flash Player has been discontinued since 2020, and real updates never come from random websites.',
            ],
            [
                'question' => 'Why is pirated or "cracked" software risky?',
                'choices' => ['It is always slower', 'It is often bundled with malware and does not get security updates', 'It uses more internet data', 'It cannot be installed on laptops'],
                'correct' => 1,
                'explanation' => 'Cracks and activators are a favorite hiding place for trojans, and pirated copies do not receive security patches.',
            ],
            [
                'question' => 'An email attachment opens in Word and asks you to click "Enable Content". This most likely means:',
                'choices' => ['The file is broken', 'The document contains macros that could run malicious code', 'Your Word license expired', 'The file is safe because Word opened it'],
                'correct' => 1,
                'explanation' => 'Macros are small programs inside Office files. Attackers ask you to enable them so their code can run.',
            ],
            [
                'question' => 'What type of malware encrypts your files and demands payment to unlock them?',
                'choices' => ['Spyware', 'Adware', 'Ransomware', 'Firewall'],
                'correct' => 2,
                'explanation' => 'Ransomware locks (encrypts) files and demands a ransom. Backups are the best protection.',
            ],
            // ---- Image-based questions (mock screenshots in public/images/training/unsafe-downloads) ----
            [
                'question' => 'Which file in this Downloads folder should you NOT open?',
                'image' => 'images/training/unsafe-downloads/file-explorer.svg',
                'image_alt' => 'File Explorer showing Enrollment_Form_2026.pdf, Lecture3_Networking.pptx, Grades_IT23_Final.pdf.exe (Application), Class_Picture_2026.jpg and Scholarship_List.xlsx',
                'choices' => ['Enrollment_Form_2026.pdf', 'Lecture3_Networking.pptx', 'Grades_IT23_Final.pdf.exe', 'Class_Picture_2026.jpg'],
                'correct' => 2,
                'explanation' => 'Its Type column says "Application": it is a program disguised with a fake ".pdf" in its name. Turn on "File name extensions" in File Explorer so double extensions are always visible.',
            ],
            [
                'question' => 'You opened an emailed invoice you were not expecting and see this. What should you do?',
                'image' => 'images/training/unsafe-downloads/enable-macros.svg',
                'image_alt' => 'Word document Invoice_November_2026.docm with a yellow bar: Security Warning, macros have been disabled, Enable Content',
                'choices' => [
                    'Click "Enable Content" to read the invoice',
                    'Click "Enable Editing" only',
                    'Close the file without enabling anything, delete it, and report the email to IT',
                    'Forward it to a co-worker to see if it opens on their computer',
                ],
                'correct' => 2,
                'explanation' => '"Enable Content" lets the hidden macros run, which is how many ransomware infections start. A "protected document" that asks you to enable content is a trick, and .docm files contain macros.',
            ],
            [
                'question' => 'You need LibreOffice for class. On this page, what is the safest choice?',
                'image' => 'images/training/unsafe-downloads/fake-download-buttons.svg',
                'image_alt' => 'Download site free-software-hub.net with big ad buttons, a keygen link and a note telling you to turn off your antivirus',
                'choices' => [
                    'The big green "DOWNLOAD NOW" button',
                    'The orange "START FAST DOWNLOAD" button',
                    'The KEYGEN mirror link',
                    'None of them: close the site and download from the official LibreOffice website',
                ],
                'correct' => 3,
                'explanation' => 'The big buttons are ads, the address contains "crack", it offers a keygen and tells you to turn off your antivirus. Free software should always come from the developer\'s official site or an official app store.',
            ],
            [
                'question' => 'This page appears while you are browsing and seems stuck in full screen. What should you do?',
                'image' => 'images/training/unsafe-downloads/tech-support-scam.svg',
                'image_alt' => 'Full-screen browser pop-up saying your computer is blocked, 5 viruses were detected, and you must call a toll-free support number',
                'choices' => [
                    'Call the number so they can remove the viruses',
                    'Buy the cleaning software it offers',
                    'Do not call; close the tab or browser (use Task Manager if needed), run a scan with your real antivirus, and tell IT',
                    'Restart the computer and type your password when the page asks',
                ],
                'correct' => 2,
                'explanation' => 'Real security software never shows a phone number in a web page, and a web page cannot scan your computer. "Tech support" scammers ask for remote access or payment.',
            ],
            [
                'question' => 'A free PDF converter extension asks for these permissions. What is the main risk?',
                'image' => 'images/training/unsafe-downloads/extension-permissions.svg',
                'image_alt' => 'Browser dialog to add PDF Converter Pro Free, which can read and change all your data on all websites, your history, downloads and clipboard',
                'choices' => [
                    'It will make your browser a little slower',
                    'It could read and change everything you see and type on every website, including passwords',
                    'It will only convert PDF files',
                    'There is no risk because it is offered in a web store',
                ],
                'correct' => 1,
                'explanation' => '"Read and change all your data on all websites" means full access to your sessions and forms. Install only well-known extensions you really need, from the official store, and check who publishes them.',
            ],
        ],
    ],

    'scenarios' => [
        [
            'title' => 'Outdated Flash Player Pop-up',
            'type' => 'situation',
            'content' => <<<'HTML'
<p>You are searching for a documentary for your class report and open a free streaming website. Before the video starts, this window appears:</p>
<div class="fake-popup">
  <div class="popup-title"><i class="bi bi-exclamation-triangle-fill"></i> WARNING - Video cannot play</div>
  <div class="popup-body">
    <p class="mb-2"><strong>Your Flash Player is outdated!</strong></p>
    <p class="small mb-3">Download the latest update to continue watching. This only takes 30 seconds.</p>
    <span class="fake-button"><i class="bi bi-download"></i> Download update.exe</span>
  </div>
</div>
<p class="small text-muted text-center mb-0">(Simulation only - nothing here can be downloaded.)</p>
HTML,
            'options' => [
                ['Click "Download update.exe" so the video can play', false, 'Unsafe. Flash Player was discontinued in 2020. Fake update pop-ups install trojans, adware or ransomware.'],
                ['Close the tab and look for the video on a legitimate site; update software only through official settings', true, 'Safe! Real updates come from Windows Update or the official app, never from a pop-up on a streaming site.'],
                ['Click "Allow notifications" so the site stops showing errors', false, 'Unsafe. Allowing notifications lets the site push more fake alerts and malicious links to your device even after you leave.'],
            ],
        ],
        [
            'title' => 'Package Delivery Attachment',
            'type' => 'email',
            'content' => <<<'HTML'
<div class="mail-meta">
  <strong>From:</strong> Express Delivery PH &lt;notify@express-delivery-tracking.info&gt;<br>
  <strong>To:</strong> you@university.edu.ph<br>
  <strong>Date:</strong> Yesterday, 9:26 PM
  <span class="mail-subject">Your package could not be delivered - action required</span>
</div>
<p>Hello Customer,</p>
<p>We attempted to deliver your package <strong>#PH-55120983</strong> but no one was available. Please open the attached invoice and confirm your address within 48 hours or the package will be returned.</p>
<p><span class="sim-attachment"><i class="bi bi-file-earmark-pdf"></i> Delivery_Invoice.pdf.exe</span></p>
<p>Thank you for choosing Express Delivery PH.</p>
HTML,
            'options' => [
                ['Open the attachment to see what package it is', false, 'Unsafe. "Delivery_Invoice.pdf.exe" is a program disguised as a PDF. Opening it would run malware on your computer.'],
                ['Download it and scan it with antivirus, then open it if nothing is found', false, 'Unsafe. New malware is often not detected yet. A file with a fake .pdf.exe extension should never be opened at all.'],
                ['Check the tracking number on the courier\'s official app or website instead', true, 'Safe! You verified using an official source you trust, without touching the attachment.'],
                ['Report it as phishing to the IT Department and delete it', true, 'Safe. Reporting helps IT block the sender for everyone in the institution.'],
            ],
        ],
        [
            'title' => 'Free Office "Activator"',
            'type' => 'webpage',
            'content' => <<<'HTML'
<div class="browser-tabs"><div class="browser-tab"><i class="bi bi-box-seam"></i> Office 2026 Activator 100% Working</div></div>
<div class="browser-bar">
  <i class="bi bi-arrow-left"></i> <i class="bi bi-arrow-clockwise"></i>
  <div class="browser-url"><span class="url-warn"><i class="bi bi-exclamation-triangle-fill"></i> Not secure</span>http://<span class="url-host">free-keys-hub.xyz</span>/office-2026-activator-crack</div>
</div>
<div class="browser-page">
  <p class="small text-muted mb-2">Your laptop says "Product unlicensed" and your thesis is due tomorrow. A classmate sends you this site.</p>
  <h5 class="fw-bold mb-1">Office 2026 Permanent Activator (100% Working)</h5>
  <p class="small text-success mb-3">Downloaded 1,204,331 times · Updated today</p>
  <ol class="small">
    <li><strong>Turn off Windows Security / antivirus</strong> (it blocks the activator by mistake)</li>
    <li>Download <span class="sim-attachment"><i class="bi bi-file-zip"></i> Office_Activator_2026.zip</span> (password: 1234)</li>
    <li>Right-click <code>activator.exe</code> and choose <strong>Run as administrator</strong></li>
  </ol>
  <span class="fake-button"><i class="bi bi-download"></i> DOWNLOAD ACTIVATOR</span>
</div>
HTML,
            'options' => [
                ['Follow the steps: the thesis is more important right now', false, 'Unsafe. Turning off antivirus and running an unknown program as administrator gives it full control. Activators often contain info-stealers that take saved passwords and files, including your thesis.'],
                ['Download it but keep the antivirus on and scan the file first', false, 'Unsafe. The ZIP is password-protected precisely so scanners cannot look inside, and new malware is often not detected yet.'],
                ['Use the school-licensed Microsoft 365 account or a free legal suite like LibreOffice from its official site', true, 'Safe! Legal software receives security updates, and the school already provides a licensed option. Ask the IT Department if you are unsure how to activate it.'],
                ['Borrow an already-activated copy from a classmate\'s USB drive', false, 'Unsafe. Pirated copies from USB drives carry the same risks (trojans, no updates) and can spread malware between computers.'],
            ],
        ],
        [
            'title' => '"Is This You in the Video?"',
            'type' => 'message',
            'content' => <<<'HTML'
<div class="chat-header"><i class="bi bi-people-fill"></i> IT23 Block B group chat</div>
<div class="chat-bubble"><small>Carlo Ramos · 9:12 PM</small>Hala!! Is this you in this video?? Everyone is sharing it already</div>
<div class="chat-bubble"><small>Carlo Ramos · 9:12 PM</small><span class="sim-link" data-href="http://vid-share.click/watch?v=Kp2x9">vid-share.click/watch?v=Kp2x9</span></div>
<div class="chat-bubble"><small>Carlo Ramos · 9:13 PM</small>Install the VideoPlayer app first or it will not play: <span class="sim-attachment"><i class="bi bi-android2"></i> VideoPlayer_HD.apk</span></div>
<div class="chat-bubble me"><small>You · 9:14 PM</small>Wait what video?</div>
HTML,
            'options' => [
                ['Install VideoPlayer_HD.apk so I can see the video', false, 'Unsafe. APK files sent through chat are a common way to install banking trojans and spyware on Android phones. Real videos never need a special app from a link.'],
                ['Open the link but do not install anything', false, 'Unsafe. The page may still try to phish your social media login ("log in to view") or push more downloads. Curiosity and embarrassment are the bait.'],
                ['Do not open it; message or call Carlo through another channel to ask whether his account was hacked', true, 'Safe! Hacked accounts are used to send this exact message to all their contacts. Checking through another channel confirms the truth without touching the link.'],
                ['Warn the group chat not to open it and report the message', true, 'Safe. Warning others quickly stops the scam from spreading through the class.'],
            ],
        ],
    ],
];
