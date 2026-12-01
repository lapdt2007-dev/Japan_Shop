@props(['message', 'retryUrl' => null, 'retryLabel' => 'Thử lại'])

<div class="alert alert-danger" role="alert">
    <p class="{{ $retryUrl ? 'mb-2' : 'mb-0' }}">{{ $message }}</p>
    @if ($retryUrl)
        <a href="{{ $retryUrl }}" class="btn btn-outline-danger btn-sm">{{ $retryLabel }}</a>
    @endif
</div>
