<?php
/**
 * Template Name: Friends of the Crucified (Alumni)
 * Description: High-end, beautifully structured page for the Association of Passionist Alumni.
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

.alumni-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
    /* overflow-x: hidden; */
}

.alumni-wrapper h1,
.alumni-wrapper h2,
.alumni-wrapper h3,
.alumni-wrapper h4 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
    TITLE BANNER (Gold Accented)
   ============================================================ */
.title-banner {
    /* background: var(--vp-brown-deep); */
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
    font-family: 'Trajan Pro', serif;
    color: var(--vp-white);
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
    width: 60px;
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
.alumni-content {
    padding: 60px 0;
}

.alumni-content .container {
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
    font-family: poppins;
}

/* Quote Layout Custom Styling */
.quote-block {
    margin: 20px 0;
    text-align: center;
}

.quote-block p {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    font-weight: 800;
    font-style: italic;
    color: var(--vp-brown-deep);
    margin-bottom: 0;
    line-height: 1.6;
    text-align: center;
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
    margin-top: 30px;
    margin-bottom: 12px;
    background-color: #f8f4ec;
    border-left: 4px solid var(--vp-gold);
    padding: 10px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 4px 12px rgba(44, 24, 16, 0.10), 0 1px 3px rgba(201, 164, 92, 0.15);
}

.sub-heading .sh-icon {
    width: 30px;
    height: 30px;
    object-fit: contain;
    filter: invert(35%) sepia(80%) saturate(500%) hue-rotate(5deg) brightness(70%);
    flex-shrink: 0;
}

/* Motto Callout Banner Styling (Updated Background and Contrast) */
.motto-banner {
    margin-top: 40px;
    text-align: center;
}

.motto-banner h4 {
    font-size: 16px;
    letter-spacing: 4px;
    color: var(--vp-gold);
    text-transform: uppercase;
    margin-bottom: 12px;
    font-weight: 600;
}

.motto-banner p {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    line-height: 1.6;
    color: var(--vp-brown-deep);
    font-weight: 800;
    font-style: italic;
    margin-bottom: 0;
    text-align: center;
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

    .quote-block p {
        font-size: 19px;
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
<section class="title-banner" data-aos="fade-down">
    <div class="container-fluid">
        <h1 data-aos="zoom-in">Friends of <span class="gold-text">the Crucified</span></h1>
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

<div class="alumni-wrapper">

    <!-- ============================================================
        CONTENT SECTION
       ============================================================ -->
    <section class="alumni-content">
        <div class="container">

            <!-- Section Global Header Layout -->
            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Association of Passionist Alumni
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Nurturing Bonds & Faith</h2>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <div class="content-text" data-aos="fade-up" data-aos-delay="100">

                <p data-aos="fade-up">The Friends of the Crucified is the official association of former Passionist students who continue
                    to cherish their bond with the Passionist family and remain inspired by its charism. Established in
                    2011, the association provides a platform for alumni to nurture lifelong friendships, strengthen
                    their faith, and continue growing in the Passionist spirit.</p>

                <!-- ===== OUR INSPIRATION ===== -->
                <h3 class="sub-heading" data-aos="fade-up"><img src="assets/images/icons/praying (1).png" class="sh-icon" alt="inspiration icon"> Our Inspiration</h3>

                <p data-aos="fade-up" data-aos-delay="50"><strong>A common sentiment shared by many former students is:</strong></p>

                <div class="quote-block" data-aos="zoom-in" data-aos-delay="100">
                    <p>"I am grateful to the Passionists for what I am."</p>
                </div>

                <p data-aos="fade-up" data-aos-delay="50">The years spent in Passionist formation have left a lasting impact on countless lives. Alumni often
                    acknowledge that their time with the Passionists helped shape their faith, character, values, and
                    future.</p>

                <p data-aos="fade-up" data-aos-delay="50"><strong>The Passionist formation has particularly contributed to:</strong></p>
                <ul data-aos="fade-up" data-aos-delay="100">
                    <li>A deep devotion to the Passion of Christ</li>
                    <li>Strong character formation and personal discipline</li>
                    <li>Guidance in vocational and life decisions</li>
                    <li>Improved English language proficiency and communication skills</li>
                    <li>A lifelong commitment to Christian values and service</li>
                </ul>

                <!-- ===== FORMATION OF THE ASSOCIATION ===== -->
                <h3 class="sub-heading" data-aos="fade-up"><img src="assets/images/icons/congregation.png" class="sh-icon" alt="association icon"> Formation of the Association</h3>

                <p data-aos="fade-up" data-aos-delay="50">Former students have always found joy in returning to Ashram JXP to reconnect with the Passionist
                    community, relive cherished memories, and renew friendships.</p>
                <p data-aos="fade-up" data-aos-delay="50">Recognizing the desire for regular fellowship, a group of alumni proposed forming an association to
                    keep former students connected. <strong>The initiative received wholehearted encouragement and support from:</strong>
                </p>
                <ul data-aos="fade-up" data-aos-delay="100">
                    <li>Fr. Antony Xavier, CP</li>
                    <li>Fr. Paul Cherukoduth, CP</li>
                    <li>Fr. Junesh Vakapadath, CP</li>
                </ul>
                <p data-aos="fade-up" data-aos-delay="50">With their guidance, the association Friends of the Crucified was formally established in 2011.</p>

                <!-- ===== OUR MISSION ===== -->
                <h3 class="sub-heading" data-aos="fade-up"><img src="assets/images/icons/christianity.png" class="sh-icon" alt="mission icon"> Our Mission</h3>
                <p data-aos="fade-up" data-aos-delay="50"><strong>The association seeks to:</strong></p>
                <ul data-aos="fade-up" data-aos-delay="100">
                    <li>Foster lifelong friendship among Passionist alumni.</li>
                    <li>Strengthen the bond between former students and the Passionist Congregation.</li>
                    <li>Continue growing in the Passionist charism and spirituality.</li>
                    <li>Encourage mutual support and Christian fellowship.</li>
                    <li>Preserve and pass on the values received through Passionist formation.</li>
                </ul>

                <!-- ===== ANNUAL GATHERING ===== -->
                <h3 class="sub-heading" data-aos="fade-up"><img src="assets/images/icons/mass (1).png" class="sh-icon" alt="gathering icon"> Annual Gathering</h3>
                <p data-aos="fade-up" data-aos-delay="50">The members of Friends of the Crucified gather once every year after Easter.</p>
                <p data-aos="fade-up" data-aos-delay="50"><strong>These annual reunions provide an opportunity to:</strong></p>
                <ul data-aos="fade-up" data-aos-delay="100">
                    <li>Reconnect with fellow alumni.</li>
                    <li>Meet Passionist priests and religious.</li>
                    <li>Share experiences and life journeys.</li>
                    <li>Renew commitment to the Passionist spirit.</li>
                    <li>Celebrate the lasting bond formed through Passionist formation.</li>
                </ul>

                <!-- ===== STAYING CONNECTED ===== -->
                <h3 class="sub-heading" data-aos="fade-up"><img src="assets/images/icons/church (4).png" class="sh-icon" alt="connected icon"> Staying Connected</h3>
                <p data-aos="fade-up" data-aos-delay="50">The Passionists in India actively encourage ongoing relationships with former students.</p>
                <p data-aos="fade-up" data-aos-delay="50"><strong>Passionist priests make a sincere effort to remain connected with their former students by:</strong></p>
                <ul data-aos="fade-up" data-aos-delay="100">
                    <li>Keeping in touch with their respective batches.</li>
                    <li>Making personal phone calls.</li>
                    <li>Visiting alumni whenever possible.</li>
                    <li>Inviting them to important celebrations and community events.</li>
                </ul>
                <p data-aos="fade-up" data-aos-delay="50">Likewise, former students continue to maintain their relationship with the Passionist family by
                    participating in gatherings and supporting various initiatives.</p>

                <!-- ===== A LIVING LEGACY ===== -->
                <h3 class="sub-heading" data-aos="fade-up"><img src="assets/images/icons/christian (1).png" class="sh-icon" alt="legacy icon"> A Living Legacy</h3>
                <p data-aos="fade-up" data-aos-delay="50">The Passionists in India have journeyed from a small mission to a Vicariate, and today to a
                    Vice-Province. Throughout this remarkable journey, many missionaries have served, countless students
                    have passed through Passionist formation, and numerous milestones have been achieved.</p>
                <p data-aos="fade-up" data-aos-delay="50"><strong>While generations have come and gone, one reality remains unchanged:</strong></p>
                <p data-aos="fade-up" data-aos-delay="50"><strong>The Passionist Charism continues to inspire lives and unite hearts across generations.</strong></p>
                <p data-aos="fade-up" data-aos-delay="50">The Friends of the Crucified stands as a living testimony to this enduring legacy, ensuring that the
                    spirit of the Passion remains alive in the hearts of all who have been formed by the Passionists.
                </p>

                <!-- ===== OUR MOTTO ===== -->
                <h3 class="sub-heading" data-aos="fade-up"><img src="assets/images/icons/christianity.png" class="sh-icon" alt="motto icon"> Our Motto</h3>
                <div class="motto-banner" data-aos="zoom-in" data-aos-delay="100">
                    <p>"United in Friendship, Rooted in the Passion of Christ,<br>Growing Together in the Passionist Charism."</p>
                </div>

            </div>

        </div>
    </section>

</div><!-- .alumni-wrapper -->