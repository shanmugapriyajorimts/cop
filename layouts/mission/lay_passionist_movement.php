<?php
/**
 * Template Name: Passionist Lay Movement
 * Description: High-end, beautifully structured page for the Passionist Lay Movement (PLM).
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

.plm-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
    /* overflow-x: hidden; */
}

.plm-wrapper h1,
.plm-wrapper h2,
.plm-wrapper h3,
.plm-wrapper h4 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
    TITLE BANNER (Gold Accented)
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
    letter-spacing: 5px;
    font-weight: 700;
    color: #c9a84c;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.section-header .eyebrow .line {
    width: 40px;
    height: 1px;
    background: #c9a84c;
}

.section-header .eyebrow .cross {
    font-size: 18px;
}

.section-header h2 {
    font-size: 42px;
    color: var(--vp-brown-deep);
    font-weight: 800;
    margin-bottom: 12px;
    letter-spacing: -0.5px;
}

.section-header .divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-bottom: 20px;
    margin-top: 20px;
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
.plm-content {
    padding: 60px 0;
}

.plm-content .container {
    max-width: 1100px;
    margin: 0 auto;
    padding: 0 20px;
}

.content-text p {
    font-size: 17px;
    line-height: 1.9;
    color: var(--vp-gray-text);
    margin-bottom: 20px;
    text-align: justify;
    hyphens: auto;
    -webkit-hyphens: auto;
}

/* Structured Grid Lists */
.content-text ul {
    list-style: none;
    padding: 0;
    margin: 24px 0 35px;
    display: flex;
    flex-wrap: wrap;
    gap: 12px 20px;
    text-align: left;
}

.content-text ul li {
    font-size: 16px;
    color: var(--vp-gray-text);
    line-height: 1.7;
    padding-left: 28px;
    position: relative;
    flex: 0 0 100%;
    text-align: left;
}

.content-text ul li::before {
    content: '✦';
    position: absolute;
    left: 0;
    color: var(--vp-gold);
    font-size: 15px;
}

/* Sub Headings Custom Layout */
.sub-heading {
    font-family: 'Playfair Display', serif;
    font-size: 24px;
    font-weight: 600;
    color: var(--vp-brown-deep);
    margin-top: 45px;
    margin-bottom: 18px;
    background-color: var(--vp-cream-bg);
    border-left: 4px solid var(--vp-gold);
    padding: 10px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 4px 12px rgba(44, 24, 16, 0.10), 0 1px 3px rgba(201, 164, 92, 0.15);
}

.sub-heading i {
    color: var(--vp-gold);
    font-size: 22px;
    flex-shrink: 0;
}

/* Vision Callout Banner Styling (#c9a45c Background) */
.vision-banner {
    margin-top: 60px;
    padding: 40px;
    background: #c1a97a;
    border-radius: 16px;
    text-align: center;
    border: 1px solid rgba(44, 24, 16, 0.1);
    box-shadow: var(--shadow-soft);
}

.vision-banner h4 {
    font-size: 16px;
    letter-spacing: 4px;
    color: var(--vp-brown-deep);
    text-transform: uppercase;
    margin-bottom: 12px;
    font-weight: 600;
}

.vision-banner p {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    line-height: 1.6;
    color: var(--vp-brown-deep);
    font-weight: 600;
    /* font-style: italic; */
    margin-bottom: 0;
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

    .content-text ul li {
        flex: 0 0 100%;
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
        font-size: 22px;
    }

    .vision-banner p {
        font-size: 20px;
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
</style>

<!-- ============================================================
    TITLE BANNER
   ============================================================ -->
<section class="title-banner" data-aos="fade-down">
    <div class="container-fluid">
        <h1 data-aos="zoom-in">Lay<span class="gold-text">Movement</span></h1>
        <div class="banner-btn-group" data-aos="fade-up" data-aos-delay="100">
            <a href="javascript:void(0)" class="cus-btn nav-link" data-page="join_us/join_us">
                <span class="btn-text">Join Us</span>
            </a>
            <a href="javascript:void(0)" class="cus-btn nav-link" data-page="donate/donate">
                <span class="btn-text">Donate</span>
            </a>
        </div>
    </div>
</section>

<div class="plm-wrapper">

    <!-- ============================================================
        CONTENT SECTION
       ============================================================ -->
    <section class="plm-content">
        <div class="container">

            <!-- Section Global Header Layout -->
            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                     Charism in Action
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>The Passionist Lay Movement</h2>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <div class="content-text" data-aos="fade-up" data-aos-delay="100">

                <p data-aos="fade-up">The Passionist Lay Movement (PLM) is a community of lay faithful who are inspired by the spirituality
                    and charism of the Passionists. Through prayer, Christian witness, and service, its members seek to
                    keep alive the memory of the Passion of Jesus Christ while living out their vocation in their
                    families, workplaces, and society.</p>

                <!-- ===== FOUNDATION IN INDIA ===== -->
                <h3 class="sub-heading" data-aos="fade-up"><i class="fa-solid fa-place-of-worship"></i> Foundation in India</h3>
                <p data-aos="fade-up" data-aos-delay="50">On 19 October 2010, the Feast of St. Paul of the Cross, the Passionist community at Our Lady of
                    Velankanny Church, Palliport officially established the Passionist Lay Movement.</p>
                <p data-aos="fade-up" data-aos-delay="50">This marked a significant milestone as the first successful initiative to establish a Passionist Lay
                    Movement in India, reflecting the growing desire among lay people to share in the Passionist mission
                    and spirituality.</p>

                <!-- ===== SPIRITUAL GUIDANCE ===== -->
                <h3 class="sub-heading" data-aos="fade-up"><i class="fa-solid fa-hands-praying"></i> Spiritual Guidance</h3>
                <p data-aos="fade-up" data-aos-delay="50">From its inception, the Passionist Lay Movement has been guided by:</p>
                <ul data-aos="fade-up" data-aos-delay="100">
                    <li>Fr. Paul Cherukoduth, CP, Director of the Minor Seminary, Cochin</li>
                    <li>The Passionist Community at Our Lady of Velankanny Church, Palliport</li>
                </ul>
                <p data-aos="fade-up" data-aos-delay="50">Their guidance continues to nurture the spiritual growth and formation of the members.</p>

                <!-- ===== WHO WE ARE ===== -->
                <h3 class="sub-heading" data-aos="fade-up"><i class="fa-solid fa-users"></i> Who We Are</h3>
                <p data-aos="fade-up" data-aos-delay="50">The Passionist Lay Movement currently consists of 29 committed members, including both men and women
                    who are deeply rooted in the Gospel and inspired by the Passionist way of life.</p>
                <p data-aos="fade-up" data-aos-delay="50">United by faith and the Passionist charism, the members strive to:</p>
                <ul data-aos="fade-up" data-aos-delay="100">
                    <li>Keep alive the memory of the Passion of Jesus Christ.</li>
                    <li>Grow in prayer and Christian discipleship.</li>
                    <li>Witness God's love through their daily lives.</li>
                    <li>Live the values of compassion, hope, and service within their families and communities.</li>
                    <li>Share in the mission of the Passionist Congregation as lay collaborators.</li>
                </ul>

                <!-- ===== OUR MISSION ===== -->
                <h3 class="sub-heading" data-aos="fade-up"><i class="fa-solid fa-bullseye"></i> Our Mission</h3>
                <p data-aos="fade-up" data-aos-delay="50">The Passionist Lay Movement seeks to:</p>
                <ul data-aos="fade-up" data-aos-delay="100">
                    <li>Promote the spirituality of the Passion of Christ.</li>
                    <li>Encourage deeper Gospel living among the laity.</li>
                    <li>Foster prayer, fellowship, and ongoing spiritual formation.</li>
                    <li>Strengthen collaboration between the Passionist Congregation and the faithful.</li>
                    <li>Be witnesses of hope, compassion, and Christ's redeeming love in today's world.</li>
                </ul>

                <!-- ===== GROWING TOGETHER ===== -->
                <h3 class="sub-heading" data-aos="fade-up"><i class="fa-solid fa-arrow-up-right-dots"></i> Growing Together</h3>
                <p data-aos="fade-up" data-aos-delay="50">As a young movement, the PLM continues to develop its organizational structure and leadership while
                    strengthening its mission and identity.</p>
                <p data-aos="fade-up" data-aos-delay="50">It is encouraging to see an increasing number of people expressing interest in joining the movement,
                    reflecting the growing appeal of the Passionist charism among the faithful.</p>
                <p data-aos="fade-up" data-aos-delay="50">The Passionist community looks forward with hope to the continued growth of the Passionist Lay
                    Movement as it inspires more people to live the Gospel through the spirituality of the Passion of
                    Christ.</p>

                <!-- ===== VISION ACCENT BANNER (Gold Background) ===== -->
                <div class="vision-banner" data-aos="zoom-in" data-aos-delay="100">
                    <h4>Our Vision</h4>
                    <p>"To form committed lay disciples who keep alive the memory of the Passion of Jesus Christ and
                        bear witness to His love through prayer, service, and everyday Christian living."</p>
                </div>

            </div>

        </div>
    </section>

</div><!-- .plm-wrapper -->