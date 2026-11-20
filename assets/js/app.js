(function (window, document, $) {
  "use strict";

  // Back to top button
  function initBackToTop() {
    var scrollToTopBtn = document.querySelector(".scrollToTopBtn");
    if (!scrollToTopBtn) return;
    var rootElement = document.documentElement;

    function handleScroll() {
      var scrollTotal = rootElement.scrollHeight - rootElement.clientHeight;
      if (scrollTotal > 0 && rootElement.scrollTop / scrollTotal > 0.05) {
        scrollToTopBtn.classList.add("showBtn");
      } else {
        scrollToTopBtn.classList.remove("showBtn");
      }
    }

    scrollToTopBtn.addEventListener("click", function () {
      rootElement.scrollTo({ top: 0, behavior: "smooth" });
    });

    window.addEventListener("scroll", handleScroll, { passive: true });
  }

  // Sticky header background transition
  function initStickyHeader() {
    var $header = $("header");
    if (!$header.length) return;

    var headerScrollPos = 130;
    $(window).on("scroll", function () {
      if ($(window).scrollTop() > headerScrollPos) {
        $header.addClass("bg-black position-fixed top-0 shadow-sm");
      } else {
        $header.removeClass("bg-black position-fixed top-0 shadow-sm");
      }
    });
  }

  $(function () {
    initBackToTop();
    initStickyHeader();
  });
})(window, document, jQuery);
