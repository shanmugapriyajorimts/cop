<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Church Contact Page</title>
  <!-- Google Fonts & Font Awesome -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,600&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    /* ============================================================
       CONTACT PAGE – FULL REDESIGN (icon bg removed, alignment fixed)
       ============================================================ */
    .contact-page-wrapper {
        --gold:          #c9a84c;
        --gold-lt:       #e4c97a;
        --gold-dk:       #a07830;
        --gold-grad:     linear-gradient(135deg, #c9a84c 0%, #f0d980 50%, #c9a84c 100%);
        --brown:         #2a1a0e;
        --brown-md:      #4a3220;
        --cream:         #faf7f2;
        --white:         #ffffff;
        --text:          #1e1612;
        --muted:         #7a6a5a;
        --border:        rgba(201,168,76,.15);
        --shadow-sm:     0 4px 20px rgba(42,26,14,.06);
        --shadow-md:     0 12px 40px rgba(42,26,14,.12);
        --shadow-lg:     0 24px 64px rgba(42,26,14,.18);
        --radius:        18px;
        --ease:          cubic-bezier(.25,.46,.45,.94);

        font-family: 'Poppins', sans-serif;
        background: var(--cream);
        color: var(--text);
        overflow-x: hidden;
    }

    .contact-page-wrapper *,
    .contact-page-wrapper *::before,
    .contact-page-wrapper *::after { box-sizing: border-box; }

    .contact-page-wrapper h1,
    .contact-page-wrapper h2,
    .contact-page-wrapper h3,
    .contact-page-wrapper h4 { font-family: 'Playfair Display', serif; }

    /* ============================================================
       HERO BANNER
       ============================================================ */
    .ct-hero {
        position: relative;
        min-height: 420px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        overflow: hidden;
        background:
            linear-gradient(160deg, rgba(20,10,4,.82) 0%, rgba(42,26,14,.70) 100%),
            url("../../assets/images/welcome/Cross(1).jpg") center/cover no-repeat;
        background-attachment: fixed;
        padding: 140px 24px 140px;
    }

    .ct-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 25% 55%, rgba(201,168,76,.22) 0%, transparent 65%),
                    radial-gradient(ellipse at 80% 30%, rgba(201,168,76,.12) 0%, transparent 55%);
        pointer-events: none;
    }

    .ct-hero::after {
        content: '';
        position: absolute;
        inset: 0;
        /* border-top: 3px solid var(--gold);
        border-bottom: 3px solid var(--gold); */
        pointer-events: none;
    }

    .ct-hero-inner {
        position: relative;
        z-index: 2;
        max-width: 780px;
    }

    .ct-hero h1 {
        color: #fff !important;
        font-size: clamp(30px, 4.5vw, 40px) !important;
        font-weight: 600 !important;
        letter-spacing: .06em;
        text-transform: uppercase;
        margin: 0 0 16px;
        line-height: 1.15;
        text-shadow: 0 8px 40px rgba(0,0,0,.55);
        opacity: 0;
        animation: fadeUp .7s .25s var(--ease) forwards;
    }

    .ct-hero-sub {
        font-size: 16px;
        color: rgba(255,255,255,.75);
        font-weight: 300;
        margin: 0;
        opacity: 0;
        animation: fadeUp .7s .4s var(--ease) forwards;
    }

    /* ============================================================
       INFO CARDS ROW  (3 cards, overlaps hero bottom)
       ============================================================ */
    .ct-info-strip {
        position: relative;
        z-index: 10;
        margin-top: -70px;
        padding: 0 20px;
    }

    .ct-info-grid {
        max-width: 1160px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .ct-info-card {
        background: var(--white);
        border-radius: var(--radius);
        padding: 24px 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border);
        transition: transform .4s var(--ease), box-shadow .4s var(--ease);
        position: relative;
        overflow: hidden;
        opacity: 0;
        animation: fadeUp .6s var(--ease) forwards;
    }

    .ct-info-card:nth-child(1) { animation-delay: .15s; }
    .ct-info-card:nth-child(2) { animation-delay: .28s; }
    .ct-info-card:nth-child(3) { animation-delay: .41s; }

    /* Top Golden Curved Accent Strip Line */
    .ct-info-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 5px;
        background: linear-gradient(90deg, #b88626 0%, #e8d5a8 50%, #b88626 100%);
        border-radius: var(--radius) var(--radius) 0 0;
        z-index: 2;
    }

    .ct-info-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--shadow-lg);
    }

    /* icon box – background removed, only icon */
    .ct-info-icon {
        width: 36px;
        height: 36px;
        min-width: 36px;
        border-radius: 10px;
        background: transparent;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: var(--gold-dk);
        transition: transform .4s var(--ease), color .4s var(--ease);
    }

    .ct-info-card:hover .ct-info-icon {
        transform: scale(1.1) rotate(4deg);
        color: var(--gold);
    }

    .ct-info-icon img {
        width: 38px;
        height: 38px;
        object-fit: contain;
        transition: filter .3s;
    }
    .ct-info-card:hover .ct-info-icon img {
        filter: brightness(0) saturate(100%) invert(67%) sepia(39%) saturate(834%) hue-rotate(10deg) brightness(90%) contrast(92%);
    }

    .ct-info-body { flex: 1; min-width: 0; }

    .ct-info-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: 4px;
    }

    .ct-info-text {
        font-size: 14px;
        color: var(--muted);
        line-height: 1.55;
        /* word-break: break-word; */
    }

    .ct-info-text a {
        color: var(--brown);
        text-decoration: none;
        transition: color .3s;
        display: block;
    }

    .ct-info-text a:hover { color: var(--gold-dk); }

    /* ============================================================
       MAIN BODY
       ============================================================ */
    .ct-body {
        padding: 70px 20px 90px;
        background: var(--cream);
    }

    .ct-body-inner {
        max-width: 1160px;
        margin: 0 auto;
    }

    .ct-section-head {
        text-align: center;
        margin-bottom: 54px;
        opacity: 0;
        animation: fadeUp .65s .1s var(--ease) forwards;
    }

    .ct-section-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 14px;
        font-size: 11px;
        letter-spacing: 5px;
        font-weight: 600;
        color: var(--gold-dk);
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .ct-section-eyebrow .se-line {
        width: 38px;
         height: 1px;
        background: var(--gold);
        border-radius: 2px;
    }

    .ct-section-eyebrow .se-cross { color: #c9a84c; font-size: 15px; }

    .ct-section-head h2 {
        font-size: clamp(30px, 3.5vw, 48px) !important;
        font-weight: 800 !important;
        color: var(--brown) !important;
        margin: 0 0 14px;
        letter-spacing: -.5px;
    }

    .ct-divider {
        display: flex; align-items: center; justify-content: center; gap: 12px;
    }
    .ct-divider .cd-bar { width: 60px; height: 1px; background: #c9a84c; border-radius: 2px; }
    .ct-divider .cd-dot { 
    width: 6px;
    height: 6px;
    background: #c9a84c;
    transform: rotate(45deg) !important;
}

    /* --- Two column: form | map --- */
    .ct-main-grid {
        display: grid;
        grid-template-columns: 55% 1fr;
        gap: 36px;
        align-items: stretch;
    }

    /* ============================================================
       FORM CARD
       ============================================================ */
    .ct-form-card {
        background: var(--white);
        border-radius: var(--radius);
        padding: 44px 42px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border);
        position: relative;
        overflow: hidden;
        opacity: 0;
        animation: fadeUp .65s .2s var(--ease) forwards;
    }

    .ct-form-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: var(--gold);
        border-radius: var(--radius) var(--radius) 0 0;
    }

    .ct-form-head { margin-bottom: 32px; }

    .ct-form-head h3 {
        font-size: 26px !important;
        font-weight: 700 !important;
        color: var(--brown) !important;
        margin: 0 0 6px;
    }

    .ct-form-head p {
        font-size: 14px !important;
        color: var(--muted) !important;
        margin: 0;
        line-height: 1.6;
    }

    /* --- Floating label input group --- */
    .ct-field {
        position: relative;
        margin-bottom: 22px;
    }

    .ct-field input,
    .ct-field textarea {
        width: 100%;
        font-family: 'Poppins', sans-serif;
        font-size: 14.5px;
        padding: 15px 18px;
        background: #fdf9f4;
        border: 1.5px solid #e8dcc8;
        border-radius: 12px;
        color: var(--text);
        transition: border-color .3s, box-shadow .3s, background .3s;
        outline: none;
    }

    .ct-field input::placeholder,
    .ct-field textarea::placeholder { color: #bfb09a; font-size: 13.5px; }

    .ct-field input:focus,
    .ct-field textarea:focus {
        background: var(--white);
        border-color: var(--gold);
        box-shadow: 0 0 0 4px rgba(201,168,76,.13);
    }

    .ct-field input:focus + .ct-field-label,
    .ct-field input:not(:placeholder-shown) + .ct-field-label,
    .ct-field textarea:focus + .ct-field-label,
    .ct-field textarea:not(:placeholder-shown) + .ct-field-label {
        top: -10px;
        font-size: 11px;
        color: var(--gold-dk);
        background: var(--white);
        padding: 0 6px;
    }

    .ct-field-label {
        position: absolute;
        left: 18px;
        top: 15px;
        font-size: 14px;
        font-weight: 500;
        color: var(--muted);
        pointer-events: none;
        transition: all .25s var(--ease);
        background: transparent;
        border-radius: 4px;
        line-height: 1;
    }

    .ct-field textarea { resize: vertical; min-height: 130px; padding-top: 16px; }

    /* --- two-col row inside form (Name | Email) --- */
    .ct-field-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    /* --- Submit button --- */
    .ct-form-footer { margin-top: 6px; display: flex; justify-content: center; }

    .ct-btn {
        align-items: center;
        appearance: none;
        font-family: 'Poppins', sans-serif;
        background-color: #b88626;
        border-radius: 50px;
        border-width: 0;
        box-shadow: rgba(160, 120, 48, .4) 0 2px 4px, rgba(160, 120, 48, .3) 0 7px 13px -3px, #b88626 0 -3px 0 inset;
        box-sizing: border-box;
        color: var(--white);
        cursor: pointer;
        display: inline-flex;
        gap: 10px;
        height: 52px;
        justify-content: center;
        line-height: 1;
        overflow: hidden;
        padding-left: 44px;
        padding-right: 44px;
        position: relative;
        text-align: left;
        text-decoration: none;
        transition: box-shadow .15s, transform .15s;
        user-select: none;
        white-space: nowrap;
        will-change: box-shadow, transform;
        font-size: 15.5px;
        font-weight: 600;
    }

    .ct-btn:focus {
        box-shadow: #a07830 0 0 0 1.5px inset, rgba(160, 120, 48, .4) 0 2px 4px, rgba(160, 120, 48, .3) 0 7px 13px -3px, #a07830 0 -3px 0 inset;
    }

    .ct-btn:hover {
        box-shadow: rgba(160, 120, 48, .4) 0 4px 8px, rgba(160, 120, 48, .3) 0 7px 13px -3px, #a07830 0 -3px 0 inset;
        transform: translateY(-2px);
    }

    .ct-btn:active {
        box-shadow: #a07830 0 3px 7px inset;
        transform: translateY(2px);
    }

    .ct-btn span, .ct-btn i { position: relative; z-index: 2; }
    .ct-btn i { transition: transform .35s var(--ease); }
    .ct-btn:hover i { transform: translateX(6px); }

    .ct-status {
        display: none;
        padding: 14px 18px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.55;
        margin-bottom: 20px;
    }

    /* ============================================================
       MAP PANEL
       ============================================================ */
    .ct-map-panel {
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border);
        display: flex;
        flex-direction: column;
        position: relative;
        opacity: 0;
        animation: fadeUp .65s .35s var(--ease) forwards;
        min-height: 480px;
    }

    .ct-map-header {
        background: var(--gold);
        padding: 18px 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .ct-map-header i { font-size: 18px; color: var(--white); }

    .ct-map-header-text { color: var(--white); }
    .ct-map-header-text strong { display: block; font-size: 15px; font-weight: 700; letter-spacing: .3px; }
    .ct-map-header-text span { font-size: 12.5px; opacity: .85; }

    .ct-map-panel iframe {
        flex: 1;
        width: 100%;
        height: 100%;
        border: 0;
        display: block;
        min-height: 420px;
    }

    /* ============================================================
       RESPONSIVE
       ============================================================ */
    @media (max-width: 1024px) {
        .ct-main-grid { grid-template-columns: 1fr; }
        .ct-map-panel { min-height: 360px; }
        .ct-map-panel iframe { min-height: 320px; }
    }

    @media (max-width: 860px) {
        .ct-info-grid { grid-template-columns: 1fr; gap: 16px; }
        .ct-info-strip { margin-top: -40px; }
        .ct-hero { padding: 110px 24px 120px; background-attachment: scroll; }
        .ct-field-row { grid-template-columns: 1fr; gap: 0; }
        .ct-form-card { padding: 32px 24px; }
        .ct-body { padding: 50px 20px 70px; }
    }

    @media (max-width: 560px) {
        .ct-hero h1 { font-size: 28px !important; }
        .ct-info-card { padding: 24px 20px; gap: 16px; }
        .ct-form-card { padding: 28px 18px; }
        .ct-btn { padding: 14px 32px; font-size: 14.5px; }
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(28px); }
        to   { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
<div class="contact-page-wrapper">

    <!-- ============================================================
         HERO BANNER
         ============================================================ -->
    <section class="ct-hero" data-aos="fade-down">
        <div class="ct-hero-inner">
            <h1>Contact Us</h1>
            <!-- <p class="ct-hero-sub">We are here to serve, listen, and walk with you in faith. Reach out anytime.</p> -->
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

    <!-- ============================================================
         INFO CARDS (icon bg removed)
         ============================================================ -->
    <div class="ct-info-strip" data-aos="fade-up">
        <div class="ct-info-grid">

            <!-- Address -->
            <div class="ct-info-card" data-aos="fade-up" data-aos-delay="0">
                <div class="ct-info-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="ct-info-body">
                    <div class="ct-info-label">Visit Us</div>
                    <div class="ct-info-text">
                        Passionist Jyothir Bhavan,<br>
                        Carmelaram, P.O,<br>
                        Bangalore – 560035
                    </div>
                </div>
            </div>

            <!-- Email -->
            <div class="ct-info-card" data-aos="fade-up" data-aos-delay="100">
                <div class="ct-info-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="ct-info-body">
                    <div class="ct-info-label">Email Us</div>
                    <div class="ct-info-text">
                        <a href="mailto:thomviceprovince@gmail.com">thomviceprovince@gmail.com</a>
                        <a href="mailto:indianpassionists@gmail.com">indianpassionists@gmail.com</a>
                    </div>
                </div>
            </div>

            <!-- Phone -->
            <div class="ct-info-card" data-aos="fade-up" data-aos-delay="200">
                <div class="ct-info-icon">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <div class="ct-info-body">
                    <div class="ct-info-label">Call Us</div>
                    <div class="ct-info-text">
                        <a href="tel:+919629564006">+91 96295 64006</a>
                        <span style="font-size: 13px; color: var(--muted); display: block; margin-top: 4px;">Available for enquiries</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- ============================================================
         MAIN: FORM + MAP
         ============================================================ -->
    <section class="ct-body">
        <div class="ct-body-inner">

            <!-- Section heading -->
            <div class="ct-section-head" data-aos="fade-up">
                <div class="ct-section-eyebrow">
                    <span class="se-line"></span>
                    <span class="se-cross">✝</span>
                    Get In Touch
                    <span class="se-cross">✝</span>
                    <span class="se-line"></span>
                </div>
                <h2>Send Us a Message</h2>
                <div class="ct-divider">
                    <span class="cd-bar"></span>
                    <span class="cd-dot"></span>
                    <span class="cd-bar"></span>
                </div>
            </div>

            <div class="ct-main-grid">

                <!-- LEFT: Form -->
                <div class="ct-form-card" data-aos="fade-right">
                    <div class="ct-form-head">
                        <h3>Enquiry Form</h3>
                        
                    </div>

                    <form id="ct-contact-form" method="POST" novalidate>

                        <!-- Name + Email row -->
                        <div class="ct-field-row">
                            <div class="ct-field">
                                <input type="text" id="ct_name" name="name" class="ct-form-input" placeholder=" " required>
                                <label class="ct-field-label" for="ct_name">Full Name</label>
                            </div>
                            <div class="ct-field">
                                <input type="email" id="ct_email" name="email" class="ct-form-input" placeholder=" " required>
                                <label class="ct-field-label" for="ct_email">Email Address</label>
                            </div>
                        </div>

                        <!-- Contact Number -->
                        <div class="ct-field">
                            <input type="tel" id="ct_phone" name="phone" class="ct-form-input" placeholder=" " required>
                            <label class="ct-field-label" for="ct_phone">Contact No</label>
                        </div>

                        <!-- Message -->
                        <div class="ct-field ct-field--textarea">
                            <textarea id="ct_message" name="message" class="ct-form-input" placeholder=" " required></textarea>
                            <label class="ct-field-label" for="ct_message">Your Message</label>
                        </div>

                        <div class="ct-form-footer">
                            <button type="submit" class="ct-btn" id="ct-submit-btn">
                                <span id="ct-btn-text">Send Message</span>
                                <i class="fa-solid fa-paper-plane" id="ct-btn-icon"></i>
                            </button>
                        </div>

                        <!-- Status Message (below submit button) -->
                        <div id="ct-form-status" class="ct-status" style="margin-top:18px;"></div>

                    </form>
                </div>

                <!-- RIGHT: Map -->
                <div class="ct-map-panel" data-aos="fade-left" data-aos-delay="150">
                    <div class="ct-map-header">
                        <i class="fa-solid fa-location-dot"></i>
                        <div class="ct-map-header-text">
                            <strong>Passionist Jyothir Bhavan</strong>
                            <span>Carmelaram, Bangalore – 560035</span>
                        </div>
                    </div>
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3926.381395568112!2d76.1772428!3d10.2292393!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTDCsDEzJzQ1LjMiTiA3NsKwMTAnMzguMSJF!5e0!3m2!1sen!2sin!4v1680000000000!5m2!1sen!2sin"
                        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        title="Passionist Jyothir Bhavan Location">
                    </iframe>
                </div>

            </div>
        </div>
    </section>

</div>
<!-- end contact-page-wrapper -->

<script>
(function() {
    function initContactForm() {
        const form = document.getElementById('ct-contact-form');
        const statusDiv = document.getElementById('ct-form-status');
        const submitBtn = document.getElementById('ct-submit-btn');
        const btnText = document.getElementById('ct-btn-text');
        const btnIcon = document.getElementById('ct-btn-icon');

        if (form && !form.dataset.contactFormInit) {
            form.dataset.contactFormInit = "true";

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                // Clear previous status
                if (statusDiv) {
                    statusDiv.style.display = 'none';
                    statusDiv.className = 'ct-status';
                    statusDiv.innerHTML = '';
                }

                // Simple validation
                const name    = document.getElementById('ct_name')    ? document.getElementById('ct_name').value.trim()    : '';
                const email   = document.getElementById('ct_email')   ? document.getElementById('ct_email').value.trim()   : '';
                const phone   = document.getElementById('ct_phone')   ? document.getElementById('ct_phone').value.trim()   : '';
                const message = document.getElementById('ct_message') ? document.getElementById('ct_message').value.trim() : '';

                if (!name || !email || !phone || !message) {
                    showStatus('All fields are required.', 'error');
                    return;
                }

                // Disable button and show sending state
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.style.opacity = '0.8';
                }
                if (btnText) btnText.textContent = 'Sending...';
                if (btnIcon) btnIcon.className = 'fa-solid fa-spinner fa-spin';

                // Prepare form data
                const formData = new FormData(form);

                // Determine post URL dynamically
                let postUrl = 'pages/contact/send_contact.php';
                if (window.location.pathname.indexOf('/pages/contact/') !== -1) {
                    postUrl = 'send_contact.php';
                }

                fetch(postUrl, {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showStatus(data.message, 'success');
                        form.reset();
                        // Reset floating labels
                        form.querySelectorAll('.ct-form-input').forEach(input => {
                            input.blur();
                        });
                    } else {
                        showStatus(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showStatus('An error occurred. Please try again later.', 'error');
                })
                .finally(() => {
                    // Re-enable button
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.style.opacity = '1';
                    }
                    if (btnText) btnText.textContent = 'Send Message';
                    if (btnIcon) btnIcon.className = 'fa-solid fa-paper-plane';
                });
            });
        }

        function showStatus(message, type) {
            if (!statusDiv) return;
            statusDiv.innerHTML = message;
            statusDiv.style.display = 'block';
            if (type === 'success') {
                statusDiv.style.background = '#e6f4ea';
                statusDiv.style.color = '#137333';
                statusDiv.style.border = '1px solid #c2e7c9';
            } else {
                statusDiv.style.background = '#fce8e6';
                statusDiv.style.color = '#c5221f';
                statusDiv.style.border = '1px solid #fad2cf';
            }
            // Scroll to status message smoothly
            statusDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initContactForm);
    } else {
        initContactForm();
    }
})();
</script>
</body>
</html>