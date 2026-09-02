<header class="header">
    <div class="container-fluid px-3 px-md-4">
        <nav class="navigation d-flex align-items-center justify-content-between">

            <!-- LEFT SIDE: Logo & Beautiful Branding Group -->
            <a href="index.php" class="site-brand d-flex align-items-center text-decoration-none">
                <div class="logo-wrapper">
                    <img src="assets/media/logo3.png" alt="logo" class="header-logo">
                </div>
                <div class="name-wrapper">
                    <img src="assets/media/heading1.png" alt="logo" class="name-logo">

                </div>
            </a>

            <!-- CENTER/RIGHT SIDE: Navigation Menu Link List -->
            <div class="menu-button-right flex-grow-1 d-flex justify-content-end px-2 px-md-4">
                <div class="main-menu__nav">
                    <!-- Mobile Drawer Header with Close Button -->
                    <div class="mobile-drawer-header d-flex align-items-center justify-content-between d-lg-none mb-4 pb-3 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <img src="assets/media/logo3.png" alt="logo" style="height: 36px; object-fit: contain;">
                            <img src="assets/media/heading1.png" alt="logo" style="height: 26px; object-fit: contain;">
                        </div>
                        <button class="mobile-menu-close-btn" id="mobileMenuCloseBtn" aria-label="Close Menu">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <ul class="main-menu__list">
                        <li><a href="javascript:void(0)" class="nav-link" data-page="home">Home</a></li>
                        <li class="dropdown">
                            <a href="javascript:void(0);">About Us <i class="fa-solid fa-chevron-down"></i></a>
                            <ul>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="about">About Us</a></li>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="founder">Founder</a></li>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="history">History</a></li>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="spirituality">Spirituality</a></li>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="superior_general">Superior General</a></li>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="paspac">PASPAC</a></li>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="saints-beatified">Saint & Beatified</a></li>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="members_of_passionist">Members of Passionist </a></li>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="deceased_passionist">Deceased Passionist</a></li>
                            </ul>
                        </li>
                        <li><a href="javascript:void(0)" class="nav-link" data-page="communities">Communities</a></li>
                        <li class="dropdown">
                            <a href="javascript:void(0);">Mission<i class="fa-solid fa-chevron-down"></i></a>
                            <ul>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="mission/mission">Mission</a></li>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="mission/ministries">Ministries</a></li>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="mission/parishes">Parishes</a></li>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="mission/education">Education</a></li>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="mission/campus_ministry">Campus Ministry</a></li>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="mission/domesticworkersmovements">Domestic Workers Movements</a></li>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="mission/jpic">JPIC India</a></li>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="mission/lay_passionist_movement">Lay Passionist Movement</a></li>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="mission/friends_of_the_passionists">Friends of the Passionists</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="javascript:void(0);"> Services <i class="fa-solid fa-chevron-down"></i></a>
                            <ul>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="pastoral_services/retreatss">Retreats</a></li>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="pastoral_services/prayer_requestss">Prayer Request</a></li>
                                <li><a href="javascript:void(0)" class="nav-link" data-page="pastoral_services/holy-mass-intentionss">Holy Mass Intentions</a></li>
                            </ul>
                        </li>
                        <li><a href="javascript:void(0)" class="nav-link" data-page="news_events/news_events">News & Events</a></li>
                        <li><a href="javascript:void(0)" class="nav-link" data-page="gallery/gallery">Gallery</a></li>
                        <li><a href="javascript:void(0)" class="nav-link" data-page="contact/contact">Contact Us</a></li>
                    </ul>
                </div>
            </div>

            <!-- Mobile Toggle Button - Professional Animated Hamburger -->
            <button class="mobile-nav-toggle" aria-label="Toggle Menu" id="mobileNavToggle">
                <span class="hamburger-box">
                    <span class="hamburger-inner"></span>
                </span>
            </button>

        </nav>
    </div>
</header>

<style>
/* --- Brand Alignment & Image Branding Layout --- */
.site-brand {
    gap: 12px;
    z-index: 10;
    transition: all 0.3s ease;
    display: inline-flex !important;
    align-items: center !important;
    flex-wrap: nowrap !important;
    max-width: calc(100% - 50px);
}

/* Beautiful Animated Logo Container */
.logo-wrapper,
.name-wrapper {
    position: relative;
    display: inline-flex;
    align-items: center;
    flex-shrink: 0;
}

.header-logo {
    width: auto !important;
    height: 75px;
    object-fit: contain;
    filter: drop-shadow(-2px 2px 2px #696969);
    transition: all 0.4s ease;
}
.name-logo{
    width: auto !important;
    height: 52px;
    max-width: 100%;
    object-fit: contain;
    filter: drop-shadow(1px 1px 1px #ecdca6);
    transition: all 0.4s ease;
    text-shadow: white 2px 5px;
    padding-left: 0%;
}
/* --- Dropdown Arrow Fixes --- */
.dropdown i {
    font-size: 10px;
    margin-left: 6px;
    display: inline-block;
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.dropdown:hover > a i {
    transform: rotate(180deg);
}

/* --- Sub Menu Dropdown Hover Style --- */
.header .navigation .menu-button-right .main-menu__nav .main-menu__list li ul li > a:hover,
.header .navigation .menu-button-right .main-menu__nav .main-menu__list li ul li.current > a,
.header .navigation .menu-button-right .main-menu__nav .stricky-header .main-menu__list li ul li:hover > a,
.header .navigation .menu-button-right .main-menu__nav .stricky-header .main-menu__list li ul li.current > a,
.main-menu__list li.dropdown ul li a:hover {
    background-color: #c1a97a !important;
    color: #ffffff !important;
}

/* Navbar Alignment on Desktop */
.header .navigation .menu-button-right .main-menu__nav {
    margin-left: auto !important;
    margin-right: 0 !important;
}

.main-menu__list {
    display: flex;
    align-items: center;
    gap: clamp(12px, 1.3vw, 22px);
    list-style: none;
    margin: 0;
    padding: 0;
}

.main-menu__list > li > a {
    font-size: clamp(14px, 1vw, 16px) !important;
    white-space: nowrap;
    letter-spacing: 0.2px;
}

.header .navigation .menu-button-right .main-menu__nav .main-menu__list > li > a::after {
    margin-left: 6px !important;
    display: inline-block;
    vertical-align: middle;
}

/* --- Professional Animated Hamburger Button --- */
.mobile-nav-toggle {
    display: none;
    background: transparent;
    border: none;
    cursor: pointer;
    z-index: 100000;
    padding: 8px;
    outline: none;
    position: relative;
    -webkit-tap-highlight-color: transparent;
}

.hamburger-box {
    width: 28px;
    height: 20px;
    display: inline-block;
    position: relative;
}

.hamburger-inner,
.hamburger-inner::before,
.hamburger-inner::after {
    width: 28px;
    height: 2.5px;
    background-color: #ffffff;
    border-radius: 4px;
    position: absolute;
    transition: transform 0.35s cubic-bezier(0.645, 0.045, 0.355, 1.000),
                opacity 0.35s ease,
                top 0.35s ease,
                background-color 0.3s ease;
    display: block;
}

.hamburger-inner {
    top: 50%;
    margin-top: -1.25px;
}

.hamburger-inner::before {
    content: '';
    top: -8px;
}

.hamburger-inner::after {
    content: '';
    top: 8px;
}

/* Active state: morphs into X */
.mobile-nav-toggle.is-active .hamburger-inner {
    transform: rotate(45deg);
    background-color: #c9a45c;
}

.mobile-nav-toggle.is-active .hamburger-inner::before {
    top: 0;
    opacity: 0;
    transform: rotate(-90deg);
}

.mobile-nav-toggle.is-active .hamburger-inner::after {
    top: 0;
    transform: rotate(-90deg);
    background-color: #c9a45c;
}

/* Mobile Drawer Close Button */
.mobile-menu-close-btn {
    background: rgba(0, 0, 0, 0.05);
    border: none;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: #1a1a1a;
    cursor: pointer;
    transition: all 0.2s ease;
}

.mobile-menu-close-btn:hover {
    background: rgba(201, 164, 92, 0.2);
    color: #c9a45c;
}

/* Mobile Overlay style */
.mobile-menu-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    pointer-events: none;
}

.mobile-menu-overlay.active {
    opacity: 1;
    visibility: visible;
    pointer-events: all;
}

/* --- Mobile Responsive Layout Overrides --- */
@media (max-width: 1024px) {
    .mobile-nav-toggle {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    /* Do NOT display:none .menu-button-right so fixed children remain rendered */
    .header .navigation .menu-button-right {
        display: block !important;
        flex-grow: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        width: auto !important;
    }

    .header .navigation .main-menu__nav,
    .header .navigation .menu-button-right .main-menu__nav {
        position: fixed !important;
        top: 0 !important;
        right: -320px !important;
        width: 300px !important;
        max-width: 85vw !important;
        height: 100vh !important;
        height: 100dvh !important;
        background: #ffffff !important;
        box-shadow: -8px 0 30px rgba(0, 0, 0, 0.25) !important;
        padding: 24px 20px 40px !important;
        transition: right 0.35s cubic-bezier(0.16, 1, 0.3, 1) !important;
        z-index: 99999 !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
        -webkit-overflow-scrolling: touch !important;
        display: block !important;
        visibility: visible !important;
    }

    .header .navigation .main-menu__nav.active,
    .header .navigation .menu-button-right .main-menu__nav.active {
        right: 0 !important;
    }

    .header .navigation .main-menu__nav .main-menu__list,
    .header .navigation .menu-button-right .main-menu__nav .main-menu__list {
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 8px !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .header .navigation .main-menu__nav .main-menu__list > li,
    .header .navigation .menu-button-right .main-menu__nav .main-menu__list > li {
        width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    .header .navigation .main-menu__nav .main-menu__list > li > a,
    .header .navigation .menu-button-right .main-menu__nav .main-menu__list > li > a {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        width: 100% !important;
        padding: 12px 16px !important;
        font-size: 15px !important;
        font-weight: 600 !important;
        color: #1a1a1a !important;
        background: #f8f8f8 !important;
        border-radius: 8px !important;
        border-left: 3px solid transparent !important;
        transition: all 0.25s ease !important;
        text-decoration: none !important;
    }

    .header .navigation .main-menu__nav .main-menu__list > li > a:hover,
    .header .navigation .main-menu__nav .main-menu__list > li.open > a {
        background: #f3efe6 !important;
        color: #2c1810 !important;
        border-left-color: #c9a45c !important;
    }

    /* Remove christian image icon on mobile */
    .header .navigation .menu-button-right .main-menu__nav .main-menu__list > li > a::after {
        display: none !important;
        content: none !important;
    }

    /* Dropdown submenu inside drawer */
    .header .navigation .main-menu__nav .main-menu__list li.dropdown ul,
    .header .navigation .menu-button-right .main-menu__nav .main-menu__list li.dropdown ul {
        display: none !important;
        position: static !important;
        opacity: 1 !important;
        visibility: visible !important;
        width: 100% !important;
        box-shadow: none !important;
        background: #faf8f5 !important;
        padding: 8px 12px !important;
        margin-top: 6px !important;
        border-left: 3px solid #c9a45c !important;
        list-style: none !important;
        border-radius: 0 8px 8px 0 !important;
        transform: none !important;
    }

    .header .navigation .main-menu__nav .main-menu__list li.dropdown.open > ul,
    .header .navigation .menu-button-right .main-menu__nav .main-menu__list li.dropdown.open > ul {
        display: flex !important;
        flex-direction: column !important;
        gap: 4px !important;
    }

    .header .navigation .main-menu__nav .main-menu__list li.dropdown ul li a,
    .header .navigation .menu-button-right .main-menu__nav .main-menu__list li.dropdown ul li a {
        display: block !important;
        padding: 10px 14px !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        color: #4a4a4a !important;
        text-decoration: none !important;
        border-radius: 6px !important;
        transition: all 0.2s ease !important;
    }

    .header .navigation .main-menu__nav .main-menu__list li.dropdown ul li a:hover,
    .header .navigation .menu-button-right .main-menu__nav .main-menu__list li.dropdown ul li a:focus {
        background: #c1a97a !important;
        color: #ffffff !important;
    }

    .dropdown i {
        font-size: 12px;
        transition: transform 0.3s ease;
    }

    li.dropdown.open > a i {
        transform: rotate(180deg) !important;
        color: #c1a97a !important;
    }
}

/* Prevent horizontal body scroll on mobile */
@media (max-width: 1024px) {
    html, body {
        overflow-x: hidden !important;
        max-width: 100vw;
    }
}

/* Header Logo & Branding sizing for mobile */
@media (max-width: 1200px) {
    .header-logo {
        height: 60px !important;
    }
    .name-logo {
        height: 45px !important;
    }
}

@media (max-width: 991px) {
    .header-logo {
        height: 50px !important;
    }
    .name-logo {
        height: 38px !important;
    }
}

@media (max-width: 768px) {
    .site-brand {
        gap: 8px !important;
    }
    .header-logo {
        height: 44px !important;
    }
    .name-logo {
        height: 32px !important;
        max-width: 200px !important;
    }
}

@media (max-width: 480px) {
    .site-brand {
        gap: 6px !important;
    }
    .header-logo {
        height: 38px !important;
    }
    .name-logo {
        height: 28px !important;
        max-width: 170px !important;
    }
}

@media (max-width: 360px) {
    .header-logo {
        height: 34px !important;
    }
    .name-logo {
        height: 24px !important;
        max-width: 140px !important;
    }
}
</style>

<script>
(function() {
    function initMobileMenu() {
        const toggleBtn = document.getElementById('mobileNavToggle');
        const closeBtn = document.getElementById('mobileMenuCloseBtn');
        const menuNav = document.querySelector('.main-menu__nav');
        
        if (!menuNav) return;
        
        // Remove existing overlay if any
        let overlay = document.querySelector('.mobile-menu-overlay');
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.className = 'mobile-menu-overlay';
            document.body.appendChild(overlay);
        }
        
        // Open toggle
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const isOpen = menuNav.classList.contains('active');
                if (isOpen) {
                    closeMobileMenu();
                } else {
                    openMobileMenu();
                }
            });
        }

        // Close button in drawer
        if (closeBtn) {
            closeBtn.addEventListener('click', function(e) {
                e.preventDefault();
                closeMobileMenu();
            });
        }
        
        // Close on overlay click
        overlay.addEventListener('click', closeMobileMenu);
        
        // Close menu on nav link click if not a dropdown toggle
        const navLinks = document.querySelectorAll('.main-menu__list .nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                const parent = this.parentElement;
                if (!parent.classList.contains('dropdown') || window.innerWidth > 1024) {
                    closeMobileMenu();
                }
            });
        });

        // Accordion Dropdown toggles on Mobile
        const dropdownLinks = document.querySelectorAll('.main-menu__list li.dropdown > a');
        dropdownLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                if (window.innerWidth <= 1024) {
                    e.preventDefault();
                    e.stopPropagation();
                    const parent = this.parentElement;
                    
                    // Close sibling dropdowns
                    const siblings = parent.parentElement.querySelectorAll('li.dropdown');
                    siblings.forEach(sibling => {
                        if (sibling !== parent) {
                            sibling.classList.remove('open');
                            const sibIcon = sibling.querySelector('a i');
                            if (sibIcon) sibIcon.style.transform = 'rotate(0deg)';
                        }
                    });
                    
                    // Toggle current dropdown
                    parent.classList.toggle('open');
                    
                    // Rotate icon
                    const icon = this.querySelector('i');
                    if (icon) {
                        if (parent.classList.contains('open')) {
                            icon.style.transform = 'rotate(180deg)';
                        } else {
                            icon.style.transform = 'rotate(0deg)';
                        }
                    }
                }
            });
        });
        
        function openMobileMenu() {
            menuNav.classList.add('active');
            overlay.classList.add('active');
            if (toggleBtn) toggleBtn.classList.add('is-active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeMobileMenu() {
            menuNav.classList.remove('active');
            overlay.classList.remove('active');
            if (toggleBtn) toggleBtn.classList.remove('is-active');
            document.body.style.overflow = '';
        }

        // Handle resize: reset body overflow if scaled back to desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024) {
                closeMobileMenu();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMobileMenu);
    } else {
        initMobileMenu();
    }
})();
</script>