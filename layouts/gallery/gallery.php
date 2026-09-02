<?php
/**
 * Template Name: Gallery
 * Description: Showcase of images from our communities, events, and ministries.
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

.gallery-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
    overflow-x: hidden;
}

.gallery-wrapper h1,
.gallery-wrapper h2,
.gallery-wrapper h3 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
   TITLE BANNER (gold-accented)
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
    font-size: 40px;
    color: var(--vp-brown-deep);
    font-weight: 800;
    margin-bottom: 20px;
    letter-spacing: -0.5px;
    margin-bottom: 20px;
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
   FILTER BUTTONS
   ============================================================ */
.filter-wrapper {
    text-align: center;
    margin-bottom: 40px;
}

.filter-btn {
    display: inline-block;
    background: transparent;
    border: 2px solid var(--vp-gold);
    color: var(--vp-brown-deep);
    padding: 8px 24px;
    margin: 4px 8px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    cursor: pointer;
    transition: var(--transition-smooth);
    letter-spacing: 0.5px;
}

.filter-btn:hover,
.filter-btn.active {
    background: var(--vp-gold-gradient);
    color: var(--vp-white);
    border-color: transparent;
    box-shadow: 0 4px 20px rgba(201, 164, 92, 0.3);
}

.filter-btn.active {
    pointer-events: none;
}

/* ============================================================
   GALLERY GRID – Notched-corner card style
   ============================================================ */
.gallery-section {
    background: var(--vp-white);
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 30px;
    margin-top: 20px;
}

.gallery-card {
    background: var(--vp-white);
    overflow: hidden;
    transition: var(--transition-smooth);
    cursor: pointer;
    display: flex;
    flex-direction: column;
    position: relative;
    border-radius: clamp(30px, 3.5vw, 60px) 0 clamp(30px, 3.5vw, 60px) 0;
    box-shadow: 0 10px 30px rgba(44, 24, 16, 0.08);
    border: 1px solid rgba(201, 164, 92, 0.15);
}

.gallery-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(44, 24, 16, 0.15);
    border-color: var(--vp-gold);
}

.gallery-image-wrapper {
    position: relative;
    width: 100%;
    aspect-ratio: 4 / 3;
    overflow: hidden;
    border-radius: clamp(30px, 3.5vw, 60px) 0 clamp(30px, 3.5vw, 60px) 0;
}

.gallery-image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.gallery-card:hover .gallery-image-wrapper img {
    transform: scale(1.08);
}

.zoom-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(44, 24, 16, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: var(--transition-smooth);
}

.gallery-card:hover .zoom-overlay {
    opacity: 1;
}

.zoom-overlay i {
    font-size: 24px;
    color: var(--vp-gold-light);
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255, 255, 255, 0.25);
    transform: scale(0.8);
    transition: var(--transition-smooth);
}

.gallery-card:hover .zoom-overlay i {
    transform: scale(1);
}

.gallery-card-body {
    display: none;
    padding: 20px 20px 24px;
    background: var(--vp-white);
    position: relative;
}

.gallery-card-category {
    font-size: 11px;
    text-transform: uppercase;
    color: var(--vp-gold);
    font-weight: 700;
    letter-spacing: 2px;
    display: block;
    margin-bottom: 6px;
}

.gallery-card-title {
    font-family: 'Playfair Display', serif;
    font-size: 18px;
    font-weight: 700;
    color: var(--vp-brown-deep);
    line-height: 1.4;
}

.gallery-card-more {
    display: inline-block;
    margin-top: 14px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--vp-brown-deep);
    text-decoration: none;
}

.gallery-card::after {
    content: "";
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    height: 4px;
    background: var(--vp-gold-gradient);
}

/* ============================================================
   LIGHTBOX MODAL
   ============================================================ */
.lightbox {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(44, 24, 16, 0.92);
    backdrop-filter: blur(8px);
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 40px;
    opacity: 0;
    transition: opacity 0.4s ease;
}

.lightbox.active {
    display: flex;
    opacity: 1;
}

.lightbox .lightbox-content {
    max-width: 90vw;
    max-height: 85vh;
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5);
}

.lightbox .lightbox-content img {
    width: 100%;
    height: auto;
    max-height: 85vh;
    object-fit: contain;
    display: block;
}

.lightbox .close-lightbox {
    position: absolute;
    top: 20px;
    right: 30px;
    font-size: 36px;
    color: var(--vp-white);
    cursor: pointer;
    transition: var(--transition-smooth);
    background: none;
    border: none;
    z-index: 10;
}

.lightbox .close-lightbox:hover {
    transform: rotate(90deg);
    color: var(--vp-gold);
}

.lightbox .lightbox-caption {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 20px 30px;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
    color: var(--vp-white);
    font-family: 'Poppins', sans-serif;
    font-size: 16px;
    text-align: center;
}

/* ============================================================
   EMPTY STATE / LOADING
   ============================================================ */
.no-images {
    text-align: center;
    padding: 60px 20px;
    color: var(--vp-gray-text);
    font-size: 18px;
}

.no-images i {
    font-size: 48px;
    color: var(--vp-gold);
    margin-bottom: 16px;
    display: block;
    opacity: 0.4;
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

    .gallery-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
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

    .filter-btn {
        padding: 6px 16px;
        font-size: 12px;
        margin: 4px 6px;
    }

    .gallery-grid {
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 16px;
    }

    .gallery-card,
    .gallery-image-wrapper {
        border-radius: clamp(20px, 3vw, 40px) 0 clamp(20px, 3vw, 40px) 0;
    }

    .lightbox {
        padding: 20px;
    }

    .lightbox .close-lightbox {
        top: 10px;
        right: 16px;
        font-size: 28px;
    }
}

@media (max-width: 480px) {
    .title-banner h1 {
        font-size: 24px;
    }

    .section-header h2 {
        font-size: 26px;
    }

    .gallery-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
}
</style>

<!-- ============================================================
   TITLE BANNER
   ============================================================ -->
<section class="title-banner" data-aos="fade-down">
    <div class="container-fluid">
        <h1>Our <span class="gold-text">Gallery</span></h1>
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

<div class="gallery-wrapper">

    <!-- ============================================================
    GALLERY SECTION
    ============================================================ -->
    <section class="gallery-section" style="padding: 80px 0 100px;">
        <div class="container">

            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Moments in Faith
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Glimpses of Our Life & Mission</h2>
                <p class="sub">Explore photographs from our communities, retreats, celebrations, and daily life in the
                    Passionist family.</p>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <!-- Filter Buttons -->
            <!-- <div class="filter-wrapper">
                <button class="filter-btn active" data-filter="all">All</button>
                <button class="filter-btn" data-filter="communities">Communities</button>
                <button class="filter-btn" data-filter="events">Events</button>
                <button class="filter-btn" data-filter="retreats">Retreats</button>
                <button class="filter-btn" data-filter="service">Service</button>
            </div> -->

            <!-- Gallery Grid -->
            <div class="gallery-grid" id="galleryGrid">

                <div class="gallery-card" data-category="communities" data-aos="fade-up" data-aos-delay="0">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/gallery/1.jpg" alt="Ashram Life">
                        <!-- <div class="zoom-overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div> -->
                    </div>
                    <div class="gallery-card-body">
                        <!-- <span class="gallery-card-category">Communities</span>
                        <h4 class="gallery-card-title">St Thomas Vice Province Community</h4>
                        <a href="#" class="gallery-card-more">More</a> -->
                    </div>
                </div>

                <div class="gallery-card" data-category="communities" data-aos="fade-up" data-aos-delay="100">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/gallery/2.jpg" alt="Ashram Gathering">
                        <!-- <div class="zoom-overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div> -->
                    </div>
                    <div class="gallery-card-body">
                        <!-- <span class="gallery-card-category">Communities</span>
                        <h4 class="gallery-card-title">Fellowship at Jyothir Bhavan</h4>
                        <a href="#" class="gallery-card-more">More</a> -->
                    </div>
                </div>

                <div class="gallery-card" data-category="events" data-aos="fade-up" data-aos-delay="200">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/gallery/3.JPG" alt="Solemn Celebration">
                        <!-- <div class="zoom-overlay">
                           <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div>  -->
                    </div>
                    <div class="gallery-card-body">
                        <!-- <span class="gallery-card-category">Events</span>
                        <h4 class="gallery-card-title">Solemn Eucharistic Celebration</h4>
                        <a href="#" class="gallery-card-more">More</a> -->
                    </div>
                </div>

                <div class="gallery-card" data-category="retreats" data-aos="fade-up" data-aos-delay="300">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/gallery/4.JPG" alt="Spiritual Retreat">
                        <!-- <div class="zoom-overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div> -->
                    </div>
                    <div class="gallery-card-body">
                        <!-- <span class="gallery-card-category">Retreats</span>
                        <h4 class="gallery-card-title">Quiet Reflection & Prayer</h4>
                        <a href="#" class="gallery-card-more">More</a> -->
                    </div>
                </div>

                <div class="gallery-card" data-category="service" data-aos="fade-up" data-aos-delay="0">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/gallery/5.JPG" alt="Social Ministry">
                        <!-- <div class="zoom-overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div> -->
                    </div>
                    <div class="gallery-card-body">
                        <!-- <span class="gallery-card-category">Service</span>
                        <h4 class="gallery-card-title">Outreach & Compassionate Care</h4>
                        <a href="#" class="gallery-card-more">More</a> -->
                    </div>
                </div>

                <div class="gallery-card" data-category="communities">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/gallery/6.JPG" alt="Common Prayer">
                        <!-- <div class="zoom-overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div> -->
                    </div>
                    <div class="gallery-card-body">
                        <!-- <span class="gallery-card-category">Communities</span>
                        <h4 class="gallery-card-title">Brothers Assembled in Prayer</h4>
                        <a href="#" class="gallery-card-more">More</a> -->
                    </div>
                </div>

                <div class="gallery-card" data-category="events">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/gallery/7.JPG" alt="Ordination Day">
                        <!-- <div class="zoom-overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div> -->
                    </div>
                    <div class="gallery-card-body">
                        <!-- <span class="gallery-card-category">Events</span>
                        <h4 class="gallery-card-title">Sacred Ordination to Priesthood</h4>
                        <a href="#" class="gallery-card-more">More</a> -->
                    </div>
                </div>

                <div class="gallery-card" data-category="retreats">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/gallery/8.JPG" alt="Eucharistic Adoration">
                        <!-- <div class="zoom-overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div> -->
                    </div>
                    <div class="gallery-card-body">
                        <!-- <span class="gallery-card-category">Retreats</span>
                        <h4 class="gallery-card-title">Adoration of the Blessed Sacrament</h4>
                        <a href="#" class="gallery-card-more">More</a> -->
                    </div>
                </div>

                <div class="gallery-card" data-category="service">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/gallery/9.JPG" alt="Youth Ministry">
                        <!-- <div class="zoom-overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div> -->
                    </div>
                    <div class="gallery-card-body">
                        <!-- <span class="gallery-card-category">Service</span>
                        <h4 class="gallery-card-title">Parishioners & Community Service</h4>
                        <a href="#" class="gallery-card-more">More</a> -->
                    </div>
                </div>

                <div class="gallery-card" data-category="events">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/gallery/10.jpg" alt="Concelebrated Mass">
                        <!-- <div class="zoom-overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div> -->
                    </div>
                    <div class="gallery-card-body">
                        <!-- <span class="gallery-card-category">Events</span>
                        <h4 class="gallery-card-title">Concelebrated Holy Mass</h4>
                        <a href="#" class="gallery-card-more">More</a> -->
                    </div>
                </div>

                <div class="gallery-card" data-category="communities">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/gallery/13.jpg" alt="Community Outing">
                        <!-- <div class="zoom-overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div> -->
                    </div>
                    <div class="gallery-card-body">
                        <!-- <span class="gallery-card-category">Communities</span>
                        <h4 class="gallery-card-title">Joyful Fellowship & Reunion</h4>
                        <a href="#" class="gallery-card-more">More</a> -->
                    </div>
                </div>
                <div class="gallery-card" data-category="communities">
                    <div class="gallery-image-wrapper">
                        <img src="assets/images/gallery/12.jpg" alt="Community Outing">
                        <!-- <div class="zoom-overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div> -->
                    </div>
                    <div class="gallery-card-body">
                        <!-- <span class="gallery-card-category">Communities</span>
                        <h4 class="gallery-card-title">Joyful Fellowship & Reunion</h4>
                        <a href="#" class="gallery-card-more">More</a> -->
                    </div>
                </div>

            </div>

            <!-- Fallback if no images (optional) -->
            <div class="no-images" id="noImages" style="display:none;">
                <i class="fa-regular fa-image"></i>
                No images found in this category.
            </div>

        </div>
        
    </section>

</div>

<!-- ============================================================
   LIGHTBOX MODAL
   ============================================================ -->
<div id="lightbox" class="lightbox" onclick="closeLightbox(event)">
    <button class="close-lightbox" onclick="forceCloseLightbox()">&times;</button>
    <div class="lightbox-content" onclick="event.stopPropagation()">
        <img id="lightboxImg" src="" alt="">
        <div id="lightboxCaption" class="lightbox-caption"></div>
    </div>
</div>

<!-- ============================================================
   JAVASCRIPT – Filter + Lightbox
   ============================================================ -->
<script>
document.addEventListener('DOMContentLoaded', function() {

    // ---- FILTER ----
    const filterBtns = document.querySelectorAll('.filter-btn');
    const items = document.querySelectorAll('.gallery-card');
    const noImages = document.getElementById('noImages');

    function filterGallery(category) {
        let visibleCount = 0;
        items.forEach(item => {
            const itemCat = item.getAttribute('data-category');
            if (category === 'all' || itemCat === category) {
                item.style.display = 'flex';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });
        // Show/hide "no images" message
        if (visibleCount === 0) {
            noImages.style.display = 'block';
        } else {
            noImages.style.display = 'none';
        }
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Toggle active class
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const filter = this.getAttribute('data-filter');
            filterGallery(filter);
        });
    });

    // ---- LIGHTBOX ----
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightboxImg');
    const lightboxCaption = document.getElementById('lightboxCaption');

    function openLightbox(imgSrc, caption) {
        lightboxImg.src = imgSrc;
        lightboxCaption.textContent = caption || '';
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    // Attach click on gallery items
    items.forEach(item => {
        item.addEventListener('click', function() {
            const img = this.querySelector('img');
            const captionEl = this.querySelector('.gallery-card-title');
            const caption = captionEl ? captionEl.textContent : '';
            if (img) {
                openLightbox(img.src, caption);
            }
        });
    });

    // Close lightbox
    window.closeLightbox = function(e) {
        if (e.target.classList.contains('lightbox')) {
            forceCloseLightbox();
        }
    };

    window.forceCloseLightbox = function() {
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
    };

    // Keyboard escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') forceCloseLightbox();
    });

    // ---- DEFAULT: show all ----
    filterGallery('all');
});
</script>