<?php
/** Phase 245 — failure-state contact usability. Code Snippets editor: omit opening PHP tag. */
add_action('wp_footer', static function () {
    if (is_admin()) { return; }
    echo <<<'ZENITH245'
<script id="zenith-phase245-enquiry-fallback">
(function () {
    'use strict';
    if (window.zenithPhase245Fallback || !window.MutationObserver || !document.body) return;
    window.zenithPhase245Fallback = true;
    const selector = '.zenith-direct-form .zenith-enquiry-status';
    const address = 'info@zenithdeveloper.com';
    const messages = [
        'We could not confirm delivery. Please try again or contact ' + address + '.',
        'Delivery could not be confirmed. Please try again, or contact ' + address + '.'
    ];
    function linkFallback(status) {
        if (status.querySelector('a[data-zenith-fallback]')) return;
        const text = status.textContent.trim();
        if (!messages.includes(text)) return;
        const offset = text.indexOf(address);
        const link = document.createElement('a');
        link.href = 'mailto:' + address;
        link.textContent = address;
        link.setAttribute('data-zenith-fallback', 'true');
        link.style.textDecoration = 'underline';
        status.replaceChildren(
            document.createTextNode(text.slice(0, offset)),
            link,
            document.createTextNode(text.slice(offset + address.length))
        );
    }
    const observer = new MutationObserver(function (records) {
        const statuses = new Set();
        records.forEach(function (record) {
            const node = record.target.nodeType === 1 ? record.target : record.target.parentElement;
            const status = node && node.closest(selector);
            if (status) statuses.add(status);
        });
        statuses.forEach(linkFallback);
    });
    observer.observe(document.body, { childList: true, characterData: true, subtree: true });
    document.querySelectorAll(selector).forEach(linkFallback);
})();
</script>
ZENITH245;
}, 110);
