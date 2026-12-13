@props([
    'id' => 'art-toast',
    'msgId' => 'art-toast-msg',
    'defaultMessage' => 'Ditambahkan ke Audio Bag.',
])

<div id="{{ $id }}" class="art-toast" role="status" aria-live="polite">
    <div class="d-flex align-items-center gap-2 small">
        <i class="bi bi-check-circle-fill text-accent"></i>
        <span id="{{ $msgId }}">{{ $defaultMessage }}</span>
    </div>
</div>
