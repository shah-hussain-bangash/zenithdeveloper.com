<?php
/**
 * Phase 244 — custom enquiry success GA4 event.
 * Code Snippets editor: omit opening PHP tag. Rollback: deactivate named snippet.
 */
add_action('wp_footer', static function () {
    if (is_admin()) { return; }
    echo <<<'ZENITH244'
<script id="zenith-phase244-lead-success">
(function () {
    'use strict';
    if (window.zenithPhase244LeadObserver || !window.MutationObserver || !document.body) return;
    window.zenithPhase244LeadObserver = true;
    const pending = new WeakSet();
    const selector = '.zenith-direct-form .zenith-enquiry-status';
    const success = 'Thank you. Your enquiry has been submitted. Our sales team will be in touch.';
    const sending = 'Sending your enquiry…';
    const observer = new MutationObserver(function (records) {
        const statuses = new Set();
        records.forEach(function (record) {
            const node = record.target.nodeType === 1 ? record.target : record.target.parentElement;
            const status = node && node.closest(selector);
            if (status) statuses.add(status);
        });
        statuses.forEach(function (status) {
            const form = status.closest('.zenith-direct-form');
            if (!form || form.dataset.directReady !== 'true') return;
            const text = status.textContent.trim();
            if (text === sending) { pending.add(form); return; }
            if (!pending.has(form)) return;
            pending.delete(form);
            if (text !== success) return;
            // No form values, request IDs or contact details are passed to Analytics.
            if (typeof window.gtag === 'function') {
                try { window.gtag('event', 'submit_lead_form', { form_type: 'zenith_direct_enquiry' }); } catch (e) {}
            }
        });
    });
    observer.observe(document.body, { childList: true, characterData: true, subtree: true });
})();
</script>
ZENITH244;
}, 100);
