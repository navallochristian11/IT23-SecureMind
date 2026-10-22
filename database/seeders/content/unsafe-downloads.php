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
    ],
];
