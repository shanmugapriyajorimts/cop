<?php
/**
 * Template Name: Saints & Beatified Page
 * Description: Complete page with all 23 Passionist saints, blesseds, venerables, and martyrs.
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
       ROOT VARIABLES
       ============================================================ */
:root {
    --vp-brown-deep: #2c1810;
    --vp-brown-medium: #4a2c1e;
    --vp-gold: #c9a45c;
    --vp-gold-light: #e8d5a8;
    /* --vp-gold-gradient: linear-gradient(135deg, #c9a45c 0%, #e8d5a8 50%, #c9a45c 100%); */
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

.saints-body-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
    overflow-x: hidden;
}

.saints-body-wrapper h1,
.saints-body-wrapper h2,
.saints-body-wrapper h3,
.saints-body-wrapper h4,
.saints-body-wrapper h5 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
       TITLE BANNER – inherits global .title-banner from app.css
       (background image, height, grid alignment)
       ============================================================ */
/* Trajan Pro override – title banner heading */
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
    margin-bottom: 14px;
    max-width: 100%;
    flex-wrap: nowrap;
}

.section-header .eyebrow .line {
    width: 90px;
    height: 1px;
    background:  #c9a84c;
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

.section-header .eyebrow .eyebrow-text {
    color: #c9a84c;
    white-space: nowrap;
}

.section-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: 44px;
    color: #2c1810;
    font-weight: 700;
    margin-bottom: 8px;
    letter-spacing: -0.5px;
    line-height: 1.25;
}

.section-header h3 {
    font-family: 'Poppins', sans-serif;
    font-size: 16px;
    color: #6b6b6b;
    font-weight: 500;
    margin-bottom: 12px;
}

.section-header .sub {
    font-size: 16px;
    color: var(--vp-gray-text);
    font-weight: 400;
    max-width: 700px;
    margin: 0 auto 16px;
    line-height: 1.7;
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
       INTRODUCTION
       ============================================================ */
.saints-intro {
    padding: 40px 0 20px;
    background: var(--vp-white);
}

.intro-content {
    max-width: 850px;
    margin: 0 auto;
}

.intro-content p {
    font-size: 17px;
    line-height: 1.9;
    color: var(--vp-gray-text);
    margin-bottom: 16px;
    text-align: center;
}

/* ============================================================
       CANONISED SAINTS GRID
       ============================================================ */
.canonised-section {
    background: var(--vp-cream-bg);
    padding: 60px 0 80px;
}

.saint-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
    margin-top: 20px;
}

.saint-card {
    flex: 0 0 calc(25% - 30px);
    max-width: calc(25% - 30px);
    background: var(--vp-white);
    border-radius: 16px;
    padding: 24px 20px 20px;
    box-shadow: var(--shadow-soft);
    border: 1px solid rgba(201, 164, 92, 0.08);
    transition: var(--transition-smooth);
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.saint-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-hover);
}

.saint-card .saint-image {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--vp-gold);
    box-shadow: 0 8px 20px rgba(201, 164, 92, 0.2);
    background: #e2d3ca;
    margin-bottom: 16px;
}

.saint-card .saint-image-placeholder {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    background: #dccfc6;
    display: none;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: #7b6254;
    border: 4px dashed var(--vp-gold);
    margin-bottom: 16px;
}

.saint-card .saint-name {
    font-size: 14px;
    font-weight: 600;
    color: var(--vp-brown-deep);
    margin-bottom: 4px;
}

.saint-card .saint-title {
    font-size: 14px;
    color: var(--vp-gold);
    font-weight: 500;
    margin-bottom: 8px;
}

.saint-card .saint-role {
    font-size: 0.85rem;
    color: var(--vp-gray-text);
    background: rgba(201, 164, 92, 0.08);
    padding: 4px 14px;
    border-radius: 30px;
    display: inline-block;
    margin-bottom: 10px;
}

.saint-card .saint-bio {
    font-size: 14PX;
    color: var(--vp-gray-text);
    line-height: 1.6;
    margin-top: 6px;
    text-align: justify;
}

.saint-card .badge-st {
  align-items: center;
  appearance: none;
  background-color: #B88626;
  border-radius: 4px;
  border-width: 0;
  box-shadow: rgba(45, 35, 66, 0.4) 0 2px 4px,rgba(45, 35, 66, 0.3) 0 7px 13px -3px,#986F1E 0 -3px 0 inset;
  box-sizing: border-box;
  color: #FFFFFF;
  cursor: pointer;
  display: inline-flex;
  font-family: "JetBrains Mono",monospace;
  height: 48px;
  justify-content: center;
  line-height: 1;
  list-style: none;
  overflow: hidden;
  padding-left: 16px;
  padding-right: 16px;
  position: relative;
  text-align: left;
  text-decoration: none;
  transition: box-shadow .15s,transform .15s;
  user-select: none;
  -webkit-user-select: none;
  touch-action: manipulation;
  white-space: nowrap;
  will-change: box-shadow,transform;
  font-size: 18px;
  margin-top: auto;
}

.saint-card .badge-st:focus {
  box-shadow: #986F1E 0 0 0 1.5px inset, rgba(45, 35, 66, 0.4) 0 2px 4px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #986F1E 0 -3px 0 inset;
}

.saint-card .badge-st:hover {
  box-shadow: rgba(45, 35, 66, 0.4) 0 4px 8px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #986F1E 0 -3px 0 inset;
  transform: translateY(-2px);
}

.saint-card .badge-st:active {
  box-shadow: #986F1E 0 3px 7px inset;
  transform: translateY(2px);
}

/* ============================================================
       BEATIFIED SECTION
       ============================================================ */
.beatified-section {
    background: var(--vp-white);
    padding: 60px 0 80px;
}

.beatified-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 24px;
    max-width: 1000px;
    margin: 0 auto;
}

.beatified-item {
    flex: 0 0 calc(50% - 24px);
    max-width: calc(50% - 24px);
    background: var(--vp-cream-bg);
    border-radius: 16px;
    padding: 20px 24px;
    border-left: 6px solid var(--vp-gold);
    transition: var(--transition-smooth);
    display: grid;
    grid-template-columns: 1fr auto;
    grid-template-rows: auto auto;
    align-items: start;
    row-gap: 6px;
    column-gap: 12px;
    box-shadow: var(--shadow-soft);
}

.beatified-item:hover {
    background: #f0ebe3;
    transform: translateX(6px);
    box-shadow: var(--shadow-hover);
}

.beatified-item .b-name {
    grid-column: 1 / 2;
    grid-row: 1;
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--vp-brown-deep);
    line-height: 1.35;
}

.beatified-item .b-badge {
    grid-column: 2 / 3;
    grid-row: 1;
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--vp-gold);
    background: rgba(201, 164, 92, 0.14);
    padding: 4px 14px;
    border-radius: 30px;
    letter-spacing: 0.5px;
    white-space: nowrap;
    justify-self: end;
    align-self: start;
}

.beatified-item .b-title {
    grid-column: 1 / -1;
    grid-row: 2;
    font-size: 0.95rem;
    color: var(--vp-gray-text);
    font-weight: 400;
    line-height: 1.5;
    margin-top: 2px;
}

/* ============================================================
       LAST SECTION – HORIZONTAL CARDS WITH IMAGES + MODAL
       ============================================================ */
.saints-list-section {
    background: var(--vp-cream-bg);
    padding: 60px 0 100px;
}

.cards-grid {
    display: flex;
    flex-direction: column;
    gap: 24px;
    max-width: 1100px;
    margin: 0 auto;
}

/* ---- horizontal card ---- */
.s-card-h {
    display: flex;
    background: var(--vp-white);
    border-radius: 18px;
    box-shadow: var(--shadow-soft);
    border: 1px solid rgba(201, 164, 92, 0.10);
    overflow: hidden;
    transition: var(--transition-smooth);
    min-height: 202px;
}

.s-card-h:hover {
    box-shadow: var(--shadow-hover);
    transform: translateY(-3px);
}

/* left: image */
.s-card-image {
    flex: 0 0 170px;
    min-height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, #f0ebe3, #e5ddd3);
    padding: 0px;
}

.s-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: var(--transition-smooth);
}

.s-card-h:hover .s-card-image img {
    transform: scale(1.03);
    border-color: var(--vp-gold-light);
}

.s-card-image .img-circle {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    border: 4px solid var(--vp-gold);
    background: var(--vp-white);
    display: none;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 24px rgba(134, 102, 38, 0.18);
    font-family: 'Playfair Display', serif;
    font-weight: 700;
    font-size: 3.2rem;
    color: var(--vp-brown-deep);
    transition: var(--transition-smooth);
}

.s-card-image .img-circle .cross-icon {
    font-size: 1.2rem;
    color: var(--vp-gold);
    margin-bottom: 2px;
    line-height: 1;
}

.s-card-image .img-circle .initials {
    line-height: 1;
    margin-top: -4px;
}

/* right: content */
.s-card-content {
    flex: 1;
    padding: 20px 24px 18px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.s-card-content .sc-top {
    display: flex;
    flex-wrap: wrap;
    align-items: baseline;
    gap: 10px 16px;
    margin-bottom: 4px;
}

.s-card-content .sc-name {
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--vp-brown-deep);
    font-family: 'Playfair Display', serif;
    line-height: 1.3;
}

.s-card-content .sc-role {
    font-size: 0.9rem;
    color: var(--vp-gray-text);
    font-weight: 400;
    margin-bottom: 2px;
}

.s-card-content .sc-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    font-size: 0.78rem;
    color: var(--vp-gray-text);
    margin: 6px 0 8px;
}

.s-card-content .sc-meta span i {
    color: var(--vp-gold);
    margin-right: 4px;
    width: 14px;
}

.s-card-content .sc-preview {
    font-size: 0.88rem;
    color: var(--vp-gray-text);
    line-height: 1.7;
    margin-bottom: 8px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    max-height: 4.8em;
}

.s-card-content .sc-footer {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 16px;
    margin-top: 2px;
}

.sc-readmore {
    font-size: 0.82rem;
    font-weight: 600;
    color: var(--vp-gold);
    background: none;
    border: none;
    cursor: pointer;
    font-family: 'Poppins', sans-serif;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: color 0.2s;
    padding: 0;
}

.sc-readmore:hover {
    color: var(--vp-brown-deep);
}

.sc-readmore i {
    font-size: 0.7rem;
    transition: transform 0.2s;
}

.sc-readmore:hover i {
    transform: translateX(4px);
}

/* ============================================================
       MODAL (with image)
       ============================================================ */
.saint-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.55);
    backdrop-filter: blur(6px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    padding: 30px 20px;
    animation: modalFadeIn 0.3s ease;
}

.saint-modal-overlay.active {
    display: flex;
}

@keyframes modalFadeIn {
    from {
        opacity: 0;
        transform: scale(0.96);
    }

    to {
        opacity: 1;
        transform: scale(1);
    }
}

.saint-modal-box {
    background: var(--vp-white);
    border-radius: 24px;
    max-width: 760px;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    padding: 40px 44px 36px;
    box-shadow: 0 40px 100px rgba(0, 0, 0, 0.25);
    position: relative;
    animation: modalSlideUp 0.35s ease;
}

@keyframes modalSlideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.saint-modal-box .modal-close {
    position: sticky;
    top: 0;
    float: right;
    background: none;
    border: none;
    font-size: 2rem;
    line-height: 1;
    color: var(--vp-gray-text);
    cursor: pointer;
    transition: color 0.2s;
    padding: 0 0 0 12px;
    z-index: 2;
}

.saint-modal-box .modal-close:hover {
    color: var(--vp-brown-deep);
}

.saint-modal-box .modal-head {
    margin-bottom: 20px;
    padding-right: 40px;
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    gap: 20px;
}

.saint-modal-box .modal-head .modal-img-wrap {
    flex: 0 0 120px;
}

.saint-modal-box .modal-head .modal-img-wrap img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--vp-gold);
    box-shadow: 0 8px 24px rgba(201, 164, 92, 0.25);
    background: #e5ddd3;
}

.saint-modal-box .modal-head .modal-text-wrap {
    flex: 1;
    min-width: 200px;
}

.saint-modal-box .modal-head h3 {
    font-size: 1.8rem;
    font-weight: 800;
    color: var(--vp-brown-deep);
    font-family: 'Playfair Display', serif;
    line-height: 1.3;
    margin-bottom: 2px;
}

.saint-modal-box .modal-head .modal-role {
    font-size: 1rem;
    color: var(--vp-gold);
    font-weight: 500;
    margin-top: 2px;
}

.saint-modal-box .modal-head .modal-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    font-size: 0.85rem;
    color: var(--vp-gray-text);
    margin-top: 8px;
}

.saint-modal-box .modal-head .modal-meta span i {
    color: var(--vp-gold);
    margin-right: 5px;
    width: 16px;
}

.saint-modal-box .modal-head .modal-badge-lg {
    display: inline-block;
    font-size: 0.7rem;
    font-weight: 700;
    padding: 5px 18px;
    border-radius: 30px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-top: 6px;
}

.modal-badge-saint {
    background: var(--vp-gold-gradient);
    color: #fff;
}

.modal-badge-blessed {
    background: #e8f0fb;
    color: #2a5ab8;
}

.modal-badge-venerable {
    background: #fef3dc;
    color: #a0620a;
}

.modal-badge-servant {
    background: #ede8fb;
    color: #5a2db8;
}

.modal-badge-martyr {
    background: #fce8e8;
    color: #b82d2d;
}

.saint-modal-box .modal-body-text {
    font-size: 0.95rem;
    line-height: 1.9;
    color: var(--vp-dark-text);
    border-top: 1px solid rgba(201, 164, 92, 0.15);
    padding-top: 20px;
    clear: both;
}

.saint-modal-box .modal-body-text p {
    margin-bottom: 14px;
}

.saint-modal-box .modal-body-text p:last-child {
    margin-bottom: 0;
}

/* ============================================================
       RESPONSIVE
       ============================================================ */
@media (max-width: 1200px) {
    .saint-card {
        flex: 0 0 calc(33.333% - 20px);
        max-width: calc(33.333% - 20px);
    }
}

@media (max-width: 991px) {
    .title-banner h1 {
        font-size: 32px;
    }

    .section-header h2 {
        font-size: 32px;
    }

    .section-header h3 {
        font-size: 15px;
    }

    .saint-grid {
        gap: 20px;
    }

    .saint-card {
        flex: 0 0 calc(50% - 20px);
        max-width: calc(50% - 20px);
    }

    .beatified-grid {
        gap: 16px;
    }

    .beatified-item {
        flex: 0 0 100%;
        max-width: 100%;
    }

    .s-card-image {
        flex: 0 0 150px;
    }

    .s-card-image img {
        width: 110px;
        height: 110px;
    }

    .saint-modal-box {
        padding: 30px 28px 28px;
    }
}

@media (max-width: 768px) {
    .saints-intro {
        padding: 45px 0 20px;
    }

    .canonised-section,
    .beatified-section {
        padding: 40px 0 50px;
    }

    .saints-list-section {
        padding: 40px 0 60px;
    }

    .section-header {
        margin-bottom: 32px;
    }

    .section-header .eyebrow {
        font-size: 11px;
        letter-spacing: 2px;
        gap: 8px;
    }

    .section-header .eyebrow .line {
        width: 25px;
    }

    .section-header .eyebrow .cross {
        font-size: 13px;
    }

    .section-header h2 {
        font-size: 26px;
    }

    .section-header h3 {
        font-size: 14px;
    }

    .intro-content p {
        font-size: 15px;
        line-height: 1.75;
    }

    .beatified-item {
        padding: 16px 18px;
        row-gap: 4px;
    }

    .beatified-item .b-name {
        font-size: 1.05rem;
    }

    .beatified-item .b-title {
        font-size: 0.88rem;
    }

    .beatified-item .b-badge {
        font-size: 0.68rem;
        padding: 3px 12px;
    }

    .s-card-h {
        flex-direction: column;
        min-height: auto;
        border-radius: 16px;
    }

    .s-card-image {
        flex: 0 0 auto;
        padding: 24px 20px 12px;
        background: linear-gradient(180deg, #f5efe6, #ffffff);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .s-card-image img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        border: 3px solid var(--vp-gold);
        object-fit: cover;
        box-shadow: 0 6px 16px rgba(44, 24, 16, 0.12);
    }

    .s-card-content {
        padding: 14px 20px 20px;
        text-align: center;
    }

    .s-card-content .sc-top {
        justify-content: center;
    }

    .s-card-content .sc-meta {
        justify-content: center;
    }

    .s-card-content .sc-preview {
        text-align: center;
        margin-bottom: 12px;
    }

    .s-card-content .sc-footer {
        justify-content: center;
    }

    .saint-modal-overlay {
        padding: 16px 12px;
    }

    .saint-modal-box {
        padding: 24px 18px 24px;
        border-radius: 20px;
        max-height: 88vh;
    }

    .saint-modal-box .modal-close {
        position: absolute;
        top: 12px;
        right: 14px;
        float: none;
        font-size: 1.8rem;
    }

    .saint-modal-box .modal-head {
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding-right: 0;
        margin-top: 8px;
    }

    .saint-modal-box .modal-head .modal-img-wrap {
        flex: 0 0 auto;
    }

    .saint-modal-box .modal-head .modal-text-wrap {
        text-align: center;
        min-width: unset;
    }

    .saint-modal-box .modal-head .modal-meta {
        justify-content: center;
    }

    .saint-modal-box .modal-head h3 {
        font-size: 1.35rem;
    }

    .saint-modal-box .modal-body-text {
        font-size: 0.9rem;
        line-height: 1.8;
        padding-top: 16px;
    }
}

@media (max-width: 575px) {
    .section-header .eyebrow .line {
        width: 15px;
    }

    .section-header h2 {
        font-size: 22px;
    }

    .saint-grid {
        gap: 16px;
    }

    .saint-card {
        flex: 0 0 100%;
        max-width: 100%;
        padding: 20px 16px;
    }

    .saint-card .saint-image {
        width: 110px;
        height: 110px;
    }

    .s-card-image img {
        width: 90px;
        height: 90px;
    }

    .s-card-content {
        padding: 12px 16px 16px;
    }

    .s-card-content .sc-name {
        font-size: 1.05rem;
    }

    .s-card-content .sc-preview {
        font-size: 0.84rem;
        -webkit-line-clamp: 3;
        max-height: 4.5em;
    }

    .saint-modal-box .modal-head .modal-img-wrap img {
        width: 85px;
        height: 85px;
    }

    .saint-modal-box {
        padding: 20px 14px 20px;
    }

    .saint-modal-box .modal-head h3 {
        font-size: 1.2rem;
    }
}
</style>


<!-- ============================================================
   TITLE BANNER
   ============================================================ -->
<section class="title-banner" data-aos="fade-down">
    <div class="container-fluid">
        <h1>Saints &amp; <span class="gold-text">Beatified</span></h1>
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

<div class="saints-body-wrapper">

    <!-- ============================================================
    INTRODUCTION
    ============================================================ -->
    <section class="saints-intro">
        <div class="container">
            <div class="intro-content">
                <div class="section-header" data-aos="fade-up">
                    <div class="eyebrow">
                        <span class="line"></span>
                        <span class="cross">†</span>
                        <span class="eyebrow-text">Our Legacy</span>
                        <span class="cross">†</span>
                        <span class="line"></span>
                    </div>
                    <h2>Witnesses to the Passion</h2>
                    <h3>The Twenty-Six Catholic Martyrs of Daimiel</h3>
                    <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
                </div>

                <p data-aos="fade-up" data-aos-delay="100">The Passionist Congregation rejoices in the many wonderful women and men who have lived their lives
                    as Passionists. Several of these have been officially recognised by the Church for their saintly
                    lives, while others are being considered for such recognition.</p>
                <p data-aos="fade-up" data-aos-delay="200">Many others lived faith-filled and inspiring lives but will never receive official recognition. There
                    are seven Passionist Saints, nine Blesseds, and seventeen Venerables. Three of the saints were
                    young—Gabriel Possenti, Gemma Galgani, and Maria Goretti—although only Gabriel was a professed
                    Passionist.</p>
                <p data-aos="fade-up" data-aos-delay="300">During the Spanish Civil War in 1936, sixteen students between the ages of eighteen and twenty-one,
                    four brothers, and seven priests from the Passionist community in Daimiel were murdered by
                    anti-clerical forces.</p>
            </div>
        </div>
    </section>

    <!-- ============================================================
    CANONISED SAINTS
    ============================================================ -->
    <section class="canonised-section">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    <span class="eyebrow-text">Canonised</span>
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Our Passionist Saints</h2>
                <div class="divider">
                    <span class="bar"></span><span class="dot"></span><span class="bar"></span>
                </div>
            </div>

            <div class="saint-grid">

                <!-- St. Paul of the Cross -->
                <div class="saint-card" data-aos="fade-up">
                    <img class="saint-image" src="../../assets/images/about_us/Paul.png" alt="St. Paul of the Cross"
                        onerror="this.style.display='none';this.parentElement.querySelector('.saint-image-placeholder').style.display='flex';" />
                    <div class="saint-image-placeholder"><i class="fas fa-user-circle"></i></div>
                    <div class="saint-name">St. Paul of the Cross</div>
                    <div class="saint-title">Founder of the Congregation</div>
                    <div class="saint-role">Priest &amp; Mystic</div>
                    <div class="saint-bio">Paul Francis Danei (1694–1775) founded the Passionists in 1720. He taught
                        that meditation on the Passion is the surest path to holiness.</div>
                    <!-- <span class="badge-st">Canonised</span> -->
                </div>

                <!-- St. Vincent Strambi -->
                <div class="saint-card" data-aos="fade-up" data-aos-delay="100">
                    <img class="saint-image" src="../../assets/images/about_us/Vincent.png" alt="St. Vincent Strambi"
                        onerror="this.style.display='none';this.parentElement.querySelector('.saint-image-placeholder').style.display='flex';" />
                    <div class="saint-image-placeholder"><i class="fas fa-user-circle"></i></div>
                    <div class="saint-name">St. Vincent Strambi</div>
                    <div class="saint-title">Proto-bishop</div>
                    <div class="saint-role">Bishop of Macerata</div>
                    <div class="saint-bio">Vincent (1745–1824) was a companion of St. Paul of the Cross and the first
                        biographer. He defended Church freedom during political upheaval.</div>
                    <!-- <span class="badge-st">Canonised</span> -->
                </div>

                <!-- St. Gabriel -->
                <div class="saint-card" data-aos="fade-up" data-aos-delay="200">
                    <img class="saint-image" src="../../assets/images/about_us/Gabriel.jpg"
                        alt="St. Gabriel of Our Lady of Sorrows"
                        onerror="this.style.display='none';this.parentElement.querySelector('.saint-image-placeholder').style.display='flex';" />
                    <div class="saint-image-placeholder"><i class="fas fa-user-circle"></i></div>
                    <div class="saint-name">St. Gabriel of Our Lady of Sorrows</div>
                    <div class="saint-title">Student</div>
                    <div class="saint-role">Patron of Youth</div>
                    <div class="saint-bio">Francis Possenti (1838–1862) joined the Passionists at 19. He died of
                        tuberculosis while a student, canonised in 1920.</div>
                    <!-- <span class="badge-st">Canonised</span> -->
                </div>

                <!-- St. Gemma Galgani -->
                <div class="saint-card" data-aos="fade-up" data-aos-delay="300">
                    <img class="saint-image" src="../../assets/images/about_us/Gemma.jpg" alt="St. Gemma Galgani"
                        onerror="this.style.display='none';this.parentElement.querySelector('.saint-image-placeholder').style.display='flex';" />
                    <div class="saint-image-placeholder"><i class="fas fa-user-circle"></i></div>
                    <div class="saint-name">St. Gemma Galgani</div>
                    <div class="saint-title">Lay Passionist</div>
                    <div class="saint-role">Mystic &amp; Stigmatic</div>
                    <div class="saint-bio">Gemma (1878–1903) bore the stigmata and lived the Passionist spirit. Though
                        not a nun, she professed private vows and was canonised in 1940.</div>
                    <!-- <span class="badge-st">Canonised</span> -->
                </div>

                <!-- St. Innocencio -->
                <div class="saint-card" data-aos="fade-up" data-aos-delay="400">
                    <img class="saint-image" src="../../assets/images/about_us/Innocencio.jpg"
                        alt="St. Innocencio of Mary Immaculate"
                        onerror="this.style.display='none';this.parentElement.querySelector('.saint-image-placeholder').style.display='flex';" />
                    <div class="saint-image-placeholder"><i class="fas fa-user-circle"></i></div>
                    <div class="saint-name">St. Innocencio of Mary Immaculate</div>
                    <div class="saint-title">Martyr of the Spanish Civil War</div>
                    <div class="saint-role">Priest</div>
                    <div class="saint-bio">Emmanuel Canoura (1887–1934) was the first Passionist martyr before the
                        Spanish Civil War. He was executed with De La Salle Brothers.</div>
                    <!-- <span class="badge-st">Canonised</span> -->
                </div>

                <!-- St. Charles of Mount Argus -->
                <div class="saint-card" data-aos="fade-up" data-aos-delay="500">
                    <img class="saint-image" src="../../assets/images/about_us/Charles.png"
                        alt="St. Charles of Mount Argus"
                        onerror="this.style.display='none';this.parentElement.querySelector('.saint-image-placeholder').style.display='flex';" />
                    <div class="saint-image-placeholder"><i class="fas fa-user-circle"></i></div>
                    <div class="saint-name">St. Charles of Mount Argus</div>
                    <div class="saint-title">Dutchman, worked &amp; died in Dublin</div>
                    <div class="saint-role">Priest &amp; Missionary</div>
                    <div class="saint-bio">Charles Houben (1821–1893) ministered in Ireland for 30 years. Crowds sought
                        his counsel and blessing; he was canonised in 2007.</div>
                    <!-- <span class="badge-st">Canonised</span> -->
                </div>

                <!-- St. Maria Goretti -->
                <div class="saint-card" data-aos="fade-up" data-aos-delay="600">
                    <img class="saint-image" src="../../assets/images/about_us/Maria.jpg" alt="St. Maria Goretti"
                        onerror="this.style.display='none';this.parentElement.querySelector('.saint-image-placeholder').style.display='flex';" />
                    <div class="saint-image-placeholder"><i class="fas fa-user-circle"></i></div>
                    <div class="saint-name">St. Maria Goretti</div>
                    <div class="saint-title">Passionist spiritual directors</div>
                    <div class="saint-role">Martyr</div>
                    <div class="saint-bio">Maria (1890–1902) was a young martyr who forgave her attacker. Though not a
                        Passionist, her cause was supported by the Congregation.</div>
                    <!-- <span class="badge-st">Canonised</span> -->
                </div>

            </div>
        </div>
    </section>

    <!-- ============================================================
    BEATIFIED SECTION
    ============================================================ -->
    <section class="beatified-section">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    <span class="eyebrow-text">Beatified</span>
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Beatified Members of the Congregation</h2>
                <div class="divider">
                    <span class="bar"></span><span class="dot"></span><span class="bar"></span>
                </div>
            </div>

            <div class="beatified-grid">

                <div class="beatified-item" data-aos="fade-up" data-aos-delay="0">
                    <span class="b-name">Bl. Eugene Bossilkov</span>
                    <span class="b-title">Bulgarian Bishop &amp; Martyr</span>
                    <span class="b-badge">Beatified</span>
                </div>

                <div class="beatified-item" data-aos="fade-up" data-aos-delay="100">
                    <span class="b-name">Bl. Lorenzo Maria of Saint Francis Xavier</span>
                    <span class="b-title">Missionary</span>
                    <span class="b-badge">Beatified</span>
                </div>

                <div class="beatified-item" data-aos="fade-up" data-aos-delay="200">
                    <span class="b-name">Bl. Isidore of Saint Joseph</span>
                    <span class="b-title">Lay Brother</span>
                    <span class="b-badge">Beatified</span>
                </div>

                <div class="beatified-item" data-aos="fade-up" data-aos-delay="300">
                    <span class="b-name">Bl. Dominic Barberi</span>
                    <span class="b-title">Received John Henry Newman into the Catholic faith</span>
                    <span class="b-badge">Beatified</span>
                </div>

                <div class="beatified-item" data-aos="fade-up" data-aos-delay="400">
                    <span class="b-name">Bl. Bernard Mary of Jesus</span>
                    <span class="b-title">Co-founder of the Congregation</span>
                    <span class="b-badge">Beatified</span>
                </div>

                <div class="beatified-item" data-aos="fade-up" data-aos-delay="500">
                    <span class="b-name">Bl. Grimoaldo of the Purification</span>
                    <span class="b-title">Student</span>
                    <span class="b-badge">Beatified</span>
                </div>

                <div class="beatified-item" data-aos="fade-up" data-aos-delay="600">
                    <span class="b-name">Bl. Pius of Saint Aloysius</span>
                    <span class="b-title">Student</span>
                    <span class="b-badge">Beatified</span>
                </div>

                <div class="beatified-item" data-aos="fade-up" data-aos-delay="700">
                    <span class="b-name">Bl. Nicephorus Tejerina &amp; the Martyrs of Daimiel</span>
                    <span class="b-title">26 Passionist martyrs of the Spanish Civil War (1936)</span>
                    <span class="b-badge">Beatified</span>
                </div>

            </div>
        </div>
    </section>

    <!-- ============================================================
    LAST SECTION – HORIZONTAL CARDS WITH IMAGES + MODAL WITH IMAGE
    ============================================================ -->
    <section class="saints-list-section">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    <span class="eyebrow-text">Canonised &amp; Beatified</span>
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Distinguished Members of the Passionist Family</h2>
                <p class="sub">Saints, Blesseds, Venerables, and Martyrs who inspire our congregation.</p>
                <div class="divider">
                    <span class="bar"></span><span class="dot"></span><span class="bar"></span>
                </div>
            </div>

            <div class="cards-grid" id="cardsGrid" data-aos="fade-up"></div>
        </div>
    </section>

</div><!-- end .saints-body-wrapper -->


<!-- ============================================================
   MODAL (with image)
   ============================================================ -->
<div class="saint-modal-overlay" id="saintModal">
    <div class="saint-modal-box">
        <button class="modal-close" id="modalClose" aria-label="Close modal">&times;</button>
        <div class="modal-head">
            <div class="modal-img-wrap">
                <img id="modalImage" src="" alt="Saint image" onerror="this.style.display='none';">
            </div>
            <div class="modal-text-wrap">
                <h3 id="modalName"></h3>
                <div class="modal-role" id="modalRole"></div>
                <div class="modal-meta">
                    <span id="modalFeast"><i class="fa-regular fa-calendar"></i></span>
                    <span id="modalYears"><i class="fa-regular fa-clock"></i></span>
                </div>
                <span class="modal-badge-lg" id="modalBadge"></span>
            </div>
        </div>
        <div class="modal-body-text" id="modalBody"></div>
    </div>
</div>


<!-- ============================================================
   JAVASCRIPT – horizontal cards + modal with image
   ============================================================ -->
<script>
(function() {

    var saints = [{
        num: 1,
        name: "Saint Paul of the Cross (1694–1775)",
        role: "Priest, Founder, and First Superior General",
        badge: "Saint",
        feast: "19 October",
        years: "1694–1775",
        image: "../../assets/images/about_us/saints/SaintPaul.png",
        body: "<p>Paul Francis Danei was born in Ovada on 3 January 1694. He founded the Congregation of the Passion in 1720 and later established the Passionist Nuns. Paul was in great demand as a preacher and spiritual director. He regarded the Passion of Christ as the greatest proof of God's love.</p><p>He believed that teaching people to pray was of great importance. However, he did not teach a particular method of prayer. Paul is regarded as one of the great mystics of the eighteenth century. Like Saint Teresa of Ávila, he taught that the surest and easiest path to holiness was through meditation on the Passion of Christ.</p><p>He died in Rome on 18 October 1775 and was canonised by Pope Pius IX in 1867. His feast day is celebrated on 19 October.</p>"
    }, {
        num: 2,
        name: "Saint Vincent Strambi, CP (1745–1824)",
        role: "Priest and Bishop",
        badge: "Saint",
        feast: "24 September",
        years: "1745–1824",
        image: "../../assets/images/about_us/saints/StaintVicent.png",
        body: "<p>Vincent was born in Civitavecchia in 1745. Shortly after his ordination as a diocesan priest, he joined the recently founded Passionist Congregation. He was a companion of Saint Paul of the Cross and became his first biographer.</p><p>He was highly respected as a theologian, preacher, and spiritual director who sought to deepen the Christian spirit among the people by preaching the Passion of Jesus throughout Italy. Later in life, he was appointed Bishop of Macerata and Tolentino.</p><p>During the political upheavals of his time, he fought to preserve the freedom of the Church, even at the cost of being exiled from his diocese. Pope Leo XII offered him asylum in the Papal Palace, where he served as a papal adviser until his death in 1824.</p><p>He was canonised by Pope Pius XII in 1950. His feast day is celebrated on 24 September.</p>"
    }, {
        num: 3,
        name: "Blessed Lorenzo Maria Salvi, CP (1782–1856)",
        role: "Priest",
        badge: "Blessed",
        feast: "1 October",
        years: "1782–1856",
        image: "../../assets/images/about_us/saints/BlessedLorenzo3.jpg",
        body: "<p>Lorenzo Maria Salvi was born in Rome on 30 October 1782. He made his first profession as a Passionist on 20 November 1802 at the age of twenty and was ordained to the priesthood on 29 December 1805.</p><p>He followed closely in the footsteps of the founder of the Passionists, St Paul of the Cross. His principal apostolate was that of an itinerant preacher and missionary, but he also gained a reputation as a wise and admired superior because of his ability to lead communities effectively.</p><p>Blessed Lorenzo was steadfast in promoting, in every circumstance, prayerful devotion to the Holy Childhood of Jesus, not only through his untiring work but also through his constant example and his many writings.</p><p>He was called home to heaven in 1856 in Capranica (Viterbo) and was beatified by Pope John Paul II on 1 October 1989. He is buried in the Passionist Church of St Angelo in Vetralla (Viterbo).</p>"
    }, {
        num: 4,
        name: "Blessed Dominic Barberi, CP (1792–1849)",
        role: "Priest and Missionary to England",
        badge: "Blessed",
        feast: "26 August",
        years: "1792–1849",
        image: "../../assets/images/about_us/saints/BlessedDominic.jpg",
        body: "<p>Dominic was born in Viterbo, Italy, in 1792. He entered the Passionist Congregation at the age of twenty-two. Gifted intellectually and spiritually, he became a teacher, preacher, and spiritual director. He wrote extensively on philosophy, theology, and preaching.</p><p>Dominic was especially drawn to promoting Christian unity among the English people. In 1842, he went to England, where he was instrumental in the conversion of John Henry Newman, later Cardinal Newman and leader of the Oxford Movement.</p><p>Another well-known convert was Ignatius Spencer, an ancestor of the Princess of Wales. Dominic died in Reading, England, on 27 August 1849. His feast day is celebrated on 26 August.</p>"
    }, {
        num: 5,
        name: "Venerable Ignatius Spencer, CP (1799–1864)",
        role: "Anglican Convert and Missionary in England",
        badge: "Venerable",
        feast: "",
        years: "1799–1864",
        image: "../../assets/images/about_us/saints/VenerableIgnatius.jpg",
        body: "<p>Ignatius was born into a noble English family. He became an Anglican priest before being received into the Catholic Church in 1830.</p><p>While studying for the Catholic priesthood in Rome, he met Fr Dominic Barberi, CP. Later, after Fr Dominic had brought the Passionists to England, Ignatius joined the Congregation.</p><p>One of his notable accomplishments was the establishment of the \"Crusade of Prayer for the Return of England to the Catholic Faith.\" He was an ancestor of Diana Spencer, Princess of Wales.</p>"
    }, {
        num: 6,
        name: "Saint Charles Houben, CP (1821–1893)",
        role: "Priest and Missionary in Ireland",
        badge: "Saint",
        feast: "5 January",
        years: "1821–1893",
        image: "../../assets/images/about_us/saints/Faceless.jpg",
        body: "<p>Charles Houben was born in Belgium in 1821. He joined the Passionist community at Ere, Belgium, at the age of twenty-four. He arrived in Ireland in 1857, two years after his ordination to the priesthood.</p><p>For almost thirty years, he ministered to the Irish people at Mount Argus in Dublin. The monastery chronicler records that great crowds came to him for spiritual direction and the Sacrament of Reconciliation, sometimes at a rate of 300 people a day.</p><p>People from every walk of life sought his counsel, comfort, and the healing power of his blessing. He bore witness to Christ in a spirit of openness and charity toward Christians of other traditions.</p><p>He died in 1893. His feast day is celebrated on 5 January.</p>"
    }, {
        num: 7,
        name: "Venerable John de Pichard, CP (1830–1913)",
        role: "Priest and Missionary in Palestine",
        badge: "Venerable",
        feast: "",
        years: "1830–1913",
        image: "../../assets/images/about_us/saints/Faceless.jpg",
        body: "<p>John Charles de Pichard was a distinguished French lawyer from Bordeaux who entered the Passionist Congregation in 1882 at the age of fifty-two. Following his vocation to religious life, he became an untiring apostle and missionary. He served faithfully until his death in Palestine at the age of eighty-three.</p>"
    }, {
        num: 8,
        name: "Blessed Bernard Silvestrelli, CP (1831–1911)",
        role: "Priest and Superior General",
        badge: "Blessed",
        feast: "9 December",
        years: "1831–1911",
        image: "../../assets/images/about_us/saints/BlessedBernard.jpg",
        body: "<p>Bernard was born in 1831 into a noble Roman family. He was distinguished for his humility as a superior and his patience as a teacher. Much of his life was devoted to the formation of young Passionists and to community leadership, yet he still found time for apostolic preaching.</p><p>He was elected Superior General five times. During his leadership, he sent the Passionists on missions to Australia and New Zealand in 1887. He died in 1911. His feast day is celebrated on 9 December.</p>"
    }, {
        num: 9,
        name: "Saint Gabriel of Our Lady of Sorrows, CP (1838–1862)",
        role: "Student",
        badge: "Saint",
        feast: "27 February",
        years: "1838–1862",
        image: "../../assets/images/about_us/saints/SaintGabriel.png",
        body: "<p>Francis Possenti was born into a well-to-do family in Assisi, Italy, on 1 March 1838. His mother was a niece of Pope Gregory XVI. He was a handsome, intelligent, and personable young man, known as \"The Dancer.\"</p><p>Resisting more attractive worldly prospects, he aspired to become a Passionist missionary. He joined the Passionists at the age of nineteen, taking the name Gabriel of Our Lady of Sorrows. He contracted tuberculosis and died while still a student in 1862.</p><p>He was canonised by Pope Benedict XV in 1920 and is the patron saint of youth and seminarians. The Basilica of St Gabriel at Isola del Gran Sasso, Italy, is a popular place of pilgrimage for young people, not unlike Taizé in France. His feast day is celebrated on 27 February.</p>"
    }, {
        num: 10,
        name: "Venerable Fidelis Kent Stone, CP (1840–1921)",
        role: "Anglican Convert and Missionary in the USA",
        badge: "Venerable",
        feast: "",
        years: "1840–1921",
        image: "../../assets/images/about_us/saints/VenerableFidelis.png",
        body: "<p>Fidelis was an Episcopalian (Anglican) priest in the United States, a husband and father, and the president of a college. In 1869, he was received into the Catholic Church, and seven years later he became a Passionist.</p><p>He was distinguished by his tireless apostolic activity and dedication to missionary work.</p>"
    }, {
        num: 11,
        name: "Venerable Giuseppe Maria Pesci, CP (1853–1929)",
        role: "Priest",
        badge: "Venerable",
        feast: "",
        years: "1853–1929",
        image: "../../assets/images/about_us/saints/VenerableGiuseppe.png",
        body: "<p>Giuseppe Maria Pesci was born on 13 September 1853 in Filettino, Frosinone, Italy, and died in Pontecorvo in 1929. He is praised in these words: \"He was outstanding for his untiring service to the Church and to the Congregation.\"</p><p>He held many offices within the Congregation and served faithfully in each of them.</p>"
    }, {
        num: 12,
        name: "Blessed Pio Campidelli, CP (1868–1889)",
        role: "Student",
        badge: "Blessed",
        feast: "3 November",
        years: "1868–1889",
        image: "../../assets/images/about_us/saints/BlessedPioCampidelli.png",
        body: "<p>Pio Campidelli was born in Trebbio, near Rimini, Italy, in 1868. He was a happy and hardworking young man when he joined the Passionists. His life in the community was marked by dedication to prayer and study. He shared his joy and happiness with everyone he met.</p><p>He contracted tuberculosis and died on 2 November 1889 at the age of twenty-one. He was declared Blessed by Pope John Paul II during the International Year of Youth in 1985.</p><p>His feast day is celebrated on 3 November.</p>"
    }, {
        num: 13,
        name: "Saint Gemma Galgani (1878–1903)",
        role: "Mystic and Lay Passionist",
        badge: "Saint",
        feast: "14 May",
        years: "1878–1903",
        image: "../../assets/images/about_us/saints/SaintGemmaGalgani.jpg",
        body: "<p>Gemma Galgani was born near Lucca, Italy, in 1878. From childhood, she was drawn to meditate on the Passion of Christ. She bore on her body the wounds of the stigmata associated with Christ's Passion.</p><p>She applied to several contemplative orders of nuns but was not accepted. In God's providence, she came to know Passionist priests and nuns. Gemma desired to join the Passionist Nuns, but her poor health prevented her from fulfilling this desire.</p><p>Although she could not become an official member of this cloistered Passionist community, she lived its spirit and professed private vows. She died in 1903 and was canonised by Pope Pius XII in 1940.</p><p>Her feast day is celebrated on 14 May.</p>"
    }, {
        num: 14,
        name: "Blessed Isidore de Loor, CP (1881–1916)",
        role: "Brother",
        badge: "Blessed",
        feast: "6 October",
        years: "1881–1916",
        image: "../../assets/images/about_us/saints/BlessedIsidoredeLoor.jpg",
        body: "<p>Isidore de Loor was born in Belgium in 1881. A farmer by occupation, he joined the Passionist community at the age of twenty-six and served as a receptionist and gardener in Courtrai.</p><p>He possessed a special Gospel wisdom that enabled him to see and serve Christ in all those who shared his short life of thirty-five years. He died in Courtrai on 6 October 1916.</p><p>He was declared Blessed by Pope John Paul II in 1984. His feast day is celebrated on 6 October.</p>"
    }, {
        num: 15,
        name: "Blessed Grimoaldo Santamaria, CP (1883–1902)",
        role: "Student",
        badge: "Blessed",
        feast: "",
        years: "1883–1902",
        image: "../../assets/images/about_us/saints/BlessedGrimoaldoSantamaria.png",
        body: "<p>Born Ferdinando Santamaria on 4 May 1883, Grimoaldo was a Basque clerical student with the Passionists. From childhood, he showed an inclination towards religious life, serving as an altar server and becoming familiar with the Passionist charism.</p><p>He entered the Passionist Congregation in 1899 after receiving his father's approval and made his profession in 1900. He then continued his studies for the priesthood but died of meningitis before realising this dream.</p><p>Grimoaldo's reputation for holiness was well known in his hometown during his lifetime and increased after his death. Devotion to him also spread in Rochester, New York, after his widowed mother and sister immigrated there.</p><p>Pope John Paul II presided at his beatification in 1995. He died on 18 November 1902.</p>"
    }, {
        num: 16,
        name: "Saint Innocent Canoura Arnau, CP (1887–1934)",
        role: "Priest and Martyr in Spain",
        badge: "Saint",
        feast: "9 October",
        years: "1887–1934",
        image: "../../assets/images/about_us/saints/SaintInnocentCanouraArnau.png",
        body: "<p>Born Emmanuel Canoura Arnau on 10 March 1887, he professed his vows as a Passionist on 27 July 1905 and was ordained to the priesthood on 20 September 1913.</p><p>Innocent was the first Passionist martyr before the outbreak of the Spanish Civil War in 1936. He was known for his pastoral zeal and love of community life.</p><p>While away from his community, ministering to a community of De La Salle Brothers through the celebration of the Eucharist and the hearing of confessions, he was taken prisoner. He and the De La Salle Brothers were executed together on 9 October 1934.</p><p>He was canonised together with the De La Salle Brothers by Pope John Paul II. His feast day is celebrated on 9 October.</p>"
    }, {
        num: 17,
        name: "Saint Maria Goretti (1890–1902)",
        role: "Martyr",
        badge: "Saint",
        feast: "6 July",
        years: "1890–1902",
        image: "../../assets/images/about_us/saints/SaintMariaGoretti.png",
        body: "<p>Although not a Passionist, her cause for sainthood was supported by the Passionists because the Congregation has pastoral responsibility for her village.</p><p>Maria was born in Corinaldo, Italy, in 1890 and was loved by all who knew her. Her mother taught her to cherish the virtue of purity, which was tested by a nineteen-year-old young man from her village.</p><p>Maria resisted his advances and was mortally wounded by him. She died the following day at the age of twelve after saying, \"I forgive him. May God forgive him. I want him to be with me in Paradise.\"</p><p>Her feast day is celebrated on 6 July.</p>"
    }, {
        num: 18,
        name: "Blessed Nicephorus Tejerina, CP (1893–1936) and the Martyrs of Daimiel",
        role: "Martyrs",
        badge: "Blessed",
        feast: "23 July",
        years: "1893–1936",
        image: "../../assets/images/about_us/saints/Faceless.jpg",
        body: "<p>At 11:30 p.m. on 24 July 1936, a group of armed men arrived at the Passionist Monastery of Santo Cristo de la Luz in Daimiel, Spain. The members of the community were gathered for prayer when the superior, Fr Nicephorus of Jesus, addressed them with words of encouragement, reminding them of Christ's agony in Gethsemane and calling them to remain faithful in the face of suffering.</p><p>Fr Nicephorus then gave the community absolution and Holy Communion. The Passionists were ordered out of the church and escorted under armed guard to the local cemetery. Fearing execution, they prepared themselves spiritually for death.</p><p>The community was subsequently dispersed into several groups. Many were captured and executed over the following days and months. Some were imprisoned, publicly humiliated, and eventually shot. Others were killed while attempting to travel to safer locations. Fr Juan Pedro of Saint Anthony and Brother Pablo Maria of Saint Joseph were discovered after several weeks in hiding and were executed while professing their faith.</p><p>Witnesses reported that the Passionists forgave their persecutors before their deaths. The martyrs were beatified by Pope John Paul II. Their feast day is celebrated on 23 July.</p>"
    }, {
        num: 19,
        name: "Father John Salah, CP (1900–1948)",
        role: "Palestinian Priest",
        badge: "Servant of God",
        feast: "",
        years: "1900–1948",
        image: "../../assets/images/about_us/saints/Faceless.jpg",
        body: "<p>John was born in Palestine in 1900. Before entering the Passionist Congregation, he worked as a teacher. He became the first Palestinian to be ordained a Passionist priest on 16 July 1944.</p><p>Together with his brother Albert, he preached missions in Arabic throughout Palestine. John was fluent in several languages.</p><p>In 1948, he was struck by a sniper's bullet near the Passionist house in Bethany. After several days of suffering, he died on 20 May 1948. Many Palestinian Catholics regarded his death as a martyrdom.</p>"
    }, {
        num: 20,
        name: "Blessed Eugene Bossilkov, CP (1900–1952)",
        role: "Bishop and Martyr",
        badge: "Blessed",
        feast: "11 November",
        years: "1900–1952",
        image: "../../assets/images/about_us/saints/BlessedEugeneBossilkov.png?v=2",
        body: "<p>Eugene was born in Belene, Bulgaria, in 1900. His baptismal name was Vincent. At the age of fourteen, he began his studies with the Passionists in Belgium and the Netherlands.</p><p>In 1920, he professed his vows as a Passionist and took the name Eugene. In addition to the traditional vows, he embraced the Passionist vow to promote devotion to the Passion of Christ. He was ordained to the priesthood in 1926.</p><p>After doctoral studies in Rome, he returned to Bulgaria, where he served as secretary to the bishop and later as pastor of the cathedral. He was admired as a gifted linguist, scholar, and pastor.</p><p>In 1947, he was appointed Bishop of Nicopolis. Under the Communist regime, he defended the rights of the Church and remained committed to the spiritual and cultural welfare of the Catholic community. Arrested and subjected to a show trial, he was sentenced to death and executed on 11 November 1952. His body was buried in an unmarked grave.</p><p>He was beatified in 1998. His feast day is celebrated on 11 November.</p>"
    }, {
        num: 21,
        name: "Venerable Bernard Kryszkiewicz, CP (1915–1945)",
        role: "Priest",
        badge: "Venerable",
        feast: "",
        years: "1915–1945",
        image: "../../assets/images/about_us/saints/VenerableBernardKryszkiewicz.png",
        body: "<p>Bernard was a Polish Passionist who did everything in his power to alleviate the suffering of his countrymen during the Second World War. He became known for helping those afflicted by hunger and poverty, generously sharing what little he possessed.</p><p>His reputation for holiness and virtue continues to inspire many people today.</p>"
    }, {
        num: 22,
        name: "Father Carl Schmitz, CP (1937–1988)",
        role: "Priest and Missionary from the USA to the Philippines",
        badge: "Servant of God",
        feast: "",
        years: "1937–1988",
        image: "../../assets/images/about_us/saints/FatherCarl.jpg",
        body: "<p>Carl grew up in Chicago, USA. After joining the Passionists, he worked in Japan before being assigned to the Philippines.</p><p>He was killed by an assassin's bullet outside his home in 1988. He was widely respected for his solidarity with the poor and his commitment to social justice. His killer was reportedly a former student whom he had trained in his mission work.</p>"
    }, {
        num: 23,
        name: "The Dry Martyrs of China",
        role: "Passionist Missionaries",
        badge: "Martyrs",
        feast: "",
        years: "20th Century",
        image: "../../assets/images/about_us/saints/TheDryMartyrs.jpg",
        body: "<p>A group of Passionists became known as the \"Dry Martyrs of China\" because of the severe suffering they endured under the Chinese Communist regime following their arrest. Although they survived imprisonment, the hardships they endured left lasting physical and emotional scars. Following their eventual release, they returned to the United States.</p>"
    }];

    // helper: get initial from name (used only for fallback)
    function getInitial(name) {
        var match = name.match(/(?:Saint|Blessed|Venerable|Father|St\.?)\s+([A-Z])/i);
        if (match) return match[1].toUpperCase();
        var parts = name.split(/\s+/);
        for (var i = 0; i < parts.length; i++) {
            var p = parts[i].replace(/[^a-zA-Z]/g, '');
            if (p.length > 0 && p[0] !== p[0].toLowerCase()) {
                return p[0].toUpperCase();
            }
        }
        return name.charAt(0).toUpperCase();
    }

    // helper: strip HTML for preview
    function stripHtml(html) {
        var tmp = document.createElement('div');
        tmp.innerHTML = html;
        return tmp.textContent || tmp.innerText || '';
    }

    // badge class mapping for modal
    var badgeMap = {
        'Saint': 'modal-badge-saint',
        'Blessed': 'modal-badge-blessed',
        'Venerable': 'modal-badge-venerable',
        'Servant of God': 'modal-badge-servant',
        'Martyrs': 'modal-badge-martyr'
    };

    var grid = document.getElementById('cardsGrid');
    var modalOverlay = document.getElementById('saintModal');
    var modalClose = document.getElementById('modalClose');
    var modalImage = document.getElementById('modalImage');
    var modalName = document.getElementById('modalName');
    var modalRole = document.getElementById('modalRole');
    var modalFeast = document.getElementById('modalFeast');
    var modalYears = document.getElementById('modalYears');
    var modalBadge = document.getElementById('modalBadge');
    var modalBody = document.getElementById('modalBody');

    // ---- render cards ----
    saints.forEach(function(d, index) {
        var initial = getInitial(d.name);
        var plainText = stripHtml(d.body);
        var preview = plainText.length > 180 ? plainText.slice(0, 180) + '…' : plainText;

        var card = document.createElement('div');
        card.className = 's-card-h';
        card.setAttribute('data-aos', index % 2 === 0 ? 'fade-right' : 'fade-left');
        card.setAttribute('data-aos-delay', String(Math.min(index % 3, 2) * 100));
        card.setAttribute('data-aos-duration', '800');

        // Image with fallback to initials circle
        var imgHtml = '';
        var circleDisplay = 'none';
        if (d.image) {
            imgHtml = '<img src="' + d.image + '" alt="' + d.name +
                '" onerror="this.style.display=\'none\';this.parentElement.querySelector(\'.img-circle\').style.display=\'flex\';">';
            circleDisplay = 'none';
        } else {
            circleDisplay = 'flex';
        }

        var feastHTML = d.feast ? '<span><i class="fa-regular fa-calendar"></i>' + d.feast + '</span>' : '';

        card.innerHTML =
            '<div class="s-card-image">' +
            imgHtml +
            '<div class="img-circle" style="display:' + circleDisplay + ';">' +
            '<span class="cross-icon">✝</span>' +
            '<span class="initials">' + initial + '</span>' +
            '</div>' +
            '</div>' +
            '<div class="s-card-content">' +
            '<div class="sc-top">' +
            '<span class="sc-name">' + d.name + '</span>' +
            '</div>' +
            '<div class="sc-role">' + d.role + '</div>' +
            '<div class="sc-meta">' +
            feastHTML +
            '<span><i class="fa-regular fa-clock"></i>' + d.years + '</span>' +
            '</div>' +
            '<div class="sc-preview">' + preview + '</div>' +
            '<div class="sc-footer">' +
            '<button class="sc-readmore" data-id="' + d.num +
            '">Read more <i class="fas fa-arrow-right"></i></button>' +
            '</div>' +
            '</div>';

        grid.appendChild(card);
    });

    // Re-scan newly injected cards so AOS picks up their data-aos attributes
    if (typeof AOS !== 'undefined') {
        AOS.refresh();
    }

    // ---- modal logic ----
    function openModal(id) {
        var d = saints.find(function(s) {
            return s.num === id;
        });
        if (!d) return;

        // Set image
        if (d.image) {
            modalImage.src = d.image;
            modalImage.style.display = 'block';
        } else {
            modalImage.style.display = 'none';
        }

        modalName.textContent = d.name;
        modalRole.textContent = d.role;
        modalFeast.textContent = d.feast ? d.feast : '—';
        modalYears.textContent = d.years;

        var mbClass = badgeMap[d.badge] || 'modal-badge-saint';
        modalBadge.textContent = d.badge;
        modalBadge.className = 'modal-badge-lg ' + mbClass;

        modalBody.innerHTML = d.body;

        modalOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modalOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    // click "Read more" buttons
    grid.addEventListener('click', function(e) {
        var btn = e.target.closest('.sc-readmore');
        if (!btn) return;
        var id = parseInt(btn.getAttribute('data-id'), 10);
        openModal(id);
    });

    // close modal: X button
    modalClose.addEventListener('click', closeModal);

    // close modal: click overlay background
    modalOverlay.addEventListener('click', function(e) {
        if (e.target === modalOverlay) closeModal();
    });

    // close modal: Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modalOverlay.classList.contains('active')) {
            closeModal();
        }
    });

})();
</script>