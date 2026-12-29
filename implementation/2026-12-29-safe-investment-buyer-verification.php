<?php
/** Page-scoped buyer verification guidance, metadata and enquiry copy. WordPress snippet export. */
add_action('template_redirect', static function () {
    if (is_admin() || is_feed() || is_preview() || !is_page(10814)) {
        return;
    }
    ob_start(static function ($html) {
        if (strpos($html, 'data-zenith-phase268="safety-answer"') === false) {
            return $html;
        }
        $oldDescription = 'Assess Dubai property investment risks with a buyer checklist: verify project or title records, ownership eligibility, total costs, payment terms and exit plans.';
        $newDescription = 'Is Dubai real estate a safe investment? Review project and title records, seller identity, payment instructions, ownership costs and exit risks before committing.';
        $count = substr_count($html, $oldDescription);
        if ($count >= 1 && $count <= 12) {
            $html = str_replace($oldDescription, $newDescription, $html);
        }
        $needle = 'Do not treat any advertised guarantee or account details supplied only by a sales representative as independently verified.</p>';
        if (strpos($html, 'data-id="45794d8"') !== false && substr_count($html, $needle) === 1 && strpos($html, 'What if property payment instructions or documents do not match?') === false) {
            $extra = '<p><strong>What if property payment instructions or documents do not match?</strong> Compare the project or unit reference, legal counterparty, payment recipient, amount and due date across the written quotation, agreement and independent records. If a material discrepancy exists, or a request changes payment instructions unexpectedly, pause and confirm details through independently obtained official contact channels. Obtain written clarification and qualified independent review before proceeding.</p><p>For pooled property investment or development participation, do not assume the checks for buying a unit provide identical protections. Request written details of the entity, the proposed ownership or participation rights, how contributions are handled, reporting, distribution and exit conditions. Ask a qualified independent adviser to verify the specific arrangement and applicable protections; neither verification nor a projected return is a guarantee.</p>';
            $html = str_replace($needle, $needle . $extra, $html);
        }
        if (strpos($html, 'id="zenith-enquiry"') !== false) {
            $links = [
                '<a href="https://zenithdeveloper.com/contact/">request current written project details</a>' => '<a href="#zenith-enquiry">request current written project details</a>',
            ];
            foreach ($links as $old => $new) {
                if (substr_count($html, $old) === 1) {
                    $html = str_replace($old, $new, $html);
                }
            }
            $copy = [
                'LET’S FIND YOUR ZENITH HOME' => 'REQUEST PROJECT INFORMATION FOR DUE DILIGENCE',
                'Ask about availability, floor plans or the right payment option. Our team will help you explore the details of your preferred residence.' => 'Request current project specifications, itemised costs, written payment terms and relevant project details for your own independent review.',
                'Tell us about your next home.' => 'Tell us which project details you need to verify.',
                'Send your enquiry and our team will be in touch.' => 'Share the project name or property type and your non-confidential questions. Do not include identity documents, bank details or payment records in this initial enquiry.',
                'placeholder="Bedrooms, budget or a question (optional)"' => 'placeholder="Project name, written terms or verification question (optional)"',
            ];
            foreach ($copy as $old => $new) {
                $count = substr_count($html, $old);
                if ($count >= 1 && $count <= 8) {
                    $html = str_replace($old, $new, $html);
                }
            }
        }
        return $html;
    });
}, -100004);
