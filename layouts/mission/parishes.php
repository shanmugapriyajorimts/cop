<?php
/**
 * Template Name: Our Parishes
 * Description: Modern, responsive page celebrating our vibrant parish communities of faith.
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
        ROOT VARIABLES (Matching Founder Page Design Tokens)
    ============================================================ */
:root {
    --vp-brown-deep: #2c1810;
    --vp-gold: #c9a45c;
    --vp-gold-light: #e8d5a8;
    --vp-gold-gradient: linear-gradient(135deg, #c9a45c 0%, #e8d5a8 50%, #c9a45c 100%);
    --vp-cream-bg: #f8f4ec;
    --vp-white: #ffffff;
    --vp-dark-text: #1a1a1a;
    --vp-gray-text: #6b6b6b;
    --shadow-soft: 0 15px 45px rgba(44, 24, 16, 0.06);
    --shadow-hover: 0 30px 80px rgba(44, 24, 16, 0.15);
    --transition-smooth: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.parishes-body-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
    overflow-x: hidden;
    padding-bottom: 100px;
}

.parishes-body-wrapper h2,
.parishes-body-wrapper h3,
.parishes-body-wrapper h4 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
        CONTAINER & UTILITY
    ============================================================ */
.container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}

/* ============================================================
        TITLE HERO BANNER
    ============================================================ */
.title-banner {
    padding: 70px 20px;
    text-align: center;
    background-color: var(--vp-brown-deep);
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
        SECTION HEADER
    ============================================================ */
.section-header {
    text-align: center;
    margin-bottom: 56px;
}

.section-header .eyebrow {
    font-size: 13px;
    letter-spacing: 5px;
    font-weight: 600;
    color: #c9a84c;
    text-transform: uppercase;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-bottom: 20px;
}

.section-header .eyebrow .line {
    width: 40px;
    height: 1px;
    background: #c9a84c;
}

.section-header .eyebrow .cross {
    font-size: 18px;
    color: var(--vp-gold);
}

.section-header h2 {
    font-size: 42px;
    color: var(--vp-brown-deep);
    font-weight: 800;
    margin-bottom: 20px;
    letter-spacing: -0.5px;
}

.section-header .sub {
    font-size: 15px;
    color: var(--vp-gray-text);
    max-width: 800px;
    margin: 0 auto 20px;
    line-height: 1.8;
}

.section-header .divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-bottom: 20px;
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
        PARISHES CORE CONTAINER DISPLAY
    ============================================================ */
.parishes-showcase {
    padding: 40px 0 20px;
}

.parishes-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

.parish-card {
    background: var(--vp-white);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--shadow-soft);
    border: 1px solid rgba(201, 164, 92, 0.15);
    transition: var(--vp-transition-smooth);
    display: flex;
    flex-direction: column;
}

.parish-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-hover);
    border-color: rgba(201, 164, 92, 0.4);
}

.parish-image-frame {
    position: relative;
    width: 100%;
    padding-top: 66.67%;
    /* Classic 3:2 Aspect Ratio */
    background-color: var(--vp-cream-bg);
    overflow: hidden;
}

.parish-image-frame img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
}

.parish-card:hover .parish-image-frame img {
    transform: scale(1.05);
}

.parish-details-content {
    padding: 24px;
    text-align: center;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 12px;
}

.parish-title-label {
    font-size: 18px;
    color: var(--vp-brown-deep);
    font-weight: 700;
    line-height: 1.5;
}

.parish-footer-info {
    font-size: 13px;
    color: var(--vp-gold);
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

/* ============================================================
        RESPONSIVE BREAKPOINTS
    ============================================================ */
@media (max-width: 1024px) {
    .parishes-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }

    .section-header h2 {
        font-size: 36px;
    }
}

@media (max-width: 768px) {
    .title-banner {
        padding: 50px 20px;
    }

    .title-banner h1 {
        font-size: 34px;
    }

    .section-header h2 {
        font-size: 28px;
    }

    .parishes-grid {
        grid-template-columns: 1fr;
        max-width: 480px;
        margin: 0 auto;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0 16px;
    }

    .section-header h2 {
        font-size: 24px;
    }

    .parish-title-label {
        font-size: 16px;
    }
}
</style>

<div class="parishes-body-wrapper">

    <!-- HERO TITLE BANNER -->
    <section class="title-banner">
        <div class="container-fluid">
            <h1 data-aos="fade-down" data-aos-duration="900" data-aos-easing="ease-out-cubic">OUR <span class="gold-text">PARISHES</span></h1>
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

    <!-- CONTENT DISPLAY SECTION -->
    <section class="parishes-showcase">
        <div class="container">

            <!-- SECTION HEADER -->
            <div class="section-header">
                <div class="eyebrow" data-aos="fade-down" data-aos-duration="700" data-aos-easing="ease-out-sine">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Our Communities
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2 data-aos="fade-up" data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-out-cubic">Vibrant Communities of Faith</h2>
                <div class="divider" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="200">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
                <p class="sub" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300" data-aos-easing="ease-out-sine">
                    Our parishes are vibrant communities of faith where people come together to worship, grow
                    spiritually, and serve one another in the spirit of the Passion of Christ. Rooted in the Passionist
                    charism, each parish is committed to proclaiming the Gospel, celebrating the sacraments, fostering
                    Christian values, and reaching out with compassion to those in need. We invite you to explore our
                    parish communities and become part of a journey of faith, hope, and love.
                </p>
                <!-- <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div> -->
            </div>

            <!-- THREE CHURCH SHOWCASE GRID -->
            <div class="parishes-grid">

                <!-- Parish Card 1 -->
                <article class="parish-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-out-cubic">
                    <div class="parish-image-frame">
                        <img src="../../assets/images/communities/place5.jpg"
                            alt="Our Lady of Velankanni Church, Randham">
                    </div>
                    <div class="parish-details-content">
                        <h3 class="parish-title-label">Our Lady of Velankanni Church, Randham, Korattur, TamilNadu</h3>
                        <div class="parish-footer-info">
                            <i class="fa-regular fa-calendar-days"></i> Constituted on 24 July 1996
                        </div>
                    </div>
                </article>

                <!-- Parish Card 2 -->
                <article class="parish-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="250" data-aos-easing="ease-out-cubic">
                    <div class="parish-image-frame">
                        <img src="../../assets/images/communities/manipor.jpeg" alt="St. Mary's Catholic Church, Peh">
                    </div>
                    <div class="parish-details-content">
                        <h3 class="parish-title-label">St. Mary's Catholic Church, Peh, Ukrul, Manipur</h3>
                        <div class="parish-footer-info">
                            <i class="fa-solid fa-location-dot"></i> Mission Community
                        </div>
                    </div>
                </article>

                <!-- Parish Card 3 -->
                <article class="parish-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400" data-aos-easing="ease-out-cubic">
                    <div class="parish-image-frame">
                        <img src="../../assets/images/communities/place.jpg" alt=" Our Lady of Velankanni, Palliport">
                    </div>
                    <div class="parish-details-content">
                        <h3 class="parish-title-label">Our Lady of Velankanni, Palliport, Kerala</h3>
                        <div class="parish-footer-info">
                            <i class="fa-solid fa-location-dot"></i> Parish Community
                        </div>
                    </div>
                </article>

            </div>

        </div>
    </section>

</div>

<!-- AOS - Animate On Scroll Library -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({
        once: true,        /* Animation fires only once as you scroll down */
        mirror: false,     /* No re-animation on scroll up */
        offset: 80,        /* Trigger animation 80px before element enters viewport */
        duration: 800,     /* Default animation duration */
        easing: 'ease-out-cubic'
    });
</script>