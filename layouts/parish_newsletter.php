<?php
/**
 * Parish Newsletter Section
 * Uses the reusable news_letter.php slider configured for the Parish Bulletin (bluitin folder).
 */

$nl_folder         = 'assets/images/bluitin';
$nl_prefix         = '';          // filenames are just numbers: 1.jpg, 2.jpg ...
$nl_ext            = '.jpg';
$nl_count          = 40;
$nl_title          = 'Parish Bulletin';
$nl_subtitle       = 'Weekly Parish News & Announcements';
$nl_instance_id    = 'parish';
$nl_show_view_more = false;
$nl_desc           = 'Explore the latest editions of our Parish Bulletin, featuring weekly announcements, liturgical schedules, ministry news, and community events. Stay connected and grow with us in community and service.';
?>

<style>
/* ===== Parish Bulletin: Visual Override ===== */
/* Give the Parish Bulletin a distinct cream/parchment background
   so it visually separates from the golden PIANO section above. */
.parish-bulletin-wrapper .newsletter-section {
    background: #f2ede4;
}

.parish-bulletin-wrapper .newsletter-eyebrow {
    color: #5a3e1b;
}

.parish-bulletin-wrapper .newsletter-header h2 {
    color: #3a2418;
}

.parish-bulletin-wrapper .newsletter-subtitle {
    color: #5c4227;
}

.parish-bulletin-wrapper .newsletter-header .title-rule .bar,
.parish-bulletin-wrapper .newsletter-header .title-rule .dot {
    background: #a07040;
}

.parish-bulletin-wrapper .slide-counter {
    background: #fff;
    color: #3a2418;
    border-color: rgba(160, 112, 64, 0.4);
}

.parish-bulletin-wrapper .newsletter-swiper .swiper-pagination-bullet {
    background: #3a2418;
}

.parish-bulletin-wrapper .piano-content-text {
    color: #2c1a08;
}
</style>

<div class="parish-bulletin-wrapper">
<?php include __DIR__ . '/news_letter.php'; ?>
</div>
