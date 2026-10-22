{{--
    Password-strength exercise (from the proposal: Weak Authentication Practices).
    Runs 100% in the browser with JavaScript: nothing typed here is sent to the server or saved.
--}}
<div class="card border-primary">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-key me-1"></i> Password-strength exercise</span>
        <span class="badge sim-badge">PRACTICE ONLY</span>
    </div>
    <div class="card-body">
        <div class="alert alert-info small py-2">
            <i class="bi bi-info-circle"></i> Do <strong>not</strong> type a real password you use.
            This checker runs only in your browser and nothing you type is sent or saved.
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <label for="pw-practice" class="form-label fw-semibold">Try a sample password</label>
                <div class="input-group mb-2">
                    <input id="pw-practice" type="password" class="form-control" placeholder="e.g. Password123" autocomplete="off" spellcheck="false">
                    <button class="btn btn-outline-secondary" type="button" id="pw-toggle" title="Show / hide"><i class="bi bi-eye"></i></button>
                </div>
                <div class="d-flex flex-wrap gap-1 mb-3">
                    <span class="small text-muted me-1">Examples:</span>
                    @foreach (['Password123', 'JuanDC2004', 'iloveyou', 'Blue-Mango-Rides-7-Jeepneys!'] as $sample)
                        <button type="button" class="btn btn-sm btn-light border pw-sample">{{ $sample }}</button>
                    @endforeach
                </div>

                <div class="progress mb-1" style="height: 12px;">
                    <div id="pw-bar" class="progress-bar" style="width: 0%"></div>
                </div>
                <div class="d-flex justify-content-between small">
                    <span>Strength: <strong id="pw-label">-</strong></span>
                    <span class="text-muted">Estimated time to crack: <strong id="pw-crack">-</strong></span>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="fw-semibold mb-2">Checklist</div>
                <ul class="list-unstyled small mb-3" id="pw-checks">
                    <li data-check="length12"><i class="bi bi-circle"></i> At least 12 characters (longer is better)</li>
                    <li data-check="lower"><i class="bi bi-circle"></i> Lowercase letters</li>
                    <li data-check="upper"><i class="bi bi-circle"></i> Uppercase letters</li>
                    <li data-check="number"><i class="bi bi-circle"></i> Numbers</li>
                    <li data-check="symbol"><i class="bi bi-circle"></i> Symbols (! @ # - _ ...)</li>
                    <li data-check="common"><i class="bi bi-circle"></i> Not a common password or keyboard pattern</li>
                    <li data-check="personal"><i class="bi bi-circle"></i> No name + birth year pattern (e.g. JuanDC2004)</li>
                </ul>
                <div id="pw-tip" class="small text-muted">
                    Tip: a <strong>passphrase</strong> of 4+ random words is long, strong and easy to remember.
                    Turn on <strong>multi-factor authentication (MFA)</strong> wherever you can.
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('pw-practice');
    const bar = document.getElementById('pw-bar');
    const label = document.getElementById('pw-label');
    const crack = document.getElementById('pw-crack');

    // A short list of very common passwords / patterns.
    const common = ['password', '123456', '12345678', 'qwerty', 'iloveyou', 'admin', 'welcome', 'letmein', 'abc123', 'monkey', 'dragon', '111111', 'sunshine', 'princess', 'football'];

    function evaluate(pw) {
        const lower = pw.toLowerCase();
        const checks = {
            length12: pw.length >= 12,
            lower: /[a-z]/.test(pw),
            upper: /[A-Z]/.test(pw),
            number: /[0-9]/.test(pw),
            symbol: /[^A-Za-z0-9]/.test(pw),
            common: pw.length > 0 && !common.some(c => lower.includes(c)) && !/(.)\1{2,}/.test(pw) && !/(1234|abcd|qwer|asdf)/i.test(pw),
            personal: pw.length > 0 && !/^[A-Za-z]+(19|20)\d{2}$/.test(pw),
        };

        // Rough entropy estimate: length x log2(character pool size).
        let pool = 0;
        if (checks.lower) pool += 26;
        if (checks.upper) pool += 26;
        if (checks.number) pool += 10;
        if (checks.symbol) pool += 32;
        let bits = pw.length * Math.log2(pool || 1);
        if (!checks.common) bits = Math.min(bits, 20);   // common words are guessed first
        if (!checks.personal) bits = Math.min(bits, 28); // name + year is easy to guess

        return { checks, bits };
    }

    function crackTime(bits) {
        const seconds = Math.pow(2, bits) / 1e10; // ~10 billion guesses per second (offline attack)
        if (seconds < 1) return 'instantly';
        if (seconds >= 31536000 * 1e9) return 'billions of years';
        const units = [[31536000 * 1e6, 'million years'], [31536000 * 1000, 'thousand years'], [31536000, 'years'], [86400, 'days'], [3600, 'hours'], [60, 'minutes'], [1, 'seconds']];
        for (const [size, name] of units) {
            if (seconds >= size) return Math.round(seconds / size).toLocaleString() + ' ' + name;
        }
    }

    function render() {
        const pw = input.value;
        const { checks, bits } = evaluate(pw);

        document.querySelectorAll('#pw-checks li').forEach(li => {
            const ok = checks[li.dataset.check];
            li.querySelector('i').className = ok ? 'bi bi-check-circle-fill text-success' : 'bi bi-x-circle text-danger';
            if (!pw) li.querySelector('i').className = 'bi bi-circle';
        });

        const levels = [
            [0, 'Very weak', 'bg-danger', 10],
            [28, 'Weak', 'bg-danger', 30],
            [40, 'Fair', 'bg-warning', 55],
            [60, 'Strong', 'bg-info', 80],
            [80, 'Very strong', 'bg-success', 100],
        ];
        const level = levels.filter(l => bits >= l[0]).pop();
        bar.className = 'progress-bar ' + (pw ? level[2] : '');
        bar.style.width = pw ? level[3] + '%' : '0%';
        label.textContent = pw ? level[1] : '-';
        crack.textContent = pw ? crackTime(bits) : '-';
    }

    input.addEventListener('input', render);
    document.querySelectorAll('.pw-sample').forEach(btn => btn.addEventListener('click', () => {
        input.value = btn.textContent.trim();
        render();
    }));
    document.getElementById('pw-toggle').addEventListener('click', () => {
        input.type = input.type === 'password' ? 'text' : 'password';
    });
});
</script>
@endpush
