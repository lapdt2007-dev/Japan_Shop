{{-- Khung dùng chung cho trang lỗi. Độc lập hoàn toàn (không đụng DB/session) để lỗi 500 vẫn hiển thị được. --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Japan Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/not-found.css') }}">
    <style>.not-found-page { min-height: 100vh; }</style>
</head>
<body>
<div class="not-found-page">
    <section class="not-found-card">
        <h1 class="not-found-title">@yield('heading')</h1>
        <img src="{{ asset('images/404.gif') }}" alt="" class="not-found-image" onerror="this.style.display='none'">
        <p class="not-found-message">@yield('message')</p>
        <a href="{{ url('/') }}" class="not-found-button">{{ __('shop.back_home') }}</a>
    </section>
</div>
</body>
</html>
