<?php
// Search-intent refinement: page 8377 only; preserves existing editorial renderers.
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(8377)) return;
    ob_start(static function ($html) {
        if (strpos($html, 'data-zenith-hnw-provider-examples=') !== false) return $html;
        $anchor = '<p data-zenith-phase267="provider-answer"><strong>Which Dubai property companies specialise in high-net-worth clients?</strong> Compare four types of provider: developers for their own projects and purchase terms; brokers for property searches and transaction support; property managers for letting and ongoing operations; and independent legal, tax or financial advisers for specialist advice. Ask each provider for relevant experience, a written service scope, fees and responsibility for after-sales support. A luxury label alone does not establish expertise or the availability of all these services.</p>';
        if (substr_count($html, $anchor) !== 1) return $html;
        $oldTitle = 'Dubai Luxury Property Investment | High-Net-Worth Buyers';
        $newTitle = 'Dubai Luxury Property Companies for High-Net-Worth Buyers';
        if (substr_count($html, '<title>' . $oldTitle . '</title>') !== 1) return $html;
        $section = '<section data-zenith-hnw-provider-examples="20261230" aria-labelledby="zenith-hnw-provider-examples"><h3 id="zenith-hnw-provider-examples">Dubai property companies serving high-net-worth buyers</h3><p>Examples of companies with publicly described premium property or private-client services include the following. These are different service models, not a ranked list or endorsement.</p><ul><li><strong>Knight Frank UAE — private office and property advisory.</strong> Its Private Office describes tailored international real estate services including Dubai. <a href="https://www.knightfrank.ae/residential/private-office" target="_blank" rel="noopener noreferrer">Official Private Office scope</a>.</li><li><strong>Dubai Sotheby’s International Realty — luxury residential brokerage.</strong> The company describes a focus on prime and super-prime residential sales and marketing. <a href="https://sothebysrealty.ae/about-us/" target="_blank" rel="noopener noreferrer">Official brokerage overview</a>.</li><li><strong>Savills Dubai — residential agency and property advisory.</strong> Its Dubai office lists residential agency, valuation, property management and strategic consultancy, with a separate premium project offering. <a href="https://www.savills.ae/offices/dubai.aspx" target="_blank" rel="noopener noreferrer">Official Dubai service scope</a>.</li><li><strong>Zenith Developer — developer-direct property enquiry.</strong> For Zenith’s own residences, review the <a href="https://zenithdeveloper.com/dubai-premium-property-developments/">premium property buyer guide</a> and <a href="#zenith-enquiry">request a shortlist</a> with your preferred community, intended use and budget range.</li></ul><p>Service descriptions reviewed 30 December 2026. Confirm current mandates, fees, availability and responsibilities directly with each provider. For investment, tax or legal matters, obtain independent professional advice. No provider is presented as universally best.</p></section>';
        $html = str_replace($anchor, $anchor . $section, $html);
        $html = str_replace('<title>' . $oldTitle . '</title>', '<title>' . $newTitle . '</title>', $html);
        foreach (['property="og:title"', 'name="twitter:title"'] as $attr) {
            $html = str_replace($attr . ' content="' . $oldTitle . '"', $attr . ' content="' . $newTitle . '"', $html);
        }
        $oldDesc = 'Compare Dubai property developers, brokers and managers for high-net-worth buyers. Review luxury home costs, service scope and request a Zenith shortlist.';
        $newDesc = 'Compare Dubai luxury property companies: private offices, specialist brokerages, property advisers and developer-direct options. Request a Zenith shortlist.';
        foreach (['name="description"', 'property="og:description"', 'name="twitter:description"'] as $attr) {
            $html = str_replace($attr . ' content="' . $oldDesc . '"', $attr . ' content="' . $newDesc . '"', $html);
        }
        return $html;
    });
}, -100030);
