<?php
/**
 * our_ministries.php
 * "Our Ministries Across India" — interactive ministry showcase section
 * (background image + 4 corner image cards, animated text content panel)
 */
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,500&family=Jost:wght@400;500;600;700&display=swap"
    rel="stylesheet">

<style>
:root {
    --ministries-cream: #fbfbf9;
    --ministries-ink: #1c140d;
    --ministries-brown-deep: #2a1a0f;
    --ministries-gold: #c8902f;
    --ministries-gold-soft: #e5b869;
    --ministries-amber: #a8703f;
    --text-muted: #7a7063;
    --radius-lg: 16px;
    --radius-md: 12px;
    --shadow-card: 0 8px 30px rgba(40, 25, 10, 0.04);
    --shadow-card-strong: 0 20px 45px rgba(20, 12, 4, 0.16);
    --ease-in-out: cubic-bezier(0.4, 0, 0.2, 1);
    --ease-out-back: cubic-bezier(0.34, 1.56, 0.64, 1);
}

.ministries-section {
    background: var(--ministries-cream);
    font-family: 'Jost', sans-serif;
    color: var(--ministries-ink);
    padding: 50px 20px;
    letter-spacing: -0.01em;
    align-items: center;
}

.ministries-section h1,
.ministries-section h2,
.ministries-section h3 {
    font-family: 'Playfair Display', serif;
}

/* ---------- header ---------- */
.ministries-header {
    text-align: center;
    max-width: 700px;
    margin: 0 auto 64px;
}

.ministries-eyebrow {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    max-width: 100%;
    text-align: center;
    gap: 12px;
    color: #c9a84c;
    font-weight: 600;
    letter-spacing: 4px;
    font-size: 14px;
    text-transform: uppercase;
    margin-bottom: 16px;
}

.ministries-eyebrow .cross {
    font-size: 16px;
    color: #c9a84c;
    flex-shrink: 0;
}
.ministries-eyebrow .line {
    width: 60px;
    max-width: 60px;
    flex-shrink: 1;
    height: 1.5px;
    background: #c9a84c;
    display: inline-block;
}

.ministries-header h1 {
    font-size: clamp(36px, 4.2vw, 52px);
    font-weight: 700;
    color: var(--ministries-brown-deep);
    line-height: 1.2;
    margin-bottom: 20px;
    letter-spacing: -0.02em;
}

.ministries-section .title-rule {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 12px !important;
    margin-bottom: 24px !important;
}

.ministries-section .title-rule .bar {
    display: inline-block !important;
    height: 1px !important;
    width: 60px !important;
    background-color: #c9a84c !important;
}

.ministries-section .title-rule .dot {
    display: inline-block !important;
    width: 6px !important;
    height: 6px !important;
    transform: rotate(45deg) !important;
    background-color: #c9a84c !important;
}

.ministries-header p {
    color: var(--text-muted);
    font-size: 17px;
    line-height: 1.7;
}

/* ---------- main layout ---------- */
.ministries-layout {
    max-width: 1400px;
    margin: 0 auto;
}

/* ---------- stage: background image + 4 corner image cards ---------- */
.ministries-stage {
    position: relative;
    /* border-radius: var(--radius-lg); */
    overflow: hidden;
    box-shadow: rgba(0, 0, 0, 0.25) 0px 14px 28px, rgba(0, 0, 0, 0.22) 0px 10px 10px;
    /* background: #fff; */
}

.stage-image-wrap {
    position: relative;
    height: auto;
    width:auto;
    
}

.stage-image-wrap img.stage-bg {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* dark wash removed so the map background stays clean and natural */
.stage-image-wrap::after {
    display: none;
}

/* ---------- corner ministry cards ---------- */
.corner-card {
    position: absolute;
    z-index: 3;
    background: transparent;
    border-radius: 0;
    overflow: visible;
    box-shadow: none;
    border: none;
    transition: transform 0.35s cubic-bezier(0.25, 1, 0.5, 1);
}

.corner-card:hover {
    transform: scale(1.05) !important;
}

/* Top-Left (img1 has internal padding, width scaled so visual height matches img2 exactly) */
.corner-card.top-left {
    width: clamp(430px, 44.5vw, 635px);
    top: 5%;
    left: 0.5%;
}

/* Top-Right (img2) */
.corner-card.top-right {
    width: clamp(340px, 35vw, 500px);
    top: 6.5%;
    right: 2%;
}

/* Bottom-Left (img3) */
.corner-card.bottom-left {
    width: clamp(350px, 36vw, 515px);
    bottom: 11.5%;
    left: 5%;
}

/* Bottom-Right (img4) */
.corner-card.bottom-right {
    width: clamp(340px, 35vw, 515px);
    bottom: 12.5%;
    right: 2%;
}

.corner-card img {
    width: 100%;
    height: auto;
    object-fit: contain;
    display: block;
    filter: drop-shadow(0 6px 14px rgba(0, 0, 0, 0.22));
    transition: filter 0.35s ease;
}

.corner-card:hover img {
    filter: drop-shadow(0 10px 22px rgba(0, 0, 0, 0.3));
}

.corner-card .corner-card-body {
    padding: 14px 16px 16px;
    background: var(--ministries-brown-deep);
}

.corner-card .corner-card-body h3 {
    font-size: 15px;
    font-weight: 600;
    color: #fff;
    margin-bottom: 4px;
    letter-spacing: -0.01em;
}

.corner-card .corner-card-body p {
    font-size: 12.5px;
    line-height: 1.5;
    color: #d8c7ae;
    margin: 0;
}

/* ---------- CTA ---------- */
.ministries-cta {
    text-align: center;
    margin-top: 20px;
}

.ministries-cta a {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: #b88626;
    border: none;
    color: #fff;
    font-weight: 600;
    letter-spacing: 2px;
    font-size: 12.5px;
    text-decoration: none;
    padding: 16px 36px;
    border-radius: 30px;
    box-shadow: rgba(45, 35, 66, 0.4) 0 2px 4px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #8a651c 0 -3px 0 inset;
    transition: background 0.35s var(--ease-in-out), color 0.35s var(--ease-in-out), transform 0.3s var(--ease-in-out), box-shadow 0.3s var(--ease-in-out);
}

.ministries-cta a svg {
    width: 16px;
    height: 16px;
    stroke: currentColor;
    stroke-width: 2.5;
    fill: none;
    transition: transform 0.3s var(--ease-in-out);
}

.ministries-cta a:hover {
    background-color: #a07520;
    color: #fff;
    box-shadow: rgba(45, 35, 66, 0.4) 0 4px 8px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #8a651c 0 -3px 0 inset;
    transform: translateY(-2px);
}

.ministries-cta a:active {
    box-shadow: #8a651c 0 3px 7px inset;
    transform: translateY(2px);
}

.ministries-cta a:hover svg {
    transform: translateX(4px);
}

/* ---------- responsive ---------- */
@media(max-width:900px) {
    .stage-image-wrap { height: auto; }
    .corner-card.top-left { width: clamp(300px, 40vw, 420px); }
    .corner-card.top-right { width: clamp(240px, 32vw, 340px); }
    .corner-card.bottom-left { width: clamp(250px, 33vw, 350px); }
    .corner-card.bottom-right { width: clamp(240px, 32vw, 340px); }
}

@media(max-width:768px) {
    .ministries-section {
        padding: 64px 20px;
    }

    .ministries-eyebrow {
        font-size: 12px;
        letter-spacing: 2.5px;
        gap: 8px;
    }

    .ministries-eyebrow .line {
        width: 35px;
    }
}

@media(max-width:640px) {
    .ministries-stage { 
        border-radius: var(--radius-md); 
        overflow: hidden;
    }
    .stage-image-wrap { 
        position: relative;
        min-height: 0; 
        height: auto; 
        padding: 24px 16px; 
        display: flex; 
        flex-direction: column; 
        gap: 18px; 
        align-items: center; 
    }
    .stage-image-wrap img.stage-bg { 
        display: block; 
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        z-index: 1;
    }
    .corner-card {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 360px;
        opacity: 1;
    }
}

@media(max-width:480px) {
    .ministries-eyebrow {
        font-size: 11px;
        letter-spacing: 1.5px;
        gap: 6px;
    }

    .ministries-eyebrow .line {
        width: 20px;
    }

    .ministries-eyebrow .cross {
        font-size: 13px;
    }
}
</style>

<section class="ministries-section">

    <!-- HEADER -->
    <div class="ministries-header" data-aos="fade-up">
        <div class="ministries-eyebrow">
                <span class="line"></span><span class="cross">†</span> OUR MINISTRIES <span class="cross">†</span><span class="line"></span>
            </div>
        <h1>Our Ministries Across India</h1>
        <div class="title-rule"><span class="bar"></span><span class="dot"></span><span class="bar"></span></div>
        <p>Inspired by the Passion of Christ, we reach out with compassion through our ministries and touch lives across
            the nation.</p>
    </div>

    <!-- MAIN LAYOUT -->
    <div class="ministries-layout">

        <!-- STAGE: background image + 4 corner image cards -->
        <div class="ministries-stage" data-aos="zoom-in" data-aos-duration="1000">

            <div class="stage-image-wrap">
                <img class="stage-bg" src="../assets/images/welcome/acrossindia.jpg"
                    alt="Priest greeting parishioners outside a church in India">

                <div class="corner-card top-left" data-aos="fade-down-right" data-aos-duration="900" data-aos-delay="150">
                    <img src="../assets/images/welcome/img1.png" alt="Parish ministry">
                </div>

                <div class="corner-card top-right" data-aos="fade-down-left" data-aos-duration="900" data-aos-delay="300">
                    <img src="../assets/images/welcome/img2.png" alt="Education">
                </div>

                <div class="corner-card bottom-left" data-aos="fade-up-right" data-aos-duration="900" data-aos-delay="450">
                    <img src="../assets/images/welcome/img3.png" alt="Retreats and Spirituality">
                </div>

                <div class="corner-card bottom-right" data-aos="fade-up-left" data-aos-duration="900" data-aos-delay="600">
                    <img src="../assets/images/welcome/img4.png" alt="Social Outreach">
                </div>
            </div>

        </div>

    </div>


    <!-- CTA -->
    <div class="ministries-cta" data-aos="fade-up">
        <a href="javascript:void(0)" class="nav-link" data-page="mission/ministries">
            VIEW ALL MINISTRIES
            <svg viewBox="0 0 24 24">
                <path d="M5 12h14M13 6l6 6-6 6" />
            </svg>
        </a>
    </div>

</section>