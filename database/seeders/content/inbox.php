<?php

// Emails of the PHISHING INBOX SIMULATION (used by TrainingContentSeeder).
// A realistic mix of phishing and legitimate messages. Links are <span class="sim-link" data-href="...">:
// hovering shows the real destination at the bottom-left of the screen, but they can never be opened.
// 'topic' = topic that gets a follow-up recommendation when a learner misses this phishing email.

return [
    [
        'topic' => 'phishing',
        'sender_name' => "Registrar's Office",
        'sender_email' => 'registrar@university.edu.ph',
        'reply_to' => null,
        'subject' => 'Enrollment for the 2nd Semester opens on Monday',
        'received_label' => '8:02 AM',
        'body' => <<<'HTML'
<p>Good morning, students!</p>
<p>Online enrollment for the 2nd Semester, A.Y. 2026-2027 opens on <strong>Monday, December 7</strong> and closes on December 18.</p>
<p>To enroll, sign in to the Student Portal by typing <strong>portal.university.edu.ph</strong> in your browser, or use the official mobile app. You can also view the schedule on the <span class="sim-link" data-href="https://www.university.edu.ph/registrar/enrollment-schedule">Registrar's page</span>.</p>
<p>Reminder: the Registrar will never ask for your password by email or chat.</p>
<p>Office of the University Registrar</p>
HTML,
        'attachment_name' => null,
        'is_phishing' => false,
        'explanation' => 'Legitimate. The sender is the official university.edu.ph domain, the link goes to www.university.edu.ph, it tells you to type the portal address yourself, and it asks for nothing sensitive.',
    ],
    [
        'topic' => 'phishing',
        'sender_name' => 'IT Service Desk',
        'sender_email' => 'it-servicedesk@university-edu-ph.com',
        'reply_to' => null,
        'subject' => 'Action required: your password expires today',
        'received_label' => '7:41 AM',
        'body' => <<<'HTML'
<p>Dear User,</p>
<p>The password for your university account <strong>expires today at 5:00 PM</strong>. To keep using your current password and avoid losing access to email, LMS and the student portal, confirm it below.</p>
<p><span class="sim-link" data-href="http://university-edu-ph.com.keep-password.site/sso/confirm?user=you">Keep My Current Password</span></p>
<p>If you do not take action, your account will be deactivated and your files may be lost.</p>
<p>IT Service Desk<br>University Information Technology Services</p>
HTML,
        'attachment_name' => null,
        'is_phishing' => true,
        'explanation' => 'Phishing. The sender domain is university-edu-ph.com (with hyphens and .com), not university.edu.ph. Hovering the button shows keep-password.site. It uses a same-day deadline and threatens to delete your files.',
    ],
    [
        'topic' => 'phishing',
        'sender_name' => 'University Library',
        'sender_email' => 'library@university.edu.ph',
        'reply_to' => null,
        'subject' => 'Reminder: 2 borrowed books are due on Friday',
        'received_label' => 'Yesterday',
        'body' => <<<'HTML'
<p>Hello!</p>
<p>This is a friendly reminder that the following items are due on <strong>Friday, November 27</strong>:</p>
<ul>
  <li>Computer Networking: A Top-Down Approach</li>
  <li>Principles of Information Security</li>
</ul>
<p>You may renew them once at the circulation desk or through your <span class="sim-link" data-href="https://library.university.edu.ph/my-account">library account</span>. Overdue books are charged P5 per day, payable at the library.</p>
<p>University Library</p>
HTML,
        'attachment_name' => null,
        'is_phishing' => false,
        'explanation' => 'Legitimate. Official sender domain, the link goes to library.university.edu.ph, the details are specific to you, there is no pressure, and any payment is made in person at the library.',
    ],
    [
        'topic' => 'phishing',
        'sender_name' => 'SwiftParcel Delivery',
        'sender_email' => 'noreply@swiftparcel-delivery.info',
        'reply_to' => null,
        'subject' => 'Delivery attempt failed: reschedule now (fee: P35)',
        'received_label' => 'Yesterday',
        'body' => <<<'HTML'
<p>Hello Customer,</p>
<p>We tried to deliver your parcel <strong>#PH-88213</strong> today but the address was incomplete. To reschedule, pay the re-delivery fee of <strong>P35.00</strong> within 12 hours. Unclaimed parcels are returned to the sender.</p>
<p><span class="sim-link" data-href="https://swiftparcel-ph.delivery-fee.top/pay?id=88213">Reschedule my delivery</span></p>
<p>Thank you for choosing SwiftParcel.</p>
HTML,
        'attachment_name' => null,
        'is_phishing' => true,
        'explanation' => 'Phishing. You were not expecting a parcel, the greeting is generic, the sender domain is not the courier\'s, and the link goes to delivery-fee.top. Small "fees" are used to steal card and e-wallet details.',
    ],
    [
        'topic' => 'social-engineering',
        'sender_name' => 'Dr. Ramon Santos',
        'sender_email' => 'president.univ.office@gmail.com',
        'reply_to' => null,
        'subject' => 'Quick favor - are you available?',
        'received_label' => 'Yesterday',
        'body' => <<<'HTML'
<p>Hi,</p>
<p>I am in back-to-back meetings and cannot take calls. I need you to purchase <strong>5 gift cards worth P2,000 each</strong> for the scholars' recognition later. Please scratch the backs and email me clear photos of the codes within the hour.</p>
<p>Keep this between us for now, it is a surprise. You will be reimbursed today.</p>
<p>Dr. Ramon Santos<br><em>Sent from my phone</em></p>
HTML,
        'attachment_name' => null,
        'is_phishing' => true,
        'explanation' => 'Phishing (authority / CEO fraud). A university president would use the official domain, not a Gmail account. Gift cards, urgency, "cannot take calls" and secrecy are classic signs. Verify by calling the President\'s office using the directory number.',
    ],
    [
        'topic' => 'phishing',
        'sender_name' => 'Human Resources',
        'sender_email' => 'hr@university.edu.ph',
        'reply_to' => null,
        'subject' => 'Your November payslip is now available',
        'received_label' => 'Nov 25',
        'body' => <<<'HTML'
<p>Good day!</p>
<p>Your payslip for <strong>November 1-15, 2026</strong> is now available. View it in the Employee Portal as usual by signing in at <span class="sim-link" data-href="https://hris.university.edu.ph/payslips">hris.university.edu.ph</span>.</p>
<p>HR will never ask you to confirm or update your bank details by email. Changes to payroll accounts are made only in person at the HR Office with a valid ID.</p>
<p>Human Resource Management Office</p>
HTML,
        'attachment_name' => null,
        'is_phishing' => false,
        'explanation' => 'Legitimate. Official domain, the link goes to hris.university.edu.ph, there is no attachment, and it reminds you that bank details are never changed by email.',
    ],
    [
        'topic' => 'unsafe-downloads',
        'sender_name' => 'Accounting Office',
        'sender_email' => 'accounting@univ-finance.net',
        'reply_to' => 'billing.dept2026@outlook.com',
        'subject' => 'URGENT: Outstanding balance - Statement of Account attached',
        'received_label' => 'Nov 25',
        'body' => <<<'HTML'
<p>Dear Student,</p>
<p>Our records show an <strong>outstanding balance of P12,450.00</strong> on your account. You will not be allowed to take the final examinations unless this is settled.</p>
<p>Please open the attached Statement of Account for payment instructions. If the file does not open, click <strong>"Enable Content"</strong>.</p>
<p>Accounting Office</p>
HTML,
        'attachment_name' => 'Statement_of_Account_Nov2026.pdf.exe',
        'is_phishing' => true,
        'explanation' => 'Phishing with malware. The sender domain is univ-finance.net and replies go to an Outlook address. The attachment ends in .pdf.exe (a program pretending to be a PDF), and it threatens you with the finals to make you act fast.',
    ],
    [
        'topic' => 'phishing',
        'sender_name' => 'IT Department',
        'sender_email' => 'itsupport@university.edu.ph',
        'reply_to' => null,
        'subject' => 'Scheduled maintenance: Saturday 10 PM - Sunday 2 AM',
        'received_label' => 'Nov 24',
        'body' => <<<'HTML'
<p>Hello everyone,</p>
<p>The Student Portal and university email will be unavailable on <strong>Saturday, November 28, from 10:00 PM to Sunday 2:00 AM</strong> for scheduled server maintenance.</p>
<p><strong>No action is needed from you.</strong> Please save your work before 10 PM.</p>
<p>Reminder: IT will never ask for your password, OTP or approval of a sign-in prompt. Report suspicious messages to the IT helpdesk.</p>
<p>University IT Services</p>
HTML,
        'attachment_name' => null,
        'is_phishing' => false,
        'explanation' => 'Legitimate. Official sender, a specific schedule, no links, no attachment, and no request. Real maintenance notices just inform you.',
    ],
    [
        'topic' => 'phishing',
        'sender_name' => 'CloudDrive',
        'sender_email' => 'share-noreply@clouddrive-docs.app',
        'reply_to' => null,
        'subject' => 'Prof. Cruz shared "IT23 Final Grades.xlsx" with you',
        'received_label' => 'Nov 23',
        'body' => <<<'HTML'
<p><strong>Prof. Elena Cruz</strong> shared a file with you:</p>
<p><i class="bi bi-file-earmark-spreadsheet"></i> <strong>IT23 Final Grades.xlsx</strong></p>
<p>"Please check your grade before it is submitted to the Registrar."</p>
<p><span class="sim-link" data-href="https://clouddrive-docs.app.secure-view-login.xyz/s/IT23?login=required">Open in CloudDrive</span></p>
<p>You will be asked to sign in with your school email and password to view this document.</p>
HTML,
        'attachment_name' => null,
        'is_phishing' => true,
        'explanation' => 'Phishing. Curiosity about grades is the bait. Hovering shows secure-view-login.xyz, not a real file-sharing site, and it asks for your school password. Check grades only in the official portal or ask the professor directly.',
    ],
    [
        'topic' => 'weak-authentication',
        'sender_name' => 'Security Team',
        'sender_email' => 'security@university-accounts.help',
        'reply_to' => null,
        'subject' => 'Unusual sign-in detected: confirm your identity',
        'received_label' => 'Nov 22',
        'body' => <<<'HTML'
<p>We detected an unusual sign-in to your account from a new device.</p>
<p>To keep your account active, <strong>reply to this email with the 6-digit verification code</strong> we just sent to your phone, and your current password, within 30 minutes.</p>
<p>Failure to verify will result in your account being suspended.</p>
<p>Account Security Team</p>
HTML,
        'attachment_name' => null,
        'is_phishing' => true,
        'explanation' => 'Phishing. It asks for your password AND your one-time code, which no real security team ever does. The sender domain university-accounts.help is not official, and the 30-minute threat is pressure.',
    ],
    [
        'topic' => 'phishing',
        'sender_name' => 'Office of Student Affairs',
        'sender_email' => 'osa@university.edu.ph',
        'reply_to' => null,
        'subject' => 'Join the Cybersecurity Awareness webinar on December 3',
        'received_label' => 'Nov 20',
        'body' => <<<'HTML'
<p>Hi students!</p>
<p>Learn how to protect your accounts from phishing and scams at our free webinar, <strong>"Think Before You Click"</strong>, on December 3 at 2:00 PM.</p>
<p>Register through the Events section of the <span class="sim-link" data-href="https://portal.university.edu.ph/events/cyber-webinar">Student Portal</span> or at the OSA office. Attendance counts toward your NSTP hours.</p>
<p>Office of Student Affairs</p>
HTML,
        'attachment_name' => null,
        'is_phishing' => false,
        'explanation' => 'Legitimate. Official sender, the link stays on portal.university.edu.ph, there is an in-person option, and it asks for nothing sensitive.',
    ],
];
