// Password-strength estimator shared by the practice exercise and the live meter on every
// "new password" field (register, reset, profile, admin user form).
// Runs ONLY in the browser: nothing typed is sent anywhere by this code.

const COMMON = [
    'password', 'passw0rd', '123456', '12345678', '123456789', 'qwerty', 'iloveyou', 'admin', 'welcome', 'letmein',
    'abc123', 'monkey', 'dragon', '111111', 'sunshine', 'princess', 'football', 'baseball', 'master', 'shadow',
    'superman', 'trustno1', 'login', 'secret', 'changeme', 'mahalkita', 'student', 'teacher', 'school', 'summer',
];

export function evaluatePassword(pw, personal = []) {
    const lower = pw.toLowerCase();
    const letters = lower.replace(/[^a-z]/g, '');
    const personalHit = personal.filter(w => w && w.length >= 4).some(w => letters.includes(w.toLowerCase()));

    const checks = {
        length12: pw.length >= 12,
        lower: /[a-z]/.test(pw),
        upper: /[A-Z]/.test(pw),
        number: /[0-9]/.test(pw),
        symbol: /[^A-Za-z0-9]/.test(pw),
        common: pw.length > 0 && !COMMON.some(c => lower.includes(c)) && !/(.)\1{2,}/.test(pw) && !/(1234|abcd|qwer|asdf|zxcv)/i.test(pw),
        personal: pw.length > 0 && !/^[A-Za-z]+(19|20)\d{2}$/.test(pw) && !personalHit,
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

    const levels = [
        [0, 'Very weak', 'bg-danger', 10],
        [28, 'Weak', 'bg-danger', 30],
        [40, 'Fair', 'bg-warning', 55],
        [60, 'Strong', 'bg-info', 80],
        [80, 'Very strong', 'bg-success', 100],
    ];
    const level = levels.filter(l => bits >= l[0]).pop();

    return { checks, bits, label: level[1], color: level[2], percent: level[3] };
}

export function crackTime(bits) {
    const seconds = Math.pow(2, bits) / 1e10; // ~10 billion guesses per second (offline attack)
    if (seconds < 1) return 'instantly';
    if (seconds >= 31536000 * 1e9) return 'billions of years';
    const units = [[31536000 * 1e6, 'million years'], [31536000 * 1000, 'thousand years'], [31536000, 'years'], [86400, 'days'], [3600, 'hours'], [60, 'minutes'], [1, 'seconds']];
    for (const [size, name] of units) {
        if (seconds >= size) return Math.round(seconds / size).toLocaleString() + ' ' + name;
    }
    return 'instantly';
}

// Adds a live strength meter under every <input data-password-meter>.
// data-personal-fields="name,email" lists inputs whose values must not appear in the password.
export function attachPasswordMeters() {
    document.querySelectorAll('input[data-password-meter]').forEach(input => {
        const meter = document.createElement('div');
        meter.className = 'pw-meter mt-2';
        meter.innerHTML = `
            <div class="progress" style="height: 6px;"><div class="progress-bar" style="width: 0%"></div></div>
            <div class="d-flex justify-content-between small mt-1">
                <span>Strength: <strong class="pw-meter-label">-</strong></span>
                <span class="text-muted">Time to crack: <strong class="pw-meter-crack">-</strong></span>
            </div>
            <div class="small text-danger pw-meter-warning d-none"></div>`;

        // Put the meter after the input (or after its input-group / feedback).
        const anchor = input.closest('.input-group') || input;
        anchor.insertAdjacentElement('afterend', meter);

        const bar = meter.querySelector('.progress-bar');
        const label = meter.querySelector('.pw-meter-label');
        const crack = meter.querySelector('.pw-meter-crack');
        const warning = meter.querySelector('.pw-meter-warning');

        const personalValues = () => (input.dataset.personalFields || '')
            .split(',')
            .map(id => document.getElementById(id.trim()))
            .filter(Boolean)
            .flatMap(el => el.value.toLowerCase().split(/[^a-z]+/))
            .concat((input.dataset.personal || '').toLowerCase().split(/[^a-z]+/));

        const render = () => {
            const pw = input.value;
            if (!pw) {
                bar.style.width = '0%';
                label.textContent = crack.textContent = '-';
                warning.classList.add('d-none');
                return;
            }
            const result = evaluatePassword(pw, personalValues());
            bar.className = 'progress-bar ' + result.color;
            bar.style.width = result.percent + '%';
            label.textContent = result.label;
            crack.textContent = crackTime(result.bits);

            const problems = [];
            if (!result.checks.common) problems.push('contains a common password or keyboard pattern');
            if (!result.checks.personal) problems.push('contains your name, email or a name + year pattern');
            warning.textContent = problems.length ? 'Weak: ' + problems.join(' and ') + '.' : '';
            warning.classList.toggle('d-none', problems.length === 0);
        };

        input.addEventListener('input', render);
        render();
    });
}

// Show / hide buttons for password fields: <button data-toggle-password="#password">.
export function attachPasswordToggles() {
    document.querySelectorAll('[data-toggle-password]').forEach(button => {
        button.addEventListener('click', () => {
            const input = document.querySelector(button.dataset.togglePassword);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.querySelector('i')?.classList.toggle('bi-eye', !show);
            button.querySelector('i')?.classList.toggle('bi-eye-slash', show);
            button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    });
}
