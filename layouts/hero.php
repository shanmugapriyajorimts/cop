<style>
.hero-banner {
    position: relative;
    width: 100%;
    height: 100vh;
    min-height: 100vh;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #1a100a;
}

.content-container {
    position: relative;
    z-index: 3;
    width: 100%;
}

.hero-slider {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: 1;
}

.hero-slider .slide {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: opacity 1.2s ease-in-out;
    overflow: hidden;
}
   
.hero-slider .slide.active {
    opacity: 1; 
}

.hero-slider .slide::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,.55);
    z-index: 2;
}

/* Hero Video */
.hero-slider .slide video {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    z-index: 1;
}

/* Header */
header {
    position: relative;
    z-index: 999;
}

/* Hero Content */
.left-block {
    position: relative;
    z-index: 5;
}

/* Hero Left-to-Right Infinite Looping Text Animation */
.hero-word {
    display: inline-block;
    opacity: 0;
    transform: translateX(-60px);
    filter: blur(4px);
    animation: heroTextLoop 7s cubic-bezier(0.16, 1, 0.3, 1) infinite;
}

.hero-subtitle-anim {
    opacity: 0;
    transform: translateX(-50px);
    filter: blur(3px);
    animation: heroTextLoop 7s cubic-bezier(0.16, 1, 0.3, 1) 1.3s infinite;
}

.hero-cta-anim {
    opacity: 0;
    transform: translateX(-50px);
    animation: heroTextLoop 7s cubic-bezier(0.16, 1, 0.3, 1) 1.6s infinite;
}

@keyframes heroTextLoop {
    0% {
        opacity: 0;
        transform: translateX(-60px);
        filter: blur(4px);
    }
    14% {
        opacity: 1;
        transform: translateX(0);
        filter: blur(0);
    }
    72% {
        opacity: 1;
        transform: translateX(0);
        filter: blur(0);
    }
    86% {
        opacity: 0;
        transform: translateX(30px);
        filter: blur(3px);
    }
    100% {
        opacity: 0;
        transform: translateX(-60px);
        filter: blur(4px);
    }
}

/* Desktop */
@media (min-width:1200px){
    .hero-slider .slide video{
        object-fit:cover;
        object-position:center top;
    }
}

/* Tablet */
@media (max-width:991px){

    .hero-banner{
        height:90vh;
        min-height:90vh;
    }

    .hero-slider .slide video{
        object-fit:cover;
        object-position:center top;
    }

    .hero-banner h1 {
        font-size: 32px !important;
        line-height: 1.25;
    }

    .hero-banner p {
        font-size: 15.5px !important;
        line-height: 1.5;
    }
}

/* Mobile */
@media (max-width:767px){

    .hero-banner{
        height:80vh;
        min-height:80vh;
    }

    .hero-slider .slide video{
        object-fit:cover;
        object-position:center top;
    }

    .hero-banner h1 {
        font-size: 24px !important;
        line-height: 1.3;
        margin-bottom: 12px !important;
    }

    .hero-banner p {
        font-size: 14px !important;
        line-height: 1.5;
        margin-bottom: 20px !important;
    }
}

@media (max-width:575px){

    .hero-banner{
        height:75vh;
        min-height:75vh;
    }

    .hero-banner h1 {
        font-size: 20px !important;
        line-height: 1.35;
        margin-bottom: 10px !important;
    }

    .hero-banner h1 br {
        display: none;
    }

    .hero-banner p {
        font-size: 13px !important;
        line-height: 1.5;
        margin-bottom: 18px !important;
    }

    .hero-word {
        transform: translateX(-30px);
    }

    .hero-subtitle-anim,
    .hero-cta-anim {
        transform: translateX(-30px);
    }

    @keyframes heroTextLoop {
        0% {
            opacity: 0;
            transform: translateX(-30px);
            filter: blur(2px);
        }
        14% {
            opacity: 1;
            transform: translateX(0);
            filter: blur(0);
        }
        72% {
            opacity: 1;
            transform: translateX(0);
            filter: blur(0);
        }
        86% {
            opacity: 0;
            transform: translateX(20px);
            filter: blur(2px);
        }
        100% {
            opacity: 0;
            transform: translateX(-30px);
            filter: blur(2px);
        }
    }
}

@media (max-width:400px){

    .hero-banner h1 {
        font-size: 18px !important;
    }

    .hero-banner p {
        font-size: 12.5px !important;
    }
}

/* ============================================================
   BANNER BUTTON ANIMATIONS
   ============================================================ */
.hero-banner .btn,
.btn {
  padding: 10px 20px;
  margin: 10px;
  border: none;
  cursor: pointer;
  font-size: 16px;
  transition: all 0.3s ease;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: 4px;
  font-weight: 600;
}

/* 1. Pulse Animation */
.btn-pulse {
  background-color: #b88626;
  color: white !important;
  animation: pulse 1.5s infinite;
}

@keyframes pulse {
  0% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.1);
  }
  100% {
    transform: scale(1);
  }
}

/* 2. Wobble Animation */
.btn-wobble {
  background-color: #e74c3c;
  color: white !important;
}

.btn-wobble:hover {
  animation: wobble 0.8s;
}

@keyframes wobble {
  0%,
  100% {
    transform: translateX(0%);
  }
  15% {
    transform: translateX(-25%) rotate(-5deg);
  }
  30% {
    transform: translateX(20%) rotate(3deg);
  }
  45% {
    transform: translateX(-15%) rotate(-3deg);
  }
  60% {
    transform: translateX(10%) rotate(2deg);
  }
  75% {
    transform: translateX(-5%) rotate(-1deg);
  }
}

/* 3. Border Reveal */
.btn-border-reveal {
  background-color: transparent;
  color: #9b59b6 !important;
  border: 2px solid #9b59b6 !important;
  position: relative;
  overflow: hidden;
  z-index: 1;
}

.btn-border-reveal::after {
  content: "";
  position: absolute;
  width: 0;
  height: 100%;
  top: 0;
  left: 0;
  background-color: #9b59b6;
  transition: width 0.3s ease;
  z-index: -1;
}

.btn-border-reveal:hover::after {
  width: 100%;
}

.btn-border-reveal:hover {
  color: white !important;
}

/* 4. Rotate 3D */
.btn-rotate-3d {
  background-color: #f39c12;
  color: white !important;
  perspective: 300px;
  transform-style: preserve-3d;
}

.btn-rotate-3d:hover {
  animation: rotate3d 0.7s;
}

@keyframes rotate3d {
  0% {
    transform: rotateX(0deg);
  }
  50% {
    transform: rotateX(180deg);
  }
  100% {
    transform: rotateX(360deg);
  }
}
</style>

<section class="hero-banner">
    <div class="hero-slider">

        <div class="slide active">
            <video autoplay muted loop playsinline preload="metadata">
                <source src="assets/media/video/Church 01.mp4" type="video/mp4">
            </video>
        </div>

    </div>

    <div class="container-fluid content-container">
        <div class="row align-items-center row-gap-5 justify-content-center">
            <div class="col-xl-7 col-lg-12 col-md-12">
                <div class="left-block text-center text-xl-start">
                    <h1 id="hero-heading" class="white mb-16" style="text-shadow: 0 2px 10px rgba(0,0,0,0.5); color: #fff; perspective: 800px;">
                        Reaching out with Compassion <br> to the Crucified of Today
                    </h1>
                    <p class="lightest-gray mb-32 hero-subtitle-anim" style="text-shadow: 0 1px 5px rgba(0,0,0,0.4); color: #ccc;">
                        The Passionists in India - a family of priests, brothers, and laity living in community to
                        preach God's unfathomable love revealed on the Cross since 1981.
                    </p>
                    <div class="d-flex gap-16 flex-wrap justify-content-center justify-content-xl-start hero-cta-anim">
                        <div class="d-flex gap-12 blocks flex-wrap">
                            <a href="javascript:void(0)" class="btn btn-pulse nav-link" data-page="join_us/join_us">
                                <span class="btn-text">Join Us</span>
                            </a>
                            <a href="javascript:void(0)" class="btn btn-pulse nav-link" data-page="donate/donate">
                                <span class="btn-text">Donate</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function() {
    function initHeroAnimation() {
        /* ── 1. Hero Slider ── */
        const slides = document.querySelectorAll('.hero-slider .slide');
        let currentSlide = 0;
        const slideInterval = 6000;

        function nextSlide() {
            if (slides.length <= 1) return;
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }

        if (slides.length > 1) {
            setInterval(nextSlide, slideInterval);
        }

        /* ── 2. Word-by-Word Stagger Left-to-Right Reveal for Hero Heading ── */
        const heading = document.getElementById('hero-heading');
        if (!heading || heading.getAttribute('data-animated') === 'true') return;
        heading.setAttribute('data-animated', 'true');

        // Collect child nodes (text and <br> elements)
        const childNodes = Array.from(heading.childNodes);
        heading.innerHTML = ''; // Clear

        const BASE_DELAY   = 0.2;   // seconds before first word
        const WORD_GAP     = 0.12;  // stagger between each word
        let wordIndex      = 0;

        childNodes.forEach(function(node) {
            if (node.nodeType === Node.TEXT_NODE) {
                // Split text into words, preserve spacing
                const words = node.textContent.split(/(\s+)/);
                words.forEach(function(segment) {
                    if (segment.trim() === '') {
                        heading.appendChild(document.createTextNode(segment));
                    } else {
                        const span = document.createElement('span');
                        span.classList.add('hero-word');
                        span.textContent = segment;
                        span.style.animationDelay = (BASE_DELAY + wordIndex * WORD_GAP) + 's';
                        heading.appendChild(span);
                        wordIndex++;
                    }
                });
            } else if (node.nodeType === Node.ELEMENT_NODE && node.tagName === 'BR') {
                heading.appendChild(document.createElement('br'));
            } else {
                heading.appendChild(node.cloneNode(true));
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHeroAnimation);
    } else {
        initHeroAnimation();
    }
})();
</script>