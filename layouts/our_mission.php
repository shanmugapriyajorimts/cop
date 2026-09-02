<?php
// PHP block ready for backend logic if needed
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght=0,500;0,600;0,700;0,800;1,500&family=Jost:wght=400;500;600;700&display=swap"
    rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<style>
:root {
    --ink: #111111;
    --cream: #f9f6f2;
    --cream-card: #ffffff;
    --terracotta: #c28a5b;
    --terracotta-deep: #a8703f;
    --text-muted: #666666;
    --text-on-dark: #dddddd;
    --radius-lg: 16px;
    --radius-md: 12px;
    --shadow-card: 0 15px 35px rgba(20, 15, 8, 0.1);
    --shadow-card-hover: 0 22px 44px rgba(20, 15, 8, 0.16);
    --ease: cubic-bezier(.22, .61, .36, 1);
}

.mission-section {
    background: var(--cream);
    font-family: 'Jost', sans-serif;
    color: var(--ink);
    overflow: hidden;
}

.mission-section h1,
.mission-section h2,
.mission-section h3 {
    font-family: 'Playfair Display', serif;
    letter-spacing: -0.01em;
}



.card-image-asset {
    width: 65%;
    height: 60%;
    object-fit: contain;
    display: block;
}


/* ===================== 1st MAIN DIV: HERO CONTAINER ===================== */
.mission-hero {
    display: grid;
    grid-template-columns: 1fr 1fr;
    min-height: 500px;
    position: relative;
}

.mission-left {
    background: #1a1106;
    color: #fff;
    padding: 60px 60px;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    align-items: center;
    text-align: center;
    position: relative;
}

.mission-eyebrow,
.wp-eyebrow-text {
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 4px;
    color: #c9a84c;
    text-transform: uppercase;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    max-width: 100%;
    gap: 12px;
    margin-bottom: 12px;
}

.mission-eyebrow .cross,
.wp-eyebrow-text .cross {
    font-size: 16px;
    color: #c9a84c;
    font-weight: 400;
    position: relative;
    top: -1px;
    flex-shrink: 0;
}

.mission-eyebrow .line,
.wp-eyebrow-text .line {
    width: 60px;
    max-width: 60px;
    flex-shrink: 1;
    height: 1.5px;
    background: #c9a84c;
    display: inline-block;
}

.mission-eyebrow2 {
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 4px;
    color: #c9a84c;
    text-transform: uppercase;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    max-width: 100%;
    text-align: center;
    gap: 14px;
    margin-bottom: 14px;
}

.mission-eyebrow2 .line {
    width: 80px;
    max-width: 80px;
    flex-shrink: 1;
    height: 1px;
    background: #c9a84c;
    display: inline-block;
}

.mission-eyebrow2 .cross {
    font-size: 16px;
    color: #c9a84c;
    font-weight: 400;
    position: relative;
    top: -1px;
    flex-shrink: 0;
}

.eyebrow-sub {
    color: #c9a84c;
    letter-spacing: 4px;
    font-size: 13px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    max-width: 100%;
    gap: 12px;
    margin-top: 20px;
    margin-bottom: 12px;
}

.eyebrow-sub .cross {
    font-size: 16px;
    color: #c9a84c;
    font-weight: 400;
    position: relative;
    top: -1px;
    flex-shrink: 0;
}

.eyebrow-sub .line {
    width: 60px;
    max-width: 60px;
    flex-shrink: 1;
    height: 1px;
    background: #c9a84c;
    display: inline-block;
}

.mission-left h1 {
    font-size: 24px;
    margin: 26px 0 0;
    line-height: 1.15;
    font-weight: 400;

}

.mission-left h1 span {
    display: block;
    font-weight: 500;
    background: linear-gradient(92deg, #d9a472, var(--terracotta) 60%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}

.mission-left h2 {
    font-size: clamp(28px, 3vw, 38px);
    margin: 16px 0;
    color: #ffffff;
}

.divider {
    margin: 20px 0 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
}

.divider .bar {
    height: 1px;
    width: 54px;
    background: #c9a84c;
}

.divider .glyph {
    color: #c9a84c;
    font-size: 15px;
    line-height: 1;
}

.mission-left p.hero-lead {
    max-width: 520px;
    line-height: 1.85;
    color: var(--text-on-dark);
    font-size: 17px;
    font-weight: 400;
    margin: 0 auto 20px;
    text-align: center;
}

.mission-left p.mission-statement-text {
    max-width: 540px;
    margin: 0 auto;
    line-height: 1.85;
    color: var(--text-on-dark);
    font-size: 16px;
    font-weight: 400;
    opacity: 0.9;
    text-align: center;
}

.mission-right {
    position: relative;
    overflow: hidden;
}

.mission-right .img-wrap {
    position: absolute;
    inset: 0;
    overflow: hidden;
}

.mission-right img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transform: scale(1.06);
    transition: transform 7s var(--ease);
}

.mission-hero:hover .mission-right img {
    transform: scale(1.0);
}

.mission-right::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(100deg, rgba(0, 0, 0, 0.42) 0%, rgba(0, 0, 0, 0.05) 45%, rgba(0, 0, 0, 0.18) 100%);
    pointer-events: none;
}

.years-badge {
    position: absolute;
    right: 48px;
    top: 48px;
    z-index: 3;
    background: linear-gradient(150deg, var(--terracotta) 0%, var(--terracotta-deep) 100%);
    color: #fff;
    padding: 30px 34px;
    width: 188px;
    text-align: center;
    border-radius: var(--radius-md);
    box-shadow: 0 18px 38px rgba(0, 0, 0, 0.35);
}

.years-badge h2 {
    font-size: 50px;
    font-weight: 700;
    line-height: 1;
    margin-bottom: 8px;
}

.years-badge h2 sup {
    font-size: 24px;
    vertical-align: super;
}

.years-badge span {
    font-family: 'Jost', sans-serif;
    font-size: 13px;
    letter-spacing: .04em;
    line-height: 1.5;
    font-weight: 500;
    display: block;
}

/* ===================== 2nd MAIN DIV: SPIRITUALITY SECTION ===================== */


/* ===================== SPIRITUALITY SECTION SETUP ===================== */
.spirituality-section {
    padding: 50px 24px 75px;
    background: var(--cream);
    perspective: 1000px;
}

.section-title {
    text-align: center;
    margin-bottom: 64px;
}

.section-title .eyebrow {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    color: #855503;
    letter-spacing: 3px;
    font-weight: 600;
    font-size: 13px;
    margin-bottom: 14px;
}

.section-title .eyebrow .bar {
    height: 1px;
    width: 90px;
    background: rgba(194, 138, 91, .4);
}

.section-title h2 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(32px, 4vw, 46px);
    font-weight: 600;
    color: #161616;
    padding-bottom: 20px;
}

/* ===================== THE GRID & 3D CARDS ===================== */
.spirituality-grid {
    max-width: 1320px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 28px;
    margin-top: -53px;
}

.spirituality-card {
    background: var(--cream-card);
    padding: 20px 32px 40px;
    text-align: center;
    border-radius: var(--radius-lg);
    box-shadow: rgba(184, 134, 38, 0.4) -5px 5px, rgba(184, 134, 38, 0.3) -10px 10px, rgba(184, 134, 38, 0.2) -15px 15px, rgba(184, 134, 38, 0.1) -20px 20px, rgba(184, 134, 38, 0.05) -25px 25px;

    /* 3D and Transition Properties */
    transform-style: preserve-3d;
    backface-visibility: hidden;
    transition:
        transform 0.6s cubic-bezier(.25, 1, .5, 1),
        box-shadow 0.6s cubic-bezier(.25, 1, .5, 1),
        background-color 0.4s ease;
}

/* Enhanced 3D Hover State */
.spirituality-card:hover {
    /* Lifts up, tilts slightly back, and scales up */
    transform: translateY(-16px) rotateX(4deg) scale(1.02);
    box-shadow: rgba(184, 134, 38, 0.6) -8px 8px, rgba(184, 134, 38, 0.5) -14px 14px, rgba(184, 134, 38, 0.4) -20px 20px, rgba(184, 134, 38, 0.3) -26px 26px, rgba(184, 134, 38, 0.15) -32px 32px;
    background-color: #ffffff;
}

/* Push text into the Z-space on hover */
.spirituality-card h3,
.spirituality-card p {
    transition: transform 0.6s var(--ease);
    transform: translateZ(0px);
}

.spirituality-card:hover h3 {
    transform: translateZ(30px);
}

.spirituality-card:hover p {
    transform: translateZ(20px);
}
.spirituality-section .title-rule-separator {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 12px !important;
    margin-top: 10px !important;
    margin-bottom: 90px !important;
}

.spirituality-section .title-rule-separator .bar {
    display: inline-block !important;
    width: 60px !important;
    height: 1px !important;
    background-color: #c9a84c !important;
}

.spirituality-section .title-rule-separator .dot {
    display: inline-block !important;
    width: 6px !important;
    height: 6px !important;
    transform: rotate(45deg) !important;
    background-color: #c9a84c !important;
}

/* ===================== WHITE PURE ICON BADGES ===================== */
.icon {
    width: 88px;
    height: 88px;
    margin: 0 auto 32px;
    border-radius: 50%;
    /* Smooth circle */
    background: #ffffff;
    /* Pure White background */
    display: flex;
    justify-content: center;
    align-items: center;

    /* Elegant structural shadows instead of colored glows */
    box-shadow:
        0 8px 20px rgba(20, 15, 8, 0.06),
        0 1px 3px rgba(0, 0, 0, 0.02),
        inset 0 0 0 1px rgba(194, 138, 91, 0.1);

    transform: translateZ(0px);
    transition: transform 0.6s cubic-bezier(.34, 1.56, .64, 1), box-shadow 0.6s ease;
}

.spirituality-card:hover .icon {
    /* Pops the icon further out into the 3D plane */
    transform: translateZ(50px) scale(1.1);
    box-shadow: 0 15px 30px rgba(20, 15, 8, 0.12);
}

/* SVGs colored to match your terracotta brand scheme beautifully */
.icon svg {
    width: 40px;
    height: 40px;
    transition: transform 0.5s ease;
}

.icon svg path,
.icon svg circle {
    stroke: var(--terracotta) !important;
    fill: none !important;
    stroke-width: 2px !important;
}

/* Specific inner fill handling for the flame/solitude paths */
.icon .filled-path {
    fill: rgba(194, 138, 91, 0.15) !important;
}

/* ===================== CONTINUOUS FLOATING ANIMATIONS ===================== */
/* Subtle idle animations so the page feels alive even before hovering */
@keyframes floatUp {
    0% {
        transform: translateY(0px) rotate(0deg);
    }

    50% {
        transform: translateY(-6px) rotate(0.5deg);
    }

    100% {
        transform: translateY(0px) rotate(0deg);
    }
}

@keyframes floatDown {
    0% {
        transform: translateY(0px) rotate(0deg);
    }

    50% {
        transform: translateY(6px) rotate(-0.5deg);
    }

    100% {
        transform: translateY(0px) rotate(0deg);
    }
}

/* Staggering the idle animations across cards */
.spirituality-grid .spirituality-card:nth-child(odd) {
    animation: floatUp 7s ease-in-out infinite;
}

.spirituality-grid .spirituality-card:nth-child(even) {
    animation: floatDown 8s ease-in-out infinite;
}

/* Pause animations when hovering so the 3D mouse actions take priority */
.spirituality-grid:hover .spirituality-card {
    animation-play-state: paused;
}

/* Card Content Typography */
.spirituality-card h3 {
    font-family: 'Playfair Display', serif;
    margin-bottom: 14px;
    font-size: 22px;
    font-weight: 600;
    color: var(--ink);
    line-height: 1.3;
}

.spirituality-card p {
    font-family: 'Jost', sans-serif;
    color: var(--text-muted);
    line-height: 1.8;
    font-size: 15px;
}

/* Scroll Stagger Delays */
.spirituality-grid .spirituality-card:nth-child(1) {
    transition-delay: 0s;
}

.spirituality-grid .spirituality-card:nth-child(2) {
    transition-delay: .1s;
}

.spirituality-grid .spirituality-card:nth-child(3) {
    transition-delay: .2s;
}

.spirituality-grid .spirituality-card:nth-child(4) {
    transition-delay: .3s;
}

/* Responsive adjustments */
@media(max-width:991px) {
    .spirituality-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }

    .spirituality-card {
        animation: none !important;
    }

    /* Disable idle motion on tablets */
}

@media(max-width:600px) {
    .spirituality-grid {
        grid-template-columns: 1fr;
    }
}

/* ===================== RESPONSIVE STYLES ===================== */
@media(max-width:991px) {
    .mission-hero {
        grid-template-columns: 1fr;
        min-height: auto;
    }

    .mission-right {
        height: 380px;
        grid-row: 2;
    }

    .mission-left {
        padding: 64px 36px;
    }

    .mission-left h1 {
        font-size: 42px;
    }

    .years-badge {
        right: 36px;
        top: 36px;
    }

    .spirituality-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width:600px) {
    .mission-left {
        padding: 52px 24px;
    }

    .mission-left h1 {
        font-size: 34px;
    }

    .years-badge {
        right: 20px;
        top: 20px;
        width: 140px;
        padding: 20px 16px;
    }

    .years-badge h2 {
        font-size: 34px;
    }

    .spirituality-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .mission-eyebrow,
    .mission-eyebrow2,
    .eyebrow-sub {
        font-size: 12px;
        letter-spacing: 2.5px;
        gap: 8px;
    }

    .mission-eyebrow .line,
    .eyebrow-sub .line {
        width: 35px;
    }

    .mission-eyebrow2 .line {
        width: 40px;
    }
}

@media (max-width: 480px) {
    .mission-eyebrow,
    .mission-eyebrow2,
    .eyebrow-sub {
        font-size: 11px;
        letter-spacing: 1.5px;
        gap: 6px;
        justify-content: center;
        text-align: center;
    }

    .mission-eyebrow .line,
    .mission-eyebrow2 .line,
    .eyebrow-sub .line {
        width: 20px;
    }

    .mission-eyebrow .cross,
    .mission-eyebrow2 .cross,
    .eyebrow-sub .cross {
        font-size: 13px;
    }
}

/* ============================================================
    MISSION FIELDS SECTION (2-Column Grid Layout)
   ============================================================ */
.fields-section {
    padding: 80px 24px;
    background: #ffffff;
    border-top: 1px solid rgba(194, 138, 91, 0.15);
}

.fields-section .container {
    max-width: 1240px;
    margin: 0 auto;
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
    font-family: 'Playfair Display', serif;
    font-size: 36px;
    color: var(--ink);
    font-weight: 700;
    margin-bottom: 16px;
    line-height: 1.25;
    border-left: 4px solid var(--terracotta);
    padding-left: 18px;
    text-align: left;
}

.fields-intro-sticky p {
    font-size: 16px;
    line-height: 1.8;
    color: var(--text-muted);
    font-family: 'Jost', sans-serif;
    text-align: left;
}

.fields-cards-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
}

.field-item-card {
    background: var(--cream);
    padding: 35px 30px;
    border-radius: 16px;
    border-top: 4px solid var(--terracotta);
    box-shadow: 0 15px 35px rgba(20, 15, 8, 0.06);
    transition: transform 0.4s var(--ease), box-shadow 0.4s var(--ease), background-color 0.4s ease;
    text-align: left;
}

.field-item-card:hover {
    transform: translateY(-6px);
    background: #ffffff;
    box-shadow: 0 25px 50px rgba(20, 15, 8, 0.12);
}

.field-item-card .icon-box {
    font-size: 32px;
    color: var(--terracotta);
    margin-bottom: 18px;
}

.field-item-card p {
    font-size: 15px;
    line-height: 1.8;
    color: var(--ink);
    font-family: 'Jost', sans-serif;
    margin: 0;
}

@media (max-width: 1024px) {
    .fields-grid-layout {
        grid-template-columns: 1fr;
        gap: 36px;
    }

    .fields-intro-sticky {
        position: static;
    }
}

@media (max-width: 768px) {
    .fields-cards-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
}
</style>

<section class="mission-section">

    <div class="mission-hero">

        <div class="mission-left" data-aos="fade-right">
            <div class="mission-eyebrow"><span class="line"></span><span class="cross">†</span> OUR MISSION <span class="cross">†</span><span class="line"></span></div>
            <h2 class="white mb-16">
                Our Mission &amp;
                <span>Passionist Spirituality</span>
            </h2>

            <div class="divider">
                <span class="bar"></span>
                <span class="glyph">&#10014;</span>
                <span class="bar"></span>
            </div>

            <p class="hero-lead">
                Rooted in 250 years of Cross-centered spirituality,
                we seek to heal and be healed by the power of the Cross.
            </p>

            <div class="eyebrow-sub"><span class="line"></span><span class="cross">†</span> OUR MISSION STATEMENT <span class="cross">†</span><span class="line"></span></div>
            <h2 class="">A Call To Compassion &amp; Faith</h2>
            <p class="mission-statement-text">
                We the Passionist family of priests, brothers and laity
                reach out with compassion to the crucified of today;
                keeping with our commitment to the primal call to keep alive
                the memory of the Passion through community life, prayer,
                text ministry of the Word and Sacraments, enlightening young minds,
                care for creation and service to the needy.
            </p>
        </div>

        <div class="mission-right" data-aos="fade-up-left">
            <div class="img-wrap">
                <img src="../assets/images/welcome/our_mission.jpg" alt="Interior of a Passionist church">
            </div>

           
        </div>

    </div>

    <div class="spirituality-section">
        <div class="section-title" data-aos="fade-up">
            <div class="mission-eyebrow2"><span class="line"></span><span class="cross">†</span> PASSIONIST SPIRITUALITY <span class="cross">†</span><span class="line"></span></div>
            <h2>The Heart of Our Charism</h2>
            <div class="title-rule-separator">
                <span class="bar"></span>
                <span class="dot"></span>
                <span class="bar"></span>
            
         </div>
        </div>

        <div class="spirituality-grid">

            <div class="spirituality-card" data-aos="fade-up">
                <div class="icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2V22M6 7H18" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M12 5L15 8M12 5L9 8" stroke-linecap="round" />
                    </svg>
                </div>
                <h3>Cross-Centered Prayer</h3>
                <p>Meditation on Christ's Passion as the easiest path to holiness.</p>
            </div>

            <div class="spirituality-card" data-aos="fade-up" data-aos-delay="100">
                <div class="icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17 21V19C17 16.7909 15.2091 15 13 15H5C2.79086 15 1 16.7909 1 19V21"
                             stroke-linecap="round" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21V19C22.9986 17.1841 21.7848 15.5843 20 15.08" stroke-linecap="round" />
                        <circle cx="17" cy="7" r="3" />
                    </svg>
                </div>
                <h3>Community Life</h3>
                <p>Living together to support our apostolic mission.</p>
            </div>

            <div class="spirituality-card" data-aos="fade-up" data-aos-delay="200">
                <div class="icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M12 21.35L10.55 20.03C5.4 15.36 2 12.28 2 8.5C2 5.42 4.42 3 7.5 3C9.24 3 10.91 3.81 12 5.09C13.09 3.81 14.76 3 16.5 3C19.58 3 22 5.42 22 8.5C22 12.28 18.6 15.36 13.45 20.04L12 21.35Z"
                            stroke-width="1.5" />
                    </svg>
                </div>
                <h3>Service To The Crucified</h3>
                <p>Reaching out with compassion to those who suffer today.</p>
            </div>

            <div class="spirituality-card" data-aos="fade-up" data-aos-delay="300">
                <div class="icon">
                    <img src="../assets/media/pray.png" class="card-image-asset" alt="Solitude and Prayer">
                </div>
                <h3>Solitude &amp; Prayer</h3>
                <p>Prayer, solitude, abstinence and fasting for spiritual growth.</p>
            </div>

        </div>
    </div>

    <!-- ============================================================
        MISSION FIELDS SECTION
       ============================================================ -->

</section>