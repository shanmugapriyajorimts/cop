<?php
/**
 * Template Name: Deceased Passionists
 * Description: A respectful memorial grid layout remembering deceased Passionist Fathers.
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
       ROOT VARIABLES (Consistent with Theme)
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

    .deceased-wrapper {
        font-family: 'Poppins', sans-serif;
        background-color: var(--vp-white);
        color: var(--vp-dark-text);
        overflow: clip;
    }

    .deceased-wrapper h1,
    .deceased-wrapper h2,
    .deceased-wrapper h3 {
        font-family: 'Playfair Display', serif;
    }

    /* ============================================================
       TITLE BANNER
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
       INTRO SECTION — MEET OUR LEADERS STYLE
       ============================================================ */
    .deceased-intro-section {
        padding: 40px 0 40px;
        background: var(--vp-cream-bg);
        text-align: center;
    }

    .deceased-intro-section .container {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* --- EYEBROW : cross icons flanking caps text with lines --- */
    .deceased-intro-section .eyebrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
        margin-bottom: 14px;
        max-width: 100%;
        flex-wrap: nowrap;
    }

    .deceased-intro-section .eyebrow .line {
        width: 90px;
        height: 1px;
        background: #c9a84c;
        flex-shrink: 0;
    }

    .deceased-intro-section .eyebrow .cross {
        color: #c9a84c;
        font-size: 15px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        flex-shrink: 0;
    }

    .deceased-intro-section .eyebrow .eyebrow-sub {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 13px;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: #c9a84c;
        margin: 0;
        white-space: nowrap;
    }

    /* --- MAIN TITLE --- */
    .deceased-intro-section .eyebrow-title {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 44px;
        color: #2c1810;
        margin-bottom: 16px;
        line-height: 1.25;
        letter-spacing: -0.5px;
    }

    /* --- LINE + DOT + LINE DIVIDER --- */
    .deceased-divider {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-bottom: 30px;
    }

    .deceased-divider .bar {
        width: 60px;
        height: 1px;
        background: #c9a84c;
        border-radius: 1px;
    }

    .deceased-divider .dot {
        width: 6px;
        height: 6px;
        transform: rotate(45deg) !important;
        background: #c9a84c;
    }

    /* --- paragraph text --- */
    .deceased-intro-section .intro-text-1 {
        font-size: 17px;
        line-height: 1.85;
        color: var(--vp-brown-medium);
        max-width: 900px;
        margin: 0 auto;
        font-weight: 400;
        text-align: center;
    }

    /* ============================================================
       IMAGES GRID LAYOUT (4 Persons)
       ============================================================ */
    .deceased-grid-section {
        padding: 20px 0 40px;
        background: var(--vp-cream-bg);
    }

    .deceased-grid-section .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .deceased-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
    }

    .deceased-card {
        background: var(--vp-white);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: var(--shadow-soft);
        border-top: 5px solid var(--vp-gold);
        transition: var(--transition-smooth);
    }

    .deceased-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--shadow-hover);
    }

    .image-container {
        width: 100%;
        aspect-ratio: 3 / 4;
        overflow: hidden;
        background: var(--vp-brown-deep);
        position: relative;
    }

    .deceased-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: var(--transition-smooth);
    }

    .deceased-card:hover img {
        transform: scale(1.04);
        opacity: 0.9;
    }

    /* ============================================================
       MEMORIAL FOOTER / QUOTE
       ============================================================ */
    .deceased-footer {
        background: #c9a45c;
        padding: 60px 0;
        text-align: center;
        border-top: 5px solid var(--vp-gold-light);
    }

    .deceased-footer .container {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .deceased-footer blockquote {
        margin: 0;
        padding: 25px 30px;
        background: rgba(255, 255, 255, 0.06);
        border-left: 5px solid var(--vp-gold);
        border-radius: 0 12px 12px 0;
        display: inline-block;
    }

    .deceased-footer blockquote p {
        font-family: 'Playfair Display', serif;
        font-size: 24px;
        font-style: italic;
        font-weight: 600;
        line-height: 1.6;
        letter-spacing: 0.5px;
        color: #fff;
    }

    /* ============================================================
       RESPONSIVE DESIGN
       ============================================================ */
    @media (max-width: 1100px) {
        .deceased-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }
    }

    @media (max-width: 768px) {
        .title-banner {
            padding: 40px 0;
        }

        .title-banner h1 {
            font-size: 32px;
        }

        .deceased-intro-section .eyebrow-title {
            font-size: 30px;
        }

        .deceased-intro-section .eyebrow .eyebrow-sub {
            font-size: 12px;
            letter-spacing: 2.5px;
        }

        .deceased-intro-section .eyebrow .line {
            width: 25px;
        }

        .deceased-footer blockquote p {
            font-size: 20px;
        }
    }

    @media (max-width: 480px) {
        .title-banner h1 {
            font-size: 26px;
        }

        .deceased-grid {
            grid-template-columns: 1fr;
        }

        .deceased-intro-section .eyebrow-title {
            font-size: 24px;
        }

        .deceased-intro-section .eyebrow .eyebrow-sub {
            font-size: 11px;
            letter-spacing: 1.5px;
        }

        .deceased-intro-section .eyebrow .line {
            width: 18px;
        }

        .deceased-intro-section .intro-text-1 {
            text-align: left;
        }
    }
</style>

<div class="deceased-wrapper">

    <!-- ===== TITLE BANNER ===== -->
    <section class="title-banner" data-aos="fade-down">
        <div class="container-fluid">
            <h1>Deceased Passionists</h1>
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

    <!-- ===== INTRO CONTENT SECTION — MEET OUR LEADERS STYLE ===== -->
    <section class="deceased-intro-section" data-aos="fade-up">
        <div class="container">

            <!-- EYEBROW — cross icons + caps text -->
            <div class="eyebrow">
                <span class="line"></span>
                <span class="cross">†</span>
                <span class="eyebrow-sub">Faithful Servants &mdash; Eternal Memory</span>
                <span class="cross">†</span>
                <span class="line"></span>
            </div>

            <!-- MAIN TITLE -->
            <div class="eyebrow-title">Remembering Our Deceased</div>

            <!-- LINE + DOT + LINE DIVIDER -->
            <div class="deceased-divider">
                <span class="bar"></span>
                <span class="dot"></span>
                <span class="bar"></span>
            </div>

            <p class="intro-text-1">
                With gratitude and prayer, we remember our deceased Passionist Fathers who dedicated their lives to
                proclaiming the Passion of Jesus Christ and serving God's people.
                Their faith, ministry, and witness continue to inspire us.
                We entrust them to the loving mercy of God and pray that they may rest in eternal peace.
            </p>

        </div>
    </section>

    <!-- ===== FOUR DECEASED IMAGES GRID SECTION ===== -->
    <section class="deceased-grid-section">
        <div class="container">
            <div class="deceased-grid">
                 <!-- Person 4 -->
                <div class="deceased-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="image-container">
                        <img src="../../assets/images/about_us/deceased/pass4.jpg" alt="Deceased Passionist Father"
                        onerror="this.src='https://via.placeholder.com/300x400/2c1810/e8d5a8?text=In+Memoriam'">
                    </div>
                </div>

                <!-- Person 1 -->
                <div class="deceased-card" data-aos="fade-up">
                    <div class="image-container">
                        <img src="../../assets/images/about_us/deceased/pass1.jpg" alt="Deceased Passionist Father"
                        onerror="this.src='https://via.placeholder.com/300x400/2c1810/e8d5a8?text=In+Memoriam'">
                    </div>
                </div>

             
                <!-- Person 3 -->
                <div class="deceased-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="image-container">
                        <img src="../../assets/images/about_us/deceased/pass3.jpg" alt="Deceased Passionist Father"
                        onerror="this.src='https://via.placeholder.com/300x400/2c1810/e8d5a8?text=In+Memoriam'">
                    </div>
                </div>

             <!-- Person 2 -->
                <div class="deceased-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="image-container">
                        <img src="../../assets/images/about_us/deceased/pass2.jpg" alt="Deceased Passionist Father"
                        onerror="this.src='https://via.placeholder.com/300x400/2c1810/e8d5a8?text=In+Memoriam'">
                    </div>
                </div>


              
            </div>
        </div>
    </section>

    <!-- ===== FINAL QUOTE BANNER ===== -->
    <section class="deceased-footer" data-aos="zoom-in">
        <div class="container">
            <blockquote>
                <p>"May the Passion of Jesus Christ be always in our hearts."</p>
            </blockquote>
        </div>
    </section>

</div><!-- .deceased-wrapper -->