<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificate of Completion</title>
    {{-- dompdf only understands simple CSS (no Bootstrap, no JavaScript), so the layout uses fixed-height tables. --}}
    <style>
        @page { margin: 10mm; }
        body { margin: 0; font-family: DejaVu Sans, sans-serif; color: #1f2937; }
        .page { border: 6px solid {{ $certificate->isProgram() ? '#8a6d1d' : '#0b2a6b' }}; padding: 5px; }
        .inner { border: 2px solid {{ $certificate->isProgram() ? '#c9a227' : '#1e5bd8' }}; }
        table.layout { width: 100%; height: 178mm; border-collapse: collapse; }
        td.content { vertical-align: top; text-align: center; padding-top: 10mm; }
        td.bottom { vertical-align: bottom; height: 44mm; padding-bottom: 8mm; }
        .brand { font-size: 18px; font-weight: bold; color: #0b2a6b; letter-spacing: 2px; }
        .brand-sub { font-size: 10px; color: #64748b; letter-spacing: 1px; margin-top: 2px; }
        h1 { font-size: 32px; color: #0b2a6b; margin: 8mm 0 2mm; letter-spacing: 3px; }
        .sub { font-size: 13px; color: #64748b; margin: 0; }
        .name { font-size: 32px; font-weight: bold; color: #1e5bd8; margin: 6mm 0 1mm; }
        .name-line { width: 110mm; margin: 0 auto 2mm; border-top: 2px solid #cbd5e1; }
        .text { font-size: 14px; margin: 6mm 25mm 0; line-height: 1.6; }
        .topics { font-size: 11px; color: #475569; margin: 3mm 30mm 0; }
        .highlight { font-weight: bold; color: #0b2a6b; }
        table.footer { width: 92%; margin: 0 auto; border-collapse: collapse; }
        table.footer td { text-align: center; font-size: 11px; color: #475569; vertical-align: bottom; }
        .line { border-top: 1px solid #94a3b8; margin: 0 6mm 2mm; }
        .seal { display: inline-block; border: 3px double {{ $certificate->isProgram() ? '#8a6d1d' : '#0b2a6b' }}; color: {{ $certificate->isProgram() ? '#8a6d1d' : '#0b2a6b' }}; padding: 3mm 6mm; border-radius: 3mm; font-size: 13px; font-weight: bold; letter-spacing: 2px; }
        .qr img { width: 26mm; height: 26mm; }
        .verify { font-size: 8px; color: #64748b; }
        .code { font-family: DejaVu Sans Mono, monospace; font-size: 12px; font-weight: bold; color: #0b2a6b; }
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

                    @if ($certificate->isProgram())
                        <h1>CERTIFICATE OF ACHIEVEMENT</h1>
                    @else
                        <h1>CERTIFICATE OF COMPLETION</h1>
                    @endif
                    <p class="sub">This certificate is proudly presented to</p>

                    <div class="name">{{ $user->name }}</div>
                    <div class="name-line"></div>
                    <p class="sub">{{ $user->department?->name }}</p>

                    @if ($certificate->isProgram())
                        <p class="text">
                            for completing the <span class="highlight">SecureMind Security Awareness Program</span>
                            and passing the final assessment exam with a score of <span class="highlight">{{ $certificate->score }}%</span>.
                        </p>
                        <p class="topics">Topics completed: {{ $topics->implode(' · ') }}</p>
                    @else
                        <p class="text">
                            for successfully completing all lessons and passing the assessment for the security awareness topic
                            <span class="highlight">{{ $certificate->topic?->name }}</span> with a best quiz score of <span class="highlight">{{ $certificate->score }}%</span>.
                        </p>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="bottom">
                    <table class="footer">
                        <tr>
                            <td style="width: 28%;"><div class="line"></div>Date completed<br><strong>{{ $certificate->issued_at->format('F d, Y') }}</strong></td>
                            <td style="width: 22%;"><div class="seal">VERIFIED</div></td>
                            <td style="width: 28%;"><div class="line"></div>Certificate code<br><span class="code">{{ $certificate->code }}</span></td>
                            <td style="width: 22%;" class="qr">
                                <img src="{{ $qr }}" alt="QR code">
                                <div class="verify">Scan or visit {{ route('certificates.verify.form') }}<br>to verify this certificate</div>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>
