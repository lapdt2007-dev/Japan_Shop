<aside class="home-video" aria-label="Video giới thiệu" oncontextmenu="return false">
    @if($homeVideo)
        <video src="{{ $homeVideo }}" autoplay muted loop playsinline preload="auto" tabindex="-1"
               disablepictureinpicture disableremoteplayback
               controlslist="nodownload noplaybackrate noremoteplayback"></video>
    @else
        <div class="home-video-empty"><i class="fa-solid fa-circle-play"></i></div>
    @endif
</aside>