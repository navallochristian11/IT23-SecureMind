<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificate of Completion</title>
    {{-- dompdf only understands simple CSS (no Bootstrap, no JavaScript), so the layout uses a fixed-height table. --}}
    <style>
        @page { margin: 10mm; }
        body { margin: 0; font-family: DejaVu Sans, sans-serif; color: #1f2937; }
        .page { border: 6px solid #0b2a6b; padding: 5px; }
        .inner { border: 2px solid #1e5bd8; }
        table.layout { width: 100%; height: 178mm; border-collapse: collapse; }
        td.content { vertical-align: top; text-align: center; padding-top: 12mm; }
        td.bottom { vertical-align: bottom; height: 42mm; padding-bottom: 10mm; }
        .brand { font-size: 18px; font-weight: bold; color: #0b2a6b; letter-spacing: 2px; }
        .brand-sub { font-size: 10px; color: #64748b; letter-spacing: 1px; margin-top: 2px; }
        h1 { font-size: 36px; color: #0b2a6b; margin: 10mm 0 2mm; letter-spacing: 3px; }
        .sub { font-size: 13px; color: #64748b; margin: 0; }
        .name { font-size: 32px; font-weight: bold; color: #1e5bd8; margin: 7mm 0 1mm; }
        .name-line { width: 110mm; margin: 0 auto 2mm; border-top: 2px solid #cbd5e1; }
        .text { font-size: 14px; margin: 7mm 25mm 0; line-height: 1.6; }
        .highlight { font-weight: bold; color: #0b2a6b; }
        table.footer { width: 85%; margin: 0 auto; border-collapse: collapse; }
        table.footer td { width: 33%; text-align: center; font-size: 11px; color: #475569; vertical-align: bottom; }
        .line { border-top: 1px solid #94a3b8; margin: 0 8mm 2mm; }
        .seal { display: inline-block; border: 3px double #0b2a6b; color: #0b2a6b; padding: 3mm 6mm; border-radius: 3mm; font-size: 13px; font-weight: bold; letter-spacing: 2px; }
    </style>
</head>
<body>
<div class="page">
    <div class="inner">
        <table class="layout">
            <tr>
                <td class="content">
                    <div class="brand">SECUREMIND</div>
                    <div class="brand-sub">Security Awareness and Training Portal</div>

                    <h1>CERTIFICATE OF COMPLETION</h1>
                    <p class="sub">This certificate is proudly presented to</p>

                    <div class="name">{{ $user->name }}</div>
                    <div class="name-line"></div>
                    <p class="sub">{{ $user->department?->name }}</p>

                    <p class="text">
                        for successfully completing all lessons and passing the assessment for the security awareness topic
                        <span class="highlight">{{ $topic->name }}</span> with a best quiz score of <span class="highlight">{{ $bestScore }}%</span>.
                    </p>
                </td>
            </tr>
            <tr>
                <td class="bottom">
                    <table class="footer">
                        <tr>
                            <td><div class="line"></div>Date completed<br><strong>{{ $completedOn->format('F d, Y') }}</strong></td>
                            <td><div class="seal">VERIFIED</div></td>
                            <td><div class="line"></div>Certificate No.<br><strong>{{ $certificateNo }}</strong></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>
