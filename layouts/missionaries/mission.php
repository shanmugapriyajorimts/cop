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
    --vp-gold-gradient: linear-gradient(135deg, #c9a45c 0%, #e8d5a8 50%, #c9a45c 100%);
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
    overflow-x: hidden;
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
    border-top: 3px solid var(--vp-gold);
    border-bottom: 3px solid var(--vp-gold);
    position: relative;
}

.title-banner .container-fluid {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.title-banner h1 {
    color: var(--vp-white);
    font-weight: 700;
    font-size: 44px;
    letter-spacing: 1px;
    line-height: 1.3;
    margin-bottom: 25px;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}

.title-banner h1 .gold-text {
    background: var(--vp-gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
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
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    font-size: 13px;
    letter-spacing: 5px;
    font-weight: 700;
    color: var(--vp-gold);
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

.section-header h2 {
    font-size: 42px;
    color: var(--vp-brown-deep);
    font-weight: 800;
    margin-bottom: 12px;
    letter-spacing: -0.5px;
}

.section-header .sub {
    font-size: 17px;
    color: var(--vp-gray-text);
    font-weight: 300;
    max-width: 750px;
    margin: 0 auto 20px;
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
    height: 2px;
    background: var(--vp-gold-gradient);
    border-radius: 2px;
}

.section-header .divider .dot {
    width: 8px;
    height: 8px;
    background: var(--vp-gold-gradient);
    border-radius: 50%;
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
    display: grid;
    grid-template-columns: 380px 1fr;
    gap: 50px;
    align-items: start;
}

.fields-intro-sticky {
    position: sticky;
    top: 40px;
}

.fields-intro-sticky h2 {
    font-size: 34px;
    color: var(--vp-brown-deep);
    font-weight: 800;
    margin-bottom: 16px;
    line-height: 1.2;
    border-left: 4px solid var(--vp-gold);
    padding-left: 16px;
}

.fields-intro-sticky p {
    font-size: 16px;
    line-height: 1.8;
    color: var(--vp-gray-text);
    text-align: justify;
    hyphens: auto;
    -webkit-hyphens: auto;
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
}

/* ============================================================
    COMMUNITIES SECTION (Grid Layout Architecture)
   ============================================================ */
.communities-section {
    padding: 90px 0;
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

.community-card {
    background: var(--vp-white);
    padding: 35px 30px;
    border-radius: 16px;
    box-shadow: var(--shadow-soft);
    position: relative;
    transition: var(--transition-smooth);
    border: 1px solid rgba(44, 24, 16, 0.03);
    display: flex;
    flex-direction: column;
}

.community-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
    border-color: rgba(201, 164, 92, 0.2);
}

.community-card .card-number {
    position: absolute;
    top: 20px;
    right: 25px;
    font-family: 'Playfair Display', serif;
    font-size: 36px;
    font-weight: 900;
    color: rgba(201, 164, 92, 0.2);
    line-height: 1;
}

.community-card h3 {
    font-size: 20px;
    color: var(--vp-brown-deep);
    margin-bottom: 14px;
    font-weight: 700;
    padding-right: 40px;
    line-height: 1.4;
    border-left: 3px solid var(--vp-gold);
    padding-left: 12px;
}

.community-card p {
    font-size: 14px;
    line-height: 1.8;
    color: var(--vp-gray-text);
    text-align: justify;
    hyphens: auto;
    -webkit-hyphens: auto;
}

/* ============================================================
    MISSION IMPACT SECTION (Gold Background, Black Text)
   ============================================================ */
.impact-section {
    padding: 80px 0;
    background: #B88626;
    color: #000000;
    border-top: 3px solid var(--vp-brown-deep);
    border-bottom: 3px solid var(--vp-brown-deep);
}

.impact-section .container {
    max-width: 1100px;
    margin: 0 auto;
    padding: 0 20px;
}

.impact-section .section-header h2 {
    color: #000000;
}

.impact-section .section-header .sub {
    color: #1a1a1a;
}

.impact-section .section-header .divider .bar {
    background: var(--vp-brown-deep);
}

.impact-section .section-header .divider .dot {
    background: var(--vp-brown-deep);
}

.metrics-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
    text-align: center;
    margin-top: 20px;
}

.metric-counter {
    padding: 20px;
}

.metric-counter h3 {
    font-size: 56px;
    font-weight: 900;
    color: #000000;
    line-height: 1;
    margin-bottom: 5px;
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
    font-size: 38px;
    font-weight: 800;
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

    .metrics-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 40px;
    }
}

@media (max-width: 768px) {
    .title-banner h1 {
        font-size: 34px;
    }

    .section-header h2 {
        font-size: 32px;
    }

    .fields-cards-grid {
        grid-template-columns: 1fr;
    }

    .communities-grid {
        grid-template-columns: 1fr;
    }

    .join-content h2 {
        font-size: 30px;
    }
}

@media (max-width: 480px) {
    .title-banner h1 {
        font-size: 26px;
    }

    .section-header h2 {
        font-size: 26px;
    }
}
</style>

<!-- ============================================================
    TITLE / HERO BANNER
   ============================================================ -->
<section class="title-banner">
    <div class="container-fluid">
        <h1>Our <span class="gold-text">Mission</span></h1>

    </div>
</section>

<div class="mission-wrapper">

    <!-- ============================================================
        MISSION FIELDS SECTION
       ============================================================ -->
    <section class="fields-section">
        <div class="container">
            <div class="fields-grid-layout">

                <div class="fields-intro-sticky">
                    <h2>Our Mission Fields Across India</h2>
                    <p>From Kerala's fishing villages to Manipur's remote mountains, we serve diverse communities with
                        education, pastoral care, and spiritual formation programs.</p>
                </div>

                <div class="fields-cards-grid">
                    <!-- Field 1 -->
                    <div class="field-item-card">
                        <div class="icon-box"><i class="fa-solid fa-ship"></i></div>
                        <p>Serving fishing communities in Kerala and tribal populations in Madhya Pradesh with pastoral
                            care and sacramental ministry.</p>
                    </div>

                    <!-- Field 2 -->
                    <div class="field-item-card">
                        <div class="icon-box"><i class="fa-solid fa-graduation-cap"></i></div>
                        <p>Running schools in remote villages, providing quality education to 434+ students from 57 poor
                            communities.</p>
                    </div>

                    <!-- Field 3 -->
                    <div class="field-item-card">
                        <div class="icon-box"><i class="fa-solid fa-church"></i></div>
                        <p>Training future Passionist priests and brothers through seminaries, novitiates, and
                            theological study houses.</p>
                    </div>

                    <!-- Field 4 -->
                    <div class="field-item-card">
                        <div class="icon-box"><i class="fa-solid fa-hands-praying"></i></div>
                        <p>Offering spiritual retreats, conferences, and recollection days at our dedicated retreat
                            centers.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ============================================================
        COMMUNITIES SECTION
       ============================================================ -->
    <section class="communities-section">
        <div class="container">

            <div class="section-header">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Our 10 Communities
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Active Mission Communities</h2>
                <div class="sub">Serving the Crucified of Today</div>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <div class="communities-grid">

                <!-- Community 1 -->
                <div class="community-card">
                    <div class="card-number">1</div>
                    <h3>Ashram J.X.P Seminary, Kerala</h3>
                    <p>Our founding community and St. Gabriel's Minor Seminary, established in 1981 as the cradle of our
                        Vice Province.</p>
                </div>

                <!-- Community 2 -->
                <div class="community-card">
                    <div class="card-number">2</div>
                    <h3>Our Lady of Velankanny Church, Munambam</h3>
                    <p>Parish ministry to 430 fishing families along the Arabian Sea shore in Kerala's coastal region.
                    </p>
                </div>

                <!-- Community 3 -->
                <div class="community-card">
                    <div class="card-number">3</div>
                    <h3>St. Gemma Novitiate, Nilambur</h3>
                    <p>Formation house for aspirants discerning their Passionist vocation in the hills of Kerala.</p>
                </div>

                <!-- Community 4 -->
                <div class="community-card">
                    <div class="card-number">4</div>
                    <h3>St. Gemma School, Randham Korattur</h3>
                    <p>Educational mission serving 434 students from 57 poor villages in Tamil Nadu since 1996.</p>
                </div>

                <!-- Community 5 -->
                <div class="community-card">
                    <div class="card-number">5</div>
                    <h3>Randham Korattur Parish, Tamil Nadu</h3>
                    <p>Remote mission parish with eleven sub-stations serving backward villages in Thiruvannamalai
                        District.</p>
                </div>

                <!-- Community 6 -->
                <div class="community-card">
                    <div class="card-number">6</div>
                    <h3>Jeevadhama Theologate</h3>
                    <p>Study house providing philosophical and theological formation for our seminarians.</p>
                </div>

                <!-- Community 7 -->
                <div class="community-card">
                    <div class="card-number">7</div>
                    <h3>Jyotir Bhavan Retreat Center</h3>
                    <p>Vice-Provincial residence and retreat house offering spiritual programs and conferences.</p>
                </div>

                <!-- Community 8 -->
                <div class="community-card">
                    <div class="card-number">8</div>
                    <h3>St. Mary's Parish, Peh Village, Manipur</h3>
                    <p>New mission established in 2022 serving remote tribal communities with church and school
                        ministry.</p>
                </div>

                <!-- Community 9 -->
                <div class="community-card">
                    <div class="card-number">9</div>
                    <h3>Sts. Peter & Paul Church, Sidadi, MP</h3>
                    <p>Challenging mission among Adivasi communities in Madhya Pradesh, accepted in 2025.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- ============================================================
        MISSION IMPACT SECTION (Updated Color Architecture)
       ============================================================ -->
    <section class="impact-section">
        <div class="container">

            <div class="section-header">
                <h2>Our Mission Impact</h2>
                <div class="sub">Serving communities across India with compassion and dedication to the Cross of Christ.
                </div>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <div class="metrics-grid">
                <div class="metric-counter">
                    <h3>44+</h3>
                </div>
                <div class="metric-counter">
                    <h3>10</h3>
                </div>
                <div class="metric-counter">
                    <h3>434+</h3>
                </div>
                <div class="metric-counter">
                    <h3>4</h3>
                </div>
            </div>

        </div>
    </section>

    <!-- ============================================================
        JOIN US / CALL TO ACTION SECTION
       ============================================================ -->


</div><!-- .mission-wrapper -->