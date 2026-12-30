<?php
if (!function_exists('zenith_phase86_booking_path')) {
function zenith_phase86_booking_path($html) {
 if (is_admin() || !is_page(6611) || !is_string($html) || strpos($html,'zenith-phase86-booking-path') !== false) return $html;
 $old = '<p style="margin:0 0 12px;line-height:1.6;">Request a brochure or discuss a residence with the Zenith team. Confirm unit availability and booking terms before making a decision.</p>';
 $new = '<div class="zenith-phase86-booking-path" style="margin:0 0 16px;line-height:1.6;"><p style="margin:0 0 12px;">Looking for a Zenith J1 apartment in Jumeirah Village Circle (JVC), Dubai? Use the resources below to compare the published apartment details, floor plans and project updates. Confirm current unit availability, total price and written booking terms with Zenith.</p><p style="margin:0 0 12px;"><strong>Before making a booking enquiry:</strong> choose your preferred layout, prepare your budget and ask for the dated payment schedule and unit-specific details.</p><p style="margin:0 0 12px;"><a href="/zenith-j1/#zenith-enquiry" style="display:inline-block;padding:10px 18px;margin:0 12px 8px 0;border-radius:4px;background:#51441e;color:#fff;text-decoration:none;font-weight:500;">Go to the Zenith J1 contact form</a> <a href="https://zenithdeveloper.com/wp-content/uploads/2025/09/J1-Catalog-1.pdf" style="color:#51441e;text-decoration:underline;">View published J1 brochure (PDF)</a></p></div>';
 return str_replace($old,$new,$html);
}
add_filter('the_content','zenith_phase86_booking_path',10550);
add_filter('elementor/frontend/the_content','zenith_phase86_booking_path',10550);
function zenith_phase86_booking_title($title) { return !is_admin() && is_page(6611) ? 'Zenith J1 JVC Dubai | Apartment Booking & Enquiries' : $title; }
function zenith_phase86_booking_description($description) { return !is_admin() && is_page(6611) ? 'Explore Zenith J1 apartments in Jumeirah Village Circle (JVC), Dubai. View floor plans and the brochure, or enquire about current booking terms.' : $description; }
add_filter('rank_math/frontend/title','zenith_phase86_booking_title',10550);
add_filter('rank_math/frontend/description','zenith_phase86_booking_description',10550);
}
// 2026-12-30: connect the two existing responsive booking buttons to the real enquiry section.
add_action('template_redirect', function () {
    if (is_admin() || !is_page(6611) || is_feed() || is_preview()) return;
    ob_start(function ($html) {
        if (!is_string($html) || strpos($html, 'id="zenith-enquiry"') === false || strpos($html, 'data-zenith-booking-route') !== false) return $html;
        $pattern = '~(<a\b[^>]*\bhref=)"#"([^>]*>\s*<span\b[^>]*>\s*<span\b[^>]*>\s*For Booking &amp; Enquiry\s*</span>\s*</span>\s*</a>)~i';
        if (preg_match_all($pattern, $html) !== 2) return $html;
        $updated = preg_replace($pattern, '$1"#zenith-enquiry" data-zenith-booking-route="enquiry"$2', $html, -1, $count);
        return is_string($updated) && $count === 2 ? $updated : $html;
    });
}, -100001);

// Fallback for responsive templates that render their enquiry section after the initial HTML.
add_action('wp_footer', function () {
    if (is_admin() || !is_page(6611) || is_preview()) return;
    ?>
<script id="zenith-j1-booking-route">
(function () {
    function connect() {
        var target = document.getElementById('zenith-enquiry');
        if (!target || !target.querySelector('form')) return;
        var buttons = Array.from(document.querySelectorAll('a.elementor-button[href="#"]')).filter(function (a) {
            return a.textContent.trim().replace(/\s+/g, ' ') === 'For Booking & Enquiry';
        });
        if (buttons.length !== 2) return;
        buttons.forEach(function (a) {
            a.setAttribute('href', '#zenith-enquiry');
            a.setAttribute('data-zenith-booking-route', 'enquiry');
        });
    }
    document.addEventListener('click', function (event) {
        var link = event.target.closest && event.target.closest('a[data-zenith-booking-route="enquiry"]');
        if (!link || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        var target = document.getElementById('zenith-enquiry');
        if (!target || !target.querySelector('form')) return;
        event.preventDefault();
        event.stopImmediatePropagation();
        if (location.hash !== '#zenith-enquiry') history.pushState(null, '', '#zenith-enquiry');
        target.scrollIntoView({block:'start', behavior:'instant'});
    }, true);
    connect();
    document.addEventListener('DOMContentLoaded', connect, {once:true});
    window.addEventListener('load', connect, {once:true});
}());
</script>
    <?php
}, 99999);
