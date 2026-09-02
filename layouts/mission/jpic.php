<?php
/**
 * Template Name: JPIC
 * Description: Justice, Peace & Integrity of Creation page.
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
   ROOT VARIABLES (shared)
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

.jpic-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
    overflow-x: hidden;
}

.jpic-wrapper h1,
.jpic-wrapper h2,
.jpic-wrapper h3 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
   TITLE BANNER
   ============================================================ */
.title-banner {

    padding: 36px 20px;
    text-align: center;
    /* border-top: 4px solid var(--vp-gold);
    border-bottom: 4px solid var(--vp-gold); */
}

.title-banner .container-fluid {
    max-width: 1200px;
    margin: 0 auto;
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

@media (max-width: 768px) {
    .title-banner h1 {
        font-size: 32px;
    }
}

/* ============================================================
   SECTION HEADER (shared) — MEET OUR LEADERS STYLE
   ============================================================ */
.section-header {
    text-align: center;
    margin-bottom: 32px;
}

.section-header .eyebrow {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    font-size: 13px;
    letter-spacing: 3px;
    font-weight: 700;
    color: #c9a84c;
    text-transform: uppercase;
    margin-bottom: 20px;
}

.section-header .eyebrow .line {
    width: 40px;
    height: 1px;
    background: #c9a84c;
}

.section-header .eyebrow .cross {
    font-size: 16px;
    color: #c9a84c;
}

.section-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: 42px;
    color: var(--vp-brown-deep);
    font-weight: 800;
    margin-bottom: 14px;
    letter-spacing: -0.5px;
}

.section-header .sub {
    font-size: 17px;
    color: var(--vp-gray-text);
    font-weight: 300;
    max-width: 700px;
    margin: 15px auto 15px;
    line-height: 1.7;
}

.section-header .divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 20px;
    margin-bottom: 20px;

}

.section-header .divider .bar {
    width: 60px;
    height: 2px;
    background: #c9a84c;
    border-radius: 0;
}

.section-header .divider .dot {
    width: 6px;
    height: 6px;
    background: #c9a84c;
    transform: rotate(45deg) !important;
}

@media (max-width: 768px) {
    .section-header h2 {
        font-size: 30px;
    }
}

@media (max-width: 480px) {
    .section-header h2 {
        font-size: 24px;
    }
}

/* ============================================================
   HERO CTA (Join Our Mission)
   ============================================================ */
.hero-cta {
    background: var(--vp-cream-bg);
    padding: 36px 20px;
    text-align: center;
}

.hero-cta .container {
    max-width: 900px;
    margin: 0 auto;
}

.hero-cta h2 {
    font-size: 38px;
    color: var(--vp-brown-deep);
    margin-bottom: 12px;
}

.hero-cta p {
    font-size: 18px;
    color: var(--vp-gray-text);
    margin-bottom: 24px;
}

.btn-cta {
    display: inline-block;
    background: var(--vp-gold);
    color: var(--vp-white);
    padding: 12px 32px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.2s, transform 0.2s;
}

.btn-cta:hover {
    background: var(--vp-brown-deep);
    transform: scale(1.03);
}

/* ============================================================
   MISSION & VALUES (image + text)
   ============================================================ */
.mission-section {
    padding: 40px 20px;
    background: var(--vp-white);
}

.mission-section .container {
    max-width: 900px;
    margin: 0 auto;
    text-align: center;
}

.mission-section .mission-image {
    flex: 1;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: var(--shadow-soft);
}

.mission-section .mission-image img {
    width: 100%;
    height: auto;
    display: block;
}

.mission-section .eyebrow {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    font-size: 13px;
    letter-spacing: 3px;
    font-weight: 700;
    color: var(--vp-gold);
    text-transform: uppercase;
    margin-bottom: 10px;
}

.mission-section .eyebrow .line {
    width: 40px;
    height: 1px;
    background: #c9a84c;
}

.mission-section .eyebrow .cross {
    font-size: 16px;
    color: #c9a84c;
}

.mission-section .divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 16px;
}

.mission-section .divider .bar {
    width: 60px;
    height: 1px;
    background: #c9a84c;
}

.mission-section .divider .dot {
    width: 6px;
    height: 6px;
    transform: rotate(45deg) !important;
    background: #c9a84c;
}

.mission-section .mission-text h2 {
    font-family: 'Playfair Display', serif;
    font-weight: 800;
    font-size: 36px;
    color: var(--vp-brown-deep);
    margin-bottom: 12px;
    letter-spacing: -0.5px;
}

.mission-section .mission-text p {
    font-size: 17px;
    color: var(--vp-gray-text);
    line-height: 1.8;
    max-width: 700px;
    margin: 0 auto;
}

@media (max-width: 768px) {
    .mission-section .mission-text h2 {
        font-size: 28px;
    }
}

/* ============================================================
   CORE VALUES GRID
   ============================================================ */
.values-section {
    padding: 40px 20px 60px;
    background: var(--vp-cream-bg);
}

.values-section .container {
    max-width: 1200px;
    margin: 0 auto;
}

.values-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
    margin-top: 20px;
}

.value-card {
    flex: 0 0 calc(50% - 30px);
    max-width: 400px;
    background: var(--vp-white);
    border-radius: 16px;
    padding: 30px 24px;
    box-shadow: var(--shadow-soft);
    border: 1px solid rgba(201, 164, 92, 0.08);
    transition: var(--transition-smooth);
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.value-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-hover);
}

.value-card .icon {
    font-size: 40px;
    color: var(--vp-gold);
    margin-bottom: 16px;
    background: rgba(201, 164, 92, 0.08);
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.3s, color 0.3s;
}

.value-card:hover .icon {
    background: var(--vp-gold);
    color: var(--vp-white);
}

.value-card h3 {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    color: var(--vp-brown-deep);
    margin-bottom: 10px;
}

.value-card p {
    font-size: 15px;
    color: var(--vp-gray-text);
    line-height: 1.6;
    flex: 1;
}

@media (max-width: 768px) {
    .value-card {
        flex: 0 0 100%;
        max-width: 100%;
    }
}

/* ============================================================
   INITIATIVES GRID (6 cards)
   ============================================================ */
.initiatives-section {
    padding: 40px 20px 60px;
    background: var(--vp-white);
}

.initiatives-section .container {
    max-width: 1200px;
    margin: 0 auto;
}

.initiatives-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
    margin-top: 20px;
}

.initiative-card {
    flex: 0 0 calc(33.333% - 30px);
    max-width: 350px;
    min-width: 260px;
    background: var(--vp-cream-bg);
    border-radius: 16px;
    padding: 30px 24px;
    box-shadow: var(--shadow-soft);
    border-left: 4px solid var(--vp-gold);
    transition: var(--transition-smooth);
    text-align: left;
}

.initiative-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-hover);
}

.initiative-card .icon {
    font-size: 28px;
    color: var(--vp-gold);
    margin-bottom: 12px;
}

.initiative-card h3 {
    font-family: 'Playfair Display', serif;
    font-size: 20px;
    color: var(--vp-brown-deep);
    margin-bottom: 8px;
}

.initiative-card p {
    font-size: 15px;
    color: var(--vp-gray-text);
    line-height: 1.6;
}

@media (max-width: 992px) {
    .initiative-card {
        flex: 0 0 calc(50% - 30px);
        max-width: 400px;
    }
}

@media (max-width: 576px) {
    .initiative-card {
        flex: 0 0 100%;
        max-width: 100%;
    }
}

/* ============================================================
   STATS SECTION
   ============================================================ */
.stats-section {
    padding: 40px 20px;
    background: var(--vp-brown-deep);
    color: var(--vp-white);
    text-align: center;
}

.stats-section .container {
    max-width: 1200px;
    margin: 0 auto;
}

.stats-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 40px;
}

.stat-item {
    flex: 1;
    min-width: 150px;
}

.stat-item .number {
    font-family: 'Playfair Display', serif;
    font-size: 44px;
    font-weight: 600;
    color: #ffffff;
    line-height: 1.2;
    margin-bottom: 12px;
    display: block;
}

.stat-item .label {
    font-size: 16px;
    font-weight: 300;
    color: rgba(255, 255, 255, 0.8);
    margin-top: 8px;
    line-height: 1.4;
}

@media (max-width: 576px) {
    .stat-item {
        flex: 0 0 100%;
    }
}

/* ============================================================
   FINAL CTA
   ============================================================ */
.final-cta {
    padding: 40px 20px;
    background: var(--vp-cream-bg);
    text-align: center;
}

.final-cta .container {
    max-width: 800px;
    margin: 0 auto;
}

.final-cta h2 {
    font-family: 'Playfair Display', serif;
    font-size: 38px;
    color: var(--vp-brown-deep);
    margin-bottom: 16px;
}

.final-cta p {
    font-size: 18px;
    color: var(--vp-gray-text);
    line-height: 1.7;
    margin-bottom: 30px;
}

.final-cta .btn-group {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

.final-cta .eyebrow {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    font-size: 13px;
    letter-spacing: 3px;
    font-weight: 700;
    color: var(--vp-gold);
    text-transform: uppercase;
    margin-bottom: 10px;
}

.final-cta .eyebrow .line {
    width: 40px;
    height: 1px;
    background: var(--vp-gold);
}

.final-cta .eyebrow .cross {
    font-size: 16px;
    color: var(--vp-gold);
}

.final-cta .divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 16px;
}

.final-cta .divider .bar {
    width: 60px;
    height: 2px;
    background: var(--vp-gold);
}

.final-cta .divider .dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--vp-gold);
}
.btn-primary {
    display: inline-block;
    background: var(--vp-gold);
    color: var(--vp-white);
    padding: 14px 36px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.2s, transform 0.2s;
}

.btn-primary:hover {
    background: var(--vp-brown-deep);
    transform: scale(1.03);
}

.btn-secondary {
    display: inline-block;
    background: transparent;
    color: var(--vp-brown-deep);
    padding: 14px 36px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    border: 2px solid var(--vp-gold);
    transition: background 0.2s, transform 0.2s, color 0.2s;
}

.btn-secondary:hover {
    background: var(--vp-gold);
    color: var(--vp-white);
    transform: scale(1.03);
}
</style>

<!-- ============================================================
     TITLE BANNER
     ============================================================ -->
<section class="title-banner" data-aos="fade-down">
    <div class="container-fluid">
        <h1>JPIC <span class="gold-text">India</span></h1>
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
     HERO CTA – Join Our Mission
     ============================================================ -->
<!-- <section class="hero-cta">
    <div class="container">
        <h2>Join Our Mission</h2>
        <p>Learn More →</p>
        <a href="#" class="btn-cta">Learn More</a>
    </div>
</section> -->

<!-- ============================================================
     MISSION & VALUES (image + text)
     ============================================================ -->
<section class="mission-section" data-aos="fade-up">
    <div class="container">
        <div class="mission-text">
            <div class="eyebrow" data-aos="fade-up">
                <span class="line"></span>
                <span class="cross">†</span>
                Our Mission
                <span class="cross">†</span>
                <span class="line"></span>
            </div>
            <h2>Our JPIC Mission</h2>
            <div class="divider">
                <span class="bar"></span>
                <span class="dot"></span>
                <span class="bar"></span>
            </div>
            <p>Guided by the Passion of Christ, we work for justice, peace, and care of creation, reaching out to the
                most vulnerable in our communities
              We are dedicated to making a positive impact in our community and beyond.</p>
        </div>
    </div>
</section>

<!-- ============================================================
     CORE VALUES
     ============================================================ -->
<section class="values-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="eyebrow" data-aos="fade-up">
                <span class="line"></span>
                <span class="cross">†</span>
                 Our  Values
                <span class="cross">†</span>
                <span class="line"></span>
            </div>
            <h2>Our Core Values</h2>
            <div class="divider">
                <span class="bar"></span>
                <span class="dot"></span>
                <span class="bar"></span>
            </div>
        </div>

        <div class="values-grid">
            <div class="value-card" data-aos="fade-up" data-aos-delay="0">
                <div class="icon"><i class="fa-solid fa-hand-holding-heart"></i></div>
                <h3>Solidarity with the Poor</h3>
                <p>Standing with marginalized communities and advocating for their rights</p>
            </div>
            <div class="value-card" data-aos="fade-up" data-aos-delay="100">
                <div class="icon"><i class="fa-solid fa-leaf"></i></div>
                <h3>Environmental Stewardship</h3>
                <p>Protecting creation as a sacred responsibility and moral imperative</p>
            </div>
            <div class="value-card" data-aos="fade-up" data-aos-delay="200">
                <div class="icon"><i class="fa-solid fa-dove"></i></div>
                <h3>Peace Building</h3>
                <p>Promoting reconciliation and non-violence in all our relationships</p>
            </div>
            <div class="value-card" data-aos="fade-up" data-aos-delay="300">
                <div class="icon"><i class="fa-solid fa-scale-balanced"></i></div>
                <h3>Systemic Change</h3>
                <p>Addressing root causes of injustice through advocacy and action</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     INITIATIVES
     ============================================================ -->
<section class="initiatives-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="eyebrow" data-aos="fade-up">
                <span class="line"></span>
                <span class="cross">†</span>
                  Impact
                <span class="cross">†</span>
                <span class="line"></span>
            </div>
            <h2>Our JPIC Initiatives</h2>
             <div class="divider">
                <span class="bar"></span>
                <span class="dot"></span>
                <span class="bar"></span>
            </div>
            <p class="sub">Through diverse programs and partnerships, we address environmental challenges, social
                inequalities, and community conflicts while promoting sustainable development.</p>
           
        </div>

        <div class="initiatives-grid">
            <div class="initiative-card" data-aos="fade-up" data-aos-delay="0">
                <div class="icon"><i class="fa-solid fa-tree"></i></div>
                <h3>Environmental Action</h3>
                <p>Promoting ecological awareness, clean energy initiatives, and sustainable farming practices in rural
                    communities.</p>
            </div>
            <div class="initiative-card" data-aos="fade-up" data-aos-delay="100">
                <div class="icon"><i class="fa-solid fa-gavel"></i></div>
                <h3>Social Justice Advocacy</h3>
                <p>Supporting marginalized communities through legal aid, human rights education, and policy advocacy.
                </p>
            </div>
            <div class="initiative-card" data-aos="fade-up" data-aos-delay="200">
                <div class="icon"><i class="fa-solid fa-handshake"></i></div>
                <h3>Peace &amp; Reconciliation</h3>
                <p>Facilitating dialogue between conflicting groups and promoting non-violent conflict resolution
                    methods.</p>
            </div>
            <div class="initiative-card" data-aos="fade-up" data-aos-delay="300">
                <div class="icon"><i class="fa-solid fa-people-group"></i></div>
                <h3>Community Development</h3>
                <p>Empowering local communities through skill development, microfinance, and sustainable livelihood
                    programs.</p>
            </div>
            <div class="initiative-card" data-aos="fade-up" data-aos-delay="100">
                <div class="icon"><i class="fa-solid fa-book-open"></i></div>
                <h3>Education &amp; Awareness</h3>
                <p>Conducting workshops on climate change, human rights, and social responsibility in schools and
                    parishes.</p>
            </div>
            <div class="initiative-card" data-aos="fade-up" data-aos-delay="200">
                <div class="icon"><i class="fa-solid fa-truck-fast"></i></div>
                <h3>Emergency Response</h3>
                <p>Providing immediate relief during natural disasters and supporting long-term rehabilitation efforts.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     STATS SECTION
     ============================================================ -->
<section class="stats-section" data-aos="fade-up">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="number">150+</div>
                <div class="label">Communities Served</div>
            </div>
            <div class="stat-item">
                <div class="number">25</div>
                <div class="label">Environmental Projects</div>
            </div>
            <div class="stat-item">
                <div class="number">2,000+</div>
                <div class="label">Families Supported</div>
            </div>
            <div class="stat-item">
                <div class="number">5</div>
                <div class="label">States Active</div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     FINAL CALL TO ACTION
     ============================================================ -->
<section class="final-cta" data-aos="zoom-in">
    <div class="container">
        <div class="eyebrow" data-aos="fade-up">
            <span class="line"></span>
            <span class="cross">†</span>
            participate
            <span class="cross">†</span>
            <span class="line"></span>
        </div>
        <h2>Join Our Mission for Justice and Peace</h2>
        <div class="divider">
            <span class="bar"></span>
            <span class="dot"></span>
            <span class="bar"></span>
        </div>
        <p>Your support enables us to continue our vital work in environmental protection, social justice advocacy, and
            peace-building. Together, we can create a more just and sustainable world for all God's creation.</p>
        <!-- <div class="btn-group">
            <a href="#" class="btn-primary">Support JPIC</a>
            <a href="#" class="btn-secondary">Volunteer With Us →</a>
        </div> -->
    </div>
</section>

<script>
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            once: false,
            mirror: true
        });
        AOS.refresh();
    }
</script>