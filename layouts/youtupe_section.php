<?php

/**
 * Church Website - Trending Live & Recent Videos (YouTube Section)
 */
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght=600;700&family=Poppins:wght=300;400;500;600;700&display=swap"
    rel="stylesheet">

<style>
.yt-section {
    --navy: #14213d;
    --navy-deep: #0e1830;
    --gold: #c89b3c;
    --gold-soft: #e3c581;
    --cream: #faf7f0;
    --text-muted: #6b7280;
    --red-live: #e0263c;

    position: relative;
    font-family: 'Poppins', sans-serif;
    background: var(--cream);
    padding: 40px 24px 40px;
    overflow: hidden;
}

.yt-section::before {
    content: "";
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse at top, rgba(20, 33, 61, 0.06), transparent 60%);
    pointer-events: none;
}

.yt-inner {
    max-width: 1320px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

/* ===== HEADER ===== */
.yt-header {
    text-align: center;
    max-width: 720px;
    margin: 0 auto 50px;
}

.yt-eyebrow {
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    letter-spacing: 4px;
    font-weight: 600;
    color: #c9a84c;
    text-transform: uppercase;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    max-width: 100%;
    text-align: center;
    gap: 12px;
}

.yt-eyebrow .cross {
    font-size: 16px;
    font-weight: 400;
    position: relative;
    top: -1px;
    color: #c9a84c;
    flex-shrink: 0;
}

.yt-eyebrow .line {
    width: 60px;
    max-width: 60px;
    flex-shrink: 1;
    height: 1px;
    background: #c9a84c;
    display: inline-block;
}


.yt-header h2 {
    font-family: 'Playfair Display', 'Georgia', serif;
    font-weight: 700;
    font-size: clamp(32px, 4vw, 48px);
    color: #2c1810;
    margin: 10px 0 25px;
    letter-spacing: -0.01em;
}

.yt-header p {
    font-size: 15.5px;
    line-height: 1.7;
    color: var(--text-muted);
    margin: 0;
}
.yt-section .title-rule-separator {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 12px !important;
}

.yt-section .title-rule-separator .bar {
    display: inline-block !important;
    width: 60px !important;
    height: 1px !important;
    background-color: #c9a84c !important;
}

.yt-section .title-rule-separator .dot {
    display: inline-block !important;
    width: 6px !important;
    height: 6px !important;
    transform: rotate(45deg) !important;
    background-color: #c9a84c !important;
}


/* ===== HERO ROW ===== */
.yt-hero-row {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 24px;
    margin-bottom: 56px;
}

/* Live video card */
.yt-live-card {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    min-height: 380px;
    background: var(--navy-deep);
    box-shadow: 0 20px 50px -10px rgba(14, 24, 48, 0.35);
}

.yt-live-card iframe {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    border: none;
    border-radius: 16px;
}

.yt-live-badge {
    position: absolute;
    top: 22px;
    left: 22px;
    z-index: 3;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--red-live);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.5px;
    padding: 7px 14px;
    border-radius: 30px;
}

.yt-live-badge .pulse-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #fff;
    animation: ytPulse 1.4s infinite;
}

@keyframes ytPulse {

    0%,
    100% {
        opacity: 1;
        transform: scale(1);
    }

    50% {
        opacity: 0.4;
        transform: scale(1.3);
    }
}

/* Next live event card / Subscribe block styling */
.yt-event-card {
    background: #fff;
    border-radius: 16px;
    padding: 40px 26px;
    box-shadow: 0 14px 36px -8px rgba(14, 24, 48, 0.12);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.yt-event-top {
    margin-bottom: 25px;
    width: 100%;
}

.yt-event-label {
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 2px;
    font-weight: 600;
    color: var(--text-muted);
    margin-bottom: 8px;
}

.yt-event-name {
    font-family: 'Poppins', sans-serif;
    font-size: 18px;
    font-weight: 250;
    color: var(--navy);
    margin: 0 0 10px;

}

.yt-channel-desc {
    font-size: 15px;
    color: var(--text-muted);
    margin: 0;
    line-height: 1.5;
}

/* Subscribe row - single merged button (icon + text in one line, one card) */
.yt-sub-row {
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Poppins', sans-serif;
}

.yt-sub-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background-color: #b88626;
    border-radius: 24px;
    border-width: 0;
    box-shadow: rgba(45, 35, 66, 0.4) 0 2px 4px,
                rgba(45, 35, 66, 0.3) 0 7px 13px -3px,
                #8a651c 0 -3px 0 inset;
    box-sizing: border-box;
    color: #fff;
    cursor: pointer;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.5px;
    padding: 4px 18px 4px 4px;
    text-decoration: none;
    white-space: nowrap;
    transition: box-shadow .15s, transform .15s, gap .25s ease;
    user-select: none;
    -webkit-user-select: none;
    touch-action: manipulation;
    will-change: box-shadow, transform;
}

.yt-sub-btn:focus {
    box-shadow: #8a651c 0 0 0 1.5px inset,
                rgba(45, 35, 66, 0.4) 0 2px 4px,
                rgba(45, 35, 66, 0.3) 0 7px 13px -3px,
                #8a651c 0 -3px 0 inset;
}

.yt-sub-btn:hover {
    background-color: #a07520;
    transform: translateY(-2px);
    box-shadow: rgba(45, 35, 66, 0.4) 0 4px 8px,
                rgba(45, 35, 66, 0.3) 0 7px 13px -3px,
                #8a651c 0 -3px 0 inset;
}

.yt-sub-btn:active {
    box-shadow: #8a651c 0 3px 7px inset;
    transform: translateY(2px);
}

.yt-sub-icon {
    width: 36px;
    height: 36px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.yt-sub-icon svg {
    width: 16px;
    height: 16px;
    fill: #fff;
}

/* ===== RECENT VIDEOS ===== */
.yt-recent-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
}

.yt-recent-head h4 {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 2px;
    color: var(--navy);
    margin: 0;
}

.yt-recent-head h4::before {
    content: "";
    width: 4px;
    height: 18px;
    background: var(--gold);
    border-radius: 2px;
}

.yt-view-all {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--navy);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: gap 0.2s ease, color 0.2s ease;
}

.yt-view-all:hover {
    color: var(--gold);
    gap: 10px;
}

.yt-video-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 22px;
    margin-bottom: 50px;
}

.yt-video-card {
    background: #fff;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 10px 28px -8px rgba(14, 24, 48, 0.10);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.yt-video-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 18px 36px -8px rgba(14, 24, 48, 0.18);
}

.yt-thumb {
    position: relative;
    height: 170px;
    overflow: hidden;
}

.yt-thumb iframe {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    border: none;
}

.yt-duration {
    position: absolute;
    bottom: 10px;
    right: 10px;
    z-index: 2;
    background: rgba(14, 24, 48, 0.75);
    color: #fff;
    font-size: 11.5px;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 5px;
    pointer-events: none;
}

.yt-video-info {
    padding: 16px 18px 18px;
}

.yt-video-info h5 {
    font-family: 'Playfair Display', serif;
    font-size: 16.5px;
    font-weight: 700;
    color: var(--navy);
    margin: 0 0 4px;
}

.yt-video-info .yt-tag {
    font-size: 12.5px;
    color: var(--gold);
    font-weight: 600;
    margin-bottom: 10px;
    display: block;
}

.yt-video-stats {
    display: flex;
    align-items: center;
    gap: 14px;
    font-size: 12px;
    color: var(--text-muted);
    padding-top: 10px;
    border-top: 1px solid #f0eee8;
}

.yt-video-stats span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.yt-video-stats svg {
    width: 12px;
    height: 12px;
    stroke: var(--text-muted);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 1024px) {
    .yt-hero-row {
        grid-template-columns: 1fr;
    }

    .yt-video-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .yt-eyebrow {
        font-size: 12px;
        letter-spacing: 2.5px;
        gap: 8px;
    }

    .yt-eyebrow .line {
        width: 35px;
    }
}

@media (max-width: 640px) {
    .yt-section {
        padding: 60px 16px 50px;
    }

    .yt-video-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .yt-eyebrow {
        font-size: 11px;
        letter-spacing: 1.5px;
        gap: 6px;
    }

    .yt-eyebrow .line {
        width: 20px;
    }

    .yt-eyebrow .cross {
        font-size: 13px;
    }
}
</style>

<section class="yt-section">
    <div class="yt-inner">

        <!-- Header -->
        <div class="yt-header" data-aos="fade-up">
         <div class="yt-eyebrow">
                <span class="line"></span><span class="cross">†</span> REFLECTIONS <span class="cross">†</span><span class="line"></span>
            </div>
            <h2>Worship &amp; Reflections</h2>
            <div class="title-rule-separator">
                            <span class="bar"></span>
                            <span class="dot"></span>
                            <span class="bar"></span>
            </div>
        </div>

        <!-- Hero row: Live video + New Subscription block -->
        <div class="yt-hero-row">

            <!-- Live Card Viewport -->
            <div class="yt-live-card" data-aos="fade-right">
                <iframe width="560" height="315" src="https://www.youtube.com/embed/Nw5vssjyWho?si=rIt1JIS8W7Eh8NYv" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                <div class="yt-live-badge">
                    <span class="pulse-dot"></span> LIVE
                </div>
            </div>

            <!-- Restructured Subscription Box Module -->
            <div class="yt-event-card" data-aos="fade-left">

                <!-- Marketing Text Blocks -->
                <div class="yt-event-top">
                    <p class="yt-event-name">Watch, reflect, and grow in faith through our weekly Catholic Sunday Reflections, inspired by the Word of God.</p>
                </div>

                <!-- Subscribe button: icon + text merged in one line, one card -->
                <div class="yt-sub-row">
                    <a href="https://www.youtube.com/@passionistsindia1541?sub_confirmation=1" target="_blank"
                        rel="noopener" class="yt-sub-btn">
                        <span class="yt-sub-icon">
                            <svg viewBox="0 0 24 24">
                                <path
                                    d="M22.5 7.2c-.3-1.1-1.1-1.9-2.2-2.2C18.4 4.5 12 4.5 12 4.5s-6.4 0-8.3.5c-1.1.3-1.9 1.1-2.2 2.2C1 9.1 1 12 1 12s0 2.9.5 4.8c.3 1.1 1.1 1.9 2.2 2.2 1.9.5 8.3.5 8.3.5s6.4 0 8.3-.5c1.1-.3 1.9-1.1 2.2-2.2.5-1.9.5-4.8.5-4.8s0-2.9-.5-4.8zM9.8 15.3V8.7l6 3.3-6 3.3z" />
                            </svg>
                        </span>
                        Click Here
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent videos grid context row -->
        <div class="yt-recent-head" data-aos="fade-up">
            <h4>RECENT VIDEOS</h4>
            <a href="https://www.youtube.com/@passionistsindia1541" target="_blank" class="yt-view-all">VIEW ALL
                &rarr;</a>
        </div>

        <div class="yt-video-grid">
            <?php
            $videos = [
                [
                    'embed_id'  => '6qV3mvVdlAU',
                    'duration'  => '',
                    'title'     => 'Sunday Reflection',
                    'tag'       => 'Reflection',
                    'date'      => '20 Sep 2026',
                    'views'     => '',
                ],
                [
                    'embed_id'  => 'EOQpOzqPuM8',
                    'duration'  => '',
                    'title'     => 'Sunday Reflection',
                    'tag'       => 'Reflection',
                    'date'      => '13 Sep 2026',
                    'views'     => '',
                ],
                [
                    'embed_id'  => 'UqHCF9wW0Do',
                    'duration'  => '',
                    'title'     => 'Sunday Reflection',
                    'tag'       => 'Reflection',
                    'date'      => '12 Sep 2026',
                    'views'     => '',
                ],
                [
                    'embed_id'  => '5nqputjpnXY',
                    'duration'  => '',
                    'title'     => 'Sunday Reflection',
                    'tag'       => 'Reflection',
                    'date'      => '11 Sep 2026',
                    'views'     => '',
                ],
            ];
            $delay = 0;
            foreach ($videos as $video) :
                $embed_url = 'https://www.youtube.com/embed/' . htmlspecialchars($video['embed_id']);
            ?>
            <div class="yt-video-card" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                <div class="yt-thumb">
                    <iframe src="<?php echo $embed_url; ?>" title="<?php echo htmlspecialchars($video['title']); ?>"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen loading="lazy"></iframe>
                    <span class="yt-duration"><?php echo htmlspecialchars($video['duration']); ?></span>
                </div>
                <div class="yt-video-info">
                    <h5><?php echo htmlspecialchars($video['title']); ?></h5>
                    <span class="yt-tag"><?php echo htmlspecialchars($video['tag']); ?></span>
                    <div class="yt-video-stats">
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                            <?php echo htmlspecialchars($video['date']); ?>
                        </span>
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <?php echo htmlspecialchars($video['views']); ?>
                        </span>
                    </div>
                </div>
            </div>
            <?php 
                $delay += 100;
            endforeach; 
            ?>
        </div>

    </div>
</section>