<?php
/**
 * Template Name: Superior General (Card Layout)
 * Description: A modern card-grid layout for the Superior General's message with fully justified text.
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
    ROOT VARIABLES (shared)
   ============================================================ */
:root {
    --vp-brown-deep: #2c1810;
    --vp-brown-medium: #4a2c1e;
    --vp-gold: #c9a45c;
    --vp-gold-light: #e8d5a8;
    --vp-gold-gradient: #c28a5b;
    --vp-cream-bg: #f8f4ec;
    --vp-white: #ffffff;
    --vp-dark-text: #1a1a1a;
    --vp-gray-text: #6b6b6b;
    --shadow-soft: 0 20px 60px rgba(44, 24, 16, 0.08);
    --shadow-hover: 0 30px 80px rgba(163, 46, 0, 0.15);
    --transition-smooth: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.superior-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
    overflow-x: clip;
}

.superior-wrapper h1,
.superior-wrapper h2,
.superior-wrapper h3 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
    TITLE BANNER
   ============================================================ */
.title-banner {
    padding: 60px 0;
    text-align: center;
    /* border-top: 3px solid var(--vp-gold);
    border-bottom: 3px solid var(--vp-gold); */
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
    SECTION HEADER (shared layout style)
   ============================================================ */
.section-header {
    text-align: center;
    margin-bottom: 48px;
}

.section-header .eyebrow {
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    letter-spacing: 4px;
    font-weight: 600;
    color: #c9a84c;
    text-transform: uppercase;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    /* margin-bottom: 14px; */
    max-width: 100%;
    flex-wrap: nowrap;
}

.section-header .eyebrow .line {
    width: 90px;
    height: 1px;
    background: #c9a84c;
    flex-shrink: 0;
}

.section-header .eyebrow .cross {
    font-size: 15px;
    color: #c9a84c;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    flex-shrink: 0;
}

.section-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: 44px;
    color: #2c1810;
    font-weight: 700;
    margin-bottom: 20px;
    margin-top: 20px;
    letter-spacing: -0.5px;
    line-height: 1.25;
}

.section-header .divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 16px;
}

.section-header .divider .bar {
    width: 55px;
    height: 1.5px;
    background: #c9a84c;
    border-radius: 1px;
}

.section-header .divider .dot {
    width: 6px;
    height: 6px;
    background: #c9a84c;
    transform: rotate(45deg) !important;
}

/* ============================================================
    HERO / PROFILE SECTION (Image Optimized Layout)
   ============================================================ */
.superior-hero {
    padding: 40px 0 40px;
    background: var(--vp-white);
}

.superior-hero .container {
    max-width: 1100px;
    margin: 0 auto;
    padding: 0 20px;
}

.hero-profile-card {
    display: grid;
    grid-template-columns: 380px 1fr;
    gap: 50px;
    align-items: center;
    background: #F8F4EC;
    padding: 40px;
    border-radius: 24px;
    box-shadow: var(--shadow-soft);
    border: 1px solid rgba(201, 164, 92, 0.25);
    position: relative;
    overflow: hidden;
    transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.hero-profile-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 60px rgba(44, 24, 16, 0.15);
    border-color: var(--vp-gold);
}

.hero-image-wrapper {
    width: 100%;
    position: relative;
    border-radius: 16px;
    overflow: hidden;
}

.superior-hero .hero-image {
    width: 100%;
    height: auto;
    max-height: 520px;
    border-radius: 16px;
    object-fit: cover;
    border: 1px solid rgba(44, 24, 16, 0.1);
    box-shadow: 0 15px 35px rgba(44, 24, 16, 0.12);
    display: block;
    transition: transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94), box-shadow 0.5s ease;
}

.hero-profile-card:hover .hero-image {
    transform: scale(1.02);
    box-shadow: 0 20px 45px rgba(44, 24, 16, 0.2);
}

.hero-text-content {
    text-align: left;
    position: relative;
    z-index: 2;
}

.superior-hero h2 {
    font-size: 26px;
    color: var(--vp-brown-deep);
    margin-bottom: 20px;
    font-weight: 600;
    line-height: 1.2;
}

.superior-hero .hero-title {
    font-size: 16px;
    color: #2c1810;
    font-weight: 600;
    letter-spacing: 0.5px;
    margin-bottom: 24px;
}

.superior-hero .hero-divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 30px;
}

.superior-hero .hero-divider .bar {
    width: 80px;
    height: 1px;
    background: #c9a84c important;
    border-radius: 2px;
    transition: width 0.4s ease, background 0.4s ease;
}

.hero-profile-card:hover .hero-divider .bar {
    width: 120px;
    background: #c9a84c;
}

.superior-hero .hero-divider .dot {
    width: 6px;
    height: 6px;
    background: #c9a84c;
    transform: rotate(45deg) !important;
    transition: transform 0.4s ease;
}

.hero-profile-card:hover .hero-divider .dot {
    transform: scale(1.4);
    background: #c28a5b;
}

.superior-hero .hero-intro {
    font-size: 17px;
    line-height: 1.85;
    color: #2c1810;
    text-align: justify;
}

/* ============================================================
    CARD GRID LAYOUT (main content)
   ============================================================ */
.superior-cards-section {
    padding: 60px 0 80px;
    background: var(--vp-cream-bg);
}

.superior-cards-section .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.superior-card-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 30px;
}

/* Individual Card */
.superior-card {
    background: var(--vp-white);
    border-radius: 16px;
    padding: 35px 35px 30px;
    box-shadow: var(--shadow-soft);
    border-top: 4px solid var(--vp-gold);
    transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.4s ease, border-color 0.4s ease;
    display: flex;
    flex-direction: column;
    position: relative;
    overflow: hidden;
}

/* .superior-card:hover {
    transform: translateY(-8px) scale(1.01);
    box-shadow: 0 22px 50px rgba(44, 24, 16, 0.16);
} */

.superior-card .card-icon {
    font-size: 28px;
    color: var(--vp-gold);
    margin-bottom: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: flex-start;
    position: relative;
    z-index: 5;
    opacity: 1 !important;
    visibility: visible !important;
    transition: color 0.3s ease;
    backface-visibility: hidden;
}

.superior-card:hover .card-icon {
    color: #c28a5b;
    opacity: 1 !important;
    visibility: visible !important;
}

.superior-card .card-icon i {
    display: inline-block;
    color: inherit;
    opacity: 1 !important;
    visibility: visible !important;
}

.superior-card h3 {
    font-size: 22px;
    color: var(--vp-brown-deep);
    margin-bottom: 12px;
    font-weight: 700;
    line-height: 1.3;
    transition: color 0.3s ease;
}

.superior-card:hover h3 {
    color: #a06602;
}

.superior-card p {
    font-size: 16px;
    line-height: 1.8;
    color: var(--vp-gray-text);
    margin-bottom: 16px;
    text-align: justify;
}

.superior-card blockquote {
    margin: 0 0 16px 0;
    padding: 16px 20px;
    background: var(--vp-cream-bg);
    border-left: 4px solid var(--vp-gold);
    border-radius: 0 8px 8px 0;
    font-size: 16px;
    line-height: 1.7;
    color: var(--vp-brown-deep);
    font-style: italic;
    font-weight: 500;
    text-align: justify;
    position: relative;
    transition: all 0.4s ease;
}

.superior-card:hover blockquote {
    background: rgba(201, 164, 92, 0.12);
    border-left-color: var(--vp-brown-deep);
    transform: translateX(4px);
}

.superior-card blockquote p {
    margin: 0;
    color: var(--vp-brown-deep);
    text-align: justify;
}

/* ============================================================
    SUPERIOR GENERAL FEATURED MESSAGE BOX (ANIMATED)
   ============================================================ */
.superior-card-final {
    grid-column: span 2;
    background: linear-gradient(135deg, #cbb07e 0%, #b8985c 100%);
    padding: 40px 40px;
    border-radius: 20px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 45px rgba(44, 24, 16, 0.2);
    transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.superior-card-final:hover {
    transform: translateY(-8px) scale(1.01);
    box-shadow: 0 30px 65px rgba(44, 24, 16, 0.28);
}

.superior-card-final .superior-quote-bg {
    position: absolute;
    right: 35px;
    bottom: 20px;
    font-size: 110px;
    color: rgba(44, 24, 16, 0.08);
    pointer-events: none;
    transition: color 0.6s ease;
}



.superior-card-final h3 {
    color: var(--vp-brown-deep);
    font-size: 30px;
    margin-bottom: 20px;
    font-weight: 800;
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 12px;
}

.superior-card-final h3 i {
    font-size: 20px;
    color: var(--vp-brown-deep);
}

.superior-card-final blockquote {
    background: rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(5px);
    border-left: 4px solid var(--vp-brown-deep);
    border-radius: 0 12px 12px 0;
    padding: 25px 35px;
    margin-bottom: 0;
    text-align: justify;
    position: relative;
    z-index: 2;
    transition: all 0.4s ease;
}

.superior-card-final:hover blockquote {
    background: rgba(255, 255, 255, 0.4);
    transform: translateX(6px);
}

.superior-card-final blockquote p {
    color: var(--vp-brown-deep);
    font-size: 16px;
    line-height: 1.85;
    text-align: justify;
    font-weight: 600;
    letter-spacing: 0.2px;
}

/* ============================================================
    RESPONSIVE
   ============================================================ */
@media (max-width: 991px) {
    .hero-profile-card {
        grid-template-columns: 1fr;
        gap: 30px;
        padding: 30px;
    }

    .hero-image-wrapper {
        max-width: 320px;
        margin: 0 auto;
    }

    .hero-text-content {
        text-align: center;
    }

    .superior-hero .hero-intro {
        text-align: justify;
    }

    .superior-hero .hero-divider {
        justify-content: center;
    }

    .superior-card-grid {
        grid-template-columns: 1fr;
    }

    .superior-card-final {
        grid-column: span 1;
        padding: 30px 25px;
    }
}

@media (max-width: 768px) {
    .title-banner {
        padding: 40px 0;
    }

    .title-banner h1 {
        font-size: 30px;
    }

    .superior-hero h2 {
        font-size: 32px;
    }

    .superior-hero .hero-title {
        font-size: 17px;
    }

    .superior-card-final blockquote p {
        font-size: 17px;
    }
}

@media (max-width: 480px) {
    .title-banner h1 {
        font-size: 24px;
    }

    .superior-hero h2 {
        font-size: 26px;
    }

    .superior-card {
        padding: 20px;
    }

    .superior-card-final {
        padding: 20px;
    }
}
</style><div class="superior-wrapper">

    <!-- ===== TITLE BANNER ===== -->
    <section class="title-banner" data-aos="fade-down">
        <div class="container-fluid">
            <h1>Superior <span class="gold-text">General</span></h1>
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

    <!-- ===== HERO / PROFILE SECTION ===== -->
    <section class="superior-hero">
        <div class="container">
            <div class="section-header"  data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Guiding the Congregation
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2 style="font-size: 36px; font-weight: 700;">Superior General</h2>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <div class="hero-profile-card">

                <div class="hero-image-wrapper" data-aos="fade-right">
                    <img src="../../assets/images/about_us/superiorgeneral/superior.jpg"
                        alt="Father Giuseppe Adobati Carrara, CP" class="hero-image"
                        onerror="this.src='https://via.placeholder.com/380x500/e8d5a8/2c1810?text=Fr.+Giuseppe'">
                </div>

                <div class="hero-text-content" data-aos="fade-left">
                    <h2>Very Rev. Fr. Giuseppe Adobati Carrara, CP</h2>
                    <p class="hero-title">Superior General of the Passionist Congregation (2024–2030)</p>

                    <div class="hero-divider">
                        <span class="bar"></span>
                        <span class="dot"></span>
                        <span class="bar"></span>
                    </div>

                    <p class="hero-intro">
                        In October 2024, Father Giuseppe Adobati Carrara, CP was elected to serve a six-year term as
                        Superior General of the worldwide Passionist Congregation. As he begins this mission, he
                        expresses deep
                        confidence that the Congregation will continue to grow in vitality through the dedicated service
                        of
                        Passionists across the world.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== CARD GRID SECTION ===== -->
    <section class="superior-cards-section">
        <div class="container">
            <div class="superior-card-grid">

                <!-- Card 1: Hope Rooted in Christ -->
                <div class="superior-card" data-aos="fade-up">
                    <div class="card-icon"><i class="fas fa-cross"></i></div>
                    <h3>Hope Rooted in Christ</h3>
                    <p>For Father Giuseppe, hope is not merely an emotion but a source of strength rooted in Christ.</p>
                    <blockquote>
                        <p>“For me, hope means to draw from the power of Christ, which I can exercise because I have
                            been baptized into Christ. For this reason, my hope motivates my decisions and my actions.”
                        </p>
                    </blockquote>
                    <p>Inspired by the words of St. Peter (1 Peter 1:3; 2:21–25), he believes that Christ is our living
                        hope and guide. Christians are called to allow this hope to inspire their lives and their
                        service to others.</p>
                </div>

                <!-- Card 2: Hope in Action -->
                <div class="superior-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-icon"><i class="fas fa-hands-praying"></i></div>
                    <h3>Hope in Action</h3>
                    <p>Father Giuseppe emphasizes that Christian hope must always lead to action.</p>
                    <blockquote>
                        <p>“It is not enough to pray. We need to be active.”</p>
                    </blockquote>
                    <p>Hope transforms believers into witnesses of God's love and goodness. Even amid uncertainty and
                        suffering, hope keeps Christians united with Christ and encourages them to continue serving
                        others with faith and compassion.</p>
                </div>

                <!-- Card 3: The Passionist Witness -->
                <div class="superior-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-icon"><i class="fas fa-church"></i></div>
                    <h3>The Passionist Witness</h3>
                    <p>As Passionists, Father Giuseppe reminds the Congregation that their identity is deeply rooted in
                        the mystery of Christ's Passion.</p>
                    <blockquote>
                        <p>“Because we are Passionists, we are rooted at the foot of the Cross.”</p>
                    </blockquote>
                    <p>In a world marked by conflict and uncertainty, Passionists are called to proclaim hope through
                        their lives, ministry, and Christian witness. The Cross, though a sign of suffering, remains the
                        the greatest sign of God's promise and redeeming love.</p>
                </div>

                <!-- Card 4: Faithful to the Passionist Charism -->
                <div class="superior-card" data-aos="fade-up">
                    <div class="card-icon"><i class="fas fa-dove"></i></div>
                    <h3>Faithful to the Passionist Charism</h3>
                    <p>Father Giuseppe has great hope for the future of the Congregation through faithful living of its
                        charism.</p>
                    <blockquote>
                        <p>“Our charism gives the Congregation an experience of the Holy Spirit. My hope is that we
                            follow the Spirit in giving witness to the authenticity of our vocations.”</p>
                    </blockquote>
                    <p>He encourages every Passionist to recognize their vocation as a call from God and to joyfully
                        share Christ's love revealed on the Cross. Every new day is an opportunity to renew that
                        commitment with gratitude and hope.</p>
                </div>

                <!-- Card 5: Service at the Heart of the Mission -->
                <div class="superior-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-icon"><i class="fas fa-hand-holding-heart"></i></div>
                    <h3>Service at the Heart of the Mission</h3>
                    <p>Service remains central to the Passionist vocation.</p>
                    <blockquote>
                        <p>“Service is the heart of the work of every Passionist. We have something important to offer.
                            We may not have all the answers and solutions, but we can be companions on the journey with
                            others.”</p>
                    </blockquote>
                    <p>Through compassionate presence, listening, and accompaniment, Passionists continue to walk
                        alongside those who seek hope, healing, and God's love.</p>
                </div>

                <!-- Card 6: Strength Through Community -->
                <div class="superior-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-icon"><i class="fas fa-users"></i></div>
                    <h3>Strength Through Community</h3>
                    <p>Father Giuseppe highlights the importance of community life as the foundation of Passionist
                        ministry.</p>
                    <blockquote>
                        <p>“If we work together, we are able to go on a longer journey.”</p>
                    </blockquote>
                    <p>Daily prayer, celebration of the Eucharist, and shared community life strengthen Passionists for
                        their mission. In the midst of life's challenges, Christ remains the anchor of hope.</p>
                    <blockquote>
                        <p>“Being connected to Jesus gives us hope in the midst of suffering, because we know we are not
                            alone or abandoned.”</p>
                    </blockquote>
                </div>

                <!-- Card 7: A Call to Serve -->
                <div class="superior-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-icon"><i class="fas fa-bell"></i></div>
                    <h3>A Call to Serve</h3>
                    <p>Reflecting on his own vocation, Father Giuseppe sees his appointment as part of God's loving
                        plan.</p>
                    <blockquote>
                        <p>“I did not set out to do this job. At each step of the way, I felt called to continue
                            serving.”</p>
                    </blockquote>
                    <p>He believes that responding generously to God's call each day, despite life's uncertainties, is
                        the foundation of faithful leadership.</p>
                    <blockquote>
                        <p>“If you call me, I am here.”</p>
                    </blockquote>
                    <p>Faith in God's guidance continues to give him the strength to serve the Congregation with
                        humility and dedication.</p>
                </div>

                <!-- Card 8: Joy: A Witness to the Gospel -->
                <div class="superior-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-icon"><i class="fas fa-face-smile"></i></div>
                    <h3>Joy: A Witness to the Gospel</h3>
                    <p>For Father Giuseppe, joy is one of the most powerful ways to evangelize.</p>
                    <blockquote>
                        <p>“A life of joy is an attraction to people. Our life is not simply a religious obligation. It
                            is a fulfilling way of life.”</p>
                    </blockquote>
                    <p>By living with hope, joy, and faithful service, Passionists invite others into a deeper
                        relationship with Jesus Christ and bear witness to the transforming power of the Gospel.</p>
                </div>

                <!-- FINAL MESSAGE – Spans full width with custom layout colors & animated glow -->
                <div class="superior-card superior-card-final" data-aos="fade-up" data-aos-delay="300">
                    <i class="fas fa-quote-right superior-quote-bg"></i>
                    <h3><i class="fas fa-quote-left"></i> A Message from Father Giuseppe</h3>
                    <blockquote>
                        <p>“Hope keeps us on the journey. Rooted in Christ and inspired by the Cross, we are called to
                            serve with joy, walk with others in compassion, and witness God's love in every
                            circumstance. Together, let us continue to proclaim the hope that never disappoints.”</p>
                    </blockquote>
                </div>

            </div><!-- .superior-card-grid -->
        </div><!-- .container -->
    </section>

</div><!-- .superior-wrapper -->