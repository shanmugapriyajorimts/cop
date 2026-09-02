<?php
/**
 * Section: Passionist Retreat Ministry
 * Placement: Between "Our Ministries Across India" and "Pastoral Services"
 * Behaviour: Left and right columns both show full content inside cards.
 */
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">

<style>
:root {
    --church-cream: #faf6ef;
    --church-heading: #2b2016;
    --church-body: #5c5245;
    --church-gold: #ca8a0a;
    --church-gold-hover: #a76f08;
    --church-rule: #cfc4b0;
    --church-gold-section: #b88626;
}

.retreat-ministry-section {
    position: relative;
    padding: 50px 0 0 0;
    background: #c1a97a;
}

.retreat-body-wrapper {
    background: #c1a97a;
    padding: 0px 40px 40px 20px;
}

@media (max-width: 768px) {
    .retreat-body-wrapper {
        padding: 40px 0;
    }
}

.retreat-ministry-layout {
    max-width: 2000px;
    margin: 0 auto;
}

.retreat-ministry-header {
    text-align: center;
    margin-bottom: 20px;
    padding: 0 15px;
}

.retreat-ministry-eyebrow {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    max-width: 100%;
    text-align: center;
    gap: 12px;
    color: #855503;
    font-weight: 600;
    letter-spacing: 4px;
    font-size: 14px;
    text-transform: uppercase;
    margin-bottom: 16px;
}

.retreat-ministry-eyebrow .cross {
    font-size: 16px;
    font-weight: 400;
    color: #855503;
    position: relative;
    top: -1px;
    flex-shrink: 0;
}

.retreat-ministry-eyebrow .line {
    width: 60px;
    max-width: 60px;
    flex-shrink: 1;
    height: 1px;
    background: #855503;
    display: inline-block;
}

.retreat-ministry-header h2 {
    font-family: 'Playfair Display', 'Georgia', serif;
    font-size: clamp(32px, 4vw, 46px);
    font-weight: 700;
    color:#2a1a0f;
    line-height: 1.2;
    margin-bottom: 10px;
    letter-spacing: -0.5px;
}

.retreat-ministry-subtitle {
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    letter-spacing: 1px;
    color: #27231d;
    margin-bottom: 15px;
}

.retreat-ministry-header .title-rule-separator {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 12px !important;
}

.retreat-ministry-header .title-rule-separator .bar {
    display: inline-block !important;
    width: 50px !important;
    height: 1px !important;
    background-color: #855503 !important;
}

.retreat-ministry-header .title-rule-separator .dot {
    display: inline-block !important;
    width: 6px !important;
    height: 6px !important;
    transform: rotate(45deg) !important;
    background-color: #855503 !important;
}

.retreat-ministry-columns {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    align-items: stretch;
}

.retreat-col-eyebrow {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
}

.retreat-col-eyebrow .line {
    width: 20px;
    height: 1px;
    background: var(--church-gold);
}

.retreat-col-eyebrow span.label {
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    letter-spacing: 3px;
    color: var(--church-gold);
    font-weight: 600;
    text-transform: uppercase;
    padding-top: 5px;
}

.retreat-col h2 {
    font-family: 'Playfair Display', 'Georgia', serif;
    font-size: 24px;
    font-weight: 400;
    color: var(--church-heading);
    margin: 0 0 16px;
    line-height: 1.25;
    border-bottom: 1px solid var(--church-gold);
    padding-bottom: 10px;
}

.retreat-col p {
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    line-height: 1.8;
    color: var(--church-body);
    margin: 0 0 14px;
    text-align: justify;
}

.retreat-col h3 {
    font-family: 'Playfair Display', 'Georgia', serif;
    font-size: 20px;
    color: var(--church-heading);
    margin: 22px 0 16px;
    border-bottom: 1px solid var(--church-gold);
    padding-bottom: 10px;
}

.retreat-col h4 {
    font-family: 'Poppins', sans-serif;
    font-weight: 400;
    color: #b88626;
    font-size: 15px;
    margin: 16px 0 6px;
}

.quotes-wrap {
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    margin-top: 0 !important;
    padding-top: 0 !important;
    border-top: none !important;
    transition: max-height 0.8s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.6s ease, margin-top 0.4s ease, padding-top 0.4s ease;
}
.quotes-wrap.expanded {
    opacity: 1;
    margin-top: 30px !important;
    padding-top: 30px !important;
    border-top: 1px solid rgba(212,175,55, 0.3) !important;
}

.retreat-quotes {
    max-width: 1400px;
    margin: 20px auto 0;
    padding: 36px 50px;
    background: #ffffff;
    border-radius: 12px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
}

.retreat-quotes .quote-item:first-child {
    text-align: left;
    text-align: justify;
}

.retreat-quotes .quote-item:last-child {
    text-align: right;
    text-align: justify;
}

.retreat-quotes blockquote {
    font-family: 'Playfair Display',  serif;
    /* font-style: italic; */
    font-size: 20px;
    color: #b88626;
    border: none;
    margin: 0 0 6px;
    padding: 0;
}

.retreat-quotes span {
    display: block;
    font-family: 'Poppins', sans-serif;
    font-style: normal;
    font-size: 12px;
    letter-spacing: 1px;
    color: var(--church-body);
    text-transform: uppercase;
}

@media (max-width: 768px) {
    .retreat-quotes {
        grid-template-columns: 1fr;
        padding: 24px;
    }

    .retreat-quotes .quote-item:first-child,
    .retreat-quotes .quote-item:last-child {
        text-align: center;
    }
}

.ministry-card-wrap {
    max-width: 1700px;
    margin: 0 auto;
}

.ministry-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 50px;
}

.ministry-card .retreat-col-eyebrow:not(:first-child) {
    margin-top: 30px;
}

.ministry-card-divider {
    width: 60px;
    height: 2px;
    background: var(--church-gold);
    margin-bottom: 18px;
}

.retreat-extra {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.card-extra.expanded {
    max-height: none;
}

.retreat-card-toggle {
    background: none;
    border: none;
    padding: 0;
    color: var(--church-gold);
    font-family: 'Poppins', sans-serif;
    font-weight: 600;
    font-size: 13px;
    letter-spacing: 2px;
    text-transform: uppercase;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    cursor: pointer;
    margin-top: 20px;
    text-decoration: none;
    transition: color 0.25s ease;
    box-shadow: none;
    outline: none;
}

.retreat-card-toggle:hover {
    color: var(--church-gold-hover);
}

.retreat-card-toggle .arrow {
    transition: transform 0.3s ease;
    display: inline-block;
    font-style: normal;
}

.retreat-card-toggle.expanded .arrow {
    transform: rotate(180deg);
}

@media (max-width: 768px) {
    .retreat-ministry-columns {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    .ministry-card-wrap {
        padding: 20px;
    }

    .ministry-card {
        padding: 24px;
    }

    .retreat-ministry-eyebrow {
        font-size: 12px;
        letter-spacing: 2.5px;
        gap: 8px;
    }

    .retreat-ministry-eyebrow .line {
        width: 35px;
    }
}

@media (max-width: 480px) {
    .retreat-ministry-eyebrow {
        font-size: 11px;
        letter-spacing: 1.5px;
        gap: 6px;
    }

    .retreat-ministry-eyebrow .line {
        width: 20px;
    }

    .retreat-ministry-eyebrow .cross {
        font-size: 13px;
    }
}
</style>


<section class="events py-40 retreat-ministry-section">
    
    <div>

        <div class="retreat-ministry-header" data-aos="fade-up">
            <div class="retreat-ministry-eyebrow">
                <span class="line"></span><span class="cross">†</span> OUR MINISTRY <span class="cross">†</span><span class="line"></span>
            </div>
            <h2>Passionist Retreat Ministry</h2>
            <p class="retreat-ministry-subtitle">English, Tamil, Malayalam &amp; Hindi</p>
            <div class="title-rule-separator">
                <span class="bar"></span>
                <span class="dot"></span>
                <span class="bar"></span>
            </div>
        </div>

        <div class="retreat-body-wrapper">
            <div class="ministry-card-wrap">
                <div class="retreat-ministry-content-wrap" style="position: relative;">
                    <div class="retreat-ministry-columns">

                    <div class="retreat-col ministry-card" style="padding: 40px;" data-aos="fade-right">

                        <div class="retreat-col-eyebrow">
                            <!-- <span class="label"><i class="fa-solid fa-place-of-worship" style="margin-right: 4px;"></i> Our Ministry</span> -->
                        </div>
                        <h2>Passionist Retreat Ministry</h2>

                        <p>For many years, the St. Thomas Vice Province prayerfully desired to establish a dedicated retreat preaching ministry in <strong> English, Tamil, Malayalam, and Hindi</strong> &mdash; a ministry that would bring the Passionist charism more deeply into the hearts of the faithful.</p>

                        <p>By the abundant grace of God, this dream became a reality in 2019. Since its humble beginnings, the Passionist Retreat Ministry has preached parish retreats across numerous dioceses, fostering spiritual renewal, reconciliation, healing, and conversion.</p>
                        <p>We are deeply grateful to the bishops, priests, religious, and faithful whose warm welcome and support have made this ministry a blessing to many.</p>

                        <div class="retreat-extra card-extra" id="leftCardExtra">
                            
                            <h3>Our Mission</h3>
                            <p>The Cross is not merely a symbol of suffering; it is the supreme revelation of God's unfailing love.</p>
                            <p>As Passionists, our mission is to proclaim this saving mystery with conviction and compassion, helping every person discover that in the Passion, Death, and Resurrection of Jesus Christ, every wound can find healing, every burden can discover meaning, and every heart can encounter the hope that never disappoints.</p>
                            <p>We prayerfully invite every parish and every faithful believer to journey with us in contemplating the Passion of Christ, so that the memory of His redeeming love may be reflected in our lives and hearts.</p>
                            <p>Every Passionist retreat is a sacred journey to Calvary&mdash;a grace-filled invitation to contemplate the immeasurable love of God revealed in the Cross of Christ and to discover hope, healing, and new life through His Passion.</p>
                        </div>
                        <div class="quotes-wrap quote-wrap-card">
                            <div class="retreat-quotes" style="margin: 0; padding: 0; display: block;">
                                <div class="quote-item" style="text-align: center;">
                                    <blockquote>&ldquo;May the Passion of Jesus Christ be always in our hearts.&rdquo;</blockquote>
                                    <!-- <span>The Traditional Passionist Greeting</span> -->
                                </div>
                            </div>
                        </div>

                        <!-- Read More Text Link inside Left Card -->
                        <button type="button" class="retreat-card-toggle">
                            <span class="label">Read More</span>
                            <span class="arrow">&darr;</span>
                        </button>

                    </div>

                    <div class="retreat-col ministry-card" style="padding: 40px;" data-aos="fade-left">

                        <div class="retreat-col-eyebrow">
                            <!-- <span class="line"></span>
                            <span class="label"><i class="fa-solid fa-hands-praying" style="margin-right: 4px;"></i> Spiritual Character</span> -->
                        </div>
                        <h2>Our retreats are distinguished by the following spiritual features:</h2>

                        <h4><i class="fa-solid fa-cross" style="margin-right: 8px;"></i>The Mission Cross</h4>
                        <p>Approximately one week before the retreat begins, a Mission Cross is solemnly erected in the parish. Standing as a visible sign of God's redeeming love, it becomes a silent preacher, inviting every family to prayer, reflection, and spiritual preparation before the retreat commences.</p>

                        <h4><i class="fa-solid fa-users" style="margin-right: 8px;"></i>Solemn Procession of the Cross</h4>
                        <p>One of the most profound moments of the retreat is the solemn procession with the Mission Cross. This public expression of faith becomes a moving witness to Christ's victory through His Passion and a reminder that every disciple is called to take up the Cross and follow Him.</p>

                        <div class="retreat-extra card-extra" id="rightCardExtra">
                            <h4><i class="fa-solid fa-heart" style="margin-right: 8px;"></i>Christ Crucified at the Heart of Every Retreat</h4>
                            <p>The Passion of Jesus Christ remains the very soul of our preaching. Every reflection invites participants to encounter the Crucified Lord, whose love redeems, heals, and transforms every human life.</p>

                            <h4><i class="fa-solid fa-book-bible" style="margin-right: 8px;"></i>Preaching Rooted in the Mystery of the Cross</h4>
                            <p>The principal themes include the Passion of Christ, the meaning of the Cross, the Christian understanding of suffering, divine mercy, forgiveness, healing, conversion, hope, discipleship, and the call to holiness.</p>

                            <h4><i class="fa-solid fa-hand-holding-heart" style="margin-right: 8px;"></i>Ministry of Reconciliation and Healing</h4>
                            <p>Throughout the retreat, ample opportunities are provided for the Sacrament of Reconciliation, spiritual direction, personal counselling, prayer for the sick, healing services, and prayers for deliverance. These moments of grace allow participants to experience God's boundless mercy, inner healing, and the joy of renewed communion with Christ and His Church.</p>
                        </div>
                        <div class="quotes-wrap quote-wrap-card">
                            <div class="retreat-quotes" style="margin: 0; padding: 0; display: block;">
                                <div class="quote-item" style="text-align: center;">
                                    <blockquote>&ldquo;Jesu XPI Passio Sit Semper in Cordibus Nostris&rdquo;</blockquote>
                                    <span>May the Passion of Jesus Christ be always in our hearts.</span>
                                </div>
                            </div>
                        </div>

                        <!-- Read More Text Link inside Right Card -->
                        <button type="button" class="retreat-card-toggle">
                            <span class="label">Read More</span>
                            <span class="arrow">&darr;</span>
                        </button>

                    </div>

                </div>
        </div>

        </div>
        </div>
    </div>
</section>

<script>
(function () {
    var toggles = document.querySelectorAll('.retreat-card-toggle');
    toggles.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var willExpand = !btn.classList.contains('expanded');
            
            var allToggles = document.querySelectorAll('.retreat-card-toggle');
            var allExtras = document.querySelectorAll('.card-extra');
            var allQuotes = document.querySelectorAll('.quote-wrap-card');
            
            allToggles.forEach(function (t) {
                t.classList.toggle('expanded', willExpand);
                var label = t.querySelector('.label');
                if (label) label.textContent = willExpand ? 'Read Less' : 'Read More';
            });
            
            allExtras.forEach(function (extra) {
                extra.classList.toggle('expanded', willExpand);
                if (willExpand) {
                    extra.style.maxHeight = extra.scrollHeight + 'px';
                } else {
                    extra.style.maxHeight = '0px';
                }
            });
            
            allQuotes.forEach(function (quote) {
                quote.classList.toggle('expanded', willExpand);
                if (willExpand) {
                    quote.style.maxHeight = quote.scrollHeight + 'px';
                } else {
                    quote.style.maxHeight = '0px';
                }
            });
            
            if (!willExpand) {
                // Smoothly scroll back to the section start if collapsing
                var section = document.querySelector('.retreat-ministry-section');
                if (section) {
                    section.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });
})();
</script>