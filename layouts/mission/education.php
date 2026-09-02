<?php
/**
 * Template Name: Education
 * Description: Passionist educational ministries across India – serving the poor through quality education.
 */
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<!-- AOS - Animate On Scroll -->
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />

<style>
/* ============================================================
   ROOT VARIABLES (shared)
   ============================================================ */
:root {
    --vp-brown-deep: #2c1810;
    --vp-brown-medium: #4a2c1e;
    --vp-gold: #c9a84c;
    --vp-gold-light: #e8d5a8;
    --vp-gold-gradient: linear-gradient(135deg, #c9a45c 0%, #e8d5a8 50%, #c9a45c 100%);
    --vp-cream-bg: #f8f4ec;
    --vp-white: #ffffff;
    --vp-dark-text: #1a1a1a;
    --vp-gray-text: #555555;
    --shadow-soft: 0 15px 45px rgba(44, 24, 16, 0.06);
    --shadow-hover: 0 25px 55px rgba(44, 24, 16, 0.12);
    --transition-smooth: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background-color: var(--vp-cream-bg);
}

.education-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
    overflow-x: hidden;
    max-width: 1400px;
    margin: 0 auto;
    box-shadow: 0 0 50px rgba(0, 0, 0, 0.03);
}

.education-wrapper h1,
.education-wrapper h2,
.education-wrapper h3 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
   TITLE BANNER (gold-accented / refined background style)
   ============================================================ */
.title-banner {
    padding: 80px 0;
    text-align: center;
    /* border-top: 4px solid var(--vp-gold); */
    border-bottom: 1px solid rgba(201, 164, 92, 0.2);
}

.title-banner .container-fluid {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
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
   SECTION HEADER (shared)
   ============================================================ */
.section-header {
    text-align: center;
    margin-bottom: 50px;
    padding: 0 20px;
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
    margin-bottom: 12px;
}

.section-header .eyebrow .line {
    width: 40px;
    height: 1px;
    background: var(--vp-gold);
}

.section-header .eyebrow .cross {
    font-size: 14px;
}

.section-header h2 {
    font-size: 40px;
    color: var(--vp-brown-deep);
    font-weight: 800;
    margin-bottom: 14px;
    letter-spacing: -0.5px;
    line-height: 1.3;
}

.section-header .sub {
    font-size: 17px;
    color: var(--vp-gray-text);
    font-weight: 400;
    max-width: 750px;
    margin: 0 auto 24px;
    line-height: 1.8;
    text-align: center;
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
    background:#c9a84c;
    border-radius: 2px;
}

.section-header .divider .dot {
    width: 6px;
    height: 6px;
    background: #c9a84c;
    transform: rotate(45deg) !important;
}

/* ============================================================
   CONTENT – GENERAL
   ============================================================ */
.education-content {
    padding: 90px 0;
    background: var(--vp-white);
}

.education-content .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}

/* ============================================================
   HERO INTRO WITH BUTTONS
   ============================================================ */
.education-hero {
    padding-bottom: 60px;
    border-bottom: 1px solid rgba(184, 134, 38, 0.15);
    margin-bottom: 60px;
}

.education-hero .hero-title {
    font-family: 'Playfair Display', serif;
    font-size: 40px;
    font-weight: 600;
    color: var(--vp-brown-deep);
    margin-bottom: 24px;
    text-align: center;
    line-height: 1.3;
}

.education-hero .hero-desc {
    font-size: 17px;
    line-height: 1.9;
    color: var(--vp-gray-text);
    text-align: justify;
    text-align-last: center;
    max-width: 900px;
    margin: 0 auto 35px;
}

.education-hero .hero-buttons {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.education-hero .btn-gold {
    display: inline-block;
    background: var(--vp-gold);
    color: var(--vp-white);
    padding: 14px 36px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    transition: var(--transition-smooth);
    box-shadow: 0 4px 20px rgba(184, 134, 38, 0.3);
}

.education-hero .btn-gold:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(184, 134, 38, 0.45);
}

.education-hero .btn-outline {
    display: inline-block;
    background: transparent;
    color: var(--vp-brown-deep);
    padding: 14px 36px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    border: 2px solid var(--vp-gold);
    transition: var(--transition-smooth);
}

.education-hero .btn-outline:hover {
    background: var(--vp-gold);
    color: var(--vp-white);
    border-color: transparent;
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(184, 134, 38, 0.25);
}

/* ============================================================
   STATS GRID (4 columns)
   ============================================================ */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    margin: 40px 0 80px;
}

.stat-item {
    background: var(--vp-cream-bg);
    border-radius: 16px;
    padding: 35px 20px;
    text-align: center;
    border: 1px solid rgba(184, 134, 38, 0.12);
    transition: var(--transition-smooth);
}

.stat-item:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-soft);
    background: var(--vp-white);
}

.stat-item .stat-number {
    font-family: 'Playfair Display', serif;
    font-size: 46px;
    font-weight: 800;
    color: var(--vp-gold);
    display: block;
    line-height: 1.1;
    margin-bottom: 8px;
}

.stat-item .stat-label {
    font-size: 13px;
    color: var(--vp-brown-deep);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    line-height: 1.4;
}

/* ============================================================
   MINISTRY CARDS (3 columns)
   ============================================================ */
.ministry-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    margin-top: 20px;
}

.ministry-card {
    background: var(--vp-white);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: var(--shadow-soft);
    border: 1px solid rgba(184, 134, 38, 0.1);
    transition: var(--transition-smooth);
    display: flex;
    flex-direction: column;
}

.ministry-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-hover);
}

.ministry-card .card-image {
    aspect-ratio: 16 / 11;
    overflow: hidden;
    background-color: var(--vp-brown-deep);
}

.ministry-card .card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
}

.ministry-card:hover .card-image img {
    transform: scale(1.06);
}

.ministry-card .card-body {
    padding: 28px 24px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.ministry-card .card-body h3 {
    font-size: 22px;
    font-weight: 700;
    color: var(--vp-brown-deep);
    margin-bottom: 14px;
    line-height: 1.4;
}

.ministry-card .card-body p {
    font-size: 15px;
    line-height: 1.8;
    color: var(--vp-gray-text);
    text-align: justify;
}

/* ============================================================
   SILVER JUBILEE SECTION
   ============================================================ */
.jubilee-section {
    background: var(--vp-cream-bg);
    padding: 90px 0;
}

.jubilee-section .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}

.jubilee-section .jubilee-desc {
    font-size: 19px;
    text-align: center;
    color: var(--vp-brown-medium);
    max-width: 800px;
    margin: -10px auto 40px;
    font-weight: 500;
    line-height: 1.7;
}

.jubilee-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    max-width: 900px;
    margin: 0 auto;
}

.jubilee-stat {
    background: var(--vp-white);
    border-radius: 16px;
    padding: 35px 24px;
    text-align: center;
    box-shadow: var(--shadow-soft);
    border-top: 4px solid var(--vp-gold);
    transition: var(--transition-smooth);
}

.jubilee-stat:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
}

.jubilee-stat .stat-number {
    font-family: 'Playfair Display', serif;
    font-size: 44px;
    font-weight: 800;
    color: var(--vp-gold);
    display: block;
    margin-bottom: 6px;
}

.jubilee-stat .stat-label {
    font-size: 14px;
    color: var(--vp-gray-text);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* ============================================================
   RESPONSIVE DESIGN TIMELINE
   ============================================================ */
@media (max-width: 1024px) {
    .title-banner h1 {
        font-size: 40px;
    }

    .section-header h2 {
        font-size: 34px;
    }

    .education-hero .hero-title {
        font-size: 36px;
    }

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .ministry-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }
}

@media (max-width: 768px) {
    .title-banner {
        padding: 60px 0;
    }

    .title-banner h1 {
        font-size: 32px;
    }

    .section-header h2 {
        font-size: 28px;
    }

    .education-hero .hero-title {
        font-size: 28px;
    }

    .education-content {
        padding: 60px 0;
    }

    .jubilee-section {
        padding: 60px 0;
    }

    .ministry-grid {
        grid-template-columns: 1fr;
    }

    .jubilee-stats {
        grid-template-columns: 1fr;
        gap: 20px;
        max-width: 400px;
    }

    .education-hero .hero-buttons {
        flex-direction: column;
        width: 100%;
        max-width: 320px;
        margin: 0 auto;
    }

    .education-hero .btn-gold,
    .education-hero .btn-outline {
        display: block;
        text-align: center;
        width: 100%;
    }
}

@media (max-width: 480px) {
    .title-banner h1 {
        font-size: 26px;
    }

    .section-header h2 {
        font-size: 24px;
    }

    .education-hero .hero-title {
        font-size: 24px;
    }

    .stats-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .stat-item {
        padding: 25px 16px;
    }

    .stat-item .stat-number {
        font-size: 38px;
    }
}
</style>

<!-- ============================================================
   TITLE BANNER
   ============================================================ -->
<section class="title-banner">
    <div class="container-fluid">
        <h1 data-aos="fade-down" data-aos-duration="900" data-aos-easing="ease-out-cubic">Our <span class="gold-text">Education</span></h1>
        <div class="banner-btn-group" data-aos="fade-up" data-aos-duration="900" data-aos-delay="200" data-aos-easing="ease-out-cubic">
            <a href="javascript:void(0)" class="cus-btn nav-link" data-page="join_us/join_us">
                <span class="btn-text">Join Us</span>
            </a>
            <a href="javascript:void(0)" class="cus-btn nav-link" data-page="donate/donate">
                <span class="btn-text">Donate</span>
            </a>
        </div>
    </div>
</section>

<div class="education-wrapper">

    <!-- ============================================================
     HERO / INTRO & ESSENTIAL SECTIONS
     ============================================================ -->
    <section class="education-content">
        <div class="container">

            <div class="section-header">
                <div class="eyebrow" data-aos="fade-down" data-aos-duration="700" data-aos-easing="ease-out-sine">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Our Education
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2 data-aos="fade-up" data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-out-cubic">Enlightening Young Minds Through Passionist Education</h2>
                <div class="divider" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="200">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <div class="education-hero" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300" data-aos-easing="ease-out-sine">
                <p class="hero-desc">For over 44 years, Indian Passionists have been committed to quality education,
                    serving the crucified ones of today through compassionate teaching and holistic formation.</p>
                <div class="hero-buttons" data-aos="fade-up" data-aos-duration="700" data-aos-delay="450">
                    <a href="javascript:void(0)" class="nav-link btn-gold" data-page="donate/donate">Support Our Schools</a>
                    
                </div>
            </div>

            <!-- ============================================================
            STATS SECTOR
            ============================================================ -->
            <div class="section-header">
                <div class="eyebrow" data-aos="fade-down" data-aos-duration="700" data-aos-easing="ease-out-sine">
                    <span class="line"></span>
                    <span class="cross">&dagger;</span>
                    Our Impact
                    <span class="cross">&dagger;</span>
                    <span class="line"></span>
                </div>
                <h2 data-aos="fade-up" data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-out-cubic">Educational Impact Across India</h2>
                <div class="divider" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="200">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-item" data-aos="flip-left" data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-out-cubic">
                    <span class="stat-number">3</span>
                    <span class="stat-label">Educational Institutions</span>
                </div>
                <div class="stat-item" data-aos="flip-left" data-aos-duration="800" data-aos-delay="200" data-aos-easing="ease-out-cubic">
                    <span class="stat-number">434+</span>
                    <span class="stat-label">Students Served</span>
                </div>
                <div class="stat-item" data-aos="flip-left" data-aos-duration="800" data-aos-delay="300" data-aos-easing="ease-out-cubic">
                    <span class="stat-number">28</span>
                    <span class="stat-label">Years of Excellence</span>
                </div>
                <div class="stat-item" data-aos="flip-left" data-aos-duration="800" data-aos-delay="400" data-aos-easing="ease-out-cubic">
                    <span class="stat-number">100%</span>
                    <span class="stat-label">Focus on the Poor</span>
                </div>
            </div>

            <!-- ============================================================
            OUR EDUCATIONAL MINISTRIES CARDS
            ============================================================ -->
            <div class="section-header" style="margin-top:20px;">
                <div class="eyebrow" data-aos="fade-down" data-aos-duration="700" data-aos-easing="ease-out-sine">
                    <span class="line"></span>
                    <span class="cross">&dagger;</span>
                    Our Ministries
                    <span class="cross">&dagger;</span>
                    <span class="line"></span>
                </div>
                <h2 data-aos="fade-up" data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-out-cubic">Our Educational Ministries</h2>
                <p class="sub" data-aos="fade-up" data-aos-duration="700" data-aos-delay="200">Serving the crucified through quality education and formation</p>
                <div class="divider" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="300">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <div class="ministry-grid">

                <!-- St. Gemma School -->
                <div class="ministry-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-out-cubic">
                    <div class="card-image">
                        <img src="../../assets/images/communities/place4.jpg" alt="St. Gemma School, Tamil Nadu">
                    </div>
                    <div class="card-body">
                        <h3>St. Gemma School, Tamil Nadu</h3>
                        <p>Established in 1996 in Randham Korattur, this English medium school serves 434 students from
                            57 poor villages. Government recognized since 2005, it provides quality education to
                            children who were previously wandering and grazing cattle.</p>
                    </div>
                </div>

                <!-- St. Mary's School -->
                <div class="ministry-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="250" data-aos-easing="ease-out-cubic">
                    <div class="card-image">
                        <img src="../../assets/images/communities/mary.jpg" alt="St. Mary's School, Manipur">
                    </div>
                    <div class="card-body">
                        <h3>St. Mary's School, Manipur</h3>
                        <p>Started in 2022 in remote Peh Village, we took over this village-run school to improve
                            educational standards. Located two hours from the nearest parish, it serves a community
                            hungry for quality Catholic education.</p>
                    </div>
                </div>

                <!-- Seminary Formation -->
                <div class="ministry-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400" data-aos-easing="ease-out-cubic">
                    <div class="card-image">
                        <img src="../../assets/images/communities/place10.jpg" 
                            alt="Seminary Formation">
                    </div>
                    <div class="card-body">
                        <h3>Seminary Formation</h3>
                        <p>St. Gabriel's Minor Seminary at Ashram J.X.P and Jeevadhama Theologate provide comprehensive
                            priestly formation, combining academic excellence with deep Passionist spirituality and
                            community life.</p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- ============================================================
    SILVER JUBILEE SECTION
    ============================================================ -->
    <section class="jubilee-section">
        <div class="container">

            <div class="section-header">
                <div class="eyebrow" data-aos="fade-down" data-aos-duration="700" data-aos-easing="ease-out-sine">
                    <span class="line"></span>
                    <span class="cross">&dagger;</span>
                    Silver Jubilee
                    <span class="cross">&dagger;</span>
                    <span class="line"></span>
                </div>
                <h2 data-aos="fade-up" data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-out-cubic">Transforming Lives Through Education</h2>
                <p class="sub" data-aos="fade-up" data-aos-duration="700" data-aos-delay="200">Our Silver Jubilee Legacy</p>
                <div class="divider" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="300">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <div class="jubilee-desc" data-aos="fade-up" data-aos-duration="800" data-aos-delay="150" data-aos-easing="ease-out-sine">
                25 years of educational excellence in India's most remote and neglected communities
            </div>

            <div class="jubilee-stats">
                <div class="jubilee-stat" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-out-cubic">
                    <span class="stat-number">57</span>
                    <span class="stat-label">Villages Served</span>
                </div>
                <div class="jubilee-stat" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="250" data-aos-easing="ease-out-cubic">
                    <span class="stat-number">25</span>
                    <span class="stat-label">Years of Service</span>
                </div>
                <div class="jubilee-stat" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="400" data-aos-easing="ease-out-cubic">
                    <span class="stat-number">1000+</span>
                    <span class="stat-label">Lives Transformed</span>
                </div>
            </div>

        </div>
    </section>

</div>

<!-- AOS - Animate On Scroll Library -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({
        once: true,
        mirror: false,
        offset: 80,
        duration: 800,
        easing: 'ease-out-cubic'
    });
</script>