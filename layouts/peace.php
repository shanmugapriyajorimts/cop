<?php

/**
 * Template Name: Generalate Magazine Section
 * Description: Upscale magazine feature layout section with auto-slideshow and interactive modal view options.
 */
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600&display=swap"
    rel="stylesheet">

<style>
/* CSS DESIGN SYSTEM */
:root {
    --magazine-brown-deep: #b88626;
    --magazine-gold: #c8902f;
    --magazine-gold-hover: #b38f4b;
    --magazine-cream: #f8f4ec;
    --magazine-text-dark: #2b1a11;
}

.magazine-section {
    background-color: #f8f4ec;
    padding: 40px 0;
    font-family: 'Poppins', sans-serif;
    overflow: hidden;
}

/* ==========================================
   TYPOGRAPHY HEADER DESIGN (ORIGINAL RESTORED)
   ========================================== */
.magazine-header {
    text-align: center;
    max-width: 800px;
    margin: 0 auto 20px auto;
    padding: 0 20px;
}

.magazine-eyebrow {
    font-size: 12px;
    letter-spacing: 5px;
    font-weight: 600;
    color:  #c9a84c !important; 
    text-transform: uppercase;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

.magazine-eyebrow .line{
    width: 80px;
    height: 1px;
    background:  #c9a84c !important;  
}


.magazine-eyebrow .cross {
    font-size: 14px;
}

/* "PEACE" Master Focus Word */
.magazine-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(54px, 7vw, 88px);
    color: #2c1810;
    font-weight: 700;
    text-transform: uppercase;
    line-height: 0.95;
    letter-spacing: -0.01em;
    margin: 0 0 24px 0;
}

/* Editorial Content Separator Line */
.magazine-separator {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
}

.magazine-separator .line {
    width: 60px;
    height: 1px;
    background:  #c9a84c;
}
.magazine-separator .dot {
    width: 6px;
    height: 6px;
   transform: rotate(45deg) !important;
    background:  #c9a84c;
}

/* ==========================================
   LAYOUT CONTAINERS
   ========================================== */
.magazine-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 30px;
    height: auto;
}

.magazine-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0px;
}

.magazine-col-img {
    flex: 1 1 400px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.magazine-col-text {
    flex: 1 1 450px;
}

/* ==========================================
   AUTOMATED SLIDESHOW SETUP
   ========================================== */
.magazine-display-stage {
    position: relative;
    width: 100%;
    max-width: 400px;
    aspect-ratio: 1241 / 1754;
    margin: 20px 0;
    border-radius: 8px;
    box-shadow: rgba(0, 0, 0, 0.25) 0px 14px 28px, rgba(0, 0, 0, 0.22) 0px 10px 10px;
    cursor: pointer;
    background: transparent;
}

.magazine-bg-geometry {
    display: none;
}

.magazine-slide-item {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: contain;
    border-radius: 8px;
    opacity: 0;
    z-index: 2;
    transition: transform 0.5s cubic-bezier(0.25, 1, 0.5, 1);
    animation: magazineCrossFade 16s linear infinite;
}

/* Hover Option: Interactive Mask + Badge */
.magazine-view-overlay {
    position: absolute;
    inset: 0;
    background: rgba(58, 36, 24, 0.4);
    border-radius: 8px;
    z-index: 4;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.4s ease;
}

.magazine-view-badge {
    background-color: #ffffff;
    color: var(--magazine-text-dark);
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 2px;
    padding: 12px 24px;
    border-radius: 30px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    transform: translateY(15px);
    transition: all 0.4s cubic-bezier(0.25, 1, 0.5, 1);
    display: flex;
    align-items: center;
    gap: 8px;
}

.magazine-view-badge svg {
    width: 14px;
    height: 14px;
    stroke: var(--magazine-gold);
}

.magazine-display-stage:hover .magazine-view-overlay {
    opacity: 1;
}

.magazine-display-stage:hover .magazine-view-badge {
    transform: translateY(0);
}

.magazine-display-stage:hover .magazine-slide-item {
    transform: scale(1.03);
}

/* Animation configuration timings */
.magazine-slide-item:nth-child(2) {
    animation-delay: 0s;
}

.magazine-slide-item:nth-child(3) {
    animation-delay: 4s;
}

.magazine-slide-item:nth-child(4) {
    animation-delay: 8s;
}

.magazine-slide-item:nth-child(5) {
    animation-delay: 12s;
}

@keyframes magazineCrossFade {
    0% {
        opacity: 0;
    }

    5% {
        opacity: 1;
        z-index: 3;
    }

    25% {
        opacity: 1;
    }

    30% {
        opacity: 0;
        z-index: 2;
    }

    100% {
        opacity: 0;
    }
}

/* ==========================================
   EDITORIAL TEXT BLOCK & LINKS
   ========================================== */
.magazine-body-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(26px, 2.8vw, 36px);
    color: var(--magazine-brown-deep);
    font-weight: 600;
    margin-bottom: 20px;
    line-height: 1.25;
    color: #2c1810;

}

.magazine-excerpt {
    font-size: 15px;
    line-height: 1.8;
    color: var(--magazine-text-dark);
    margin-bottom: 36px;
    opacity: 0.85;
    font-weight: 300;
}

.magazine-btn-group {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
}

.magazine-btn {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background-color: var(--magazine-brown-deep);
    color: #ffffff;
    text-decoration: none;
    font-size: 12px;
    font-weight: 500;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    padding: 16px 36px;
    border-radius: 40px;
    border: 1px solid rgba(201, 164, 92, 0.25);
    transition: all 0.4s ease;
    box-shadow: 0 12px 24px -10px rgba(58, 24, 18, 0.3);
    cursor: pointer;
}

.magazine-btn.btn-secondary {
    background-color: transparent;
    color: var(--magazine-text-dark);
    border: 1px solid var(--magazine-gold);
    box-shadow: none;
}

.magazine-btn svg {
    width: 16px;
    height: 16px;
    transition: transform 0.3s ease;
}

.magazine-btn:hover {
    background-color: var(--magazine-gold);
    color: #fff;
    border-color: var(--magazine-gold);
    transform: translateY(-2px);
    box-shadow: 0 15px 30px -10px rgba(199, 164, 92, 0.5);
}

.magazine-btn:hover svg {
    transform: translateX(5px);
}

/* ==========================================
   PREMIUM MODAL VIEW DESIGN STYLES
   ========================================== */
.mag-modal-overlay {
    position: fixed;
    inset: 0;
    background-color: rgba(15, 8, 2, 0.93);
    z-index: 999999;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.4s ease;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

.mag-modal-overlay.is-active {
    opacity: 1;
    pointer-events: auto;
}

.mag-modal-container {
    position: relative;
    width: auto;
    max-width: 90vw;
    max-height: 85vh;
    background-color: transparent;
    transform: scale(0.9);
    transition: transform 0.4s cubic-bezier(0.25, 1, 0.5, 1);
    display: flex;
    align-items: center;
    justify-content: center;
}

.mag-modal-overlay.is-active .mag-modal-container {
    transform: scale(1);
}

.mag-modal-frame {
    width: auto;
    height: auto;
    max-width: 100%;
    max-height: 85vh;
    object-fit: contain;
    border-radius: 6px;
    box-shadow: 0 30px 70px rgba(0, 0, 0, 0.65);
}

/* Modal Control Elements */
.mag-modal-close {
    position: absolute;
    top: -16px;
    right: -16px;
    width: 36px;
    height: 36px;
    background: rgba(30, 18, 10, 0.85);
    border: 1.5px solid rgba(255, 255, 255, 0.4);
    color: #ffffff;
    font-size: 22px;
    line-height: 1;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
}

.mag-modal-close:hover {
    background: var(--magazine-gold, #c8902f);
    border-color: var(--magazine-gold, #c8902f);
    color: #ffffff;
    transform: scale(1.12);
}

.mag-modal-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #ffffff;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s;
    user-select: none;
}

.mag-modal-nav:hover {
    background: #ffffff;
    color: var(--magazine-text-dark);
}

.mag-modal-nav.nav-prev {
    left: -70px;
}

.mag-modal-nav.nav-next {
    right: -70px;
}

.mag-modal-nav svg {
    width: 20px;
    height: 20px;
    fill: currentColor;
}

/* ==========================================
   RESPONSIVE ADJUSTMENTS
   ========================================== */
@media (max-width: 991px) {
    .magazine-row {
        gap: 50px;
    }
}

@media (max-width: 768px) {
    .magazine-section {
        padding: 60px 0;
    }

    .magazine-header {
        margin-bottom: 40px;
    }

    .magazine-row {
        gap: 40px;
        flex-direction: column;
    }

    .magazine-col-img {
        width: 100%;
        display: flex !important;
        justify-content: center;
    }

    .magazine-display-stage {
        max-width: 300px;
        margin: 10px 0;
    }

    .magazine-view-overlay {
        background: rgba(58, 36, 24, 0.15);
        opacity: 1;
    }

    .magazine-view-badge {
        transform: translateY(0);
        padding: 8px 16px;
        font-size: 10px;
    }

    .magazine-col-text {
        flex: 1 1 100%;
        text-align: center;
    }

    .magazine-btn-group {
        justify-content: center;
    }

    /* Reposition mobile nav arrows inside the modal viewport box */
    .mag-modal-nav.nav-prev {
        left: 10px;
        background: rgba(0, 0, 0, 0.6);
    }

    .mag-modal-nav.nav-next {
        right: 10px;
        background: rgba(0, 0, 0, 0.6);
    }

    .mag-modal-close {
        right: -12px;
        top: -12px;
        width: 32px;
        height: 32px;
        font-size: 20px;
    }
}
</style>

<section class="magazine-section">
    <div class="magazine-container">

        <div class="magazine-header">
            <div class="magazine-eyebrow">
                <span class="line"></span>
                <span class="cross">†</span> Generalate Magazine <span class="cross">†</span>
                <span class="line"></span>
            </div>
            <h2
                style="font-size: clamp(36px, 4.2vw, 52px); font-weight: 700; color: #2c1810 !important; line-height: 1.2; margin-bottom: 20px; letter-spacing: -0.02em;">
                PEACE</h2>

            <div class="magazine-separator">
                <span class="line"></span>
                <span class="dot"></span>
                <span class="line"></span>
            </div>
        </div>

        <div class="magazine-row">

            <div class="magazine-col-img">
                <div class="magazine-display-stage" onclick="openMagModal(0)">
                    <div class="magazine-bg-geometry"></div>

                    <div class="magazine-view-overlay">
                        <div class="magazine-view-badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            Quick View
                        </div>
                    </div>

                    <img class="magazine-slide-item" src="assets/images/peace/peace1.jpg" alt="Magazine Page 1">
                    <img class="magazine-slide-item" src="assets/images/peace/peace2.jpg" alt="Magazine Page 2">
                    <img class="magazine-slide-item" src="assets/images/peace/peace3.jpg" alt="Magazine Page 3">
                    <img class="magazine-slide-item" src="assets/images/peace/peace4.jpg" alt="Magazine Page 4">
                </div>
            </div>

            <div class="magazine-col-text">
                <h3 class="magazine-body-title">Explore the Latest Edition and Messages of Harmony</h3>
                <p class="magazine-excerpt">
                    Welcome to the newest volume of the Generalate Magazine. This thoughtfully curated edition focuses
                    entirely on the spiritual, restorative, and transformative power of peace within our global
                    communities.
                    <br><br>
                    Through rich theological reflections, updates from international missions, and motivational essays,
                    learn how our shared charism continues to spread unity and hope across a changing world.
                </p>

                <div class="magazine-btn-group">
                    <!-- <a href="javascript:void(0)" class="magazine-btn nav-link"
                        data-page="publications/generalate-magazine-peace">
                        Read Full Issue
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>

                    <button type="button" class="magazine-btn btn-secondary" onclick="openMagModal(0)">
                        Quick View Pages
                    </button>
                </div> -->
            </div>

        </div>
    </div>
</section>

<div id="magLightboxModal" class="mag-modal-overlay" onclick="closeMagModal(event)">
    <div class="mag-modal-container">
        <button type="button" class="mag-modal-close" onclick="forceCloseMagModal()">&times;</button>

        <div class="mag-modal-nav nav-prev" onclick="changeMagSlide(-1)">
            <svg viewBox="0 0 24 24">
                <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z" />
            </svg>
        </div>
        <div class="mag-modal-nav nav-next" onclick="changeMagSlide(1)">
            <svg viewBox="0 0 24 24">
                <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z" />
            </svg>
        </div>

        <img id="magModalRenderFrame" class="mag-modal-frame" src="assets/images/peace/peace1.jpg"
            alt="Expanded Magazine View">
    </div>
</div>

<script>
// Array indexing image array matching path strings inside your assets folders
const magazinePagesArray = [
    "assets/images/peace/peace1.jpg",
    "assets/images/peace/peace2.jpg",
    "assets/images/peace/peace3.jpg",
    "assets/images/peace/peace4.jpg"
];

let currentModalIndex = 0;

function openMagModal(index) {
    currentModalIndex = index;
    document.getElementById("magModalRenderFrame").src = magazinePagesArray[currentModalIndex];
    document.getElementById("magLightboxModal").classList.add("is-active");
    document.body.style.overflow = "hidden"; // Prevents background body scrolling
}

function changeMagSlide(direction) {
    currentModalIndex += direction;
    if (currentModalIndex >= magazinePagesArray.length) {
        currentModalIndex = 0; // Loops back to front
    } else if (currentModalIndex < 0) {
        currentModalIndex = magazinePagesArray.length - 1; // Loops back to tail
    }
    document.getElementById("magModalRenderFrame").src = magazinePagesArray[currentModalIndex];
}

function forceCloseMagModal() {
    document.getElementById("magLightboxModal").classList.remove("is-active");
    document.body.style.overflow = "auto";
}

function closeMagModal(event) {
    // Blocks click events bubbling from inside target container from accidentally closing viewport window
    if (event.target.id === "magLightboxModal") {
        forceCloseMagModal();
    }
}

// Keyboard Accessibility Support (Esc key to close, Left/Right arrow keys to swap pages)
document.addEventListener("keydown", function(e) {
    const modal = document.getElementById("magLightboxModal");
    if (modal.classList.contains("is-active")) {
        if (e.key === "Escape") forceCloseMagModal();
        if (e.key === "ArrowRight") changeMagSlide(1);
        if (e.key === "ArrowLeft") changeMagSlide(-1);
    }
});
</script>