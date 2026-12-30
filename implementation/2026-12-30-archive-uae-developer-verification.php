<?php
/**
 * Exact source migration reference, not a standalone WordPress snippet.
 * Applied via Code Snippets to existing Phase 276 archive-only callback.
 */
function zenith_20261230_archive_migrate_source(string $source, bool $rollback = false): string
{
    if (strpos($source, "!is_page('dubais-top-20-selected-developers')") === false) {
        throw new RuntimeException('Expected archive page scope missing.');
    }
    $before = <<<'HTML'
Dubai Land Department project status enquiry</a>. Review the 
HTML;
    $after = <<<'HTML'
Dubai Land Department project status enquiry</a>. For Abu Dhabi projects, search the <a href="https://adrec.gov.ae/en/directory" target="_blank" rel="noopener noreferrer">Abu Dhabi Real Estate Centre project directory</a> by project or developer name. For Ras Al Khaimah, consult the <a href="https://mun.rak.ae/home/rak-municipality/organizational-structure/lands-properties-sector/real-estate-regulatory-administration/" target="_blank" rel="noopener noreferrer">Ras Al Khaimah Real Estate Regulatory Administration</a> for its developer registration guidance. For other emirates, check the relevant local authority. These resources are verification starting points, not rankings or guarantees. Review the 
HTML;
    $return = "        return \$html;\n    });";
    $block = <<<'PHP_BLOCK'
        // Repair the specific historical partnership proposal navigation.
        $proposal_link = '<a href="https://zenithdeveloper.com/"><strong><b>Partnership Collaboration Proposal</b></strong></a>';
        if (substr_count($html, $proposal_link) === 1) {
            $html = str_replace($proposal_link, '<a href="https://zenithdeveloper.com/joint-venture-partnership/"><strong><b>Partnership Collaboration Proposal</b></strong></a>', $html);
        }
PHP_BLOCK;
    $inserted = $block . "\n" . $return;
    $pairs = $rollback ? [[$after, $before], [$inserted, $return]] : [[$before, $after], [$return, $inserted]];
    if (!$rollback && strpos($source, $block) !== false) {
        throw new RuntimeException('Migration already applied.');
    }
    foreach ($pairs as [$from, $to]) {
        if (substr_count($source, $from) !== 1) {
            throw new RuntimeException('Unique expected source fragment missing.');
        }
        $source = str_replace($from, $to, $source);
    }
    return $source;
}
