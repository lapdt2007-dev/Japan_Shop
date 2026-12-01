@props(['message'])

<div class="alert alert-light border text-center py-5">
    <p class="{{ trim((string) $slot) !== '' ? 'mb-3' : 'mb-0' }}">{{ $message }}</p>
    {{ $slot }}
</div>
