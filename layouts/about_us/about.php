<?php
/**
 * Template Name: About Us Page
 * Description: Custom about page for the Passionist St. Thomas Vice-Province.
 */
// Include your theme's header
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* ============================================================
   ROOT VARIABLES (shared across all pages)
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
    --shadow-soft: rgba(0, 0, 0, 0.25) 0px 14px 28px, rgba(0, 0, 0, 0.22) 0px 10px 10px;
    --shadow-hover: rgba(0, 0, 0, 0.25) 0px 14px 28px, rgba(0, 0, 0, 0.22) 0px 10px 10px;
    --transition-smooth: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);

    /* Unified box shadow across the page */
    --vp-heavy-shadow: rgba(0, 0, 0, 0.25) 0px 14px 28px, rgba(0, 0, 0, 0.22) 0px 10px 10px;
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
    overflow: clip;
}

.about-wrapper h1,
.about-wrapper h2,
.about-wrapper h3 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
   TITLE BANNER (shared)
   ============================================================ */
.title-banner {
    padding: 60px 0;
    text-align: center;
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
   SECTION HEADER (shared)
   ============================================================ */
.section-header {
    text-align: center;
    margin-bottom: 48px;
}

.section-header .eyebrow {
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    letter-spacing: 4px;
    font-weight: 600;
    color: #c9a45c;
    text-transform: uppercase;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.section-header .eyebrow .line {
    width: 40px;
    height: 1px;
    background: #c9a45c;
}

.section-header .eyebrow .cross {
    font-size: 18px;
}

.section-header h2 {
    font-size: 27px;
    color: var(--vp-brown-deep);
    font-weight: 600;
    margin-bottom: 20px;
    letter-spacing: -0.5px;
    margin-top: 20px;
}

.section-header .divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    align-items: center;
}

.section-header .divider .bar {
    width: 60px;
    height: 1px;
    background: #c9a45c;
    border-radius: 2px;
}

.section-header .divider .dot {
    width: 6px  !important;
    height: 6px !important;
    background: #c9a45c;
    transform: rotate(45deg) !important;
}

/* ============================================================
   ABOUT GRID – image left, text right
   ============================================================ */
.about-split-section {
    padding: 80px 0 60px;
    background: var(--vp-white);
}

.about-split-section .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.about-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    align-items: center;
}

.about-image-col {
    display: flex;
    justify-content: center;
    align-items: center;
}

.about-feature-img {
    width: 100%;
    max-width: 500px;
    height: auto;
    border-radius: 16px;
    box-shadow: var(--shadow-soft);
    border: 1px solid rgba(201, 164, 92, 0.15);
    transition: var(--transition-smooth);
}

.about-feature-img:hover {
    box-shadow: var(--shadow-hover);
    transform: scale(1.01);
}

.about-content-col {
    display: flex;
    flex-direction: column;
}

.about-content-col .section-header {
    text-align: left;
    margin-bottom: 20px;
}



.about-content-col p {
    font-size: 17px;
    /* line-height: 1.9; */
    color: var(--vp-gray-text);
    margin-bottom: 20px;
    text-align: justify;
}

.about-content-col .highlight-text {
    font-size: 16px;
    font-weight: 500;
    color: var(--vp-brown-deep);
    /* line-height: 1.5; */
    border-left: 4px solid var(--vp-gold);
    padding-left: 20px;
    margin-bottom: 20px;
    margin-top: 20px;
    text-align: justify;
}

/* ============================================================
   NEW ADDED SECTIONS STYLING
   ============================================================ */
.about-new-section {
    padding: 40px 0;
    background: #cdbb9b;
}

.about-new-section.white-bg {
    background: var(--vp-white);
}


.about-new-section:not(.white-bg) .section-header .eyebrow {
    color: #855503;
}

.about-new-section:not(.white-bg) .section-header .eyebrow .line {
    background: #855503;
}

.about-new-section:not(.white-bg) .section-header .divider .bar,
.about-new-section:not(.white-bg) .section-header .divider .dot {
    background: #855503;
}

/* Background */
.about-split-section .section-header .eyebrow,
.about-new-section.white-bg .section-header .eyebrow {
    color: #c9a84c;
}

.about-split-section .section-header .eyebrow .line,
.about-new-section.white-bg .section-header .eyebrow .line {
    background: #c9a84c;
}

.about-split-section .section-header .divider .bar,
.about-split-section .section-header .divider .dot,
.about-new-section.white-bg .section-header .divider .bar,
.about-new-section.white-bg .section-header .divider .dot {
    background: #c9a84c;
}

.about-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Mission & Values Layout — merged into a single card */
.mission-values-card {
    background: var(--vp-white);
    padding: 40px;
    border-radius: 16px;
    box-shadow: var(--vp-heavy-shadow);
    border: 1px solid rgba(201, 164, 92, 0.1);
    margin-top: 20px;
}

.mission-values-card h3 {
    font-size: 26px;
    color: var(--vp-brown-deep);
    margin-bottom: 20px;
    border-bottom: 2px solid var(--vp-gold-light);
    padding-bottom: 10px;
}

.mission-values-card > p {
    font-size: 16px;
    line-height: 1.8;
    color: var(--vp-gray-text);
    margin-bottom: 28px;
}

.values-inner-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px 28px;
}

.value-item {
    margin-bottom: 0;
}

.value-item h4 {
    font-size: 17px;
    color: var(--vp-brown-medium);
    font-weight: 600;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.value-item h4 i {
    color: var(--vp-gold);
    font-size: 14px;
}

.value-item p {
    font-size: 15px;
    line-height: 1.6;
    color: var(--vp-gray-text);
    padding-left: 24px;
}

/* Impact Counters Layout */
.impact-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
    margin-top: 20px;
}

.impact-card {
    background: var(--vp-white);
    padding: 35px 25px;
    border-radius: 16px;
    text-align: center;
    box-shadow: var(--vp-heavy-shadow);
    border-top: 4px solid var(--vp-gold);
    transition: var(--transition-smooth);
}

.impact-card:hover {
    transform: translateY(-5px);
}

.impact-number {
    font-family: 'Libre Baskerville', serif;
    font-size: 36px;
    font-weight: 700;
    background: #c9a45c;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 10px;
    display: block;
}

.impact-title {
    font-size: 16px;
    font-weight: 600;
    color: var(--vp-brown-deep);
    margin-bottom: 12px;
}

.impact-desc {
    font-size: 14px;
    line-height: 1.6;
    color: var(--vp-gray-text);
}

/* Leadership & Formation Layout */
.leadership-box {
    background: var(--vp-white, #ffffff);
    padding: 45px 40px;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
    margin-top: 20px;
    text-align: center;
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(201, 164, 92, 0.15);
    border-top: 5px solid var(--vp-gold, #c9a45c);
    transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.4s ease;
}

.leadership-text {
    font-size: 16.5px;
    font-style: italic;
    color: var(--vp-brown-deep, #2c1810);
    line-height: 1.75;
    max-width: 850px;
    margin: 0 auto;
}

.leadership-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    margin-top: 30px;
    padding-top: 28px;
    border-top: 1px solid rgba(201, 164, 92, 0.28);
    align-items: center;
}

.leader-stat-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.leader-stat-item .stat-num {
    font-family: 'Playfair Display', 'Libre Baskerville', 'Trajan Pro', Georgia, serif;
    font-size: 42px;
    font-weight: 700;
    color: #c9a45c;
    line-height: 1.1;
    margin-bottom: 8px;
    display: block;
    letter-spacing: -0.5px;
}

.leader-stat-item .stat-label {
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #2c1810;
    display: block;
    line-height: 1.3;
}


/* ----- Responsive: stack on tablets & mobiles ----- */
@media (max-width: 991px) {
    .about-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    .about-feature-img {
        max-width: 400px;
    }

    .about-content-col .section-header {
        text-align: center !important;
    }

    .about-content-col .eyebrow {
        justify-content: center !important;
    }

    .about-content-col .divider {
        justify-content: center !important;
    }

    .values-inner-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .impact-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }

    .title-banner h1 {
        font-size: 34px;
    }
}

@media (max-width: 768px) {
    .about-split-section {
        padding: 50px 0 40px;
    }

    .about-new-section {
        padding: 50px 0;
    }

    .title-banner {
        padding: 40px 0;
    }

    .title-banner h1 {
        font-size: 28px;
    }

    .mission-values-card {
        padding: 28px 20px;
        margin-top: 30px;
    }

    .mission-values-card h3 {
        font-size: 22px;
    }

    .leadership-box {
        padding: 30px 20px;
    }

    .leadership-text {
        font-size: 16px;
        line-height: 1.7;
        margin-bottom: 25px;
    }

    .impact-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .impact-card {
        padding: 24px 14px;
        border-radius: 14px;
    }

    .impact-number {
        font-size: 32px;
        margin-bottom: 6px;
    }

    .impact-title {
        font-size: 14px;
        margin-bottom: 8px;
    }

    .impact-desc {
        font-size: 12px;
        line-height: 1.5;
    }

    .leadership-stats {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .about-content-col p,
    .about-content-col .highlight-text {
        text-align: left;
    }
}

@media (max-width: 480px) {
    .about-container,
    .about-split-section .container,
    .title-banner .container-fluid {
        padding: 0 15px;
    }

    .title-banner h1 {
        font-size: 22px;
        letter-spacing: 1px;
    }

    .about-content-col p {
        font-size: 15px;
    }

    .about-content-col .highlight-text {
        font-size: 15px;
        padding-left: 14px;
        margin-bottom: 20px;
    }

    .section-header h2 {
        font-size: 22px;
    }

    .section-header .eyebrow {
        font-size: 12px;
        letter-spacing: 2px;
    }

    .section-header .eyebrow .line {
        width: 25px;
    }

    .mission-values-card {
        padding: 20px 15px;
    }

    .mission-values-card h3 {
        font-size: 20px;
    }

    .value-item h4 {
        font-size: 15px;
    }

    .value-item p {
        padding-left: 0;
        margin-top: 4px;
        font-size: 14px;
    }

    .impact-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .impact-card {
        padding: 20px 10px;
    }

    .impact-number {
        font-size: 28px;
    }

    .impact-title {
        font-size: 13px;
    }

    .impact-desc {
        font-size: 11px;
    }

    .leader-stat-item .stat-num {
        font-size: 32px;
    }

    .leader-stat-item .stat-label {
        font-size: 13px;
    }
}

@media (max-width: 380px) {
    .impact-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .impact-card {
        padding: 22px 16px;
    }

    .impact-number {
        font-size: 32px;
    }

    .impact-title {
        font-size: 15px;
    }

    .impact-desc {
        font-size: 13px;
    }
}
</style>

<div class="about-wrapper">

    <!-- ===== TITLE BANNER ===== -->
    <section class="title-banner" data-aos="fade-down">
        <div class="container-fluid">
            <h1>About Us</h1>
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

    <!-- ===== SINGLE SECTION: CHARISM & HISTORY (image left, text right) ===== -->
    <section class="about-split-section">
        <div class="container">
            <div class="about-grid">
                <!-- Left Column: Image -->
                <!-- Left Column: Image, Caption, and Button Container -->
                <div class="about-image-col" data-aos="fade-right">
                    <div
                        style="display: flex; flex-direction: column; align-items: center; text-align: center; width: 100%; max-width: 500px;">

                        <!-- The Image with your golden shadow -->
                        <img src="../../assets/images/about_us/St. Paul of the cross with Mother Mary.png" alt="INRI - Jesu XPI Passio"
                            class="about-feature-img"
                            style="box-shadow: rgba(0, 0, 0, 0.25) 0px 14px 28px, rgba(0, 0, 0, 0.22) 0px 10px 10px; margin-bottom: 25px; width: 100%; height: auto;">
                    </div>
                </div>

                <!-- Right Column: All Content -->
                <div class="about-content-col" data-aos="fade-left">
                    <div class="section-header">
                        <div class="eyebrow">
                            <span class="line"></span>
                            <span class="cross">†</span>
                            Passionist Charism
                            <span class="cross">†</span>
                            <span class="line"></span>
                        </div>
                        <h2 >Called to Keep Alive the Memory of the Passion</h2>
                        <div class="divider">
                            <span class="bar"></span>
                            <span class="dot"></span>
                            <span class="bar"></span>
                        </div>
                    </div>

                    <p class="highlight-text">
                        We are a religious congregation dedicated to preaching and teaching God's love through the Cross
                        of Christ, serving the poorest and most marginalized in Indian society.
                    </p>

                    <p><strong>Our Journey in India</strong></p>

                    <p>
                        In 1981, at the urging of St. Mother Teresa, the first Passionist missionaries arrived in
                        Cochin, Kerala. Frs. Walter Kaelin and Philip Smith established our first community, Ashram
                        J.X.P., blessed on May 27, 1981.
                    </p>

                    <p>
                        Over four decades, we have grown from a single community to the St. Thomas Vice-Province,
                        serving across Kerala, Tamil Nadu, Manipur, and Madhya Pradesh through parishes, schools,
                        retreat centers, and formation houses.
                    </p>

                    <p>
                        Today, we continue St. Paul of the Cross's mission, reaching out with compassion to those who
                        suffer, keeping alive the memory of Christ's Passion through community life, prayer, and service
                        to the crucified ones of our time.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== NEW SECTION: MISSION AND PASSIONIST VALUES (single merged card) ===== -->
    <section class="about-new-section">
        <div class="about-container">
            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Our Core Identity
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Our Mission and Passionist Values</h2>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
                <p
                    style="max-width: 700px; margin: 20px auto 0; font-size: 16px; color: var(--vp-gray-text); line-height: 1.6;">
                    Rooted in the spirituality of St. Paul of the Cross, we live as a family of priests, brothers, and
                    laity committed to serving the crucified ones of today.
                </p>
            </div>

            <!-- Single merged card: Sacred Mission + Core Passionist Values -->
            <div class="mission-values-card" data-aos="fade-up">
                <h3>Our Sacred Mission</h3>
                <p>We reach out with compassion to the crucified of today, keeping alive the memory of the Passion
                    through community life, prayer, ministry of Word and Sacraments, enlightening young minds, care
                    for creation, and service to the needy.</p>

                <div class="values-inner-grid">
                    <div class="value-item">
                        <h4><i class="fa-solid fa-cross"></i> Passion-Centered Spirituality</h4>
                        <p>Meditation on Christ's Passion as the path to holiness and understanding God's love</p>
                    </div>

                    <div class="value-item">
                        <h4><i class="fa-solid fa-users"></i> Community Life</h4>
                        <p>Living together in faith communities that enrich and nourish our apostolic work</p>
                    </div>

                    <div class="value-item">
                        <h4><i class="fa-solid fa-hand-holding-heart"></i> Service to the Crucified</h4>
                        <p>Reaching out with compassion to those who suffer in today's world</p>
                    </div>

                    <div class="value-item">
                        <h4><i class="fa-solid fa-dove"></i> Prayer and Contemplation</h4>
                        <p>Deep prayer life rooted in solitude, abstinence, and mystical tradition</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== NEW SECTION: OUR IMPACT ACROSS INDIA ===== -->
    <section class="about-new-section white-bg">
        <div class="about-container">
            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Our Ministry
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Our Impact Across India</h2>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <div class="impact-grid">
                <!-- Stat 1 -->
                <div class="impact-card" data-aos="fade-up">
                    <span class="impact-number">44+</span>
                    <div class="impact-title">Years of Service</div>
                    <div class="impact-desc">Decades of faithful ministry since our arrival in India in 1981, growing
                        from a single community to a thriving Vice-Province serving diverse populations.</div>
                </div>

                <!-- Stat 2 -->
                <div class="impact-card" data-aos="fade-up" data-aos-delay="100">
                    <span class="impact-number">10</span>
                    <div class="impact-title">Active Communities</div>
                    <div class="impact-desc">From seminaries and parishes to schools and retreat centers, each community
                        serves unique needs while maintaining our Passionist charism and mission.</div>
                </div>

                <!-- Stat 3 -->
                <div class="impact-card" data-aos="fade-up" data-aos-delay="200">
                    <span class="impact-number">434</span>
                    <div class="impact-title">Students Educated</div>
                    <div class="impact-desc">Children from 57 poor villages receive quality education at St. Gemma
                        School, breaking cycles of poverty through learning and faith formation.</div>
                </div>

                <!-- Stat 4 -->
                <div class="impact-card" data-aos="fade-up" data-aos-delay="300">
                    <span class="impact-number">430</span>
                    <div class="impact-title">Parish Families</div>
                    <div class="impact-desc">Fishing families in Munambam receive pastoral care and spiritual guidance
                        through our dedicated parish ministry at Our Lady of Velankanny Church.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== NEW SECTION: LEADERSHIP & FORMATION ===== -->
    <section class="about-new-section">
        <div class="about-container">
            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Governance
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Leadership and Formation in the Passionist Tradition</h2>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <div class="leadership-box" data-aos="fade-up">
                <p class="leadership-text">
                    Under the guidance of Rev. Fr. Thomas Anamattathil C.P. and his council, we continue the legacy of
                    St. Paul of the Cross through dedicated formation and ministry.
                </p>

                <div class="leadership-stats">
                    <div class="leader-stat-item">
                        <span class="stat-num">5</span>
                        <span class="stat-label">Formation Houses</span>
                    </div>
                    <div class="leader-stat-item">
                        <span class="stat-num">4 yearsyt</span>
                        <span class="stat-label">Leadership Term</span>
                    </div>
                    <div class="leader-stat-item">
                        <span class="stat-num">4</span>
                        <span class="stat-label">Council Members</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>