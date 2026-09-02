<?php
/**
 * Template Name: Members of Passionist
 * Description: Showcase of members of the Passionist Vice Province.
 */
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<style>
/* ============================================================
   ROOT VARIABLES & BASE STYLES (Solid Palette, No Gradients)
   ============================================================ */
:root {
    --vp-brown-deep: #2c1810;
    --vp-brown-medium: #4a2c1e;
    --vp-gold: #c9a45c;
    --vp-gold-light: #f3efe6;
    --vp-cream-bg: #f8f4ec;
    --vp-white: #ffffff;
    --vp-dark-text: #1a1a1a;
    --vp-gray-text: #6b6b6b;
    --vp-border-color: #e5d9c5;
    --shadow-card: 0 10px 30px rgba(44, 24, 16, 0.06);
    --shadow-hover: 0 18px 40px rgba(44, 24, 16, 0.12);
    --transition-smooth: all 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.fest-body-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
   
}

.fest-body-wrapper h1,
.fest-body-wrapper h2,
.fest-body-wrapper h3,
.fest-body-wrapper h4 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
   CONTAINER & UTILITIES
   ============================================================ */
.fest-container {
    width: 100%;
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
}

/* ============================================================
   SECTION HEADER
   ============================================================ */
.section-header {
    text-align: center;
    margin-bottom: 44px;
}

.section-header .eyebrow {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    font-size: 13px;
    letter-spacing: 4px;
    font-weight: 600;
    color: #c9a84c !important;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.section-header .eyebrow .line {
    width: 60px;
    height: 1px;
    background: #c9a84c !important;
}

.section-header .eyebrow .cross {
    font-size: 18px;
}

.section-header h2 {
    font-size: 40px;
    color: var(--vp-brown-deep);
    font-weight: 700;
    margin-bottom: 20px;
    letter-spacing: -0.5px;
}

.section-header .sub {
    font-size: 16px;
    color: var(--vp-gray-text);
    font-weight: 300;
    max-width: 700px;
    margin: 0 auto 40px;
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
   FILTER BUTTONS (Solid Colors, Crisp)
   ============================================================ */
.fest-filter-wrapper {
    text-align: center;
    margin-bottom: 40px;
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
}

.fest-filter-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--vp-white);
    border: 2px solid var(--vp-gold);
    color: var(--vp-brown-deep);
    padding: 10px 22px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    cursor: pointer;
    transition: var(--transition-smooth);
    letter-spacing: 0.5px;
}

.fest-filter-btn:hover,
.fest-filter-btn.active {
    background: var(--vp-gold);
    color: var(--vp-white);
    border-color: var(--vp-gold);
    box-shadow: 0 6px 20px rgba(201, 164, 92, 0.25);
    transform: translateY(-2px);
}

.fest-filter-btn .badge-count {
    background: var(--vp-cream-bg);
    color: var(--vp-brown-deep);
    font-size: 11px;
    padding: 2px 8px;
    border-radius: 12px;
    font-weight: 700;
    transition: var(--transition-smooth);
}

.fest-filter-btn:hover .badge-count,
.fest-filter-btn.active .badge-count {
    background: var(--vp-brown-deep);
    color: var(--vp-white);
}

/* ============================================================
   REFINED CARD STYLE (Solid, Premium, No Gradients, No Lightbox)
   ============================================================ */
.fest-gallery-section {
    padding: 60px 0 90px;
    background: var(--vp-white);
}

.fest-gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
    gap: 26px;
}

.fest-card {
    background: var(--vp-white);
    border: 1px solid var(--vp-border-color);
    border-radius: 16px;
    overflow: hidden;
    transition: var(--transition-smooth);
    display: flex;
    flex-direction: column;
    position: relative;
    box-shadow: var(--shadow-card);
}

.fest-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-hover);
    border-color: var(--vp-gold);
}

.fest-image-wrapper {
    position: relative;
    width: 100%;
    aspect-ratio: 3 / 4;
    overflow: hidden;
    background-color: var(--vp-cream-bg);
}

.fest-image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.5s ease;
}

.fest-card:hover .fest-image-wrapper img {
    transform: scale(1.05);
}

.fest-card-content {
    padding: 16px 20px;
    background: var(--vp-white);
    display: flex;
    flex-direction: column;
    gap: 4px;
    border-top: 1px solid var(--vp-border-color);
    flex-grow: 1;
    justify-content: center;
}

.fest-card-name {
    font-size: 15px;
    font-weight: 700;
    color: var(--vp-brown-deep);
    line-height: 1.4;
    font-family: 'Poppins', sans-serif !important;
}

.fest-card-designation {
    font-size: 14px;
    font-weight: 500;
    color: var(--vp-brown-deep);
    letter-spacing: 0.5px;
    font-family: 'Poppins', sans-serif !important;
}

/* ============================================================
   RESPONSIVE DESIGN
   ============================================================ */
@media (max-width: 991px) {
    .fest-gallery-section {
        padding: 50px 0 70px;
    }

    .section-header h2 {
        font-size: 34px;
    }

    .fest-gallery-grid {
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 20px;
    }
}

@media (max-width: 768px) {
    .fest-gallery-section {
        padding: 40px 0 60px;
    }

    .section-header {
        margin-bottom: 30px;
    }

    .section-header .eyebrow {
        font-size: 12px;
        letter-spacing: 3px;
        gap: 8px;
    }

    .section-header .eyebrow .line {
        width: 30px;
    }

    .section-header h2 {
        font-size: 28px;
        margin-bottom: 12px;
    }

    .section-header .sub {
        font-size: 14px;
        margin-bottom: 25px;
    }

    .fest-filter-btn {
        padding: 8px 16px;
        font-size: 12px;
    }

    .fest-gallery-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .fest-card {
        border-radius: 12px;
    }

    .fest-card-content {
        padding: 12px 14px;
    }

    .fest-card-name {
        font-size: 14px;
    }

    .fest-card-designation {
        font-size: 12px;
    }
}

@media (max-width: 480px) {
    .fest-container {
        padding: 0 14px;
    }

    .fest-gallery-section {
        padding: 30px 0 50px;
    }

    .section-header {
        margin-bottom: 24px;
    }

    .section-header .eyebrow {
        font-size: 11px;
        letter-spacing: 2px;
        gap: 6px;
    }

    .section-header .eyebrow .line {
        width: 20px;
    }

    .section-header h2 {
        font-size: 22px;
        margin-bottom: 10px;
    }

    .section-header .divider .bar {
        width: 40px;
    }

    .fest-gallery-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .fest-card {
        border-radius: 10px;
    }

    .fest-card-content {
        padding: 10px 8px;
    }

    .fest-card-name {
        font-size: 12.5px;
        line-height: 1.3;
    }

    .fest-card-designation {
        font-size: 11px;
        line-height: 1.3;
    }
}

@media (max-width: 360px) {
    .fest-gallery-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
    }

    .fest-card-content {
        padding: 8px 6px;
    }

    .fest-card-name {
        font-size: 11.5px;
    }

    .fest-card-designation {
        font-size: 10.5px;
    }
}
</style>

<div class="fest-body-wrapper">

    <!-- TITLE BANNER -->
    <section class="title-banner" data-aos="fade-down">
        <div class="container-fluid">
            <h1>MEMBER PASSIONIST</h1>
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

    <!-- GALLERY SECTION -->
    <section class="fest-gallery-section">
        <div class="fest-container">

            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                     CP Members
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Members of Passionist </h2>
                
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <!-- Members Gallery Grid -->
            <div class="fest-gallery-grid" id="festGalleryGrid">
                <?php
                $members = [
                    ['name' => 'Fr. Sebastian Konnully CP', 'designation' => 'Ministry, USA', 'image' => 'assets/images/members_of_passionist/Fr.-Sebastian-Konnully-CP.jpg'],
                    ['name' => 'Fr. Paul Cherukoduth CP', 'designation' => 'General Consultor (PASPAC)', 'image' => 'assets/images/members_of_passionist/Fr.-Paul-Maximus-Cherukoduth-CP-(1).jpg'],
                    ['name' => 'Fr. Thomas Anamattathil CP', 'designation' => 'Ministry', 'image' => 'assets/images/members_of_passionist/Fr.-Thomas-Anamattathil-Varughese-CP.jpg'],
                    ['name' => 'Fr. Antony Chirammel CP', 'designation' => 'Superior, Ashram JXP', 'image' => 'assets/images/members_of_passionist/Fr.-Anthony-Chirammel-CP.jpg'],
                    ['name' => 'Fr. Roy Srampical CP', 'designation' => 'Ministry', 'image' => 'assets/images/members_of_passionist/Fr.-Roy-Ponnumon-Srampical-CP.jpg'],
                    ['name' => 'Fr. Tomy Kanjirathinkal CP', 'designation' => 'Ministry', 'image' => 'assets/images/members_of_passionist/Tomy_Kanjirathinkal.jpg'],
                    ['name' => 'Fr. George Kolothumveetil CP', 'designation' => 'Ministry', 'image' => 'assets/images/members_of_passionist/Fr.-George-Kolothum-CP.jpg'],
                    ['name' => 'Fr. Sibi Padinjaredath CP', 'designation' => 'Ministry, USA', 'image' => 'assets/images/members_of_passionist/Siby-.jpg'],
                    ['name' => 'Fr. Antony Xavier Tharayil CP', 'designation' => 'Parish Priest, Our Lady of Velankanni, Randam', 'image' => 'assets/images/members_of_passionist/Fr.-Anthony-Xavier-Tharayil-CP.jpg'],
                    ['name' => 'Fr. Pascal Cutinha CP', 'designation' => 'Ministry', 'image' => 'assets/images/members_of_passionist/Fr.-Paschal-Herald-Cuthina-CP.jpg'],
                    ['name' => 'Fr. Joseph Tharayil CP', 'designation' => 'Second Consultor/ Principal of St. Gemma School, Randam', 'image' => 'assets/images/members_of_passionist/Fr.-Joseph-Tharayil-CP.jpg'],
                    ['name' => 'Fr. Alphonse Nelson CP', 'designation' => 'Ministry, USA', 'image' => 'assets/images/members_of_passionist/Fr.-Justin-Nelson-Alphonse-CP.jpg'],
                    ['name' => 'Fr. James Johnson Fernandez CP', 'designation' => 'Ministry, Australia', 'image' => 'assets/images/members_of_passionist/James-Fernandes.jpeg'],
                    ['name' => 'Fr. Saji Thengumkudiyil CP', 'designation' => 'Ministry', 'image' => 'assets/images/members_of_passionist/Faceless.jpg'],
                    ['name' => 'Fr. Biju Paliyath CP', 'designation' => 'Ministry', 'image' => 'assets/images/members_of_passionist/Fr.-Biju-Ignatius-Joseph-Paliyath-CP.jpg'],
                    ['name' => 'Br. Jerson Cusher CP', 'designation' => 'Fourth Consultor /Administrator, Jyotir Bhavan', 'image' => 'assets/images/members_of_passionist/Bro.-Jerson-Marcel-Cusher-CP.jpg'],
                    ['name' => 'Fr. Antony Arackal CP', 'designation' => 'Director of students, Ashram JXP', 'image' => 'assets/images/members_of_passionist/Fr.-Anthony-Varghese-Arackal-CP.jpg'],
                    ['name' => 'Fr. Benson Valiyaveetil CP', 'designation' => 'Ministry, Israel', 'image' => 'assets/images/members_of_passionist/Fr.-Bernard-Benson-Valiyaveethil-CP.jpg'],
                    ['name' => 'Fr. Bruno D\'Souza CP', 'designation' => 'Ministry, USA', 'image' => 'assets/images/members_of_passionist/Bruno.jpg'],
                    ['name' => 'Fr. Maria Edwin Jenish CP', 'designation' => 'Provincial', 'image' => 'assets/images/members_of_passionist/Fr.-Maria-Edwin-Jenish-CP.jpg'],
                    ['name' => 'Fr. Sony Kannanaikal CP', 'designation' => 'First Consultor/Superior, Jeevadhama', 'image' => 'assets/images/members_of_passionist/Fr.-Marsilin-Sony-Kannanaikal-CP.jpg'],
                    ['name' => 'Fr. Jose Kulangarathotiyil CP', 'designation' => 'Ministry, Australia', 'image' => 'assets/images/members_of_passionist/Faceless.jpg'],
                    ['name' => 'Fr. Juan Louis Stanislaus CP', 'designation' => 'Philosophy Director of students, Karmathur', 'image' => 'assets/images/members_of_passionist/Fr.-Juan-Louis-Stanislaus-CP.jpg'],
                    ['name' => 'Fr. Wilson Victor CP', 'designation' => 'Ministry', 'image' => 'assets/images/members_of_passionist/Fr.-Wilson-Victor-CP.jpg'],
                    ['name' => 'Fr. Sugun Lawrence Vilayilayathveedu CP', 'designation' => 'Ministry', 'image' => 'assets/images/members_of_passionist/Fr.-Sugun-Vilayilayyathveed-CP.jpg'],
                    ['name' => 'Fr. Shaji Joseph CP', 'designation' => 'Ministry, USA', 'image' => 'assets/images/members_of_passionist/Shaji-Joseph-.jpg'],
                    ['name' => 'Fr. Dennis Muricknamkuzhiyil CP', 'designation' => 'Studying', 'image' => 'assets/images/members_of_passionist/dennis-.jpg'],
                    ['name' => 'Fr. John Varghese Thadathil CP', 'designation' => 'Ministry', 'image' => 'assets/images/members_of_passionist/Faceless.jpg'],
                    ['name' => 'Fr. Einstein Thaiparambil CP', 'designation' => 'Third Consultor Director of Retreat Centre, Bangalore', 'image' => 'assets/images/members_of_passionist/Fr.-Einstein-Thadathil-CP.jpg'],
                    ['name' => 'Fr. Jose MejoNedumparambil CP', 'designation' => 'Ministry', 'image' => 'assets/images/members_of_passionist/Fr.-Jose-Mejo-Medumparambil-CP.jpg'],
                    ['name' => 'Fr. Nambikai Raj CP', 'designation' => 'Parish Priest, Our Lady of Velankanni, Randam', 'image' => 'assets/images/members_of_passionist/Fr.-Nambikai-Raj-CP.jpg'],
                    ['name' => 'Fr. Titus Chullikadu CP', 'designation' => 'Director of Students, Jeevadhama', 'image' => 'assets/images/members_of_passionist/Fr.-Titus-Chullikat-CP.jpg'],
                    ['name' => 'Fr. Ajesh Mathew CP', 'designation' => 'Parish Priest', 'image' => 'assets/images/members_of_passionist/Fr.-Ajesh-Mathew-Paramkumamvilayil-CP.jpg'],
                    ['name' => 'Fr. Vimal Bakiyaraj CP', 'designation' => 'Ministry, USA', 'image' => 'assets/images/members_of_passionist/vimal.jpg'],
                    ['name' => 'Fr. WelfenAnjiparambil CP', 'designation' => 'Ministry, USA', 'image' => 'assets/images/members_of_passionist/Welfen.jpg'],
                    ['name' => 'Fr. Rajan George CP', 'designation' => 'St. Marys School Principal, Peh', 'image' => 'assets/images/members_of_passionist/Fr.-Rajan-George-CP.jpg'],
                    ['name' => 'Fr. Febin Barose C.P.', 'designation' => 'Ministry, USA', 'image' => 'assets/images/members_of_passionist/Febin.jpg'],
                    ['name' => 'Fr. Johnson Mamath CP', 'designation' => 'Ministry, USA', 'image' => 'assets/images/members_of_passionist/Johnson.jpg'],
                    ['name' => 'Fr. Binu Johnson CP', 'designation' => 'Ministry, USA', 'image' => 'assets/images/members_of_passionist/Binu.jpg'],
                    ['name' => 'Fr. Jiffin Sebastian CP', 'designation' => 'Studying, Rome', 'image' => 'assets/images/members_of_passionist/Fr.-Jiffin-Sebastian-Mappilassery-CP.jpg'],
                    ['name' => 'Fr. Antony Jackson CP', 'designation' => 'Administrator, Novitiate', 'image' => 'assets/images/members_of_passionist/Fr.-Anthony-Jacson-Kattunkalthayil-CP.jpg'],
                    ['name' => 'Fr. Jithin Ollattupurath CP', 'designation' => 'Novice Master', 'image' => 'assets/images/members_of_passionist/Fr.-Jithin-Olattupurath-CP.jpg'],
                    ['name' => 'Fr. Muthappan Silvadasan CP', 'designation' => 'Superior, Nargii', 'image' => 'assets/images/members_of_passionist/Fr.-Muthappan-Silvadasan-CP.jpg'],
                    ['name' => 'Fr. Jerald Varghese CP', 'designation' => 'Province Econome', 'image' => 'assets/images/members_of_passionist/Fr.-Jerald-Varghese-CP.jpg'],
                    ['name' => 'Fr. Antony John CP', 'designation' => 'Administrator, Jeevadhama', 'image' => 'assets/images/members_of_passionist/Fr.-Antony-John-PS-CP-(1.jpg'],
                    ['name' => 'Fr. Antony Thomas CP', 'designation' => 'Studying, Rome', 'image' => 'assets/images/members_of_passionist/Fr.-Antony-Thomas-CP.jpg'],
                    ['name' => 'Fr. Binod Kisku CP', 'designation' => 'Administrator, Nargii', 'image' => 'assets/images/members_of_passionist/Fr.-Binod-Kisku-CP.jpg'],
                    ['name' => 'Fr. Gnana Devaraj CP', 'designation' => 'Studying, Bangalore', 'image' => 'assets/images/members_of_passionist/Fr.-Gnana-Devaraj-CP.jpg'],
                    ['name' => 'Fr. Mahendra Gherle CP', 'designation' => 'Superior, Sididi', 'image' => 'assets/images/members_of_passionist/Fr.-Mahendra-Gherle-CP.jpg'],
                    ['name' => 'Fr. Moncy Varghese CP', 'designation' => 'Assistant Parish Priest, Our Lady of Velankanni, Randam', 'image' => 'assets/images/members_of_passionist/Fr.-Moncy-Varghese-CP.jpg'],
                    ['name' => 'Fr. Prem Prakash Besra CP', 'designation' => 'Administrator, Sididi', 'image' => 'assets/images/members_of_passionist/Fr.-Prem-Prakash-Besra-CP.jpg'],
                    ['name' => 'Fr. Noble Manayath CP', 'designation' => 'Director of Students, Randam', 'image' => 'assets/images/members_of_passionist/Fr.-Noble-Manayath-CP.jpg'],
                    ['name' => 'Fr. Abiyouth Raj CP', 'designation' => 'Studying, Pune', 'image' => 'assets/images/members_of_passionist/Fr.-Abiyouth-Raj-CP.jpg'],
                    ['name' => 'Fr. Alphin Judson Kandancheery CP', 'designation' => 'Administrator, Randam', 'image' => 'assets/images/members_of_passionist/Fr.-Alphin-Judson-Kandancheery-CP.jpg'],
                    ['name' => 'Fr. Don Peter CP', 'designation' => 'Administrator, Ashram JXP', 'image' => 'assets/images/members_of_passionist/Fr.-Don-Peter-P-D-Panyalakal-CP.jpg'],
                    ['name' => 'Fr. Christudasan Joseph CP', 'designation' => 'Parish Priest', 'image' => 'assets/images/members_of_passionist/Fr.-Christudasan-Joseph-CP.jpg'],
                    ['name' => 'Fr. Prabin Francis CP', 'designation' => 'Assistant Parish Priest', 'image' => 'assets/images/members_of_passionist/Fr.-Prabin-Francis-CP.jpg'],
                ];

                $i = 1;
                foreach ($members as $member) {
                    $aosDelay = (($i - 1) % 4) * 80;
                ?>
                <div class="fest-card" 
                     data-aos="fade-up" 
                     data-aos-delay="<?php echo $aosDelay; ?>">
                    <div class="fest-image-wrapper">
                        <img src="<?php echo htmlspecialchars($member['image']); ?>" 
                             alt="<?php echo htmlspecialchars($member['name']); ?>"
                             loading="lazy">
                    </div>
                    <div class="fest-card-content">
                        <h3 class="fest-card-name"><?php echo htmlspecialchars($member['name']); ?></h3>
                        <span class="fest-card-designation"><?php echo htmlspecialchars($member['designation']); ?></span>
                    </div>
                </div>
                <?php 
                    $i++;
                } 
                ?>
            </div>

        </div>
    </section>

</div>

<!-- JAVASCRIPT FOR CATEGORY FILTERING ONLY (No Lightbox) -->
<script>
(function() {
    function initFestFilter() {
        const filterBtns = document.querySelectorAll('.fest-filter-btn');
        const cards = document.querySelectorAll('.fest-card');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const filter = this.getAttribute('data-filter');

                cards.forEach(card => {
                    const cardCat = card.getAttribute('data-category');
                    if (filter === 'all' || cardCat === filter) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });

                if (typeof AOS !== 'undefined') {
                    AOS.refresh();
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initFestFilter);
    } else {
        initFestFilter();
    }
})();
</script>
