/**
 * Emifree Knowledge, per-section behaviors.
 *
 * No-op since 2026-12-07.
 *
 * The chip row above the Knowledge section used to be a single-select
 * control: clicking a chip switched the panel below it in place and
 * lit the chip up. That behaviour is gone. The four chips are now
 * plain links to the four destinations of the Knowledge hub:
 *
 *   EN                              DE
 *   ------------------------------  ------------------------------
 *   /blog/                          /de/blog/
 *   /en/knowledge/about/            /de/wissen/ueber-uns/
 *   /en/knowledge/downloads/        /de/wissen/downloads/
 *   /en/knowledge/tools/            /de/wissen/tools/
 *
 * Each chip navigates. Nothing on the homepage is "selected", so no
 * chip carries aria-current and there is no tablist, no tabpanel
 * role and no roving tabindex any more.
 *
 * The panel markup that used to be switched (about / downloads) is
 * still in template-parts/section-knowledge.php and its German twin,
 * hidden and unreachable — its content lives on the dedicated pages
 * the chips point at now. Delete those blocks when you are happy with
 * the pages replacing them.
 *
 * This file is kept as a placeholder so that a stray
 * emifree_enqueue_section_script( 'knowledge' ) cannot resurrect the
 * old switching behaviour by loading an older copy from a cache. The
 * templates no longer enqueue it.
 */

(function () {
    'use strict';
})();
