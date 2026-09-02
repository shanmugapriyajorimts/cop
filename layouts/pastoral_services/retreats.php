<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Retreat Opportunities – Passionist Retreat Centre</title>
  <!-- fonts & icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    /* ============================================================
       ROOT VARIABLES
       ============================================================ */
    :root {
      --vp-brown-deep: #2c1810;
      --vp-brown-medium: #4a2c1e;
      --vp-gold: #c9a84c;
      --vp-gold-light: #e8d5a8;
      --vp-cream-bg: #f8f4ec;
      --vp-white: #ffffff;
      --vp-dark-text: #1a1a1a;
      --vp-gray-text: #3a3a3a;
      --shadow-soft: 0 20px 60px rgba(44, 24, 16, 0.08);
      --shadow-hover: 0 30px 80px rgba(44, 24, 16, 0.15);
      --transition-smooth: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      --form-border: #d6cec0;
      --form-focus: #c9a84c;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: #fcfaf7;
    }

    .retreat-wrapper {
      font-family: 'Poppins', sans-serif;
      background-color: var(--vp-white);
      color: var(--vp-dark-text);
      overflow: visible;
    }

    .retreat-wrapper h1,
    .retreat-wrapper h2,
    .retreat-wrapper h3,
    .retreat-wrapper h4 {
      font-family: 'Playfair Display', serif;
    }

    /* ============================================================
       TITLE BANNER
       ============================================================ */
    .title-banner {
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
      color: var(--vp-gold);
      display: inline-block;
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
      color: #c9a84c !important;
    }

    .section-header h2 {
      font-size: 42px;
      color: var(--vp-brown-deep);
      font-weight: 800;
      margin-bottom: 12px;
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
      margin-bottom: 20px;
    }

    .section-header .divider .bar {
      width: 60px;
      height: 1px;
      background: #c9a84c !important;
      border-radius: 2px;
      
    }

    .section-header .divider .dot {
      width: 6px;
      height: 6px;
      background: #c9a84c !important;
      transform: rotate(45deg) !important;
    }
    

    /* ============================================================
       RETREAT HERO
       ============================================================ */
    .retreat-hero-section {
      padding: 40px 0 80px;
      background: var(--vp-white);
    }

    .retreat-hero-section .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }

    .retreat-hero-row {
      display: flex;
      flex-wrap: wrap;
      align-items: flex-start;
      gap: 40px;
    }

    .retreat-hero-row .hero-image {
      flex: 1 1 40%;
      min-width: 280px;
    }

    .retreat-hero-row .hero-image img {
      width: 100%;
      height: auto;
      max-height: 700px;
      object-fit: cover;
      border-radius: 16px;
      box-shadow: var(--shadow-soft);
      transition: var(--transition-smooth);
    }

    .retreat-hero-row .hero-image img:hover {
      box-shadow: var(--shadow-hover);
      transform: scale(1.01);
    }

    .retreat-hero-row .hero-text {
      flex: 1 1 50%;
      min-width: 280px;
    }

    .retreat-hero-row .hero-text h3 {
      font-size: 2.2rem;
      font-weight: 700;
      color: var(--vp-brown-deep);
      margin-bottom: 24px;
    }

    .retreat-item {
      margin-bottom: 28px;
    }

    .retreat-item:last-child {
      margin-bottom: 0;
    }

    .retreat-item h4 {
      font-size: 1.3rem;
      font-weight: 700;
      color: var(--vp-brown-deep);
      margin-bottom: 4px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .retreat-item h4 i {
      color: var(--vp-gold);
      font-size: 1.2rem;
      width: 28px;
      text-align: center;
    }

    .retreat-item p {
      font-size: 1rem;
      line-height: 1.8;
      color: var(--vp-gray-text);
      margin: 0;
    }

    /* ============================================================
       INQUIRY FORM – SINGLE LINE FOR PARTICIPANTS
       ============================================================ */
    .retreat-form-section {
      background: var(--vp-cream-bg);
      padding: 70px 0 80px;
      border-top: 1px solid rgba(201, 168, 76, 0.15);
    }

    .retreat-form-section .container {
      max-width: 1000px;
      margin: 0 auto;
      padding: 0 20px;
    }

    .retreat-form {
      background: var(--vp-white);
      padding: 50px 55px;
      border-radius: 4px;
      box-shadow: 0 1px 3px rgba(44, 24, 16, 0.06);
      border: 1px solid rgba(44, 24, 16, 0.12);
      border-top: 4px solid var(--vp-gold);
    }

    .retreat-form .form-group {
      margin-bottom: 24px;
    }

    .retreat-form label {
      display: block;
      font-weight: 600;
      font-size: 14px;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      color: var(--vp-brown-deep);
      margin-bottom: 6px;
    }

    .retreat-form label .required {
      color: #9e2a2a;
      margin-left: 4px;
      font-weight: 700;
    }

    .retreat-form input[type="text"],
    .retreat-form input[type="email"],
    .retreat-form input[type="tel"],
    .retreat-form input[type="date"],
    .retreat-form input[type="number"],
    .retreat-form textarea,
    .retreat-form select {
      width: 100%;
      padding: 10px 14px;
      border: 1px solid var(--form-border);
      border-radius: 2px;
      font-size: 15px;
      font-family: 'Poppins', sans-serif;
      background: #fefdfc;
      color: var(--vp-dark-text);
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .retreat-form select {
      appearance: none;
      -webkit-appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='none'%3E%3Cpath d='M4 6l4 4 4-4' stroke='%236b6b6b' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 14px center;
      background-size: 16px 16px;
      padding-left: 14px;
      padding-right: 36px;
      cursor: pointer;
    }



    .retreat-form select:invalid,
    .retreat-form select option[value=""] {
      color: #9a9a9a;
    }

    .retreat-form select {
      color: var(--vp-dark-text);
    }

    .retreat-form input:focus,
    .retreat-form textarea:focus,
    .retreat-form select:focus {
      border-color: var(--form-focus);
      outline: none;
      box-shadow: 0 0 0 2px rgba(201, 168, 76, 0.12);
      background: #ffffff;
    }

    /* ── Validation Styles ── */
    .retreat-form .field-error {
      border-color: #e53e3e !important;
      box-shadow: 0 0 0 3px rgba(229, 62, 62, 0.12) !important;
      background: #fff8f8 !important;
      animation: shakeRetreat 0.35s ease;
    }

    @keyframes shakeRetreat {
      0%, 100% { transform: translateX(0); }
      20%       { transform: translateX(-5px); }
      40%       { transform: translateX(5px); }
      60%       { transform: translateX(-3px); }
      80%       { transform: translateX(3px); }
    }

    .retreat-form .error-msg {
      display: block;
      color: #e53e3e;
      font-size: 11.5px;
      margin-top: 4px;
      font-weight: 500;
      animation: fadeInRetMsg 0.2s ease;
    }

    @keyframes fadeInRetMsg {
      from { opacity: 0; transform: translateY(-3px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .retreat-form .field-success {
      border-color: #38a169 !important;
      box-shadow: 0 0 0 2px rgba(56, 161, 105, 0.1) !important;
    }

    .retreat-form textarea {
      min-height: 100px;
      resize: vertical;
    }

    .retreat-form .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }
    .retreat-form select option:checked {
    background: #c9a84c !important;
    color: #fff !important;
}

    .retreat-form .inline-label {
      display: block;
      font-weight: 600;
      font-size: 14px;
      color: black;
      text-transform: none;
      letter-spacing: 0.3px;
      margin-bottom: 3px;
    }

    /* ===== NUMBER OF PARTICIPANTS – LABEL ABOVE ===== */
    .participant-inline {
      display: flex;
      flex-direction: column;
      gap: 10px;
      
    }

    .participant-inline .participant-label {
      font-weight: 600;
      font-size: 12px;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      color: black;
      margin-bottom: 2px;
    }

    .participant-inputs-row {
      display: flex;
      gap: 20px;
      
    }

    .participant-inputs-row .field {
      flex: 1;
      display: flex;
      flex-direction: column;
      color: #1a1a1a;
      font-weight: 600;
    }

    .participant-inline .field input[type="number"] {
      padding: 8px 40px 8px 12px;
      height: 40px;
      width: 100%;
    }

    .participant-inline .field .inline-label {
      margin-bottom: 3px;
    }

    /* checkbox */
    .checkbox-group {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      margin: 20px 0 28px;
      padding: 12px 20px;
      background: #fcfaf7;
      border-radius: 2px;
      border-left: 3px solid var(--vp-gold);
    }

    .checkbox-group input[type="checkbox"] {
      accent-color: var(--vp-gold);
      width: 18px;
      height: 18px;
      margin-top: 2px;
      flex-shrink: 0;
    }

    .checkbox-group label {
      font-size: 14px;
      font-weight: 500;
      color: var(--vp-dark-text);
      cursor: pointer;
      user-select: none;
      margin-bottom: 0;
      text-transform: none;
      letter-spacing: normal;
    }

    /* ---- BUTTONS – REDUCED SIZE ---- */
    .form-buttons {
      display: flex;
      justify-content: center;
      gap: 14px;
      margin-top: 8px;
      border-top: 1px solid #e6e0d4;
      padding-top: 24px;
    }

    /* gold submit */
    .retreat-form .btn-submit {
      align-items: center;
      appearance: none;
      background-color: #c9a84c;
      border-radius: 4px;
      border-width: 0;
      box-shadow: rgba(45, 35, 66, 0.4) 0 2px 4px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #9e8238 0 -3px 0 inset;
      box-sizing: border-box;
      color: #fff;
      cursor: pointer;
      display: inline-flex;
      font-family: 'Poppins', sans-serif;
      height: 40px;
      justify-content: center;
      line-height: 1;
      list-style: none;
      overflow: hidden;
      padding-left: 20px;
      padding-right: 20px;
      position: relative;
      text-align: left;
      text-decoration: none;
      transition: box-shadow .15s, transform .15s, background .2s;
      user-select: none;
      -webkit-user-select: none;
      touch-action: manipulation;
      white-space: nowrap;
      will-change: box-shadow, transform;
      font-size: 13px;
      font-weight: 600;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      gap: 8px;
      border: none;
      min-width: 160px;
    }

    .retreat-form .btn-submit:focus {
      box-shadow: #9e8238 0 0 0 1.5px inset, rgba(45, 35, 66, 0.4) 0 2px 4px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #9e8238 0 -3px 0 inset;
    }

    .retreat-form .btn-submit:hover {
      background-color: #c9a84c;
      box-shadow: rgba(45, 35, 66, 0.4) 0 4px 8px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #9e8238 0 -3px 0 inset;
      transform: translateY(-2px);
    }

    .retreat-form .btn-submit:active {
      box-shadow: #a07020 0 3px 7px inset;
      transform: translateY(2px);
    }

    .retreat-form .btn-submit i {
      font-size: 13px;
    }

    /* reset button */
    .retreat-form .btn-reset {
      align-items: center;
      appearance: none;
      background-color: #fcfcfd;
      border-radius: 4px;
      border: 1px solid #d6cec0;
      box-shadow: rgba(45, 35, 66, 0.2) 0 2px 4px, rgba(45, 35, 66, 0.1) 0 7px 13px -3px, #d6cec0 0 -3px 0 inset;
      box-sizing: border-box;
      color: #36395A;
      cursor: pointer;
      display: inline-flex;
      font-family: 'Poppins', sans-serif;
      height: 40px;
      justify-content: center;
      line-height: 1;
      list-style: none;
      overflow: hidden;
      padding-left: 16px;
      padding-right: 16px;
      position: relative;
      text-align: left;
      text-decoration: none;
      transition: box-shadow .15s, transform .15s, background .2s;
      user-select: none;
      -webkit-user-select: none;
      touch-action: manipulation;
      white-space: nowrap;
      will-change: box-shadow, transform;
      font-size: 12px;
      font-weight: 500;
      letter-spacing: 0.6px;
      text-transform: uppercase;
      gap: 6px;
    }

    .retreat-form .btn-reset:hover {
      border-color: var(--vp-brown-deep);
      background: #f5f0ea;
      box-shadow: rgba(45, 35, 66, 0.2) 0 4px 8px, rgba(45, 35, 66, 0.1) 0 7px 13px -3px, #c5bdb0 0 -3px 0 inset;
      transform: translateY(-2px);
    }

    .retreat-form .btn-reset:active {
      box-shadow: #d6cec0 0 3px 7px inset;
      transform: translateY(2px);
    }

    /* helper */
    .form-helper {
      font-size: 14px;
      color: var(--vp-gray-text);
      margin-bottom: 28px;
      line-height: 1.8;
      padding: 14px 22px;
      background: #f8f4ec;
      border-radius: 2px;
      border-left: 4px solid var(--vp-gold);
      display: flex;
      align-items: flex-start;
      gap: 12px;
    }

    .form-helper i {
      color: var(--vp-gold);
      font-size: 18px;
      margin-top: 2px;
    }

    /* ============================================================
       CTA / CONTACT
       ============================================================ */
    .retreat-cta {
      background: var(--vp-white);
      padding: 60px 0 80px;
      text-align: center;
      border-top: 1px solid rgba(184, 134, 38, 0.15);
    }

    .retreat-cta .container {
      max-width: 800px;
      margin: 0 auto;
      padding: 0 20px;
    }

    .retreat-cta h3 {
      font-size: 32px;
      font-weight: 700;
      color: var(--vp-brown-deep);
      margin-bottom: 12px;
    }

    .retreat-cta p {
      font-size: 17px;
      color: var(--vp-gray-text);
      line-height: 1.8;
      margin-bottom: 24px;
    }

    .retreat-cta .btn-contact {
      display: inline-block;
      background: var(--vp-gold);
      color: #fff;
      padding: 14px 48px;
      border-radius: 50px;
      font-size: 16px;
      font-weight: 600;
      text-decoration: none;
      letter-spacing: 0.5px;
      box-shadow: 0 8px 25px rgba(184, 134, 38, 0.3);
      transition: var(--transition-smooth);
      font-family: 'Poppins', sans-serif;
      border: none;
      cursor: pointer;
    }

    .retreat-cta .btn-contact:hover {
      background: #a07520;
      transform: translateY(-3px);
      box-shadow: 0 12px 35px rgba(184, 134, 38, 0.4);
    }

    .retreat-cta .btn-contact i {
      margin-right: 10px;
    }

    .retreat-cta .contact-details {
      margin-top: 20px;
      font-size: 14px;
      color: var(--vp-gray-text);
    }

    .retreat-cta .contact-details i {
      color: var(--vp-gold);
      margin-right: 4px;
    }

    /* ============================================================
       RESPONSIVE
       ============================================================ */
    @media (max-width: 991px) {
      .section-header h2 {
        font-size: 34px;
      }
      .title-banner h1 {
        font-size: 36px;
      }
      .retreat-hero-row .hero-text h3 {
        font-size: 1.8rem;
      }
    }

    @media (max-width: 768px) {
      .title-banner {
        padding: 40px 0;
      }
      .title-banner h1 {
        font-size: 28px;
      }
      .section-header h2 {
        font-size: 28px;
      }
      .retreat-hero-section {
        padding: 40px 0 50px;
      }
      .retreat-form-section {
        padding: 45px 0 50px;
      }
      .retreat-hero-section .container,
      .retreat-form-section .container {
        padding: 0 16px;
      }
      .retreat-hero-row {
        flex-direction: column;
        gap: 25px;
      }
      .retreat-hero-row .hero-image {
        flex: 1 1 100%;
        max-width: 100%;
      }
      .retreat-hero-row .hero-image img {
        max-height: 380px;
      }
      .retreat-hero-row .hero-text {
        flex: 1 1 100%;
      }
      .retreat-hero-row .hero-text h3 {
        font-size: 1.5rem;
      }
      .retreat-form {
        padding: 24px 18px;
        border-radius: 12px;
      }
      .retreat-form .form-row {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 0 !important;
      }
      .retreat-form .form-group {
        margin-bottom: 18px;
      }
      .retreat-form input[type="text"],
      .retreat-form input[type="email"],
      .retreat-form input[type="tel"],
      .retreat-form input[type="date"],
      .retreat-form input[type="number"],
      .retreat-form textarea,
      .retreat-form select {
        font-size: 16px; /* Prevents auto-zoom on iOS */
        padding: 12px 14px;
        min-height: 46px;
        border-radius: 8px;
      }
      .participant-inputs-row {
        gap: 12px;
      }
      .retreat-cta h3 {
        font-size: 26px;
      }
      .retreat-cta .btn-contact {
        padding: 12px 32px;
        font-size: 15px;
        width: 100%;
      }
      .form-buttons {
        flex-direction: column;
        gap: 10px;
        width: 100%;
      }
      .retreat-form .btn-submit,
      .retreat-form .btn-reset {
        width: 100%;
        justify-content: center;
        height: 46px;
        font-size: 13px;
      }
    }

    @media (max-width: 480px) {
      .title-banner h1 {
        font-size: 22px;
      }
      .section-header h2 {
        font-size: 24px;
      }
      .section-header .sub {
        font-size: 14px;
      }
      .retreat-hero-row .hero-image img {
        max-height: 280px;
      }
      .retreat-form {
        padding: 20px 14px;
      }
      .participant-inputs-row {
        flex-direction: column;
        gap: 10px;
      }
      .checkbox-group {
        flex-direction: column;
        align-items: flex-start;
      }
      .form-helper {
        flex-direction: column;
        align-items: flex-start;
      }
    }
  </style>
</head>
<body>
<div class="retreat-wrapper">

  <!-- ===== TITLE BANNER ===== -->
  <section class="title-banner" data-aos="fade-down">
    <div class="container-fluid">
      <h1>Retreat <span class="gold-text">Opportunities</span></h1>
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

  <!-- ===== RETREAT HERO ===== -->
  <section class="retreat-hero-section">
    <div class="container">
      <div class="section-header" data-aos="fade-up">
        <div class="eyebrow">
          <span class="line"></span>
          <span class="cross">†</span>
          Choose Your Retreat
          <span class="cross">†</span>
          <span class="line"></span>
        </div>
        <h2>Retreat Opportunities</h2>
        <p class="sub">Take time away from the demands of daily life to rest, pray, and deepen your relationship with God.</p>
        <div class="divider">
          <span class="bar"></span>
          <span class="dot"></span>
          <span class="bar"></span>
        </div>
      </div>

      <div class="retreat-hero-row">
        <div class="hero-image" data-aos="fade-right">
          <img src="../../assets/images/services/retreat.jpg" alt="Retreat opportunities at Passionist Retreat Centre" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%223264%22 height=%225824%22%3E%3Crect fill=%22%23f8f4ec%22 width=%223264%22 height=%225824%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 font-family=%22Poppins,sans-serif%22 font-size=%2240%22 fill=%22%23c9a45c%22%3ERetreat%3C/text%3E%3C/svg%3E';">
        </div>
        <div class="hero-text" data-aos="fade-left" data-aos-delay="150">
          <h3>Find Rest &amp; Renewal</h3>
          <div class="retreat-item">
            <h4><i class="fas fa-user"></i> Personal Retreat</h4>
            <p>Take time away from the demands of daily life to rest, pray, and deepen your relationship with God. A personal retreat offers silence, reflection, and spiritual renewal in a peaceful environment.</p>
          </div>
          <div class="retreat-item">
            <h4><i class="fas fa-people-group"></i> Group Retreat</h4>
            <p>Parishes, prayer groups, ministries, and organizations are welcome to experience a retreat together. Through prayer, reflection, sharing, and fellowship, groups can grow in faith and strengthen their sense of community.</p>
          </div>
          <div class="retreat-item">
            <h4><i class="fas fa-house"></i> Family &amp; Occasional Retreats</h4>
            <p>Special retreats are offered for families and individuals seeking spiritual enrichment during particular seasons or occasions. These retreats provide opportunities for prayer, reflection, and faith formation in a welcoming atmosphere for all ages.</p>
          </div>
          <div class="retreat-item">
            <h4><i class="fas fa-chalkboard-user"></i> Retreat Facilitation</h4>
            <p>For all retreat options, participants may arrange their own preacher, retreat director, or facilitator. Alternatively, the Retreat Centre can assist in arranging a preacher or facilitator upon request.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== INQUIRY FORM – SINGLE LINE FOR PARTICIPANTS ===== -->
  <section class="retreat-form-section">
    <div class="container">
      <div class="section-header" data-aos="fade-up">
        <div class="eyebrow">
          <span class="line"></span>
          <span class="cross">†</span>
          Inquire Now
          <span class="cross">†</span>
          <span class="line"></span>
        </div>
        <h2>Plan Your Retreat</h2>

        <div class="divider">
          <span class="bar"></span>
          <span class="dot"></span>
          <span class="bar"></span>
        </div>
        <p class="sub">Thank you for your interest in our Passionist Retreat Ministry. Please complete the form below to request your retreat booking. Once we receive your request, our team will review the details and contact you to confirm your reservation.</p>
        
      </div>

      <div class="retreat-form" data-aos="fade-up" data-aos-delay="100">
        <form id="retreat-booking-form" method="post" action="#">
          <!-- helper -->
          <!-- <div class="form-helper">
            <i class="fas fa-info-circle"></i>
            <span>All fields marked with <span class="required" style="color:#9e2a2a;">*</span> are required. We will respond within 2–3 business days.</span>
          </div> -->

          <!-- Retreat Type, Preferred Language & Preferred Location -->
          <div class="form-group">
            <div class="form-row" style="margin-bottom: 20px;">
              <div>
                <span class="inline-label">Retreat Type (Select one)</span>
                <select id="retreat_type" name="retreat_type" required>
                  <option value="" disabled selected hidden>Retreat Type *</option>
                  <option value="Personal Retreat">Personal Retreat</option>
                  <option value="Group Retreat">Group Retreat</option>
                  <option value="Family & Occasional Retreat">Family & Occasional Retreat</option>
                </select>
              </div>
              <div>
                <span class="inline-label">Preferred Language (Select one)</span>
                <select id="preferred_language" name="preferred_language" required>
                  <option value="" disabled selected hidden>Preferred Language *</option>
                  <option value="English">English</option>
                  <option value="Malayalam">Malayalam</option>
                  <option value="Tamil">Tamil</option>
                  <option value="Hindi">Hindi</option>
                </select>
              </div>
            </div>
            <div class="form-row">
              <div>
                <span class="inline-label">Retreat Location (Select one)</span>
                <select id="preferred_location" name="preferred_location" required>
                  <option value="" disabled selected hidden>Preferred Location *</option>
                  <option value="Kochi">Kochi</option>
                  <option value="Bangalore">Bangalore</option>
                </select>
              </div>
              <div>
                <span class="inline-label">Preacher Requirement (Select one)</span>
                <select id="preacher_requirement" name="preacher_requirement" required>
                  <option value="" disabled selected hidden>Preacher Requirement *</option>
                  <option value="I will bring my own preacher">I will bring my own preacher</option>
                  <option value="I need a preacher">I need a preacher</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Retreat Dates -->
          <div class="form-group">
            <div class="form-row">
              <div>
                <span class="inline-label">From Date (dd-mm-yyyy)</span>
                <input type="date" id="from_date" name="from_date" placeholder="dd-mm-yyyy" required>
              </div>
              <div>
                <span class="inline-label">To Date (dd-mm-yyyy)</span>
                <input type="date" id="to_date" name="to_date" placeholder="dd-mm-yyyy" required>
              </div>
            </div>
          </div>

          <!-- ===== NUMBER OF PARTICIPANTS – LABEL ABOVE ===== -->
          <div class="form-group">
            <div class="participant-inline">
              <span class="participant-label">Number of Participants</span>
              <div class="participant-inputs-row">
                <div class="field">
                  <!-- <span class="inline-label">Adults *</span> -->
                  <input type="number" id="adults" name="adults" min="1" placeholder="Adults *" required>
                </div>
                <div class="field">
                  <!-- <span class="inline-label">Children</span> -->
                  <input type="number" id="children" name="children" min="0" placeholder="Children">
                </div>
              </div>
            </div>
          </div>

          <!-- Contact Details -->
          <div class="form-group">
            <div class="form-row" style="margin-bottom: 14px;">
              <div>
                <input type="text" id="first_name" name="first_name" placeholder="First Name *" required>
              </div>
              <div>
                <input type="text" id="last_name" name="last_name" placeholder="Last Name *" required>
              </div>
            </div>
            <div class="form-row">
              <div>
                <input type="email" id="email" name="email" placeholder="Email Address *" required>
              </div>
              <div>
                <input type="tel" id="phone" name="phone" placeholder="Phone Number *" required>
              </div>
            </div>
          </div>

          <!-- Summary -->
          <div class="form-group">
    <textarea
        id="summary"
        name="Message"
        placeholder="Message"
        style="width:100%; height:150px; padding:15px; resize:none; vertical-align:top;"></textarea>
</div>

          <!-- Buttons -->
          <div class="form-buttons">
            <button type="submit" class="btn-submit">
              <i class="fas fa-paper-plane"></i> Submit Booking
            </button>
            <button type="reset" class="btn-reset">
              <i class="fas fa-undo-alt"></i> Reset
            </button>
          </div>

          <!-- Status Message (below submit button) -->
          <div id="retreat-form-status" style="display:none; padding: 16px; margin-top: 20px; border-radius: 8px; font-weight: 500; font-family: 'Poppins', sans-serif;"></div>

        </form>
      </div>
    </div>
  </section>


</div>
<script>
  // Force dd-mm-yyyy display for date inputs
  document.querySelectorAll('input[type="date"]').forEach(function (input) {
    input.addEventListener('input', function () {
      if (input.value) {
        var parts = input.value.split('-');
        var formatted = parts[2] + '-' + parts[1] + '-' + parts[0];
        input.setAttribute('data-display', formatted);
        input.title = formatted;
      }
    });
  });

  // Handle AJAX form submission for retreats with validation
  (function() {

    /* ── Helpers ── */
    function showError(input, msg) {
      input.classList.remove('field-success');
      input.classList.add('field-error');
      const old = input.parentElement.querySelector('.error-msg');
      if (old) old.remove();
      const span = document.createElement('span');
      span.className = 'error-msg';
      span.textContent = msg;
      input.parentElement.appendChild(span);
    }

    function clearError(input) {
      input.classList.remove('field-error');
      input.classList.add('field-success');
      const old = input.parentElement.querySelector('.error-msg');
      if (old) old.remove();
    }

    function validateRequired(input, label) {
      const v = input.value.trim();
      if (!v) { showError(input, label + ' is required.'); return false; }
      clearError(input); return true;
    }

    function validateSelect(input, label) {
      if (!input.value) { showError(input, 'Please select ' + label + '.'); return false; }
      clearError(input); return true;
    }

    function validateName(input, label) {
      const v = input.value.trim();
      if (!v) { showError(input, label + ' is required.'); return false; }
      if (v.length < 2) { showError(input, label + ' must be at least 2 characters.'); return false; }
      clearError(input); return true;
    }

    function validateEmail(input) {
      const v = input.value.trim();
      if (!v) { showError(input, 'Email address is required.'); return false; }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) { showError(input, 'Enter a valid email address.'); return false; }
      clearError(input); return true;
    }

    function validatePhone(input) {
      const v = input.value.trim();
      if (!v) { showError(input, 'Phone number is required.'); return false; }
      if (!/^[+]?[0-9]{7,15}$/.test(v.replace(/\s/g, ''))) { showError(input, 'Enter a valid phone number (7–15 digits).'); return false; }
      clearError(input); return true;
    }

    function validateDate(input, label) {
      if (!input.value) { showError(input, label + ' is required.'); return false; }
      clearError(input); return true;
    }

    function validateDateOrder(fromInput, toInput) {
      if (fromInput.value && toInput.value) {
        if (new Date(toInput.value) <= new Date(fromInput.value)) {
          showError(toInput, 'End date must be after the start date.');
          return false;
        }
        clearError(toInput);
      }
      return true;
    }

    function validateNumber(input, label, min) {
      const v = input.value.trim();
      if (!v) { showError(input, label + ' is required.'); return false; }
      if (parseInt(v) < min) { showError(input, label + ' must be at least ' + min + '.'); return false; }
      clearError(input); return true;
    }

    /* ── Init ── */
    function initForm() {
      const form = document.getElementById('retreat-booking-form');
      const statusDiv = document.getElementById('retreat-form-status');
      if (!form || !statusDiv) return;

      const retreatType   = document.getElementById('retreat_type');
      const prefLang      = document.getElementById('preferred_language');
      const prefLocation  = document.getElementById('preferred_location');
      const preacherReq   = document.getElementById('preacher_requirement');
      const fromDate      = document.getElementById('from_date');
      const toDate        = document.getElementById('to_date');
      const adults        = document.getElementById('adults');
      const firstName     = document.getElementById('first_name');
      const lastName      = document.getElementById('last_name');
      const email         = document.getElementById('email');
      const phone         = document.getElementById('phone');
      const submitBtn     = form.querySelector('.btn-submit');

      const allInputs = [retreatType, prefLang, prefLocation, preacherReq, fromDate, toDate, adults, firstName, lastName, email, phone];

      // Real-time: clear error on input/change
      allInputs.forEach(function(el) {
        if (!el) return;
        el.addEventListener('input', function() {
          el.classList.remove('field-error');
          const old = el.parentElement.querySelector('.error-msg');
          if (old) old.remove();
        });
        el.addEventListener('change', function() {
          el.classList.remove('field-error');
          const old = el.parentElement.querySelector('.error-msg');
          if (old) old.remove();
        });
      });

      // Blur validations
      if (retreatType)  retreatType.addEventListener('blur',  () => validateSelect(retreatType, 'a retreat type'));
      if (prefLang)     prefLang.addEventListener('blur',     () => validateSelect(prefLang, 'a preferred language'));
      if (prefLocation) prefLocation.addEventListener('blur', () => validateSelect(prefLocation, 'a retreat location'));
      if (preacherReq)  preacherReq.addEventListener('blur',  () => validateSelect(preacherReq, 'preacher requirement'));
      if (fromDate)     fromDate.addEventListener('blur',     () => validateDate(fromDate, 'From date'));
      if (toDate)       toDate.addEventListener('blur',       () => { validateDate(toDate, 'To date'); validateDateOrder(fromDate, toDate); });
      if (adults)       adults.addEventListener('blur',       () => validateNumber(adults, 'Number of adults', 1));
      if (firstName)    firstName.addEventListener('blur',    () => validateName(firstName, 'First name'));
      if (lastName)     lastName.addEventListener('blur',     () => validateName(lastName, 'Last name'));
      if (email)        email.addEventListener('blur',        () => validateEmail(email));
      if (phone)        phone.addEventListener('blur',        () => validatePhone(phone));

      form.addEventListener('submit', function(e) {
        e.preventDefault();
        statusDiv.style.display = 'none';
        statusDiv.innerHTML = '';

        // Run all validations
        const r1  = validateSelect(retreatType, 'a retreat type');
        const r2  = validateSelect(prefLang, 'a preferred language');
        const r3  = validateSelect(prefLocation, 'a retreat location');
        const r4  = validateSelect(preacherReq, 'preacher requirement');
        const r5  = validateDate(fromDate, 'From date');
        const r6  = validateDate(toDate, 'To date');
        const r6b = r5 && r6 ? validateDateOrder(fromDate, toDate) : true;
        const r7  = validateNumber(adults, 'Number of adults', 1);
        const r8  = validateName(firstName, 'First name');
        const r9  = validateName(lastName, 'Last name');
        const r10 = validateEmail(email);
        const r11 = validatePhone(phone);

        if (!r1 || !r2 || !r3 || !r4 || !r5 || !r6 || !r6b || !r7 || !r8 || !r9 || !r10 || !r11) {
          const firstErr = form.querySelector('.field-error');
          if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
          return;
        }

        // All valid — submit
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.8';
        const origBtnHtml = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';

        const formData = new FormData(form);

        fetch('pages/pastoral_services/send_retreat.php', {
          method: 'POST',
          body: formData
        })
        .then(response => {
          if (!response.ok) throw new Error('Network response was not ok');
          return response.json();
        })
        .then(data => {
          statusDiv.innerHTML = data.message;
          statusDiv.style.display = 'block';
          if (data.success) {
            statusDiv.style.background = '#e6f4ea';
            statusDiv.style.color = '#137333';
            statusDiv.style.border = '1px solid #c2e7c9';
            form.reset();
            document.querySelectorAll('input[type="date"]').forEach(input => {
              input.removeAttribute('data-display');
              input.title = '';
            });
            allInputs.forEach(el => { if (el) el.classList.remove('field-success'); });
          } else {
            statusDiv.style.background = '#fce8e6';
            statusDiv.style.color = '#c5221f';
            statusDiv.style.border = '1px solid #fad2cf';
          }
          statusDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        })
        .catch(error => {
          console.error('Error:', error);
          statusDiv.innerHTML = 'An error occurred. Please try again later.';
          statusDiv.style.display = 'block';
          statusDiv.style.background = '#fce8e6';
          statusDiv.style.color = '#c5221f';
          statusDiv.style.border = '1px solid #fad2cf';
          statusDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        })
        .finally(() => {
          submitBtn.disabled = false;
          submitBtn.style.opacity = '1';
          submitBtn.innerHTML = origBtnHtml;
        });
      });
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initForm);
    } else {
      initForm();
    }
  })();
</script>
</body>
</html>