<?php
/*
 * Template Name: Our Communities Page
 * Description: Premium redesigned communities page with enhanced visual hierarchy, icons, and professional styling.
 */
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<!-- ===== REMOVED Leaflet CSS & JS ===== -->

<style>
/* ============================================================
   ROOT VARIABLES & RESET
   ============================================================ */
:root {
    --vp-brown-deep: #2c1810;
    --vp-brown-medium: #4a2c1e;
    --vp-gold: #c9a45c;
    --vp-gold-light: #e8d5a8;
    --vp-cream-bg: #f8f4ec;
    --vp-white: #ffffff;
    --vp-dark-text: #1a1a1a;
    --vp-gray-text: #6b6b6b;
    --vp-light-gray: #f0ede8;
    --shadow-soft: 0 20px 60px rgba(44, 24, 16, 0.08);
    --shadow-hover: 0 30px 80px rgba(44, 24, 16, 0.15);
    --shadow-modal: 0 40px 100px rgba(44, 24, 16, 0.25);
    --transition-smooth: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.communities-body-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
    overflow-x: visible;
}

.communities-body-wrapper h1,
.communities-body-wrapper h2,
.communities-body-wrapper h3,
.communities-body-wrapper h4,
.communities-body-wrapper h5 {
    font-family: 'Playfair Display', serif;
}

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
        font-weight: 600;
        font-size: 40px;
        letter-spacing: 1px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}

.title-banner h1 .gold-text {
    background: none !important;
    -webkit-background-clip: unset !important;
    -webkit-text-fill-color: #ffffff !important;
    background-clip: unset !important;
    color: #ffffff !important;
}

.stats-counter-strip {
    background: linear-gradient(180deg, var(--vp-white) 0%, var(--vp-cream-bg) 100%);
    padding: 50px 0;
    /* border-bottom: 2px solid rgba(201, 164, 92, 0.15); */
    position: relative;
}

.stats-counter-strip::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    /* background: var(--vp-gold); */
}

.stat-metric-card {
    display: flex;
    align-items: center;
    gap: 20px;
    justify-content: center;
    padding: 15px 20px;
    border-radius: 16px;
    transition: var(--transition-smooth);
    background: #c1a97a;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
}

.stat-metric-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 35px rgba(201, 164, 92, 0.15);
}

.stat-metric-card .icon-box {
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #2c1810;
    font-size: 26px;
    /* box-shadow: 0 8px 25px rgba(201, 164, 92, 0.3); */
    transition: var(--transition-smooth);
}

.stat-metric-card .icon-box img {
    width: 36px;
    height: 36px;
    object-fit: contain;
    filter: brightness(0) saturate(100%) invert(9%) sepia(32%) saturate(1637%) hue-rotate(331deg) brightness(96%) contrast(96%);
    transition: var(--transition-smooth);
}

.stat-metric-card:hover .icon-box {
    transform: scale(1.05) rotate(-5deg);
}

.stat-metric-card .num-val {
    font-family: 'Playfair Display', serif;
    font-size: 38px;
    font-weight: 800;
    line-height: 1;
    color: #2c1810;
    margin-bottom: 2px;
    text-shadow: 0 1px 2px rgba(255, 255, 255, 0.3);
}

.stat-metric-card .label-text {
    font-size: 14px;
    color: #2c1810;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    font-weight: 600;
}

.global-section-header {
    text-align: center;
    margin-bottom: 56px;
}

.global-section-header .eyebrow {
    font-size: 13px;
    letter-spacing: 5px;
    font-weight: 600;
    color: #c9a84c;
    text-transform: uppercase;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

.global-section-header .eyebrow .cross {
    font-size: 18px;
    color: #c9a84c;
}

.global-section-header .eyebrow .line-deco {
    width: 40px;
    height: 1px;
    background: #c9a84c;
}

.global-section-header h2 {
    font-size: 42px;
    color: var(--vp-brown-deep);
    font-weight: 800;
    margin-bottom: 20px;
    letter-spacing: -0.5px;
    margin-top: 20px;
}

.global-section-header .subheading {
    font-size: 16px;
    color: var(--vp-gray-text);
    font-weight: 300;
    max-width: 600px;
    margin: 0 auto 20px;
    line-height: 1.7;
}

.global-section-header .divider-line-dot {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-top: 20px;
    margin-bottom: 20px;
}

.global-section-header .divider-line-dot .bar {
    width: 60px;
    height: 1px;
    background: #c9a84c;
    border-radius: 2px;
}

.global-section-header .divider-line-dot .dot {
    width: 6px;
    height: 6px;
    background: #c9a84c;
    transform: rotate(45deg) !important;
}

.places-grid-section {
    background: var(--vp-cream-bg);
    padding: 0px 0 40px;
    position: relative;
}

.places-grid-section::before {
    content: '✠';
    position: absolute;
    top: 40px;
    right: 60px;
    font-size: 120px;
    color: rgba(201, 164, 92, 0.05);
    font-family: serif;
}

.places-grid-section .row {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
}

.places-grid-section .col-xl-3 {
    flex: 0 0 calc(25% - 30px);
    max-width: calc(25% - 30px);
    margin-bottom: 24px;
    display: flex;
}

.community-profile-card {
    background: var(--vp-white);
    border-radius: 20px;
    overflow: visible;
    box-shadow: var(--shadow-soft);
    height: 100%;
    width: 100%;
    transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.4s ease, border-color 0.4s ease;
    position: relative;
    border: 1px solid rgba(201, 164, 92, 0.15);
    display: flex;
    flex-direction: column;
    clip-path: none;
}

.community-profile-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 0%;
    height: 4px;
    background: #c28a5b;
    border-radius: 20px 20px 0 0;
    transition: width 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    z-index: 10;
}

.community-profile-card:hover::before {
    width: 100%;
}

.community-profile-card:hover {
    transform: translateY(-10px) scale(1.015);
    box-shadow: 0 25px 60px rgba(44, 24, 16, 0.18), 0 0 20px rgba(201, 164, 92, 0.15);
    border-color: rgba(201, 164, 92, 0.4);
}

.community-profile-card .img-container {
    position: relative;
    aspect-ratio: 16 / 10;
    overflow: hidden;
    flex-shrink: 0;
    border-radius: 20px 20px 0 0;
}

.community-profile-card .img-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94), filter 0.4s ease;
}

.community-profile-card:hover .img-container img {
    transform: scale(1.1);
    filter: brightness(1.05);
}

.community-profile-card .img-container .overlay-gradient {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 55%;
    background: linear-gradient(to top, rgba(44, 24, 16, 0.7), transparent);
    transition: opacity 0.4s ease;
}

.community-profile-card .index-badge {
    position: absolute;
    top: 16px;
    left: 16px;
    background: var(--vp-gold);
    color: var(--vp-white);
    font-size: 12px;
    font-weight: 700;
    padding: 5px 14px;
    border-radius: 30px;
    box-shadow: 0 4px 15px rgba(201, 164, 92, 0.4);
    letter-spacing: 0.5px;
    z-index: 3;
    transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), background 0.3s ease;
}

.community-profile-card:hover .index-badge {
    transform: scale(1.12) rotate(-3deg);
    background: #2c1810;
    color: var(--vp-gold);
}

.community-profile-card .location-tag {
    position: absolute;
    bottom: 16px;
    left: 16px;
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(10px);
    padding: 6px 16px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 500;
    color: var(--vp-brown-deep);
    z-index: 3;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    transition: transform 0.3s ease;
}

.community-profile-card:hover .location-tag {
    transform: translateY(-3px);
}

.community-profile-card .location-tag i {
    color: var(--vp-gold);
    margin-right: 6px;
}

.community-profile-card .inner-body {
    padding: 28px 24px 24px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.community-profile-card .card-header-icon {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
}

.community-profile-card .card-header-icon .icon-circle {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: var(--vp-cream-bg);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--vp-gold);
    font-size: 15px;
    flex-shrink: 0;
    transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), background 0.3s ease, color 0.3s ease;
}

.community-profile-card:hover .card-header-icon .icon-circle {
    transform: scale(1.18) rotate(8deg);
    background: var(--vp-gold);
    color: #ffffff;
    box-shadow: 0 6px 18px rgba(201, 164, 92, 0.35);
}

.community-profile-card h4 {
    font-size: 17px;
    font-weight: 700;
    color: var(--vp-brown-deep);
    margin-bottom: 4px;
    line-height: 1.3;
    font-family: 'Playfair Display', serif;
    transition: color 0.3s ease;
}

.community-profile-card:hover h4 {
    color: #855503;
}

.community-profile-card p {
    font-size: 14px;
    color: var(--vp-gray-text);
    line-height: 1.7;
    margin-bottom: 18px;
    flex: 1;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    font-family: 'Poppins', sans-serif;
}

.community-profile-card .card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 16px;
    border-top: 1px solid rgba(201, 164, 92, 0.15);
    margin-top: auto;
    flex-shrink: 0;
}

.community-profile-card .card-footer .community-type {
    font-size: 11px;
    color: var(--vp-gray-text);
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-family: 'Poppins', sans-serif;
    transition: color 0.3s ease;
}

.community-profile-card:hover .card-footer .community-type {
    color: var(--vp-brown-deep);
}

.community-profile-card .card-footer .community-type .type-dot {
    display: inline-block;
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--vp-gold);
    margin-right: 6px;
    transition: transform 0.3s ease;
}

.community-profile-card:hover .card-footer .community-type .type-dot {
    transform: scale(1.4);
}

.community-profile-card .action-anchor {
    font-size: 13px;
    font-weight: 600;
    color: var(--vp-brown-deep);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: var(--transition-smooth);
    cursor: pointer;
    background: none;
    border: none;
    padding: 0;
    position: relative;
    font-family: 'Poppins', sans-serif;
}

.community-profile-card .action-anchor i {
    transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), color 0.3s ease;
}

.community-profile-card .action-anchor:hover i {
    transform: translateX(6px);
    color: var(--vp-gold);
}

.community-profile-card .action-anchor::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--vp-gold);
    transition: var(--transition-smooth);
}

.community-profile-card .action-anchor:hover::after {
    width: 100%;
}

.community-profile-card .action-anchor:hover {
    color: var(--vp-gold);
}

.community-profile-card .action-anchor i {
    transition: var(--transition-smooth);
}

.community-profile-card .action-anchor:hover i {
    transform: translateX(4px);
}

/* ============================================================
   REGIONAL PRESENCE - STATIC IMAGE (map removed)
   ============================================================ */
.map-presence-section {
    background: var(--vp-cream-bg);
    padding: 40px 0;
    position: relative;
}

.map-presence-section::before {
    content: '✦';
    position: absolute;
    bottom: 40px;
    left: 60px;
    font-size: 80px;
    color: rgba(201, 164, 92, 0.04);
}

.map-presence-section .global-section-header.text-start .eyebrow {
    justify-content: flex-start;
}

.map-presence-section .global-section-header.text-start .divider-line-dot {
    justify-content: flex-start;
}

.map-presence-section .intro-text {
    font-size: 16px;
    color: var(--vp-gray-text);
    font-weight: 300;
    max-width: 700px;
    margin: -40px auto 20px;
    line-height: 1.7;

    
}

.map-presence-section .col-lg-5 {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.map-presence-section .col-lg-7 {
    display: flex;
    justify-content: center;
    align-items: center;
}

.map-presence-section .map-visual-container {
    /* margin-top: 30px; */
    margin-bottom: 30px;
}

.map-presence-section .map-legend-list {
    margin-top: 10px;
}

/* Side-by-side: image left, cards right */
.presence-split-row {
    display: grid;
    grid-template-columns: 1fr 320px;
    gap: 65px;
    margin: 0 auto 0;
    max-width: 800px;
    width: 100%;
    align-items: stretch;
}

.presence-image-col {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.presence-cards-col {
    width: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.presence-cards-col .map-legend-list {
    width: 100%;
    max-width: 440px;
    margin: 0 auto;
}

@media (max-width: 820px) {
    .presence-split-row {
        grid-template-columns: 1fr;
        max-width: 480px;
        gap: 24px;
    }

    .presence-image-col {
        max-width: 320px;
        margin: 0 auto;
    }
}

.map-legend-list {
    list-style: none;
    padding: 0;
    margin: 0;
    max-width: 480px;
    margin: 0 auto;
}

.map-legend-list li {
    background: var(--vp-white);
    padding: 18px 24px;
    border-radius: 12px;
    margin-bottom: 14px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
    border-left: 4px solid var(--vp-gold);
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: var(--transition-smooth);
    cursor: pointer;
    font-family: 'Poppins', sans-serif;
}

.map-legend-list li:hover {
    transform: translateX(6px);
    box-shadow: 0 8px 30px rgba(201, 164, 92, 0.15);
}

.map-legend-list li .region-icon {
    display: flex;
    align-items: center;
    gap: 12px;
}

.map-legend-list li .region-icon i {
    color: var(--vp-gold);
    font-size: 18px;
    width: 24px;
}

.map-legend-list .region-name {
    font-weight: 600;
    color: var(--vp-brown-deep);
    font-family: 'Poppins', sans-serif;
}

/* Counter badge — number in a circle, sitting inside the pill */
.map-legend-list .counter-badge {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: var(--vp-white);
    background: var(--vp-gold);
    padding: 4px 14px 4px 4px;
    border-radius: 30px;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    min-width: 140px; /* Same width for all badges */
}

.map-legend-list .counter-badge .count-circle {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: var(--vp-white);
    color: var(--vp-gold);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    font-weight: 700;
    flex-shrink: 0;
    
}

/* Map Container now holds the image */
.map-visual-container {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: rgba(184, 134, 38, 0.4) -5px 5px, rgba(184, 134, 38, 0.3) -10px 10px, rgba(184, 134, 38, 0.2) -15px 15px, rgba(184, 134, 38, 0.1) -20px 20px, rgba(184, 134, 38, 0.05) -25px 25px;
    background: #f8f4ec;
    z-index: 1;
    width: 100%;
    height: 100%;
    margin: 0 auto;
}

.map-visual-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
    margin: 0 auto;
    border-radius: 20px;
    transition: transform 0.4s ease;
    
}

.map-visual-container img:hover {
    transform: scale(1.02);
}

.moments-gallery-section {
    padding: 100px 0;
    background: var(--vp-white);
    text-align: center;
    position: relative;
}

.moments-gallery-section .gallery-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 16px;
    margin-bottom: 40px;
}

.gallery-thumbnail-frame {
    border-radius: 16px;
    overflow: hidden;
    aspect-ratio: 1 / 1;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
    position: relative;
    transition: var(--transition-smooth);
}

.gallery-thumbnail-frame::before {
    content: '🔍';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0);
    font-size: 30px;
    z-index: 2;
    transition: var(--transition-smooth);
}

.gallery-thumbnail-frame::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(44, 24, 16, 0.4);
    opacity: 0;
    transition: var(--transition-smooth);
}

.gallery-thumbnail-frame:hover::after {
    opacity: 1;
}

.gallery-thumbnail-frame:hover::before {
    transform: translate(-50%, -50%) scale(1);
}

.gallery-thumbnail-frame:hover {
    transform: scale(1.03);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
}

.gallery-thumbnail-frame img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.gallery-thumbnail-frame:hover img {
    transform: scale(1.1);
}

.vp-outline-btn {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    border: 2px solid var(--vp-gold);
    color: var(--vp-brown-deep) !important;
    background: transparent;
    font-size: 14px;
    font-weight: 600;
    padding: 14px 40px;
    border-radius: 50px;
    text-decoration: none;
    transition: var(--transition-smooth);
    position: relative;
    overflow: hidden;
    font-family: 'Poppins', sans-serif;
}

.vp-outline-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: var(--vp-gold);
    opacity: 0;
    transition: var(--transition-smooth);
}

.vp-outline-btn:hover::before {
    opacity: 1;
}

.vp-outline-btn span {
    position: relative;
    z-index: 1;
}

.vp-outline-btn:hover {
    color: var(--vp-white) !important;
    border-color: transparent;
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(201, 164, 92, 0.25);
}

.vp-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(44, 24, 16, 0.7);
    backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1050;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.4s ease;
    padding: 20px;
}

.vp-modal.active {
    opacity: 1;
    pointer-events: auto;
}

.vp-modal-dialog {
    background: var(--vp-white);
    max-width: 820px;
    width: 100%;
    max-height: 88vh;
    border-radius: 24px;
    overflow-y: auto;
    position: relative;
    box-shadow: rgba(0, 0, 0, 0.35) 0px 54px 55px, rgba(0, 0, 0, 0.18) 0px -12px 30px, rgba(0, 0, 0, 0.18) 0px 4px 6px, rgba(0, 0, 0, 0.25) 0px 12px 13px, rgba(0, 0, 0, 0.09) 0px -3px 5px;
    border: 1px solid rgba(201, 164, 92, 0.2);
    animation: modalFadeSlideIn 0.45s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

@keyframes modalFadeSlideIn {
    from {
        transform: translateY(30px) scale(0.97);
        opacity: 0;
    }
    to {
        transform: translateY(0) scale(1);
        opacity: 1;
    }
}

.vp-modal-dialog::-webkit-scrollbar {
    width: 6px;
}

.vp-modal-dialog::-webkit-scrollbar-track {
    background: var(--vp-cream-bg);
    border-radius: 10px;
}

.vp-modal-dialog::-webkit-scrollbar-thumb {
    background: var(--vp-gold);
    border-radius: 10px;
}

.vp-modal-header {
    background: linear-gradient(135deg, #B88626 0%, #9a6e1e 50%, #c49a32 100%);
    padding: 28px 32px;
    position: sticky;
    top: 0;
    z-index: 10;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 3px solid var(--vp-gold);
    border-radius: 24px 24px 0 0;
}

.vp-modal-header .modal-icon {
    color: var(--vp-gold);
    font-size: 20px;
    margin-right: 12px;
}

.vp-modal-header h3 {
    margin: 0;
    color: var(--vp-white);
    font-size: 24px;
    font-weight: 700;
    font-family: 'Playfair Display', serif;
}

.vp-modal-header .header-badge {
    font-size: 11px;
    color: var(--vp-gold);
    background: rgba(201, 164, 92, 0.15);
    padding: 4px 14px;
    border-radius: 30px;
    font-weight: 500;
    letter-spacing: 0.5px;
    font-family: 'Poppins', sans-serif;
}

.vp-modal-close {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.15);
    color: var(--vp-white);
    font-size: 18px;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    cursor: pointer;
    transition: var(--transition-smooth);
    display: flex;
    align-items: center;
    justify-content: center;
}

.vp-modal-close:hover {
    background: var(--vp-gold);
    border-color: var(--vp-gold);
    color: var(--vp-brown-deep);
    transform: rotate(90deg);
}

.vp-modal-body {
    padding: 36px 40px;
    font-size: 15px;
    line-height: 1.8;
    color: var(--vp-dark-text);
    font-family: 'Poppins', sans-serif;
}

.vp-modal-body .modal-intro-icon {
    display: flex;
    align-items: center;
    gap: 16px;
    background: #fdfbf7;
    padding: 18px 24px;
    border-radius: 16px;
    margin-bottom: 28px;
    border: 1px solid rgba(201, 164, 92, 0.2);
    box-shadow: 0 4px 15px rgba(44, 24, 16, 0.04);
}

.vp-modal-body .modal-intro-icon i {
    color: var(--vp-gold);
    font-size: 20px;
}

.vp-modal-body .modal-intro-icon p {
    margin: 0;
    color: var(--vp-gray-text);
    font-family: 'Poppins', sans-serif;
}

.vp-modal-body h5 {
    color: var(--vp-brown-deep);
    font-weight: 700;
    font-size: 19px;
    margin-top: 32px;
    margin-bottom: 16px;
    border-left: 4px solid var(--vp-gold);
    padding-left: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Playfair Display', serif;
}

.vp-modal-body h5 i {
    color: var(--vp-gold);
    font-size: 16px;
}

.vp-modal-body ul {
    padding-left: 24px;
    margin-bottom: 18px;
}

.vp-modal-body ul li {
    margin-bottom: 8px;
    position: relative;
    font-family: 'Poppins', sans-serif;
}

.vp-modal-body ul li::marker {
    color: var(--vp-gold);
}

.vp-modal-body p {
    margin-bottom: 14px;
    font-family: 'Poppins', sans-serif;
}

.vp-modal-body .highlight-box {
    background: #fdfbf7;
    padding: 22px 26px;
    border-radius: 16px;
    border-left: 4px solid var(--vp-gold);
    margin: 24px 0;
    box-shadow: 0 4px 15px rgba(44, 24, 16, 0.04);
    border-top: 1px solid rgba(201, 164, 92, 0.15);
    border-right: 1px solid rgba(201, 164, 92, 0.15);
    border-bottom: 1px solid rgba(201, 164, 92, 0.15);
    font-family: 'Poppins', sans-serif;
}

.vp-modal-body .highlight-box i {
    color: var(--vp-gold);
    margin-right: 8px;
}

.vp-modal-body em {
    color: var(--vp-brown-medium);
    font-style: italic;
    display: block;
    padding: 18px 22px;
    background: #fdfbf7;
    border-radius: 16px;
    margin-top: 20px;
    border: 1px dashed var(--vp-gold);
    font-family: 'Playfair Display', serif;
    font-size: 16px;
    line-height: 1.7;
    text-align: center;
    position: relative;
    box-shadow: 0 4px 12px rgba(201, 164, 92, 0.05);
}

/* ============================================================
   RESPONSIVE OVERRIDES
   ============================================================ */
@media (max-width: 1200px) {
    .moments-gallery-section .gallery-grid {
        grid-template-columns: repeat(3, 1fr);
    }

    .places-grid-section .col-xl-3 {
        flex: 0 0 calc(33.333% - 30px);
        max-width: calc(33.333% - 30px);
    }
}

@media (max-width: 991px) {
    .title-banner h1 {
        font-size: 36px;
    }

    .map-legend-list {
        margin-top: 30px;
    }

    .vp-modal-body {
        padding: 28px 24px;
    }

    .places-grid-section .col-xl-3 {
        flex: 0 0 calc(50% - 30px);
        max-width: calc(50% - 30px);
    }

    .map-visual-container {
        max-width: 340px;
    }

    .map-visual-container img {
        height: 100%;
        max-height: none;
    }
}

@media (max-width: 768px) {
    .title-banner {
        padding: 40px 0;
    }

    .title-banner h1 {
        font-size: 30px;
    }

    .stats-counter-strip {
        padding: 30px 0 20px;
    }

    .stats-counter-strip .col-6 {
        display: flex;
        margin-bottom: 12px;
    }

    .stat-metric-card {
        width: 100%;
        flex-direction: column;
        text-align: center;
        padding: 14px 10px;
        gap: 8px;
    }

    .stat-metric-card .icon-box {
        width: 48px;
        height: 48px;
        font-size: 20px;
    }

    .stat-metric-card .icon-box img {
        width: 26px;
        height: 26px;
    }

    .stat-metric-card .num-val {
        font-size: 26px;
    }

    .stat-metric-card .label-text {
        font-size: 11px;
        letter-spacing: 0.8px;
    }

    .global-section-header h2 {
        font-size: 30px;
    }

    .places-grid-section {
        padding: 60px 0 40px;
    }

    .places-grid-section .col-xl-3 {
        flex: 0 0 100%;
        max-width: 100%;
    }

    .map-presence-section {
        padding: 60px 0;
    }

    .map-visual-container {
        max-width: 300px;
    }

    .map-visual-container img {
        height: 100%;
        max-height: none;
    }

    .moments-gallery-section {
        padding: 60px 0;
    }

    .moments-gallery-section .gallery-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .vp-modal-header {
        padding: 20px 20px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .vp-modal-header h3 {
        font-size: 20px;
    }

    .vp-modal-body {
        padding: 20px 16px;
    }
}

@media (max-width: 480px) {
    .stats-counter-strip {
        padding: 24px 0 16px;
    }

    .stats-counter-strip .row {
        margin-left: -5px;
        margin-right: -5px;
    }

    .stats-counter-strip .col-6 {
        padding-left: 5px;
        padding-right: 5px;
        margin-bottom: 10px;
    }

    .stat-metric-card {
        flex-direction: column;
        text-align: center;
        gap: 6px;
        padding: 12px 6px;
        border-radius: 14px;
    }

    .stat-metric-card .icon-box {
        width: 42px;
        height: 42px;
        font-size: 16px;
    }

    .stat-metric-card .icon-box img {
        width: 22px;
        height: 22px;
    }

    .stat-metric-card .num-val {
        font-size: 20px;
    }

    .stat-metric-card .label-text {
        font-size: 10px;
        letter-spacing: 0.5px;
        line-height: 1.2;
    }

    .title-banner h1 {
        font-size: 24px;
    }

    .moments-gallery-section .gallery-grid {
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .vp-modal-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .vp-modal-close {
        position: absolute;
        top: 16px;
        right: 16px;
        width: 36px;
        height: 36px;
        font-size: 18px;
    }

    .map-visual-container {
        max-width: 260px;
    }

    .map-visual-container img {
        height: 100%;
        max-height: none;
    }
}
</style>

<!-- ============================================================
   TITLE BANNER – clean, gold‑accented (replaces old hero)
   ============================================================ -->
<section class="title-banner" data-aos="fade-down">
    <div class="container-fluid">
        <h1>Our <span class="gold-text">Communities</span></h1>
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

<div class="communities-body-wrapper">

    <!-- ============================================================
    KEY METRICS STRIP - PREMIUM
    ============================================================ -->
    <div class="stats-counter-strip" data-aos="fade-up">
        <div class="container">
            <div class="row g-2 g-md-4">
                <div class="col-6 col-md-3">
                    <div class="stat-metric-card">
                        <div class="icon-box"><img src="assets/images/icons/church (4).png" alt="Communities Icon"></div>
                        <div>
                            <div class="num-val">10</div>
                            <div class="label-text">Communities</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-metric-card">
                        <div class="icon-box"><img src="assets/images/icons/map(2).png" alt="States Icon"></div>
                        <div>
                            <div class="num-val">5</div>
                            <div class="label-text">States</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-metric-card">
                        <div class="icon-box"><img src="assets/images/icons/congregation.png" alt="Seminarians Icon"></div>
                        <div>
                            <div class="num-val">100+</div>
                            <div class="label-text">Seminarians</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-metric-card">
                        <div class="icon-box"><img src="assets/images/icons/christianity.png" alt="Years Mission Icon"></div>
                        <div>
                            <div class="num-val">40+</div>
                            <div class="label-text">Years Mission</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================
    MAIN GRID SECTION – 4+3 centered cards
    ============================================================ -->
    <section class="places-grid-section">
        <div class="container">
            <div class="global-section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line-deco"></span>
                    <span class="cross">†</span>
                    Our Communities
                    <span class="cross">†</span>
                    <span class="line-deco"></span>
                </div>
                <h2>Places Where We Live, Pray & Serve</h2>
                 <div class="divider-line-dot">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
                <p class="subheading">Each community is a unique expression of our Passionist charism, rooted in prayer,
                    fraternity, and service to God's people.</p>
                
            </div>

            <div class="row g-4">
                <!-- Card 01 - Ashram JXP -->
                <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="0">
                    <div class="community-profile-card">
                        <div class="img-container">
                            <span class="index-badge">01</span>
                            <img src="../../assets/images/communities/place1.jpg" alt="Ashram JXP Seminary">
                            <div class="overlay-gradient"></div>
                        </div>
                        <div class="inner-body">
                            <div class="card-header-icon">
                                <div class="icon-circle"><i class="fa-solid fa-graduation-cap"></i></div>
                                <h4>Ashram JXP Seminary</h4>
                            </div>
                            <p>Formation community and St. Gabriel Minor Seminary setting base parameters for passionate
                                discipleship.</p>
                            <div class="card-footer">
                                <span class="community-type"><span class="type-dot"></span> Formation House</span>
                                <button type="button" class="action-anchor"
                                    onclick="openCommunityModal('jxp-seminary')">
                                    Read More <i class="fa-solid fa-arrow-right-long"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 02 - Velankanny Church -->
                <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="community-profile-card">
                        <div class="img-container">
                            <span class="index-badge">02</span>
                            <img src="../../assets/images/communities/place.jpg" alt="Our Lady of Velankanny Church">
                            <div class="overlay-gradient"></div>
                        </div>
                        <div class="inner-body">
                            <div class="card-header-icon">
                                <div class="icon-circle"><i class="fa-solid fa-church"></i></div>
                                <h4>Our Lady of Velankanny</h4>
                            </div>
                            <p>Passionist Parish serving by the shore of Arabian Sea, nurturing fishermen families with
                                love.</p>
                            <div class="card-footer">
                                <span class="community-type"><span class="type-dot"></span> Parish</span>
                                <button type="button" class="action-anchor"
                                    onclick="openCommunityModal('velankanny-church')">
                                    Read More <i class="fa-solid fa-arrow-right-long"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 03 - St. Gemma Novitiate -->
                <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="community-profile-card">
                        <div class="img-container">
                            <span class="index-badge">03</span>
                            <img src="../../assets/images/communities/place3.jpg" alt="St. Gemma Novitiate">
                            <div class="overlay-gradient"></div>
                        </div>
                        <div class="inner-body">
                            <div class="card-header-icon">
                                <div class="icon-circle"><i class="fa-solid fa-seedling"></i></div>
                                <h4>St. Gemma Novitiate</h4>
                            </div>
                            <p>A house of religious formation nurturing and guiding our young theological candidates in
                                faith.</p>
                            <div class="card-footer">
                                <span class="community-type"><span class="type-dot"></span> Novitiate</span>
                                <button type="button" class="action-anchor"
                                    onclick="openCommunityModal('gemma-novitiate')">
                                    Read More <i class="fa-solid fa-arrow-right-long"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 04 - St. Gemma School -->
                <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="community-profile-card">
                        <div class="img-container">
                            <span class="index-badge">04</span>
                            <img src="../../assets/images/communities/place4.jpg" alt="St. Gemma School">
                            <div class="overlay-gradient"></div>
                        </div>
                        <div class="inner-body">
                            <div class="card-header-icon">
                                <div class="icon-circle"><i class="fa-solid fa-book-open"></i></div>
                                <h4>St. Gemma School</h4>
                            </div>
                            <p>Educating with values and forming hearts for a brighter, value-driven tomorrow for 710+
                                students.</p>
                            <div class="card-footer">
                                <span class="community-type"><span class="type-dot"></span> Education</span>
                                <button type="button" class="action-anchor"
                                    onclick="openCommunityModal('gemma-school')">
                                    Read More <i class="fa-solid fa-arrow-right-long"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 05 - Randham Parish -->
                <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="0">
                    <div class="community-profile-card">
                        <div class="img-container">
                            <span class="index-badge">05</span>
                            <img src="../../assets/images/communities/place5.jpg" alt="Randham Parish">
                            <div class="overlay-gradient"></div>
                        </div>
                        <div class="inner-body">
                            <div class="card-header-icon">
                                <div class="icon-circle"><i class="fa-solid fa-hands-helping"></i></div>
                                <h4>Randham Parish</h4>
                            </div>
                            <p>A vibrant parish community deeply rooted in shared daily faith and community service for
                                450 families.</p>
                            <div class="card-footer">
                                <span class="community-type"><span class="type-dot"></span> Mission Parish</span>
                                <button type="button" class="action-anchor"
                                    onclick="openCommunityModal('randham-parish')">
                                    Read More <i class="fa-solid fa-arrow-right-long"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 06 - Jeevadhama Theologate -->
                <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="community-profile-card">
                        <div class="img-container">
                            <span class="index-badge">06</span>
                            <img src="../../assets/images/communities/place6.jpg" alt="Jeevadhama Theologate">
                            <div class="overlay-gradient"></div>
                        </div>
                        <div class="inner-body">
                            <div class="card-header-icon">
                                <div class="icon-circle"><i class="fa-solid fa-scroll"></i></div>
                                <h4>Jeevadhama Theologate</h4>
                            </div>
                            <p>House of deep theological studies and professional spiritual academic formation for
                                future priests.</p>
                            <div class="card-footer">
                                <span class="community-type"><span class="type-dot"></span> Study House</span>
                                <button type="button" class="action-anchor" onclick="openCommunityModal('jeevadhama')">
                                    Read More <i class="fa-solid fa-arrow-right-long"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 07 - Jyothir Bhavan Retreat Centre -->
                <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="community-profile-card">
                        <div class="img-container">
                            <span class="index-badge">07</span>
                            <img src="../../assets/images/communities/PJB.jpg" alt="Jyothir Bhavan Retreat Centre">
                            <div class="overlay-gradient"></div>
                        </div>
                        <div class="inner-body">
                            <div class="card-header-icon">
                                <div class="icon-circle"><i class="fa-solid fa-spa"></i></div>
                                <h4>Jyothir Bhavan Retreat</h4>
                            </div>
                            <p>A peaceful, dedicated space for retreats, prayer recollection, and inner renewal in lush
                                surroundings.</p>
                            <div class="card-footer">
                                <span class="community-type"><span class="type-dot"></span> Retreat Centre</span>
                                <button type="button" class="action-anchor"
                                    onclick="openCommunityModal('jyothir-bhavan')">
                                    Read More <i class="fa-solid fa-arrow-right-long"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
    REGIONAL PRESENCE – STATIC IMAGE (map removed)
    ============================================================ -->
    <section class="map-presence-section" data-aos="fade-up">
        <div class="container">
            <div class="global-section-header">
                <div class="eyebrow">
                    <span class="line-deco"></span>
                    <span class="cross">†</span>
                    Our Presence
                    <span class="cross">†</span>
                    <span class="line-deco"></span>
                </div>
                <h2>Across India</h2>
                <div class="divider-line-dot">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>
            <div class="text-center" data-aos="fade-up">
                <p class="intro-text">We are present in different parts of India bringing the love of Christ to many through targeted mission outposts, each community serving as a beacon of hope and faith.</p>
            </div>

            <div class="presence-split-row" data-aos="fade-up" data-aos-delay="100">
                <div class="presence-cards-col">
                    <ul class="map-legend-list">
                        <li>
                            <span class="region-icon">
                                <i class="fa-solid fa-tree"></i>
                                <span class="region-name">Kerala</span>
                            </span>
                            <span class="counter-badge"><span class="count-circle">3</span> Communities</span>
                        </li>
                        <li>
                            <span class="region-icon">
                                <i class="fa-solid fa-city"></i>
                                <span class="region-name">Karnataka</span>
                            </span>
                            <span class="counter-badge"><span class="count-circle">2</span> Communities</span>
                        </li>
                        <li>
                            <span class="region-icon">
                                <i class="fa-solid fa-umbrella-beach"></i>
                                <span class="region-name">Tamil Nadu</span>
                            </span>
                            <span class="counter-badge"><span class="count-circle">2</span> Communities</span>
                        </li>
                        <li>
                            <span class="region-icon">
                                <i class="fa-solid fa-mountain"></i>
                                <span class="region-name">North East</span>
                            </span>
                            <span class="counter-badge"><span class="count-circle">2</span> Communities</span>
                        </li>
                        <li>
                            <span class="region-icon">
                                <i class="fa-solid fa-map-location-dot"></i>
                                <span class="region-name">Madhya Pradesh</span>
                            </span>
                            <span class="counter-badge"><span class="count-circle">1</span> Community</span>
                        </li>
                    </ul>
                </div>
                <div class="presence-image-col">
                    <div class="map-visual-container">
                        <img src="assets/images/welcome/acrossindia.jpg" alt="Our Communities Across India">
                    </div>
                </div>
            </div>
        </div>
    </section>


</div>

<!-- ============================================================
   DYNAMIC MODAL - PREMIUM (unchanged)
   ============================================================ -->
<div id="communityModal" class="vp-modal" onclick="closeCommunityModal(event)">
    <div class="vp-modal-dialog" onclick="event.stopPropagation()">
        <div class="vp-modal-header">
            <div>
                <i class="fa-solid fa-church modal-icon"></i>
                <h3 id="modalTitle">Community Details</h3>
            </div>
            <button type="button" class="vp-modal-close" onclick="forceCloseModal()">&times;</button>
        </div>
        <div class="vp-modal-body" id="modalBody">
            <!-- Programmatic Inject Area -->
        </div>
    </div>
</div>

<!-- ============================================================
   JAVASCRIPT - DATA & FUNCTIONALITY (unchanged)
   ============================================================ -->
<script>
const dataWarehouse = {
    'jxp-seminary': `
        <div class="modal-intro-icon">
            <i class="fa-solid fa-graduation-cap"></i>
            <p><strong>Ashram J.X.P., Kochi, Kerala</strong> — The cradle of our Vice Province and our first community residence and seminary in India since 1981.</p>
        </div>
        
        <h5><i class="fa-solid fa-users"></i> Community Life</h5>
        <p>Our community is a combined body of both Professed and Students. We gather every morning for the Divine Office, Meditation, and Holy Eucharist. In the evening, we return to the chapel for Evening Prayer, Rosary, and Meditation.</p>
        <p>Every Wednesday after Morning Mass we celebrate the Novena to St. Gabriel, and on Saturday mornings we observe the Novena to Our Lady of Perpetual Help. On the first Friday of each month, we host a whole day of Adoration. Wednesday evenings feature the Chaplet of Divine Mercy, and the Way of the Cross is prayed every Friday.</p>
        <p>Our consistent prayer structures center us in Christ and hold us together as a Community of Brothers. We celebrate local and national holidays, and with special solemnity, we celebrate the patrons of our seminary with a beautiful three-day feast.</p>
        
        <h5><i class="fa-solid fa-hand-holding-heart"></i> Primary Ministry & Outreaches</h5>
        <p>While formation remains our primary engine, we conduct retreats and days of recollection for sisters, priests, and brothers. We offer deep pastoral and spiritual support to the Passionist Sisters, celebrate Sunday Masses in two neighboring parishes, and lead a weekly novena at the St. Jude Shrine.</p>
        
        <h5><i class="fa-solid fa-building"></i> Facilities & Campus Improvements</h5>
        <p>Our property is easily accessible to schools, shopping networks, hospitals, and public transportation. The campus is arrayed into four major structures:</p>
        <ul>
            <li>The Professed House</li>
            <li>The Seminary Formation Complex</li>
            <li>The St. Gabriel Jubilee Chapel (Blessed Sept 14, 2010)</li>
            <li>The Joe Memorial Community Hall</li>
        </ul>
        <div class="highlight-box">
            <i class="fa-solid fa-sun"></i> <strong>Eco-Sustainability:</strong> The chapel operates entirely on solar energy, alongside partial deployment within the Professed Residence.
        </div>
        <em>"We are deeply grateful to those pioneering missionaries, especially our dear Fr. Walter, the first Superior of our Indian Mission."</em>
    `,

    'velankanny-church': `
        <div class="modal-intro-icon">
            <i class="fa-solid fa-church"></i>
            <p><strong>Our Lady of Velankanny Church</strong> — A dedicated Passionist Parish beautifully situated along the Arabian Sea at Palliport, Kerala.</p>
        </div>
        
        <h5><i class="fa-solid fa-people-group"></i> Community Profile</h5>
        <p>The parish encompasses approximately 430 local families, mainly comprising a vibrant Fishermen Community. The Vice Province took pastoral charge of this mission post 20 years ago.</p>
        
        <h5><i class="fa-solid fa-user-priest"></i> Community Life & Leadership</h5>
        <p>The resident Parish Clerical House consists of:</p>
        <ul>
            <li><strong>Fr. Antony Xavier Tharayil, C.P.</strong> — Local Superior & Parish Priest</li>
            <li><strong>Fr. Moncy Varghese, C.P.</strong> — Assistant Parish Priest</li>
        </ul>
        
        <h5><i class="fa-solid fa-hands-praying"></i> Parish Ministries</h5>
        <p>The Sacramental ministry keeps us engaged daily. The parishioners' unshakable faith boosts our own and adds tremendous meaning to our Priestly life.</p>
        <div class="highlight-box">
            <i class="fa-solid fa-trophy"></i> <strong>Achievement:</strong> Awarded "Best Parish in the Diocese" this year for the growth of Basic Christian Communities.
        </div>
        
        <h5><i class="fa-solid fa-building-columns"></i> New Church Construction</h5>
        <p>Construction began in October 2006 and was completed in September 2010. With support from the Kochi Foundation, Propaganda Fidei, and local contributions, this project brought unity among parishioners.</p>
        
        <h5><i class="fa-solid fa-list"></i> Parish Organizations</h5>
        <ul>
            <li>Kerala Catholic Youth Movement (KCYM)</li>
            <li>St. Vincent de Paul Society</li>
            <li>Youth of St. Gabriel</li>
            <li>Lay Passionist Movement</li>
            <li>Society for Widows and the Elderly</li>
        </ul>
        
        <em>"Overall, it is a vibrant and happy community and parish, providing a rich environment to grow in our religious life."</em>
    `,

    'gemma-novitiate': `
        <div class="modal-intro-icon">
            <i class="fa-solid fa-seedling"></i>
            <p><strong>St. Gemma Novitiate</strong> — Located in Nilambur, Kerala, a house of religious formation nurturing future Passionist vocations.</p>
        </div>
        
        <h5><i class="fa-solid fa-location-dot"></i> Location & Setting</h5>
        <p>Nilambur is notable for its religious diversity, with harmonious coexistence of Hindu, Muslim, and Christian communities. The novitiate is situated on 3.8 acres with plantations of rubber, coconut, and arecanut.</p>
        
        <h5><i class="fa-solid fa-calendar-days"></i> History</h5>
        <p>The Novitiate House was blessed on October 26, 2011, by Very Rev. Msgr. Vincent Arackal. The first batch of novices began their novitiate with the ceremony of vestition the following day.</p>
        
        <h5><i class="fa-solid fa-user-graduate"></i> Current Community</h5>
        <ul>
            <li><strong>Fr. Jithin, C.P.</strong> — Superior & Novice Master</li>
            <li><strong>Fr. Jackson, C.P.</strong> — Administrator</li>
            <li><strong>Two Novices:</strong> Sikandar and Maria William</li>
        </ul>
        
        <h5><i class="fa-solid fa-book-open"></i> Formation Purpose</h5>
        <p>"The purpose of the novitiate is to help candidates understand more thoroughly the meaning of the Passionist vocation, experience life within the Congregation, and acquire and make their own our spirit and apostolic dedication" (Constitutions, No. 89).</p>
        
        <div class="highlight-box">
            <i class="fa-solid fa-moon"></i> <strong>Spiritual Practice:</strong> The first Friday of every month is observed as a Desert Day — a day of fasting, penance, and solitude.
        </div>
        
        <em>"The peaceful and prayerful environment provides an ideal setting for novitiate formation."</em>
    `,

    'gemma-school': `
        <div class="modal-intro-icon">
            <i class="fa-solid fa-book-open"></i>
            <p><strong>St. Gemma Matriculation Higher Secondary School</strong> — Established in 1996, now serving 710 students from 57 poor villages.</p>
        </div>
        
        <h5><i class="fa-solid fa-users"></i> Student Body</h5>
        <p>We cater to students from 57 poor villages in and around Randham Korattur, Tamil Nadu. Besides core subjects, we teach Hindi, Computer Science, Karate, Yoga, Music, Dance, and Arts & Crafts.</p>
        
        <h5><i class="fa-solid fa-calendar-check"></i> Celebrations & Events</h5>
        <p>The school conducts cultural events, sports, Independence Day, Children's Day, Christmas, Annual Picnic, and Annual Day celebrations. Students participate in state-level competitions.</p>
        
        <h5><i class="fa-solid fa-circle-check"></i> Achievements</h5>
        <ul>
            <li>Serves 57 remote villages</li>
            <li>100% pass rate in public examinations</li>
            <li>Provides employment to 40 local people</li>
            <li>Extended services to economically disadvantaged children</li>
        </ul>
        
        <h5><i class="fa-solid fa-flag"></i> Future Goals</h5>
        <ul>
            <li>Upgrade to Higher Secondary (Plus Two)</li>
            <li>Construct a compound wall for security</li>
            <li>Identify reliable drinking water source</li>
            <li>Introduce Catechism and Value Education</li>
        </ul>
    `,

    'randham-parish': `
        <div class="modal-intro-icon">
            <i class="fa-solid fa-hands-helping"></i>
            <p><strong>Randham Korattur Mission Parish</strong> — A remote village mission established July 24, 1996, serving 450 families.</p>
        </div>
        
        <h5><i class="fa-solid fa-people-group"></i> Parish Profile</h5>
        <p>The parish has 11 substations within a 15-20 km radius, comprising approximately 450 families and 1,400 parishioners. Most are landless agricultural laborers working hard for daily survival.</p>
        
        <h5><i class="fa-solid fa-arrow-trend-up"></i> Cow Program & Milk Society</h5>
        <p>The St. Paul of the Cross Milk Society (established 2002-2003) provides interest-free loans of ₹5,000-10,000 for milking cows. This sustainable program helps families become self-sufficient.</p>
        
        <div class="highlight-box">
            <i class="fa-solid fa-house-chimney"></i> <strong>Housing Initiative:</strong> The C.WW Group (USA) and Kolping India (Germany) have funded house construction for poor families.
        </div>
        
        <h5><i class="fa-solid fa-hand-holding-dollar"></i> Self-Help Groups</h5>
        <ul>
            <li>5 Farmers' Sangams</li>
            <li>5 Women's Sangams</li>
            <li>1 Dhobi Sangam</li>
            <li>1 Cooperative Sangam</li>
        </ul>
        
        <h5><i class="fa-solid fa-list"></i> Parish Organizations</h5>
        <ul>
            <li>Altar Boys Association</li>
            <li>St. Gabriel's Youth Group</li>
            <li>Kolping Society</li>
            <li>Legion of Mary</li>
            <li>St. Vincent de Paul Society</li>
        </ul>
    `,

    'jeevadhama': `
        <div class="modal-intro-icon">
            <i class="fa-solid fa-scroll"></i>
            <p><strong>Jeevadhama Theologate</strong> — The study house for theology students of our Vice Province, providing an excellent atmosphere for study, prayer, and community life.</p>
        </div>
        
        <h5><i class="fa-solid fa-users"></i> Community Life</h5>
        <p>All members come together for morning and evening prayers, the Eucharist, and all meals. This is when we share about ministries, studies, struggles, and light moments. Sports and recreation are essential for building a healthy community.</p>
        
        <h5><i class="fa-solid fa-graduation-cap"></i> Studies</h5>
        <p>Students study at Kristu Jyoti College (Salesians of Don Bosco) with classes five days a week. Afternoons include study time and garden work. Professors have a very good opinion of our students' performance.</p>
        
        <h5><i class="fa-solid fa-hand-holding-heart"></i> Apostolic Activities</h5>
        <p>On Sundays, brothers teach Catechism and animate liturgy in different parishes. They also visit the sick, elderly, street children, homes for the aged, and children's homes run by Missionaries of Charity Sisters.</p>
        
        <div class="highlight-box">
            <i class="fa-solid fa-plane"></i> <strong>Exposure Programmes:</strong> One-month summer placements in parishes, villages, centers for ex-prisoners, HIV/AIDS patients, and homes for the aged.
        </div>
        
        <em>"Jeevadhama provides a rich environment for theological studies, spiritual growth, and fraternal community life."</em>
    `,

    'jyothir-bhavan': `
        <div class="modal-intro-icon">
            <i class="fa-solid fa-spa"></i>
            <p><strong>Jyothir Bhavan</strong> — The St. Paul of the Cross Retreat Centre, residence of the St. Thomas Vice-Provincialate, established May 1, 2013.</p>
        </div>
        
        <h5><i class="fa-solid fa-user-priest"></i> Community Members</h5>
        <ul>
            <li><strong>Very Rev. Fr. Maria Edwin Jenish, C.P.</strong> — Vice-Provincial</li>
            <li><strong>Bro. Jerson Cusher, C.P.</strong> — Superior</li>
            <li><strong>Fr. Einstein, C.P.</strong> — Retreat Director</li>
            <li><strong>Fr. Stanislaus Juan Louis, C.P.</strong> — Administrator</li>
        </ul>
        
        <h5><i class="fa-solid fa-building"></i> Retreat House Profile</h5>
        <p>Jyothir Bhavan has 38 self-contained rooms accommodating close to 70 people. It is ideally situated away from city hustle, amidst peaceful and lush green surroundings.</p>
        
        <h5><i class="fa-solid fa-heart"></i> Passionist Retreat Tradition</h5>
        <p>Passionists worldwide are recognized for retreat houses marked by prayer, solitude, hospitality, and warmth. Jyothir Bhavan has benefited thousands through retreats, seminars, and workshops.</p>
        
        <h5><i class="fa-solid fa-list-check"></i> Facilities Available</h5>
        <ul>
            <li>32 individual self-contained rooms with hot water</li>
            <li>Conference hall and yoga hall</li>
            <li>Chapel for personal and community worship</li>
            <li>Open terraces for sunrise/sunset meditations</li>
            <li>Ample space for walks and quiet moments</li>
            <li>Dining and sports facilities</li>
        </ul>
        
        <em>"Jyothir Bhavan stands as a beacon of spiritual renewal, offering a sacred space for prayer, reflection, and encountering God."</em>
    `
};

function openCommunityModal(key) {
    const data = dataWarehouse[key];
    if (!data) {
        console.warn('No data found for key:', key);
        return;
    }

    const titleMapping = {
        'jxp-seminary': 'Ashram JXP Seminary',
        'velankanny-church': 'Our Lady of Velankanny Church',
        'gemma-novitiate': 'St. Gemma Novitiate',
        'gemma-school': 'St. Gemma School',
        'randham-parish': 'Randham Parish',
        'jeevadhama': 'Jeevadhama Theologate',
        'jyothir-bhavan': 'Jyothir Bhavan Retreat Centre'
    };

    document.getElementById('modalTitle').innerText = titleMapping[key] || 'Community Profile';
    document.getElementById('modalBody').innerHTML = data;
    document.getElementById('communityModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeCommunityModal(e) {
    if (e.target.classList.contains('vp-modal')) {
        forceCloseModal();
    }
}

function forceCloseModal() {
    document.getElementById('communityModal').classList.remove('active');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === "Escape") {
        forceCloseModal();
    }
});
</script>