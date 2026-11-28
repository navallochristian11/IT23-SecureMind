{{-- Image for an image-based question (mock screenshot). Click to enlarge. --}}
@if ($question->imageUrl())
    <figure class="question-image">
        <img src="{{ $question->imageUrl() }}" alt="{{ $question->image_alt ?: 'Screenshot for this question' }}" class="zoomable" loading="lazy">
        <figcaption><i class="bi bi-zoom-in"></i> Click the image to enlarge · training simulation, not a real message</figcaption>
    </figure>
@endif
