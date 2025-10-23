define(['jquery'], function($) {
    return {
        init: function() {
            $(document).on('click', 'a.courseanchors-sectionlink, a.courseanchors-modlink', function(e) {
                var href = $(this).attr('href');
                // Only handle in-page anchors.
                if (!href || href.indexOf('#') !== 0) {
                    return; // let normal links work.
                }
                e.preventDefault();
                var target = $(href);
                if (target.length) {
                    // Adjust offset for fixed headers in themes; tune -80 as needed.
                    var offset = Math.max(0, target.offset().top - 80);
                    $('html, body').animate({ scrollTop: offset }, 400);
                } else {
                    // If the target element is not present on this page, fall back to normal link.
                    window.location = href;
                }
            });
        }
    };
});
