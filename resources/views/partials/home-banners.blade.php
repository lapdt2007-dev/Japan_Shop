{{-- Lưới banner 2x2 (chuyển từ BannerGrid/BannerSlot của bản React). Biến vào: $banners --}}
<section class="home-banners" aria-label="Banner khuyến mãi">
    @forelse($banners as $banner)
        @php $urls = $banner->image_urls; @endphp
        <article class="banner-card">
            <h3 class="banner-card-title">{{ $banner->title }}</h3>

            @if(count($urls) === 0)
                <div class="banner-slot banner-slot-empty" aria-hidden="true">
                    <i class="fa-regular fa-image"></i>
                </div>
            @else
                <a href="{{ $banner->link ?: route('home') }}" class="banner-slot" aria-label="{{ $banner->title }}" data-banner-slot>
                    @foreach($urls as $i => $src)
                        <img src="{{ $src }}" alt="" loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                             class="banner-slot-image{{ $i === 0 ? ' active' : '' }}">
                    @endforeach
                </a>
            @endif
        </article>
    @empty
        {{-- Chưa có dữ liệu: chạy php artisan db:seed --class=HomeBannerSeeder --}}
        @for($i = 0; $i < 4; $i++)
            <article class="banner-card">
                <div class="banner-slot banner-slot-empty" aria-hidden="true"><i class="fa-regular fa-image"></i></div>
            </article>
        @endfor
    @endforelse
</section>
