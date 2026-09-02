<?php
/**
 * Template Name: History Page (Clean)
 * Description: Minimal, content‑focused page showing the Passionist history in India.
 */
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<style>
/* ============================================================
   ROOT VARIABLES
   ============================================================ */
:root {
    --vp-brown-deep: #2c1810;
    --vp-brown-medium: #4a2c1e;
    --vp-gold: #855503;
    --vp-gold-light: #e8d5a8;
    --vp-gold-gradient: #c9a45c;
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

.history-body-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
    overflow: clip;
}

.history-body-wrapper h1,
.history-body-wrapper h2,
.history-body-wrapper h3,
.history-body-wrapper h4,
.history-body-wrapper h5 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
   HERO BANNER – Full Cross Design
   ============================================================ */
.history-hero {
    background:
    url('../../assets/media/backgrounds/pic.png');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    padding: 140px 0 120px;
    position: relative;
    overflow: hidden;
    text-align: center;
}

/* Dark overlay for readability */
.history-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(44, 24, 16, 0.35);
    z-index: 0;
}

/* Animated gold cross (bottom centre) */
.history-hero::after {
    content: '✠';
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    color: rgba(201, 164, 92, 0.12);
    font-size: 40px;
    z-index: 0;
    animation: heroPulse 5s ease-in-out infinite;
}

@keyframes heroPulse {

    0%,
    100% {
        opacity: 0.3;
        transform: translateX(-50%) scale(1);
    }

    50% {
        opacity: 0.7;
        transform: translateX(-50%) scale(1.05);
    }
}

/* Decorative corner crosses */
.history-hero .corner-deco {
    position: absolute;
    color: rgba(201, 164, 92, 0.06);
    font-size: 140px;
    font-family: serif;
    z-index: 0;
    pointer-events: none;
}

.history-hero .corner-deco.tl {
    top: -30px;
    left: -30px;
    transform: rotate(-20deg);
}

.history-hero .corner-deco.br {
    bottom: -30px;
    right: -30px;
    transform: rotate(20deg);
}

/* Container & content */
.history-hero .container {
    position: relative;
    z-index: 1;
    max-width: 800px;
    margin: 0 auto;
}

.history-hero h1 {
    color: var(--vp-white);
    font-weight: 900;
    font-size: 56px;
    letter-spacing: 2px;
    text-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);
    margin-bottom: 8px;
}

.history-hero h1 .gold-text {
    background: var(--vp-gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.history-hero .subtitle {
    color: var(--vp-gold-light);
    font-size: 20px;
    font-weight: 300;
    letter-spacing: 6px;
    text-transform: uppercase;
    text-shadow: 0 2px 20px rgba(0, 0, 0, 0.2);
    margin-top: 4px;
}

.history-hero .hero-quote {
    color: rgba(255, 255, 255, 0.85);
    font-size: 19px;
    font-style: italic;
    max-width: 700px;
    margin: 30px auto 0;
    line-height: 1.8;
    font-weight: 300;
    border-left: 3px solid var(--vp-gold);
    padding-left: 24px;
    text-align: left;
}

.history-hero .hero-quote i {
    color: var(--vp-gold);
    margin-right: 8px;
}

.history-hero .hero-quote .attribution {
    display: block;
    font-size: 14px;
    font-style: normal;
    font-weight: 500;
    color: var(--vp-gold-light);
    margin-top: 6px;
    letter-spacing: 1px;
}

/* ============================================================
   SECTION HEADER (shared)
   ============================================================ */
.section-header {
    text-align: center;
    margin-bottom: 56px;
}

.section-header .eyebrow {
    font-size: 13px;
    letter-spacing: 5px;
    font-weight: 700;
    color: #c9a84c;
    text-transform: uppercase;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-bottom: 12px;
}

.section-header .eyebrow .line {
    width: 40px;
    height: 1px;
    background: #c9a84c;
;
}

.section-header .eyebrow .cross {
    font-size: 18px;
    color: #c9a84c;
}

.section-header h2 {
    font-size: 42px;
    color: var(--vp-brown-deep);
    font-weight: 800;
    margin-bottom: 16px;
    letter-spacing: -0.5px;
}

.section-header .sub {
    font-size: 16px;
    color: var(--vp-gray-text);
    font-weight: 300;
    max-width: 600px;
    margin: 0 auto 20px;
    line-height: 1.7;
}

.section-header .divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin: 20px auto 20px;
}

.section-header .divider .bar {
    width: 60px;
    height: 1px;
    background: #c9a84c;
    border-radius: 2px;
}

.section-header .divider .dot {
    width: 6px;
    height: 6px;
    background: #c9a84c;
    transform: rotate(45deg) !important;
}

/* ============================================================
   OUR STORY SECTION
   ============================================================ */
.our-story {
    padding: 40px 0 40px;
    background: var(--vp-white);
}

.story-content {
    display: flex;
    gap: 60px;
    align-items: flex-start;
}

.story-content .story-image {
    flex: 0 0 380px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: rgba(0, 0, 0, 0.25) 0px 14px 28px, rgba(0, 0, 0, 0.22) 0px 10px 10px;
    position: relative;
}

.story-content .story-image img {
    width: 100%;
    height: auto;
    display: block;
    transition: transform 0.6s ease;
}

.story-content .story-image:hover img {
    transform: scale(1.02);
}

.story-content .story-image .image-caption {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;

    padding: 30px 20px 16px;
    color: var(--vp-white);
    font-size: 14px;
    font-weight: 300;
    letter-spacing: 1px;
}

.story-content .story-text {
    flex: 1;
}

.story-content .story-text .story-intro {
    font-size: 18px;
    font-weight: 500;
    color: var(--vp-brown-deep);
    line-height: 1.8;
    margin-bottom: 20px;
    border-left: 4px solid var(--vp-gold);
    padding-left: 20px;
    text-align: justify;
}

.story-content .story-text p {
    font-size: 15px;
    line-height: 1.8;
    color: var(--vp-gray-text);
    margin-bottom: 18px;
   text-align: justify;
}

.story-content .story-text .story-highlights {
    display: flex;
    gap: 20px;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid rgba(201, 164, 92, 0.15);
}

.story-content .story-text .story-highlights .highlight-item {
    flex: 1;
    text-align: center;
    background: var(--vp-cream-bg);
    border: 1px solid rgba(201, 164, 92, 0.3);
    padding: 20px 10px;
    border-radius: 16px;
}

.story-content .story-text .story-highlights .highlight-item .num {
    font-family: 'Playfair Display', serif;
    font-size: 32px;
    font-weight: 700;
    color: var(--vp-gold);
    display: block;
}

.story-content .story-text .story-highlights .highlight-item .label {
    font-size: 14px;
    font-family: 'Playfair Display', serif;
    color: var(--vp-gray-text);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding-top: 10px;
}

/* ============================================================
   TIMELINE SECTION
   ============================================================ */
.history-timeline {
    background: var(--vp-cream-bg);
    padding: 40px 0;
    position: relative;
}

.timeline-vertical {
    position: relative;
    max-width: 800px;
    margin: 40px auto 0;
    padding-left: 40px;
}

.timeline-vertical::before {
    content: '';
    position: absolute;
    left: 12px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: var(--vp-gold-gradient);
    opacity: 0.4;
}

.timeline-vertical .timeline-item {
    position: relative;
    margin-bottom: 40px;
    padding-left: 40px;
    transition: var(--transition-smooth);
}

.timeline-vertical .timeline-item::before {
    content: '';
    position: absolute;
    left: -30px;
    top: 8px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: var(--vp-gold-gradient);
    border: 3px solid var(--vp-white);
    box-shadow: 0 4px 15px rgba(201, 164, 92, 0.3);
    z-index: 1;
}

.timeline-vertical .timeline-item:hover {
    transform: translateX(6px);
}

.timeline-vertical .timeline-item .year {
    font-family: 'Playfair Display', serif;
    font-size: 28px;
    font-weight: 800;
    color: var(--vp-gold);
    margin-bottom: 6px;
}

.timeline-vertical .timeline-item .title {
    font-size: 20px;
    font-weight: 600;
    color: var(--vp-brown-deep);
    margin-bottom: 6px;
    font-family: 'Playfair Display', serif;
}

.timeline-vertical .timeline-item .desc {
    font-size: 15px;
    color: var(--vp-gray-text);
    line-height: 1.7;
    max-width: 600px;
    text-align: justify;
}

.timeline-vertical .timeline-item .icon {
    position: absolute;
    left: -72px;
    top: 4px;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: var(--vp-white);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--vp-gold);
    font-size: 18px;
    box-shadow: var(--shadow-soft);
    border: 2px solid var(--vp-gold);
}

/* ============================================================
   LEGACY QUOTE SECTION
   ============================================================ */
.history-legacy-quote {
    /* Background changed to gold gradient */
    background: linear-gradient(135deg, #c1a97a 0%, #c1a97a 50%, #c1a97a 100%);
    padding: 80px 0;
    /* Primary text changed to black */
    color: white;
    position: relative;
    overflow: hidden;
}

.history-legacy-quote::before {
    content: '❝';
    position: absolute;
    top: -20px;
    left: 40px;
    font-size: 160px;
    /* Darkened watermark icon opacity for visibility against gold background */
    color: rgba(0, 0, 0, 0.05);
    font-family: serif;
}

.history-legacy-quote .quote-content {
    max-width: 800px;
    margin: 0 auto;
    text-align: center;
    position: relative;
    z-index: 1;
}

.history-legacy-quote .quote-content .quote-label {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 4px;
    text-transform: uppercase;
    color: var(--vp-brown-deep);
    margin-bottom: 20px;
}

.history-legacy-quote .quote-content .quote-label .line {
    width: 32px;
    height: 1px;
    background: var(--vp-brown-deep);
}

.history-legacy-quote .quote-content .quote-label .cross {
    font-size: 16px;
    color: var(--vp-brown-deep);
}

.history-legacy-quote .quote-content .quote-text {
    font-size: 24px;
    font-weight: 400;
    /* Bumped up slightly for crisp reading on color */
    line-height: 1.8;
    /* font-style: italic; */
    color: #2c1810;
    margin-bottom: 16px;
    margin-top: 16px;
   
}

.history-legacy-quote .quote-content .quote-source {
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 2px;
    color: #2c1810;
}

.history-legacy-quote .quote-content .quote-source span {
    display: inline-block;
    width: 30px;
    height: 1px;
    background: #2c1810;
    margin: 0 12px;
    vertical-align: middle;
}

/* Legacy Quote Slider Layout & Controls */
.quote-slider-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    max-width: 960px;
    margin: 0 auto;
    padding: 0 50px;
}

.history-legacy-quote .quote-content {
    max-width: 800px;
    width: 100%;
    margin: 0 auto;
    text-align: center;
    position: relative;
    z-index: 1;
    overflow: hidden;
}

.quote-slider-container {
    width: 100%;
    overflow: hidden;
    position: relative;
}

.quote-slider-track {
    display: flex;
    width: 100%;
    transition: transform 0.6s cubic-bezier(0.25, 1, 0.5, 1);
    will-change: transform;
}

.quote-slide {
    flex: 0 0 100%;
    width: 100%;
    min-width: 100%;
    box-sizing: border-box;
    padding: 0 10px;
}

.quote-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(44, 24, 16, 0.08);
    color: #2c1810;
    border: 1px solid rgba(44, 24, 16, 0.25);
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 5;
}

.quote-nav:hover {
    background: #2c1810;
    color: #c1a97a;
    border-color: #2c1810;
    transform: translateY(-50%) scale(1.1);
    box-shadow: 0 4px 15px rgba(44, 24, 16, 0.2);
}

.quote-nav.prev-btn {
    left: 0;
}

.quote-nav.next-btn {
    right: 0;
}

.quote-dots {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    margin-top: 25px;
    position: relative;
    z-index: 5;
}

.quote-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(44, 24, 16, 0.25);
    border: none;
    cursor: pointer;
    padding: 0;
    transition: all 0.3s ease;
}

.quote-dot:hover {
    background: rgba(44, 24, 16, 0.5);
}

.quote-dot.active {
    background: #2c1810;
    width: 32px;
    border-radius: 12px;
}

@media (max-width: 768px) {
    .quote-slider-wrapper {
        padding: 0 35px;
    }
    .quote-nav {
        width: 36px;
        height: 36px;
        font-size: 14px;
    }
    .quote-nav.prev-btn {
        left: -5px;
    }
    .quote-nav.next-btn {
        right: -5px;
    }
}

.eyebrow{
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    letter-spacing: 4px;
    font-weight: 700;
    color: #855503;
    text-transform: uppercase;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

/* ============================================================
   RESPONSIVE
   ============================================================ */
@media (max-width: 991px) {
    .history-hero h1 {
        font-size: 42px;
    }

    .history-hero .subtitle {
        font-size: 17px;
        letter-spacing: 4px;
    }

    .story-content {
        flex-direction: column;
        gap: 40px;
    }

    .story-content .story-image {
        flex: 0 0 auto;
        max-width: 500px;
        margin: 0 auto;
    }

    .section-header h2 {
        font-size: 34px;
    }

    .timeline-vertical {
        padding-left: 30px;
    }

    .timeline-vertical .timeline-item .icon {
        left: -60px;
        width: 38px;
        height: 38px;
        font-size: 15px;
    }

    .timeline-vertical .timeline-item {
        padding-left: 30px;
    }

    .timeline-vertical .timeline-item::before {
        left: -22px;
        width: 14px;
        height: 14px;
    }
}

@media (max-width: 768px) {
    .history-hero {
        padding: 100px 0 80px;
    }

    .history-hero h1 {
        font-size: 32px;
    }

    .history-hero .subtitle {
        font-size: 14px;
        letter-spacing: 3px;
    }

    .history-hero .hero-quote {
        font-size: 17px;
        padding-left: 16px;
    }

    .story-content .story-text .story-intro {
        font-size: 16px;
    }

    .story-content .story-text .story-highlights {
        flex-direction: column;
        gap: 12px;
    }

    .history-legacy-quote .quote-content .quote-text {
        font-size: 20px;
    }
}

@media (max-width: 480px) {
    .history-hero h1 {
        font-size: 26px;
    }

    .history-hero .subtitle {
        font-size: 12px;
        letter-spacing: 2px;
    }

    .history-hero .hero-quote {
        font-size: 15px;
    }

    .section-header h2 {
        font-size: 26px;
    }

    .timeline-vertical .timeline-item .icon {
        display: none;
    }

    .timeline-vertical {
        padding-left: 20px;
    }

    .timeline-vertical .timeline-item {
        padding-left: 20px;
    }

    .timeline-vertical .timeline-item::before {
        left: -14px;
        width: 12px;
        height: 12px;
    }

    .history-legacy-quote .quote-content .quote-text {
        font-size: 17px;
    }
}
</style>

<!-- ============================================================
   HERO BANNER – Full Cross Design
   ============================================================ -->
<div class="history-body-wrapper">

    <section class="title-banner" data-aos="fade-down">
        <div class="container-fluid">
            <h1 class="white fw-700 text-center">History</h1>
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
    OUR STORY SECTION - Full Narrative
    ============================================================ -->
    <section class="our-story">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Our Story
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Passionist History in India</h2>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
                <p class="sub">From a dream in 1849 to a vibrant reality across India.</p>
            </div>

            <div class="story-content">
                <div class="story-image" data-aos="fade-right">
                    <img src="../../assets/images/about_us/history.png" alt="Passionist History in India">
                    <!-- <div class="image-caption">The early days of our mission in India</div> -->
                </div>
                <div class="story-text" data-aos="fade-left">
                    <div class="story-intro">
                        The dream of establishing the Passionist Congregation in India dates back to 1849, when an
                        invitation was first made to begin a foundation in Bengal and Shimla. Due to a lack of
                        personnel, the proposal could not be accepted at that time.
                    </div>
                    <p>
                        More than a century later, the dream became a reality. Encouraged by the success of Passionist
                        foundations in Asia and inspired by missionary initiatives, the General Council decided to
                        establish a Passionist presence in India. In 1980, plans were finalized to open the first
                        community in the Diocese of Cochin, Kerala, with the mission of preaching, promoting prayer, and
                        fostering vocations.
                    </p>
                    <p>
                        In March 1981, <strong>Fr. Walter Kaelin, C.P.</strong>, and <strong>Fr. Philip Smith,
                            C.P.</strong>, arrived in Cochin and began their ministry. A property donated by Bishop
                        Joseph Kureethara became the home of the first Passionist community, Ashram J.X.P., which was
                        blessed on <strong>27 May 1981</strong>.
                    </p>
                    <p>
                        The growth of vocations was remarkable. The first group of candidates began formation in 1982,
                        and the first novices received the Passionist habit in 1985. Despite challenges with visas and
                        residency permits, formation continued, with students pursuing studies in Tanzania and Kenya
                        before eventually returning to India.
                    </p>
                    <div class="story-highlights">
                        <div class="highlight-item">
                            <span class="num">1849</span>
                            <span class="label">First Invitation</span>
                        </div>
                        <div class="highlight-item">
                            <span class="num">1981</span>
                            <span class="label">First Community</span>
                        </div>
                        <div class="highlight-item">
                            <span class="num">7</span>
                            <span class="label">Communities</span>
                        </div>
                        <div class="highlight-item">
                            <span class="num">40+</span>
                            <span class="label">Years of Mission</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
    TIMELINE SECTION - Key Moments
    ============================================================ -->
    <section class="history-timeline">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Timeline
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Key Moments in Our History</h2>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
                
                <p class="sub">Significant milestones that have shaped our identity and mission in India.</p>
                
            </div>

            <div class="timeline-vertical">
                <div class="timeline-item" data-aos="fade-up">
                    <div class="icon"><i class="fa-solid fa-envelope"></i></div>
                    <div class="year">1849</div>
                    <div class="title">First Invitation to India</div>
                    <div class="desc">An invitation was made to establish the Passionist Congregation in Bengal and
                        Shimla, but could not be accepted due to a lack of personnel.</div>
                </div>
                <div class="timeline-item" data-aos="fade-up">
                    <div class="icon"><i class="fa-solid fa-calendar-check"></i></div>
                    <div class="year">1980</div>
                    <div class="title">Plans Finalized</div>
                    <div class="desc">The General Council decided to establish a Passionist presence in India, with
                        plans finalized for the first community in the Diocese of Cochin, Kerala.</div>
                </div>
                <div class="timeline-item" data-aos="fade-up">
                    <div class="icon"><i class="fa-solid fa-ship"></i></div>
                    <div class="year">March 1981</div>
                    <div class="title">First Missionaries Arrive</div>
                    <div class="desc">Fr. Walter Kaelin, C.P., and Fr. Philip Smith, C.P., arrived in Cochin and began
                        their ministry in India.</div>
                </div>
                <div class="timeline-item" data-aos="fade-up">
                    <div class="icon"><i class="fa-solid fa-church"></i></div>
                    <div class="year">27 May 1981</div>
                    <div class="title">Ashram J.X.P. Blessed</div>
                    <div class="desc">A property donated by Bishop Joseph Kureethara became the home of the first
                        Passionist community, Ashram J.X.P., which was blessed on this day.</div>
                </div>
                <div class="timeline-item" data-aos="fade-up">
                    <div class="icon"><i class="fa-solid fa-user-graduate"></i></div>
                    <div class="year">1982</div>
                    <div class="title">First Candidates</div>
                    <div class="desc">The first group of candidates began formation for the Passionist Congregation in
                        India.</div>
                </div>
                <div class="timeline-item" data-aos="fade-up">
                    <div class="icon"><i class="fa-solid fa-cross"></i></div>
                    <div class="year">1985</div>
                    <div class="title">First Novices Receive Habit</div>
                    <div class="desc">The first novices received the Passionist habit, marking a significant step in the
                        growth of the Congregation in India.</div>
                </div>
                <div class="timeline-item" data-aos="fade-up">
                    <div class="icon"><i class="fa-solid fa-handshake"></i></div>
                    <div class="year">1986</div>
                    <div class="title">First Passionist Vows</div>
                    <div class="desc">The first Indian candidates professed their Passionist vows, committing their
                        lives to the Congregation.</div>
                </div>
                <div class="timeline-item" data-aos="fade-up">
                    <div class="icon"><i class="fa-solid fa-crown"></i></div>
                    <div class="year">1989</div>
                    <div class="title">First Perpetual Vows</div>
                    <div class="desc">The first Indian Passionist professed perpetual vows, a milestone of lasting
                        commitment.</div>
                </div>
                <div class="timeline-item" data-aos="fade-up">
                    <div class="icon"><i class="fa-solid fa-award"></i></div>
                    <div class="year">1991</div>
                    <div class="title">First Indian Priest Ordained</div>
                    <div class="desc">The first Indian Passionist priest was ordained, bringing indigenous leadership to
                        the Congregation.</div>
                </div>
                <div class="timeline-item" data-aos="fade-up">
                    <div class="icon"><i class="fa-solid fa-flag"></i></div>
                    <div class="year">1992</div>
                    <div class="title">Vicariate Established</div>
                    <div class="desc">The Vicariate of St. Thomas the Apostle was entrusted to the CRUC Province of the
                        USA, strengthening the Indian mission.</div>
                </div>
                <div class="timeline-item" data-aos="fade-up">
                    <div class="icon"><i class="fa-solid fa-building"></i></div>
                    <div class="year">1993</div>
                    <div class="title">Jyothir Bhavan Established</div>
                    <div class="desc">Passionist Jyothir Bhavan was established in Bangalore, strengthening formation
                        and presence in India.</div>
                </div>
                <div class="timeline-item" data-aos="fade-up">
                    <div class="icon"><i class="fa-solid fa-star"></i></div>
                    <div class="year">Present</div>
                    <div class="title">Living the Legacy</div>
                    <div class="desc">Today, the Passionist Congregation in India stands as the fulfillment of a
                        long-held dream, committed to proclaiming the Passion of Jesus Christ.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
    LEGACY QUOTE SECTION (SLIDER)
    ============================================================ -->
    <section class="history-legacy-quote" data-aos="zoom-in">
        <div class="container">
            <div class="quote-slider-wrapper">
                <button class="quote-nav prev-btn" id="legacyQuotePrev" aria-label="Previous quote">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <div class="quote-content">
                    <div class="eyebrow">
                        <span class="line"></span>
                        <span class="cross">†</span>
                        A Vision That Endures
                        <span class="cross">†</span>
                        <span class="line"></span>
                    </div>
                    <div class="quote-slider-container">
                        <div class="quote-slider-track" id="legacyQuoteTrack">
                            <div class="quote-slide">
                                <div class="quote-text" id="legacyQuote">
                                    "We must never lose the vision of preaching the Passion in word and deed. Christ's Passion is the greatest expression of Divine Love."
                                </div>
                                <div class="quote-source">
                                    <span></span> Fr. Walter Kaelin, C.P. <span></span>
                                </div>
                            </div>
                            <div class="quote-slide">
                                <div class="quote-text">
                                    "The dream of establishing the Passionist Congregation in India has become a beautiful reality. We are witnesses to God's faithfulness."
                                </div>
                                <div class="quote-source">
                                    <span></span> Passionist Tradition <span></span>
                                </div>
                            </div>
                            <div class="quote-slide">
                                <div class="quote-text">
                                    "May the Passion of Jesus Christ be always in our hearts and on our lips, as we proclaim His love to the people of India."
                                </div>
                                <div class="quote-source">
                                    <span></span> St. Paul of the Cross <span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="quote-nav next-btn" id="legacyQuoteNext" aria-label="Next quote">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
            <div class="quote-dots" id="legacyQuoteDots"></div>
        </div>
    </section>

</div>

<!-- ============================================================
   JAVASCRIPT - LEGACY QUOTE SLIDER
   ============================================================ -->
<script>
let currentLegacyQuote = 0;
let legacyQuoteTimer = null;

const legacyQuoteTrack = document.getElementById('legacyQuoteTrack');
const legacyQuoteSlides = document.querySelectorAll('.history-legacy-quote .quote-slide');
const legacyQuoteDotsEl = document.getElementById('legacyQuoteDots');
const legacyQuotePrevBtn = document.getElementById('legacyQuotePrev');
const legacyQuoteNextBtn = document.getElementById('legacyQuoteNext');
const legacyQuoteSection = document.querySelector('.history-legacy-quote');
const totalSlides = legacyQuoteSlides.length;

// Create navigation dots dynamically
if (legacyQuoteDotsEl && totalSlides > 0) {
    legacyQuoteDotsEl.innerHTML = '';
    for (let idx = 0; idx < totalSlides; idx++) {
        const dot = document.createElement('button');
        dot.className = 'quote-dot' + (idx === 0 ? ' active' : '');
        dot.setAttribute('aria-label', `Go to slide ${idx + 1}`);
        dot.addEventListener('click', () => {
            goToLegacyQuote(idx);
            resetLegacyTimer();
        });
        legacyQuoteDotsEl.appendChild(dot);
    }
}

function updateDots(index) {
    if (!legacyQuoteDotsEl) return;
    const dots = legacyQuoteDotsEl.querySelectorAll('.quote-dot');
    dots.forEach((dot, idx) => {
        if (idx === index) {
            dot.classList.add('active');
        } else {
            dot.classList.remove('active');
        }
    });
}

function goToLegacyQuote(index) {
    if (totalSlides === 0) return;
    currentLegacyQuote = (index + totalSlides) % totalSlides;
    
    if (legacyQuoteTrack) {
        legacyQuoteTrack.style.transform = `translateX(-${currentLegacyQuote * 100}%)`;
    }
    
    updateDots(currentLegacyQuote);
}

function startLegacyTimer() {
    stopLegacyTimer();
    legacyQuoteTimer = setInterval(function() {
        goToLegacyQuote(currentLegacyQuote + 1);
    }, 6000);
}

function stopLegacyTimer() {
    if (legacyQuoteTimer) {
        clearInterval(legacyQuoteTimer);
        legacyQuoteTimer = null;
    }
}

function resetLegacyTimer() {
    stopLegacyTimer();
    startLegacyTimer();
}

if (legacyQuotePrevBtn) {
    legacyQuotePrevBtn.addEventListener('click', () => {
        goToLegacyQuote(currentLegacyQuote - 1);
        resetLegacyTimer();
    });
}

if (legacyQuoteNextBtn) {
    legacyQuoteNextBtn.addEventListener('click', () => {
        goToLegacyQuote(currentLegacyQuote + 1);
        resetLegacyTimer();
    });
}

// Pause autoplay on hover
if (legacyQuoteSection) {
    legacyQuoteSection.addEventListener('mouseenter', stopLegacyTimer);
    legacyQuoteSection.addEventListener('mouseleave', startLegacyTimer);
}

// Touch swipe support for mobile
let touchStartX = 0;
let touchEndX = 0;

if (legacyQuoteSection) {
    legacyQuoteSection.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    legacyQuoteSection.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        if (touchStartX - touchEndX > 40) {
            goToLegacyQuote(currentLegacyQuote + 1);
            resetLegacyTimer();
        } else if (touchEndX - touchStartX > 40) {
            goToLegacyQuote(currentLegacyQuote - 1);
            resetLegacyTimer();
        }
    }, { passive: true });
}

// Initialize slider autoplay
startLegacyTimer();
</script>