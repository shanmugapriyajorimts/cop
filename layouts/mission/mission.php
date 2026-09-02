<?php
/**
 * Template Name: Mission Page
 * Description: High-end, beautifully styled layout showcasing Passionist mission fields, communities, and impact metrics across India.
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
    ROOT VARIABLES & DESIGN LANGUAGE
   ============================================================ */
:root {
    --vp-brown-deep: #2c1810;
    --vp-brown-medium: #4a2c1e;
    --vp-gold: #c9a45c;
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

.mission-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
}

.mission-wrapper h1,
.mission-wrapper h2,
.mission-wrapper h3,
.mission-wrapper h4 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
    TITLE / HERO BANNER (Styled from Title Banner Layout)
   ============================================================ */
.title-banner {
    /* background: var(--vp-brown-deep); */
    padding: 80px 0;
    text-align: center;
    /* border-top: 3px solid var(--vp-gold);
    border-bottom: 3px solid var(--vp-gold); */
    position: relative;
}

.title-banner .container-fluid {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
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

.title-banner .hero-actions {
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
}

.title-banner .btn-primary,
.title-banner .btn-secondary {
    padding: 12px 30px;
    border-radius: 30px;
    font-size: 15px;
    font-weight: 500;
    text-decoration: none;
    transition: var(--transition-smooth);
}

.title-banner .btn-primary {
    background: var(--vp-gold-gradient);
    color: var(--vp-brown-deep);
    font-weight: 600;
}

.title-banner .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(201, 164, 92, 0.3);
}

.title-banner .btn-secondary {
    border: 1px solid var(--vp-gold-light);
    color: var(--vp-gold-light);
}

.title-banner .btn-secondary:hover {
    background: rgba(232, 213, 168, 0.1);
    color: var(--vp-white);
}

/* ============================================================
    SHARED SECTION HEADER 
   ============================================================ */
.section-header {
    text-align: center;
    margin-bottom: 50px;
}

.section-header .eyebrow {
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    letter-spacing: 4px;
    font-weight: 600;
    color: #c9a84c;
    text-transform: uppercase;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    margin-bottom: 14px;
    max-width: 100%;
    flex-wrap: nowrap;
}

.section-header .eyebrow .line {
    width: 90px;
    height: 1px;
    background: #c9a84c;
    flex-shrink: 0;
}

.section-header .eyebrow .cross {
    font-size: 15px;
    color: #c9a84c;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    flex-shrink: 0;
}

.section-header .eyebrow .eyebrow-text {
    color: #c9a84c;
    white-space: nowrap;
}

.section-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: 44px;
    color: #2c1810;
    font-weight: 700;
    margin-bottom: 12px;
    letter-spacing: -0.5px;
    line-height: 1.25;
}

.section-header .sub {
    font-size: 16px;
    color: var(--vp-gray-text);
    font-weight: 400;
    max-width: 750px;
    margin: 20px auto 16px;
    line-height: 1.7;
    font-family: 'Poppins', sans-serif;
}

.section-header .divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 16px;
}

.section-header .divider .bar {
    width: 60px;
    height: 1.5px;
    background: #c9a84c;
    border-radius: 1px;
}

.section-header .divider .dot {
    width: 6px;
    height: 6px;
    background: #c9a84c;
    transform: rotate(45deg) !important;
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
    MISSION FIELDS SECTION
   ============================================================ */
.fields-section {
    padding: 80px 0;
    background: var(--vp-white);
}

.fields-section .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.fields-grid-layout {
    display: flex;
    flex-direction: column;
    gap: 35px;
    align-items: stretch;
}

.fields-intro-sticky {
    position: static;
    max-width: 850px;
}

.fields-intro-sticky h2 {
    font-size: 36px;
    color: var(--vp-brown-deep);
    font-weight: 700;
    margin-bottom: 16px;
    line-height: 1.2;
    border-left: 4px solid var(--vp-gold);
    padding-left: 16px;
}

.fields-intro-sticky p {
    font-size: 16px;
    line-height: 1.8;
    color: var(--vp-gray-text);
    text-align: left;
    font-family: 'Poppins', sans-serif;
}

.fields-cards-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
}

.field-item-card {
    background: var(--vp-cream-bg);
    padding: 35px 30px;
    border-radius: 16px;
    border-top: 4px solid var(--vp-gold);
    box-shadow: var(--shadow-soft);
    transition: var(--transition-smooth);
}

.field-item-card:hover {
    transform: translateY(-5px);
    background: var(--vp-white);
    box-shadow: var(--shadow-hover);
}

.field-item-card .icon-box {
    font-size: 28px;
    color: var(--vp-gold);
    margin-bottom: 18px;
}

.field-item-card p {
    font-size: 15px;
    line-height: 1.8;
    color: var(--vp-brown-medium);
    text-align: justify;
    hyphens: auto;
    -webkit-hyphens: auto;
    font-family: 'Poppins', sans-serif;
}

/* ============================================================
    COMMUNITIES SECTION (Grid Layout Architecture)
   ============================================================ */
.communities-section {
    padding: 40px 0;
    background: var(--vp-cream-bg);
}

.communities-section .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.communities-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

.community-card:last-child {
    grid-column: 2;
}

.community-card {
    background: var(--vp-white);
    padding: 35px 30px;
    border-radius: 16px;
    box-shadow: var(--shadow-soft);
    position: relative;
    overflow: hidden;
    transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.4s ease, border-color 0.4s ease;
    border: 1px solid rgba(201, 164, 92, 0.15);
    display: flex;
    flex-direction: column;
}

.community-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 0%;
    height: 4px;
    background: #c9a84c;
    transition: width 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    z-index: 5;
}

.community-card:hover::before {
    width: 100%;
}

.community-card:hover {
    transform: translateY(-8px) scale(1.015);
    box-shadow: 0 25px 55px rgba(44, 24, 16, 0.18), 0 0 20px rgba(201, 164, 92, 0.12);
    border-color: rgba(201, 164, 92, 0.4);
}

.community-card .card-number {
    position: absolute;
    top: 20px;
    right: 25px;
    font-family: 'Playfair Display', serif;
    font-size: 38px;
    font-weight: 900;
    color: rgba(201, 164, 92, 0.4);
    line-height: 1;
    transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), color 0.3s ease;
}

.community-card:hover .card-number {
    color: var(--vp-gold);
    transform: scale(1.2) rotate(-5deg);
}

.community-card h3 {
    font-size: 20px;
    color: var(--vp-brown-deep);
    margin-bottom: 14px;
    font-weight: 700;
    padding-right: 40px;
    line-height: 1.4;
    border-left: 4px solid var(--vp-gold);
    padding-left: 12px;
    transition: color 0.3s ease, border-left-color 0.3s ease;
}

.community-card:hover h3 {
    color: #855503;
    border-left-color: var(--vp-brown-deep);
}

.community-card p {
    font-size: 14px;
    line-height: 1.8;
    color: var(--vp-gray-text);
    text-align: justify;
    hyphens: auto;
    -webkit-hyphens: auto;
    font-family: 'Poppins', sans-serif;
    transition: color 0.3s ease;
}

.community-card:hover p {
    color: var(--vp-brown-medium);
}

/* ============================================================
    MISSION IMPACT SECTION (Gold Background, Black Text)
   ============================================================ */
.impact-section {
    padding: 50px 20px;
}

.impact-section .container {
    max-width: 1100px;
    margin: 0 auto;
    padding: 45px 40px;
    background: var(--vp-cream-bg);
    border: 2px solid #ffff;
    border-radius: 16px;
    background: #c1a97a;
}

.impact-section .section-header h2 {
    font-family: 'Playfair Display', serif;
    font-weight: 700;
    font-size: 28px;
    color: #ffff;
    letter-spacing: 1px;
}

.impact-section .section-header .sub {
    font-family: 'Poppins', sans-serif;
    font-weight: 300;
    color: #ffff;
}

.impact-section .section-header .divider .bar {
    background: #b88626;
}

.impact-section .section-header .divider .dot {
    background: #b88626;
}

.metrics-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    text-align: center;
    margin-top: 15px;
}

.metric-counter {
    background: #ffffff;
    border-radius: 12px;
    padding: 16px 8px;
    border-top: 3px solid #b88626;
}

.metric-counter h3 {
    font-family: 'Playfair Display', serif;
    font-weight: 700;
    font-size: 32px;
    color: #b88626;
    line-height: 1;
    margin-bottom: 8px;
}

.metric-counter p {
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 600;
    color: var(--vp-brown-deep);
    letter-spacing: 1px;
    text-transform: uppercase;
    margin: 0;
}

/* ============================================================
    JOIN US / FOOTER CALLOUT
   ============================================================ */
.join-section {
    padding: 90px 0;
    background: var(--vp-cream-bg);
    position: relative;
    text-align: center;
}

.join-section .container {
    max-width: 800px;
    margin: 0 auto;
    padding: 0 20px;
}

.join-content h2 {
    font-size: 40px;
    font-weight: 700;
    color: var(--vp-brown-deep);
    margin-bottom: 20px;
}

.join-content p {
    font-size: 16px;
    line-height: 1.9;
    color: var(--vp-gray-text);
    margin-bottom: 35px;
    text-align: justify;
    hyphens: auto;
    -webkit-hyphens: auto;
    font-family: 'Poppins', sans-serif;
}

.join-content .btn-action-container {
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
}

.join-content .btn-dark-gold {
    display: inline-block;
    background: var(--vp-brown-deep);
    color: var(--vp-white);
    padding: 14px 40px;
    border-radius: 50px;
    font-size: 15px;
    font-weight: 600;
    text-decoration: none;
    transition: var(--transition-smooth);
    border: 2px solid var(--vp-brown-deep);
    font-family: 'Poppins', sans-serif;
}

.join-content .btn-dark-gold:hover {
    background: transparent;
    color: var(--vp-brown-deep);
    transform: translateY(-3px);
}

/* ============================================================
    RESPONSIVE MEDIA QUERIES
   ============================================================ */
@media (max-width: 1024px) {
    .fields-grid-layout {
        grid-template-columns: 1fr;
        gap: 40px;
    }

    .fields-intro-sticky {
        position: static;
    }

    .communities-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .community-card:last-child {
        grid-column: 1;
    }

    .metrics-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 40px;
    }
}

@media (max-width: 768px) {
    .title-banner h1 {
        font-size: 36px;
    }

    .section-header h2 {
        font-size: 34px;
    }

    .fields-cards-grid {
        grid-template-columns: 1fr;
    }

    .communities-grid {
        grid-template-columns: 1fr;
    }

    .community-card:last-child {
        grid-column: 1;
    }

    .join-content h2 {
        font-size: 32px;
    }
}

@media (max-width: 480px) {
    .title-banner h1 {
        font-size: 28px;
    }

    .section-header h2 {
        font-size: 28px;
    }
}
</style>

<!-- ============================================================
    TITLE / HERO BANNER
   ============================================================ -->
<section class="title-banner" data-aos="fade-down">
    <div class="container-fluid">
        <h1>Our <span class="gold-text">Mission</span></h1>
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

<div class="mission-wrapper">

    <!-- ============================================================
        MISSION FIELDS SECTION
       ============================================================ -->
    <section class="fields-section">
        <div class="container">

            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    <span class="eyebrow-text">Our Mission Fields</span>
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Our Mission Fields Across India</h2>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
                <div class="sub" style="margin-top: 18px;">From Kerala's fishing villages to Manipur's remote mountains, we serve diverse communities with education, pastoral care, and spiritual formation programs.</div>
            </div>

            <div class="fields-cards-grid">
                <!-- Field 1 -->
                <div class="field-item-card" data-aos="fade-up" data-aos-delay="0">
                    <div class="icon-box"><i class="fa-solid fa-ship"></i></div>
                    <p>Serving fishing communities in Kerala and tribal populations in Madhya Pradesh with pastoral
                        care and sacramental ministry.</p>
                </div>

                <!-- Field 2 -->
                <div class="field-item-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="icon-box"><i class="fa-solid fa-graduation-cap"></i></div>
                    <p>Running schools in remote villages, providing quality education to 434+ students from 57 poor
                        communities.</p>
                </div>

                <!-- Field 3 -->
                <div class="field-item-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="icon-box"><i class="fa-solid fa-church"></i></div>
                    <p>Training future Passionist priests and brothers through seminaries, novitiates, and
                        theological study houses.</p>
                </div>

                <!-- Field 4 -->
                <div class="field-item-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="icon-box"><i class="fa-solid fa-hands-praying"></i></div>
                    <p>Offering spiritual retreats, conferences, and recollection days at our dedicated retreat
                        centers.</p>
                </div>
            </div>

        </div>
    </section>

    <!-- ============================================================
        COMMUNITIES SECTION
       ============================================================ -->
    <section class="communities-section">
        <div class="container">

            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    <span class="eyebrow-text">Our 10 Communities</span>
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Active Mission Communities</h2>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
                <div class="sub">Serving the Crucified of Today</div>
            </div>

            <div class="communities-grid">

                <!-- Community 1 -->
                <div class="community-card" data-aos="fade-up" data-aos-delay="0">
                    <div class="card-number">1</div>
                    <h3>Ashram J.X.P Seminary, Kerala</h3>
                    <p>Our founding community and St. Gabriel's Minor Seminary, established in 1981 as the cradle of our
                        Vice Province.</p>
                </div>

                <!-- Community 2 -->
                <div class="community-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-number">2</div>
                    <h3>Our Lady of Velankanny Church, Munambam</h3>
                    <p>Parish ministry to 430 fishing families along the Arabian Sea shore in Kerala's coastal region.
                    </p>
                </div>

                <!-- Community 3 -->
                <div class="community-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-number">3</div>
                    <h3>St. Gemma Novitiate, Nilambur</h3>
                    <p>Formation house for aspirants discerning their Passionist vocation in the hills of Kerala.</p>
                </div>

                <!-- Community 4 -->
                <div class="community-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="card-number">4</div>
                    <h3>St. Gemma School, Randham Korattur</h3>
                    <p>Educational mission serving 434 students from 57 poor villages in Tamil Nadu since 1996.</p>
                </div>

                <!-- Community 5 -->
                <div class="community-card" data-aos="fade-up" data-aos-delay="0">
                    <div class="card-number">5</div>
                    <h3>Randham Korattur Parish, Tamil Nadu</h3>
                    <p>Remote mission parish with eleven sub-stations serving backward villages in Thiruvannamalai
                        District.</p>
                </div>

                <!-- Community 6 -->
                <div class="community-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-number">6</div>
                    <h3>Jeevadhama Theologate</h3>
                    <p>Study house providing philosophical and theological formation for our seminarians.</p>
                </div>

                <!-- Community 7 -->
                <div class="community-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-number">7</div>
                    <h3>Jyotir Bhavan Retreat Center</h3>
                    <p>Vice-Provincial residence and retreat house offering spiritual programs and conferences.</p>
                </div>

                <!-- Community 8 -->
                <div class="community-card" data-aos="fade-up" data-aos-delay="0">
                    <div class="card-number">8</div>
                    <h3>St. Mary's Parish, Peh Village, Manipur</h3>
                    <p>New mission established in 2022 serving remote tribal communities with church and school
                        ministry.</p>
                </div>

                <!-- Community 9 -->
                <div class="community-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-number">9</div>
                    <h3>Sts. Peter & Paul Church, Sidadi, MP</h3>
                    <p>Challenging mission among Adivasi communities in Madhya Pradesh, accepted in 2025.</p>
                </div>

                <!-- Community 10 -->
                <div class="community-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-number">10</div>
                    <h3>North East, Nagri</h3>
                    <p>New mission field serving remote communities in the North East region around Nagri.</p>
                </div>

            </div>
        </div>
    </section>



    <!-- ============================================================
        JOIN US / CALL TO ACTION SECTION
       ============================================================ -->


</div><!-- .mission-wrapper -->