<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Our Leadership · Passionist</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,500&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { background: #fbfaf7; }

    :root {
      --lead-cream: #fbfaf7;
      --lead-brown: #2c1810;
      --lead-gold: #c9a45c;
      --lead-gold-light: #e0cfb0;
      --text-muted: #5c5043;
      --shadow-soft: 0 4px 20px rgba(44, 24, 16, 0.04);
      --shadow-premium: 0 16px 36px rgba(44, 24, 16, 0.08);
      --border-subtle: 1px solid rgba(201, 164, 92, 0.25);
    }

    .leadership-section {
      position: relative;
      background: var(--lead-cream);
      font-family: 'Poppins', sans-serif;
      color: var(--lead-brown);
      padding: 50px 24px;
      overflow: hidden;
    }

    .leadership-section h1,
    .leadership-section h2,
    .leadership-section h3 {
      font-family: 'Playfair Display', serif;
    }

    .leadership-header {
      text-align: center;
      max-width: 800px;
      margin: 0 auto 50px;
    }

    .leadership-eyebrow {
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        letter-spacing: 4px;
        font-weight: 600;
        color: #c9a84c;
        text-transform: uppercase;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        max-width: 100%;
        text-align: center;
        gap: 12px;
    }

    .leadership-eyebrow .cross {
      font-size: 16px;
      color: #c9a84c;
      font-weight: 400;
      line-height: 1;
      flex-shrink: 0;
    }

    .leadership-eyebrow .line {
      width: 60px;
      max-width: 60px;
      flex-shrink: 1;
      height: 1px;
      background: #c9a84c;
      display: inline-block;
    }

    .leadership-header h2 {
      font-size: clamp(34px, 5vw, 48px);
      font-weight: 700;
      line-height: 1.2;
      margin-bottom: 16px;
      letter-spacing: -0.01em;
      color: var(--lead-brown);
    }

    .leadership-section .title-rule {
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 16px !important;
    }

    .leadership-section .title-rule .bar {
      display: inline-block !important;
      width: 60px !important;
      height: 2.5px !important;
      background-color: #c9a84c !important;
      border-radius: 2px !important;
    }

    .leadership-section .title-rule .dot {
      display: inline-block !important;
      width: 6px !important;
      height: 6px !important;
      transform: rotate(45deg) !important;
      background-color: #c9a84c !important;
    }

    /* ---------- TWO IMAGES SIDE BY SIDE ---------- */
    .leadership-row {
      max-width: 1100px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 320px 1fr;
      gap: 30px;
      align-items: stretch;
    }

    .leadership-col {
      display: flex;
      flex-direction: column;
      background: #ffffff;
      border-radius: 8px;
      border: 1px solid rgba(201, 164, 92, 0.25);
      box-shadow: var(--shadow-soft);
      transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.3s ease;
      overflow: hidden;
      height: 100%;
    }

    .leadership-col:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-premium);
      border-color: var(--lead-gold);
    }

    .leadership-col .image-wrap {
      width: 100%;
      overflow: hidden;
      background: #fcfbfa;
      position: relative;
      flex: 1 1 auto;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 380px;
    }

    .leadership-col .image-wrap::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, transparent 60%, rgba(44, 24, 16, 0.03) 100%);
      pointer-events: none;
    }

    .leadership-col .image-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .leadership-col:hover .image-wrap img {
      transform: scale(1.03);
    }

    .leadership-col .image-wrap img.contain {
      object-fit: cover;
      /* padding: 24px; */
      background: #fcfbfa;
      display: block;
    }

    .leadership-col .col-label {
      padding: 22px 20px;
      text-align: center;
      border-top: 1px solid rgba(201, 164, 92, 0.2);
      background: #f7ecdc;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      min-height: 90px;
    }

    .leadership-col .col-label .col-role {
      font-size: 12px;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: #2c1810;
      font-weight: 700;
      margin-bottom: 4px;
    }

    .leadership-col .col-label h3 {
      font-size: 16px;
      font-weight: 600;
      color: #000000;
      line-height: 1.3;
    }

    @media (max-width: 768px) {
      .leadership-section {
        padding: 40px 16px;
      }
      .leadership-row {
        grid-template-columns: 1fr;
        gap: 20px;
      }
      .leadership-col .image-wrap {
        min-height: 0;
        height: auto;
        aspect-ratio: 4 / 5;
      }
      .leadership-col .col-label {
        padding: 18px 16px;
        min-height: auto;
      }
    }

    @media (max-width: 480px) {
      .leadership-col .image-wrap {
        aspect-ratio: 1 / 0;
      }
    }

    /* ---------- MISSION STATEMENT ---------- */
    .mission-container {
      max-width: 1100px;
      margin: 50px auto 0;
      padding: 0;
    }

    .mission-content {
      width: 100%;
      max-width: 860px;
      margin: 0 auto;
      text-align: center;
      padding: 0 20px;
    }

    .mission-eyebrow {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 14px;
      color: var(--lead-gold);
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 4px;
      text-transform: uppercase;
    }

    .mission-eyebrow .cross {
      font-size: 16px;
      line-height: 1;
    }

    .mission-content h3 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(28px, 4vw, 36px);
      font-weight: 700;
      line-height: 1.25;
      color: var(--lead-brown);
      margin-bottom: 18px;
    }

    .mission-content .rule {
      width: 60px;
      height: 2px;
      background: var(--lead-gold);
      margin: 0 auto 24px;
    }

    .mission-content p {
      font-size: 16px;
      line-height: 1.8;
      color: var(--text-muted);
      text-align: center;
      margin-bottom: 16px;
    }

    .mission-content p:last-child {
      margin-bottom: 0;
    }

    @media (max-width: 768px) {
      .mission-container {
        margin-top: 50px;
      }
      .mission-content h3 {
        font-size: 24px;
      }
      .mission-content p {
        font-size: 15px;
      }
      .leadership-eyebrow {
        font-size: 12px;
        letter-spacing: 2.5px;
        gap: 8px;
      }
      .leadership-eyebrow .line {
        width: 35px;
      }
    }

    @media (max-width: 480px) {
      .leadership-eyebrow {
        font-size: 11px;
        letter-spacing: 1.5px;
        gap: 6px;
      }
      .leadership-eyebrow .line {
        width: 20px;
      }
      .leadership-eyebrow .cross {
        font-size: 13px;
      }
    }
  </style>
</head>
<body>
<section class="leadership-section">

    <!-- Header -->
    <div class="leadership-header" data-aos="fade-up">
        <div class="leadership-eyebrow">
            <span class="line"></span><span class="cross">†</span> MEET OUR LEADERS <span class="cross">†</span><span class="line"></span>
        </div>

        <h2>Our Leadership</h2>

        <div class="title-rule">
            <span class="bar"></span>
            <span class="dot"></span>
            <span class="bar"></span>
        </div>
    </div>

    <!-- Leadership Images -->
    <div class="leadership-row">

        <!-- Vice Provincial (Passionist priest - "fashion design image") -->
        <div class="leadership-col vice" data-aos="fade-right">
            <div class="image-wrap">
                <img src="assets/images/welcome/viceprovincial.jpg"
                     alt="Vice Provincial – Fr. Maria Edwin Jenish C.P.">
            </div>

            <div class="col-label">
                <div class="col-role">Vice Provincial</div>
                <h3>Very Rev. Fr. Maria Edwin Jenish, C.P.</h3>
            </div>
        </div>

        <!-- Leadership Council (group photo - "leadership image") -->
        <div class="leadership-col" data-aos="fade-left">
            <div class="image-wrap">
                <img class="contain"
                     src="assets/media/mission/leadership.jpg"
                     alt="Passionist Leadership Council India">
            </div>

            <!-- Label section removed entirely per user request -->
        </div>

    </div>

    <!-- Mission Section -->
    <div class="mission-container">
        <div class="mission-content" data-aos="fade-up">
            <h3>Shepherding with Faith, Purpose &amp; Compassion</h3>
            <div class="rule"></div>
            <p>
                Guided by dedicated priests and brothers committed to the Passionist
                charism and mission in India, our leadership assembly ensures that
                our expanding ministries remain anchored deeply to the memory of
                the Passion of Christ.
            </p>

            <p>
                By guiding our communities with spiritual wisdom and administrative
                integrity, they empower our brothers and partners across India to
                serve the broken-hearted effectively through proactive pastoral
                governance and community discernment.
            </p>
        </div>
    </div>
</section>
</body>
</html>