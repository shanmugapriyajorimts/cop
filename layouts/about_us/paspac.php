<?php
/**
 * Template Name: About Us – PASPAC
 * Description: About the Passionists in Asia Pacific (PASPAC) – enhanced design with dove image, country cards & entity columns
 */
// Your theme's header
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800;900&family=Poppins:wght@300;400;500;600;700&family=Cinzel+Decorative:wght@700;900&display=swap"
    rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">

<style>
/* ============================================================
       ROOT VARIABLES
       ============================================================ */
:root {
    --vp-brown-deep: #2c1810;
    --vp-brown-medium: #4a2c1e;
    --vp-gold: #c6a158;
    --vp-gold-light: #e8d5a8;
    --vp-gold-gradient: linear-gradient(135deg, #c9a45c 0%, #e8d5a8 50%, #c9a45c 100%);
    --vp-cream-bg: #f8f4ec;
    --vp-white: #ffffff;
    --vp-dark-text: #1a1a1a;
    --vp-gray-text: #6b6b6b;
    --shadow-soft: 0 4px 16px rgba(44, 24, 16, 0.06);
    --shadow-hover: 0 6px 20px rgba(44, 24, 16, 0.10);
    --shadow-card: 0 2px 10px rgba(44, 24, 16, 0.05);
    --transition-smooth: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.about-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
    overflow-x: hidden;
}

.about-wrapper h1,
.about-wrapper h2,
.about-wrapper h3 {
    font-family: 'Playfair Display', serif;
}


/* ============================================================
   TITLE BANNER (original style preserved)
   ============================================================ */
.title-banner {
    padding: 60px 0;
    text-align: center;
    /* border-top: 3px solid var(--vp-gold);
    border-bottom: 3px solid var(--vp-gold); */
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

/* ============================================================
   SECTION EYEBROW STYLES
   ============================================================ */
.section-eyebrow {
    text-align: center;
    margin-bottom: 8px;
}

.section-eyebrow .eyebrow-text {
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    letter-spacing: 4px;
    font-weight: 700;
    color: #c9a84c;
    text-transform: uppercase;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding-top: 20px;

}

.section-eyebrow .eyebrow-text .line {
    width: 60px;
    height: 1px;
    background: #c9a84c;
    border-radius: 2px;
    
}

.section-eyebrow .eyebrow-text .cross {
    font-size: 14px;
    color: #c9a84c;
}

.section-eyebrow .eyebrow-title {
    font-family: 'Playfair Display', serif;
    font-size: 32px;
    font-weight: 700;
    color: var(--vp-brown-deep);
    margin-top: 20px;
    margin-bottom: 40px;
}

.section-eyebrow .eyebrow-tags {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 4px;
    flex-wrap: wrap;
}

.section-eyebrow .eyebrow-tags span {
    font-size: 13px;
    color: var(--vp-gray-text);
    font-weight: 400;
    padding: 2px 12px;
    background: rgba(198, 161, 88, 0.08);
    border-radius: 0;
    letter-spacing: 0.5px;
}

.section-eyebrow .eyebrow-tags .dot-sep {
    color: #c9a84c;
    font-size: 8px;
    padding: 0 2px;
}

/* ============================================================
       MAIN CONTENT
       ============================================================ */
.about-content {
    padding: 40px 0 60px;
    background: var(--vp-white);
}

.about-content .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.about-content .section-header {
    text-align: center;
    margin-bottom: 28px;
}

.about-content .section-header .eyebrow {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    font-size: 13px;
    letter-spacing: 4px;
    font-weight: 700;
    color: #c9a84c;
    text-transform: uppercase;
    margin-bottom: 20px;
}

.about-content .section-header .eyebrow .line {
    width: 40px;
    height: 1px;
    background: #c9a84c;
}

.about-content .section-header .eyebrow .cross {
    font-size: 14px;
    color: #c9a84c;
}

.about-content .section-header h2 {
    font-size: 40px;
    color: var(--vp-brown-deep);
    font-weight: 800;
    margin-bottom: 20px;
    margin-top: 20px;
    letter-spacing: -0.5px;
    line-height: 1.2;
}

.about-content .section-header .divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 10px;
    margin-bottom: 40px;
}

.about-content .section-header .divider .bar {
    width: 60px;
    height: 2px;
    background: #c9a45c;
    border-radius: 0;
}
.divider .dot{
        width: 6px;
        height: 6px;
        background: #c9a45c; 
       transform: rotate(45deg) !important;
}
.about-content .content-text {
    font-size: 16.5px;
    line-height: 1.9;
    color: var(--vp-gray-text);
    max-width: 800px;
    margin: 0 auto;
    text-align: center;
}

.about-content .content-text p {
    margin-bottom: 18px;
}

.about-content .content-text p:first-of-type {
    font-size: 18px;
    color: var(--vp-brown-deep);
    font-weight: 400;
}

.about-content .content-text strong {
    color: var(--vp-brown-deep);
    font-weight: 600;
}

/* ============================================================
       COUNTRIES SECTION – SLIDER
       ============================================================ */
.countries-section {
    padding: 20px 0 20px;
    background: #1a1106;
    border-top: 1px solid rgba(201, 164, 92, 0.10);
    border-bottom: 1px solid rgba(201, 164, 92, 0.10);
}

.countries-section .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.countries-slider-container {
    width: 100%;
    overflow: hidden;
    position: relative;
    padding: 20px 0;
    mask-image: linear-gradient(to right, transparent, #000 8%, #000 92%, transparent);
    -webkit-mask-image: linear-gradient(to right, transparent, #000 8%, #000 92%, transparent);
}

.countries-track {
    display: flex;
    gap: 48px;
    width: max-content;
    animation: scrollSlider 35s linear infinite;
}

.countries-slider-container:hover .countries-track {
    animation-play-state: paused;
}

.country-card.seam-end {
    margin-right: 100px;
}

@keyframes scrollSlider {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(calc(-50% - 24px));
    }
}
.countries-section h3{
    font-size: 24px;
    color: white;
    font-weight: 400;
    margin-bottom: 40px;
    margin-top: 20px;
    letter-spacing: -0.5px;
    line-height: 1.2;
    font: poppins;

}

.country-card {
    background: var(--vp-white);
    border-radius: 0;
    padding: 28px 20px 24px;
    text-align: center;
    box-shadow: var(--shadow-card);
    border: 1px solid rgba(201, 164, 92, 0.08);
    transition: var(--transition-smooth);
    cursor: default;
    position: relative;
    overflow: hidden;
    width: 170px;
    flex-shrink: 0;
}

.country-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: var(--vp-gold-gradient);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s ease;
}

.country-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-hover);
    border-color: rgba(201, 164, 92, 0.25);
}

.country-card:hover::before {
    transform: scaleX(1);
}

.country-card .flag-icon {
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.country-card .flag-img {
    width: 44px;
    height: 30px;
    object-fit: cover;
    border-radius: 3px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
    border: 1px solid rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.country-card:hover .flag-img {
    transform: scale(1.08);
}

.country-card .country-name {
    font-size: 15px;
    font-weight: 600;
    color: var(--vp-brown-deep);
    letter-spacing: 0.3px;
}

.country-card .country-entity {
    font-size: 11px;
    color: var(--vp-gold);
    font-weight: 600;
    margin-top: 4px;
    background: rgba(198, 161, 88, 0.10);
    padding: 3px 14px;
    border-radius: 0;
    display: inline-block;
    letter-spacing: 0.5px;
}

/* ============================================================
       ENTITIES SECTION
       ============================================================ */
.entities-section {
    padding: 50px 0 50px;
    background: #c1a97a;
}

.entities-section .eyebrow-text {
    color: #855503;
}

.entities-section .eyebrow-text .line {
    background: #855503;
}

.entities-section .eyebrow-text .cross {
    color: #855503;
}

.entities-section .container {
    max-width: 100%;
    margin: 0 auto;
    padding: 0 20px;
}

.entities-slider-container {
    width: 100%;
    overflow: hidden;
    position: relative;
    padding: 8px 0 14px;
    mask-image: linear-gradient(to right, transparent, #000 8%, #000 92%, transparent);
   -webkit-mask-image: linear-gradient(to right, transparent, #000 8%, #000 92%, transparent); 
}

.entities-track {
    display: flex;
    gap: 20px;
    width: max-content;
    animation: scrollEntities 30s linear infinite;
}

.entities-slider-container:hover .entities-track {
    animation-play-state: paused;
}
.entities-section h3{
    font-size: 24px;
    color: #1a1a1a;
    font-weight: 400;
    margin-bottom: 40px;
    margin-top: 20px;
    letter-spacing: -0.5px;
    line-height: 1.2;
    font: poppins;

}


@keyframes scrollEntities {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(calc(-50% - 10px));
    }
}

.entity-card {
    background: var(--vp-white);
    border-radius: 0;
    padding: 28px 20px 24px;
    box-shadow: var(--shadow-card);
    border: 1px solid rgba(201, 164, 92, 0.08);
    transition: var(--transition-smooth);
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 6px;
    flex: 0 0 200px;
    width: 200px;
}

.entity-card .entity-num {
    position: absolute;
    top: 12px;
    right: 12px;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 700;
    color: var(--vp-gold);
    background: rgba(198, 161, 88, 0.10);
    border: 1px solid rgba(201, 164, 92, 0.25);
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.entity-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: var(--vp-gold-gradient);
    opacity: 0;
    transition: opacity 0.4s ease;
}

.entity-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-hover);
    border-color: rgba(201, 164, 92, 0.20);
}

.entity-card:hover::before {
    opacity: 1;
}

.entity-card .entity-icon {
    font-size: 20px;
    color: var(--vp-brown-deep);
    margin-bottom: 8px;
    background: var(--vp-white);
    border: 1.5px solid var(--vp-gold);
    padding: 8px;
    border-radius: 50%;
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.entity-card .entity-icon img {
    width: 22px;
    height: 22px;
    object-fit: contain;
}

.entity-card .entity-name {
    font-family: 'Playfair Display', serif;
    font-size: 20px;
    font-weight: 700;
    color: var(--vp-brown-deep);
    letter-spacing: -0.3px;
    margin-top: 2px;
}

.entity-card .entity-full {
    font-size: 13px;
    color: var(--vp-gray-text);
    font-weight: 400;
    line-height: 1.5;
    margin-top: 2px;
}

.entity-card .entity-countries {
    font-size: 12px;
    color: var(--vp-gold);
    font-weight: 500;
    margin-top: 8px;
    background: rgba(198, 161, 88, 0.08);
    padding: 4px 16px;
    border-radius: 0;
    display: inline-block;
    letter-spacing: 0.3px;
}

.entity-card .entity-countries i {
    margin-right: 6px;
    font-size: 10px;
}

/* ============================================================
   LEADERSHIP + WORLDWIDE FAMILY (COMBINED SECTION)
   ============================================================ */
.leadership-section {
    padding: 80px 0;
    background: var(--vp-white);
    border-top: 1px solid rgba(201, 164, 92, 0.08);
    border-bottom: 1px solid rgba(201, 164, 92, 0.08);
}

.leadership-section .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    text-align: justify;
}

.leadership-section .inner {
    max-width: 900px;
    margin: 0 auto;
}

.leadership-section .block {
    border-left: 3px solid var(--vp-gold);
    padding-left: 20px;
    margin-bottom: 32px;
}

.leadership-section .block-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
}

.leadership-section .block-heading i {
    font-size: 22px;
    color: var(--vp-gold);
}

.leadership-section .block-heading h3 {
    font-family: 'Playfair Display', serif;
    font-size: 26px;
    font-weight: 700;
    color: var(--vp-brown-deep);
}

.leadership-section p {
    font-size: 16.5px;
    line-height: 1.9;
    color: var(--vp-gray-text);
    margin-bottom: 18px;
}

.leadership-section .block:last-child {
    margin-bottom: 0;
}

.leadership-section .block p:last-child {
    margin-bottom: 0;
}

/* ============================================================
   MAP SECTION (unchanged – kept exactly as previous)
   ============================================================ */
.map-section {
    padding: 40px 0 40px;
    background: linear-gradient(180deg, #f8f4ec 0%, #f0ebe0 100%);
    border-top: 1px solid rgba(201, 164, 92, 0.08);
}

.map-section .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.map-section .section-header-center {
    text-align: center;
    margin-bottom: 36px;
}

.map-section .section-header-center h2 {
    font-size: 34px;
    color: var(--vp-brown-deep);
    font-weight: 700;
    letter-spacing: -0.5px;
}

.map-fullwidth-wrapper {
    width: 100%;
}

.map-wrapper {
    border-radius: 0;
    overflow: hidden;
    box-shadow: var(--shadow-soft);
    border-top: 1px solid rgba(201, 164, 92, 0.10);
    border-bottom: 1px solid rgba(201, 164, 92, 0.10);
    border-left: none;
    border-right: none;
    transition: var(--transition-smooth);
    background: var(--vp-white);
}

.map-wrapper:hover {
    box-shadow: var(--shadow-hover);
    transform: translateY(-2px);
}

.map-wrapper iframe {
    width: 100%;
    height: 550px;
    border: none;
    display: block;
}

.map-wrapper .map-caption {
    padding: 16px 24px;
    font-size: 14px;
    color: var(--vp-gray-text);
    background: var(--vp-white);
    border-top: 1px solid rgba(201, 164, 92, 0.06);
    text-align: center;
    font-weight: 300;
    letter-spacing: 0.5px;
}

.map-wrapper .map-caption i {
    color: var(--vp-gold);
    margin: 0 8px;
}


/* ============================================================
   AOS OVERRIDES
   ============================================================ */
[data-aos] {
    pointer-events: none;
}
[data-aos].aos-animate {
    pointer-events: auto;
}

/* Title banner slide-down */
@keyframes bannerSlideDown {
    from { opacity: 0; transform: translateY(-30px); }
    to   { opacity: 1; transform: translateY(0); }
}
.title-banner h1 {
    animation: bannerSlideDown 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.2s both;
}
.title-banner .banner-btn-group {
    animation: bannerSlideDown 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.45s both;
}

/* ============================================================
       RESPONSIVE
       ============================================================ */
@media (max-width: 991px) {
    .title-banner h1 {
        font-size: 40px;
    }

    .about-content .section-header h2 {
        font-size: 34px;
    }

    .map-wrapper iframe {
        height: 450px;
    }
}

@media (max-width: 768px) {
    .title-banner {
        padding: 60px 0 50px;
    }

    .title-banner h1 {
        font-size: 32px;
        letter-spacing: 2px;
    }

    .about-content .section-header h2 {
        font-size: 30px;
    }

    .about-content .content-text {
        font-size: 15px;
    }

    .country-card {
        width: 140px;
        padding: 20px 14px 18px;
    }

    .country-card .flag-img {
        width: 38px;
        height: 26px;
    }

    .country-card .country-name {
        font-size: 13px;
    }

    .entity-card {
        flex: 0 0 170px;
        width: 170px;
        padding: 22px 16px 18px;
    }

    .entity-card .entity-name {
        font-size: 17px;
    }

    .map-wrapper iframe {
        height: 380px;
    }

    .leadership-section p {
        font-size: 16px;
    }

    .map-section .section-header-center h2 {
        font-size: 26px;
    }
}

@media (max-width: 480px) {
    .title-banner h1 {
        font-size: 26px;
        letter-spacing: 1px;
    }

    .about-content .section-header h2 {
        font-size: 26px;
    }

    .about-content .content-text {
        font-size: 14px;
    }

    .about-content .content-text p:first-of-type {
        font-size: 16px;
    }

    .country-card {
        width: 120px;
        padding: 16px 10px 14px;
    }

    .country-card .flag-icon {
        margin-bottom: 6px;
    }

    .country-card .flag-img {
        width: 32px;
        height: 22px;
    }

    .country-card .country-name {
        font-size: 11px;
    }

    .country-card .country-entity {
        font-size: 9px;
        padding: 2px 10px;
    }

    .entity-card {
        flex: 0 0 150px;
        width: 150px;
        padding: 18px 14px 16px;
    }

    .entity-card .entity-name {
        font-size: 16px;
    }

    .entity-card .entity-full {
        font-size: 12px;
    }

    .entity-card .entity-icon {
        font-size: 24px;
        width: 42px;
        height: 42px;
        padding: 8px;
    }

    .map-wrapper iframe {
        height: 300px;
    }

    .leadership-section p {
        font-size: 15px;
        line-height: 1.8;
    }

    .map-section .section-header-center h2 {
        font-size: 22px;
    }
}
</style>

<div class="about-wrapper">

    <!-- ===== HERO BANNER ===== -->
    <section class="title-banner">
        <div class="container-fluid">
            <h1>PASPAC </h1>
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

    <!-- ===== ABOUT PASPAC ===== -->
    <section class="about-content">
        <div class="container">
            <div class="section-header">
                <div class="eyebrow" data-aos="fade-down" data-aos-duration="700">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    About PASPAC
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2 data-aos="fade-up" data-aos-duration="700" data-aos-delay="100"> Passionists in Asia Pacific</h2>
                <div class="divider" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="200">
                            <span class="bar"></span>
                            <span class="dot"></span>
                            <span class="bar"></span>
                </div>

            <div class="content-text" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
                <p><strong>PASPAC</strong> (<strong>Passionists in Asia Pacific</strong>) is one of the six international
                    configurations of the Congregation of the Passion. It brings together Passionist communities
                    across Asia and the Pacific region, fostering collaboration, mutual support, and a shared
                    commitment to the Passionist mission.</p>
            </div>
        </div>
    </section>

    <!-- ===== COUNTRIES SECTION ===== -->
    <section class="countries-section">
        <div class="container">
            <div class="section-eyebrow">
                <div class="eyebrow-text" data-aos="fade-down" data-aos-duration="700">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Countries in the PASPAC Configuration
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h3 data-aos="fade-up" data-aos-duration="700" data-aos-delay="150">The PASPAC Configuration includes Passionists serving in</h3>
            </div>
        </div>

        <div class="countries-slider-container">
            <div class="countries-track">

                <!-- GROUP 1 -->
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/au.png" alt="Australia" class="flag-img" loading="lazy"></span>
                    <div class="country-name">Australia</div>
                </div>
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/nz.png" alt="New Zealand" class="flag-img" loading="lazy"></span>
                    <div class="country-name">New Zealand</div>
                </div>
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/pg.png" alt="Papua New Guinea" class="flag-img" loading="lazy"></span>
                    <div class="country-name">Papua New Guinea</div>
                </div>
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/ph.png" alt="Philippines" class="flag-img" loading="lazy"></span>
                    <div class="country-name">Philippines</div>
                </div>
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/kr.png" alt="South Korea" class="flag-img" loading="lazy"></span>
                    <div class="country-name">South Korea</div>
                </div>
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/jp.png" alt="Japan" class="flag-img" loading="lazy"></span>
                    <div class="country-name">Japan</div>
                </div>
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/id.png" alt="Indonesia" class="flag-img" loading="lazy"></span>
                    <div class="country-name">Indonesia</div>
                </div>
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/in.png" alt="India" class="flag-img" loading="lazy"></span>
                    <div class="country-name">India</div>
                </div>
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/cn.png" alt="China" class="flag-img" loading="lazy"></span>
                    <div class="country-name">China</div>
                </div>
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/vn.png" alt="Vietnam" class="flag-img" loading="lazy"></span>
                    <div class="country-name">Vietnam</div>
                </div>
                <div class="country-card seam-end">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/mm.png" alt="Myanmar" class="flag-img" loading="lazy"></span>
                    <div class="country-name">Myanmar</div>
                </div>

                <!-- GROUP 2: Duplicate for seamless loop -->
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/au.png" alt="Australia" class="flag-img" loading="lazy"></span>
                    <div class="country-name">Australia</div>
                </div>
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/nz.png" alt="New Zealand" class="flag-img" loading="lazy"></span>
                    <div class="country-name">New Zealand</div>
                </div>
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/pg.png" alt="Papua New Guinea" class="flag-img" loading="lazy"></span>
                    <div class="country-name">Papua New Guinea</div>
                </div>
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/ph.png" alt="Philippines" class="flag-img" loading="lazy"></span>
                    <div class="country-name">Philippines</div>
                </div>
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/kr.png" alt="South Korea" class="flag-img" loading="lazy"></span>
                    <div class="country-name">South Korea</div>
                </div>
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/jp.png" alt="Japan" class="flag-img" loading="lazy"></span>
                    <div class="country-name">Japan</div>
                </div>
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/id.png" alt="Indonesia" class="flag-img" loading="lazy"></span>
                    <div class="country-name">Indonesia</div>
                </div>
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/in.png" alt="India" class="flag-img" loading="lazy"></span>
                    <div class="country-name">India</div>
                </div>
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/cn.png" alt="China" class="flag-img" loading="lazy"></span>
                    <div class="country-name">China</div>
                </div>
                <div class="country-card">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/vn.png" alt="Vietnam" class="flag-img" loading="lazy"></span>
                    <div class="country-name">Vietnam</div>
                </div>
                <div class="country-card seam-end">
                    <span class="flag-icon"><img src="https://flagcdn.com/w80/mm.png" alt="Myanmar" class="flag-img" loading="lazy"></span>
                    <div class="country-name">Myanmar</div>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== ENTITIES SECTION ===== -->
    <section class="entities-section">
        <div class="container">
            <div class="section-eyebrow">
                <div class="eyebrow-text" data-aos="fade-down" data-aos-duration="700">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Member Entities
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h3 data-aos="fade-up" data-aos-duration="700" data-aos-delay="150">Within PASPAC, the member entities are</h3>
            </div>

            <div class="entities-slider-container">
                <div class="entities-track">

                    <!-- GROUP 1 -->
                    <div class="entity-card">
                        <span class="entity-num">01</span>
                        <span class="entity-icon"><i class="fas fa-church"></i></span>
                        <div class="entity-name">MACOR</div>
                        <div class="entity-full">South Korea and China</div>
                    </div>

                    <div class="entity-card">
                        <span class="entity-num">02</span>
                        <span class="entity-icon"><i class="fab fa-pagelines"></i></span>
                        <div class="entity-name">MAIAP</div>
                        <div class="entity-full">Japan</div>
                    </div>

                    <div class="entity-card">
                        <span class="entity-num">03</span>
                        <span class="entity-icon"><i class="fas fa-cross"></i></span>
                        <div class="entity-name">PASS</div>
                        <div class="entity-full">Philippines</div>
                    </div>

                    <div class="entity-card">
                        <span class="entity-num">04</span>
                        <span class="entity-icon"><i class="fas fa-globe-asia"></i></span>
                        <div class="entity-name">REPAC</div>
                        <div class="entity-full">Indonesia</div>
                    </div>

                    <div class="entity-card">
                        <span class="entity-num">05</span>
                        <span class="entity-icon"><i class="fas fa-ship"></i></span>
                        <div class="entity-name">SPIR</div>
                        <div class="entity-full">Australia, New Zealand, Papua New Guinea, and Vietnam</div>
                    </div>

                    <div class="entity-card">
                        <span class="entity-num">06</span>
                        <span class="entity-icon"><i class="fas fa-mountain"></i></span>
                        <div class="entity-name">THOM</div>
                        <div class="entity-full">India</div>
                    </div>

                    <div class="entity-card">
                        <span class="entity-num">07</span>
                        <span class="entity-icon"><i class="fas fa-seedling"></i></span>
                        <div class="entity-name">Myanmar Mission</div>
                        <div class="entity-full">Myanmar</div>
                    </div>

                    <!-- GROUP 2: Duplicate for seamless loop -->
                    <div class="entity-card">
                        <span class="entity-num">01</span>
                        <span class="entity-icon"><i class="fas fa-church"></i></span>
                        <div class="entity-name">MACOR</div>
                        <div class="entity-full">South Korea and China</div>
                    </div>

                    <div class="entity-card">
                        <span class="entity-num">02</span>
                        <span class="entity-icon"><i class="fab fa-pagelines"></i></span>
                        <div class="entity-name">MAIAP</div>
                        <div class="entity-full">Japan</div>
                    </div>

                    <div class="entity-card">
                        <span class="entity-num">03</span>
                        <span class="entity-icon"><i class="fas fa-cross"></i></span>
                        <div class="entity-name">PASS</div>
                        <div class="entity-full">Philippines</div>
                    </div>

                    <div class="entity-card">
                        <span class="entity-num">04</span>
                        <span class="entity-icon"><i class="fas fa-globe-asia"></i></span>
                        <div class="entity-name">REPAC</div>
                        <div class="entity-full">Indonesia</div>
                    </div>

                    <div class="entity-card">
                        <span class="entity-num">05</span>
                        <span class="entity-icon"><i class="fas fa-ship"></i></span>
                        <div class="entity-name">SPIR</div>
                        <div class="entity-full">Australia, New Zealand, Papua New Guinea, and Vietnam</div>
                    </div>

                    <div class="entity-card">
                        <span class="entity-num">06</span>
                        <span class="entity-icon"><i class="fas fa-mountain"></i></span>
                        <div class="entity-name">THOM</div>
                        <div class="entity-full">India</div>
                    </div>

                    <div class="entity-card">
                        <span class="entity-num">07</span>
                        <span class="entity-icon"><i class="fas fa-seedling"></i></span>
                        <div class="entity-name">Myanmar Mission</div>
                        <div class="entity-full">Myanmar</div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ===== LEADERSHIP, ASSEMBLY & WORLDWIDE FAMILY (COMBINED) ===== -->
    <section class="leadership-section">
        <div class="container">
            <div class="inner">

                <div class="block" data-aos="fade-right" data-aos-duration="800">
                    <div class="block-heading">
                        <i class="fas fa-handshake" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="200"></i>
                        <h3 data-aos="fade-left" data-aos-duration="600" data-aos-delay="250">Leadership and Assembly</h3>
                    </div>
                    <p data-aos="fade-up" data-aos-duration="700" data-aos-delay="300">The leaders of these entities meet annually to strengthen cooperation, share resources,
                        support formation and mission initiatives, and respond together to the needs of the Church and
                        society.</p>
                    <p data-aos="fade-up" data-aos-duration="700" data-aos-delay="400">Every two years, PASPAC holds an Assembly in one of its member countries, providing an
                        opportunity for prayer, dialogue, planning, and strengthening the bonds of fraternity among
                        Passionists across the region.</p>
                </div>

                <div class="block" data-aos="fade-right" data-aos-duration="800" data-aos-delay="100">
                    <div class="block-heading">
                        <i class="fas fa-globe-americas" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="300"></i>
                        <h3 data-aos="fade-left" data-aos-duration="600" data-aos-delay="350">Part of the Worldwide Passionist Family</h3>
                    </div>
                    <p data-aos="fade-up" data-aos-duration="700" data-aos-delay="400">PASPAC is part of the worldwide Passionist family, which is organized into six configurations
                        across the globe. Through this international network, Passionists work together to proclaim the
                        message of Christ's Passion and serve those who suffer, especially the poor and marginalized.</p>
                    <p data-aos="fade-up" data-aos-duration="700" data-aos-delay="500">With a history spanning more than four decades, PASPAC continues to promote unity, collaboration,
                        and the Passionist charism throughout Asia and the Pacific.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== MAP SECTION ===== -->
    <section class="map-section">
        <div class="container">
            <div class="section-eyebrow">
                <div class="eyebrow-text" data-aos="fade-down" data-aos-duration="700">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Our Region
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <div data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">Passionist communities across the Asia Pacific region</div>
                <div class="eyebrow-title" data-aos="fade-up" data-aos-duration="700" data-aos-delay="200">Asia Pacific</div>
            </div>
        </div>

        <div class="map-fullwidth-wrapper">
            <div class="map-wrapper" data-aos="zoom-in-up" data-aos-duration="900" data-aos-delay="100">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d33048706.762421336!2d110.84408391614843!3d-10.217943390057456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3042a6d9ff18f445%3A0xc9ef3a115132b3b!2sAsia%20Pacific!5e0!3m2!1sen!2sph!4v1743345678901!5m2!1sen!2sph"
                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
                <!-- <div class="map-caption">
                    <i class="fas fa-map-pin"></i> Passionist communities across the Asia Pacific region
                    <i class="fas fa-map-pin"></i>
                </div> -->
            </div>
        </div>
    </section>

</div>

<!-- ===== AOS LIBRARY ===== -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 700,
        easing: 'ease-out-cubic',
        once: true,
        offset: 60,
        delay: 0
    });
</script>