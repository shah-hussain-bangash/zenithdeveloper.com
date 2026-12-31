<?php
// Phase 342: expose the four investment routes in the hero and shorten enquiry navigation.
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page('dubai-real-estate-investment-opportunities')) return;
    ob_start(static function ($html) {
        if (strpos($html, 'id="zenith-enquiry"') === false || strpos($html, 'id="article-b9530d1"') === false) return $html;
        $changes = [
            '<p class="zenith-phase129-investment-jump" style="margin:12px 0 0"><a href="#article-b9530d1" style="color:#d7b77a;text-decoration:underline;font-size:15px;line-height:1.5">Compare the four investment routes</a></p>' => '<p class="zenith-phase342-investment-summary" style="margin:12px 0 0;font-size:15px;line-height:1.55">Compare four Dubai property investment routes: completed homes, commercial property, off-plan purchases and development partnerships. Review costs, payment timing and risks before shortlisting.</p><p class="zenith-phase129-investment-jump" style="margin:12px 0 0;display:flex;flex-wrap:wrap;gap:10px 20px"><a href="#article-b9530d1" style="color:#d7b77a;text-decoration:underline;font-size:15px;line-height:1.5">Compare the four investment routes</a><a href="#zenith-enquiry" style="color:#d7b77a;text-decoration:underline;font-size:15px;line-height:1.5">Request current property details</a></p>',
            '<a href="https://zenithdeveloper.com/contact/">request current availability, an itemised price and the written payment schedule</a>' => '<a href="#zenith-enquiry">request current availability, an itemised price and the written payment schedule</a>',
            '<p>Contact Zenith to discuss available project options and request current written terms. Review the evidence and seek independent advice where appropriate before making an investment decision.</p>' => '<p><a href="#zenith-enquiry">Contact Zenith to discuss available property options and request current written terms</a>. For development participation, review the <a href="https://zenithdeveloper.com/joint-venture-partnership/">Zenith development partnership proposal</a> separately. Review the evidence and seek independent advice where appropriate before making an investment decision.</p>',
        ];
        foreach ($changes as $old => $new) if (substr_count($html, $old) !== 1) return $html;
        $html = str_replace(array_keys($changes), array_values($changes), $html);
        // Expose the existing Dubai market-evidence section to local buyers from the hero.
        $request = '<a href="#zenith-enquiry" style="color:#d7b77a;text-decoration:underline;font-size:15px;line-height:1.5">Request current property details</a>';
        if (substr_count($html, 'id="article-74c3d93"') === 1 &&
            substr_count($html, $request) === 1 &&
            strpos($html, 'data-zenith-market-evidence-jump="1"') === false) {
            $market_heading = '<h2 class="elementor-heading-title elementor-size-default">Which market evidence should buyers review?</h2>';
            if (substr_count($html, $market_heading) === 1 && strpos($html, 'id="zenith-market-evidence-start"') === false) {
                $offset_anchor = '<span id="zenith-market-evidence-start" aria-hidden="true" style="display:block;position:relative;top:-180px;height:0"></span>';
                $html = str_replace($market_heading, $offset_anchor . $market_heading, $html);
                $evidence = '<a href="#zenith-market-evidence-start" data-zenith-market-evidence-jump="1" style="color:#d7b77a;text-decoration:underline;font-size:15px;line-height:1.5">Verify Dubai market evidence</a>';
                $html = str_replace($request, $evidence . $request, $html);
            }
        }
        // On narrow screens, stabilize hero fragment arrivals after layout shifts.
        if (substr_count($html, '</body>') === 1 && strpos($html, 'id="zenith-investment-mobile-jump"') === false && strpos($html, 'data-zenith-market-evidence-jump="1"') !== false) {
            $mobile_jump = <<<'ZENITH_JUMP'
<script id="zenith-investment-mobile-jump">
(function () {
    var destinations = {
        '#article-b9530d1': '#article-b9530d1 h2',
        '#zenith-market-evidence-start': '#article-74c3d93 h2',
        '#zenith-enquiry': '#zenith-enquiry h2'
    };
    var generation = 0;
    function cancel() { generation++; }
    ['pointerdown', 'touchstart', 'wheel', 'keydown'].forEach(function (name) {
        document.addEventListener(name, cancel, {capture:true, passive:true});
    });
    document.addEventListener('click', function (event) {
        if (!window.matchMedia('(max-width: 767px)').matches || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        var link = event.target.closest && event.target.closest('.zenith-phase129-investment-jump a[href^="#"]');
        if (!link || !destinations[link.hash]) return;
        var heading = document.querySelector(destinations[link.hash]);
        if (!heading) heading = document.getElementById(link.hash.slice(1));
        if (!heading) return;
        event.preventDefault();
        event.stopImmediatePropagation();
        var token = ++generation;
        if (location.hash !== link.hash) history.pushState(null, '', link.hash);
        if (!heading.hasAttribute('tabindex')) heading.setAttribute('tabindex', '-1');
        heading.focus({preventScroll:true});
        function reveal() {
            if (token !== generation || !heading.isConnected) return;
            var rect = heading.getBoundingClientRect();
            var offset = 140;
            if (Math.abs(rect.top - offset) > 12) {
                window.scrollTo({top:Math.max(0, window.scrollY + rect.top - offset),behavior:'instant'});
            }
        }
        reveal();
        [250,700,1400].forEach(function (delay) { window.setTimeout(reveal, delay); });
    }, true);
})();
</script>
ZENITH_JUMP;
            $html = str_replace('</body>', $mobile_jump . '</body>', $html);
        }
        return $html;
    });
}, -10002);
