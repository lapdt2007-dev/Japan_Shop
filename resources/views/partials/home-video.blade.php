{{-- Video dọc bên phải trang chủ (chuyển từ VideoPanel của bản React). Biến vào: $homeVideo --}}
<aside class="home-video" aria-label="Video giới thiệu">
    @if($homeVideo)
        <video src="{{ $homeVideo }}" autoplay muted loop playsinline preload="metadata"
               controls controlslist="nodownload noremoteplayback" disablepictureinpicture></video>
    @else
        <div class="home-video-empty"><i class="fa-solid fa-circle-play"></i></div>
    @endif
</aside>
