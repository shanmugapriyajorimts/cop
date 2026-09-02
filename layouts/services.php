<?php
/**
 * Template Name: Pastoral Services Page
 * Description: Services page featuring elegant church branding typography and responsive layout blocks.
 */
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">

<style>
/* CSS VARIABLES FOR EASY COLOR MANAGEMENT */
:root {
    --church-brown-dark: #3a2418;
    --church-gold: #C19A6B;
    --church-gold-hover: #e5c298;
    --church-btn-bg: #b88626;
    --church-btn-border: #613B16;
    --text-muted: #f5f5f5;
}

/* Base resets for the section framework - DECREASED OVERALL HEIGHT */
.pastoral-services-section {
    position: relative;
    padding: 50px 0;
}

/* ==========================================
   ELEGANT HEADER STYLE (MATCHES YOUR IMAGE)
   ========================================== */
.services-header {
    text-align: center;
    margin-bottom: 35px;
    padding: 0 15px;
}

.services-eyebrow {
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    letter-spacing: 4px;
    font-weight: 600;
    color: #c9a84c;
    text-transform: uppercase;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    max-width: 100%;
    text-align: center;
    gap: 12px;
}

.services-eyebrow .cross {
    font-size: 16px;
    font-weight: 400;
    color: #c9a84c;
    position: relative;
    top: -1px;
    flex-shrink: 0;
}

.services-eyebrow .line {
    width: 60px;
    max-width: 60px;
    flex-shrink: 1;
    height: 1.5px;
    background: #c9a84c;
    display: inline-block;
}

.services-header h2 {
    font-family: 'Playfair Display', 'Georgia', serif;
    font-size: clamp(32px, 4vw, 46px);
    font-weight: 700;
    color: #ffffff;
    line-height: 1.2;
    margin-bottom: 16px;
    letter-spacing: -0.5px;
}

.pastoral-services-section .title-rule-separator {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 12px !important;
}

.pastoral-services-section .title-rule-separator .bar {
    display: inline-block !important;
    width: 60px !important;
    height: 1px !important;
    background-color: #c9a84c !important;
}

.pastoral-services-section .title-rule-separator .dot {
    display: inline-block !important;
    width: 6px !important;
    height: 6px !important;
    transform: rotate(45deg) !important;
    /* border-radius: 50% !important; */
    background-color: #c9a84c !important;
}


/* ==========================================
   SERVICES GRID AND CARDS CONTENT
   ========================================== */
.pastoral-services-section .row {
    display: flex;
    flex-wrap: wrap;
}

.pastoral-services-section [class*="col-"] {
    display: flex;
    flex-direction: column;
}

/* Base Layout for Mobile First (No Card Styling) */
.service-box {
    padding: 10px 0 30px 0;
    /* Minimal padding for spacing out items */
    background: transparent;
    border: none;
    border-radius: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    height: 100%;
}

.service-box img {
    max-width: 100%;
    height: auto;
}

.service-box p {
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 0;
    flex-grow: 1;
}

/* Elegant Warm Brown Read More Link */
.read-more-btn {
    color: var(--church-gold);
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    letter-spacing: 1px;
    text-transform: uppercase;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 15px;
    transition: color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
    background-color: #b88626;
    color: #fff;
    padding: 10px 22px;
    border-radius: 6px;
    box-shadow: rgba(45, 35, 66, 0.4) 0 2px 4px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #8a651c 0 -3px 0 inset;
}

.read-more-btn span {
    transition: transform 0.2s ease;
}

.read-more-btn:hover {
    color: #fff;
    text-decoration: none;
    background-color: #a07020;
    box-shadow: rgba(45, 35, 66, 0.4) 0 4px 8px, rgba(45, 35, 66, 0.3) 0 10px 18px -4px, #8a651c 0 -3px 0 inset;
    transform: translateY(-2px);
}

.read-more-btn:hover span {
    transform: translateX(4px);
}

.mt-40 {
    margin-top: 30px;
}

/* ==========================================
   DESKTOP ONLY: BRING BACK THE PREMIUM CARD MODEL
   ========================================== */
@media (min-width: 768px) {
    .service-box {
        padding: 25px 20px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(193, 154, 107, 0.15);
        border-radius: 6px;
        transition: transform 0.3s ease, border-color 0.3s ease, background-color 0.3s ease;
    }

    .service-box:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.05);
        border-color: var(--church-gold);
    }
}
.events .bg-images {
  background: linear-gradient(0deg, rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.2) 100%), url("../assets/media/backgrounds/service.png") lightgray 0px -85.423px/100% 185.947% no-repeat;
  /* padding: clamp(60px, 4.167vw, 128px) clamp(80px, 5vw, 120px); */
  padding: 50px 80px;
  background-size: cover;
  background-position: center;
}

@media (max-width: 768px) {
    .services-eyebrow {
        font-size: 12px;
        letter-spacing: 2.5px;
        gap: 8px;
    }

    .services-eyebrow .line {
        width: 35px;
    }
}

@media (max-width: 480px) {
    .services-eyebrow {
        font-size: 11px;
        letter-spacing: 1.5px;
        gap: 6px;
    }

    .services-eyebrow .line {
        width: 20px;
    }

    .services-eyebrow .cross {
        font-size: 13px;
    }
}
</style>

<section class="events py-40 pastoral-services-section">
    <div class="bg-images">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="services-header" data-aos="fade-up">
                        <div class="services-eyebrow">
                            <span class="line"></span><span class="cross">†</span> OUR SERVICES <span class="cross">†</span><span class="line"></span>
                        </div>
                        <h2>Pastoral Services</h2>
                        <div class="title-rule-separator">
                            <span class="bar"></span>
                            <span class="dot"></span>
                            <span class="bar"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Standard g-4 row for card spacing -->
            <div class="row justify-content-center g-4">

                <div class="col-xl-4 col-md-6" data-aos="fade-up">
                    <div class="text-center service-box">
                        <img src="assets/media/services/image3.png" alt="Retreats" class="mb-16">
                        <h4 class="fw-500 white mb-8">Retreats</h4>
                        <p class="lightest-gray">Parishes, prayer groups, ministries, and organizations are welcome to
                            experience a retreat together.<br> Through prayer, reflection, sharing, and fellowship,<br>
                            groups can grow in faith and strengthen their sense of community.</p>
                        <a href="javascript:void(0)" class="read-more-btn nav-link"
                            data-page="pastoral_services/retreatss">Book Retreat<span>→</span></a>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-center service-box">
                        <img src="assets/media/services/pary.png" alt="Prayer Requests" class="mb-16">
                        <h4 class="fw-500 white mb-8">Prayer Requests</h4>
                        <p class="lightest-gray">We believe in the power of prayer and God's loving presence in
                            every moment of life. The Congregation of the Passion of Jesus Christ (Passionists), will
                            gladly
                            remember your intentions in our daily prayers and Eucharistic celebrations.</p>
                        <a href="javascript:void(0)" class="read-more-btn nav-link"
                            data-page="pastoral_services/prayer_requestss">Submit Prayer<span>→</span></a>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-center service-box">
                        <img src="assets/media/services/image1.png" alt="Offer a Holy Mass" class="mb-16">
                        <h4 class="fw-500 white mb-8">Offer a Holy Mass</h4>
                        <p class="lightest-gray">The Holy Mass is the highest form of prayer in the Church. We
                            invite you to submit your Mass intentions for yours or your loved ones, special needs,
                            thanksgiving,
                            healing, birthdays, anniversaries, the departed, or any personal intention.</p>
                        <a href="javascript:void(0)" class="read-more-btn nav-link"
                            data-page="pastoral_services/holy-mass-intentionss">Offer Intension<span>→</span></a>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>