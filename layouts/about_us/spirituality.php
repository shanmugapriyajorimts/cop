<?php
/**
 * Template Name: Spirituality Page
 * Description: Full-width heading with card grid layout - no image, no banner image.
 */
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700;900&family=Playfair+Display:wght@600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap"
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
        --vp-gold-light: #d4a84a;
        --vp-gold-gradient: linear-gradient(135deg, #c9a45c 0%, #e8d5a8 50%, #c9a45c 100%);
        --vp-cream-bg: #f8f4ec;
        --vp-white: #ffffff;
        --vp-dark-text: #1a1a1a;
        --vp-gray-text: #6b6b6b;
        --transition-smooth: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .spirituality-body-wrapper {
        font-family: 'Poppins', sans-serif;
        background-color: var(--vp-white);
        color: var(--vp-dark-text);
        overflow-x: hidden;
    }

    /* Match Founder page: headings use Playfair Display, body stays Poppins */
    .spirituality-body-wrapper h2,
    .spirituality-body-wrapper h3,
    .spirituality-body-wrapper h4 {
        font-family: 'Playfair Display', serif;
    }

    /* ============================================================
       TITLE BANNER (matches aboutus page exactly)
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
        font-weight: 700;
        font-size: 44px;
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
       MAIN SECTION
       ============================================================ */
    .spirituality-main {
        padding: 40px 0 100px;
        background: var(--vp-white);
    }

    .spirituality-main .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* ---- Full width layout ---- */
    .sp-layout {
        display: flex;
        justify-content: center;
    }

    /* ============================================================
       CONTENT WRAPPER — centered with max width
       ============================================================ */
    .sp-content {
        max-width: 900px;
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 28px;
    }

    /* Heading block — eyebrow + big heading + sub + divider */
    .sp-section-header {
        margin-bottom: 8px;
        text-align: center;
    }

    .sp-eyebrow {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        font-size: 13px;
        letter-spacing: 5px;
        font-weight: 600;
        color: #c9a84c;
        text-transform: uppercase;
        margin-bottom: 14px;
    }

    .sp-eyebrow .line {
        width: 40px;
        height: 1px;
        background: #c9a84c;
    }

    .sp-eyebrow .cross {
        font-size: 18px;
        color: #c9a84c;
    }

    .sp-section-header h2 {
        font-family: 'Playfair Display', serif;
        font-size: 40px;
        font-weight: 600;
        color: var(--vp-brown-deep);
        letter-spacing: -0.5px;
        margin-bottom: 16px;
        line-height: 1.25;
    }

    .sp-divider {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }

    .sp-divider .bar {
        width: 60px;
        height: 1px;
        background: #c9a84c;
        border-radius: 2px;
    }

    .sp-divider .dot {
        width: 6px;
        height: 6px;
        background: #c9a84c;
        transform: rotate(45deg) !important;
    }

    /* ---- 2×2 card grid ---- */
    .sp-cards {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
    }

    /* ---- Regular cards (first 4) ---- */
    .sp-card {
        background: var(--vp-cream-bg);
        border: 1px solid var(--vp-gold-light);
        border-radius: 14px;
        padding: 50px 24px;
        transition: var(--transition-smooth);
        cursor: default;
        display: flex;
        flex-direction: column;
        box-shadow: rgba(0, 0, 0, 0.25) 0px 14px 28px, rgba(0, 0, 0, 0.22) 0px 10px 10px;
    }

    .sp-card:hover {
        border-color: var(--vp-gold);
        box-shadow: rgba(0, 0, 0, 0.35) 0px 20px 40px, rgba(0, 0, 0, 0.3) 0px 15px 15px;
        transform: translateY(-5px);
    }

    .sp-card .card-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: var(--vp-gold);
        background: var(--vp-white);
        border: 1px solid var(--vp-gold-light);
        border-radius: 12px;
        margin-bottom: 16px;
        transition: var(--transition-smooth);
        flex-shrink: 0;
    }

    .sp-card:hover .card-icon {
        background: var(--vp-gold);
        color: var(--vp-white);
        transform: scale(1.08);
    }

    .sp-card p {
        font-size: 16px;
        line-height: 1.75;
        color: var(--vp-gray-text);
        margin: 0;
        text-align: justify;
    }

    .sp-card .card-title {
        font-family: 'Playfair Display', serif;
        font-size: 19px;
        font-weight: 700;
        color: var(--vp-brown-deep);
        margin-bottom: 8px;
    }

    /* ============================================================
       BOTTOM TAGLINE CARD (5th card - Our Mission, #B88626 themed)
       ============================================================ */
    .sp-card-tagline {
        grid-column: 1 / -1;
        background: linear-gradient(135deg, #c1a97a 0%, #c1a97a 50%, #c1a97a 100%);
        border: 2px solid #d4a84a;
        border-radius: 14px;
        padding: 26px 34px;
        transition: var(--transition-smooth);
        cursor: default;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        min-height: 78px;
        box-shadow: rgba(0, 0, 0, 0.25) 0px 14px 28px, rgba(0, 0, 0, 0.22) 0px 10px 10px;
        position: relative;
        overflow: hidden;
    }

    /* Subtle shimmer overlay */
    .sp-card-tagline::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.08), transparent);
        animation: taglineShimmer 4s ease-in-out infinite;
    }

    @keyframes taglineShimmer {
        0% { left: -100%; }
        50% { left: 100%; }
        100% { left: 100%; }
    }

    .sp-card-tagline:hover {
        transform: translateY(-5px);
        box-shadow: rgba(0, 0, 0, 0.35) 0px 20px 40px, rgba(0, 0, 0, 0.3) 0px 15px 15px;
        border-color: #e8c462;
    }

    .sp-card-tagline .tagline-text {
        font-family: 'Playfair Display', serif;
        font-size: 19px;
        font-weight: 700;
        color: var(--vp-white);
        letter-spacing: 1px;
        text-align: center;
        line-height: 1.4;
        text-shadow: 0 1px 6px rgba(0, 0, 0, 0.15);
        position: relative;
        z-index: 1;
    }

    .sp-card-tagline .tagline-text .highlight {
        color: #fff5d6;
        font-weight: 900;
    }

    .sp-card-tagline .tagline-sub {
        font-family: 'Playfair Display', serif;
        font-size: 20px;
        font-weight: 700;
        color: rgba(255, 255, 255, 0.95);
        letter-spacing: 3px;
        text-transform: uppercase;
        position: relative;
        z-index: 1;
        border-bottom: 2px solid rgba(255, 255, 255, 0.3);
        padding-bottom: 4px;
        margin-bottom: 4px;
    }

    /* ============================================================
       RESPONSIVE
       ============================================================ */
    @media (max-width: 991px) {
        .sp-section-header h2 {
            font-size: 34px;
        }

        .title-banner h1 {
            font-size: 40px;
        }

        .sp-card-tagline {
            padding: 16px 24px;
            flex-wrap: wrap;
            gap: 12px;
            min-height: 60px;
        }

        .sp-card-tagline .tagline-text {
            font-size: 18px;
        }

        .sp-card-tagline .tagline-divider {
            display: none;
        }
    }

    @media (max-width: 600px) {
        .sp-cards {
            grid-template-columns: 1fr;
        }

        .spirituality-main {
            padding: 50px 0 70px;
        }

        .sp-section-header h2 {
            font-size: 24px;
        }

        .title-banner {
            padding: 60px 0 50px;
        }

        .title-banner h1 {
            font-size: 28px;
        }

        .title-banner .banner-sub {
            font-size: 16px;
        }

        .sp-card-tagline {
            padding: 14px 18px;
            min-height: 50px;
            flex-direction: row;
            flex-wrap: wrap;
            gap: 8px 12px;
        }

        .sp-card-tagline .tagline-text {
            font-size: 16px;
        }

        .sp-card-tagline .tagline-icon {
            font-size: 18px;
        }

        .sp-card-tagline .tagline-sub {
            font-size: 11px;
            letter-spacing: 1px;
        }
    }
</style>

<div class="spirituality-body-wrapper">

    <!-- ===== TITLE BANNER ===== -->
    <section class="title-banner" data-aos="fade-down">
        <div class="container-fluid">
            <h1><span class="gold-text">Spirituality</span></h1>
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

    <!-- ===== MAIN CONTENT ===== -->
    <section class="spirituality-main">
        <div class="container">
            <div class="sp-layout">

                <!-- Centered Content -->
                <div class="sp-content">

                    <!-- Heading & Intro -->
                    <div class="sp-section-header" data-aos="fade-up">
                        <div class="sp-eyebrow">
                            <span class="line"></span>
                            <span class="cross">†</span>
                            Growing in Faith
                            <span class="cross">†</span>
                            <span class="line"></span>
                        </div>
                        <h2>Spirituality</h2>
                        <div class="sp-divider">
                            <span class="bar"></span>
                            <span class="dot"></span>
                            <span class="bar"></span>
                        </div>
                    </div>

                    <!-- Card Grid -->
                    <div class="sp-cards">

                        <!-- Card 1 -->
                        <div class="sp-card" data-aos="fade-up">
                            <span class="card-icon"><i class="fas fa-cross"></i></span>
                            <p class="card-title">Our Commitment to Jesus Crucified</p>
                            <p>
                                At the heart of Passionist spirituality is a loving commitment to Jesus Crucified.
                                We are called to contemplate His Passion, follow His example, and proclaim
                                His saving love to the world.
                            </p>
                        </div>

                        <!-- Card 2 -->
                        <div class="sp-card" data-aos="fade-up" data-aos-delay="100">
                            <span class="card-icon"><i class="fas fa-hand-holding-heart"></i></span>
                            <p class="card-title">The Passion of Christ Today</p>
                            <p>
                                For Passionists, the Passion and Death of Jesus are not merely events of the past.
                                They continue to be present today in the lives of those who suffer from poverty,
                                injustice, loneliness, violence, and the denial of human dignity.
                                In serving those who carry these crosses, we encounter Christ Himself.
                            </p>
                        </div>

                        <!-- Card 3 -->
                        <div class="sp-card" data-aos="fade-up" data-aos-delay="200">
                            <span class="card-icon"><i class="fas fa-hands-praying"></i></span>
                            <p class="card-title">Prayer and Mission</p>
                            <p>
                                As a worldwide religious family, Passionists seek to unite prayer and
                                contemplation with active ministry. Inspired by the Passion of Christ, we strive
                                to bring hope, compassion, and healing to those in need.
                            </p>
                        </div>

                        <!-- Card 4 -->
                        <div class="sp-card" data-aos="fade-up" data-aos-delay="300">
                            <span class="card-icon"><i class="fas fa-dove"></i></span>
                            <p class="card-title">Living Our Vocation</p>
                            <p>
                                Our vocation calls us to reflect deeply on the Passion of Jesus and recognize
                                its presence in the struggles of people today. Through preaching, pastoral
                                ministry, and witness, we help others discover the transforming power of
                                Christ's love, grow closer to God, and respond with greater compassion
                                to their neighbours.
                            </p>
                        </div>

                        <!-- ===== BOTTOM TAGLINE CARD ===== -->
                        <div class="sp-card-tagline" data-aos="zoom-in" data-aos-delay="400">
                            <span class="tagline-sub">Our Mission</span>
                            <span class="tagline-text">
                                <span class="highlight">✦</span> 
                                By keeping alive the memory of Christ's Passion, we proclaim the message that
                                God's love is stronger than suffering, stronger than sin, and stronger than death
                                <span class="highlight">✦</span>
                            </span>
                        </div>

                    </div><!-- end .sp-cards -->

                </div><!-- end .sp-content -->

            </div><!-- end .sp-layout -->
        </div>
    </section>

</div>