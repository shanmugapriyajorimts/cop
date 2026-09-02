<?php
/**
 * Template Name: Prayer Requests
 * Description: Share your prayer intentions with the Passionist community
 */
 // Include your theme's header

?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,500&family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* ============================================================
   ROOT VARIABLES & BASICS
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
    --shadow-soft: 0 20px 60px rgba(44, 24, 16, 0.06);
    --shadow-hover: 0 30px 80px rgba(44, 24, 16, 0.12);
    --transition-smooth: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}

.prayer-wrapper {
    font-family: 'Poppins', sans-serif;
    background-color: var(--vp-white);
    color: var(--vp-dark-text);
    overflow: visible;
    line-height: 1.6;
}

.prayer-wrapper h1,
.prayer-wrapper h2,
.prayer-wrapper h3 {
    font-family: 'Playfair Display', serif;
}

/* ============================================================
   REAL-TIME TITLE BANNER DESIGN (Clean, Non-image Luxury)
   ============================================================ */
.title-banner {

    padding: 80px 0;
    text-align: center;
    border-bottom: 1px solid rgba(201, 164, 92, 0.2);
    position: relative;
}

.title-banner::after {
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    background: var(--vp-brown-deep);
    color: var(--vp-gold);
    width: 30px;
    height: 30px;
    line-height: 28px;
    border-radius: 50%;
    border: 1px solid var(--vp-gold);
    font-size: 14px;
    z-index: 2;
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
   MAIN CONTENT & MODERN IMAGE DESIGN
   ============================================================ */
.prayer-content {
    padding: 40px 0 70px;
    background: var(--vp-white);
}

.prayer-content .container {
    max-width: 960px;
    margin: 0 auto;
    padding: 0 24px;
}

.section-header {
    text-align: center;
    margin-bottom: 50px;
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
    margin-bottom: 12px;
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
    font-size: 40px;
    color: var(--vp-brown-deep);
    font-weight: 800;
    margin-bottom: 14px;
    letter-spacing: -0.5px;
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

/* Content block with advanced image wrapping */
.prayer-grid {
    display: block;
    overflow: hidden;
    margin-bottom: 40px;
}

/* MODERNIZED PRAYER IMAGE CONTAINER */
.prayer-image-container {
    float: right;
    margin: 10px 0 30px 40px;
    position: relative;
    max-width: 380px;
    width: 42%;
    height: auto;
    z-index: 5;
}

/* Stylized glowing background border */
.prayer-image-container::before {
    content: '';
    position: absolute;
    top: -10px;
    left: -10px;
    right: 10px;
    bottom: 10px;
    /* border: 1px solid var(--vp-gold); */
    border-radius: 10px;
    z-index: -1;
    transition: var(--transition-smooth);
}

.prayer-image-container:hover::before {
    transform: translate(5px, 5px);
    background: rgba(201, 164, 92, 0.05);
}

.prayer-image-inner {
    width: 100%;
    height: auto;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 15px 45px rgba(44, 24, 16, 0.15);
    background: var(--vp-cream-bg);
}

.prayer-image-inner img {
    width: 100%;
    height: auto;
    display: block;
    transition: var(--transition-smooth);
}

.prayer-image-container:hover .prayer-image-inner img {
    transform: scale(1.04);
}

.prayer-content .content-text {
    font-size: 17px;
    line-height: 1.9;
    color: var(--vp-gray-text);
}

.prayer-content .content-text p {
    margin-bottom: 24px;
    text-align: justify;
}

.prayer-content .content-text strong {
    color: var(--vp-brown-deep);
    font-size: 20px;
    font-family: 'Playfair Display', serif;
    display: block;
    margin-bottom: 10px;
}

/* ----- SCRIPTURE BOX ----- */
.scripture-box {
    background: var(--vp-cream-bg);
    border-radius: 20px;
    padding: 40px 45px;
    margin: 40px 0;
    border-left: 5px solid var(--vp-gold);
    text-align: center;
    box-shadow: var(--shadow-soft);
    clear: both;
    position: relative;
}

.scripture-box .scripture-icon {
    font-size: 1.8rem;
    color: var(--vp-gold);
    margin-bottom: 12px;
}

.scripture-box .scripture-text {
    font-size: 22px;
    font-style: italic;
    color: var(--vp-brown-deep);
    font-weight: 500;
    line-height: 1.7;
    font-family: 'Playfair Display', serif;
}

.scripture-box .scripture-ref {
    display: block;
    font-size: 14px;
    font-style: normal;
    font-weight: 700;
    color: var(--vp-gold);
    margin-top: 12px;
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* ----- BLESSING BOX ----- */
.blessing-box {
    background: var(--vp-white);
    border-radius: 20px;
    padding: 35px 40px;
    margin-top: 35px;
    border: 1px dashed rgba(201, 164, 92, 0.4);
    text-align: center;
    box-shadow: var(--shadow-soft);
}

.blessing-box i {
    color: var(--vp-gold);
    font-size: 1.8rem;
    margin-bottom: 12px;
}

.blessing-box p {
    font-size: 19px;
    color: var(--vp-brown-deep);
    font-weight: 500;
    margin: 0;
    font-family: 'Playfair Display', serif;
}

/* ============================================================
   PRAYER REQUEST FORM
   ============================================================ */
.prayer-form-section {
    background: var(--vp-cream-bg);
    padding: 20px 0;
    

}

.prayer-form-section .container {
    max-width: 760px;
    margin: 0 auto;
    padding: 0 24px;
}

.prayer-form {
    background: var(--vp-white);
    padding: 50px;
    border-radius: 24px;
    box-shadow: var(--shadow-soft);
    border: 1px solid rgba(201, 164, 92, 0.1);
    text-align: center;
}

.prayer-form .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.prayer-form .form-group {
    margin-bottom: 26px;
    text-align: left;
}

.prayer-form label {
    display: block;
    font-weight: 600;
    font-size: 14px;
    color: var(--vp-brown-deep);
    margin-bottom: 8px;
    letter-spacing: 0.3px;
}

.prayer-form label .required {
    color: #c0392b;
    margin-left: 4px;
}

.prayer-form input[type="text"],
.prayer-form input[type="email"],
.prayer-form input[type="tel"],
.prayer-form textarea {
    width: 100%;
    padding: 15px 20px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 15px;
    font-family: 'Poppins', sans-serif;
    transition: var(--transition-smooth);
    background: #fafafa;
    color: var(--vp-dark-text);
}

.prayer-form textarea {
    resize: vertical;
    min-height: 140px;
}

.prayer-form input:focus,
.prayer-form textarea:focus {
    border-color: var(--vp-gold);
    outline: none;
    box-shadow: 0 0 0 4px rgba(201, 164, 92, 0.12);
    background: #fff;
}

/* ── Validation Styles ── */
.prayer-form .field-error {
    border-color: #e53e3e !important;
    box-shadow: 0 0 0 4px rgba(229, 62, 62, 0.12) !important;
    background: #fff8f8 !important;
    animation: shakeInput 0.35s ease;
}

@keyframes shakeInput {
    0%, 100% { transform: translateX(0); }
    20%       { transform: translateX(-6px); }
    40%       { transform: translateX(6px); }
    60%       { transform: translateX(-4px); }
    80%       { transform: translateX(4px); }
}

.prayer-form .error-msg {
    display: block;
    color: #e53e3e;
    font-size: 12px;
    margin-top: 5px;
    font-weight: 500;
    letter-spacing: 0.2px;
    animation: fadeInMsg 0.2s ease;
}

@keyframes fadeInMsg {
    from { opacity: 0; transform: translateY(-4px); }
    to   { opacity: 1; transform: translateY(0); }
}

.prayer-form .field-success {
    border-color: #38a169 !important;
    box-shadow: 0 0 0 4px rgba(56, 161, 105, 0.1) !important;
}

.prayer-form .btn-submit {
    /* width: 50%; */
    background-color: #b88626;
    color: #fff;
    padding: 15px 32px;
    border: 0;
    border-radius: 50px;
    font-size: 15px;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    cursor: pointer;
    box-sizing: border-box;
    box-shadow: rgba(45, 35, 66, 0.4) 0 2px 4px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #8a651c 0 -3px 0 inset;
    transition: box-shadow 0.15s, transform 0.15s;
    justify-content: center;
    display: inline-flex;
    align-items: center;
    line-height: 1;
    letter-spacing: 0.5px;
    margin: 0 auto;
}

.prayer-form .btn-submit:hover {
    box-shadow: rgba(44, 24, 16, 0.4) 0 4px 8px, rgba(44, 24, 16, 0.3) 0 7px 13px -3px, var(--vp-gold-light) 0 -3px 0 inset;
    transform: translateY(-2px);
}

.prayer-form .btn-submit:active {
    box-shadow: var(--vp-gold-light) 0 3px 7px inset;
    transform: translateY(2px);
}

/* ============================================================
   REAL-TIME FOOTER CTA DESIGN (Minimalist & Corporate Luxe)
   ============================================================ */
.prayer-cta {
    background: var(--vp-white);
    padding: 80px 0;
    text-align: center;
    border-top: 1px solid rgba(201, 164, 92, 0.15);
}

.prayer-cta .container {
    max-width: 800px;
    margin: 0 auto;
    padding: 0 20px;
}

.prayer-cta h3 {
    font-size: 34px;
    font-weight: 700;
    color: var(--vp-brown-deep);
    margin-bottom: 14px;
}

.prayer-cta p {
    font-size: 17px;
    color: var(--vp-gray-text);
    line-height: 1.8;
    margin-bottom: 30px;
}

.prayer-cta .btn-contact {
    display: inline-block;
    background: transparent;
    color: var(--vp-brown-deep);
    border: 2px solid var(--vp-brown-deep);
    padding: 14px 44px;
    border-radius: 50px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    letter-spacing: 0.5px;
    transition: var(--transition-smooth);
    font-family: 'Poppins', sans-serif;
    cursor: pointer;
}

.prayer-cta .btn-contact:hover {
    background: var(--vp-brown-deep);
    color: var(--vp-white);
    transform: translateY(-2px);
}

.prayer-cta .btn-contact i {
    margin-right: 10px;
}

.meta-contacts {
    margin-top: 35px;
    padding-top: 25px;
    border-top: 1px solid rgba(201, 164, 92, 0.15);
    display: inline-flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 25px;
    font-size: 15px;
    color: var(--vp-dark-text);
    font-weight: 500;
}

.meta-contacts span i {
    color: var(--vp-gold);
    margin-right: 8px;
}

/* ============================================================
   RESPONSIVE DESIGN BREAKPOINTS
   ============================================================ */
@media (max-width: 991px) {
    .section-header h2 {
        font-size: 36px;
    }

    .title-banner h1 {
        font-size: 38px;
    }

    .prayer-image-container {
        max-width: 320px;
        width: 40%;
        margin-left: 25px;
    }
}

@media (max-width: 768px) {
    .title-banner {
        padding: 50px 0;
    }

    .title-banner h1 {
        font-size: 30px;
    }

    .section-header h2 {
        font-size: 30px;
    }

    .prayer-content {
        padding: 50px 0 20px;
    }

    .prayer-content .container,
    .prayer-form-section .container {
        padding: 0 16px;
    }

    /* Turn floating image stack into centered item block for small displays */
    .prayer-image-container {
        float: none;
        margin: 0 auto 25px;
        max-width: 100%;
        width: 100%;
    }

    .prayer-content .content-text p {
        text-align: left;
    }

    .scripture-box {
        padding: 24px 20px;
    }

    .scripture-box .scripture-text {
        font-size: 18px;
    }

    .prayer-form {
        padding: 30px 20px;
        border-radius: 16px;
    }

    .prayer-form .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .prayer-form .form-group {
        margin-bottom: 20px;
    }

    .prayer-form input[type="text"],
    .prayer-form input[type="email"],
    .prayer-form input[type="tel"],
    .prayer-form textarea {
        font-size: 16px; /* Prevents auto-zoom on iOS */
        padding: 13px 16px;
        border-radius: 10px;
    }

    .prayer-form .btn-submit {
        width: 100%;
        min-height: 48px;
        font-size: 16px;
    }

    .prayer-form-section {
        padding: 50px 0;
    }

    .prayer-cta h3 {
        font-size: 26px;
    }
}

@media (max-width: 480px) {
    .title-banner h1 {
        font-size: 24px;
    }

    .section-header h2 {
        font-size: 24px;
    }

    .scripture-box .scripture-text {
        font-size: 16px;
    }

    .blessing-box p {
        font-size: 15px;
    }

    .prayer-form {
        padding: 22px 16px;
    }

    .prayer-form label {
        font-size: 13px;
    }

    .meta-contacts {
        flex-direction: column;
        gap: 10px;
        align-items: center;
    }
}
</style>

<div class="prayer-wrapper">

    <section class="title-banner" data-aos="fade-down">
        <div class="container-fluid">
            <h1>Prayer <span class="gold-text">Requests</span></h1>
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

    <section class="prayer-content">
        <div class="container">

            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Share Your Intention
                    <span class="cross">†</span>
                    <span class="line"></span>
                </div>
                <h2>Prayer Requests</h2>
                <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
            </div>

            <div class="prayer-grid">
                <div class="prayer-image-container" data-aos="fade-right">
                    <div class="prayer-image-inner">
                        <img src="../../assets/images/services/prayer.png" alt="Prayer Intentions" width="260"
                            height="320" loading="lazy">
                    </div>
                </div>

                <div class="content-text" data-aos="fade-left" data-aos-delay="150">
                    <p><strong>Share Your Prayer Intention. </strong></p>
                    <p>We believe in the power of prayer and God's loving presence in every moment of life. The
                        Congregation of the Passion of Jesus Christ (Passionists), will gladly remember your intentions
                        in our daily prayers and Eucharistic celebrations.</p>
                    <p>Whether you seek prayers for healing, peace, guidance, thanksgiving, or a special need, we invite
                        you to share your prayer request with us.
                    </p>
                    <p><strong>“Come to me, all you who labor and are burdened, and I will give you rest.” - Matthew 11:28</strong></p>
                     <p>May God's blessings and peace be with you always.</p>
            </div>
        </div>
    </section>

    <section class="prayer-form-section">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="eyebrow">
                    <span class="line"></span>
                    <span class="cross">†</span>
                    Submit Your Request
                    <span class="cross">†</span>
                    <span class="line"></span>
                    
                </div>
                <h2>Send Us Your Prayer Intention</h2>
                 <div class="divider">
                    <span class="bar"></span>
                    <span class="dot"></span>
                    <span class="bar"></span>
                </div>
                <p class="sub"
                    style="font-size:16px; color:var(--vp-gray-text); max-width:640px; margin:0 auto 20px; line-height:1.7;">
                    Fill in the form below and our community will remember your intention in our daily prayers.
                </p>
               
            </div>

            <div class="prayer-form" data-aos="fade-up" data-aos-delay="100">
                <form id="prayer-request-form" method="post" action="#">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name <span class="required">*</span></label>
                            <input type="text" id="name" name="name" placeholder="Your full name" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number <span class="required">*</span></label>
                            <input type="tel" id="phone" name="phone" placeholder="Your phone number" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" placeholder="Your email address" required>
                    </div>
                    <div class="form-group">
                        <label for="intention">Your Prayer Intention <span class="required">*</span></label>
                        <textarea id="intention" name="intention"
                            placeholder="Write your prayer requests or intentions here..." required></textarea>
                    </div>
                    <button type="submit" class="btn-submit">Submit Prayer Request</button>

                    <!-- Status Message (below submit button) -->
                    <div id="prayer-form-status" style="display:none; padding: 16px; margin-top: 20px; border-radius: 8px; font-weight: 500; font-family: 'Poppins', sans-serif;"></div>

                </form>
            </div>
        </div>
    </section>


</div>

<script>
  (function() {

    /* ── Validation helpers ── */
    function showError(input, msg) {
      input.classList.remove('field-success');
      input.classList.add('field-error');
      // Remove existing msg first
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

    function validateName(input) {
      const v = input.value.trim();
      if (!v) { showError(input, 'Full name is required.'); return false; }
      if (v.length < 2) { showError(input, 'Name must be at least 2 characters.'); return false; }
      if (!/^[a-zA-Z\s.'-]+$/.test(v)) { showError(input, 'Name should contain only letters.'); return false; }
      clearError(input); return true;
    }

    function validatePhone(input) {
      const v = input.value.trim();
      if (!v) { showError(input, 'Phone number is required.'); return false; }
      if (!/^[+]?[0-9]{7,15}$/.test(v.replace(/\s/g, ''))) { showError(input, 'Enter a valid phone number (7–15 digits).'); return false; }
      clearError(input); return true;
    }

    function validateEmail(input) {
      const v = input.value.trim();
      if (!v) { showError(input, 'Email address is required.'); return false; }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) { showError(input, 'Enter a valid email address.'); return false; }
      clearError(input); return true;
    }

    function validateTextarea(input, label, min) {
      const v = input.value.trim();
      if (!v) { showError(input, label + ' is required.'); return false; }
      if (v.length < min) { showError(input, label + ' must be at least ' + min + ' characters.'); return false; }
      clearError(input); return true;
    }

    /* ── Init ── */
    function initForm() {
      const form = document.getElementById('prayer-request-form');
      const statusDiv = document.getElementById('prayer-form-status');
      if (!form || !statusDiv) return;

      const nameInput      = document.getElementById('name');
      const phoneInput     = document.getElementById('phone');
      const emailInput     = document.getElementById('email');
      const intentionInput = document.getElementById('intention');
      const submitBtn      = form.querySelector('.btn-submit');

      // Real-time validation on blur
      nameInput.addEventListener('blur',      () => validateName(nameInput));
      phoneInput.addEventListener('blur',     () => validatePhone(phoneInput));
      emailInput.addEventListener('blur',     () => validateEmail(emailInput));
      intentionInput.addEventListener('blur', () => validateTextarea(intentionInput, 'Prayer intention', 10));

      // Clear error on input
      [nameInput, phoneInput, emailInput, intentionInput].forEach(function(el) {
        el.addEventListener('input', function() {
          el.classList.remove('field-error');
          const old = el.parentElement.querySelector('.error-msg');
          if (old) old.remove();
        });
      });

      form.addEventListener('submit', function(e) {
        e.preventDefault();
        statusDiv.style.display = 'none';
        statusDiv.innerHTML = '';

        // Run all validations
        const v1 = validateName(nameInput);
        const v2 = validatePhone(phoneInput);
        const v3 = validateEmail(emailInput);
        const v4 = validateTextarea(intentionInput, 'Prayer intention', 10);

        if (!v1 || !v2 || !v3 || !v4) {
          // Scroll to first error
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

        fetch('pages/pastoral_services/send_prayreq.php', {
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
            [nameInput, phoneInput, emailInput, intentionInput].forEach(el => el.classList.remove('field-success'));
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

<?php 
// Include your theme's footer

?>