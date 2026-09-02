<?php
/**
 * Template Name: Join Us – Vocation
 * Description: Vocation promotion and formation for the Passionist St. Thomas Vice-Province.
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
    --shadow-soft: 0 20px 60px rgba(44, 24, 16, 0.08);
    --shadow-hover: 0 30px 80px rgba(44, 24, 16, 0.15);
    --transition-smooth: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.join-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
    overflow-x: hidden;
}

.join-wrapper h1,
.join-wrapper h2,
.join-wrapper h3,
.join-wrapper h4 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
   TITLE BANNER (shared)
   ============================================================ */
.title-banner {
    /* background: var(--vp-brown-deep); */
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
    margin-bottom: 30px;
}

.section-header .eyebrow {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    font-size: 13px;
    letter-spacing: 5px;
    font-weight: 700;
    color: #c9a84c;;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.section-header .eyebrow .line {
    width: 40px;
    height: 1px;
    background: #c9a84c;;
}

.section-header .eyebrow .cross {
    font-size: 18px;
}

.section-header h2 {
    font-size: 38px;
    font-family: 'Playfair Display', serif;
    color: var(--vp-brown-deep);
    font-weight: 800;
    margin-bottom: 16px;
    letter-spacing: -0.5px;
}

.section-header .divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
}

.section-header .divider .bar {
    width: 60px;
    height: 1px;
    background: #c9a84c;;
    border-radius: 2px;
}

.section-header .divider .dot {
    width: 6px;
    height: 6px;
    background: #c9a84c;;
    transform: rotate(45deg) !important;
}

/* ============================================================
   HERO / QUOTE SECTION
   ============================================================ */
.join-hero {
    /* background: var(--vp-brown-deep); */
    background: #1a1106;
    padding: 60px 0;
    position: relative;
    overflow: hidden;
}

.join-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    opacity: 0.1;
    z-index: 0;
}

.join-hero .container {
    position: relative;
    z-index: 1;
    max-width: 900px;
    margin: 0 auto;
    padding: 0 20px;
    text-align: center;
}

.join-hero .quote-icon {
    font-size: 3rem;
    color: #c9a45c;
    opacity: 0.5;
    margin-bottom: 10px;
}

.join-hero blockquote {
    font-size: 28px;
    font-family: 'Playfair Display', serif;
    font-style: italic;
    color: var(--vp-white);
    line-height: 1.6;
    margin: 0 0 15px;
    font-weight: 600;
}

.join-hero .quote-ref {
    font-family: 'Poppins', sans-serif;
    font-size: 18px;
    font-style: normal;
    font-weight: 500;
    color: var(--vp-gold);
    letter-spacing: 0.5px;
}

/* ============================================================
   CONTENT SECTIONS
   ============================================================ */
.join-section {
    padding: 20px 0 20px;
    background: #F8F4EC;
}

.join-section.alt-bg {
    background: #ffffff;
}

.join-section .container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 0 20px;
}

.join-section p {
    font-size: 17px;
    line-height: 1.9;
    color: var(--vp-gray-text);
    margin-bottom: 20px;
    text-align: center; /* Centered all paragraphs */
}

.join-section .callout {
    background: var(--vp-white);
    border-left: 6px solid var(--vp-gold);
    padding: 20px 30px;
    border-radius: 8px;
    box-shadow: var(--shadow-soft);
    margin: 30px 0;
}

.join-section .callout p {
    margin: 0;
    font-weight: 500;
    color: var(--vp-brown-deep);
    text-align: left; /* Keep callout text left-aligned */
}

/* ============================================================
   FORMATION PROGRAM – CLEAN NUMBERED LIST (no icons)
   ============================================================ */
.formation-list {
    display: grid;
    grid-template-columns: 1fr;
    gap: 12px;
    list-style: none;
    padding: 0;
    margin-top: 0;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
}

.formation-list li {
    position: relative;
    display: flex;
    align-items: center;
    gap: 12px;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 500;
    line-height: 1.4;
    color: var(--vp-brown-deep);
    padding: 8px 14px;
    background: linear-gradient(135deg, #c1a97a  0%, #c1a97a 100%);
    border: 1px solid rgba(201, 164, 92, 0.35);
    border-radius: 8px;
    box-shadow: var(--shadow-soft);
    transition: var(--transition-smooth);
}

.formation-list li:hover {
    transform: translateX(4px);
    box-shadow: var(--shadow-hover);
}

.formation-list li .formation-icon {
    flex-shrink: 0;

    width: 48px;
    height: 48px;

    background: #ffffff;
    border-radius: 100%;

    display: flex;
    align-items: center;
    justify-content: center;

    text-align: center;
    padding: 9px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
}

.formation-list li .formation-icon img {
    width: 24px;
    height: 24px;
    object-fit: contain;
    filter: invert(62%) sepia(60%) saturate(400%) hue-rotate(5deg) brightness(95%);
}

/* ============================================================
   CONTACT DIRECTORS – 5 CARDS IN ONE ROW
   ============================================================ */
.directors-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
    justify-content: center;
    margin-top: 10px;
}

.director-card {
    background: var(--vp-white);
    padding: 20px 16px 26px;
    border-radius: 16px; 
    border: 1px solid rgba(201, 164, 92, 0.08);
    transition: var(--transition-smooth);
    border-top: 4px solid var(--vp-gold);
    display: flex;
    flex-direction: column;
    box-shadow: rgba(0, 0, 0, 0.25) 0px 14px 28px, rgba(0, 0, 0, 0.22) 0px 10px 10px;
    margin-bottom: 80px;
}


.director-card:hover {
    box-shadow: var(--shadow-hover);
    transform: translateY(-4px);
}

.director-card .region {
    font-size: 12px;
    font-weight: 700;
    color: var(--vp-gold);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    min-height: 36px;
    line-height: 1.3;
}

.directors-section {
    position: relative;
    overflow: hidden;
    padding-top: 5px !important;
}

.directors-section .callout {
    margin-top: 30px !important;
    margin-bottom: 45px !important;
}

.directors-section .section-header {
    margin-bottom: 20px !important;
}

.directors-section::after {
    content: "";
    position: absolute;
    left: 0;
    right: 0;
    bottom:50px;
    height: 35%;
    background: #c1a97a;
    z-index: 0;
}

.directors-section .container {
    position: relative;
    z-index: 1;
    max-width: 1440px;
}
.director-card .name {
    font-weight: 600;
    font-size: 15px;
    color: var(--vp-brown-deep);
    margin-bottom: 3px;
}

.director-card .title {
    font-size: 12px;
    color: var(--vp-gray-text);
    margin-bottom: 10px;
}

.director-card .address {
    font-size: 12.5px;
    color: var(--vp-gray-text);
    line-height: 1.5;
    margin-bottom: 12px;
    min-height: 85px;
    flex-grow: 1;
}

.director-card .director-contacts {
    margin-top: auto;
    padding-top: 10px;
    border-top: 1px dashed rgba(201, 164, 92, 0.35);
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-height: 52px;
    justify-content: flex-start;
}

.director-card .phone {
    font-size: 13px;
    color: var(--vp-brown-deep);
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 7px;
    line-height: 1.3;
}

.director-card .phone i {
    color: var(--vp-gold);
    width: 14px;
    text-align: center;
    flex-shrink: 0;
}

/* ============================================================
   CTA / CONTACT SECTION (shared)
   ============================================================ */
.join-cta {
    background: var(--vp-white);
    padding: 60px 0 80px;
    text-align: center;
    border-top: 1px solid rgba(201, 164, 92, 0.15);
}

.join-cta .container {
    max-width: 800px;
    margin: 0 auto;
    padding: 0 20px;
}

.join-cta h3 {
    font-size: 32px;
    font-weight: 700;
    color: var(--vp-brown-deep);
    margin-bottom: 12px;
}

.join-cta p {
    font-size: 17px;
    color: var(--vp-gray-text);
    line-height: 1.8;
    margin-bottom: 24px;
    text-align: center;
}

.join-cta .btn-contact {
    display: inline-block;
    background: var(--vp-gold-gradient);
    color: #fff;
    padding: 14px 48px;
    border-radius: 50px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    letter-spacing: 0.5px;
    box-shadow: 0 8px 25px rgba(201, 164, 92, 0.3);
    transition: var(--transition-smooth);
    font-family: 'Poppins', sans-serif;
    border: none;
    cursor: pointer;
}

.join-cta .btn-contact:hover {
    background: #b8924a;
    transform: scale(1.02);
    box-shadow: 0 12px 35px rgba(201, 164, 92, 0.4);
}

.join-cta .btn-contact i {
    margin-right: 10px;
}

/* ============================================================
   JOIN US – IMAGE BLOCKS
   ============================================================ */
.join-image-block {
    margin: 35px auto 10px;
    max-width: 820px;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(44, 24, 16, 0.12);
    transition: transform 0.5s ease;
}

.join-image-block:hover {
    transform: scale(1.01);
}

.join-image-block img {
    width: 100%;
    height: auto;
    display: block;
}

.join-vocation-logo {
    display: flex;
    justify-content: center;
    margin: 10px auto 30px;
}

.join-vocation-logo img {
    width: 180px;
    height: auto;
    display: block;
    filter: drop-shadow(0 4px 12px rgba(44,24,16,0.12));
    transition: transform 0.4s ease;
}

.join-vocation-logo img:hover {
    transform: scale(1.05);
}

/* ============================================================
   VOCATION SPLIT LAYOUT
   ============================================================ */
.vocation-split-container {
    display: flex;
    align-items: center;
    gap: 50px;
    margin: 40px auto;
    max-width: 900px;
   
}

.vocation-left-image {
    flex: 1.2;
    display: flex;
    justify-content: center;
}

/* ---- Transparent Vocation Logo ---- */
.vocation-left-image img {
    display: block;
    max-width: 400px;
    width: 100%;
    height: auto;
    margin: 40px 40px 20px 20px;
    padding: 10px;
    background-color: #ffffff;
    box-shadow: rgba(0, 0, 0, 0.25) 0px 14px 28px, rgba(0, 0, 0, 0.22) 0px 10px 10px;
    filter: drop-shadow(0 8px 16px rgba(44, 24, 16, 0.12));
    transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1), filter 0.6s ease, box-shadow 0.6s ease;
}


.vocation-left-image img:hover {
    transform: scale(1.05) translateY(-4px);
    filter: drop-shadow(0 16px 28px rgba(44, 24, 16, 0.18));
}

@keyframes shine {
    100% {
        left: 125%;
    }
}

.vocation-right-content {
    flex: 1.8;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.vocation-right-content p {
    text-align: left !important;
    margin-bottom: 0 !important;
}

@media (max-width: 768px) {
    .vocation-split-container {
        flex-direction: column;
        gap: 30px;
        margin: 30px auto;
    }
    
    .vocation-right-content {
        text-align: center;
    }
    
    .vocation-right-content p {
        text-align: center !important;
    }
    
    .vocation-left-image img {
        max-width: 280px;
    }
}

/* ============================================================
   FORMATION SPLIT LAYOUT
   ============================================================ */
.formation-split-container {
    display: flex;
    align-items: center;
    gap: 40px;
    margin: 30px auto;
    max-width: 1000px;
}

.formation-split-left {
    flex: 1.2;
}

.formation-split-right {
    flex: 0.8;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* ---- Sharp frame: square mat + gold corner brackets ---- */
.formation-split-right .img-frame {
    position: relative;
    padding: 12px;
    background: var(--vp-white);
    border-radius: 0;
    box-shadow: 0 20px 60px rgba(44, 24, 16, 0.18);
    transition: var(--transition-smooth);
}

.formation-split-right .img-frame .corner {
    position: absolute;
    width: 22px;
    height: 22px;
    border-color: var(--vp-gold);
    border-style: solid;
    border-width: 0;
    z-index: 2;
}

.formation-split-right .img-frame .corner.tl { top: 6px; left: 6px; border-top-width: 2px; border-left-width: 2px; }
.formation-split-right .img-frame .corner.tr { top: 6px; right: 6px; border-top-width: 2px; border-right-width: 2px; }
.formation-split-right .img-frame .corner.bl { bottom: 6px; left: 6px; border-bottom-width: 2px; border-left-width: 2px; }
.formation-split-right .img-frame .corner.br { bottom: 6px; right: 6px; border-bottom-width: 2px; border-right-width: 2px; }

.formation-split-right img {
    display: block;
    width: 100%;
    max-width: 460px;
    height: auto;
    border-radius: 0;
}

.formation-split-right .img-frame:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow: 0 28px 70px rgba(44, 24, 16, 0.24);
}

/* ---- Full-width image below formation split, matches container/callout width ---- */
.formation-full-image {
    margin: 40px auto 20px;
    position: relative;
    padding: 12px;
    background: var(--vp-white);
    box-shadow: 0 20px 60px rgba(44, 24, 16, 0.15);
    max-width: 600px;
    width: calc(100% - 40px);
    border-radius: 8px;
    overflow: hidden;
    transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94), box-shadow 0.4s ease;
}

.formation-full-image .corner {
    position: absolute;
    width: 26px;
    height: 26px;
    border-color: var(--vp-gold);
    border-style: solid;
    border-width: 0;
    z-index: 2;
    transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94), border-color 0.4s ease;
}

.formation-full-image .corner.tl { top: 8px; left: 8px; border-top-width: 2px; border-left-width: 2px; }
.formation-full-image .corner.tr { top: 8px; right: 8px; border-top-width: 2px; border-right-width: 2px; }
.formation-full-image .corner.bl { bottom: 8px; left: 8px; border-bottom-width: 2px; border-left-width: 2px; }
.formation-full-image .corner.br { bottom: 8px; right: 8px; border-bottom-width: 2px; border-right-width: 2px; }

.formation-full-image img {
    display: block;
    width: 100%;
    max-height: 400px;
    object-fit: cover;
    border-radius: 4px;
    transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
}

.formation-full-image:hover {
    transform: translateY(-5px);
    box-shadow: 0 30px 80px rgba(44, 24, 16, 0.22), 0 0 20px rgba(201, 164, 92, 0.12);
}

.formation-full-image:hover img {
    transform: scale(1.02);
}

.formation-full-image:hover .corner.tl { transform: translate(-3px, -3px); border-color: var(--vp-gold-light); }
.formation-full-image:hover .corner.tr { transform: translate(3px, -3px); border-color: var(--vp-gold-light); }
.formation-full-image:hover .corner.bl { transform: translate(-3px, 3px); border-color: var(--vp-gold-light); }
.formation-full-image:hover .corner.br { transform: translate(3px, 3px); border-color: var(--vp-gold-light); }

.formation-full-image::after {
    content: '';
    position: absolute;
    top: 0;
    left: -75%;
    width: 50%;
    height: 100%;
    background: linear-gradient(to right, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.25) 100%);
    transform: skewX(-25deg);
    pointer-events: none;
    z-index: 3;
    transition: none;
}

.formation-full-image:hover::after {
    animation: shine 0.85s ease-in-out;
}

@media (max-width: 991px) {
    .formation-split-container {
        flex-direction: column;
        gap: 30px;
    }
    
    .formation-split-right img {
        max-width: 400px;
    }
}



/* ============================================================
   RESPONSIVE
   ============================================================ */
@media (max-width: 1200px) {
    .directors-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 991px) {
    .title-banner h1 {
        font-size: 36px;
    }

    .section-header h2 {
        font-size: 34px;
    }

    .join-hero blockquote {
        font-size: 24px;
    }

    .formation-list {
        grid-template-columns: 1fr;
    }

    .directors-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .title-banner {
        padding: 40px 0;
    }

    .title-banner h1 {
        font-size: 30px;
    }

    .section-header h2 {
        font-size: 30px;
    }

    .join-hero {
        padding: 40px 0;
    }

    .join-hero blockquote {
        font-size: 20px;
    }

    .join-cta h3 {
        font-size: 28px;
    }

    .join-cta .btn-contact {
        padding: 12px 32px;
        font-size: 15px;
    }
}

@media (max-width: 576px) {
    .directors-grid {
        grid-template-columns: 1fr;
    }

    .director-card {
        margin-bottom: 25px;
    }
}

@media (max-width: 480px) {
    .title-banner h1 {
        font-size: 24px;
    }

    .section-header h2 {
        font-size: 26px;
    }

    .join-hero blockquote {
        font-size: 18px;
    }

    .join-hero .quote-ref {
        font-size: 15px;
    }
}
</style>

<div class="join-wrapper">

    <!-- ===== TITLE BANNER ===== -->
    <section class="title-banner" data-aos="fade-down">
        <div class="container-fluid">
            <h1>Join <span class="gold-text">Us</span></h1>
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

    <!-- ===== HERO / QUOTE SECTION ===== -->
    <section class="join-hero" data-aos="fade-up">
        <div class="container">
            <div class="quote-icon"><i class="fas fa-quote-right"></i></div>
            <blockquote>
                “Then Jesus said to His disciples, 'If anyone wishes to come after me, he must deny himself and take up
                his cross and follow me.'”
            </blockquote>
            <div class="quote-ref">— Matthew 16:24</div>
        </div>
    </section>

    <!-- ===== VOCATION PROMOTION POLICY ===== -->
    <section class="join-section">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Vocation Promotion
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Become a Passionist</h2>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <div class="vocation-split-container">
                <div class="vocation-left-image" data-aos="fade-right">
                    <img src="../../assets/images/JoinUS/vocation.png" alt="Passionist Vocations" loading="lazy">
                </div>
                <div class="vocation-right-content" data-aos="fade-left" data-aos-delay="150">
                    <p><strong>The St. Thomas Vice Province</strong> invites young men who have completed the 10th Standard,
                        12th Standard, or any Degree Program and who feel called by God to the Passionist way of life.</p>

                    <p>Vocation Promotion Camps are conducted in Kochi and, based on the number of participants, at other
                        designated locations. These camps provide an opportunity to learn more about the Passionist vocation and
                        discern God's call.</p>

                    <p>Candidates are formed in the true spirit of following Jesus Christ within the Passionist Congregation,
                        either as Priests or Brothers. Through their formation and ministry, they are prepared to proclaim the
                        message of Christ and keep alive the memory of His Passion through the preaching of the Word of God and
                        through works of love and service in every season of life.</p>
                </div>
            </div>

        </div>
    </section>

    <!-- ===== FORMATION PROGRAM ===== -->
    <section class="join-section alt-bg">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <!-- <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Formation Path
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div> -->
                <h2>Formation Program</h2>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <p style="text-align:center; max-width:700px; margin:0 auto 16px; font-weight:700;">The formation journey in the Passionist
                Congregation includes:</p>

            <div class="formation-split-container" data-aos="fade-up" data-aos-delay="100">
                <div class="formation-split-left">
                    <ul class="formation-list">
                        <li>
                            <span class="formation-icon"><img src="../../assets/images/icons/christian (1).png" alt="Formation Icon"></span>
                            Three years of Minor Seminary formation, including Pre‑University Studies
                        </li>
                        <li>
                            <span class="formation-icon"><img src="../../assets/images/icons/christian (1).png" alt="Formation Icon"></span>
                            Three years of Philosophy studies integrated with a Bachelor's Degree in a secular field
                        </li>
                        <li>
                            <span class="formation-icon"><img src="../../assets/images/icons/christian (1).png" alt="Formation Icon"></span>
                            One year of Novitiate
                        </li>
                        <li>
                            <span class="formation-icon"><img src="../../assets/images/icons/christian (1).png" alt="Formation Icon"></span>
                            Three and a half years of Bachelor of Theology studies
                        </li>
                        <li>
                            <span class="formation-icon"><img src="../../assets/images/icons/christian (1).png" alt="Formation Icon"></span>
                            One year of Pastoral Ministry
                        </li>
                        <li>
                            <span class="formation-icon"><img src="../../assets/images/icons/christian (1).png" alt="Formation Icon"></span>
                            One year of Pastoral Formation and Diaconate Ministry
                        </li>
                        <li>
                            <span class="formation-icon"><img src="../../assets/images/icons/christian (1).png" alt="Formation Icon"></span>
                            Priestly Ordination
                        </li>
                    </ul>
                </div>
                <!-- <div class="formation-split-right">
                    <div class="img-frame">
                        <span class="corner tl"></span>
                        <span class="corner tr"></span>
                        <span class="corner bl"></span>
                        <span class="corner br"></span>
                        <img src="../../assets/images/JoinUS/5.JPG" alt="Passionist Brothers" loading="lazy">
                    </div>
                </div> -->
            </div>
            <p style="margin-top:30px; text-align:center;">This comprehensive program prepares candidates for a life of service, prayer,<br>
                community living, and ministry in the Passionist Congregation.</p>
        </div>
          <div class="formation-full-image">
                <span class="corner tl"></span>
                <span class="corner tr"></span>
                <span class="corner bl"></span>
                <span class="corner br"></span>
                <img src="../../assets/images/JoinUS/5.JPG" alt="Passionist Formation" loading="lazy">
            </div>

    </section>

    <!-- ===== VOCATION DIRECTORS ===== -->
    <section class="join-section directors-section">
        
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <p style="text-align:center; margin-top:40px;">
                    Those interested in discerning their vocation are welcome to contact the addresses provided below or <br>
                    visit any Passionist Community for further guidance and support.
                </p>
                <h2>Our Vocation Directors</h2>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <div class="directors-grid">

                <!-- Kerala -->
                <div class="director-card" data-aos="fade-up" data-aos-delay="0">
                    <span class="region">Kerala</span>
                    <div class="name">Fr. Jackson CP</div>
                    <div class="title">Vocation Director</div>
                    <div class="address">
                        <i class="fas fa-map-marker-alt" style="color:var(--vp-gold); margin-right:6px;"></i>
                        Ashram JXP, Passionist Community,<br>
                        Rajiv Gandhi Road, Palluruthy P.O<br>
                        Kochi-682006, Kerala
                    </div>
                    <div class="director-contacts">
                        <div class="phone"><i class="fas fa-phone-alt"></i> 0484-2231309</div>
                        <div class="phone"><i class="fas fa-mobile-alt"></i> 81293 58642</div>
                    </div>
                </div>

                <!-- Tamilnadu -->
                <div class="director-card" data-aos="fade-up" data-aos-delay="100">
                    <span class="region">Tamilnadu</span>
                    <div class="name">Fr. Nambikairaj CP </div>
                    <div class="title">Vocation Director</div>
                    <div class="address">
                        <i class="fas fa-map-marker-alt" style="color:var(--vp-gold); margin-right:6px;"></i>
                        St. Vincent Mary Strambi - Passionist Community,<br>
                        Gnana Illam, G. K. Residency, Nagamalai Pudukkottai,<br>
                        Madurai- 625019, Tamil Nadu 
                    </div>
                    <div class="director-contacts">
                        <div class="phone"><i class="fas fa-mobile-alt"></i> 96294 28416</div>
                    </div>
                </div>

                <!-- Karnataka and Andhra -->
                <div class="director-card" data-aos="fade-up" data-aos-delay="200">
                    <span class="region">Karnataka &amp; Andhra Pradesh</span>
                    <div class="name">Fr. Antony John CP</div>
                    <div class="title">Vocation Director</div>
                    <div class="address">
                        <i class="fas fa-map-marker-alt" style="color:var(--vp-gold); margin-right:6px;"></i>
                        Jeevadhama, Passionist Theologate<br>
                        TC Palya, K.R.Puram,<br>
                        Bangalore - 560036, Karnataka
                    </div>
                    <div class="director-contacts">
                        <div class="phone"><i class="fas fa-mobile-alt"></i> 7899443842</div>
                    </div>
                </div>

                <!-- North and Northeast -->
                <div class="director-card" data-aos="fade-up" data-aos-delay="300">
                    <span class="region">Northeast India</span>
                    <div class="name">Fr. Muthappan CP</div>
                    <div class="title">Vocation Director</div>
                    <div class="address">
                        <i class="fas fa-map-marker-alt" style="color:var(--vp-gold); margin-right:6px;"></i>
                        Ashram JXP, Passionist Community,<br>
                        Rajiv Gandhi Road, Palluruthy P.O<br>
                        Kochi-682006, Kerala
                    </div>
                    <div class="director-contacts">
                        <div class="phone"><i class="fas fa-phone-alt"></i> 0484-2231309</div>
                        <div class="phone"><i class="fas fa-mobile-alt"></i> 9074529032</div>
                    </div>
                </div>

                <!-- Madhya Pradesh -->
                <div class="director-card" data-aos="fade-up" data-aos-delay="400">
                    <span class="region">North India</span>
                    <div class="name">Fr. Mahendra CP</div>
                    <div class="title">Vocation Director</div>
                    <div class="address">
                        <i class="fas fa-map-marker-alt" style="color:var(--vp-gold); margin-right:6px;"></i>
                        Sts. Peter and Paul <br>
                        Catholic Church,<br>
                        Sidadi Via Rajpur Road,<br>
                        Upla, Barwani- 451447,<br>
                        Madhya Pradesh
                    </div>
                    <div class="director-contacts">
                        <div class="phone"><i class="fas fa-mobile-alt"></i> +91 95753 82488</div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</div>