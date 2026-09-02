<?php
/**
 * Template Name: Donate
 * Description: Premium dynamic church donation interface featuring automatic clockwise layout arcs, custom Passionist cross icons, and verification fields.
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
    DESIGN SYSTEM CORE TOKENS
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

}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background-color: var(--vp-cream-bg);
}

.donate-wrapper {
    font-family: 'Poppins', sans-serif;
    color: var(--vp-dark-text);
    overflow-x: hidden;
    padding-bottom: 100px;
}

.donate-wrapper h1,
.donate-wrapper h2,
.donate-wrapper h3,
.donate-wrapper h4 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
    TITLE BANNER
   ============================================================ */
.title-banner {
    padding: 70px 20px;
    text-align: center;
    /* border-top: 4px solid var(--vp-gold);
    border-bottom: 4px solid var(--vp-gold); */
    /* background: var(--vp-brown-medium); */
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
    SECTION HEADERS
   ============================================================ */
.section-header {
    text-align: center;
    margin-bottom: 70px;
    padding-top: 60px;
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

.section-header h2 {
    font-size: 36px;
    color: var(--vp-brown-deep);
    font-weight: 800;
    padding-bottom: 30px;
}

.section-header .sub {
    font-size: 15px;
    color: var(--vp-gray-text);
    max-width: 850px;
    margin: 20px auto 20px;
    line-height: 1.6;
}

/* Eyebrow dynamic custom cross icon structural sizing scale */
.custom-eyebrow-cross {
    width: 18px;
    height: 18px;
    color: var(--vp-gold);
    display: inline-block;
    vertical-align: middle;
}

.section-header .divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

.section-header .divider .bar {
    width: 60px;
    height: 1px;
    background:  #c9a84c;
    border-radius: 2px;
}

.section-header .divider .dot {
    width: 6px;
    height: 6px;
    background: #c9a84c;
    transform: rotate(45deg) !important;
}

.sub-heading{
    font-size: 14px;
    color: #2c1810;;
    max-width: 800px;
    margin: 20px auto 20px;
    line-height: 1.6;
}
/* ============================================================
    AUTOMATED CLOCKWISE CIRCULAR DISPLAY INTERFACE
   ============================================================ */
.showcase-container {
    max-width: 1300px;
    margin: 0 auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 50px;
    align-items: center;
}

.timeline-list {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.timeline-item {
    display: flex;
    gap: 20px;
    padding: 20px;
    border-radius: 12px;
    background: var(--vp-white);
    border: 1px solid rgba(201, 164, 92, 0.15);
    box-shadow: var(--shadow-soft);
}

/* High contrast custom church cross badge layout container */
.timeline-num {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #b88626;
    color: var(--vp-white);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    padding: 9px;
    box-shadow: 0 4px 10px rgba(184, 134, 38, 0.2);
}

.timeline-num svg {
    width: 100%;
    height: 100%;
    display: block;
}

.timeline-text h3 {
    font-size: 18px;
    color: var(--vp-brown-deep);
    font-weight: 700;
    margin-bottom: 6px;
}

.timeline-text p {
    font-size: 14px;
    color: var(--vp-gray-text);
    line-height: 1.6;
    text-align: justify;
}

/* ============================================================
    SCROLL-TRIGGERED 1-BY-1 CLOCKWISE ENTRANCE ENGINE
   ============================================================ */
.orbit-graphic-hub {
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    width: 100%;
    aspect-ratio: 1/1;
    max-width: 500px;
    margin: 0 auto;

    /* Tracks scroll depth context inside viewport frame */
    view-timeline-name: --hub-view;
    view-timeline-axis: block;
}

/* Elegant Dotted Outer Track Line */
.orbit-graphic-hub::before {
    content: '';
    position: absolute;
    width: 93%;
    height: 93%;
    border-radius: 50%;
    border: 2px dashed #b88626;
    opacity: 0.5;
    z-index: 1;
    animation: continuousOrbitRotate 40s linear infinite;
}

/* Base Configuration for all Satellite Nodes */
.orbit-satellite-node {
    position: absolute;
    width: 66px;
    height: 66px;
    border-radius: 50%;
    background: #b88626;
    border: 3px solid #fff;
    /* Sharp high-contrast premium layout border cut */
    box-shadow: 0 6px 20px rgba(184, 134, 38, 0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 5;
    transform: translate(-50%, -50%);
    opacity: 1;
}

@supports (animation-timeline: scroll()) {
    .orbit-satellite-node {
        animation-name: scrollClockwiseReveal;
        animation-fill-mode: both;
        animation-timeline: --hub-view;
    }
}

.orbit-satellite-node img {
    width: 36px;
    height: 36px;
    object-fit: contain;
    display: block;
    filter: brightness(0) invert(1);
    /* Pure white icon matrix profiles */
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.orbit-satellite-node:hover img {
    transform: scale(1.18);
}

/* ============================================================
    ALL 5 NODES PREMIUM COMPLEMENTARY BREATHING RING ACCENTS
   ============================================================ */
.orbit-satellite-node::after {
    content: '';
    position: absolute;
    top: -8px;
    left: -8px;
    right: -8px;
    bottom: -8px;
    border-radius: 50%;
    border: 1.5px solid #b88626;
    pointer-events: none;
    opacity: 0.7;
    animation: ambientBreathing 3s infinite ease-in-out;
}

/* Staggered micro-delays for ambient loop pulses */
.orbit-satellite-node[data-position="1"]::after {
    animation-delay: 0.2s;
}

.orbit-satellite-node[data-position="2"]::after {
    animation-delay: 0.4s;
}

.orbit-satellite-node[data-position="3"]::after {
    animation-delay: 0.6s;
}

.orbit-satellite-node[data-position="4"]::after {
    animation-delay: 0.8s;
}

.orbit-satellite-node[data-position="5"]::after {
    animation-delay: 1.0s;
}

/* ============================================================
    EXACT 12 O'CLOCK TO 6 O'CLOCK RADIAL SCROLL INTERSECTIONS
   ============================================================ */

/* Node 1: Exactly 12 o'clock (Top) - Triggers first */
.orbit-satellite-node[data-position="1"] {
    top: 3.5%;
    left: 50%;
    animation-range: entry 15% contain 35%;
}

/* Node 2: Roughly 1:30 position */
.orbit-satellite-node[data-position="2"] {
    top: 17%;
    left: 83%;
    animation-range: entry 28% contain 48%;
}

/* Node 3: Exactly 3 o'clock (Right Edge Center Middle) */
.orbit-satellite-node[data-position="3"] {
    top: 50%;
    left: 96.5%;
    animation-range: entry 41% contain 61%;
}

/* Node 4: Roughly 4:30 position */
.orbit-satellite-node[data-position="4"] {
    top: 83%;
    left: 83%;
    animation-range: entry 54% contain 74%;
}

/* Node 5: Exactly 6 o'clock (Bottom End-Node) */
.orbit-satellite-node[data-position="5"] {
    top: 96.5%;
    left: 50%;
    animation-range: entry 67% contain 87%;
}

/* Central Core Window Styling Container */
.central-core-window {
    width: 75%;
    height: 75%;
    border-radius: 50%;
    border: 4px solid #b88626;
    box-shadow: var(--shadow-hover);
    position: relative;
    z-index: 2;
    overflow: hidden;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
}

.central-core-window .core-bg-image {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: 1;
    transition: transform 0.8s ease;
}

.central-core-window:hover .core-bg-image {
    transform: scale(1.08);
}

/* ============================================================
    ANIMATION RUNTIME ENGINES
   ============================================================ */
@keyframes scrollClockwiseReveal {
    0% {
        opacity: 0;
        transform: translate(-50%, -50%) scale(0.3) rotate(-65deg);
    }

    100% {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1) rotate(0deg);
    }
}

@keyframes ambientBreathing {

    0%,
    100% {
        transform: scale(1);
        opacity: 0.7;
    }

    50% {
        transform: scale(1.06);
        opacity: 0.25;
    }
}

@keyframes continuousOrbitRotate {
    0% {
        transform: rotate(0deg);
    }

    100% {
        transform: rotate(360deg);
    }
}

/* ============================================================
    BANK ACCOUNT DETAILS SECTION
   ============================================================ */
.bank-details-card {
    max-width: 900px;
    margin: 0 auto;
    background: var(--vp-white);
    border-radius: 20px;
    border: 1px solid rgba(201, 164, 92, 0.15);
    box-shadow: var(--shadow-soft);
    overflow: hidden;
}

.bank-card-header {
    background: var(--vp-brown-deep);
    padding: 24px;
    text-align: center;
    border-bottom: 3px solid var(--vp-gold);
    color: var(--vp-white);
}

.bank-card-header i {
    font-size: 28px;
    color: var(--vp-gold);
    margin-bottom: 6px;
}

.bank-card-header h3 {
    font-size: 22px;
    letter-spacing: 0.5px;
}

.bank-grid-fields {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    padding: 35px;
}

.bank-field-box {
    background: var(--vp-cream-bg);
    border: 1px solid rgba(44, 24, 16, 0.06);
    border-radius: 10px;
    padding: 14px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.field-label-group span {
    display: block;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--vp-gray-text);
    font-weight: 600;
}

.field-label-group strong {
    font-size: 15px;
    color: var(--vp-brown-deep);
}

.btn-copy-data {
    background: transparent;
    border: none;
    color: var(--vp-gold);
    cursor: pointer;
    font-size: 16px;
    padding: 6px;
    transition: var(--transition-smooth);
}

.btn-copy-data:hover {
    color: var(--vp-brown-deep);
    transform: scale(1.15);
}

/* ============================================================
    VERIFICATION AUDIT TRANSACTION FORM
   ============================================================ */
.audit-form-container {
    max-width: 900px;
    margin: 0 auto;
    background: var(--vp-white);
    border-radius: 20px;
    box-shadow: var(--shadow-soft);
    padding: 40px;
    border: 1px solid rgba(201, 164, 92, 0.1);
}

.form-grid-layout {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
}

.form-full-row {
    grid-column: span 2;
}

.input-block {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.input-block label {
    font-size: 13px;
    font-weight: 600;
    color: var(--vp-brown-deep);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.input-block label span {
    color: #c93b5c;
}

.input-field {
    font-family: 'Poppins', sans-serif;
    font-size: 14.5px;
    padding: 12px 16px;
    background: var(--vp-cream-bg);
    border: 1px solid rgba(44, 24, 16, 0.1);
    border-radius: 8px;
    color: var(--vp-dark-text);
    transition: var(--transition-smooth);
    width: 100%;
}

.input-field:focus {
    outline: none;
    border-color: var(--vp-gold);
    background: var(--vp-white);
    box-shadow: 0 0 0 3px rgba(201, 164, 92, 0.15);
}

textarea.input-field {
    resize: vertical;
    min-height: 110px;
}

.file-upload-wrapper {
    position: relative;
    width: 100%;
    cursor: pointer;
}

.file-upload-facade {
    display: flex;
    align-items: center;
    gap: 12px;
    background: var(--vp-cream-bg);
    border: 2px dashed rgba(201, 164, 92, 0.4);
    padding: 14px;
    border-radius: 8px;
    cursor: pointer;
    justify-content: center;
    color: var(--vp-brown-medium);
    font-weight: 500;
    font-size: 14px;
    transition: var(--transition-smooth);
    pointer-events: none; /* Allows click events to pass through directly to input */
    position: relative;
    z-index: 1;
}

.file-upload-wrapper input[type="file"] {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
    z-index: 10; /* Ensures file input is on top and clickable */
    display: block;
}

.file-upload-wrapper:hover .file-upload-facade {
    border-color: var(--vp-gold);
    background: rgba(201, 164, 92, 0.05);
}

.btn-submit-form {
    font-family: 'Poppins', sans-serif;
    background: #b88626;
    color: var(--vp-white);
    border: none;
    padding: 15px 40px;
    font-size: 15px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-radius: 50px;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(201, 164, 92, 0.3);
    transition: var(--transition-smooth);
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.btn-submit-form:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(201, 164, 92, 0.45);
}

.submit-align-box {
    text-align: center;
    margin-top: 24px;
}

/* ============================================================
    RESPONSIVE LAYOUT MEDIA QUERY BREAKPOINTS
   ============================================================ */
@media (max-width: 1024px) {
    .showcase-container {
        grid-template-columns: 1fr;
        gap: 60px;
    }

    .orbit-graphic-hub {
        max-width: 480px;
        margin: 40px auto 0;
    }
}

@media (max-width: 768px) {
    .title-banner h1 {
        font-size: 34px;
    }

    .section-header h2 {
        font-size: 28px;
    }

    .bank-grid-fields {
        grid-template-columns: 1fr;
        padding: 20px;
    }

    .form-grid-layout {
        grid-template-columns: 1fr;
    }

    .form-full-row {
        grid-column: span 1;
    }

    .submit-align-box {
        text-align: center;
    }

    .btn-submit-form {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="donate-wrapper">

    <section class="title-banner" data-aos="fade-down">
        <div class="container-fluid">
            <h1>Donate <span class="gold-text">&amp; Support</span></h1>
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

    <section class="section-header" data-aos="fade-up">
        <div class="container">
            <div class="eyebrow">
                <span class="line"></span>
                <span class="cross">†</span>
                Support the Passionist Mission
                <span class="cross">†</span>
                <span class="line"></span>
            </div>
            <h2>Ways You Can Make a Difference</h2>
            <div class="divider">
                <span class="bar"></span>
                <span class="dot"></span>
                <span class="bar"></span>
            </div>
            <p class="sub">Your generous contribution helps the Passionists continue their mission of proclaiming the love of Christ Crucified through evangelization, formation, education, social outreach, and care for those most in need. Every gift, 
                no matter the size, becomes a source of hope and compassion for the communities we serve.</p>
            <div class="sub-heading">
              <p>Together, let us share Christ's love and build a world of faith, hope, and charity.<br> Thank you for your generosity and prayers.</p>
            </div>
        </div>
    </section>

    <div class="showcase-container">
        <div class="timeline-list">
            <div class="timeline-item" data-aos="fade-right" data-aos-delay="0">
                <div class="timeline-num">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 2v18M7 8h10M10 5.5h4" />
                    </svg>
                </div>
                <div class="timeline-text">
                    <h3>Education for Underprivileged Children</h3>
                    <p>Help provide comprehensive access, textbooks, learning supplies, and certified academic
                        instructions for children originating from marginalized sectors and local villages.</p>
                </div>
            </div>
            <div class="timeline-item" data-aos="fade-right" data-aos-delay="100">
                <div class="timeline-num">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 2v18M7 8h10M10 5.5h4" />
                    </svg>
                </div>
                <div class="timeline-text">
                    <h3>Formation of Future Priests</h3>
                    <p>Support minor seminary pipelines, aspirancy terms, and senior theological paths. Your help fuels
                        spiritual, intellectual, and pastoral development courses required of incoming generation
                        seminarians.</p>
                </div>
            </div>
            <div class="timeline-item" data-aos="fade-right" data-aos-delay="200">
                <div class="timeline-num">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 2v18M7 8h10M10 5.5h4" />
                    </svg>
                </div>
                <div class="timeline-text">
                    <h3>Build a School</h3>
                    <p>Contribute structural assistance needed towards constructing stable educational centers,
                        repairing dilapidated classrooms, and delivering secure technological zones.</p>
                </div>
            </div>
            <div class="timeline-item" data-aos="fade-right" data-aos-delay="300">
                <div class="timeline-num">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 2v18M7 8h10M10 5.5h4" />
                    </svg>
                </div>
                <div class="timeline-text">
                    <h3>Music Ministry &amp; Studio Development</h3>
                    <p>Fund crucial acquisitions for production gear and acoustic outfitting. Help build a modern music
                        operations workspace designated for youth liturgy work and recording projects.</p>
                </div>
            </div>
            <div class="timeline-item" data-aos="fade-right" data-aos-delay="400">
                <div class="timeline-num">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 2v18M7 8h10M10 5.5h4" />
                    </svg>
                </div>
                <div class="timeline-text">
                    <h3>Social Outreach Programs</h3>
                    <p>Direct emergency relief resources, feeding system foundations, and support actions dedicated
                        strictly toward aiding vulnerable populations, isolated widows, and forgotten regional poor.</p>
                </div>
            </div>
        </div>

        <div class="orbit-graphic-hub" data-aos="zoom-in" data-aos-delay="200">
            <div class="central-core-window">
                <img class="core-bg-image" src="assets/images/donate/donate.png" alt="Support our mission"
                    onerror="this.style.display='none'">
            </div>

            <div class="orbit-satellite-node" data-position="1">
                <img src="assets/images/donate/icon-education.png" alt="Education">
            </div>
            <div class="orbit-satellite-node" data-position="2">
                <img src="assets/images/donate/icon-priest.png" alt="Priestly Formation">
            </div>
            <div class="orbit-satellite-node" data-position="3">
                <img src="assets/images/donate/icon-school.png" alt="School Building">
            </div>
            <div class="orbit-satellite-node" data-position="4">
                <img src="assets/images/donate/icon-music.png" alt="Music Ministry">
            </div>
            <div class="orbit-satellite-node" data-position="5">
                <img src="assets/images/donate/icon-outreach.png" alt="Social Outreach">
            </div>
        </div>
    </div>
<!-- 
    <section class="section-header">
        <div class="container">
            <div class="eyebrow">
                <span class="line"></span>
                <i class="fa-solid fa-building-columns"></i>
                Direct Bank Transfer
                <i class="fa-solid fa-building-columns"></i>
                <span class="line"></span>
            </div>
            <h2>Account Details</h2>
            <p class="sub">You can route electronic donations straight using the bank records noted below.</p>
        </div>
    </section>

    <div class="bank-details-card" data-aos="fade-up">
        <div class="bank-card-header">
            <i class="fa-solid fa-shield-halved"></i>
            <h3>Official Remittance Account</h3>
        </div>
        <div class="bank-grid-fields">
            <div class="bank-field-box">
                <div class="field-label-group">
                    <span>Account Name</span>
                    <strong id="copy-acc-name">Congregation of the Passion Local Fund</strong>
                </div>
                <button class="btn-copy-data" onclick="copyValue('copy-acc-name', this)"><i
                        class="fa-regular fa-copy"></i></button>
            </div>
            <div class="bank-field-box">
                <div class="field-label-group">
                    <span>Account Number</span>
                    <strong id="copy-acc-num">0118053000003250</strong>
                </div>
                <button class="btn-copy-data" onclick="copyValue('copy-acc-num', this)"><i
                        class="fa-regular fa-copy"></i></button>
            </div>
            <div class="bank-field-box">
                <div class="field-label-group">
                    <span>Bank Name</span>
                    <strong id="copy-bank">South Indian</strong>
                </div>
                <button class="btn-copy-data" onclick="copyValue('copy-bank', this)"><i
                        class="fa-regular fa-copy"></i></button>
            </div>
            <div class="bank-field-box">
                <div class="field-label-group">
                    <span>IFS Code</span>
                    <strong id="copy-ifsc">SIBL0000118</strong>
                </div>
                <button class="btn-copy-data" onclick="copyValue('copy-ifsc', this)"><i
                        class="fa-regular fa-copy"></i></button>
            </div>
            <div class="bank-field-box">
                <div class="field-label-group">
                    <span>Branch Name</span>
                    <strong id="copy-branch">Thoppumpady</strong>
                </div>
                <button class="btn-copy-data" onclick="copyValue('copy-branch', this)"><i
                        class="fa-regular fa-copy"></i></button>
            </div>
            <div class="bank-field-box">
                <div class="field-label-group">
                    <span>Swift Code</span>
                    <strong id="copy-swift">FDRLINBBXXX</strong>
                </div>
                <button class="btn-copy-data" onclick="copyValue('copy-swift', this)"><i
                        class="fa-regular fa-copy"></i></button>
            </div>
        </div>
    </div>

    <section class="section-header">
        <div class="container">
            <div class="eyebrow">
                <span class="line"></span>
                <i class="fa-solid fa-file-invoice"></i>
                Receipt Generation
                <i class="fa-solid fa-file-invoice"></i>
                <span class="line"></span>
            </div>
            <h2>Verify Your Contribution</h2>
            <p class="sub">Please fill out this context window after executing transactions to facilitate accounting
                documentation procedures.</p>
        </div>
    </section>

    <div class="audit-form-container" data-aos="fade-up" data-aos-delay="100">

        <form id="donate-form" method="POST" enctype="multipart/form-data" novalidate>
            <div class="form-grid-layout">
                <div class="input-block">
                    <label>Full Name <span>*</span></label>
                    <input type="text" name="donor_name" class="input-field" placeholder="John Doe" minlength="2" required>
                </div>
                <div class="input-block">
                    <label>Email Address <span>*</span></label>
                    <input type="email" name="donor_email" class="input-field" placeholder="johndoe@example.com" required>
                </div>
                <div class="input-block">
                    <label>Phone Number <span>*</span></label>
                    <input type="tel" name="donor_phone" class="input-field" placeholder="9876543210" maxlength="10" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                </div>
                <div class="input-block">
                    <label>Allocation Cause <span>*</span></label>
                    <select name="donation_cause" class="input-field" required>
                        <option value="" disabled selected>-- Select Cause --</option>
                        <option value="education">Education for Underprivileged Children</option>
                        <option value="priests">Formation of Future Priests</option>
                        <option value="school">Build a School</option>
                        <option value="music">Music Ministry &amp; Studio Development</option>
                        <option value="outreach">Social Outreach Programs</option>
                    </select>
                </div>
                <div class="input-block form-full-row">
                    <label>Transaction Reference Number / ID <span>*</span></label>
                    <input type="text" name="transaction_id" class="input-field" placeholder="TXN1234567890" minlength="4" required>
                </div>
                <div class="input-block form-full-row">
                    <label>Upload Payment Receipt <span>*</span></label>
                    <div class="file-upload-wrapper" onclick="this.querySelector('input[type=\'file\']').click()">
                        <div class="file-upload-facade">
                             <i class="fa-solid fa-cloud-arrow-up"></i> -->
                            <!-- <span id="receipt-filename">Choose Receipt File (PDF, JPG, PNG)</span>
                        </div>
                        <input type="file" name="receipt_file" id="receipt_file" accept=".pdf,.jpg,.jpeg,.png"
                            onchange="document.getElementById('receipt-filename').innerText = (this.files && this.files.length > 0) ? this.files[0].name : 'Choose Receipt File (PDF, JPG, PNG)';">
                    </div>
                </div>
                <div class="input-block form-full-row">
                    <label>Additional Notes / Message</label>
                    <textarea name="donor_message" class="input-field" placeholder="Write any message or intention here..."></textarea>
                </div>
            </div>
            <div class="submit-align-box">
                <button type="submit" class="btn-submit-form" id="donate-submit-btn">
                    <span id="donate-btn-text">Submit Verification</span>
                    <i class="fa-solid fa-paper-plane" id="donate-btn-icon"></i>
                </button>
            </div> -->

            <!-- Status Message (Bottom of Form)
            <div id="donate-status" style="display:none; padding:14px 18px; border-radius:10px; font-size:14px; font-weight:500; margin-top:22px; line-height:1.55; text-align:center;"></div>
        </form>
    </div> -->
</div>

<script>
// /* ---- Copy bank detail ---- */
// function copyValue(elementId, btn) {
//     var text = document.getElementById(elementId).innerText;
//     navigator.clipboard.writeText(text).then(function() {
//         var originalIcon = btn.innerHTML;
//         btn.innerHTML = '<i class="fa-solid fa-check" style="color: #2ed573;"></i>';
//         setTimeout(function() { btn.innerHTML = originalIcon; }, 2000);
//     });
// }

// /* ---- Donate Form SMTP Submit ---- */
// (function() {
//     function initDonateForm() {
//         const form       = document.getElementById('donate-form');
//         const statusDiv  = document.getElementById('donate-status');
//         const submitBtn  = document.getElementById('donate-submit-btn');
//         const btnText    = document.getElementById('donate-btn-text');
//         const btnIcon    = document.getElementById('donate-btn-icon');

//         if (!form || form.dataset.donateFormInit) return;
//         form.dataset.donateFormInit = 'true';

//         function resetBtn() {
//             submitBtn.disabled = false;
//             submitBtn.style.opacity = '1';
//             btnText.textContent = 'Submit Verification';
//             btnIcon.className = 'fa-solid fa-paper-plane';
//         }

//         form.addEventListener('submit', function (e) {
//             e.preventDefault();

//             // Reset status
//             statusDiv.style.display = 'none';
//             statusDiv.innerHTML = '';

//             // Loading state
//             submitBtn.disabled = true;
//             submitBtn.style.opacity = '0.8';
//             btnText.textContent = 'Sending...';
//             btnIcon.className = 'fa-solid fa-spinner fa-spin';

//             // 1. Validate Full Name
//             const donorName = (form.querySelector('input[name="donor_name"]').value || '').trim();
//             if (donorName.length < 2) {
//                 showStatus('Please enter your full name (minimum 2 characters).', 'error');
//                 resetBtn();
//                 return;
//             }

//             // 2. Validate Email Address
//             const donorEmail = (form.querySelector('input[name="donor_email"]').value || '').trim();
//             const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
//             if (!emailRegex.test(donorEmail)) {
//                 showStatus('Please enter a valid email address.', 'error');
//                 resetBtn();
//                 return;
//             }

//             // 3. Validate Phone Number (Strictly 10 digits)
//             const donorPhone = (form.querySelector('input[name="donor_phone"]').value || '').trim();
//             const cleanPhone = donorPhone.replace(/[^0-9]/g, '');
//             if (cleanPhone.length !== 10) {
//                 showStatus('Please enter a valid 10-digit mobile number.', 'error');
//                 resetBtn();
//                 return;
//             }

//             // 4. Validate Cause Selection
//             const donationCause = form.querySelector('select[name="donation_cause"]').value;
//             if (!donationCause) {
//                 showStatus('Please select an allocation cause.', 'error');
//                 resetBtn();
//                 return;
//             }

//             // 5. Validate Transaction Reference ID
//             const transactionId = (form.querySelector('input[name="transaction_id"]').value || '').trim();
//             if (transactionId.length < 4) {
//                 showStatus('Please enter a valid transaction reference number / ID.', 'error');
//                 resetBtn();
//                 return;
//             }

//             // 6. Validate Receipt File Upload
//             const receiptInput = form.querySelector('input[name="receipt_file"]');
//             if (!receiptInput || !receiptInput.files || receiptInput.files.length === 0) {
//                 showStatus('Please upload a payment receipt file.', 'error');
//                 resetBtn();
//                 return;
//             }

//             const formData = new FormData(form);

//             // Determine post URL dynamically
//             let postUrl = 'pages/donate/send_donate.php';
//             if (window.location.pathname.indexOf('/pages/donate/') !== -1) {
//                 postUrl = 'send_donate.php';
//             }

//             fetch(postUrl, {
//                 method: 'POST',
//                 body: formData
//             })
//             .then(function (response) {
//                 if (!response.ok) throw new Error('Network error');
//                 return response.json();
//             })
//             .then(function (data) {
//                 showStatus(data.message, data.success ? 'success' : 'error');
//                 if (data.success) {
//                     form.reset();
//                     document.getElementById('receipt-filename').innerText = 'Choose Receipt File (PDF, JPG, PNG)';
//                 }
//             })
//             .catch(function (err) {
//                 console.error(err);
//                 showStatus('An error occurred. Please try again later.', 'error');
//             })
//             .finally(function () {
//                 resetBtn();
//             });
//         });

//         function showStatus(message, type) {
//             statusDiv.innerHTML = message;
//             statusDiv.style.display = 'block';
//             if (type === 'success') {
//                 statusDiv.style.background = '#e6f4ea';
//                 statusDiv.style.color = '#137333';
//                 statusDiv.style.border = '1px solid #c2e7c9';
//             } else {
//                 statusDiv.style.background = '#fce8e6';
//                 statusDiv.style.color = '#c5221f';
//                 statusDiv.style.border = '1px solid #fad2cf';
//             }
//             statusDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
//         }
//     }

//     // SPA-safe: run immediately if DOM already loaded, otherwise wait
//     if (document.readyState === 'loading') {
//         document.addEventListener('DOMContentLoaded', initDonateForm);
//     } else {
//         initDonateForm();
//     }
// })();
 </script>