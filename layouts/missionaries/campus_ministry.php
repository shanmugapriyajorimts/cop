<?php
/**
 * Template Name: Passionist Campus Ministry
 * Description: Premium, elegantly structured page for the Passionist Campus Ministry.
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

.campus-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
    overflow-x: hidden;
}

.campus-wrapper h1,
.campus-wrapper h2,
.campus-wrapper h3,
.campus-wrapper h4 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
    TITLE BANNER (Gold Accented)
   ============================================================ */
.title-banner {
    /* background: var(--vp-brown-deep); */
    padding: 60px 0;
    text-align: center;
    border-top: 3px solid var(--vp-gold);
    border-bottom: 3px solid var(--vp-gold);
}

.title-banner .container-fluid {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.title-banner h1 {
    color: var(--vp-white);
    font-weight: 700;
    font-size: 44px;
    letter-spacing: 2px;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}

.title-banner h1 .gold-text {
    background: var(--vp-gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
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
    color: var(--vp-gold);
    text-transform: uppercase;
    margin-bottom: 10px;
}

.section-header .eyebrow .line {
    width: 40px;
    height: 1px;
    background: var(--vp-gold);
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
}

.section-header .divider .bar {
    width: 60px;
    height: 2px;
    background: var(--vp-gold-gradient);
    border-radius: 2px;
}

.section-header .divider .dot {
    width: 8px;
    height: 8px;
    background: var(--vp-gold-gradient);
    border-radius: 50%;
}

/* ============================================================
    CONTENT ALIGNMENT & DESIGN UTILITIES
   ============================================================ */
.campus-content {
    padding: 60px 0;
}

.campus-content .container {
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

/* Sub Headings Custom Layout */
.sub-heading {
    font-family: 'Playfair Display', serif;
    font-size: 28px;
    font-weight: 700;
    color: var(--vp-brown-deep);
    margin-top: 45px;
    margin-bottom: 18px;
    border-left: 4px solid var(--vp-gold);
    padding-left: 16px;
}

.sub-heading i {
    color: var(--vp-gold);
    margin-right: 12px;
    font-size: 24px;
}

/* Focus Block Subheaders */
.focus-title {
    font-family: 'Poppins', sans-serif;
    font-size: 18px;
    font-weight: 700;
    color: var(--vp-brown-medium);
    margin-top: 20px;
    margin-bottom: 6px;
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
    flex: 0 0 calc(50% - 20px);
    text-align: left;
}

.content-text ul li::before {
    content: '✦';
    position: absolute;
    left: 0;
    color: var(--vp-gold);
    font-size: 15px;
}

/* Motto Callout Banner Styling (#c9a45c Background) */
.motto-banner {
    margin-top: 60px;
    padding: 40px;
    background: #c9a45c;
    border-radius: 16px;
    text-align: center;
    border: 1px solid rgba(44, 24, 16, 0.1);
    box-shadow: var(--shadow-soft);
}

.motto-banner h4 {
    font-size: 14px;
    letter-spacing: 4px;
    color: var(--vp-brown-deep);
    text-transform: uppercase;
    margin-bottom: 12px;
    font-weight: 700;
}

.motto-banner p {
    font-family: 'Playfair Display', serif;
    font-size: 24px;
    line-height: 1.6;
    color: var(--vp-brown-deep);
    font-weight: 800;
    font-style: italic;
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
        font-size: 24px;
    }

    .motto-banner p {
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
<section class="title-banner">
    <div class="container-fluid">
        <h1>Passionist Campus <span class="gold-text">Ministry</span></h1>
    </div>
</section>

<div class="campus-wrapper">

    <!-- ============================================================
        CONTENT SECTION
       ============================================================ -->
    <section class="campus-content">
        <div class="container">

            <!-- Section Global Header Layout -->
            <div class="section-header">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    "Together We Can, Together We Will... for a Better World."
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Campus Ministry</h2>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <div class="content-text">

                <p>The Passionists are a community of Priests and Brothers dedicated to "Preach the Word of the Cross."
                    Through Campus Ministry, they accompany young people in their journey of personal, spiritual, and
                    social growth by offering meaningful formation programs, seminars, and retreats.</p>

                <!-- ===== ABOUT THE MINISTRY ===== -->
                <h3 class="sub-heading"><i class="fa-solid fa-circle-info"></i> About the Ministry</h3>
                <p>Passionist Campus Ministry is committed to empowering young people by nurturing their values,
                    leadership qualities, emotional well-being, and faith. Our mission is to inspire students and youth
                    to become compassionate, responsible, and confident leaders who contribute positively to society.
                </p>

                <!-- ===== OUR MISSION ===== -->
                <h3 class="sub-heading"><i class="fa-solid fa-bullseye"></i> Our Mission</h3>
                <p>To empower young people through holistic formation by promoting personal development, spiritual
                    growth, leadership, and social responsibility in the light of Gospel values.</p>

                <!-- ===== OUR VISION ===== -->
                <h3 class="sub-heading"><i class="fa-solid fa-eye"></i> Our Vision</h3>
                <p>To build a generation of empowered, compassionate, and value-driven young people who work together to
                    create a better world.</p>

                <!-- ===== WHO WE SERVE ===== -->
                <h3 class="sub-heading"><i class="fa-solid fa-user-graduate"></i> Who We Serve</h3>
                <p>Our programs are specially designed for:</p>
                <ul>
                    <li>Students</li>
                    <li>Youth</li>
                    <li>Seminarians</li>
                </ul>

                <!-- ===== WHAT WE OFFER ===== -->
                <h3 class="sub-heading"><i class="fa-solid fa-hand-holding-heart"></i> What We Offer</h3>
                <p>We conduct a variety of formation programs, including:</p>
                <ul>
                    <li>Personality Development Programmes</li>
                    <li>Leadership Training</li>
                    <li>Motivational Seminars</li>
                    <li>Communication Skills Workshops</li>
                    <li>Retreats and Recollections</li>
                    <li>Youth Formation Sessions</li>
                    <li>Value Education Programmes</li>
                </ul>

                <!-- ===== OUR FOCUS AREAS ===== -->
                <h3 class="sub-heading"><i class="fa-solid fa-star"></i> Our Focus Areas</h3>

                <h4 class="focus-title">Personality Development</h4>
                <p>Helping young people discover their strengths, build confidence, and develop a positive self-image.
                </p>

                <h4 class="focus-title">Leadership Skills</h4>
                <p>Equipping participants with the qualities and confidence to become effective and responsible leaders.
                </p>

                <h4 class="focus-title">Communication Skills</h4>
                <p>Enhancing verbal, non-verbal, interpersonal, and public speaking abilities.</p>

                <h4 class="focus-title">Motivation & Goal Setting</h4>
                <p>Encouraging self-belief, purpose, and commitment towards achieving personal and professional goals.
                </p>

                <h4 class="focus-title">Time Management</h4>
                <p>Teaching practical techniques to prioritize tasks and use time effectively.</p>

                <h4 class="focus-title">Teenage Challenges</h4>
                <p>Addressing the emotional, social, and psychological issues faced during adolescence.</p>

                <h4 class="focus-title">Stress Management</h4>
                <p>Providing practical strategies to manage stress, maintain balance, and improve well-being.</p>

                <h4 class="focus-title">Anger Management</h4>
                <p>Helping participants understand emotions and develop healthy ways of responding to conflict.</p>

                <h4 class="focus-title">Addiction Awareness</h4>
                <p>Creating awareness about substance abuse, digital addiction, and other harmful habits while promoting
                    healthy lifestyles.</p>

                <h4 class="focus-title">Social Media Awareness</h4>
                <p>Guiding young people to use digital platforms responsibly while understanding their impact on mental
                    health, relationships, and personal development.</p>

                <h4 class="focus-title">Rights of Youth</h4>
                <p>Educating participants about their rights, responsibilities, and role as active citizens.</p>

                <h4 class="focus-title">Ecology – Love for Nature</h4>
                <p>Inspiring environmental responsibility and fostering care for creation through sustainable practices.
                </p>

                <!-- ===== OUR INTERACTIVE APPROACH ===== -->
                <h3 class="sub-heading"><i class="fa-solid fa-comments"></i> Our Interactive Approach</h3>
                <p>Our sessions are highly engaging and participatory, making learning meaningful and enjoyable through:
                </p>
                <ul>
                    <li>Interactive Input Sessions</li>
                    <li>Group Discussions</li>
                    <li>Group Dynamics Activities</li>
                    <li>Team-Building Games</li>
                    <li>Audio-Visual Presentations</li>
                    <li>Reflection Exercises</li>
                    <li>Role Plays</li>
                    <li>Ice-Breakers and Energizers</li>
                    <li>Experiential Learning Activities</li>
                </ul>

                <!-- ===== WHY CHOOSE PASSIONIST CAMPUS MINISTRY? ===== -->
                <h3 class="sub-heading"><i class="fa-solid fa-circle-check"></i> Why Choose Passionist Campus Ministry?
                </h3>
                <ul>
                    <li>Holistic Personality Development</li>
                    <li>Experienced Resource Persons</li>
                    <li>Interactive Learning Methods</li>
                    <li>Value-Based Formation</li>
                    <li>Youth-Centred Approach</li>
                    <li>Faith and Character Formation</li>
                    <li>Practical Life Skills</li>
                    <li>Safe and Supportive Learning Environment</li>
                </ul>

                <!-- ===== INVITE US ===== -->
                <h3 class="sub-heading"><i class="fa-solid fa-envelope-open-text"></i> Invite Us</h3>
                <p>We collaborate with schools, colleges, seminaries, parishes, youth groups, and educational
                    institutions to conduct seminars, workshops, retreats, and leadership programmes tailored to their
                    needs.</p>

                <!-- ===== CONTACT US ===== -->
                <h3 class="sub-heading"><i class="fa-solid fa-address-book"></i> Contact Us</h3>
                <p>We welcome opportunities to partner with educational institutions and youth organizations in forming
                    the leaders of tomorrow.</p>

                <p>Passionist Campus Ministry<br>
                    "Preach the Word of the Cross"<br>
                    Together We Can, Together We Will... for a Better World.</p>

                <!-- ===== MOTTO ACCENT BANNER (Gold Background) ===== -->
                <div class="motto-banner">
                    <h4>Our Motto</h4>
                    <p>"Together We Can, Together We Will... for a Better World."</p>
                    <p
                        style="font-family: 'Poppins', sans-serif; font-size: 15px; font-weight: 400; font-style: normal; margin-top: 10px; color: var(--vp-brown-deep);">
                        Together, we inspire hope, build character, strengthen leadership, and empower young people to
                        become responsible citizens and compassionate leaders who make a positive difference in society.
                    </p>
                </div>

            </div>

        </div>
    </section>

</div><!-- .campus-wrapper -->