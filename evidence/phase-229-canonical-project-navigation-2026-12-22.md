# Phase 229 — Canonical project navigation and missing portfolio PDF investigation

Date: 22 December 2026 (Dubai). Site: https://zenithdeveloper.com/

## Objective

Implement the direct-link improvement identified in [Phase 228](phase-228-legacy-commercial-link-recovery-2026-12-22.md), preserve the project templates, and investigate the historical missing PDF.

## Before/after verification

Fresh live rendered DOM inventory found eight visible legacy anchor occurrences rather than the six previously sampled. The extra two were Home navigation links on Armas and Manarina.

| Public page | Before (legacy /home-ai/ references) | After (same rendered DOM check) |
| --- | ---: | ---: |
| https://zenithdeveloper.com/zenith-j1-2/ | 2 | 0 |
| https://zenithdeveloper.com/zenith-armas/ | 3 | 0 |
| https://zenithdeveloper.com/manarina/ | 3 | 0 |
| Total | 8 | 0 |

- Brand and Home links now point directly to https://zenithdeveloper.com/.
- View our collection links now point to https://zenithdeveloper.com/#zenith-projects.
- Direct homepage collection navigation verified: destination loads, target element exists, canonical remains homepage.
- All three project pages loaded with expected titles, self-referencing canonicals, and enquiry form elements present. No enquiry submitted.
- Existing legacy redirects remain intact for incoming links. No redirect rule edited.
- Result: 100% removal of the observed eight legacy link occurrences in tested rendered DOMs. This is not an indexing or traffic-improvement percentage.

## Safe implementation

The Elementor visual editor timed out again. Instead of overwriting full project HTML or changing global redirects, a single reversible Code Snippets PHP snippet was created and activated: **Zenith SEO — canonical project navigation (Phase 229)**. Initial widget-only hook did not alter the rendered output. The same snippet was revised to apply at the late Elementor/frontend and WordPress content filters; the plugin reported "Snippet updated" and the live after-tests passed. It transforms only exact anchor href values on the three specified pages, leaves other URLs and markup alone, and is idempotent. Stored Elementor template source remains unchanged.

Verified final code (WordPress Code Snippets, without PHP opening tag):

```php
$zenith_p229_canonical_links = static function ($content) {
    if (is_admin() || !is_page(array(11925, 12041, 12499)) || !is_string($content) || !class_exists('WP_HTML_Tag_Processor') || false === strpos($content, 'zenithdeveloper.com/home-ai/')) {
        return $content;
    }
    $links = new WP_HTML_Tag_Processor($content);
    while ($links->next_tag('A')) {
        $href = $links->get_attribute('href');
        if ('https://zenithdeveloper.com/home-ai/' === $href) {
            $links->set_attribute('href', 'https://zenithdeveloper.com/');
        } elseif ('https://zenithdeveloper.com/home-ai/#zenith-projects' === $href) {
            $links->set_attribute('href', 'https://zenithdeveloper.com/#zenith-projects');
        }
    }
    return $links->get_updated_html();
};
add_filter('elementor/frontend/the_content', $zenith_p229_canonical_links, 999);
add_filter('the_content', $zenith_p229_canonical_links, 999);
```

Rollback: deactivate the named snippet in WordPress Code Snippets; the existing page templates and working legacy redirects remain unchanged. Longer-term, when the editor becomes reliable, replace those two exact href variants in the original three HTML widgets and decommission this render-layer correction only after verifying equivalent output.

## Historical portfolio PDF

Public path: https://zenithdeveloper.com/assets/portfolio/zenith-dubai-portfolio-2026.pdf

- Live navigation returned the page-not-found template with follow/noindex. Raw HTTP status not independently captured.
- WordPress media library search "portfolio": six JPG portfolio images, no matching PDF.
- Search "catalog": five PDF entries, including Armas, J1 and older 2024 Zenith catalogs; none established as the same 2026 portfolio resource.
- Exact-filename repository code search returned no matches; this is not an exhaustive binary inventory.
- No unrelated catalog substituted and no speculative redirect created. Obtain an approved equivalent company-wide portfolio PDF and verify its content and accessibility before restoring or redirecting.

## Limitations and next verification

The eight before/after occurrences were observed in rendered public pages within an authenticated WordPress browser session. Anonymous cache behavior, mobile viewport rendering, raw HTTP headers and Googlebot live rendering have not yet been independently tested. No indexing requests were made, no new ranking/conversion/indexing outcome is claimed, and the missing PDF remains unresolved. Verify anonymous/Google live rendering and monitor search performance after Google recrawls.

Evidence: sanitized written before/after observations and exact implementation code; not a screenshot or private account export.
