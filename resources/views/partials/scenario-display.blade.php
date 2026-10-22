{{--
    Renders a scenario as a mock email client, chat window, or situation card.
    Always labeled TRAINING SIMULATION. Links inside are only styled text and cannot be clicked (see app.css).
    setup_content is trusted HTML written by an admin/trainer.
--}}
<div class="sim-frame mb-4">
    <div class="d-flex justify-content-between align-items-center px-3 py-2 bg-warning-subtle border-bottom">
        <span class="small fw-semibold"><i class="bi bi-cone-striped"></i> {{ $scenario->typeLabel() }}</span>
        <span class="badge sim-badge">TRAINING SIMULATION</span>
    </div>

    @if ($scenario->scenario_type === 'email')
        <div class="mail-toolbar d-flex flex-wrap gap-3">
            <span><i class="bi bi-inbox"></i> Inbox</span>
            <span><i class="bi bi-reply"></i> Reply</span>
            <span><i class="bi bi-forward"></i> Forward</span>
            <span><i class="bi bi-flag"></i> Report</span>
            <span><i class="bi bi-trash"></i> Delete</span>
        </div>
        <div class="mail-body">{!! $scenario->setup_content !!}</div>
    @elseif ($scenario->scenario_type === 'message')
        <div class="chat-window">{!! $scenario->setup_content !!}</div>
    @else
        <div class="situation-card">{!! $scenario->setup_content !!}</div>
    @endif
</div>
