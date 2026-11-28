{{--
    Renders a scenario as a mock email client, chat window, phone call, browser window or situation card.
    Always labeled TRAINING SIMULATION. Links inside are only styled text and cannot be clicked (see app.css);
    links with data-href show their real destination in a status bar when hovered.
    setup_content is HTML written by an admin/trainer and sanitized when saved (App\Support\HtmlSanitizer).
--}}
<div class="sim-frame mb-4">
    <div class="d-flex justify-content-between align-items-center px-3 py-2 bg-warning-subtle border-bottom">
        <span class="small fw-semibold"><i class="bi {{ $scenario->icon() }}"></i> {{ $scenario->typeLabel() }}</span>
        <span class="badge sim-badge">TRAINING SIMULATION</span>
    </div>

    @if ($scenario->imageUrl())
        <div class="p-3 bg-light border-bottom">
            <img src="{{ $scenario->imageUrl() }}" alt="{{ $scenario->image_alt ?: $scenario->title }}" class="sim-image zoomable" style="max-height: 420px;" loading="lazy">
            <div class="small text-muted text-center mt-1"><i class="bi bi-zoom-in"></i> Click the image to enlarge</div>
        </div>
    @endif

    @switch ($scenario->scenario_type)
        @case('email')
            <div class="mail-toolbar d-flex flex-wrap gap-3">
                <span><i class="bi bi-inbox"></i> Inbox</span>
                <span><i class="bi bi-reply"></i> Reply</span>
                <span><i class="bi bi-forward"></i> Forward</span>
                <span><i class="bi bi-flag"></i> Report</span>
                <span><i class="bi bi-trash"></i> Delete</span>
            </div>
            <div class="mail-body">{!! $scenario->setup_content !!}</div>
            @break
        @case('message')
            <div class="chat-window">{!! $scenario->setup_content !!}</div>
            @break
        @case('call')
            <div class="call-screen">{!! $scenario->setup_content !!}</div>
            @break
        @case('webpage')
            <div class="browser-window">{!! $scenario->setup_content !!}</div>
            @break
        @default
            <div class="situation-card">{!! $scenario->setup_content !!}</div>
    @endswitch
</div>
