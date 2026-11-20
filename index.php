<?php
// Handle AJAX SPA page requests securely through the main router
if (isset($_GET['ajax_page'])) {
    $requestedPage = trim($_GET['ajax_page'], " \t\n\r\0\x0B/");
    if (empty($requestedPage) || !preg_match('/^[a-zA-Z0-9_\-\/]+$/', $requestedPage)) {
        $requestedPage = 'home';
    }

    $pageFile = __DIR__ . '/pages/' . $requestedPage . '.php';

    if (file_exists($pageFile)) {
        include $pageFile;
    } else {
        http_response_code(404);
        echo "<div style='padding:80px 20px; text-align:center;'><h3>Page Not Found</h3></div>";
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'includes/head.php'; ?>

    <style>
    /* ============================================================
       REFINED SACRED LOGO PRELOADER CSS
       ============================================================ */
    #church-logo-preloader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: #c1a97a;
        z-index: 999999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 1;
        visibility: visible;
        transition: opacity 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94),
            visibility 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    #church-logo-preloader.loaded {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
    }

    .sacred-preloader-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 30px;
    }

    /* Framing Architecture for the Logo */
    .sanctuary-geometry {
        position: relative;
        width: 160px;
        height: 160px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Centered Custom Logo Styling */
    .sacred-altar-logo {
        width: 250px;
        height: 250px;
        object-fit: contain;
        position: relative;
        z-index: 10;
        filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.3));
    }

    /* Concentric Light Rings orbiting the Logo */
    .geometry-ring {
        position: absolute;
        border-radius: 50%;
        border: 1px solid transparent;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .outer-ring {
        width: 250px;
        height: 250px;
        border-top-color: #c1a97a;
        /* border-bottom-color: rgba(201, 164, 92, 0.2); */
        animation: spinSacred 2s linear infinite;
    }

    .inner-ring {
        width: 120px;
        height: 120px;
        border-left-color: #e8d5a8;
        border-right-color: rgba(232, 213, 168, 0.1);
        animation: spinSacredInverse 1.5s linear infinite;
    }

    /* Metadata Messaging under Logo */
    .sacred-preloader-meta {
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }

    .sacred-eyebrow-text {
        font-family: 'Trajan Pro', serif;
        font-size: 18px;
        letter-spacing: 1.4%;
        font-weight: 600;
        color: #2c1810;
        text-transform: uppercase;
    }

    /* Liturgical Linear Progress Indicator */
    .liturgical-progress {
        width: 100px;
        height: 2px;
        background: rgba(232, 213, 168, 0.1);
        border-radius: 2px;
        position: relative;
        overflow: hidden;
    }

    .liturgical-progress::after {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 40%;
        background: linear-gradient(90deg, #c9a45c, #e8d5a8, #c9a45c);
        border-radius: 2px;
        animation: progressMove 1.5s ease-in-out infinite;
    }

    /* Motion Keyframes */
    @keyframes spinSacred {
        0% {
            transform: translate(-50%, -50%) rotate(0deg);
        }

        100% {
            transform: translate(-50%, -50%) rotate(360deg);
        }
    }

    @keyframes spinSacredInverse {
        0% {
            transform: translate(-50%, -50%) rotate(360deg);
        }

        100% {
            transform: translate(-50%, -50%) rotate(0deg);
        }
    }

    @keyframes progressMove {
        0% {
            left: -40%;
            width: 30%;
        }

        50% {
            width: 50%;
        }

        100% {
            left: 110%;
            width: 30%;
        }
    }

    @media (max-width: 576px) {
        .sacred-eyebrow-text {
            font-size: 14px;
            letter-spacing: 2px;
        }
    }
    </style>
</head>

<body class="tt-smooth-scroll">

    <!-- REFINED SACRED SANCTUARY PRELOADER -->
    <div id="church-logo-preloader">
        <div class="sacred-preloader-container">
            <div class="sanctuary-geometry">
                <!-- Outer Arch Light Ring -->
                <div class="geometry-ring outer-ring"></div>
                <!-- Inner Arch Light Ring -->
                <div class="geometry-ring inner-ring"></div>

                <!-- Integrated Logo Graphic Asset -->
                <!-- Note: Adjusted path to point directly to your logo resource -->
                <img class="sacred-altar-logo" src="./assets/media/logo2.png" alt="Vice-Province Logo">
            </div>

            <!-- Premium Minimal Text Indicator -->
            <div class="sacred-preloader-meta">
                <span class="sacred-eyebrow-text">Welcome & Blessings</span>
                <div class="liturgical-progress"></div>
            </div>
        </div>
    </div>

    <!-- MAIN WRAPPER -->
    <div id="scroll-container">

        <!-- HEADER -->
        <?php include 'includes/header.php'; ?>

        <div id="page-content">
            <?php
                // Determine which page to render on initial load
                $requestedPage = isset($_GET['page']) ? trim($_GET['page'], " \t\n\r\0\x0B/") : 'home';
                if (empty($requestedPage)) {
                    $requestedPage = 'home';
                }

                // Security: only allow alphanumeric, underscores, hyphens, and forward slashes
                if (!preg_match('/^[a-zA-Z0-9_\-\/]+$/', $requestedPage)) {
                    $requestedPage = 'home';
                }

                $pageFile = __DIR__ . '/pages/' . $requestedPage . '.php';

                if (file_exists($pageFile)) {
                    include $pageFile;
                } else {
                    include __DIR__ . '/pages/home.php';
                }
            ?>
        </div>

        <!-- FOOTER -->
        <?php include 'includes/footer.php'; ?>

    </div>

    <!-- BACK TO TOP -->
    <?php include 'includes/top_start.php'; ?>

    <!-- SCRIPTS (ALWAYS LAST) -->
    <?php include 'includes/scripts.php'; ?>

    <!-- CLEAN CONSOLIDATED SPA & PRELOADER CONTROL RUNTIME -->
    <script>
    $(document).ready(function() {
        const $preloader = $('#church-logo-preloader');
        const $pageContent = $('#page-content');

        // Dismiss preloader helper
        function hidePreloader() {
            if ($preloader.length && !$preloader.hasClass('loaded')) {
                $preloader.addClass('loaded');
            }
        }

        // Dynamically compute the exact base directory path (works on localhost subfolders and live domain roots)
        let currentPath = window.location.pathname;
        if (currentPath.endsWith('.php')) {
            currentPath = currentPath.substring(0, currentPath.lastIndexOf('/') + 1);
        } else if (!currentPath.endsWith('/')) {
            currentPath = currentPath + '/';
        }
        const basePath = currentPath;

        // --- Helper: Load a page via AJAX ---
        function loadPage(page, pushToHistory) {
            if (!page) page = 'home';
            page = page.replace(/\/+$/, '');

            $preloader.removeClass('loaded');

            const targetUrl = basePath + 'index.php?ajax_page=' + encodeURIComponent(page);

            $pageContent.load(targetUrl, function(response, status, xhr) {
                if (status === 'error') {
                    $pageContent.html(
                        "<div style='padding:80px 20px; text-align:center;'><h3>Page Not Found</h3></div>"
                    );
                }

                // Update URL without reloading the page
                if (pushToHistory) {
                    const newUrl = page === 'home'
                        ? basePath
                        : basePath + '?page=' + page;
                    history.pushState({ page: page }, '', newUrl);
                }

                // Update active nav link
                $('.nav-link').removeClass('active');
                $('.nav-link[data-page="' + page + '"]').addClass('active');

                // Scroll to top
                window.scrollTo({ top: 0, behavior: 'smooth' });

                hidePreloader();

                // Re-initialize and refresh AOS animations for newly injected HTML
                if (typeof AOS !== 'undefined') {
                    AOS.init({
                        duration: 800,
                        once: false,
                        mirror: true,
                        easing: 'ease-out-quad',
                    });
                    AOS.refresh();
                }
            });
        }

        // --- 1. On initial load: read ?page= from URL ---
        const urlParams = new URLSearchParams(window.location.search);
        const initialPage = urlParams.get('page') || 'home';

        // Replace current history state so popstate works from first load
        const initialCleanUrl = initialPage === 'home' ? basePath : basePath + '?page=' + initialPage;
        history.replaceState({ page: initialPage }, '', initialCleanUrl);

        // Set active nav link immediately (PHP already rendered the correct page)
        $('.nav-link').removeClass('active');
        $('.nav-link[data-page="' + initialPage + '"]').addClass('active');

        // --- 2. Handle preloader on initial load (fast fadeout, max 800ms) ---
        $(window).on('load', hidePreloader);
        setTimeout(hidePreloader, 800);

        // --- 3. Nav click handler ---
        $(document).on('click', '.nav-link', function(e) {
            e.preventDefault();
            const page = $(this).data('page');
            if (!page) return;

            // Get current page from history state
            const currentPage = (history.state && history.state.page) ? history.state.page : 'home';
            if (page === currentPage) return;

            loadPage(page, true);
        });

        // --- 4. Browser Back / Forward button support ---
        $(window).on('popstate', function(e) {
            const state = e.originalEvent.state;
            const page = (state && state.page) ? state.page : 'home';
            loadPage(page, false);
        });
    });
    </script>


    <!-- Disable Right Click -->
    <script>
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
        });
    </script>

</body>

</html>