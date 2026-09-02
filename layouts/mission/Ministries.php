<?php
/**
 * Template Name: Ministries
 * Description: Overview of our parish ministries, social outreach, and community initiatives.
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

.ministries-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
    overflow-x: visible;
}

.ministries-wrapper h1,
.ministries-wrapper h2,
.ministries-wrapper h3 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
   TITLE BANNER (gold-accented)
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
   SECTION HEADER (shared)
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
     margin-top: 30px;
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
    margin-bottom: 20px;
    letter-spacing: -0.5px;
}

.section-header .sub {
    font-size: 17px;
    color: var(--vp-gray-text);
    font-weight: 300;
    max-width: 700px;
    margin: 0 auto 20px;
    line-height: 1.7;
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
   CONTENT – JUSTIFIED TEXT & BETTER ALIGNMENT
   ============================================================ */
.ministries-content {
    padding: 60px 0;
}

.ministries-content .container {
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
    /* ← Justify paragraphs for neat edges */
}

/* Lists – left aligned, better spacing */
.content-text ul {
    list-style: none;
    padding: 0;
    margin: 20px 0 30px;
    display: flex;
    flex-wrap: wrap;
    gap: 8px 16px;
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
    font-size: 14px;
}

/* Sub-headings – keep left-aligned */
.sub-heading,
.sub-heading-small {
    text-align: left;
}

/* Optional: add hyphenation for better justification */
.content-text p {
    hyphens: auto;
    -webkit-hyphens: auto;
}

/* ============================================================
   SUB-HEADINGS inside content
   ============================================================ */
.sub-heading {
    font-family: 'Playfair Display', serif;
    font-size: 24px;
    font-weight: 600;
    color: var(--vp-brown-deep);
    margin-top: 30px;
    margin-bottom: 12px;
    background-color: var(--vp-cream-bg);
    border-left: 4px solid var(--vp-gold);
    padding: 10px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 4px 12px rgba(44, 24, 16, 0.10), 0 1px 3px rgba(201, 164, 92, 0.15);
    transition: all 0.3s ease;
}

.sub-heading:hover {
    transform: translateX(4px);
    box-shadow: 0 6px 18px rgba(44, 24, 16, 0.14), 0 2px 6px rgba(201, 164, 92, 0.2);
}

.sub-heading i {
    color: var(--vp-gold);
    font-size: 20px;
    flex-shrink: 0;
    width: 30px;
    text-align: center;
}

.sub-heading-small {
    font-family: 'Playfair Display', serif;
    font-size: 20px;
    font-weight: 600;
    color: var(--vp-brown-medium);
    margin-top: 24px;
    margin-bottom: 10px;
    background-color: #fff;
    border-left: 3px solid var(--vp-gold);
    padding: 8px 14px;
    display: flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 2px 8px rgba(44, 24, 16, 0.06);
}

.sub-heading-small i {
    color: var(--vp-gold);
    font-size: 16px;
    flex-shrink: 0;
    width: 24px;
    text-align: center;
}

/* ============================================================
   RESPONSIVE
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
        font-size: 15px;
    }

    .sub-heading {
        font-size: 24px;
    }

    .sub-heading-small {
        font-size: 20px;
    }

    .content-text ul li {
        font-size: 15px;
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
        <h1>Our <span class="gold-text">Ministries</span></h1>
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

<div class="ministries-wrapper">

    <!-- ============================================================
    CONTENT SECTION
    ============================================================ -->
    <section class="ministries-content">
        <div class="container">

            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Serving in Love
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Our Parish & Social Ministries</h2>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <div class="content-text" data-aos="fade-up" data-aos-delay="100">

                <!-- ===== PARISH MINISTRY ===== -->
                <h3 class="sub-heading" data-aos="fade-up"><i class="fa-solid fa-church"></i> Parish Ministry</h3>

                <p>The Sacramental ministry in the Parish keeps us engaged in day - today life. The parishioners’
                    unshakable faith and their participation in the church activities boost our faith and add tremendous
                    meaning to our Priestly life and brotherhood.</p>

                <p>Our involvement in the sacramental ministry and animation of Basic Christian communities every month
                    helps us to learn more and more about human life and their sufferings. Being the proclaimers of the
                    Cross and our Passionist Charism enables us to be one with them in their sufferings and bring a
                    message of hope, courage and strength and comfort to them. The growth of Basic Christian Communities
                    and their active role in the Parish and diocese levels secured the award of best Parish in the
                    diocese this year.</p>

                <p>The basic Christian Faith formation is given through Catechism and we have about 470 children
                    studying catechism and the catechism department secured prizes both in Holy Childhood Programmes and
                    Skit competition in the diocese level.</p>

                <!-- ===== NEW CHURCH ===== -->
                <h3 class="sub-heading" data-aos="fade-up"><i class="fa-solid fa-building-columns"></i> New Church</h3>

                <p>The Construction of the new church was begun in October, 2006 and was completed in September, 2010.
                    With the Support of Kochi foundation, Propaganda Fidei, Vicariate and local people’s contribution we
                    were able to complete the construction of the Church and this project brought a sense of belonging
                    and unity among the Parishioners. Today the parishioners are proud of their Church and many miracles
                    are happening with the intercession of Our Lady of Velankanny which attracts other parishioners and
                    Hindus to attend Novenas on Saturdays.</p>

                <!-- ===== OTHER MINISTRIES ===== -->
                <h3 class="sub-heading" data-aos="fade-up"><i class="fa-solid fa-people-group"></i> Other Ministries in the Parish</h3>

                <ul>
                    <li>Kerala Catholic Youth Movement (KCYM)</li>
                    <li>St. Vincent de Paul Society</li>
                    <li>Youth of St. Gabriel</li>
                    <li>Society for Widows and the Elderly</li>
                    <li>Association of Altar Servers</li>
                    <li>Council for Education</li>
                    <li>Council for Peace and Justice</li>
                    <li>Lay Passionist Movement</li>
                </ul>

                <p>All these groups are very active and contribute to the spiritual well-being of the Parish on every
                    level.</p>

                <!-- ===== LAY PASSIONIST MOVEMENT ===== -->
                <h3 class="sub-heading" data-aos="fade-up"><i class="fa-solid fa-hands-praying"></i> Lay Passionist Movement</h3>

                <p>The Lay Passionist Movement, established in the parish three years ago, has become an important part
                    of the parish's spiritual and social mission. Through monthly formation programs, members deepen
                    their understanding of Passionist spirituality, the Christian meaning of suffering, and the call to
                    serve the poor and marginalized.</p>

                <p>Over the years, the parish has organized several outreach initiatives, including blood donation
                    drives, cancer and eye care camps, fishermen's safety awareness programs, and eye donation awareness
                    campaigns in collaboration with local healthcare institutions. The Lay Passionist Movement has
                    played a key role in planning and carrying out these activities.</p>

                <p>The parish has also adapted its facilities to meet changing pastoral needs. A former parish clinic,
                    once managed by the Visitation Sisters, was later transformed into the Sleeha Retreat Centre, which
                    now hosts retreats, spiritual programs, Alcoholics Anonymous meetings, and prayer gatherings. The
                    former tailoring school building now serves as the Sleeha Religious Articles Stall, providing a
                    modest source of support for parish activities.</p>

                <p>The Passionists enjoy a strong relationship with the local community and are actively involved in
                    pastoral ministry. While challenges such as limited educational opportunities, alcoholism, and drug
                    addiction remain, the parish continues to respond through creative pastoral initiatives and outreach
                    programs.</p>

                <p>Today, the parish is a vibrant and faith-filled community where people grow in their relationship
                    with God, strengthen community bonds, and work together in service of the Gospel.</p>

                <!-- ===== ACHIEVEMENTS – RANDHAM ===== -->
                <h3 class="sub-heading" data-aos="fade-up"><i class="fa-solid fa-trophy"></i> Achievements of the Passionists in Randham
                </h3>

                <p><strong>Parish Ministry</strong></p>

                <ul>
                    <li>The Church of Our Lady of Velankanni, Randham Korattur, was constituted as a new parish on
                        Wednesday, July 24, 1996.</li>
                    <li>The parish includes the following substations: Sennatur-Ladawaram, Vellambi, Chengnawaram,
                        Pariamangalam, Ladapadi, Kalavai-Agaram, Panaiyur, Mamandoor, Ayiramangalam, Nethapakam, and
                        Pallavarayankulam.</li>
                    <li>The parish comprises approximately 450 families and about 1,400 parishioners.</li>
                    <li>There are five mission stations with chapels, where Holy Mass is celebrated once a week. In the
                        six mission stations without chapels, Holy Mass is celebrated once a month.</li>
                    <li>The parish has 12 Basic Christian Communities, which gather once a week.</li>
                </ul>

                <p><strong>Parish organizations include:</strong></p>

                <ul>
                    <li>Altar Boys Association</li>
                    <li>St. Gabriel's Youth Group</li>
                    <li>Kolping Society</li>
                    <li>Legion of Mary</li>
                    <li>St. Vincent de Paul Society</li>
                </ul>

                <!-- ===== SOCIAL MINISTRY ===== -->
                <h3 class="sub-heading" data-aos="fade-up"><i class="fa-solid fa-hand-holding-heart"></i> Social Ministry</h3>

                <h4 class="sub-heading-small" data-aos="fade-up"><i class="fa-solid fa-cow"></i> Cow Program</h4>

                <p>The St. Paul of the Cross Milk Society was established in 2002–2003. Through the Cow Program,
                    families are provided with loans ranging from ₹5,000 to ₹10,000 to purchase a milking cow or a
                    ploughing bull. These animals serve as a source of income, helping families settle debts, meet their
                    children's educational expenses, and provide for their household needs.</p>

                <p>As families begin to generate income through this initiative, they gradually move toward self-support
                    and self-sufficiency. The loans are provided without interest and are repaid over time. The repaid
                    funds are then used to assist other families, thereby creating a sustainable cycle of support and
                    development within the community.</p>

                <h4 class="sub-heading-small" data-aos="fade-up"><i class="fa-solid fa-droplet"></i> Milk Society</h4>

                <p>The Milk Society was established to collect milk from families who own cows. The milk collected in
                    aluminum containers is sent to the dairy farm. The dairy farm pays the society every ten days for
                    the milk supplied. In turn, the society pays the families every fifteen days for the milk they
                    provide.</p>

                <p>The Cow Program and the Milk Society have been functioning very successfully and have helped many
                    poor families improve their economic condition and become more self-reliant.</p>

                <h4 class="sub-heading-small" data-aos="fade-up"><i class="fa-solid fa-house-chimney"></i> Construction of Houses for the
                    Poor</h4>

                <p>The C.WW Group from the USA donated funds for the construction of houses for poor families in the
                    village. The beneficiary families are deeply grateful for the generous support received from the
                    C.WW Group.</p>

                <p>Through a collaboration between Kolping India and the Diocese, with support from Germany, five houses
                    were also constructed for poor families. These housing initiatives have significantly improved the
                    living conditions of the beneficiaries and brought hope and stability to many needy families.</p>

                <h4 class="sub-heading-small" data-aos="fade-up"><i class="fa-solid fa-handshake"></i> Self-Help Groups</h4>

                <p>There are 12 Self-Help Groups in the parish: 5 Farmers' Sangams, 5 Women's Sangams, 1 Dhobi Sangam,
                    and 1 Cooperative Sangam. The aim of these groups is to help their members start small-scale
                    industries and income-generating activities, irrespective of caste, creed, or religion, enabling
                    them to become independent and self-sufficient.</p>

                <h4 class="sub-heading-small" data-aos="fade-up"><i class="fa-solid fa-seedling"></i> Farming</h4>

                <p>The Mission owns 9 acres of land. The main crops cultivated are rice, sugarcane, and peanuts. In
                    recent years, however, these lands have not been fully utilized for cultivation due to a shortage of
                    water in the wells and insufficient rainfall.</p>

            </div>

        </div>
    </section>

</div>