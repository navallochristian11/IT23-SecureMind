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
    // The strength logic is shared with the live meter on real password forms (resources/js/password-strength.js).
    const { evaluatePassword, crackTime } = window.SecureMind;
    const personalWords = {{ Js::from(preg_split('/[^a-z]+/', strtolower(auth()->user()->name), -1, PREG_SPLIT_NO_EMPTY)) }};
    const input = document.getElementById('pw-practice');
    const bar = document.getElementById('pw-bar');
    const label = document.getElementById('pw-label');
    const crack = document.getElementById('pw-crack');

    function render() {
        const pw = input.value;
        const result = evaluatePassword(pw, personalWords);

        document.querySelectorAll('#pw-checks li').forEach(li => {
            const ok = result.checks[li.dataset.check];
            li.querySelector('i').className = !pw ? 'bi bi-circle' : (ok ? 'bi bi-check-circle-fill text-success' : 'bi bi-x-circle text-danger');
        });

        bar.className = 'progress-bar ' + (pw ? result.color : '');
        bar.style.width = pw ? result.percent + '%' : '0%';
        label.textContent = pw ? result.label : '-';
        crack.textContent = pw ? crackTime(result.bits) : '-';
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
