let bannerVideoInitialized = false;

function initBannerVideo() {
    const isMobile = window.innerWidth <= 767.98;
    const $overlay = $(".banner-video-overlay");
    const $videoContainer = $("#videoContainer");

    if (isMobile) {
        if (bannerVideoInitialized) {
            $videoContainer.empty().hide();
            $overlay.css("opacity", 0);
            bannerVideoInitialized = false;
        }
        return;
    }

    if (bannerVideoInitialized) return;

    bannerVideoInitialized = true;

    setTimeout(function () {
        $overlay.css("opacity", 1);

        setTimeout(function () {
            $videoContainer
                .show()
                .html(`
                    <iframe 
                        src="https://www.youtube.com/embed/ifuaf9ziwU0?autoplay=1&mute=1&controls=0&rel=0&disablekb=1&modestbranding=1&playsinline=1&fs=0&loop=1&playlist=ifuaf9ziwU0"
                        frameborder="0"
                        allow="autoplay; encrypted-media"
                        allowfullscreen>
                    </iframe>
                `);
        }, 2000);

    }, 3000);
}

jQuery(document).ready(function ($) {
    initBannerVideo();
    $(window).on('resize', function () {
        initBannerVideo();
    });
});

$(document).ready(function() {
    initBannerVideo();
});