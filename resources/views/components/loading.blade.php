{{-- delay (ms): chỉ hiện loading nếu chờ lâu hơn, tránh nhấp nháy khi tải nhanh --}}
@props([
    'message'  => 'Đang tải...',
    'title'    => 'Đợi xíu nha ^_^ | Loading',
    'fullPage' => false,
    'compact'  => false,
    'delay'    => 200,
    'id'       => null,
])

@if ($fullPage)
<div class="loading-page" @if($id) id="{{ $id }}" @endif data-loading-delay="{{ $delay }}"
     style="display:none; position:fixed; inset:0; z-index:2000; min-height:0;">
@endif
    <section class="loading-card{{ $compact ? ' loading-card-compact' : '' }}" role="status" aria-live="polite"
             @if(!$fullPage) @if($id) id="{{ $id }}" @endif data-loading-delay="{{ $delay }}" style="display:none" @endif>
        <p class="loading-title">{{ $title }}</p>
        <img src="{{ asset('images/loading.gif') }}" alt="" class="loading-image" onerror="this.style.display='none'">
        <p class="loading-message">{{ $message }}</p>
    </section>
@if ($fullPage)
</div>
@endif
