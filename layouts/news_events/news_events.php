<?php
/**
 * Template Name: Liturgical Calendar - Redesigned
 * Description: Calendar with hero, spotlight, lists, plus bulletin slider (2-up).
 */

// ============================================================
// COMPAT SHIMS
// ============================================================
if ( ! function_exists( 'esc_html' ) ) { function esc_html( $t ) { return htmlspecialchars( $t, ENT_QUOTES, 'UTF-8' ); } }
if ( ! function_exists( 'esc_attr' ) ) { function esc_attr( $t ) { return htmlspecialchars( $t, ENT_QUOTES, 'UTF-8' ); } }
if ( ! function_exists( 'esc_url' ) ) {  function esc_url( $u ) { return htmlspecialchars( $u, ENT_QUOTES, 'UTF-8' ); } }
if ( ! function_exists( 'get_template_directory_uri' ) ) {
    function get_template_directory_uri() {
        $proto = ( ! empty( $_SERVER['HTTPS'] ) && $_SERVER['HTTPS'] !== 'off' ) ? 'https' : 'http';
        $host  = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $rel   = str_replace( '\\', '/', dirname( __FILE__, 3 ) );
        $doc   = str_replace( '\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? '' );
        $path  = $doc ? str_replace( $doc, '', $rel ) : '';
        return rtrim( $proto . '://' . $host . $path, '/' );
    }
}

// ============================================================
// DATA SETTINGS
// ============================================================
$base_url         = get_template_directory_uri();
$image_folder     = $base_url . '/assets/images/news_events/calendar/';
$bulletin_folder  = $base_url . '/assets/images/bluitin/';
$festal_folder    = $base_url . '/assets/images/news_events/FestalGreetings/';
$currentMonthNum  = (int) date( 'n' );
$currentYear      = date( 'Y' );

$months = [
    1  => [ 'name' => 'January',   'file' => 'january.jpg' ],
    2  => [ 'name' => 'February',  'file' => 'february.jpg' ],
    3  => [ 'name' => 'March',     'file' => 'march.jpg' ],
    4  => [ 'name' => 'April',     'file' => 'april.jpg' ],
    5  => [ 'name' => 'May',       'file' => 'may.jpg' ],
    6  => [ 'name' => 'June',      'file' => 'june.jpg' ],
    7  => [ 'name' => 'July',      'file' => 'july.jpg' ],
    8  => [ 'name' => 'August',    'file' => 'august.jpg' ],
    9  => [ 'name' => 'September', 'file' => 'september.jpg' ],
    10 => [ 'name' => 'October',   'file' => 'october.jpg' ],
    11 => [ 'name' => 'November',  'file' => 'november.jpg' ],
    12 => [ 'name' => 'December',  'file' => 'december.jpg' ],
];

$bulletin_count = 40;
$festal_count   = 11;
?>

<style>
/* ============================================================
   ROOT VARIABLES
   ============================================================ */
:root {
    --vp-brown-deep: #2c1810;
    --vp-brown-medium: #4a2c1e;
    --vp-gold: #c9a45c;
    --vp-gold-light: #e8d5a8;
    --vp-gold-gradient: ;
    --vp-cream-bg: #f8f4ec;
    --vp-white: #ffffff;
    --vp-dark-text: #1a1a1a;
    --vp-gray-text: #6b6b6b;
    --shadow-soft: 0 20px 60px rgba(44, 24, 16, 0.08);
    --shadow-hover: 0 30px 80px rgba(44, 24, 16, 0.15);
    --transition-smooth: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.calendar-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: #c1a97a;
    color: var(--vp-dark-text);
    overflow-x: hidden;
}

.calendar-wrapper h1,
.calendar-wrapper h2,
.calendar-wrapper h3 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
   TITLE BANNER
   ============================================================ */
.title-banner {
    /* background: var(--vp-brown-deep); */
    padding: 60px 20px;
    text-align: center;
   
}

.title-banner .container-fluid {
    max-width: 1200px;
    margin: 0 auto;
}

.title-banner h1 {
  color: var(--vp-white);
    font-family: 'Trajan Pro', serif;
    font-weight: 600;
    font-size: 40px;
    letter-spacing: 2px;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}

.title-banner h1 .gold-text {
    background: none !important;
    -webkit-background-clip: unset !important;
    -webkit-text-fill-color: #ffffff !important;
    background-clip: unset !important;
    color: #ffffff !important;
}

@media (max-width: 768px) {
    .title-banner h1 {
        font-size: 32px;
    }
}

/* ============================================================
   SECTION HEADER
   ============================================================ */
.section-header {
    text-align: center;
    margin-bottom: 48px;
}

/* Default / Sections with background color (OLD styling) */
.section-header .eyebrow {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    font-size: 13px;
    letter-spacing: 5px;
    font-weight: 700;
    color: #885908;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.section-header .eyebrow .line {
    width: 40px;
    height: 1px;
    background: var(--vp-gold);
}

.section-header .eyebrow .cross {
    font-size: 18px;
}

/* ONLY for Eyebrow sections WITHOUT background color */
.section-header.no-bg .eyebrow,
.section-header.without-bg .eyebrow,
.eyebrow-no-bg,
.eyebrow.no-bg {
    color: #c9a84c !important;
}

.section-header.no-bg .eyebrow .line,
.section-header.without-bg .eyebrow .line,
.eyebrow-no-bg .line,
.eyebrow.no-bg .line {
    background: #c9a84c !important;
}

.section-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: 40px;
    color: var(--vp-brown-deep);
    font-weight: 600;
    margin-bottom: 20px;
    letter-spacing: -0.5px;
}

.section-header .sub {
    font-size: 17px;
    color: #000000;
    font-weight: 300;
    max-width: 700px;
    margin: 20px auto 20px;
    line-height: 1.7;
}

.section-header .divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

.section-header .divider .bar {
    width: 60px;
    height: 1px;
    background: #855503;
    border-radius: 2px;
}

.section-header .divider .dot {
    width: 6px;
    height: 6px;
    background: #855503;
   transform: rotate(45deg) !important;
}


/* ============================================================
   CALENDAR LAYOUT (2 columns)
   ============================================================ */
.calendar-main {
    max-width: 1200px;
    margin: 50px auto;
    padding: 0 20px;
}

.calendar-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    align-items: start;
}

@media (max-width: 991px) {
    .calendar-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }
}

.current-spotlight {
    background: var(--vp-white);
    border-radius: 0px;
    padding: 40px;
    box-shadow: var(--shadow-soft);
    text-align: center;
    border: 1px solid rgba(201, 164, 92, 0.08);
}

.current-spotlight .image-wrapper {
    border-radius: 12px;
    overflow: hidden;
    cursor: pointer;
    box-shadow: rgba(0, 0, 0, 0.25) 0px 14px 28px, rgba(0, 0, 0, 0.22) 0px 10px 10px;
    transition: transform 0.3s, box-shadow 0.3s;
    margin-bottom: 20px;
}

.current-spotlight .image-wrapper:hover {
    transform: scale(1.01);
    box-shadow: 0 8px 30px rgba(44, 24, 16, 0.20);
}

.current-spotlight .image-wrapper img {
    width: 100%;
    height: auto;
    display: block;
}

.current-spotlight .month-label {
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: var(--vp-gold);
    margin-bottom: 4px;
}

.current-spotlight h2 {
    font-family: 'Playfair Display', serif;
    font-size: 30px;
    color: var(--vp-brown-deep);
    margin-bottom: 20px;
}

.btn-view-spotlight {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--vp-gold);
    color: var(--vp-white);
    font-size: 15px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 14px 40px;
    border: none;
    border-radius: 50px;
    cursor: pointer;
    transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
    box-shadow: rgba(45, 35, 66, 0.4) 0 2px 4px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #8a651c 0 -3px 0 inset;
}

.btn-view-spotlight:hover {
    /* background: var(--vp-brown-deep); */
    transform: translateY(-2px);
    box-shadow: rgba(45, 35, 66, 0.4) 0 4px 8px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #8a651c 0 -3px 0 inset;
}

.month-lists {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.month-list-card {
    background: var(--vp-white);
    border-radius: 16px;
    padding: 25px 20px;
    box-shadow: var(--shadow-soft);
    border: 1px solid rgba(201, 164, 92, 0.08);
}

.month-list-card .list-title {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    color: var(--vp-brown-deep);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.month-list-card .list-title i {
    color: var(--vp-gold);
    font-size: 18px;
}

.month-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid #f0edf6;
    font-size: 15px;
    color: #444;
}

.month-row:last-child {
    border-bottom: none;
}

.month-row .month-name {
    font-weight: 500;
    font-size: 16px;
}

.month-row .btn-view-row {
    background: var(--vp-gold);
    border: none;
    color: var(--vp-white);
    font-size: 13px;
    font-weight: 500;
    padding: 6px 20px;
    border-radius: 30px;
    cursor: pointer;
    transition: all 0.2s;
    box-shadow: rgba(45, 35, 66, 0.4) 0 2px 4px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #8a651c 0 -3px 0 inset;
}

.month-row .btn-view-row:hover {
    /* background: var(--vp-brown-deep); */
    color: var(--vp-white);
    transform: translateY(-2px);
    box-shadow: rgba(45, 35, 66, 0.4) 0 4px 8px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #8a651c 0 -3px 0 inset;
}

@media (max-width: 576px) {
    .month-row {
        font-size: 14px;
        padding: 10px 0;
    }

    .month-row .btn-view-row {
        padding: 4px 16px;
        font-size: 12px;
    }
}

/* ============================================================
   BULLETIN SLIDER (2 images, full height)
   ============================================================ */
.bulletin-section {
    padding: 60px 40px;
    background: #f8f4ec;
    /* margin-top: 60px; */
    border-top: 1px solid rgba(201, 164, 92, 0.15);
}

.bulletin-section .section-header .eyebrow {
    color: #c9a84c;
}

.bulletin-section .section-header .eyebrow .line {
    background: #c9a84c;
}

.bulletin-section .section-header .divider .bar,
.bulletin-section .section-header .divider .dot {
    background: #c9a84c;
}

.bulletin-section .container {
    max-width: 880px;
    margin: 0 auto;
}

.slider-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 0px;
    box-shadow: var(--shadow-soft);
    background: var(--vp-white);
    margin-top: 30px;
    padding-bottom: 40px;
    /* Added padding to prevent dots from blocking captions */
}

.slider-track {
    display: flex;
    transition: transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    will-change: transform;
}

.slider-slide {
    flex: 0 0 50%;
    aspect-ratio: 1241 / 1754;
    max-height: auto;
    position: relative;
    padding: 10px;
}

.slide-inner {
    width: 100%;
    height: 100%;
    border-radius: 10px;
    overflow: hidden;
    background: #f5f2eb;
    position: relative;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    cursor: pointer;
}

.slide-inner img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    display: block;
    transition: transform 0.4s ease;
}

.slide-inner:hover img {
    transform: scale(1.03);
}

/* Hover overlay for Bulletin slides */
.piano-slide-hover-overlay {
    position: absolute;
    inset: 0;
    background: rgba(30, 15, 5, 0.38);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.35s ease;
    z-index: 4;
}

.slide-inner:hover .piano-slide-hover-overlay {
    opacity: 1;
}

.piano-slide-hover-badge {
    background: #ffffff;
    color: #2c1810;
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

.slide-inner:hover .piano-slide-hover-badge {
    transform: translateY(0);
}

.piano-slide-hover-badge svg {
    width: 13px;
    height: 13px;
    stroke: var(--vp-gold);
}

.slide-caption {
    position: absolute;
    bottom: 12px;
    left: 12px;
    right: 12px;
    padding: 10px 14px;
    background: rgba(44, 24, 16, 0.85);
    backdrop-filter: blur(4px);
    border-radius: 8px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: var(--vp-white);
    font-size: 14px;
    z-index: 5;
}

.slide-caption .slide-number {
    font-weight: 500;
    letter-spacing: 0.5px;
}

.slide-view-btn {
    background: var(--vp-gold);
    border: none;
    color: var(--vp-white);
    padding: 5px 16px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: rgba(45, 35, 66, 0.4) 0 2px 4px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #8a651c 0 -3px 0 inset;
}

.slide-view-btn:hover {
    background: var(--vp-brown-deep);
    transform: scale(1.05) translateY(-2px);
    box-shadow: rgba(45, 35, 66, 0.4) 0 4px 8px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #1a0f0a 0 -3px 0 inset;
}

/* Arrows */
.slider-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(44, 24, 16, 0.6);
    color: var(--vp-white);
    border: none;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    font-size: 20px;
    cursor: pointer;
    transition: background 0.2s, transform 0.2s;
    z-index: 10;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(4px);
}

.slider-arrow:hover {
    background: var(--vp-gold);
    transform: translateY(-50%) scale(1.1);
}

.slider-arrow.prev {
    left: 15px;
}

.slider-arrow.next {
    right: 15px;
}

/* Dots Setup outside of interactive containers */
.slider-dots {
    position: absolute;
    bottom: 12px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 10px;
    z-index: 10;
}

.slider-dots .dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(44, 24, 16, 0.2);
    border: 2px solid rgba(44, 24, 16, 0.1);
    cursor: pointer;
    transition: all 0.3s;
}

.slider-dots .dot.active {
    background: var(--vp-gold);
    border-color: var(--vp-gold);
    transform: scale(1.2);
}

/* Responsive: 1 slide on tablet/mobile */
@media (max-width: 768px) {
    .slider-wrapper {
        padding-bottom: 45px;
    }

    .slider-slide {
        flex: 0 0 100%;
        max-height: 380px;
        padding: 6px;
    }

    .slide-caption {
        bottom: 8px;
        left: 8px;
        right: 8px;
        padding: 8px 12px;
        font-size: 12px;
    }

    .slider-arrow {
        width: 38px;
        height: 38px;
        font-size: 16px;
    }

    .slider-dots {
        bottom: 12px;
        gap: 6px;
    }

    .slider-dots .dot {
        width: 10px;
        height: 10px;
    }
}

/* ============================================================
   LIGHTBOX MODAL (shared)
   ============================================================ */
.vp-lightbox-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 8, 2, 0.93);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    z-index: 999999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 30px;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.vp-lightbox-overlay.active {
    display: flex;
    opacity: 1;
}

/* Lightbox Modal Navigation Arrows */
.vp-modal-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(44, 24, 16, 0.75);
    color: var(--vp-white);
    border: 1px solid rgba(201, 164, 92, 0.4);
    width: 50px;
    height: 50px;
    border-radius: 50%;
    font-size: 22px;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    z-index: 1000000;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(8px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5);
}

.vp-modal-nav:hover {
    background: var(--vp-gold);
    color: #ffffff;
    border-color: var(--vp-gold);
    transform: translateY(-50%) scale(1.12);
    box-shadow: 0 12px 30px rgba(201, 164, 92, 0.45);
}

.vp-modal-nav.prev {
    left: 35px;
}

.vp-modal-nav.next {
    right: 30px;
}

@media (max-width: 768px) {
    .vp-modal-nav {
        width: 42px;
        height: 42px;
        font-size: 17px;
    }
    .vp-modal-nav.prev {
        left: 12px;
    }
    .vp-modal-nav.next {
        right: 12px;
    }
}

.vp-lightbox-window {
    position: relative;
    max-width: 900px;
    max-height: 90vh;
    width: auto;
    background: transparent;
    display: flex;
    flex-direction: column;
    align-items: center;
    animation: modalZoomIn 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.vp-modal-close-trigger {
    position: absolute;
    top: -16px;
    right: -16px;
    background: rgba(30, 18, 10, 0.85);
    border: 1.5px solid rgba(255, 255, 255, 0.4);
    color: #ffffff;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    font-size: 22px;
    font-weight: 300;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10;
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    transition: all 0.2s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
}

.vp-modal-close-trigger:hover {
    background: var(--vp-gold, #c9a45c);
    border-color: var(--vp-gold, #c9a45c);
    color: #ffffff;
    transform: scale(1.12);
}

.vp-modal-image-container {
    width: auto;
    max-width: 100%;
    background: transparent;
    border-radius: 6px 6px 0 0;
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6);
    display: flex;
    justify-content: center;
    align-items: center;
}

.vp-modal-image-container img {
    width: auto;
    height: auto;
    max-width: 100%;
    max-height: 80vh;
    display: block;
    object-fit: contain;
    border-radius: 6px 6px 0 0;
}

.vp-modal-caption-bar {
    width: 100%;
    background: rgba(30, 18, 10, 0.95);
    color: #e8d5a8;
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    font-weight: 500;
    text-align: center;
    padding: 12px 20px;
    border-radius: 0 0 6px 6px;
    letter-spacing: 0.5px;
    border-top: 1px solid rgba(201, 164, 92, 0.2);
}

@keyframes modalZoomIn {
    from {
        transform: scale(0.95);
        opacity: 0;
    }

    to {
        transform: scale(1);
        opacity: 1;
    }
}

@media (max-width: 575px) {
    .vp-lightbox-overlay {
        padding: 15px;
    }

    .vp-modal-close-trigger {
        right: -12px;
        top: -12px;
        width: 32px;
        height: 32px;
        font-size: 20px;
    }
}
</style>

<!-- ============================================================
     TITLE BANNER
     ============================================================ */ -->
<section class="title-banner" data-aos="fade-down">
    <div class="container-fluid">
        <h1>News <span class="gold-text">&amp; Events</span></h1>
        <div class="banner-btn-group">
            <a href="javascript:void(0)" class="cus-btn nav-link" data-page="join_us/join_us">
                <span class="btn-text">Join Us</span>
            </a>
            <a href="javascript:void(0)" class="cus-btn nav-link" data-page="donate/donate">
                <span class="btn-text">Donate</span>
            </a>
        </div>
    </div>
</section>

<!-- ============================================================
     FESTAL GREETINGS SECTION (ABOVE PIANO)
     ============================================================ */ -->
<!-- <section class="bulletin-section festal-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="eyebrow">
                <span class="line"></span>
                <span class="cross">†</span>
                Solemnity of ST. Paul Of the Cross
                <span class="cross">†</span>
                <span class="line"></span>
            </div>
            <h2>Festal Greetings</h2>
            <div class="divider">
                <span class="bar"></span>
                <span class="dot"></span>
                <span class="bar"></span>
            </div>
        </div>

        <div class="slider-wrapper" id="festalSlider">
            <div class="slider-track" id="festalSliderTrack">
                <?php for ( $i = 1; $i <= $festal_count; $i++ ) : 
                    $img_path = $festal_folder . 'page' . $i . '.jpg';
                ?>
                <div class="slider-slide" data-index="<?php echo $i; ?>">
                    <div class="slide-inner" onclick="openFestalLightbox(<?php echo $i; ?>)">
                        <div class="piano-slide-hover-overlay">
                            <div class="piano-slide-hover-badge">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                View Full
                            </div>
                        </div>
                        <img src="<?php echo esc_url( $img_path ); ?>" alt="Festal Greetings Page <?php echo $i; ?>" loading="lazy">
                        <div class="slide-caption">
                            <span class="slide-number">Page #<?php echo $i; ?></span>
                            <button class="slide-view-btn" onclick="event.stopPropagation(); openFestalLightbox(<?php echo $i; ?>)">
                                <i class="fa-regular fa-eye"></i> View
                            </button>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>

            <button class="slider-arrow prev" id="festalPrevArrow"><i class="fa-solid fa-chevron-left"></i></button>
            <button class="slider-arrow next" id="festalNextArrow"><i class="fa-solid fa-chevron-right"></i></button>
            <div class="slider-dots" id="festalSliderDots"></div>
        </div>
    </div>
</section> -->

<!-- ============================================================
     NOVEMBER PIANO SECTION (FIRST)
     ============================================================ */ -->
<div style="padding-top: 0px;">
<?php
$nl_folder = 'assets/images/news_letter/November2026';
$nl_prefix = 'page_';
$nl_ext = '.jpg';
$nl_count = 20;
$nl_title = 'PIANO';
$nl_instance_id = 'November';
$nl_show_view_more = true;
include __DIR__ . '/../news_letter.php';
?>
</div>

<!-- ============================================================
     PEACE SECTION (SECOND)
     ============================================================ */ -->
<?php include __DIR__ . '/../peace.php'; ?>

<!-- ============================================================
     CALENDAR SECTION (THIRD)
     ============================================================ */ -->
<div class="calendar-wrapper">
    <div class="calendar-main">

        <div class="section-header" data-aos="fade-up">
            <div class="eyebrow">
                <span class="line"></span>
                <span class="cross">†</span>
                 Calendar
                <span class="cross">†</span>
                <span class="line"></span>
            </div>
            <h2>Passionist Liturgical Calendar</h2>
             <div class="divider">
                <span class="bar"></span>
                <span class="dot"></span>
                <span class="bar"></span>
            </div>
            <p class="sub">Stay connected with the Passionist liturgical celebrations, feast days, memorials, and
                special observances throughout the year.</p>
            <!-- <div class="divider">
                <span class="bar"></span>
                <span class="dot"></span>
                <span class="bar"></span>
            </div> -->
        </div>

        <div class="calendar-grid">
            <!-- LEFT: Current Month -->
            <?php
            $currentData = $months[ $currentMonthNum ];
            $heroImgSrc  = $image_folder . $currentData['file'];
            ?>
            <div class="current-spotlight" data-aos="fade-right">
                <div class="image-wrapper" onclick="triggerModalByIndex(<?php echo $currentMonthNum; ?>)">
                    <img src="<?php echo esc_url( $heroImgSrc ); ?>"
                        alt="<?php echo esc_attr( $currentData['name'] . ' ' . $currentYear ); ?>">
                </div>
                <div class="month-label">Current Month</div>
                <h2><?php echo esc_html( $currentData['name'] . ' ' . $currentYear ); ?></h2>
                <button class="btn-view-spotlight" onclick="triggerModalByIndex(<?php echo $currentMonthNum; ?>);">
                    <i class="fa-regular fa-eye"></i> View Calendar
                </button>
            </div>

            <!-- RIGHT: Past & Upcoming -->
            <div class="month-lists" data-aos="fade-left" data-aos-delay="150">
                <div class="month-list-card">
                    <div class="list-title"><i class="fa-regular fa-calendar-minus"></i> Past Months</div>
                    <?php for ( $i = 1; $i < $currentMonthNum; $i++ ) : if ( isset( $months[$i] ) ) : ?>
                    <div class="month-row">
                        <span
                            class="month-name"><?php echo esc_html( $months[$i]['name'] . ' ' . $currentYear ); ?></span>
                        <button class="btn-view-row" onclick="triggerModalByIndex(<?php echo $i; ?>)">View</button>
                    </div>
                    <?php endif; endfor; ?>
                    <?php if ( $currentMonthNum <= 1 ) : ?>
                    <p style="color:#999; font-size:14px; padding:8px 0;">No past months</p>
                    <?php endif; ?>
                </div>

                <div class="month-list-card">
                    <div class="list-title"><i class="fa-regular fa-calendar-plus"></i> Upcoming Months</div>
                    <?php for ( $i = $currentMonthNum + 1; $i <= 12; $i++ ) : if ( isset( $months[$i] ) ) : ?>
                    <div class="month-row">
                        <span
                            class="month-name"><?php echo esc_html( $months[$i]['name'] . ' ' . $currentYear ); ?></span>
                        <button class="btn-view-row" onclick="triggerModalByIndex(<?php echo $i; ?>)">View</button>
                    </div>
                    <?php endif; endfor; ?>
                    <?php if ( $currentMonthNum >= 12 ) : ?>
                    <p style="color:#999; font-size:14px; padding:8px 0;">No upcoming months</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     BULLETIN SLIDER
     ============================================================ */ -->
<section class="bulletin-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="eyebrow">
                <span class="line"></span>
                <span class="cross">†</span>
                Bulletins 
                <span class="cross">†</span>
                <span class="line"></span>
            </div>
            <h2>Passionist Bulletins</h2>
            <!-- <p class="sub">Browse our weekly bulletins – click the “View” button to open in full size.</p> -->
            <div class="divider">
                <span class="bar"></span>
                <span class="dot"></span>
                <span class="bar"></span>
            </div>
        </div>

        <div class="slider-wrapper" id="bulletinSlider">
            <div class="slider-track" id="sliderTrack">
                <?php for ( $i = 1; $i <= $bulletin_count; $i++ ) : 
                    $img_path = $bulletin_folder . $i . '.jpg';
                ?>
                <div class="slider-slide" data-index="<?php echo $i; ?>">
                    <div class="slide-inner" onclick="openBulletinLightbox(<?php echo $i; ?>)">
                        <div class="piano-slide-hover-overlay">
                            <div class="piano-slide-hover-badge">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                View Full
                            </div>
                        </div>
                        <img src="<?php echo esc_url( $img_path ); ?>" alt="Bulletin <?php echo $i; ?>" loading="lazy">
                        <div class="slide-caption">
                            <span class="slide-number">Bulletin #<?php echo $i; ?></span>
                            <button class="slide-view-btn" onclick="event.stopPropagation(); openBulletinLightbox(<?php echo $i; ?>)">
                                <i class="fa-regular fa-eye"></i> View
                            </button>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>

            <button class="slider-arrow prev" id="prevArrow"><i class="fa-solid fa-chevron-left"></i></button>
            <button class="slider-arrow next" id="nextArrow"><i class="fa-solid fa-chevron-right"></i></button>
            <div class="slider-dots" id="sliderDots"></div>
        </div>
    </div>
</section>

<!-- ============================================================
     LIGHTBOX MODAL
     ============================================================ */ -->
<div id="vpHightboxOverlay" class="vp-lightbox-overlay" onclick="dismissVpModal(event)">
    <button class="vp-modal-nav prev" aria-label="Previous Image" onclick="event.stopPropagation(); navigateVpModal(-1)"><i class="fa-solid fa-chevron-left"></i></button>
    <button class="vp-modal-nav next" aria-label="Next Image" onclick="event.stopPropagation(); navigateVpModal(1)"><i class="fa-solid fa-chevron-right"></i></button>
    <div class="vp-lightbox-window" onclick="event.stopPropagation()">
        <button class="vp-modal-close-trigger" onclick="forceDismissVpModal()">&times;</button>
        <div class="vp-modal-image-container">
            <img id="vpModalTargetImg" src="" alt="Modal Image">
        </div>
        <div id="vpModalCaptionStrip" class="vp-modal-caption-bar">Caption</div>
    </div>
</div>

<script>
// Calendar data
var calendarMapData = <?php echo json_encode($months); ?>;
var assetFolderUrl = "<?php echo esc_url($image_folder); ?>";
var calendarYearStr = "<?php echo esc_html($currentYear); ?>";
var bulletinFolderUrl = "<?php echo esc_url($bulletin_folder); ?>";
var totalBulletinsCount = <?php echo (int)$bulletin_count; ?>;
var festalFolderUrl = "<?php echo esc_url($festal_folder); ?>";
var totalFestalCount = <?php echo (int)$festal_count; ?>;

var currentLightboxType = 'bulletin';
var currentLightboxIndex = 1;

// ----- Calendar Modal -----
function triggerModalByIndex(index) {
    currentLightboxType = 'calendar';
    currentLightboxIndex = index;
    updateVpModalContent();
    openModal();
}

// ----- Bulletin Modal -----
function openBulletinLightbox(index) {
    currentLightboxType = 'bulletin';
    currentLightboxIndex = index;
    updateVpModalContent();
    openModal();
}

// ----- Festal Greetings Modal -----
function openFestalLightbox(index) {
    currentLightboxType = 'festal';
    currentLightboxIndex = index;
    updateVpModalContent();
    openModal();
}

function updateVpModalContent() {
    var targetImg = document.getElementById('vpModalTargetImg');
    var captionStrip = document.getElementById('vpModalCaptionStrip');
    if (currentLightboxType === 'bulletin') {
        targetImg.src = bulletinFolderUrl + currentLightboxIndex + '.jpg';
        targetImg.alt = "Bulletin #" + currentLightboxIndex;
        captionStrip.textContent = "Bulletin #" + currentLightboxIndex + " of " + totalBulletinsCount;
    } else if (currentLightboxType === 'festal') {
        targetImg.src = festalFolderUrl + 'page' + currentLightboxIndex + '.jpg';
        targetImg.alt = "Festal Greetings Page #" + currentLightboxIndex;
        captionStrip.textContent = "Festal Greetings - Page " + currentLightboxIndex + " of " + totalFestalCount;
    } else if (currentLightboxType === 'calendar') {
        var record = calendarMapData[currentLightboxIndex];
        if (record) {
            targetImg.src = assetFolderUrl + record.file;
            targetImg.alt = record.name + " Calendar View";
            captionStrip.textContent = record.name + " " + calendarYearStr;
        }
    }
}

function navigateVpModal(direction) {
    if (currentLightboxType === 'bulletin') {
        currentLightboxIndex += direction;
        if (currentLightboxIndex < 1) currentLightboxIndex = totalBulletinsCount;
        if (currentLightboxIndex > totalBulletinsCount) currentLightboxIndex = 1;
        updateVpModalContent();
    } else if (currentLightboxType === 'festal') {
        currentLightboxIndex += direction;
        if (currentLightboxIndex < 1) currentLightboxIndex = totalFestalCount;
        if (currentLightboxIndex > totalFestalCount) currentLightboxIndex = 1;
        updateVpModalContent();
    } else if (currentLightboxType === 'calendar') {
        var validKeys = Object.keys(calendarMapData).map(Number);
        if (validKeys.length > 0) {
            var minK = Math.min.apply(null, validKeys);
            var maxK = Math.max.apply(null, validKeys);
            currentLightboxIndex += direction;
            if (currentLightboxIndex < minK) currentLightboxIndex = maxK;
            if (currentLightboxIndex > maxK) currentLightboxIndex = minK;
            updateVpModalContent();
        }
    }
}

function openModal() {
    var overlay = document.getElementById('vpHightboxOverlay');
    overlay.style.display = 'flex';
    setTimeout(function() {
        overlay.classList.add('active');
    }, 10);
    document.body.style.overflow = 'hidden';
}

function dismissVpModal(e) {
    if (e.target === document.getElementById('vpHightboxOverlay')) forceDismissVpModal();
}

function forceDismissVpModal() {
    var overlay = document.getElementById('vpHightboxOverlay');
    overlay.classList.remove('active');
    setTimeout(function() {
        overlay.style.display = 'none';
    }, 250);
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    var overlay = document.getElementById('vpHightboxOverlay');
    var isModalActive = overlay && overlay.classList.contains('active');
    if (isModalActive) {
        if (e.key === 'Escape') forceDismissVpModal();
        else if (e.key === 'ArrowLeft') navigateVpModal(-1);
        else if (e.key === 'ArrowRight') navigateVpModal(1);
    }
});

// ----- BULLETIN SLIDER (2 slides visible, responsive) -----
(function() {
    const track = document.getElementById('sliderTrack');
    const slides = track.querySelectorAll('.slider-slide');
    const totalSlides = slides.length;
    let currentIndex = 0;
    let intervalId = null;
    const delay = 4000;

    const dotsContainer = document.getElementById('sliderDots');
    const prevBtn = document.getElementById('prevArrow');
    const nextBtn = document.getElementById('nextArrow');

    function getVisibleCount() {
        return window.innerWidth <= 768 ? 1 : 2;
    }

    function rebuildDots() {
        const visible = getVisibleCount();
        const dotCount = Math.ceil(totalSlides / visible);
        dotsContainer.innerHTML = '';

        for (let i = 0; i < dotCount; i++) {
            const dot = document.createElement('span');
            dot.classList.add('dot');
            if (i === 0) dot.classList.add('active');
            dot.dataset.index = i;
            dot.addEventListener('click', function() {
                goToSlide(parseInt(this.dataset.index) * visible);
            });
            dotsContainer.appendChild(dot);
        }

        slides.forEach(slide => {
            slide.style.flex = '0 0 ' + (100 / visible) + '%';
        });

        const maxStart = Math.max(0, totalSlides - visible);
        if (currentIndex > maxStart) currentIndex = maxStart;
        goToSlide(currentIndex);
    }

    function goToSlide(index) {
        const visible = getVisibleCount();
        const maxStart = Math.max(0, totalSlides - visible);

        if (index < 0) index = maxStart;
        if (index > maxStart) index = 0;

        currentIndex = index;

        // FIXED TRACK TRANSLATION FORMULA:
        // Shifts track relative to viewport size width allocations instead of track overall size percentages
        const offset = (index * (100 / visible));
        track.style.transform = 'translateX(-' + offset + '%)';

        const dots = dotsContainer.querySelectorAll('.dot');
        const dotIndex = Math.floor(index / visible);
        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === dotIndex);
        });
    }

    function nextSlide() {
        const visible = getVisibleCount();
        goToSlide(currentIndex + visible);
    }

    function prevSlide() {
        const visible = getVisibleCount();
        goToSlide(currentIndex - visible);
    }

    function startAutoPlay() {
        if (intervalId) clearInterval(intervalId);
        intervalId = setInterval(nextSlide, delay);
    }

    function stopAutoPlay() {
        if (intervalId) {
            clearInterval(intervalId);
            intervalId = null;
        }
    }

    rebuildDots();
    window.addEventListener('resize', rebuildDots);

    nextBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        nextSlide();
        stopAutoPlay();
        startAutoPlay();
    });
    prevBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        prevSlide();
        stopAutoPlay();
        startAutoPlay();
    });

    const sliderWrapper = document.getElementById('bulletinSlider');
    sliderWrapper.addEventListener('mouseenter', stopAutoPlay);
    sliderWrapper.addEventListener('mouseleave', startAutoPlay);

    document.addEventListener('keydown', function(e) {
        var overlay = document.getElementById('vpHightboxOverlay');
        if (overlay && overlay.classList.contains('active')) return;

        if (e.key === 'ArrowLeft') {
            prevSlide();
            stopAutoPlay();
            startAutoPlay();
        } else if (e.key === 'ArrowRight') {
            nextSlide();
            stopAutoPlay();
            startAutoPlay();
        }
    });

    let touchStartX = 0,
        touchEndX = 0;
    sliderWrapper.addEventListener('touchstart', function(e) {
        touchStartX = e.changedTouches[0].screenX;
    }, {
        passive: true
    });
    sliderWrapper.addEventListener('touchend', function(e) {
        touchEndX = e.changedTouches[0].screenX;
        const diff = touchStartX - touchEndX;
        if (Math.abs(diff) > 50) {
            if (diff > 0) nextSlide();
            else prevSlide();
            stopAutoPlay();
            startAutoPlay();
        }
    }, {
        passive: true
    });

    startAutoPlay();
})();

// ----- FESTAL GREETINGS SLIDER (2 slides visible, responsive) -----
(function() {
    const track = document.getElementById('festalSliderTrack');
    if (!track) return;
    const slides = track.querySelectorAll('.slider-slide');
    const totalSlides = slides.length;
    let currentIndex = 0;
    let intervalId = null;
    const delay = 4500;

    const dotsContainer = document.getElementById('festalSliderDots');
    const prevBtn = document.getElementById('festalPrevArrow');
    const nextBtn = document.getElementById('festalNextArrow');
    const sliderWrapper = document.getElementById('festalSlider');

    function getVisibleCount() {
        return window.innerWidth <= 768 ? 1 : 2;
    }

    function rebuildDots() {
        const visible = getVisibleCount();
        const dotCount = Math.ceil(totalSlides / visible);
        if (dotsContainer) dotsContainer.innerHTML = '';

        for (let i = 0; i < dotCount; i++) {
            const dot = document.createElement('span');
            dot.classList.add('dot');
            if (i === 0) dot.classList.add('active');
            dot.dataset.index = i;
            dot.addEventListener('click', function() {
                goToSlide(parseInt(this.dataset.index) * visible);
            });
            if (dotsContainer) dotsContainer.appendChild(dot);
        }

        slides.forEach(slide => {
            slide.style.flex = '0 0 ' + (100 / visible) + '%';
        });

        const maxStart = Math.max(0, totalSlides - visible);
        if (currentIndex > maxStart) currentIndex = maxStart;
        goToSlide(currentIndex);
    }

    function goToSlide(index) {
        const visible = getVisibleCount();
        const maxStart = Math.max(0, totalSlides - visible);

        if (index < 0) index = maxStart;
        if (index > maxStart) index = 0;

        currentIndex = index;

        const offset = (index * (100 / visible));
        track.style.transform = 'translateX(-' + offset + '%)';

        if (dotsContainer) {
            const dots = dotsContainer.querySelectorAll('.dot');
            const dotIndex = Math.floor(index / visible);
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === dotIndex);
            });
        }
    }

    function nextSlide() {
        const visible = getVisibleCount();
        goToSlide(currentIndex + visible);
    }

    function prevSlide() {
        const visible = getVisibleCount();
        goToSlide(currentIndex - visible);
    }

    function startAutoPlay() {
        if (intervalId) clearInterval(intervalId);
        intervalId = setInterval(nextSlide, delay);
    }

    function stopAutoPlay() {
        if (intervalId) {
            clearInterval(intervalId);
            intervalId = null;
        }
    }

    rebuildDots();
    window.addEventListener('resize', rebuildDots);

    if (nextBtn) {
        nextBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            nextSlide();
            stopAutoPlay();
            startAutoPlay();
        });
    }
    if (prevBtn) {
        prevBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            prevSlide();
            stopAutoPlay();
            startAutoPlay();
        });
    }

    if (sliderWrapper) {
        sliderWrapper.addEventListener('mouseenter', stopAutoPlay);
        sliderWrapper.addEventListener('mouseleave', startAutoPlay);

        let touchStartX = 0,
            touchEndX = 0;
        sliderWrapper.addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
        }, {
            passive: true
        });
        sliderWrapper.addEventListener('touchend', function(e) {
            touchEndX = e.changedTouches[0].screenX;
            const diff = touchStartX - touchEndX;
            if (Math.abs(diff) > 50) {
                if (diff > 0) nextSlide();
                else prevSlide();
                stopAutoPlay();
                startAutoPlay();
            }
        }, {
            passive: true
        });
    }

    startAutoPlay();
})();
</script>
