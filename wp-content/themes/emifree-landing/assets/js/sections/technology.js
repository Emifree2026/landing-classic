/**
 * Emifree Technology — per-section behaviors.
 *
 *  - "Get expert recommendation" CTA dispatches emifree:open-inquiry
 *    on window with { technologyType: 'technology' }, with a 50 ms
 *    fallback smooth-scroll to #contact if the modal hasn't shipped
 *    yet (Piece 10).
 *
 * 2026-12-01: the step switching, the mobile/desktop step-list
 * split, the auto-cycling carousel and the in-section "Learn How It
 * Works" anchors were removed together with the two "How it works"
 * panels they drove — the customer found that part of the section
 * confusing. The selector cards now carry one process image each and
 * need no JavaScript.
 *
 * Loaded only when the Technology section is present on the page.
 * See functions.php for the enqueue helper.
 */

(function () {
    'use strict';

    // Inquiry CTA — opens the modal from Piece 10, or scrolls to
    // #contact as a graceful fallback if the modal hasn't shipped yet.
    document.querySelectorAll('[data-emifree-inquiry="technology"]').forEach((emifreeCta) => {
        emifreeCta.addEventListener('click', () => {
            const emifreeEvent = new CustomEvent('emifree:open-inquiry', {
                detail: { technologyType: 'technology' },
            });
            window.dispatchEvent(emifreeEvent);

            // requestAnimationFrame survives iOS scroll where setTimeout
            // is throttled; we still check the modal exists before
            // falling back.
            requestAnimationFrame(() => {
                if (document.getElementById('emifree-inquiry-modal')) {
                    return;
                }
                const emifreeContact = document.getElementById('contact');
                if (emifreeContact) {
                    emifreeContact.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    });
})();
