<?php
/**
 * welcome.php
 * Premium Welcome Section: Content Left / Image Right variant
 * Simplified with pure design feature frames.
 */
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght=0,500;0,600;0,700;1,400&family=Jost:wght@300;400;500;600&display=swap"
    rel="stylesheet">

<style>
:root {
    --wp-bg-cream: #faf6f0;
    --wp-ink-dark: #3a2312;
    --wp-gold: #b88626;
    --wp-gold-hover: #9c6f1d;
    --wp-text-body: #4a3f35;
    --wp-card-bg: rgba(255, 255, 255, 0.75);
    --radius-custom: 16px;
    --font-serif: 'Playfair Display', serif;
    --font-sans: 'Jost', sans-serif;
    --ease-smooth: cubic-bezier(0.25, 1, 0.5, 1);
}

.wp-welcome-section {
    background-color: var(--wp-bg-cream);
    color: var(--wp-ink-dark);
    font-family: var(--font-sans);
    padding: 60px 0;
    margin: 0;
    width: 100%;
    overflow: hidden;
    position: relative;
}

/* Subtle background decorative leaf vector placeholder */
.wp-welcome-section::after {
    content: '';
    position: absolute;
    left: -50px;
    bottom: -50px;
    width: 350px;
    height: 450px;
   
    background-size: contain;
    background-repeat: no-repeat;
    opacity: 0.04;
    pointer-events: none;
    z-index: 1;
}

.wp-welcome-grid {
    display: grid;
    grid-template-columns: 54% 46%;
    align-items: center;
    max-width: 1320px;
    margin: 0 auto;
    padding: 0 20px;
    position: relative;
    z-index: 2;
}

/* ---------- LEFT SIDE: TYPOGRAPHY CONTENT ---------- */
.wp-content-side {
    padding: 40px 40px 40px 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.wp-eyebrow-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin-bottom: 20px;
}

.wp-eyebrow-text {
    display: flex;
    align-items: center;
    justify-content: center !important;
    width: 100%;
    max-width: 100%;
    text-align: center;
    gap: 12px;
    color: #c9a84c !important;
    font-weight: 600;
    letter-spacing: 4px;
    font-size: 14px;
    text-transform: uppercase;
    margin-bottom: 0px !important;
}

.wp-eyebrow-text .cross {
    font-size: 16px;
    color: #c9a84c !important;
    font-weight: 400;
    position: relative;
    top: -1px;
    flex-shrink: 0;
}

.wp-eyebrow-text .line {
    width: 60px;
    max-width: 60px;
    flex-shrink: 1;
    height: 1px;
    background: #c9a84c !important;
    display: inline-block;
}
/* Main Display Title H2 Styling */
.wp-content-side h2 {
    font-family: var(--font-serif);
    font-size: clamp(30px, 3.5vw, 24px);
    font-weight: 600;
    color: var(--wp-ink-dark);
    line-height: 1.25;
    margin: 0 0 24px 0;
    letter-spacing: -0.01em;
}

.wp-welcome-section .title-rule-separator {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 12px !important;
    padding-bottom: 30px !important;
}

.wp-welcome-section .title-rule-separator .bar {
    display: inline-block !important;
    width: 60px !important;
    height: 1px !important;
    background-color: #c9a84c !important;
}

.wp-welcome-section .title-rule-separator .dot {
    display: inline-block !important;
    width: 6px !important;
    height: 6px !important;
    transform: rotate(45deg) !important;
    background-color: #c9a84c !important;
}
/* Text Body Blocks */
.wp-narrative-p {
    color: var(--wp-text-body);
    font-size: 15.5px;
    line-height: 1.75;
    margin: 0 0 20px 0;
    font-weight: 400;
    text-align: justify;
}

/* ---------- THREE COLUMN FEATURE CARDS (DESIGN FRAME ONLY) ---------- */
.wp-features-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-top: 24px;
    margin-bottom: 36px;
}

.wp-feature-card {
    background: var(--wp-card-bg);
    border: 1px solid rgba(184, 134, 38, 0.12);
    border-radius: var(--radius-custom);
    min-height: 120px;
    /* Added minimum height to keep the design presentable without text */
    padding: 24px 14px;
    text-align: center;
    box-shadow: 0 8px 24px rgba(58, 35, 18, 0.02);
    transition: transform 0.3s var(--ease-smooth), border-color 0.3s var(--ease-smooth), background-color 0.3s ease;
}

.wp-feature-card:hover {
    transform: translateY(-4px);
    border-color: rgba(184, 134, 38, 0.3);
    background-color: #ffffff;
}

/* ---------- ACTION CTAS ---------- */
.wp-cta-container {
    display: flex;
    justify-content: flex-start;
    width: 100%;
}

.wp-discover-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background-color: #b88626;
    color: #fff;
    font-family: var(--font-sans);
    font-weight: 500;
    font-size: 13px;
    letter-spacing: 1px;
    text-transform: uppercase;
    text-decoration: none;
    padding: 13px 32px;
    border-radius: 25px;
    box-shadow: rgba(45, 35, 66, 0.4) 0 2px 4px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #8a651c 0 -3px 0 inset;
    transition: background-color 0.25s ease, transform 0.2s ease, box-shadow 0.25s ease;
}

.wp-discover-btn svg {
    width: 14px;
    height: 14px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2.5;
    transition: transform 0.2s ease;
}

.wp-discover-btn:hover {
    background-color: #a07520;
    transform: translateY(-2px);
    box-shadow: rgba(45, 35, 66, 0.4) 0 4px 8px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #8a651c 0 -3px 0 inset;
}

.wp-discover-btn:active {
    box-shadow: #8a651c 0 3px 7px inset;
    transform: translateY(2px);
}

.wp-discover-btn:hover svg {
    transform: translateX(3px);
}

/* ---------- RIGHT SIDE: DUAL ARCHED GRAPHIC FRAME ---------- */
.wp-visual-side {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    padding-left: 30px;
}

.wp-image-container {
    position: relative;
    width: 100%;
    max-width: 520px;
    overflow: hidden;
    border-radius: var(--radius-custom);
    filter: drop-shadow(5px 5px 5px #ecdca6);
}

.wp-image-container img.main-graphic {
    width: 100%;
    height: auto;
    display: block;
    object-fit: contain;
}

/* ---------- RESPONSIVE MEDIA BREAKPOINTS ---------- */
@media (max-width: 991px) {
    .wp-welcome-grid {
        grid-template-columns: 1fr;
        padding: 0 30px;
    }

    .wp-visual-side {
        padding-left: 0;
        margin-top: 40px;
    }

    .wp-image-container {
        max-width: 440px;
    }

    .wp-content-side {
        padding: 20px 0;
    }

    .wp-eyebrow-container {
        align-items: center;
    }

    .wp-cta-container {
        justify-content: center;
    }
}

@media (max-width: 768px) {
    .wp-features-row {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .wp-feature-card {
        padding: 24px;
    }

    .wp-eyebrow-text {
        font-size: 12px;
        letter-spacing: 2.5px;
        gap: 8px;
    }

    .wp-eyebrow-text .line {
        width: 35px;
    }
}

@media (max-width: 480px) {
    .wp-eyebrow-text {
        font-size: 11px;
        letter-spacing: 1.5px;
        gap: 6px;
    }

    .wp-eyebrow-text .line {
        width: 20px;
    }

    .wp-eyebrow-text .cross {
        font-size: 13px;
    }
}
</style>

<section class="wp-welcome-section">
    <div class="wp-welcome-grid">

        <div class="wp-content-side" data-aos="fade-right">

            <div class="wp-eyebrow-container">
                <span class="wp-eyebrow-text"><span class="line"></span><span class="cross">†</span> WELCOME <span class="cross">†</span><span class="line"></span></span>
            </div>

            <h2>Called to Keep Alive the Memory of the Passion</h2>
          <div class="title-rule-separator">
                <span class="bar"></span>
                <span class="dot"></span>
                <span class="bar"></span>
            
         </div>

            <p class="wp-narrative-p">The <strong>St. Thomas the Apostle Vice Province, India (THOM-India), of the Congregation
                of the Passion of Jesus Christ (CP)</strong> , is a religious congregation dedicated to proclaiming God's love
                through the
                Passion, Death, and Resurrection of Jesus Christ, serving the poorest and most marginalized in society.
                At the invitation of St. Mother Teresa, the first Passionist community was established in India to
                continue this mission of faith, compassion, and service.</p>

            <p class="wp-narrative-p">Rooted in prayer, community life, and pastoral ministry, we accompany people on
                their spiritual journey, bringing hope, comfort, and the transforming message of Christ's redeeming love
                to those who suffer.</p>


            <div class="wp-cta-container">
                <a class="wp-discover-btn" href="?page=about"> 
                    Discover Our Story
                    <svg viewBox="0 0 24 24">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </a>
            </div>

        </div>

        <div class="wp-visual-side" data-aos="fade-left">
            <div class="wp-image-container">
                <img class="main-graphic" src="../assets/images/welcome/welcome.PNG"
                    alt="St. Mother Teresa and Passionist Foundation Saint Artwork">
            </div>
        </div>

    </div>
</section>