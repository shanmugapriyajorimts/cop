<?php
$nl_folder      = isset($nl_folder)      ? $nl_folder      : 'assets/images/news_latter/september2026';
$nl_prefix      = isset($nl_prefix)      ? $nl_prefix      : 'Piano-September';
$nl_ext         = isset($nl_ext)         ? $nl_ext         : '.jpg';
$nl_count       = isset($nl_count)       ? $nl_count       : 17;
$nl_title       = isset($nl_title)       ? $nl_title       : 'PIANO';
// $nl_subtitle    = isset($nl_subtitle)    ? $nl_subtitle    : 'Passionist India Activities News Outreach';
$nl_instance_id = isset($nl_instance_id) ? $nl_instance_id : 'home';
$nl_show_view_more = isset($nl_show_view_more) ? $nl_show_view_more : true;
$nl_desc        = isset($nl_desc)        ? $nl_desc        : 'Explore the latest editions of the PIANO Newsletter, featuring spiritual reflections, ministry updates, formation programs, events, and inspiring stories from our community. Stay informed and journey with us in faith and service.';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500&display=swap"
    rel="stylesheet">

<style>
:root {
    --newsletter-brown-deep: #3a2418;
    --gold-accent: #c9a45c;
    --cream: #f8f4ec;
}

.newsletter-section h2,
.newsletter-section h3 {
    font-family: 'Playfair Display', serif;
}

.newsletter-section {
    background: #c1a97a;
    padding-bottom: 70px;
    padding-top: 40px;
    overflow: visible;
}

.newsletter-body-wrapper {
    background: transparent;
    padding-top: 0;
    padding-bottom: 0;
}

.newsletter-header {
    text-align: center;
    padding: 50px;
    background: transparent;
    margin: 0 auto 5px;
}

.newsletter-eyebrow {
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    letter-spacing: 4px;
    font-weight: 600;
    color: #855503;
    text-transform: uppercase;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    max-width: 100%;
    text-align: center;
    gap: 12px;
}

.newsletter-eyebrow .cross {
    font-size: 16px;
    font-weight: 400;
    position: relative;
    top: -1px;
    color: #855503;
    flex-shrink: 0;
}

.newsletter-eyebrow .line {
    width: 60px;
    max-width: 60px;
    flex-shrink: 1;
    height: 1px;
    background: #855503;
    display: inline-block;
}

.newsletter-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(32px, 4vw, 46px);
    font-weight: 700;
    color: var(--newsletter-brown-deep);
    line-height: 1.2;
    margin-bottom: 20px;
    letter-spacing: 0.5px;
}

.newsletter-subtitle {
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    letter-spacing: 1px;
    color:#000000;
    margin-bottom: 15px;
}

.newsletter-header .title-rule {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 12px !important;
}

.newsletter-header .title-rule .bar {
    display: inline-block !important;
    width: 60px !important;
    height: 1px !important;
    background-color: #855503 !important;
}

.newsletter-header .title-rule .dot {
    display: inline-block !important;
    width: 6px !important;
    height: 6px !important;
    transform: rotate(45deg) !important;
    background-color: #855503 !important;
}

/* ===== SLIDER ===== */
.newsletter-swiper-stage {
    display: flex;
    justify-content: center;
    padding: 0 20px;
    position: relative;
}

.newsletter-swiper {
    width: 50%;
    max-width: 900px;
    position: relative;
    z-index: 1;
}

.newsletter-swiper .swiper-slide {
    height: auto;
}

.large-news-wrapper {
    width: 100%;
    aspect-ratio: 1241 / 1754;
    overflow: hidden;
    position: relative;
    /* border-radius: 18px; */
    background: var(--newsletter-brown-deep);
    /* REMOVED DARK DROP SHADOWS HERE */
    isolation: isolate;
    cursor: pointer;
}

.large-news-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    display: block;
    box-shadow: rgba(0, 0, 0, 0.56) 0px 22px 70px 4px;
    /* border-radius: 8px; */
    /* Optional: adds smooth corners if your theme uses them */
    transition: transform 0.3s ease;
}

/* Hover zoom hint */
.large-news-wrapper:hover img {
    transform: scale(1.03);
}

/* Hover overlay for PIANO slides */
.piano-slide-hover-overlay {
    position: absolute;
    inset: 0;
    background: rgba(30, 15, 5, 0.38);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.35s ease;
    z-index: 5;
    border-radius: 0;
}

.large-news-wrapper:hover .piano-slide-hover-overlay {
    opacity: 1;
}

.piano-slide-hover-badge {
    background: #ffffff;
    color: var(--newsletter-brown-deep);
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    padding: 11px 22px;
    border-radius: 30px;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.22);
    transform: translateY(12px);
    transition: transform 0.35s cubic-bezier(0.25,1,0.5,1);
}

.large-news-wrapper:hover .piano-slide-hover-badge {
    transform: translateY(0);
}

.piano-slide-hover-badge svg {
    width: 13px;
    height: 13px;
    stroke: var(--gold-accent);
}

/* ===== PIANO LIGHTBOX MODAL ===== */
.piano-lightbox-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 8, 2, 0.93);
    z-index: 999999;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.38s ease;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

.piano-lightbox-overlay.is-open {
    opacity: 1;
    pointer-events: auto;
}

.piano-lightbox-inner {
    position: relative;
    width: auto;
    max-width: 90vw;
    max-height: 85vh;
    display: flex;
    align-items: center;
    justify-content: center;
    transform: scale(0.88);
    transition: transform 0.38s cubic-bezier(0.25, 1, 0.5, 1);
}

.piano-lightbox-overlay.is-open .piano-lightbox-inner {
    transform: scale(1);
}

.piano-lightbox-img {
    width: auto;
    height: auto;
    max-width: 100%;
    max-height: 85vh;
    object-fit: contain;
    display: block;
    border-radius: 6px;
    box-shadow: 0 30px 80px rgba(0,0,0,0.55);
}

.piano-lightbox-close {
    position: absolute;
    top: -16px;
    right: -16px;
    width: 36px;
    height: 36px;
    background: rgba(30, 18, 10, 0.85);
    border: 1.5px solid rgba(255, 255, 255, 0.4);
    color: #ffffff;
    font-size: 22px;
    line-height: 1;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
}

.piano-lightbox-close:hover {
    background: var(--gold-accent, #c8902f);
    border-color: var(--gold-accent, #c8902f);
    color: #ffffff;
    transform: scale(1.12);
}

.piano-lightbox-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.2);
    color: #fff;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background 0.3s, color 0.3s;
    user-select: none;
}

.piano-lightbox-nav:hover {
    background: #ffffff;
    color: var(--newsletter-brown-deep);
}

.piano-lightbox-nav.lb-prev { left: -64px; }
.piano-lightbox-nav.lb-next { right: -64px; }

.piano-lightbox-nav svg { width: 20px; height: 20px; fill: currentColor; }

.piano-lightbox-counter {
    position: absolute;
    bottom: -38px;
    left: 50%;
    transform: translateX(-50%);
    color: rgba(255,255,255,0.65);
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    letter-spacing: 1.5px;
    white-space: nowrap;
}

@media (max-width: 600px) {
    .piano-lightbox-nav.lb-prev { left: 8px; background: rgba(0,0,0,0.55); }
    .piano-lightbox-nav.lb-next { right: 8px; background: rgba(0,0,0,0.55); }
    .piano-lightbox-close { right: -12px; top: -12px; width: 32px; height: 32px; font-size: 20px; }
}

/* REMOVED GRADIENT OVERLAY THAT DARKENED THE IMAGE LETTERS */
.large-news-wrapper::after {
    content: none;
}

/* Caption box */
.slide-caption {
    position: absolute;
    left: 0;
    bottom: 0;
    width: 100%;
    text-align: left;
    z-index: 5;
    padding: 26px 24px 22px;
    color: #fff;
    opacity: 0;
    transform: translateY(16px);
    transition: opacity .7s ease .25s, transform .7s ease .25s;
}

.swiper-slide-active .slide-caption,
.swiper-slide-next .slide-caption {
    opacity: 1;
    transform: translateY(0);
}

.slide-caption .tag {
    display: inline-block;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--gold-accent);
    border: 1px solid var(--gold-accent);
    border-radius: 30px;
    padding: 5px 14px;
    margin-bottom: 12px;
    backdrop-filter: blur(4px);
    background: rgba(0, 0, 0, 0.3);
}

.slide-caption h3 {
    font-size: clamp(18px, 2vw, 24px);
    font-weight: 700;
    margin: 0 0 6px;
    text-shadow: 0 2px 12px rgba(0, 0, 0, 0.5);
}

.slide-caption p {
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 300;
    color: #f1e9d8;
    margin: 0;
}

/* Slide counter */
.slide-counter {
    position: absolute;
    top: -42px;
    right: 0;
    z-index: 6;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    letter-spacing: 1px;
    color: var(--newsletter-brown-deep);
    background: #fff;
    border: 1px solid rgba(201, 164, 92, 0.5);
    border-radius: 30px;
    padding: 6px 14px;
}

.slide-counter .slide-counter-total {
    color: rgba(58, 36, 24, 0.45);
}

/* Pagination */
.newsletter-swiper .swiper-pagination {
    position: static;
    margin-top: 10px;
}

.newsletter-swiper .swiper-pagination-bullet {
    width: 8px;
    height: 8px;
    background: var(--newsletter-brown-deep);
    opacity: 0.25;
    transition: all 0.3s ease;
}

.newsletter-swiper .swiper-pagination-bullet-active {
    width: 22px;
    border-radius: 10px;
    background: var(--gold-accent) !important;
    opacity: 1;
}

/* Nav arrows */
.newsletter-swiper .swiper-button-next::after,
.newsletter-swiper .swiper-button-prev::after {
    content: none;
}

.newsletter-swiper .swiper-button-next,
.newsletter-swiper .swiper-button-prev {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff;
    border: 1px solid rgba(201, 164, 92, 0.5);
    border-radius: 50%;
    box-shadow: 0 10px 24px -10px rgba(58, 24, 18, 0.4);
    transition: all .3s ease;
    z-index: 6;
    top: 50%;
    margin-top: -20px;
    color: var(--newsletter-brown-deep);
}

.newsletter-swiper .swiper-button-prev {
    left: -52px;
}

.newsletter-swiper .swiper-button-next {
    right: -52px;
}

.newsletter-swiper .swiper-button-next svg,
.newsletter-swiper .swiper-button-prev svg {
    width: 16px;
    height: 16px;
    display: block;
}

.newsletter-swiper .swiper-button-next:hover,
.newsletter-swiper .swiper-button-prev:hover {
    background: var(--gold-accent);
    border-color: var(--gold-accent);
    color: #fff;
    transform: scale(1.06);
}

@media (max-width: 900px) {
    .newsletter-swiper .swiper-button-prev {
        left: 10px;
    }

    .newsletter-swiper .swiper-button-next {
        right: 10px;
    }

    .newsletter-swiper .swiper-button-next,
    .newsletter-swiper .swiper-button-prev {
        background: rgba(255, 255, 255, 0.85);
    }
}

@media (max-width: 768px) {
    .newsletter-swiper {
        max-width: 380px;
    }

    .slide-counter {
        top: -38px;
    }

    .newsletter-swiper .swiper-button-next,
    .newsletter-swiper .swiper-button-prev {
        display: none;
    }

    .newsletter-eyebrow {
        font-size: 12px;
        letter-spacing: 2.5px;
        gap: 8px;
    }

    .newsletter-eyebrow .line {
        width: 35px;
    }
}

@media (max-width: 480px) {
    .newsletter-eyebrow {
        font-size: 11px;
        letter-spacing: 1.5px;
        gap: 6px;
    }

    .newsletter-eyebrow .line {
        width: 20px;
    }

    .newsletter-eyebrow .cross {
        font-size: 13px;
    }
}
.newsletter-swiper-stage .swiper{
    box-shadow: rgba(0, 0, 0, 0.25) 0px 14px 28px, rgba(0, 0, 0, 0.22) 0px 10px 10px;
}

/* Centered Layout for PIANO Section Content Below Slider */
.piano-bottom-content {
    max-width: 800px;
    margin: 40px auto 0 auto;
    padding: 0 20px 50px 20px;
    text-align: center;
}

.piano-content-text {
    font-family: 'Poppins', sans-serif;
    font-size: 16px;
    line-height: 1.8;
    color: #100703;
    opacity: 0.9;
    font-weight: 400;
    margin-bottom: 24px;
    text-align: center;
}

.piano-btn-wrapper {
    margin-top: 10px;
    display: flex;
    justify-content: center;
}
</style>

<section class="p-0 m-0 newsletter-section" >
    <div class="newsletter-header" data-aos="fade-up">
        <div class="newsletter-eyebrow">
            <span class="line"></span><span class="cross">†</span> NEWS LETTER <span class="cross">†</span><span class="line"></span>
        </div>
        <h2><?php echo htmlspecialchars($nl_title); ?></h2>
        <div class="title-rule">
            <span class="bar"></span>
            <span class="dot"></span>
            <span class="bar"></span>
        </div>
        <?php if (!empty($nl_subtitle)): ?>
            <p class="newsletter-subtitle"><?php echo htmlspecialchars($nl_subtitle); ?></p>
        <?php endif; ?>

    </div>

    <div class="newsletter-body-wrapper">
        <div class="newsletter-swiper-stage" id="nl-stage-<?php echo $nl_instance_id; ?>" data-aos="fade-up" data-aos-delay="100">
            <div class="swiper newsletter-swiper newsletter-swiper-<?php echo $nl_instance_id; ?>">
    
                <div class="slide-counter">
                    <span class="slide-counter-current">01–02</span>
                    <span class="slide-counter-sep"> / </span>
                    <span class="slide-counter-total"><?php echo $nl_count; ?></span>
                </div>
    
                <div class="swiper-wrapper">
                    <?php for ($i = 1; $i <= $nl_count; $i++): ?>
                    <div class="swiper-slide">
                        <div class="large-news-wrapper" onclick="openPianoLightbox_<?php echo $nl_instance_id; ?>(<?php echo ($i - 1); ?>)">
                            <div class="piano-slide-hover-overlay">
                                <div class="piano-slide-hover-badge">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    View Full
                                </div>
                            </div>
                            <img src="<?php echo $nl_folder . '/' . $nl_prefix . $i . $nl_ext; ?>"
                                alt="<?php echo htmlspecialchars($nl_title . ' Newsletter ' . $i); ?>" width="1241" height="1754">
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
    
                <div class="swiper-pagination"></div>
                <div class="swiper-button-prev">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                         stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </div>
                <div class="swiper-button-next">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                         stroke-linejoin="round">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </div>
            </div>
        </div>
    
        <!-- Centered Content below the slider -->
        <div class="piano-bottom-content" data-aos="fade-up" data-aos-delay="200">
            <p class="piano-content-text">
                <?php echo htmlspecialchars($nl_desc); ?>
            </p>
    
            <!-- View More Button -->
            <?php if ($nl_show_view_more): ?>
           <div class="piano-btn-wrapper" id="drive_redirect_button">
    <a href="javascript:void(0);" class="nav-link piano-view-more-btn">
        View Past Publications
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
             stroke-linecap="round" stroke-linejoin="round">
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
        </svg>
    </a>
</div>

<div class="piano-btn-wrapper" id="drive_redirect_button">
    <!-- <a href="javascript:void(0);" class="nav-link piano-view-more-btn">
        View Past Publications
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
             stroke-linecap="round" stroke-linejoin="round">
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
        </svg>
    </a> -->
</div>

<script>
document.getElementById("drive_redirect_button").addEventListener("click", function () {

    // Current URL la page parameter check pannum
    const params = new URLSearchParams(window.location.search);
    const currentPage = params.get("page");

    if (currentPage === "news_events/news_events") {
        // Google Drive open
        window.open(
            "https://drive.google.com/drive/folders/1irPwJnLUD1hpwzzT2pMphhZQcbOTjKq9?usp=sharing",
            "_blank"
        );
    } else {
        // Redirect to News & Events page
        window.location.href = "?page=news_events/news_events";
    }

});
</script>
            <?php endif; ?>
        </div>
    </div>

</section>

<!-- PIANO Fullscreen Lightbox Modal -->
<div id="pianoLightboxModal-<?php echo $nl_instance_id; ?>" class="piano-lightbox-overlay" onclick="closePianoLightboxOutside_<?php echo $nl_instance_id; ?>(event)">
    <div class="piano-lightbox-inner">
        <button type="button" class="piano-lightbox-close" onclick="closePianoLightbox_<?php echo $nl_instance_id; ?>()">&#x00D7;</button>

        <div class="piano-lightbox-nav lb-prev" onclick="changePianoSlide_<?php echo $nl_instance_id; ?>(-1)">
            <svg viewBox="0 0 24 24"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
        </div>
        <div class="piano-lightbox-nav lb-next" onclick="changePianoSlide_<?php echo $nl_instance_id; ?>(1)">
            <svg viewBox="0 0 24 24"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
        </div>

        <img id="pianoLightboxImg-<?php echo $nl_instance_id; ?>" class="piano-lightbox-img" src="" alt="Newsletter Full View">
        <div id="pianoLightboxCounter-<?php echo $nl_instance_id; ?>" class="piano-lightbox-counter">1 / <?php echo $nl_count; ?></div>
    </div>
</div>

<style>
.piano-view-more-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background-color: #b88626;
    color: #ffffff !important;
    text-decoration: none;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    padding: 15px 40px;
    border-radius: 40px;
    border: none;
    box-shadow: rgba(45, 35, 66, 0.4) 0 2px 4px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #8a651c 0 -3px 0 inset;
    transition: background-color 0.35s ease, transform 0.3s ease, box-shadow 0.3s ease;
}

.piano-view-more-btn svg {
    width: 16px;
    height: 16px;
    transition: transform 0.3s ease;
}

.piano-view-more-btn:hover {
    background-color: #a07520;
    transform: translateY(-2px);
    box-shadow: rgba(45, 35, 66, 0.4) 0 4px 8px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #8a651c 0 -3px 0 inset;
    color: #ffffff !important;
}

.piano-view-more-btn:active {
    box-shadow: #8a651c 0 3px 7px inset;
    transform: translateY(2px);
}

.piano-view-more-btn:hover svg {
    transform: translateX(5px);
}
</style>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
(function() {
    var stageSelector = '#nl-stage-<?php echo $nl_instance_id; ?>';
    var counterCurrent = document.querySelector(stageSelector + ' .slide-counter-current');
    var counterTotal = document.querySelector(stageSelector + ' .slide-counter-total');
    var totalSlides = document.querySelectorAll('.newsletter-swiper-<?php echo $nl_instance_id; ?> .swiper-slide').length;
    if (counterTotal) {
        counterTotal.textContent = String(totalSlides).padStart(2, '0');
    }

    function updateCounter(sw) {
        if (!counterCurrent) return;
        var spv = (typeof sw.params.slidesPerView === 'number') ? sw.params.slidesPerView : 1;
        var activeIndex = sw.realIndex;
        var startDisp = activeIndex + 1;
        var endDisp = Math.min(activeIndex + spv, totalSlides);
        counterCurrent.textContent = spv > 1 ?
            (String(startDisp).padStart(2, '0') + '\u2013' + String(endDisp).padStart(2, '0')) :
            String(startDisp).padStart(2, '0');
    }

    var swiper = new Swiper('.newsletter-swiper-<?php echo $nl_instance_id; ?>', {
        loop: true,
        speed: 900,
        spaceBetween: 24,
        slidesPerView: 1,
        slidesPerGroup: 1,
        autoHeight: true,

        autoplay: {
            delay: 5500,
            disableOnInteraction: false
        },

        pagination: {
            el: stageSelector + ' .swiper-pagination',
            clickable: true
        },

        navigation: {
            nextEl: stageSelector + ' .swiper-button-next',
            prevEl: stageSelector + ' .swiper-button-prev'
        },

        breakpoints: {
            769: {
                slidesPerView: 2,
                slidesPerGroup: 2,
                spaceBetween: 24
            }
        },

        on: {
            init: function() {
                updateCounter(this);
            },
            slideChange: function() {
                updateCounter(this);
            },
            breakpoint: function() {
                updateCounter(this);
            }
        }
    });
})();

/* ===== PIANO Lightbox Logic ===== */
var pianoLightboxImages_<?php echo $nl_instance_id; ?> = [
    <?php for ($i = 1; $i <= $nl_count; $i++): ?>
    "<?php echo $nl_folder . '/' . $nl_prefix . $i . $nl_ext; ?>"<?php echo ($i < $nl_count) ? ',' : ''; ?>
    <?php endfor; ?>
];

var pianoCurrentIndex_<?php echo $nl_instance_id; ?> = 0;

function openPianoLightbox_<?php echo $nl_instance_id; ?>(index) {
    pianoCurrentIndex_<?php echo $nl_instance_id; ?> = index;
    updatePianoLightboxImg_<?php echo $nl_instance_id; ?>();
    var modal = document.getElementById('pianoLightboxModal-<?php echo $nl_instance_id; ?>');
    if (modal) {
        modal.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }
}

function closePianoLightbox_<?php echo $nl_instance_id; ?>() {
    var modal = document.getElementById('pianoLightboxModal-<?php echo $nl_instance_id; ?>');
    if (modal) {
        modal.classList.remove('is-open');
        document.body.style.overflow = '';
    }
}

function closePianoLightboxOutside_<?php echo $nl_instance_id; ?>(event) {
    if (event.target === document.getElementById('pianoLightboxModal-<?php echo $nl_instance_id; ?>')) {
        closePianoLightbox_<?php echo $nl_instance_id; ?>();
    }
}

function changePianoSlide_<?php echo $nl_instance_id; ?>(dir) {
    var imgs = pianoLightboxImages_<?php echo $nl_instance_id; ?>;
    pianoCurrentIndex_<?php echo $nl_instance_id; ?> = (pianoCurrentIndex_<?php echo $nl_instance_id; ?> + dir + imgs.length) % imgs.length;
    updatePianoLightboxImg_<?php echo $nl_instance_id; ?>();
}

function updatePianoLightboxImg_<?php echo $nl_instance_id; ?>() {
    var imgs = pianoLightboxImages_<?php echo $nl_instance_id; ?>;
    var idx = pianoCurrentIndex_<?php echo $nl_instance_id; ?>;
    var imgEl = document.getElementById('pianoLightboxImg-<?php echo $nl_instance_id; ?>');
    var ctrEl = document.getElementById('pianoLightboxCounter-<?php echo $nl_instance_id; ?>');
    if (imgEl) imgEl.src = imgs[idx];
    if (ctrEl) ctrEl.textContent = (idx + 1) + ' / ' + imgs.length;
}

/* Keyboard support for PIANO lightbox */
document.addEventListener('keydown', function(e) {
    var modal = document.getElementById('pianoLightboxModal-<?php echo $nl_instance_id; ?>');
    if (modal && modal.classList.contains('is-open')) {
        if (e.key === 'Escape') closePianoLightbox_<?php echo $nl_instance_id; ?>();
        if (e.key === 'ArrowRight') changePianoSlide_<?php echo $nl_instance_id; ?>(1);
        if (e.key === 'ArrowLeft') changePianoSlide_<?php echo $nl_instance_id; ?>(-1);
    }
});
</script>