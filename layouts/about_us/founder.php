<?php

/**
 * Template Name: Founder Page
 * Description: Modern, responsive page celebrating our founder's life, vision, and legacy.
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
       ROOT VARIABLES (only those actually used)
    ============================================================ */
:root {
    --vp-brown-deep: #2c1810;
    --vp-gold: #855503;
    --vp-gold-light: #e8d5a8;
    --vp-gold-gradient: #855503;
    --vp-cream-bg: #f8f4ec;
    --vp-white: #ffffff;
    --vp-dark-text: #1a1a1a;
    --vp-gray-text: #6b6b6b;
    --shadow-hover: 0 30px 80px rgba(44, 24, 16, 0.15);
    --transition-smooth: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.founder-body-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
    overflow: clip;
}

.founder-body-wrapper h2,
.founder-body-wrapper h3,
.founder-body-wrapper h4,
.founder-body-wrapper h5 {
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
       SECTION HEADER
    ============================================================ */
.section-header {
    text-align: center;
    margin-bottom: 56px;
}

.section-header .eyebrow {
    font-size: 13px;
    letter-spacing: 5px;
    font-weight: 700;
    color: #c9a84c;
    text-transform: uppercase;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-bottom: 12px;
}

.section-header .eyebrow .line {
    width: 40px;
    height: 1px;
    background: #c9a84c;
}

.section-header .eyebrow .cross {
    font-size: 18px;
    color: #c9a84c;
}

.section-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: 40px;
    color: var(--vp-brown-deep);
    font-weight: 600;
    margin-bottom: 20px;
    letter-spacing: -0.5px;
    margin-bottom: 20px;
}

.section-header .sub {
    font-size: 16px;
    color: var(--vp-gray-text);
    font-weight: 300;
    max-width: 600px;
    margin: 0 auto 20px;
    line-height: 1.7;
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
       BIOGRAPHY SECTION
    ============================================================ */
.founder-bio {
    padding: 40px 0 40px;
    background: var(--vp-white);
}

.founder-bio .bio-content {
    display: flex;
    gap: 60px;
    align-items: flex-start;
}

.founder-bio .bio-image-wrapper {
    flex: 0 0 380px;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.founder-bio .bio-image {
    width: 100%;
    height: 480px;
    border-radius: 16px;
    overflow: hidden;
    position: relative;
    box-shadow: rgba(0, 0, 0, 0.25) 0px 14px 28px, rgba(0, 0, 0, 0.22) 0px 10px 10px;
    margin-bottom: 24px;
}

.founder-bio .bio-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
    display: block;
    transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
}

.founder-bio .bio-image:hover img {
    transform: scale(1.04);
}

.founder-bio .bio-caption-below {
    text-align: center;
}

.founder-bio .bio-caption-below h4 {
    font-family: 'Playfair Display', serif;
    font-size: 26px;
    color: var(--vp-brown-deep);
    margin-bottom: 6px;
    font-weight: 700;
}

.founder-bio .bio-caption-below .sub-title {
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    letter-spacing: 2.5px;
    color: #b08d4b;
    font-weight: 600;
    text-transform: uppercase;
}

.founder-bio .bio-text {
    flex: 1;
}

.founder-bio .bio-text .bio-intro {
    font-size: 18px;
    font-weight: 500;
    color: var(--vp-brown-deep);
    line-height: 1.8;
    margin-bottom: 20px;
    border-left: 4px solid var(--vp-gold);
    padding-left: 20px;
    text-align: justify;
}

.founder-bio .bio-text p {
    font-size: 15px;
    line-height: 1.8;
    color: var(--vp-gray-text);
    margin-bottom: 18px;
    text-align: justify;
}

.founder-bio .bio-text .info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin: 20px 0 16px;
    padding: 20px;
    background: var(--vp-cream-bg);
    border-radius: 12px;
}

.founder-bio .bio-text .info-grid .info-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
}

.founder-bio .bio-text .info-grid .info-item i {
    color: var(--vp-gold);
    font-size: 16px;
    width: 20px;
}

.founder-bio .bio-text .info-grid .info-item .label {
    color: var(--vp-gray-text);
}

.founder-bio .bio-text .info-grid .info-item .value {
    font-weight: 600;
    color: var(--vp-brown-deep);
}

.founder-bio .bio-text .signature {
    font-family: 'Playfair Display', serif;
    font-size: 28px;
    font-weight: 700;
    color: var(--vp-gold);
    margin-top: 10px;
    opacity: 0.8;
}

/* ============================================================
       RESPONSIVE DESIGN
    ============================================================ */
@media (max-width: 1024px) {
    .founder-bio .bio-content {
        gap: 40px;
    }

    .founder-bio .bio-image-wrapper {
        flex: 0 0 300px;
    }
    
    .founder-bio .bio-image {
        height: 400px;
    }

    .section-header h2 {
        font-size: 36px;
    }
}

@media (max-width: 820px) {
    .founder-bio {
        padding: 70px 0 60px;
    }

    .founder-bio .bio-content {
        flex-direction: column;
        align-items: center;
        gap: 40px;
    }

    .founder-bio .bio-image-wrapper {
        flex: 0 0 auto;
        width: 100%;
        max-width: 500px;
    }
    
    .founder-bio .bio-image {
        height: 420px;
    }

    .founder-bio .bio-text .info-grid {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 600px) {
    .founder-bio {
        padding: 50px 0 40px;
    }

    .section-header {
        margin-bottom: 36px;
    }

    .section-header h2 {
        font-size: 28px;
    }

    .section-header .sub {
        font-size: 14px;
    }

    .founder-bio .bio-image {
        height: 320px;
        border-radius: 16px;
    }

    .founder-bio .bio-text .bio-intro {
        font-size: 16px;
        padding-left: 16px;
    }

    .founder-bio .bio-text p {
        font-size: 14px;
    }

    .founder-bio .bio-text .info-grid {
        grid-template-columns: 1fr;
        padding: 16px;
        gap: 8px;
    }

    .founder-bio .bio-text .signature {
        font-size: 22px;
    }

    .founder-bio .bio-caption-below h4 {
        font-size: 22px;
    }
    .founder-bio .bio-caption-below .sub-title {
        font-size: 11px;
        letter-spacing: 1.5px;
    }
}

@media (max-width: 400px) {
    .container {
        padding: 0 16px;
    }

    .founder-bio .bio-image {
        height: 260px;
    }

    .section-header h2 {
        font-size: 24px;
    }

    .founder-bio .bio-text .bio-intro {
        font-size: 15px;
    }

    .founder-bio .bio-text p {
        font-size: 13px;
    }

    .founder-bio .bio-text .info-grid .info-item {
        font-size: 13px;
    }

    .founder-bio .bio-text .signature {
        font-size: 20px;
    }
}
</style>

<div class="founder-body-wrapper">

    <section class="title-banner" data-aos="fade-down">
        <div class="container-fluid">
            <h1>FOUNDER</h1>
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

    <!-- ============================================================
       BIOGRAPHY SECTION
    ============================================================ -->
    <section class="founder-bio">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    His Life
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>St. Paul of the Cross</h2>
                  <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
                <p class="sub">Founder of the Passionist Congregation, a man consumed by the love of God and the mystery
                    of the Cross.</p>
            </div>

            <div class="bio-content">
                <div class="bio-image-wrapper" data-aos="fade-right">
                    <div class="bio-image">
                        <img src="../../assets/images/about_us/Paul.png" alt=" St. Paul of the Cross">
                    </div>
                    <div class="bio-caption-below">
                        <h4>St. Paul of the Cross</h4>
                        <div class="sub-title">FOUNDER OF THE PASSIONISTS</div>
                    </div>
                </div>
                <div class="bio-text" data-aos="fade-left">
                    <div class="bio-intro">
                        St. Paul of the Cross, born Paolo Francesco Danei, was the founder of the Passionist
                        Congregation and one of the great spiritual figures of the Church.
                    </div>

                    <p>
                        Born on <strong>January 3, 1694</strong> in Ovada, Italy, he was deeply devoted to prayer from
                        an early age and inspired by the immense love of God revealed in the Passion of Jesus Christ.
                    </p>

                    <p>
                        In <strong>1720</strong>, after a profound spiritual experience, he received the inspiration to
                        establish a religious congregation dedicated to keeping alive the memory of Christ's Passion.
                        This vision gave birth to the Passionist Congregation, whose members are called to proclaim the
                        saving love of God through prayer, preaching, retreats, and compassionate service.
                    </p>

                    <p>
                        St. Paul was renowned for his holiness, humility, and zeal for souls. Through his preaching and
                        spiritual guidance, he encouraged countless people to discover hope and strength in the Cross of
                        Christ. He taught that the Passion of Jesus is the greatest expression of God's love and a
                        source of comfort for all who suffer.
                    </p>

                    <p>
                        He died on <strong>October 18, 1775</strong> in Rome, Italy, and was canonized by Pope Pius IX
                        in 1867. His legacy continues today through the worldwide mission of the Passionists, who strive
                        to make known the love of Christ Crucified and Risen.
                    </p>

                    <!-- Info Grid -->
                    <div class="info-grid">
                        <div class="info-item">
                            <i class="fa-solid fa-calendar-days"></i>
                            <span class="label">Born:</span>
                            <span class="value">January 3, 1694</span>
                        </div>
                        <div class="info-item">
                            <i class="fa-solid fa-calendar-check"></i>
                            <span class="label">Died:</span>
                            <span class="value">October 18, 1775</span>
                        </div>
                        <div class="info-item">
                            <i class="fa-solid fa-star"></i>
                            <span class="label">Feast Day:</span>
                            <span class="value">October 19</span>
                        </div>
                        <div class="info-item">
                            <i class="fa-solid fa-cross"></i>
                            <span class="label">Role:</span>
                            <span class="value">Founder of the Passionists</span>
                        </div>
                    </div>

                    <!-- <div class="signature">— St. Paul of the Cross</div> -->
                </div>
            </div>
        </div>
    </section>

</div>