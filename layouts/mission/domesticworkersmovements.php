<?php
/**
 * Template Name: Domestic Workers' Movements
 * Description: Premium, elegantly structured page for the Domestic Workers' Movement and Passionist Collaboration.
 */
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght=600;700;800;900&family=Poppins:wght=300;400;500;600;700&display=swap"
    rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<style>
/* ============================================================
    ROOT VARIABLES (Consistent Web Identity)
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

.domestic-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
    
}

.domestic-wrapper h1,
.domestic-wrapper h2,
.domestic-wrapper h3,
.domestic-wrapper h4 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
    TITLE BANNER (Gold Accented)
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
    font-family: 'Trajan Pro', serif;
    color: var(--vp-white);
    font-weight: 700;
    font-size: 44px;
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
    SECTION HEADER
   ============================================================ */
.section-header {
    text-align: center;
    margin-bottom: 48px;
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
    margin-bottom: 10px;
}

.section-header .eyebrow .line {
    width: 60px;
    height: 1px;
    background: #c9a84c;
}

.section-header .eyebrow .cross {
    font-size: 18px;
}

.section-header h2 {
    font-size: 38px;
    color: var(--vp-brown-deep);
    font-weight: 700;
    margin-bottom: 12px;
    letter-spacing: -0.5px;
}

.section-header h4 {
    font-size: 18px;
    font-family: 'Poppins', sans-serif;
    color: grey;
    font-weight: 500;
    margin-top: 20px;
    margin-bottom: 20px;
}

.section-header .divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-top: 15px;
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
    CONTENT ALIGNMENT & DESIGN UTILITIES
   ============================================================ */
.domestic-content {
    padding: 60px 0;
}

.domestic-content .container {
    max-width: 900px;
    margin: 0 auto;
    padding: 0 20px;
}

.content-text p {
    font-size: 17px;
    line-height: 1.9;
    color: var(--vp-gray-text);
    margin-bottom: 25px;
    text-align: justify;
    hyphens: auto;
    -webkit-hyphens: auto;
}

/* Sub Headings Custom Layout */
.sub-heading {
    font-family: 'Playfair Display', serif;
    font-size: 28px;
    font-weight: 700;
    color: var(--vp-brown-deep);
    margin-top: 50px;
    margin-bottom: 20px;
    border-left: 4px solid var(--vp-gold);
    padding-left: 16px;
}

.sub-heading i {
    color: var(--vp-gold);
    margin-right: 12px;
    font-size: 24px;
}

.sub-heading img {
    width: 28px;
    height: 28px;
    margin-right: 12px;
    vertical-align: middle;
    filter: invert(70%) sepia(60%) saturate(400%) hue-rotate(5deg) brightness(95%);
}

/* Lead Quote / Callout Block */
.intro-quote-card {
    background: linear-gradient(135deg, rgba(201, 164, 92, 0.05) 0%, rgba(44, 24, 16, 0.03) 100%);
    border-left: 5px solid var(--vp-gold);
    border-radius: 8px;
    padding: 40px;
    margin-bottom: 50px;
    position: relative;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
}

.intro-quote-card p {
    font-family: 'Playfair Display', serif;
    font-size: 21px;
    line-height: 1.8;
    color: var(--vp-brown-deep);
    font-style: italic;
    font-weight: 500;
    margin: 0;
    text-align: justify;
}

.intro-quote-card .quote-icon {
    position: absolute;
    top: 20px;
    right: 30px;
    font-size: 60px;
    color: rgba(201, 164, 92, 0.15);
    line-height: 1;
}

/* Custom Styled List */
.content-text ul {
    list-style: none;
    padding: 0;
    margin: 25px 0 35px;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.content-text ul li {
    font-size: 16.5px;
    color: var(--vp-gray-text);
    line-height: 1.8;
    padding-left: 35px;
    position: relative;
    text-align: justify;
}

.content-text ul li::before {
    content: '✦';
    position: absolute;
    left: 10px;
    color: var(--vp-gold);
    font-size: 16px;
}

/* ============================================================
    IMAGE FEATURE SECTION
   ============================================================ */
.feature-image-block {
    margin: 45px 0 50px;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(44, 24, 16, 0.12);
    position: relative;
}

.feature-image-block img {
    width: 100%;
    height: auto;
    display: block;
    transition: transform 0.6s ease;
}

.feature-image-block:hover img {
    transform: scale(1.02);
}

.feature-image-caption {
    background: linear-gradient(135deg, var(--vp-brown-deep) 0%, var(--vp-brown-medium) 100%);
    padding: 14px 24px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.feature-image-caption i {
    color: var(--vp-gold);
    font-size: 16px;
}

.feature-image-caption span {
    color: var(--vp-gold-light);
    font-size: 14px;
    font-weight: 500;
    letter-spacing: 0.4px;
    font-family: 'Poppins', sans-serif;
}

.image-paragraphs {
    margin-top: 30px;
}

.image-paragraphs p {
    font-size: 17px;
    line-height: 1.9;
    color: var(--vp-gray-text);
    margin-bottom: 22px;
    text-align: justify;
    hyphens: auto;
    -webkit-hyphens: auto;
}

/* ============================================================
    RESPONSIVE MEDIA QUERIES
   ============================================================ */
@media (max-width: 991px) {
    .title-banner h1 {
        font-size: 36px;
    }

    .section-header h2 {
        font-size: 34px;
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

    .content-text p {
        font-size: 16px;
    }

    .sub-heading {
        font-size: 24px;
    }
    
    .intro-quote-card {
        padding: 25px;
    }
    
    .intro-quote-card p {
        font-size: 18px;
    }
}

@media (max-width: 480px) {
    .title-banner h1 {
        font-size: 24px;
    }

    .section-header h2 {
        font-size: 26px;
    }

    .sub-heading {
        font-size: 22px;
    }
}

/* ============================================================
    MISSIONARIES SECTION
   ============================================================ */
.missionaries-section {
    padding: 70px 0;
    background: var(--vp-cream-bg);
    position: relative;
    overflow: hidden;
}

.missionaries-section::before {
    content: '✝';
    position: absolute;
    top: -20px;
    right: 60px;
    font-size: 200px;
    color: rgba(201, 164, 92, 0.06);
    font-family: serif;
    line-height: 1;
    pointer-events: none;
}

.missionaries-section .container {
    max-width: 1100px;
    margin: 0 auto;
    padding: 0 20px;
}

.missionaries-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    margin-top: 10px;
}

.missionary-card {
    background: var(--vp-white);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: var(--shadow-soft);
    transition: var(--transition-smooth);
    border: 1px solid rgba(201, 164, 92, 0.1);
    text-align: center;
    position: relative;
}

.missionary-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-hover);
    border-color: rgba(201, 164, 92, 0.35);
}

.missionary-card-top {
    background: linear-gradient(160deg, var(--vp-brown-deep) 0%, var(--vp-brown-medium) 100%);
    padding: 35px 20px 25px;
    position: relative;
}

.missionary-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: linear-gradient(135deg, rgba(201,164,92,0.25) 0%, rgba(201,164,92,0.1) 100%);
    border: 3px solid var(--vp-gold);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 18px;
    font-size: 38px;
    color: var(--vp-gold);
    box-shadow: 0 0 0 6px rgba(201, 164, 92, 0.15);
}

.missionary-card-top h3 {
    font-family: 'Playfair Display', serif;
    font-size: 20px;
    font-weight: 700;
    color: var(--vp-white);
    margin-bottom: 6px;
    line-height: 1.3;
}

.missionary-badge {
    display: inline-block;
    background: var(--vp-gold-gradient);
    color: var(--vp-brown-deep);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    padding: 4px 14px;
    border-radius: 20px;
    margin-top: 4px;
}

.missionary-card-bottom {
    padding: 22px 24px 26px;
}

.missionary-role {
    font-size: 13.5px;
    color: var(--vp-gold);
    font-weight: 600;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    margin-bottom: 12px;
}

.missionary-role i {
    font-size: 12px;
}

.missionary-desc {
    font-size: 14px;
    color: var(--vp-gray-text);
    line-height: 1.75;
    text-align: center;
}

.missionaries-grid .missionary-card:nth-child(4),
.missionaries-grid .missionary-card:nth-child(5) {
    grid-column: auto;
}

/* Last row centering for 5 cards (3+2 layout) */
.missionaries-last-row {
    display: flex;
    justify-content: center;
    gap: 30px;
    margin-top: 30px;
}

.missionaries-last-row .missionary-card {
    width: calc(33.333% - 20px);
    max-width: 340px;
}

@media (max-width: 991px) {
    .missionaries-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .missionaries-last-row {
        gap: 20px;
    }

    .missionaries-last-row .missionary-card {
        width: calc(50% - 10px);
        max-width: 100%;
    }
}

@media (max-width: 600px) {
    .missionaries-grid {
        grid-template-columns: 1fr;
    }

    .missionaries-last-row {
        flex-direction: column;
        align-items: center;
    }

    .missionaries-last-row .missionary-card {
        width: 100%;
        max-width: 380px;
    }
}

</style>

<!-- ============================================================
    TITLE BANNER
   ============================================================ -->
<section class="title-banner" data-aos="fade-down" data-aos-duration="1000">
    <div class="container-fluid">
        <h1 data-aos="fade-down" data-aos-delay="100">Domestic Workers <span class="gold-text">Movement</span></h1>
        <div class="banner-btn-group" data-aos="fade-up" data-aos-delay="200">
            <a href="javascript:void(0)" class="cus-btn nav-link" data-page="join_us/join_us">
                <span class="btn-text">Join Us</span>
            </a>
            <a href="javascript:void(0)" class="cus-btn nav-link" data-page="donate/donate">
                <span class="btn-text">Donate</span>
            </a>
        </div>
    </div>
</section>

<div class="domestic-wrapper">

    <!-- ============================================================
        CONTENT SECTION
       ============================================================ -->
    <section class="domestic-content">
        <div class="container">

            <!-- Section Global Header Layout -->
            <div class="section-header" data-aos="fade-up" data-aos-duration="1000">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Twenty-One Years of Ministry
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>The Domestic Workers' Movement and Passionist Collaboration</h2>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
                <h4>A Journey of Faith, Justice, and Human Dignity</h4>
            </div>

            <!-- Intro Quote Card -->
            <div class="intro-quote-card" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1000">
                <div class="quote-icon"><i class="fa-solid fa-quote-left"></i></div>
                <p>For the past twenty-one years, the partnership between the Domestic Workers' Movement and the Passionists has stood as a remarkable witness to faith in action. Rooted in the Gospel values of justice, compassion, and human dignity, this collaboration has promoted the dignity, rights, and empowerment of one of the most marginalized sections of society. Together, they have transformed countless lives while strengthening the movement for social justice.</p>
            </div>

            <!-- Featured Image with Paragraphs -->
            <div class="feature-image-block" data-aos="zoom-in" data-aos-delay="150" data-aos-duration="1000">
                <img
                    src="assets/images/domastic/image1.jpeg"
                    alt="Nirma Karnataka Domestic Workers' Trade Union — community gathering and membership drive"
                    loading="lazy"
                >
            </div>

            <!-- Two Paragraphs below the image -->
            <div class="image-paragraphs" data-aos="fade-up" data-aos-delay="200">
                <p>The Nirma Karnataka Domestic Workers' Trade Union, supported by the Passionists, has been a beacon of hope and empowerment for thousands of domestic workers across Karnataka. Through vibrant community gatherings, membership drives, and awareness programmes, the union has steadily built a powerful collective voice that advocates for the rights, dignity, and welfare of every domestic worker.</p>
                <p>These events bring together domestic workers, community leaders, government officials, and social activists on a common platform, fostering dialogue and strengthening the movement for equitable labour policies. Each gathering is a testament to the enduring spirit of solidarity and the shared determination to create a society where every domestic worker is treated with fairness, respect, and justice.</p>
            </div>

            <!-- Main Content Area containing exactly the user's text and sections -->
            <div class="content-text">
                
                <h3 class="sub-heading" data-aos="fade-up"><img src="assets/images/icons/christianism.png" alt=""> Standing with Domestic Workers</h3>
                <p data-aos="fade-up" data-aos-delay="100">Domestic workers, the majority of whom are women from economically and socially disadvantaged communities, play an indispensable role in society. Despite their invaluable contribution, they often remain invisible, underpaid, and excluded from legal and social protection.</p>
                <p data-aos="fade-up" data-aos-delay="150">Recognizing these realities, the Passionists joined hands with the Domestic Workers' Movement, founded by Sr. Nisha Mathew FSM, to accompany domestic workers in their struggle for dignity, fair wages, safe working conditions, and social security.</p>
                
                <h3 class="sub-heading" data-aos="fade-up"><img src="assets/images/icons/mass (1).png" alt=""> Inspired by the Passionist Charism</h3>
                <p data-aos="fade-up" data-aos-delay="100">Inspired by the charism of St. Paul of the Cross, the Passionists have consistently upheld the belief that Christ is present in those who suffer and are marginalized. This conviction has guided their ministry of solidarity and service among domestic workers.</p>
                <p data-aos="fade-up" data-aos-delay="150">Through the dedicated involvement of Fr. Sony CP, Bro. Jerson CP, Fr. Vimal CP, Fr. Jiffin CP, and Fr. Binu CP, the Passionists have provided leadership, organizational guidance, advocacy, legal awareness, education, capacity building, and pastoral accompaniment. Their commitment has enabled domestic workers to organize themselves into strong collectives capable of defending their rights and raising their voices with confidence.</p>

                <h3 class="sub-heading" data-aos="fade-up"><img src="assets/images/icons/christianism.png" alt=""> Twenty-One Years of Impact</h3>
                <p data-aos="fade-up" data-aos-delay="100">Over the past two decades, this collaboration has brought about meaningful and lasting change through:</p>
                <ul data-aos="fade-up" data-aos-delay="150">
                    <li data-aos="fade-up" data-aos-delay="150">Leadership development among domestic workers.</li>
                    <li data-aos="fade-up" data-aos-delay="200">Awareness programmes on labour rights and government welfare schemes.</li>
                    <li data-aos="fade-up" data-aos-delay="250">Capacity-building initiatives and legal literacy.</li>
                    <li data-aos="fade-up" data-aos-delay="300">Promotion of financial inclusion through self-help groups.</li>
                    <li data-aos="fade-up" data-aos-delay="350">Advocacy for the legal recognition of domestic work as dignified labour deserving protection and fair employment standards.</li>
                    <li data-aos="fade-up" data-aos-delay="400">Building partnerships with government agencies, civil society organizations, trade unions, and faith-based institutions to strengthen support for domestic workers.</li>
                </ul>

                <!-- Second Featured Image after Twenty-One Years section -->
                <div class="feature-image-block" data-aos="zoom-in" data-aos-delay="150" data-aos-duration="1000">
                    <img
                        src="assets/images/domastic/image2.jpeg"
                        alt="Karnataka Domestic Workers Union — group gathering and solidarity"
                        loading="lazy"
                    >
                </div>

                <!-- Two Paragraphs below the second image -->
                <div class="image-paragraphs" data-aos="fade-up" data-aos-delay="200">
                    <p>Over twenty-one years of dedicated service, the Karnataka Domestic Workers Union has grown into a powerful and united community of women who stand together for their rights and dignity. These collective gatherings are a symbol of strength, unity, and the unwavering resolve of domestic workers to claim their rightful place in society.</p>
                    <p>Through consistent support from the Passionists and committed community leaders, the union continues to inspire thousands of domestic workers to raise their voices, champion their rights, and build a future where every woman is valued, protected, and empowered.</p>
                </div>

                <h3 class="sub-heading" data-aos="fade-up"><img src="assets/images/icons/congregation.png" alt=""> Empowering Women to Become Leaders</h3>
                <p data-aos="fade-up" data-aos-delay="100">Beyond advocacy and awareness, this partnership has nurtured hope, confidence, and leadership among thousands of women. Many domestic workers who once remained unheard have emerged as community leaders, trainers, negotiators, and advocates for social justice.</p>
                <p data-aos="fade-up" data-aos-delay="150">Their inspiring journeys reflect resilience, courage, and the transformative power of collective action supported by compassionate accompaniment.</p>

                <h3 class="sub-heading" data-aos="fade-up"><img src="assets/images/icons/christianity.png" alt=""> Renewing the Mission</h3>
                <p data-aos="fade-up" data-aos-delay="100">Celebrating twenty-one years of this ministry is not only an opportunity to reflect on past achievements but also a call to renew the shared commitment to building a society where every domestic worker enjoys dignity, equality, safety, and justice.</p>
                <p data-aos="fade-up" data-aos-delay="150">The Passionists remain steadfast in their mission of walking alongside the poor and marginalized, reaffirming that service to humanity is an essential expression of the Gospel.</p>

                <h3 class="sub-heading" data-aos="fade-up"><img src="assets/images/icons/bible.png" alt=""> Looking Ahead with Hope</h3>
                <p data-aos="fade-up" data-aos-delay="100">This enduring partnership is far more than a record of accomplishments. It is a living testimony that when faith, solidarity, and collective action come together, lasting social transformation becomes possible.</p>
                <p data-aos="fade-up" data-aos-delay="150">Together, the Domestic Workers' Movement and the Passionists look forward with renewed hope to continuing this mission of justice, empowerment, and human dignity, ensuring that future generations of domestic workers experience a life marked by dignity, respect, and equal opportunity.</p>

            </div>

        </div>
    </section>

    <!-- ============================================================
        MISSIONARIES SECTION
       ============================================================ -->
    <!-- <section class="missionaries-section" data-aos="fade-up">
        <div class="container">

            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Passionist Missionaries
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Our Dedicated Missionaries</h2>
                <h4>The Hands and Hearts Behind This Ministry</h4>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

       
            <div class="missionaries-grid">

                
                <div class="missionary-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="missionary-card-top">
                        <div class="missionary-avatar">
                            <i class="fa-solid fa-person-praying"></i>
                        </div>
                        <h3>Fr. Sony CP</h3>
                        <span class="missionary-badge">Passionist Father</span>
                    </div>
                    <div class="missionary-card-bottom">
                        <div class="missionary-role">
                            <i class="fa-solid fa-cross"></i>
                            Leadership &amp; Advocacy
                        </div>
                        <p class="missionary-desc">Provided inspirational leadership and organizational guidance, empowering domestic workers to organize and advocate for their rights with confidence.</p>
                    </div>
                </div>

             
                <div class="missionary-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="missionary-card-top">
                        <div class="missionary-avatar">
                            <i class="fa-solid fa-hands-holding-heart"></i>
                        </div>
                        <h3>Bro. Jerson CP</h3>
                        <span class="missionary-badge">Passionist Brother</span>
                    </div>
                    <div class="missionary-card-bottom">
                        <div class="missionary-role">
                            <i class="fa-solid fa-cross"></i>
                            Capacity Building
                        </div>
                        <p class="missionary-desc">Dedicated to grassroots capacity building and community accompaniment, fostering solidarity and strength among domestic workers.</p>
                    </div>
                </div>

          
                <div class="missionary-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="missionary-card-top">
                        <div class="missionary-avatar">
                            <i class="fa-solid fa-scale-balanced"></i>
                        </div>
                        <h3>Fr. Vimal CP</h3>
                        <span class="missionary-badge">Passionist Father</span>
                    </div>
                    <div class="missionary-card-bottom">
                        <div class="missionary-role">
                            <i class="fa-solid fa-cross"></i>
                            Legal Awareness &amp; Education
                        </div>
                        <p class="missionary-desc">Championed legal literacy and awareness programmes, equipping domestic workers with knowledge of their rights and entitlements.</p>
                    </div>
                </div>

            </div>

            <div class="missionaries-last-row">

            
                <div class="missionary-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="missionary-card-top">
                        <div class="missionary-avatar">
                            <i class="fa-solid fa-church"></i>
                        </div>
                        <h3>Fr. Jiffin CP</h3>
                        <span class="missionary-badge">Passionist Father</span>
                    </div>
                    <div class="missionary-card-bottom">
                        <div class="missionary-role">
                            <i class="fa-solid fa-cross"></i>
                            Pastoral Accompaniment
                        </div>
                        <p class="missionary-desc">Offered compassionate pastoral care and spiritual accompaniment, nurturing the faith and dignity of domestic workers throughout the movement.</p>
                    </div>
                </div>

                <div class="missionary-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="missionary-card-top">
                        <div class="missionary-avatar">
                            <i class="fa-solid fa-people-group"></i>
                        </div>
                        <h3>Fr. Binu CP</h3>
                        <span class="missionary-badge">Passionist Father</span>
                    </div>
                    <div class="missionary-card-bottom">
                        <div class="missionary-role">
                            <i class="fa-solid fa-cross"></i>
                            Community Organisation
                        </div>
                        <p class="missionary-desc">Instrumental in building strong collectives and networks, enabling domestic workers to raise their voices and pursue social justice collectively.</p>
                    </div>
                </div>

            </div>

        </div>
    </section> -->

</div><!-- .domestic-wrapper -->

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